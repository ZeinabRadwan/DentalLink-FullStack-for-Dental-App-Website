<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends BaseApiController
{
    /**
     * List products with filters, sorting, and search. Cached when no search/filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $this->perPage($request);
        $cacheKey = 'api:products:list:' . md5($request->getQueryString() . ':per:' . $perPage);

        $products = $this->remember($cacheKey, config('api.cache.ttl', 300), function () use ($request, $perPage) {
            $query = Product::query()
                ->where('is_active', true)
                ->with(['category:id,name,slug', 'brand:id,name,slug', 'media']);

            if ($request->filled('search')) {
                $q = '%' . $request->input('search') . '%';
                $query->where(function ($qb) use ($q) {
                    $qb->where('name', 'like', $q)
                        ->orWhere('sku', 'like', $q)
                        ->orWhere('short_description', 'like', $q)
                        ->orWhere('description', 'like', $q);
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
            if ($request->filled('brand_slug')) {
                $query->whereHas('brand', fn ($q) => $q->where('slug', $request->input('brand_slug')));
            }
            if ($request->filled('is_featured')) {
                $query->where('is_featured', $request->boolean('is_featured'));
            }
            if ($request->filled('is_premium')) {
                $query->where('is_premium', $request->boolean('is_premium'));
            }

            $sort = $request->input('sort', 'sort_order');
            $dir = $request->input('dir', 'asc');
            $allowedSort = ['name', 'price', 'created_at', 'sort_order'];
            if (in_array($sort, $allowedSort, true)) {
                $query->orderBy($sort, $dir === 'desc' ? 'desc' : 'asc');
            }

            return $query->paginate($perPage);
        });

        return ProductListResource::collection($products);
    }

    /**
     * Product details by id or slug. Eager load only needed relations.
     */
    public function show(string $product): ProductResource
    {
        $isId = ctype_digit($product);
        $model = $isId
            ? Product::where('id', $product)
            : Product::where('slug', $product);
        $model = $model->where('is_active', true)
            ->with(['category:id,name,slug', 'brand:id,name,slug', 'media', 'variants:id,product_id,name,sku,price,stock_quantity,attributes'])
            ->firstOrFail();
        return new ProductResource($model);
    }
}
