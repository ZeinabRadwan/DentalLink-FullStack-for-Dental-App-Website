<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfferController extends BaseAdminController
{
    public function index(Request $request): View
    {
        $query = Offer::query()->withCount('products');
        if ($request->filled('active')) {
            if ($request->active === '1') {
                $query->where('is_active', true);
            } else {
                $query->where('is_active', false);
            }
        }
        $offers = $query->orderBy('sort_order')->orderByDesc('created_at')->paginate(20)->withQueryString();
        return $this->view('offers.index', compact('offers'));
    }

    public function create(): View
    {
        $products = Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
        return $this->view('offers.create', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:' . implode(',', Offer::TYPES)],
            'value' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['exists:products,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $offer = Offer::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . substr(uniqid(), -4),
            'type' => $request->type,
            'value' => $request->value,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncOfferProductIds($offer, $request->input('product_ids', []));
        $this->syncOfferCategoryIds($offer, $request->input('category_ids', []));

        return redirect()->route('admin.offers.index')->with('status', 'Offer created.');
    }

    public function edit(Offer $offer): View
    {
        $offer->load(['products', 'categories']);
        $products = Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
        return $this->view('offers.edit', compact('offer', 'products', 'categories'));
    }

    public function update(Request $request, Offer $offer): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:' . implode(',', Offer::TYPES)],
            'value' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['exists:products,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $offer->update([
            'name' => $request->name,
            'type' => $request->type,
            'value' => $request->value,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncOfferProductIds($offer, $request->input('product_ids', []));
        $this->syncOfferCategoryIds($offer, $request->input('category_ids', []));

        return redirect()->route('admin.offers.index')->with('status', 'Offer updated.');
    }

    protected function syncOfferProductIds(Offer $offer, array $ids): void
    {
        $sync = [];
        foreach (array_filter($ids) as $id) {
            $sync[(int) $id] = ['discount_value' => $offer->value, 'discount_type' => $offer->type];
        }
        $offer->products()->sync($sync);
    }

    protected function syncOfferCategoryIds(Offer $offer, array $ids): void
    {
        $sync = [];
        foreach (array_filter($ids) as $id) {
            $sync[(int) $id] = ['discount_value' => $offer->value, 'discount_type' => $offer->type];
        }
        $offer->categories()->sync($sync);
    }
}
