<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with(['category:id,name,slug', 'brand:id,name,slug', 'media']);

        $searchScope = $request->input('search_scope', 'all');
        if (in_array($searchScope, ['instruments', 'materials'], true)) {
            $needle = $searchScope === 'instruments' ? 'instrument' : 'material';
            $query->whereHas('category', function ($qb) use ($needle) {
                $qb->where('slug', 'like', '%'.$needle.'%')
                    ->orWhere('name', 'like', '%'.$needle.'%')
                    ->orWhereHas('parent', fn ($p) => $p->where('slug', 'like', '%'.$needle.'%')
                        ->orWhere('name', 'like', '%'.$needle.'%'));
            });
        }

        if ($searchScope === 'brands') {
            if ($request->filled('search')) {
                $q = '%'.$request->input('search').'%';
                $query->whereHas('brand', fn ($qb) => $qb->where('name', 'like', $q)->orWhere('slug', 'like', $q));
            } else {
                $query->whereNotNull('brand_id');
            }
        } elseif ($request->filled('search')) {
            $q = '%'.$request->input('search').'%';
            $query->where(function ($qb) use ($q) {
                $qb->where('name', 'like', $q)
                    ->orWhere('sku', 'like', $q)
                    ->orWhere('short_description', 'like', $q)
                    ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $q));
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        if ($request->filled('category_slug')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->input('category_slug')));
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->input('brand_id'));
        }
        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }
        if ($request->filled('is_premium')) {
            $query->where('is_premium', $request->boolean('is_premium'));
        }

        $sort = $request->input('sort', 'sort_order');
        $dir = $request->input('dir', 'asc');
        $allowed = ['name', 'price', 'created_at', 'sort_order'];
        if (in_array($sort, $allowed, true)) {
            $query->orderBy($sort, $dir === 'desc' ? 'desc' : 'asc');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = \App\Models\Category::where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->get(['id', 'name', 'slug']);
        $brands = \App\Models\Brand::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);

        return view('store.products.index', compact('products', 'categories', 'brands'));
    }

    public function show(string $product): View
    {
        $model = ctype_digit($product)
            ? Product::where('id', $product)
            : Product::where('slug', $product);
        $model = $model->where('is_active', true)
            ->with(['category', 'brand', 'media', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->firstOrFail();

        $related = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $model->id)
            ->where(function ($q) use ($model) {
                if ($model->category_id) {
                    $q->where('category_id', $model->category_id);
                } else {
                    $q->whereNotNull('id');
                }
            })
            ->with('media')
            ->limit(4)
            ->get();

        $reviews = $model->approvedReviews()->with('user:id,name')->orderByDesc('created_at')->limit(10)->get();

        return view('store.products.show', ['product' => $model, 'related' => $related, 'reviews' => $reviews]);
    }
}
