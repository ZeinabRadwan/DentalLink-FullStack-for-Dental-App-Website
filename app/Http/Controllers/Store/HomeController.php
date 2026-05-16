<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\HomeHeroSetting;
use App\Models\Partner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['category:id,name,slug', 'media'])
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $newArrivals = Product::query()
            ->where('is_active', true)
            ->with(['category:id,name,slug', 'media'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with(['media' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $banners = Banner::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();

        return view('store.home', [
            'banners' => $banners,
            'partners' => $partners,
            'hero' => HomeHeroSetting::current(),
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'categories' => $categories,
        ]);
    }
}
