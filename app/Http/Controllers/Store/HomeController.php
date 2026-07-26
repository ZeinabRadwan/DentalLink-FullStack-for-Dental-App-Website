<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Branch;
use App\Models\HomeEvent;
use App\Models\HomeHeroSetting;
use App\Models\HomeTestimonial;
use App\Models\HomeVideoSetting;
use App\Models\HomeWhyItem;
use App\Models\HomeWhySetting;
use App\Models\Offer;
use App\Models\Partner;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['category:id,name,slug', 'brand:id,name,slug', 'media'])
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $offers = Offer::query()
            ->active()
            ->current()
            ->limit(6)
            ->get();

        $banners = Banner::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();
        $why = HomeWhySetting::current();
        $whyItems = HomeWhyItem::active()->ordered()->get();
        $video = HomeVideoSetting::current();
        $events = HomeEvent::active()->ordered()->limit(6)->get();
        $testimonials = HomeTestimonial::active()->ordered()->limit(8)->get();
        $branches = Branch::active()->ordered()->get();

        return view('store.home', [
            'banners' => $banners,
            'partners' => $partners,
            'hero' => HomeHeroSetting::current(),
            'featured' => $featured,
            'offers' => $offers,
            'why' => $why,
            'whyItems' => $whyItems,
            'video' => $video,
            'events' => $events,
            'testimonials' => $testimonials,
            'branches' => $branches,
        ]);
    }
}
