<?php

use App\Modules\Api\Http\Controllers\V1\AuthController;
use App\Modules\Api\Http\Controllers\V1\CartController as ApiCartController;
use App\Modules\Api\Http\Controllers\V1\HealthController;
use App\Modules\Api\Http\Controllers\V1\InvoiceController as ApiInvoiceController;
use App\Modules\Api\Http\Controllers\V1\OrderController as ApiOrderController;
use App\Modules\Api\Http\Controllers\V1\PaymentController as ApiPaymentController;
use App\Modules\Api\Http\Controllers\V1\CourierController as ApiCourierController;
use App\Modules\Api\Http\Controllers\V1\MarketingController as ApiMarketingController;
use App\Modules\Api\Http\Controllers\V1\OfferController as ApiOfferController;
use App\Modules\Api\Http\Controllers\V1\NotificationController as ApiNotificationController;
use App\Modules\Api\Http\Controllers\V1\ProductController;
use App\Modules\Api\Http\Controllers\V1\ReportController as ApiReportController;
use App\Modules\Api\Http\Controllers\V1\ReviewController as ApiReviewController;
use App\Modules\Api\Http\Controllers\V1\ShipmentController as ApiShipmentController;
use App\Modules\Api\Http\Controllers\V1\SupportTicketController as ApiSupportTicketController;
use App\Modules\Api\Http\Controllers\V1\WishlistController as ApiWishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| DentalLink REST API (Mobile) - Sanctum token auth
|--------------------------------------------------------------------------
| Prefix: /api/v1
| Middleware: accept.json (force JSON), throttle.api (rate limit from config)
*/

Route::prefix('v1')->name('api.v1.')->middleware(['accept.json', 'throttle.api'])->group(function (): void {
    // Public
    Route::get('/health', [HealthController::class, 'index'])->name('health');

    // Payment methods (public)
    Route::get('/payment-methods', [ApiPaymentController::class, 'methods'])->name('payment-methods');

    // Couriers (public)
    Route::get('/couriers', [ApiCourierController::class, 'index'])->name('couriers.index');

    // Offers (public: list active offers)
    Route::get('/offers', [ApiOfferController::class, 'index'])->name('offers.index');

    // Products (public: listing & details)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show')->where('product', '[0-9]+|[\w\-]+');
    Route::get('/products/{product}/reviews', [ApiReviewController::class, 'index'])->name('products.reviews.index')->where('product', '[0-9]+|[\w\-]+');

    // Auth (public)
    Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

    // Protected (Sanctum)
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/auth/user', [AuthController::class, 'user'])->name('auth.user');

        Route::get('/cart', [ApiCartController::class, 'index'])->name('cart.index');
        Route::get('/cart/preview', [ApiCartController::class, 'preview'])->name('cart.preview');
        Route::post('/cart/items', [ApiCartController::class, 'add'])->name('cart.add');
        Route::put('/cart/items/{cartItemId}', [ApiCartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/items/{cartItemId}', [ApiCartController::class, 'remove'])->name('cart.remove');
        Route::delete('/cart', [ApiCartController::class, 'clear'])->name('cart.clear');

        Route::post('/orders', [ApiOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [ApiOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [ApiOrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/payments', [ApiPaymentController::class, 'index'])->name('orders.payments');
        Route::get('/orders/{order}/invoice', [ApiInvoiceController::class, 'show'])->name('orders.invoice');
        Route::get('/orders/{order}/invoice/download', [ApiInvoiceController::class, 'download'])->name('orders.invoice.download');
        Route::get('/orders/{order}/shipments', [ApiShipmentController::class, 'index'])->name('orders.shipments.index');
        Route::get('/orders/{order}/shipments/{shipment}', [ApiShipmentController::class, 'show'])->name('orders.shipments.show');
        Route::get('/coupons/validate', [ApiMarketingController::class, 'validateCoupon'])->name('coupons.validate');
        Route::get('/wishlist', [ApiWishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist', [ApiWishlistController::class, 'add'])->name('wishlist.add');
        Route::delete('/wishlist', [ApiWishlistController::class, 'remove'])->name('wishlist.remove');
        Route::post('/products/{product}/reviews', [ApiReviewController::class, 'store'])->name('products.reviews.store')->where('product', '[0-9]+|[\w\-]+');
        Route::put('/products/{product}/reviews/{review}', [ApiReviewController::class, 'update'])->name('products.reviews.update')->where('product', '[0-9]+|[\w\-]+');
        Route::delete('/products/{product}/reviews/{review}', [ApiReviewController::class, 'destroy'])->name('products.reviews.destroy')->where('product', '[0-9]+|[\w\-]+');
        Route::get('/notifications', [ApiNotificationController::class, 'index'])->name('notifications.index');
        Route::put('/notifications/{id}/read', [ApiNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [ApiNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::put('/user/fcm-token', [ApiNotificationController::class, 'updateFcmToken'])->name('user.fcm-token');
        Route::get('/support-tickets', [ApiSupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::post('/support-tickets', [ApiSupportTicketController::class, 'store'])->name('support-tickets.store');
        Route::get('/support-tickets/{ticket}', [ApiSupportTicketController::class, 'show'])->name('support-tickets.show');
        Route::post('/support-tickets/{ticket}/messages', [ApiSupportTicketController::class, 'addMessage'])->name('support-tickets.messages.store');
        Route::get('/reports', [ApiReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{type}', [ApiReportController::class, 'show'])->name('reports.show');
    });
});
