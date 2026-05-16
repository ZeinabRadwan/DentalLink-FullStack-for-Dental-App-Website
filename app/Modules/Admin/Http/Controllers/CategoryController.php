<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Traits\HasSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class CategoryController extends BaseAdminController
{
    use HasSlug;

    protected function categoryImagePath(): string
    {
        return public_path('images/categories');
    }

    public function index(Request $request): View
    {
        $query = Category::query()->withCount('products')->with('parent');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('parent')) {
            if ($request->parent === 'null' || $request->parent === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent);
            }
        }
        $categories = $query->orderBy('sort_order')->orderBy('name')->get();
        $tree = Category::with('children')->whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get();

        return $this->view('categories.index', compact('categories', 'tree'));
    }

    public function create(): View
    {
        $parents = Category::whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get();
        return $this->view('categories.create', compact('parents'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeCategoryImage($request->file('image'));
        }

        $category = new Category($data);
        $category->slug = self::resolveSlug($category, $data['slug'] ?? null);
        $category->save();

        return redirect()->route('admin.categories.index')->with('status', 'Category created.');
    }

    public function edit(Category $category): View
    {
        $parents = Category::whereNull('parent_id')->where('id', '!=', $category->id)->orderBy('sort_order')->orderBy('name')->get();
        return $this->view('categories.edit', compact('category', 'parents'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeCategoryImage($request->file('image'));
        }

        $category->fill($data);
        $category->slug = self::resolveSlug($category, $data['slug'] ?? null, 'name', $category->id);
        $category->save();

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    protected function storeCategoryImage(\Illuminate\Http\UploadedFile $file): string
    {
        $dir = $this->categoryImagePath();
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $name = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move($dir, $name);

        return 'images/categories/'.$name;
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Cannot delete category with subcategories. Move or delete children first.');
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }
}
