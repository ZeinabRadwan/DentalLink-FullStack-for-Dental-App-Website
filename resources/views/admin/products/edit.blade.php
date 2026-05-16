@extends('admin.layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-slate-600 hover:underline">← Products</a>
    </div>
    @if (session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
    @endif

    <h1 class="text-2xl font-bold text-slate-800 mb-4">Edit Product: {{ $product->name }}</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="max-w-2xl space-y-4 mb-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('sku')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category_id" class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="">None</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @foreach($cat->children as $child)
                            <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>— {{ $child->name }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Brand</label>
                <select name="brand_id" class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="">None</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Short description</label>
            <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Price *</label>
                <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Compare at price</label>
                <input type="number" name="compare_at_price" step="0.01" min="0" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stock quantity</label>
                <input type="number" name="stock_quantity" min="0" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Weight</label>
                <input type="number" name="weight" step="0.001" min="0" value="{{ old('weight', $product->weight) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="flex gap-6">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Active</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Featured (home section)</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_premium" value="1" {{ old('is_premium', $product->is_premium) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Premium (Best Selling badge)</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="track_quantity" value="1" {{ old('track_quantity', $product->track_quantity) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Track quantity</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="allow_backorder" value="1" {{ old('allow_backorder', $product->allow_backorder) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Allow backorder</span>
            </label>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update Product</button>
    </form>

    {{-- Stock management --}}
    <div class="border-t border-slate-200 pt-8 mb-8">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Stock</h2>
        <form action="{{ route('admin.products.stock', $product) }}" method="POST" class="max-w-xl space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Product stock</label>
                <input type="number" name="stock_quantity" min="0" value="{{ $product->stock_quantity }}" class="w-32 rounded border border-slate-300 px-3 py-2">
            </div>
            @if($product->variants->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Variant stock</label>
                    <ul class="space-y-2">
                        @foreach($product->variants as $v)
                            <li class="flex items-center gap-4">
                                <span class="w-48">{{ $v->name ?? $v->sku ?? 'Variant #'.$v->id }}</span>
                                <input type="hidden" name="variants[{{ $loop->index }}][id]" value="{{ $v->id }}">
                                <input type="number" name="variants[{{ $loop->index }}][stock_quantity]" min="0" value="{{ $v->stock_quantity }}" class="w-32 rounded border border-slate-300 px-3 py-2">
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Update Stock</button>
        </form>
    </div>

    @php
        use Illuminate\Support\Facades\Storage;
    @endphp

    {{-- Gallery --}}
    <div
        class="border-t border-slate-200 pt-8"
        id="product-gallery-panel"
        data-upload-url="{{ route('admin.products.gallery.store', $product) }}"
        data-gallery-base="{{ url('/admin/products/'.$product->id.'/gallery') }}"
        data-csrf="{{ csrf_token() }}"
    >
        <h2 class="text-lg font-semibold text-slate-800 mb-2">Gallery</h2>
        <p class="text-sm text-slate-500 mb-4">Choose images to see previews. Upload runs one file at a time with progress. Optional alt applies to each upload.</p>

        <div class="flex flex-wrap gap-2 mb-4">
            <label class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Choose images
                <input type="file" id="edit-gallery-input" accept="image/*" multiple class="sr-only">
            </label>
            <button type="button" id="edit-gallery-upload-btn" class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed" disabled>Upload selected</button>
            <button type="button" id="edit-gallery-clear-queue" class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 disabled:opacity-40" disabled>Clear queue</button>
        </div>

        <div id="edit-gallery-queue" class="space-y-3 mb-6"></div>

        <div class="mb-6 max-w-xl">
            <label class="block text-sm font-medium text-slate-700 mb-1">Alt text (each upload)</label>
            <input type="text" id="edit-gallery-alt" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Optional" value="">
        </div>

        <div id="gallery-existing-grid" class="flex flex-wrap gap-4">
            @foreach($product->media as $media)
                <div class="relative border rounded overflow-hidden w-32 h-32 bg-slate-100">
                    <img src="{{ $media->disk === 'public' ? asset('storage/' . $media->path) : Storage::disk($media->disk)->url($media->path) }}" alt="{{ $media->alt }}" class="w-full h-full object-cover">
                    <form action="{{ route('admin.products.gallery.destroy', [$product, $media]) }}" method="POST" class="absolute top-1 right-1" onsubmit="return confirm('Remove this image?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white text-xs px-2 py-1 rounded">Remove</button>
                    </form>
                </div>
            @endforeach
        </div>
        <p id="gallery-empty-hint" class="text-slate-500 text-sm mt-2 {{ $product->media->isEmpty() ? '' : 'hidden' }}">No images yet. Add files above and upload.</p>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var panel = document.getElementById('product-gallery-panel');
    if (!panel) return;

    var uploadUrl = panel.dataset.uploadUrl;
    var galleryBase = panel.dataset.galleryBase.replace(/\/?$/, '');
    var csrf = panel.dataset.csrf;
    var queueEl = document.getElementById('edit-gallery-queue');
    var fileInput = document.getElementById('edit-gallery-input');
    var uploadBtn = document.getElementById('edit-gallery-upload-btn');
    var clearQueueBtn = document.getElementById('edit-gallery-clear-queue');
    var altInput = document.getElementById('edit-gallery-alt');
    var grid = document.getElementById('gallery-existing-grid');
    var emptyHint = document.getElementById('gallery-empty-hint');

    var pending = [];

    function formatBytes(n) {
        var u = ['B', 'KB', 'MB', 'GB'];
        var i = 0;
        while (n >= 1024 && i < u.length - 1) { n /= 1024; i++; }
        return n.toFixed(n >= 10 || i === 0 ? 0 : 1) + ' ' + u[i];
    }

    function escapeHtml(s) {
        var d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function refreshControls() {
        uploadBtn.disabled = pending.length === 0;
        clearQueueBtn.disabled = pending.length === 0;
    }

    function renderQueue() {
        queueEl.innerHTML = '';
        pending.forEach(function (item) {
            var row = document.createElement('div');
            row.className = 'rounded-lg border border-slate-200 bg-slate-50 p-3';

            var inner = document.createElement('div');
            inner.className = 'flex gap-3 items-start';

            var thumb = document.createElement('div');
            thumb.className = 'h-16 w-16 shrink-0 rounded overflow-hidden bg-slate-200';
            var img = document.createElement('img');
            img.className = 'h-full w-full object-cover';
            img.alt = '';
            img.src = URL.createObjectURL(item.file);
            thumb.appendChild(img);

            var mid = document.createElement('div');
            mid.className = 'min-w-0 flex-1';
            mid.innerHTML = '<p class="text-sm font-medium text-slate-800 truncate">' + escapeHtml(item.file.name) + '</p>' +
                '<p class="text-xs text-slate-500">' + formatBytes(item.file.size) + '</p>';

            var status = document.createElement('div');
            status.className = 'text-xs font-medium text-amber-700 shrink-0 w-24 text-right';
            status.textContent = 'Queued';

            var rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'text-xs text-red-600 hover:underline shrink-0';
            rm.textContent = 'Remove';
            rm.addEventListener('click', function () {
                pending = pending.filter(function (p) { return p !== item; });
                renderQueue();
                refreshControls();
            });

            inner.appendChild(thumb);
            inner.appendChild(mid);
            inner.appendChild(status);
            inner.appendChild(rm);

            var progOuter = document.createElement('div');
            progOuter.className = 'mt-2 hidden';
            progOuter.innerHTML = '<div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200">' +
                '<div class="gallery-upload-bar h-full w-0 rounded-full bg-slate-700 transition-[width] duration-100"></div></div>';

            row.appendChild(inner);
            row.appendChild(progOuter);

            item.statusEl = status;
            item.progressOuter = progOuter;
            item.progressBar = progOuter.querySelector('.gallery-upload-bar');

            queueEl.appendChild(row);
        });
        refreshControls();
    }

    fileInput.addEventListener('change', function () {
        Array.from(fileInput.files || []).forEach(function (f) {
            pending.push({ file: f });
        });
        fileInput.value = '';
        renderQueue();
    });

    clearQueueBtn.addEventListener('click', function () {
        pending = [];
        renderQueue();
    });

    function appendThumb(media) {
        if (emptyHint) emptyHint.classList.add('hidden');

        var wrap = document.createElement('div');
        wrap.className = 'relative border rounded overflow-hidden w-32 h-32 bg-slate-100';

        var im = document.createElement('img');
        im.src = media.url;
        im.alt = media.alt || '';
        im.className = 'w-full h-full object-cover';

        var form = document.createElement('form');
        form.action = galleryBase + '/' + media.id;
        form.method = 'POST';
        form.className = 'absolute top-1 right-1';
        form.onsubmit = function () { return confirm('Remove this image?'); };

        var tok = document.createElement('input');
        tok.type = 'hidden';
        tok.name = '_token';
        tok.value = csrf;

        var method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        var btn = document.createElement('button');
        btn.type = 'submit';
        btn.className = 'bg-red-600 text-white text-xs px-2 py-1 rounded';
        btn.textContent = 'Remove';

        form.appendChild(tok);
        form.appendChild(method);
        form.appendChild(btn);

        wrap.appendChild(im);
        wrap.appendChild(form);
        grid.appendChild(wrap);
    }

    function uploadOne(item) {
        return new Promise(function (resolve) {
            item.statusEl.textContent = 'Uploading…';
            item.statusEl.className = 'text-xs font-medium text-slate-700 shrink-0 w-24 text-right';
            item.progressOuter.classList.remove('hidden');
            if (item.progressBar) item.progressBar.style.width = '0%';

            var xhr = new XMLHttpRequest();
            var fd = new FormData();
            fd.append('image', item.file);
            fd.append('alt', altInput.value || '');
            fd.append('_token', csrf);

            xhr.open('POST', uploadUrl, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.onprogress = function (ev) {
                if (!ev.lengthComputable || !item.progressBar) return;
                var p = Math.round((ev.loaded / ev.total) * 100);
                item.progressBar.style.width = p + '%';
            };

            xhr.onload = function () {
                item.progressOuter.classList.add('hidden');
                try {
                    var data = JSON.parse(xhr.responseText || '{}');
                    if (xhr.status >= 200 && xhr.status < 300 && data.success && data.media) {
                        item.statusEl.textContent = 'Done';
                        item.statusEl.className = 'text-xs font-medium text-green-700 shrink-0 w-24 text-right';
                        appendThumb(data.media);
                        resolve(true);
                        return;
                    }
                    var msg = (data && data.message) ? data.message : 'Upload failed';
                    if (data && data.errors && data.errors.image) {
                        msg = Array.isArray(data.errors.image) ? data.errors.image[0] : data.errors.image;
                    }
                    item.statusEl.textContent = 'Failed';
                    item.statusEl.title = msg;
                    item.statusEl.className = 'text-xs font-medium text-red-600 shrink-0 w-24 text-right cursor-help';
                } catch (e) {
                    item.statusEl.textContent = 'Failed';
                    item.statusEl.className = 'text-xs font-medium text-red-600 shrink-0 w-24 text-right';
                }
                resolve(false);
            };

            xhr.onerror = function () {
                item.progressOuter.classList.add('hidden');
                item.statusEl.textContent = 'Failed';
                item.statusEl.className = 'text-xs font-medium text-red-600 shrink-0 w-24 text-right';
                resolve(false);
            };

            xhr.send(fd);
        });
    }

    uploadBtn.addEventListener('click', async function () {
        if (!pending.length) return;

        var queue = pending.slice();
        uploadBtn.disabled = true;
        clearQueueBtn.disabled = true;
        fileInput.disabled = true;

        for (var i = 0; i < queue.length; i++) {
            await uploadOne(queue[i]);
        }

        await new Promise(function (r) { setTimeout(r, 500); });

        pending = [];
        queueEl.innerHTML = '';
        uploadBtn.disabled = false;
        clearQueueBtn.disabled = true;
        fileInput.disabled = false;
        refreshControls();
    });
})();
</script>
@endpush
