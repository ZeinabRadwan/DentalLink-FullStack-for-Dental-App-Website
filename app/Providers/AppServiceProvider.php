<?php

namespace App\Providers;

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Notification::extend('fcm', function () {
            return new \App\Notifications\Channels\FcmChannel();
        });

        View::composer('store.layouts.app', function ($view) {
            $view->with('cartCount', auth()->check()
                ? (auth()->user()->cart?->items()->count() ?? 0)
                : 0);
            $view->with('wishlistCount', auth()->check()
                ? auth()->user()->wishlistItems()->count()
                : 0);
            $view->with('wishlistProductIds', auth()->check()
                ? auth()->user()->wishlistItems()->pluck('product_id')->all()
                : []);
            $floatingContacts = \App\Models\Contact::active()->ordered()->get();
            $view->with('floatingContacts', $floatingContacts);

            $navCallPhone = null;
            $callContact = $floatingContacts->firstWhere('type', 'call');
            if ($callContact?->link) {
                $navCallPhone = preg_replace('/^tel:/i', '', $callContact->link);
            }
            if (! $navCallPhone) {
                $settings = \App\Models\FooterSetting::current();
                $navCallPhone = $settings->phone;
            }
            $view->with('navCallPhone', $navCallPhone);

            $view->with('footerSettings', \App\Models\FooterSetting::current());
            $view->with('footerSupportLinks', \App\Models\FooterLink::section(\App\Models\FooterLink::SECTION_SUPPORT)->active()->ordered()->get());
            $view->with('footerExploreLinks', \App\Models\FooterLink::section(\App\Models\FooterLink::SECTION_EXPLORE)->active()->ordered()->get());
            $view->with('footerSocialLinks', \App\Models\FooterLink::section(\App\Models\FooterLink::SECTION_SOCIAL)->active()->ordered()->get());
        });
    }
}
