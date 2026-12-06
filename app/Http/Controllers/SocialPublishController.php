<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Models\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;

class SocialPublishController extends Controller
{
    public function product(Request $request, Product $product)
    {
        Gate::authorize('create', Product::class);
        return $this->publish($request, $product->load('image'));
    }

    public function blog(Request $request, Blog $blog)
    {
        Gate::authorize('create', Blog::class);
        return $this->publish($request, $blog->load('image'));
    }

    private function publish(Request $request, $content)
    {
        $data = $request->validate([
            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['required', 'in:telegram,instagram'],
            'caption' => ['required', 'string', 'max:4096'],
        ]);

        $results = [];
        foreach (array_unique($data['channels']) as $channel) {
            try {
                $results[$channel] = $channel === 'telegram'
                    ? $this->publishTelegram($content, $data['caption'])
                    : $this->publishInstagram($content, $data['caption']);
            } catch (\Throwable $exception) {
                report($exception);
                $results[$channel] = ['success' => false, 'message' => 'خطای ارتباط با سرویس انتشار'];
            }
        }

        $successCount = collect($results)->where('success', true)->count();
        $total = count($results);
        $details = collect($results)->map(function ($result, $channel) {
            $name = $channel === 'telegram' ? 'تلگرام' : 'اینستاگرام';
            return $name . ': ' . $result['message'];
        })->implode(' | ');
        $message = ($successCount === $total
            ? 'محتوا با موفقیت در شبکه‌های انتخاب‌شده منتشر شد.'
            : ($successCount > 0
                ? 'انتشار در بعضی شبکه‌ها موفق بود.'
                : 'انتشار انجام نشد.'))
            . ' ' . $details;

        $request->session()->flash('alert', [
            'title' => 'انتشار در شبکه‌های اجتماعی',
            'text' => $message,
            'icon' => $successCount === $total ? 'success' : 'error',
            'button' => 'ok',
        ]);
        $request->session()->flash('social_publish_results', $results);

        return redirect()->back();
    }

    private function socialLinkForChannel(string $channel)
    {
        $names = $channel === 'telegram'
            ? ['تلگرام', 'Telegram']
            : ['اینستاگرام', 'Instagram'];

        $social = Social::query()
            ->where('user_id', auth()->id())
            ->whereHas('menu', function ($query) use ($names) {
                $query->where(function ($nested) use ($names) {
                    foreach ($names as $name) {
                        $nested->orWhere('name', 'like', '%' . $name . '%');
                    }
                });
            })
            ->with('links')
            ->first();

        return $social?->links;
    }

    private function publishTelegram($content, string $caption): array
    {
        $link = $this->socialLinkForChannel('telegram');
        $token = $link?->social_token ?: config('services.telegram.bot_token');
        $chatId = $link?->social_id ?: config('services.telegram.chat_id');
        if (!$token || !$chatId) {
            return ['success' => false, 'message' => 'توکن ربات یا شناسه کانال تلگرام تنظیم نشده است.'];
        }

        $image = $content->image;
        if ($image && mb_strlen($caption) > 1024) {
            return ['success' => false, 'message' => 'کپشن عکس تلگرام نباید بیشتر از ۱۰۲۴ نویسه باشد.'];
        }

        $endpoint = "https://api.telegram.org/bot{$token}/";
        $response = $image
            ? Http::timeout(30)->asForm()->post($endpoint . 'sendPhoto', [
                'chat_id' => $chatId,
                'photo' => url('/storage/' . ltrim($image->url, '/')),
                'caption' => $caption,
            ])
            : Http::timeout(30)->asForm()->post($endpoint . 'sendMessage', [
                'chat_id' => $chatId,
                'text' => $caption,
            ]);

        if (!$response->successful() || !$response->json('ok')) {
            return ['success' => false, 'message' => $response->json('description', 'خطای تلگرام')];
        }

        return ['success' => true, 'message' => 'در تلگرام منتشر شد.'];
    }

    private function publishInstagram($content, string $caption): array
    {
        $link = $this->socialLinkForChannel('instagram');
        $userId = $link?->social_id ?: config('services.instagram.user_id');
        $token = $link?->social_token ?: config('services.instagram.access_token');
        $version = config('services.instagram.graph_version', 'v27.0');
        if (!$userId || !$token) {
            return ['success' => false, 'message' => 'اتصال رسمی اینستاگرام هنوز پیکربندی نشده است.'];
        }

        $image = $content->image;
        if (!$image) {
            return ['success' => false, 'message' => 'برای انتشار در اینستاگرام، محتوا باید تصویر داشته باشد.'];
        }

        if (mb_strlen($caption) > 2200) {
            return ['success' => false, 'message' => 'کپشن اینستاگرام نباید بیشتر از ۲۲۰۰ نویسه باشد.'];
        }

        $imageUrl = url('/storage/' . ltrim($image->url, '/'));
        $imageUrlParts = parse_url($imageUrl);
        if (($imageUrlParts['scheme'] ?? null) !== 'https' || empty($imageUrlParts['host'])) {
            return ['success' => false, 'message' => 'نشانی تصویر باید HTTPS باشد و بدون ورود به حساب از اینترنت قابل دسترس باشد.'];
        }

        $baseUrl = "https://graph.facebook.com/{$version}/{$userId}";
        $container = Http::timeout(30)->asForm()->post($baseUrl . '/media', [
            'image_url' => $imageUrl,
            'caption' => $caption,
            'access_token' => $token,
        ]);

        if (!$container->successful() || !$container->json('id')) {
            return ['success' => false, 'message' => $container->json('error.message', 'ساخت پست اینستاگرام ناموفق بود.')];
        }

        // Meta processes the image asynchronously. Do not publish the container
        // until its status is FINISHED.
        $containerId = $container->json('id');
        $containerReady = false;
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $statusResponse = Http::timeout(15)->get($baseUrl . '/' . $containerId, [
                'fields' => 'status_code',
                'access_token' => $token,
            ]);

            if (!$statusResponse->successful()) {
                return ['success' => false, 'message' => 'بررسی وضعیت تصویر در اینستاگرام ناموفق بود.'];
            }

            $status = $statusResponse->json('status_code');
            if ($status === 'FINISHED') {
                $containerReady = true;
                break;
            }

            if ($status === 'ERROR' || $status === 'EXPIRED') {
                return ['success' => false, 'message' => 'پردازش تصویر توسط اینستاگرام ناموفق بود.'];
            }

            usleep(2000000);
        }

        if (!$containerReady) {
            return ['success' => false, 'message' => 'پردازش تصویر اینستاگرام بیش از حد طول کشید؛ دوباره تلاش کنید.'];
        }

        $published = Http::timeout(30)->asForm()->post($baseUrl . '/media_publish', [
            'creation_id' => $containerId,
            'access_token' => $token,
        ]);

        if (!$published->successful() || !$published->json('id')) {
            return ['success' => false, 'message' => $published->json('error.message', 'انتشار پست اینستاگرام ناموفق بود.')];
        }

        return ['success' => true, 'message' => 'در اینستاگرام منتشر شد.'];
    }
}
