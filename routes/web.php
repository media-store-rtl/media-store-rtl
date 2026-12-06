<?php

use App\Http\Middleware\Check404;
use App\Http\Middleware\Check503;
use Illuminate\Support\Facades\Route;
use App\Models\WebDesign;
use App\Models\Tarahi;
use App\Models\Product;
use App\Models\User;
use App\Models\Blog;
use App\Models\AccountingSubscriptionPlan;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SikllController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FactorController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TarahiController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\IdentityController;
use App\Http\Controllers\BankAdminController;
use App\Http\Controllers\BlogAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestCartController;
use App\Http\Controllers\LinkAdminController;
use App\Http\Controllers\ReqTarahiController;
use App\Http\Controllers\UserModirController;
use App\Http\Controllers\AboutHesabdariController;
use App\Http\Controllers\NamadAdminController;
use App\Http\Controllers\OrderModirController;
use App\Http\Controllers\SikllAdminController;
use App\Http\Controllers\DescriptionController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\OrderSellerController;
use App\Http\Controllers\ReqDesignerController;
use App\Http\Controllers\SocialAdminController;
use App\Http\Controllers\TarahiAdminController;
use App\Http\Controllers\CommentAdminController;
use App\Http\Controllers\DepositAdminController;
use App\Http\Controllers\GuestCommentController;
use App\Http\Controllers\GuestProfileController;
use App\Http\Controllers\GuestSupportController;
use App\Http\Controllers\NetworkAdminController;
use App\Http\Controllers\PaymentAdminController;
use App\Http\Controllers\PaymentModirController;
use App\Http\Controllers\ProductAdminController;
use App\Http\Controllers\SocialPublishController;
use App\Http\Controllers\ProfileAdminController;
use App\Http\Controllers\ShopCheckoutController;
use App\Http\Controllers\SupportAdminController;
use App\Http\Controllers\DiscountAdminController;
use App\Http\Controllers\IdentityAdminController;
use App\Http\Controllers\SupportSellerController;
use App\Http\Controllers\WebsiteDesignController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\CafeAdminController;
use App\Http\Controllers\TarahiDesignerController;
use App\Http\Controllers\WebDesignAdminController;
use App\Http\Controllers\DiscountVisitorController;
use App\Http\Controllers\NewsletterAdminController;
use App\Http\Controllers\TermsConditionsController;
use App\Http\Controllers\TermsSellerController;
use App\Http\Controllers\WebsiteTemplatesController;
use App\Http\Controllers\GuestTarahiCommentController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ContractController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ChartsController;
use App\Http\Controllers\DataBaseController;
use App\Http\Controllers\AccountingSubscriptionPlanAdminController;
use App\Http\Controllers\AccountingSubscriptionPlanController;
use App\Http\Controllers\AccountingSsoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/accounting/sso/start', [AccountingSsoController::class, 'start'])->name('accounting.sso.start');
});

Route::get('/accounting/sso/logout', [AccountingSsoController::class, 'logout'])
    ->name('accounting.sso.logout');

