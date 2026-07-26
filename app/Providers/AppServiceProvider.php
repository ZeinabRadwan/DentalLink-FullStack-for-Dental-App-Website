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

            $headerSettings = null;
            $headerNavLinks = collect();
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('header_settings')) {
                    $headerSettings = \App\Models\HeaderSetting::current();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('header_nav_links')) {
                    $headerNavLinks = \App\Models\HeaderNavLink::active()->ordered()->get();
                }
            } catch (\Throwable $e) {
                $headerSettings = null;
                $headerNavLinks = collect();
            }
            if ($headerNavLinks->isEmpty()) {
                $headerNavLinks = collect([
                    (object) ['label' => 'Home', 'resolvedUrl' => route('home'), 'isActiveRoute' => request()->routeIs('home')],
                    (object) ['label' => 'Products', 'resolvedUrl' => route('products.index'), 'isActiveRoute' => request()->routeIs('products.*')],
                    (object) ['label' => 'Brands', 'resolvedUrl' => route('partners.index'), 'isActiveRoute' => request()->routeIs('partners.*')],
                    (object) ['label' => 'Offers', 'resolvedUrl' => route('offers.index'), 'isActiveRoute' => request()->routeIs('offers.*')],
                    (object) ['label' => 'Events', 'resolvedUrl' => route('events.index'), 'isActiveRoute' => request()->routeIs('events.*')],
                    (object) ['label' => 'Branches', 'resolvedUrl' => route('branches.index'), 'isActiveRoute' => request()->routeIs('branches.*')],
                    (object) ['label' => 'Reviews', 'resolvedUrl' => url('/#reviews'), 'isActiveRoute' => false],
                    (object) ['label' => 'About Us', 'resolvedUrl' => url('/#why-dental-link'), 'isActiveRoute' => false],
                ]);
            }
            $view->with('headerSettings', $headerSettings);
            $view->with('headerNavLinks', $headerNavLinks);
        });
    }
}
