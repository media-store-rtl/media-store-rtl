<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Route;
use App\Models\Social;
use App\Models\SocialSetting;
use App\Models\Company;
use App\Models\Description;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Utilities\Wallet;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\Console\Descriptor\Descriptor;

class SocialAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request,User $user,Social $social,Company $company,Route $route)
    {
        $this->authorizeSocialSettings();
        $oldCart = $request->session()->has('cart') ? $request->session()->get('cart'):null;
        $cart = new Cart($oldCart);
        $alert = $request->session()->has('alert') ? $request->session()->get('alert'):null;
        $users = $user->with(['image' => fn ($q) => $q->where('status', 4)])->with('file')->with('profile')->with('roles')->find(auth()->user()->id);
        $notifications = $users->unreadnotifications;
        $id=$request->query();
        $users->notifications->find($id)->MarkAsRead();
        $socials = $social->with('menu')->orderBy('created_at','desc')->paginate(9);
        $companies = $user->with('image')->first();
        $descriptions = $route->where('name',$request->path())->first() && $route->where('name',$request->path())->first()->descriptions?
            $route->where('name',$request->path())->first()->descriptions->first():null;
        $menus = $route->where('name',$request->path())->first() && $route->where('name',$request->path())->first()?
            $route->where('name',$request->path())->first()->menus:null;
        $wallet = Wallet::all($users);
        $socialSettings = SocialSetting::find(1);

        return Inertia::render('Users/Admin/Public/social-index',['cart'=>[ 'products' => $cart->products,'count' => $cart->count,
        'price' => $cart->price,'discount'=> $cart->discount,'coupon' => $cart->coupon,'total' => $cart->total,
        'tax'=> $cart->tax,'col'=>$cart->col,'payment'=>$cart->payment,'balance'=>$cart->balance],'alert'=>$alert,'users' => $users,'socials'=> $socials,
            'notifications'=> $notifications,'companies' => $companies,'descriptions'=>$descriptions,'menus'=>$menus,
            'path'=>$request->path(),'wallet'=>$wallet,'socialSettings'=>[
                'telegram_configured'=>(bool) optional($socialSettings)->telegram_bot_token,
                'telegram_chat_configured'=>(bool) optional($socialSettings)->telegram_chat_id,
                'instagram_configured'=>(bool) optional($socialSettings)->instagram_access_token,
                'instagram_user_configured'=>(bool) optional($socialSettings)->instagram_user_id,
                'instagram_graph_version'=>optional($socialSettings)->instagram_graph_version ?: 'v22.0',
            ]]);
    }


    /**
     * Save social publishing credentials. Secrets are never returned to the browser.
     */
    public function saveSettings(Request $request)
    {
        $this->authorizeSocialSettings();

        $data = $request->validate([
            'telegram_bot_token' => ['nullable', 'string', 'max:500'],
            'telegram_chat_id' => ['nullable', 'string', 'max:255'],
            'instagram_user_id' => ['nullable', 'string', 'max:255'],
            'instagram_access_token' => ['nullable', 'string', 'max:4000'],
            'instagram_graph_version' => ['required', 'string', 'regex:/^v[0-9]+\\.[0-9]+$/', 'max:20'],
        ]);

        $settings = SocialSetting::find(1) ?? new SocialSetting();
        $settings->id = 1;
        foreach (['telegram_bot_token', 'telegram_chat_id', 'instagram_user_id', 'instagram_access_token'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                $settings->{$key} = $data[$key];
            }
        }
        $settings->instagram_graph_version = $data['instagram_graph_version'];
        $settings->save();

        return redirect()->back()->with('alert', [
            'title' => 'تنظیمات شبکه‌های اجتماعی',
            'text' => 'تنظیمات اتصال با موفقیت ذخیره شد.',
            'icon' => 'success',
            'button' => 'ok',
        ]);
    }


    /**
     * Verify stored social credentials without publishing any content.
     */
    public function testConnection(Request $request, string $channel)
    {
        $this->authorizeSocialSettings();
        abort_unless(in_array($channel, ['telegram', 'instagram'], true), 404);

        $settings = SocialSetting::find(1);

        try {
            if ($channel === 'telegram') {
                $token = $settings?->telegram_bot_token ?: config('services.telegram.bot_token');
                $chatId = $settings?->telegram_chat_id ?: config('services.telegram.chat_id');
                if (!$token || !$chatId) {
                    throw new \RuntimeException('توکن ربات و شناسه کانال را ابتدا تنظیم کنید.');
                }

                $bot = Http::timeout(15)->get("https://api.telegram.org/bot{$token}/getMe");
                if (!$bot->successful() || !$bot->json('ok')) {
                    throw new \RuntimeException('توکن ربات تلگرام معتبر نیست یا دسترسی برقرار نشد.');
                }

                $chat = Http::timeout(15)->get("https://api.telegram.org/bot{$token}/getChat", ['chat_id' => $chatId]);
                if (!$chat->successful() || !$chat->json('ok')) {
                    throw new \RuntimeException('توکن معتبر است، اما مقصد تلگرام در دسترس نیست.');
                }

                $membership = Http::timeout(15)->get("https://api.telegram.org/bot{$token}/getChatMember", [
                    'chat_id' => $chatId,
                    'user_id' => $bot->json('result.id'),
                ]);
                if (!$membership->successful() || !$membership->json('ok')) {
                    throw new \RuntimeException('وضعیت دسترسی ربات به مقصد تلگرام قابل بررسی نیست.');
                }

                $status = $membership->json('result.status');
                $chatType = $chat->json('result.type');
                $canPost = $membership->json('result.can_post_messages');
                if ($chatType === 'channel' && !in_array($status, ['administrator', 'creator'], true)) {
                    throw new \RuntimeException('ربات باید در کانال مدیر باشد تا بتواند محتوا منتشر کند.');
                }
                if ($chatType === 'channel' && $status === 'administrator' && $canPost === false) {
                    throw new \RuntimeException('دسترسی ارسال پیام برای ربات در کانال فعال نیست.');
                }
                if ($chatType !== 'channel' && !in_array($status, ['creator', 'administrator', 'member'], true)
                    && !($status === 'restricted' && $membership->json('result.is_member'))) {
                    throw new \RuntimeException('ربات عضو مقصد تلگرام نیست.');
                }

                $botName = $bot->json('result.username');
                $chatName = $chat->json('result.title') ?: $chat->json('result.username') ?: $chatId;
                $message = "اتصال تلگرام موفق است. ربات: @{$botName}؛ مقصد: {$chatName}";
            } else {
                $userId = $settings?->instagram_user_id ?: config('services.instagram.user_id');
                $token = $settings?->instagram_access_token ?: config('services.instagram.access_token');
                $version = $settings?->instagram_graph_version ?: config('services.instagram.graph_version', 'v22.0');
                if (!$userId || !$token) {
                    throw new \RuntimeException('Instagram User ID و Access Token را ابتدا تنظیم کنید.');
                }

                $response = Http::timeout(15)->get("https://graph.facebook.com/{$version}/{$userId}", [
                    'fields' => 'id,username',
                    'access_token' => $token,
                ]);
                if (!$response->successful() || !$response->json('id')) {
                    throw new \RuntimeException('اعتبار توکن یا شناسه حساب اینستاگرام تأیید نشد.');
                }

                $message = 'اتصال اینستاگرام موفق است. حساب: @' . ($response->json('username') ?: $userId);
            }

            return back()->with('alert', [
                'title' => 'آزمایش اتصال موفق',
                'text' => $message,
                'icon' => 'success',
                'button' => 'ok',
            ]);
        } catch (\Throwable $exception) {
            return back()->with('alert', [
                'title' => 'آزمایش اتصال ناموفق',
                'text' => $exception instanceof \RuntimeException
                    ? $exception->getMessage()
                    : 'ارتباط با سرویس برقرار نشد. تنظیمات و دسترسی سرور را بررسی کنید.',
                'icon' => 'error',
                'button' => 'ok',
            ]);
        }
    }

    private function authorizeSocialSettings(): void
    {
        abort_unless(auth()->check() && auth()->user()->roles()->where('roles.id', 3)->exists(), 403);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request,User $user,Company $company,Route $route,Social $social)
    {
        Gate::authorize('create', $social);
        $oldCart = $request->session()->has('cart') ? $request->session()->get('cart'):null;
        $cart = new Cart($oldCart);
        $users = $user->with(['image' => fn ($q) => $q->where('status', 4)])->with('file')->with('profile')->with('roles')->find(auth()->user()->id);
        $notifications = $users->unreadnotifications;
        $alert = $request->session()->has('alert') ? $request->session()->get('alert'):null;
        $companies = $user->with('image')->first();
        $descriptions = $route->where('name',$request->path())->first() && $route->where('name',$request->path())->first()->descriptions?
            $route->where('name',$request->path())->first()->descriptions->first():null;
        $menus = $route->where('name',$request->path())->first() && $route->where('name',$request->path())?
            $route->where('name',$request->path())->first()->menus:null;
        $wallet = Wallet::all($users);

        return Inertia::render('Users/Admin/Public/social-create',['cart'=>[ 'products' => $cart->products,'count' => $cart->count,
        'price' => $cart->price,'discount'=> $cart->discount,'coupon' => $cart->coupon,'total' => $cart->total,
        'tax'=> $cart->tax,'col'=>$cart->col,'payment'=>$cart->payment,'balance'=>$cart->balance],'users' => $users,'alert' => $alert,'menus'=>$menus,
        'notifications'=> $notifications,'companies' => $companies,'descriptions'=>$descriptions,'wallet'=>$wallet]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,Social $social)
    {
        // dd($request);
        if($request->id)
        {
            // dd($request);
            $request->validate([
                'tag'=>'required',
                'status'=>'required'
            ]);

            $socials = $social->find($request->id)->update([
                'user_id'=> auth()->user()->id,
                'title'=>$request->title,
                'tag'=>$request->tag,
                'status'=>$request->status,
            ]);

            if($socials)
            {
                $request->session()->flash(
                    'alert',[
                        'title'=>'لینک!',
                        'text'=> 'باموفقیت بروزرسانی شد.',
                        'icon'=> 'success',
                        'button' => 'ok'
                    ]);

                return redirect()->back();
            }
            else
            {
                $request->session()->flash(
                    'alert',[
                        'title'=>'لینک!',
                        'text'=> 'بروزرسانی نشد، مجدد تلاش نمایید',
                        'icon'=> 'error',
                        'button' => 'ok'
                    ]);

                return redirect()->back();
            }
        }
        else if($request->social)
        {
            // dd($request->social);
            foreach ($request->social as $key => $value)
            {
                // dd($request->social);

                if($value['social'] && $value['social']['id'] !== null)
                {
                    $links = $social->find($value['social']['id'])->update([
                        'user_id' => auth()->user()->id,
                        'title'=>$value['social']['title'],
                        'tag'=>$value['social']['tag'],
                        // 'link' => $value['link'],
                        // 'linkable_type' => Social::class,
                        // 'linkable_id' => $value['id'],
                    ]);

                }
                else if($value['social']  && $value['social']['id'] == null)
                {
                    $links = $social->create([
                        'user_id' => auth()->user()->id,
                        'title'=>$value['title'],
                        'tag'=>$value['social']['tag'],
                        'status'=> 4,
                        // 'link' => $value['link'],
                        // 'linkable_type' => Social::class,
                        // 'linkable_id' => $value['id'],
                    ]);
                }

            }

            if($links)
            {
                $request->session()->flash(
                    'alert' ,[
                        'title'=>'لینک!',
                        'text'=> 'با موفقیت ثبت شد.',
                        'icon'=> 'success',
                        'button' => 'ok']
                );

                return redirect()->back();
            }
            else
            {
                $request->session()->flash(
                    'alert' ,[
                        'title'=>'لینک!',
                        'text'=> 'ثبت نشد، مجدد تلاش نمایید.',
                        'icon'=> 'error',
                        'button' => 'ok']
                );

                return redirect()->back();
            }
        }
        else
        {
            $request->validate([
                'title'=>'required',
                'tag'=>'required',
            ]);

            $socials = $social->create([
                'user_id'=> auth()->user()->id,
                'title'=>$request->title,
                'tag'=>$request->tag,
                'status'=>4,
            ]);

            if($socials)
            {
                $request->session()->flash(
                    'alert',[
                        'title'=>'لینک!',
                        'text'=> 'باموفقیت ثبت شد.',
                        'icon'=> 'success',
                        'button' => 'ok'
                    ]);

                return redirect()->back();
            }
            else
            {
                $request->session()->flash(
                    'alert',[
                        'title'=>'لینک!',
                        'text'=> 'ثبت نشد، مجدد تلاش نمایید.',
                        'icon'=> 'error',
                        'button' => 'ok'
                    ]);

                return redirect()->back();
            }
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,User $user,Social $social,Company $company, Route $route,$socialAdmin)
    {

        $oldCart = $request->session()->has('cart') ? $request->session()->get('cart'):null;
        $cart = new Cart($oldCart);
        $alert = $request->session()->has('alert') ? $request->session()->get('alert'):null;
        $user = $user->with('file')->with('profile')->with('roles')->find($socialAdmin);
        $users = $user->with(['image' => fn ($q) => $q->where('status', 4)])->with('file')->with('profile')->with('roles')->find(auth()->user()->id);
        $notifications = $users->unreadnotifications;
        $id=$request->query();
        $users->notifications->find($id)->MarkAsRead();
        $socials = $social->with(['link' => fn ($q) => $q->where('user_id',$socialAdmin)])->with('menu')->where('status',4)->orderBy('created_at','desc')->paginate(9);
        $companies = $user->with('image')->first();
        $descriptions = $route->where('name',$request->path())->first() && $route->where('name',$request->path())->first()->descriptions?
            $route->where('name',$request->path())->first()->descriptions->first():null;
        $menus = $route->where('name','users/social')->first() && $route->where('name','users/social')?
            $route->where('name','users/social')->first()->menus:null;
        $wallet = Wallet::all($users);
        // dd($socials);
        return Inertia::render('Users/Admin/Public/social-show',['cart'=>[ 'products' => $cart->products,'count' => $cart->count,
        'price' => $cart->price,'discount'=> $cart->discount,'coupon' => $cart->coupon,'total' => $cart->total,
        'tax'=> $cart->tax,'col'=>$cart->col,'payment'=>$cart->payment,'balance'=>$cart->balance],'alert'=>$alert,'users' => $users,'socials'=> $socials,
            'notifications'=> $notifications,'companies' => $companies,'descriptions'=>$descriptions,'menus'=>$menus,
            'user' => $user,'path'=>'users/social','wallet'=>$wallet]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request,User $user,Company $company,Route $route,Social $social,$id)
    {
        Gate::authorize('create', $social);
        $oldCart = $request->session()->has('cart') ? $request->session()->get('cart'):null;
        $cart = new Cart($oldCart);
        $users = $user->with(['image' => fn ($q) => $q->where('status', 4)])->with('file')->with('profile')->with('roles')->find(auth()->user()->id);
        $notifications = $users->unreadnotifications;
        $alert = $request->session()->has('alert') ? $request->session()->get('alert'):null;
        $socials = $social->with('menu')->find($id);
        $companies = $user->with('image')->first();
        $descriptions = $route->where('name','route(socialAdmin.edit)')->first() && $route->where('name','route(socialAdmin.edit)')->first()->descriptions?
            $route->where('name','route(socialAdmin.edit)')->first()->descriptions->first():null;
        $menus = $route->where('name','route(socialAdmin.edit)')->first() && $route->where('name','route(socialAdmin.edit)')->first()?
            $route->where('name','route(socialAdmin.edit)')->first()->menus:null;
        $wallet = Wallet::all($users);
        
        return Inertia::render('Users/Admin/Public/social-edit',['users' => $users,'alert' => $alert,'socials'=> $socials,'menus'=>$menus,
        'notifications'=> $notifications,'companies' => $companies,'descriptions'=>$descriptions,'wallet'=>$wallet,
        'cart'=>[ 'products' => $cart->products,'count' => $cart->count,'price' => $cart->price,'discount'=> $cart->discount,'coupon' => $cart->coupon,'total' => $cart->total,
            'tax'=> $cart->tax,'col'=>$cart->col,'payment'=>$cart->payment,'balance'=>$cart->balance],]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id,Social $social,Request $request)
    {

        $social = $social->findOrfail($id);

        Gate::authorize('create',$social);

        // $request->validate([
        //     'id'=>'required'
        // ]);
        $socials = $social->find($id)->update([
            'user_id'=>auth()->user()->id,
            'status'=>3
        ]);

        if($socials)
        {
            $request->session()->flash(
                'alert',[
                    'title'=>'لینک!',
                    'text'=> 'باموفقیت بروز رسانی انجام شد.',
                    'icon'=> 'success',
                    'button' => 'ok'
                ]);

            return redirect()->back();
        }
        else
        {
            $request->session()->flash(
                'alert',[
                    'title'=>'لینک!',
                    'text'=> 'بروز رسانی انجام نشد. مجدد تلاش نمایید.',
                    'icon'=> 'error',
                    'button' => 'ok'
                ]);

            return redirect()->back();
        }
    }
}