Route::post('/accounting/sso/exchange', [AccountingSsoController::class, 'exchange'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('accounting.sso.exchange');

Route::get('/sitemap.xml', function (Product $product, Blog $blog, WebDesign $webDesign, Tarahi $tarahi, User $user, AccountingSubscriptionPlan $accountingPlan) {
    $urls = [
        ['loc' => url('/')],
        ['loc' => url('/website-templates')],
        ['loc' => url('/website-design')],
        ['loc' => url('/blog')],
        ['loc' => url('/project')],
        ['loc' => url('/cafe-net')],
        ['loc' => url('/form')],
        ['loc' => url('/about')],
        ['loc' => url('/about-hesabdari')],
        ['loc' => url('/faq')],
        ['loc' => url('/privacy')],
        ['loc' => url('/terms-conditions')],
        ['loc' => url('/terms-seller')],
        ['loc' => url('/accounting-plan')],
        ['loc' => url('/charts-xauusd')],
    ];

    $product->whereIn('status', [4, 5])
        ->whereHas('group', fn ($query) => $query->where('name', 'قالب'))
        ->whereNotNull('slug')
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($products) use (&$urls) {
            foreach ($products as $item) {
                $urls[] = [
                    'loc' => url('/website-templates/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $blog->where('status', 4)
        ->whereNotNull('slug')
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($blogs) use (&$urls) {
            foreach ($blogs as $item) {
                $urls[] = [
                    'loc' => url('/blog/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });


    $product->whereIn('status', [4, 5])
        ->whereHas('group', fn ($query) => $query->where('name', 'فرم'))
        ->whereNotNull('slug')
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($products) use (&$urls) {
            foreach ($products as $item) {
                $urls[] = [
                    'loc' => url('/form/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $tarahi->whereIn('status', [3, 4, 6])
        ->whereNotNull('slug')
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($items) use (&$urls) {
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/project/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $tarahi->whereIn('status', [3, 4, 6])
        ->whereNotNull('slug')
        ->whereHas('group', fn ($query) => $query->where('name', 'کافی نت'))
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($items) use (&$urls) {
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/cafe-net/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $user->whereNotNull('user_name')
        ->where('user_name', '!=', '')
        ->select(['id', 'user_name', 'updated_at'])
        ->chunkById(500, function ($users) use (&$urls) {
            foreach ($users as $item) {
                $urls[] = [
                    'loc' => url('/guest-profile/' . rawurlencode($item->user_name)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $webDesign->where('status', 4)
        ->whereNotNull('slug')
        ->whereHas('group', fn ($query) => $query->where('name', 'پلن طراحی سایت'))
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($items) use (&$urls) {
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/website-design/' . rawurlencode($item->slug)),
                    'lastmod' => $item->updated_at ?? now(),
                ];
            }
        });

    $accountingPlan->where('status', 4)
        ->whereNotNull('slug')
        ->select(['id', 'slug', 'updated_at'])
        ->chunkById(500, function ($plans) use (&$urls) {
            foreach ($plans as $plan) {
                $urls[] = [
                    'loc' => url('/accounting-plan/' . rawurlencode($plan->slug)),
                    'lastmod' => $plan->updated_at ?? now(),
                ];
            }
        });

    $urls = collect($urls)->unique('loc')->values()->all();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($urls as $item) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
        if (!empty($item['lastmod'])) {
            $lastmod = $item['lastmod'] instanceof \DateTimeInterface
                ? $item['lastmod']
                : \Illuminate\Support\Carbon::parse($item['lastmod']);
            $xml .= '    <lastmod>' . $lastmod->toAtomString() . "</lastmod>\n";
        }
        $xml .= "  </url>\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');


Route::resource('/', GuestController::class);
Route::resource('/website-templates',WebsiteTemplatesController::class);
Route::get('website-templates/{id}/comment',[GuestCommentController::class,'show'])->name('guest_comment.show');
Route::get('website-templates/{id}/support',[GuestSupportController::class,'show'])->name('guest_support.show');

Route::resource('/website-design',WebsiteDesignController::class);
Route::get('website-design/{id}/comment',[GuestTarahiCommentController::class,'show'])->name('guest_tarahi_comment.show')->middleware(Check404::class);
Route::resource('/guest-cart', GuestCartController::class);
Route::resource('/shop-checkout', ShopCheckoutController::class)->middleware('auth');
Route::resource('/cart', CartController::class);
Route::resource('/terms-conditions', TermsConditionsController::class);
Route::resource('/privacy', PrivacyController::class);
Route::resource('/faq', FaqController::class);
Route::resource('/terms-seller', TermsSellerController::class);
Route::resource('/guest-profile',GuestProfileController::class);//->middleware(Check404::class);
Route::resource('/guest-support',GuestSupportController::class);
Route::resource('/blog',BlogController::class);
Route::resource('/form', FormController::class);
Route::resource('/about', AboutController::class);
Route::resource('/about-hesabdari', AboutHesabdariController::class);
Route::get('/accounting-plan', [AccountingSubscriptionPlanController::class, 'index'])->name('accounting.plan');
Route::get('/accounting-plan/{slug}', [AccountingSubscriptionPlanController::class, 'show'])->name('accounting.plan.show');
// Route::get('/artisan/{id}', function($id){artisan::call($id);});
Route::resource('/project', ProjectController::class);
Route::resource('/cafe-net',CafeController::class);
Route::resource('/charts-xauusd', ChartsController::class);

Route::prefix('users')->group(function()
{
    Route::middleware(['auth','verified'])->group(function()
    {
        //buyer
        Route::resource('/dashboard', DashboardController::class); //->middleware('verified')
        Route::resource('/support',SupportController::class);
        Route::resource('/order', OrderController::class);
        Route::resource('/bank', BankController::class);
        Route::resource('/payment', PaymentController::class);
        Route::resource('/profile', ProfileController::class)->middleware('password.confirm');
        Route::resource('/download', DownloadController::class);
        Route::resource('/comment', CommentController::class);
        Route::resource('/favorite', FavoriteController::class);
        Route::resource('/discount', DiscountController::class);
        Route::resource('/menu', MenuController::class);
        Route::resource('/section', SectionController::class);
        Route::resource('/user', UserController::class);
        Route::resource('/tarahi', TarahiController::class);
        Route::resource('/page', PageController::class);
        Route::resource('/factor', FactorController::class);
        Route::resource('/link', LinkController::class);
        Route::resource('/network', NetworkController::class)->middleware('password.confirm');
        Route::resource('/social', SocialController::class)->middleware('password.confirm');
        Route::resource('/description', DescriptionController::class);
        Route::resource('/reqTarahi', ReqTarahiController::class);
        Route::resource('/rate', RateController::class);
        Route::resource('/table', TableController::class);
        Route::resource('/identity', IdentityController::class);
        Route::resource('/sikll', SikllController::class);
        Route::resource('/route', RouteController::class);

        Route::resource('/installment',InstallmentController::class);
        Route::match(['GET', 'POST'], '/verify', [PaymentController::class, 'verify'])
        ->withoutMiddleware([VerifyCsrfToken::class])->name('verify');

        Route::get('/download/create',[DownloadController::class ,'create'])->name('download.create')->middleware('signed');

        //seller
        Route::resource('/product', ProductController::class);
        Route::resource('/supportSeller',SupportSellerController::class);
        Route::resource('/discountVisitor', DiscountVisitorController::class);
        Route::resource('/orderSeller', OrderSellerController::class);


        //designer
        Route::resource('/tarahiDesigner', TarahiDesignerController::class);
        Route::resource('/reqDesigner', ReqDesignerController::class);

        //admin
        Route::resource('/supportAdmin',SupportAdminController::class);
        Route::resource('/company', CompanyController::class);
        Route::resource('/bankAdmin', BankAdminController::class);
        Route::resource('/paymentAdmin', PaymentAdminController::class);
        Route::resource('/profileAdmin', ProfileAdminController::class);
        Route::resource('/commentAdmin',CommentAdminController::class);
        Route::resource('/discountAdmin', DiscountAdminController::class);
        Route::resource('/productAdmin',ProductAdminController::class);
        Route::post('/productAdmin/{product}/social-publish', [SocialPublishController::class, 'product'])->name('productAdmin.social-publish');
        Route::post('/blogAdmin/{blog}/social-publish', [SocialPublishController::class, 'blog'])->name('blogAdmin.social-publish');
        Route::resource('/accountingSubscriptionAdmin', AccountingSubscriptionPlanAdminController::class);
        Route::resource('/tarahiAdmin', TarahiAdminController::class);
        Route::resource('/newsletterAdmin', NewsletterAdminController::class);
        Route::resource('/linkAdmin', LinkAdminController::class);
        Route::resource('/networkAdmin', NetworkAdminController::class);
        Route::put('/socialAdmin/settings', [SocialAdminController::class, 'saveSettings'])->name('socialAdmin.settings');
        Route::post('/socialAdmin/test-connection/{channel}', [SocialAdminController::class, 'testConnection'])->name('socialAdmin.test-connection');
        Route::resource('/socialAdmin', SocialAdminController::class);
        Route::resource('/identityAdmin', IdentityAdminController::class);
        Route::resource('/sikllAdmin', SikllAdminController::class);
        Route::resource('/blogAdmin',BlogAdminController::class);
        Route::resource('/webdesign',WebDesignAdminController::class);
        Route::resource('/namadAdmin',NamadAdminController::class);
        Route::resource('/depositAdmin', DepositAdminController::class);
        Route::resource('/session', SessionController::class);
        Route::resource('/coupon', CouponController::class);
        //Route::resource('/webdesign',WebDesignController::class);
        Route::delete('/discountAdmin-destroyAll',[DiscountAdminController::class ,'destroyAll'])->name('discountAdmin.destroyAll');
        Route::resource('/contractAdmin',ContractController::class);
        Route::resource('/cafe-net-admin',CafeAdminController::class);
        //modir
        Route::resource('/paymentModir', PaymentModirController::class);
        Route::resource('/orderModir', OrderModirController::class);
        Route::resource('/userModir', UserModirController::class);
        Route::resource('/dataBase', DataBaseController::class);


    });
});


