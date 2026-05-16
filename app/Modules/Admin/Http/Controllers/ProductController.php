<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Traits\HasSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends BaseAdminController
{
    use HasSlug;

    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'brand', 'primaryGalleryMedia'])->withCount('variants');
        if ($request->filled('search')) {
            $q = '%'.$request->search.'%';
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', $q)
                    ->orWhere('sku', 'like', $q)
                    ->orWhere('slug', 'like', $q);
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $products = $query->orderBy('sort_order')->orderBy('name')->paginate(15)->withQueryString();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $brands = Brand::orderBy('name')->get();

        return $this->view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'brand', 'media', 'variants']);

        return $this->view('products.show', compact('product'));
    }

    public function create(): View
    {
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $brands = Brand::orderBy('name')->get();

        return $this->view('products.create', compact('categories', 'brands'));
    }

    public function store(StoreProductRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $product = new Product($data);
        $product->slug = self::resolveSlug($product, $data['slug'] ?? null);
        $product->save();

        $galleryFiles = $request->file('images', []);
        $galleryFiles = is_array($galleryFiles) ? $galleryFiles : array_filter([$galleryFiles]);
        $alt = $request->input('gallery_alt');
        $createdMedia = $this->attachGalleryFiles($product, $galleryFiles, $alt);
        $added = count($createdMedia);

        $status = 'Product created.';
        if ($added > 0) {
            $status .= $added === 1 ? ' 1 image added to the gallery.' : " {$added} images added to the gallery.";
        } else {
            $status .= ' Add images and variants as needed.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $status,
                'redirect' => route('admin.products.edit', $product),
                'gallery_count' => $added,
            ]);
        }

        return redirect()->route('admin.products.edit', $product)->with('status', $status);
    }

    public function edit(Product $product): View
    {
        $product->load(['category', 'brand', 'media', 'variants']);
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $brands = Brand::orderBy('name')->get();

        return $this->view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $product->fill($data);
        $product->slug = self::resolveSlug($product, $data['slug'] ?? null, 'name', $product->id);
        $product->save();

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    /** Stock management: update product and/or variant stock */
    public function stock(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['required_with:variants', 'exists:product_variants,id'],
            'variants.*.stock_quantity' => ['nullable', 'integer', 'min:0'],
        ]);
        if ($request->has('stock_quantity')) {
            $product->update(['stock_quantity' => (int) $request->stock_quantity]);
        }
        if ($request->filled('variants')) {
            foreach ($request->variants as $v) {
                $product->variants()->where('id', $v['id'])->update(['stock_quantity' => (int) ($v['stock_quantity'] ?? 0)]);
            }
        }

        return back()->with('status', 'Stock updated.');
    }

    /** Gallery: upload image */
    public function galleryStore(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
            'alt' => ['nullable', 'string', 'max:255'],
        ]);
        $created = $this->attachGalleryFiles($product, [$request->file('image')], $request->input('alt'));
        $media = $created[0] ?? null;

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Image added.',
                'media' => $media ? $this->mediaPayload($media) : null,
            ]);
        }

        return back()->with('status', 'Image added.');
    }

    /**
     * @param  array<int, UploadedFile|null>  $files
     * @return list<Media>
     */
    private function attachGalleryFiles(Product $product, array $files, ?string $alt): array
    {
        $files = array_values(array_filter($files, fn ($f) => $f instanceof UploadedFile && $f->isValid()));
        if ($files === []) {
            return [];
        }

        $sortBase = (int) ($product->media()->max('sort_order') ?? 0);
        $created = [];

        foreach ($files as $index => $file) {
            $path = $file->store('products/'.$product->id, 'public');
            $created[] = $product->media()->create([
                'collection' => 'gallery',
                'disk' => 'public',
                'path' => $path,
                'filename' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'alt' => $alt,
                'sort_order' => $sortBase + $index + 1,
            ]);
        }

        return $created;
    }

    /**
     * @return array{id: int, url: string, alt: ?string}
     */
    private function mediaPayload(Media $media): array
    {
        $url = $media->disk === 'public'
            ? asset('storage/'.$media->path)
            : Storage::disk($media->disk)->url($media->path);

        return [
            'id' => $media->id,
            'url' => $url,
            'alt' => $media->alt,
        ];
    }

    /** Gallery: reorder */
    public function galleryReorder(Request $request, Product $product): RedirectResponse
    {
        $request->validate(['order' => ['required', 'array'], 'order.*' => ['integer', 'exists:media,id']]);
        foreach ($request->order as $index => $id) {
            Media::where('model_type', Product::class)->where('model_id', $product->id)->where('id', $id)->update(['sort_order' => $index]);
        }

        return back()->with('status', 'Order updated.');
    }

    /** Gallery: delete */
    public function galleryDestroy(Product $product, Media $media): RedirectResponse
    {
        if ($media->model_type !== Product::class || (int) $media->model_id !== (int) $product->id) {
            abort(404);
        }
        if ($media->path && Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }
        $media->delete();

        return back()->with('status', 'Image removed.');
    }
}
