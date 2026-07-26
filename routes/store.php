<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\BranchesController;
use App\Http\Controllers\Store\EventsController;
use App\Http\Controllers\Store\LegalController;
use App\Http\Controllers\Store\NewsletterController;
use App\Http\Controllers\Store\PartnerController as StorePartnerController;
use App\Http\Controllers\Store\OffersController;
use App\Http\Controllers\Store\ProductController as StoreProductController;
use App\Http\Controllers\Store\SupportController;
use App\Http\Controllers\Store\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Store (E-Commerce Front-End)
|--------------------------------------------------------------------------
| Prefix: none. Names: home, products.*, cart.*, checkout.*, account.*, etc.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [StoreProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [StoreProductController::class, 'show'])->name('products.show')->where('product', '[0-9]+|[\w\-]+');

Route::get('/offers', [OffersController::class, 'index'])->name('offers.index');
Route::get('/partners', [StorePartnerController::class, 'index'])->name('partners.index');
Route::get('/events', [EventsController::class, 'index'])->name('events.index');
Route::get('/branches', [BranchesController::class, 'index'])->name('branches.index');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('newsletter.store');

Route::middleware('auth')->group(function (): void {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/account', fn () => redirect()->route('account.orders'));
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'orderShow'])->name('account.orders.show');
    Route::get('/account/wishlist', [AccountController::class, 'wishlist'])->name('account.wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/account/reviews', [AccountController::class, 'reviews'])->name('account.reviews');

    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
});

Route::get('/support', [SupportController::class, 'create'])->name('support.create');
