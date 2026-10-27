<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ProductCsvTemplateController;
use App\Http\Controllers\BasketHandoffController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FenaWebhookController;
use App\Http\Controllers\MollieWebhookController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrderApiController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ShippingDocumentController;
use App\Http\Controllers\ShopifyWebhookController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/sitemap.xml', [SeoController::class, 'sitemapIndex'])->name('seo.sitemap');
Route::get('/sitemap-pages.xml', [SeoController::class, 'sitemapPages'])->name('seo.sitemap.pages');
Route::get('/sitemap-products.xml', [SeoController::class, 'sitemapProducts'])->name('seo.sitemap.products');
Route::get('/sitemap-collections.xml', [SeoController::class, 'sitemapCollections'])->name('seo.sitemap.collections');
Route::get('/sitemap-news.xml', [SeoController::class, 'sitemapNews'])->name('seo.sitemap.news');
Route::get('/feeds/google-merchant.xml', [SeoController::class, 'googleMerchantFeed'])->name('seo.feed.google');
Route::get('/feeds/news.xml', [SeoController::class, 'newsRss'])->name('seo.feed.news');

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/products', [StorefrontController::class, 'products'])->name('products.index');
Route::get('/collections/{category:slug}', [StorefrontController::class, 'category'])->name('categories.show');
Route::get('/products/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/policies/{policy}', [PolicyController::class, 'show'])
    ->whereIn('policy', array_keys(PolicyController::POLICIES))
    ->name('policies.show');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::middleware('guest')->group(function () {
    Route::get('/account/login', [AccountController::class, 'showLogin'])->name('account.login');
    Route::post('/account/login', [AccountController::class, 'login'])->name('account.login.store');
    Route::get('/account/register', [AccountController::class, 'showRegister'])->name('account.register');
    Route::post('/account/register', [AccountController::class, 'register'])->name('account.register.store');
});

Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::get('/profile', [AccountController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
});

Route::get('/affiliates', [AffiliateController::class, 'landing'])->name('affiliates.landing');
Route::get('/affiliates/apply', [AffiliateController::class, 'showSignup'])->name('affiliates.signup');
Route::post('/affiliates/apply', [AffiliateController::class, 'signup'])->name('affiliates.signup.store');
Route::get('/affiliates/login', [AffiliateController::class, 'showLogin'])->name('affiliates.login');
Route::post('/affiliates/login', [AffiliateController::class, 'login'])->name('affiliates.login.store');
Route::post('/affiliates/logout', [AffiliateController::class, 'logout'])->name('affiliates.logout');
Route::middleware('affiliate')->group(function () {
    Route::get('/affiliates/dashboard', [AffiliateController::class, 'dashboard'])->name('affiliates.dashboard');
    Route::get('/affiliates/settings', [AffiliateController::class, 'showSettings'])->name('affiliates.settings');
    Route::put('/affiliates/settings', [AffiliateController::class, 'updateSettings'])->name('affiliates.settings.update');
});

Route::post('/checkout/handoff', [BasketHandoffController::class, 'store'])->name('checkout.handoff.store');
Route::get('/checkout/basket/{token}', [BasketHandoffController::class, 'consume'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('checkout.handoff.consume');

Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/{product:slug}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/discount', [CheckoutController::class, 'quoteDiscount'])->name('checkout.discount');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/pay/{order:order_number}/{token}', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::post('/pay/{order:order_number}/{token}', [CheckoutController::class, 'payStart'])->name('checkout.pay.start');
Route::get('/checkout/fena/{order:order_number}', [CheckoutController::class, 'fenaReturn'])->name('checkout.fena');
Route::get('/checkout/mollie/{order:order_number}/{token}', [CheckoutController::class, 'mollieReturn'])->name('checkout.mollie.return');
Route::get('/checkout/cancel/{order}', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');
Route::post('/api/orders/{orderNumber}/cancel', [OrderApiController::class, 'cancel'])
    ->where('orderNumber', '[A-Za-z0-9\-]+')
    ->name('orders.api.cancel');
Route::delete('/api/orders/{orderNumber}', [OrderApiController::class, 'destroy'])
    ->where('orderNumber', '[A-Za-z0-9\-]+')
    ->name('orders.api.forget');
Route::post('/fena/webhook', FenaWebhookController::class)->name('fena.webhook');
Route::post('/mollie/webhook', MollieWebhookController::class)->name('mollie.webhook');
Route::post('/shopify/webhook', ShopifyWebhookController::class)->name('shopify.webhook');

Route::middleware(['auth', 'can:access-admin'])->group(function () {
    Route::get('/admin/products/csv-template', ProductCsvTemplateController::class)
        ->name('admin.products.csv-template');
    Route::get('/orders/{order}/packing-slip', [ShippingDocumentController::class, 'packingSlip'])
        ->name('orders.packing-slip');
    Route::get('/orders/{order}/shipping-label', [ShippingDocumentController::class, 'label'])
        ->name('orders.shipping-label');
});
