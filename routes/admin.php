<?php

use App\Modules\Admin\Http\Controllers\BannerController;
use App\Modules\Admin\Http\Controllers\BrandController;
use App\Modules\Admin\Http\Controllers\CategoryController;
use App\Modules\Admin\Http\Controllers\ContactController;
use App\Modules\Admin\Http\Controllers\FooterController;
use App\Modules\Admin\Http\Controllers\HomeHeroController;
use App\Modules\Admin\Http\Controllers\CouponController;
use App\Modules\Admin\Http\Controllers\CourierController;
use App\Modules\Admin\Http\Controllers\DashboardController;
use App\Modules\Admin\Http\Controllers\FinanceController;
use App\Modules\Admin\Http\Controllers\OrderController as AdminOrderController;
use App\Modules\Admin\Http\Controllers\ProductController;
use App\Modules\Admin\Http\Controllers\OfferController;
use App\Modules\Admin\Http\Controllers\PartnerController;
use App\Modules\Admin\Http\Controllers\NotificationController as AdminNotificationController;
use App\Modules\Admin\Http\Controllers\ProductImportController;
use App\Modules\Admin\Http\Controllers\ReportController;
use App\Modules\Admin\Http\Controllers\ReviewController;
use App\Modules\Admin\Http\Controllers\ShipmentController;
use App\Modules\Admin\Http\Controllers\SupportTicketController as AdminSupportTicketController;
use App\Modules\Admin\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes (Blade, session-based auth)
|--------------------------------------------------------------------------
| Prefix: /admin
| Middleware: web, auth, admin.role (only allowed roles can access)
|
| For role-specific routes use Spatie's middleware, e.g.:
|   Route::get('/settings', ...)->middleware('role:super_admin');
*/

Route::middleware(['auth', 'admin.role'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->names('categories')->except(['show']);
    Route::resource('brands', BrandController::class)->names('brands')->except(['show']);
    Route::resource('products', ProductController::class)->names('products');

    Route::post('products/{product}/stock', [ProductController::class, 'stock'])->name('products.stock');
    Route::post('products/{product}/gallery', [ProductController::class, 'galleryStore'])->name('products.gallery.store');
    Route::put('products/{product}/gallery/reorder', [ProductController::class, 'galleryReorder'])->name('products.gallery.reorder');
    Route::delete('products/{product}/gallery/{media}', [ProductController::class, 'galleryDestroy'])->name('products.gallery.destroy');

    Route::get('products-import', [ProductImportController::class, 'index'])->name('products.import.index');
    Route::post('products-import', [ProductImportController::class, 'store'])->name('products.import.store');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('orders/{order}/fulfillment', [AdminOrderController::class, 'updateFulfillment'])->name('orders.fulfillment');

    Route::get('finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('finance/payments', [FinanceController::class, 'payments'])->name('finance.payments');
    Route::post('finance/payments', [FinanceController::class, 'storePayment'])->name('finance.payment.store');
    Route::post('finance/payments/{payment}/status', [FinanceController::class, 'updatePaymentStatus'])->name('finance.payment.status');
    Route::get('finance/invoices', [FinanceController::class, 'invoices'])->name('finance.invoices');
    Route::get('finance/invoices/{invoice}', [FinanceController::class, 'showInvoice'])->name('finance.invoice.show');
    Route::get('finance/invoices/{invoice}/download', [FinanceController::class, 'downloadInvoice'])->name('finance.invoice.download');
    Route::post('finance/invoices/{invoice}/regenerate', [FinanceController::class, 'regenerateInvoicePdf'])->name('finance.invoice.regenerate');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/excel/{type}', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/export/pdf/{type}', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

    Route::get('shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::post('shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])->name('shipments.status');
    Route::post('shipments/{shipment}/tracking', [ShipmentController::class, 'updateTracking'])->name('shipments.tracking');

    Route::get('couriers', [CourierController::class, 'index'])->name('couriers.index');
    Route::get('couriers/create', [CourierController::class, 'create'])->name('couriers.create');
    Route::post('couriers', [CourierController::class, 'store'])->name('couriers.store');
    Route::get('couriers/{courier}/edit', [CourierController::class, 'edit'])->name('couriers.edit');
    Route::put('couriers/{courier}', [CourierController::class, 'update'])->name('couriers.update');

    Route::get('marketing/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::get('marketing/coupons/create', [CouponController::class, 'create'])->name('coupons.create');
    Route::post('marketing/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::get('marketing/coupons/{coupon}/edit', [CouponController::class, 'edit'])->name('coupons.edit');
    Route::put('marketing/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');

    Route::resource('banners', BannerController::class)->names('banners')->except(['show']);
    Route::post('banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');
    Route::post('banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');

    Route::resource('partners', PartnerController::class)->names('partners')->except(['show']);
    Route::post('partners/{partner}/toggle', [PartnerController::class, 'toggle'])->name('partners.toggle');
    Route::post('partners/reorder', [PartnerController::class, 'reorder'])->name('partners.reorder');

    Route::resource('contacts', ContactController::class)->names('contacts')->except(['show']);
    Route::post('contacts/{contact}/toggle', [ContactController::class, 'toggle'])->name('contacts.toggle');
    Route::post('contacts/reorder', [ContactController::class, 'reorder'])->name('contacts.reorder');

    Route::get('home-hero', [HomeHeroController::class, 'edit'])->name('home-hero.edit');
    Route::put('home-hero', [HomeHeroController::class, 'update'])->name('home-hero.update');

    Route::get('footer', [FooterController::class, 'edit'])->name('footer.edit');
    Route::put('footer/settings', [FooterController::class, 'updateSettings'])->name('footer.settings.update');
    Route::get('footer/links/create', [FooterController::class, 'createLink'])->name('footer.links.create');
    Route::post('footer/links', [FooterController::class, 'storeLink'])->name('footer.links.store');
    Route::get('footer/links/{footerLink}/edit', [FooterController::class, 'editLink'])->name('footer.links.edit');
    Route::put('footer/links/{footerLink}', [FooterController::class, 'updateLink'])->name('footer.links.update');
    Route::delete('footer/links/{footerLink}', [FooterController::class, 'destroyLink'])->name('footer.links.destroy');
    Route::post('footer/links/{footerLink}/toggle', [FooterController::class, 'toggleLink'])->name('footer.links.toggle');
    Route::post('footer/links/reorder', [FooterController::class, 'reorderLinks'])->name('footer.links.reorder');

    Route::get('marketing/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::get('marketing/offers/create', [OfferController::class, 'create'])->name('offers.create');
    Route::post('marketing/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::get('marketing/offers/{offer}/edit', [OfferController::class, 'edit'])->name('offers.edit');
    Route::put('marketing/offers/{offer}', [OfferController::class, 'update'])->name('offers.update');

    Route::get('wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [AdminNotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');
    Route::get('support', [AdminSupportTicketController::class, 'index'])->name('support.index');
    Route::get('support/{ticket}', [AdminSupportTicketController::class, 'show'])->name('support.show');
    Route::put('support/{ticket}', [AdminSupportTicketController::class, 'update'])->name('support.update');
    Route::post('support/{ticket}/reply', [AdminSupportTicketController::class, 'reply'])->name('support.reply');
    Route::post('support/{ticket}/internal-note', [AdminSupportTicketController::class, 'internalNote'])->name('support.internal-note');
});
