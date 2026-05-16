<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Models\Brand;
use App\Traits\HasSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends BaseAdminController
{
    use HasSlug;

    public function index(Request $request): View
    {
        $query = Brand::query()->withCount('products');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
        }
        $brands = $query->orderBy('sort_order')->orderBy('name')->paginate(15)->withQueryString();
        return $this->view('brands.index', compact('brands'));
    }

    public function create(): View
    {
        return $this->view('brands.create');
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $brand = new Brand($data);
        $brand->slug = self::resolveSlug($brand, $data['slug'] ?? null);
        $brand->save();
        return redirect()->route('admin.brands.index')->with('status', 'Brand created.');
    }

    public function edit(Brand $brand): View
    {
        return $this->view('brands.edit', compact('brand'));
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $data = $request->validated();
        $brand->fill($data);
        $brand->slug = self::resolveSlug($brand, $data['slug'] ?? null, 'name', $brand->id);
        $brand->save();
        return redirect()->route('admin.brands.index')->with('status', 'Brand updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();
        return redirect()->route('admin.brands.index')->with('status', 'Brand deleted.');
    }
}
