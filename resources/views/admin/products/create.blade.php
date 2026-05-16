@extends('admin.layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-slate-600 hover:underline">← Products</a>
    </div>
    @if (session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
    @endif

    <div id="create-flash" class="hidden mb-4 p-3 rounded-2xl border"></div>

    <h1 class="text-2xl font-bold text-slate-800 mb-4">Add Product</h1>

    <form id="product-create-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku') }}" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('sku')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category_id" class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="">None</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @foreach($cat->children as $child)
                            <option value="{{ $child->id }}" {{ old('category_id') == $child->id ? 'selected' : '' }}>— {{ $child->name }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Brand</label>
                <select name="brand_id" class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="">None</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Short description</label>
            <input type="text" name="short_description" value="{{ old('short_description') }}" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Price *</label>
                <input type="number" name="price" step="0.01" min="0" value="{{ old('price', 0) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                @error('price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Compare at price</label>
                <input type="number" name="compare_at_price" step="0.01" min="0" value="{{ old('compare_at_price') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stock quantity</label>
                <input type="number" name="stock_quantity" min="0" value="{{ old('stock_quantity', 0) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Weight</label>
                <input type="number" name="weight" step="0.001" min="0" value="{{ old('weight') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="flex gap-6 flex-wrap">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Active</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Featured (home section)</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_premium" value="1" {{ old('is_premium') ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Premium (Best Selling badge)</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="track_quantity" value="1" {{ old('track_quantity', true) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Track quantity</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="allow_backorder" value="1" {{ old('allow_backorder') ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Allow backorder</span>
            </label>
        </div>

        <div class="border-t border-slate-200 pt-8">
            <h2 class="text-lg font-semibold text-slate-800 mb-2">Gallery</h2>
            <p class="text-slate-500 text-sm mb-4">Select images to preview before saving. Large uploads show progress while the product is being created.</p>

            <div class="flex flex-wrap gap-2 mb-3">
                <label class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Add images
                    <input type="file" id="gallery-images-input" name="images[]" accept="image/*" multiple class="sr-only">
                </label>
                <button type="button" id="gallery-clear-all" class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 disabled:opacity-40" disabled>Clear previews</button>
            </div>

            <div id="gallery-preview-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mb-4"></div>

            <div class="flex gap-2 items-end flex-wrap mb-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alt text (all selected images)</label>
                    <input type="text" name="gallery_alt" id="gallery-alt-input" value="{{ old('gallery_alt') }}" class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('gallery_alt')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            @error('images')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            @error('images.*')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror

            <div id="create-upload-summary" class="hidden rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700"></div>
        </div>

        <div id="create-progress-wrap" class="hidden rounded-lg border border-slate-200 bg-white p-4">
            <div class="flex justify-between text-xs text-slate-600 mb-1">
                <span id="create-progress-label">Uploading…</span>
                <span id="create-progress-pct">0%</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                <div id="create-progress-bar" class="h-full w-0 rounded-full bg-slate-800 transition-[width] duration-150"></div>
            </div>
            <p id="create-progress-note" class="mt-2 text-xs text-slate-500"></p>
        </div>

        <button type="submit" id="create-submit-btn" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">
            Create Product
        </button>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('product-create-form');
    var fileInput = document.getElementById('gallery-images-input');
    var previewList = document.getElementById('gallery-preview-list');
    var clearAllBtn = document.getElementById('gallery-clear-all');
    var summary = document.getElementById('create-upload-summary');
    var submitBtn = document.getElementById('create-submit-btn');
    var progressWrap = document.getElementById('create-progress-wrap');
    var progressBar = document.getElementById('create-progress-bar');
    var progressPct = document.getElementById('create-progress-pct');
    var progressLabel = document.getElementById('create-progress-label');
    var progressNote = document.getElementById('create-progress-note');
    var flash = document.getElementById('create-flash');
    var altInput = document.getElementById('gallery-alt-input');
    var token = document.querySelector('meta[name="csrf-token"]');
    var csrf = token ? token.getAttribute('content') : '';

    var fileStore = new DataTransfer();

    function formatBytes(n) {
        var u = ['B', 'KB', 'MB', 'GB'];
        var i = 0;
        while (n >= 1024 && i < u.length - 1) { n /= 1024; i++; }
        return n.toFixed(n >= 10 || i === 0 ? 0 : 1) + ' ' + u[i];
    }

    function syncInputFiles() {
        fileInput.files = fileStore.files;
        clearAllBtn.disabled = fileStore.files.length === 0;
    }

    function renderPreviews() {
        previewList.innerHTML = '';
        summary.classList.add('hidden');

        Array.from(fileStore.files).forEach(function (file, index) {
            var wrap = document.createElement('div');
            wrap.className = 'relative rounded-lg border border-slate-200 bg-slate-50 overflow-hidden aspect-square group';
            wrap.dataset.index = String(index);

            var img = document.createElement('img');
            img.alt = file.name;
            img.className = 'w-full h-full object-cover';
            img.src = URL.createObjectURL(file);

            var badge = document.createElement('div');
            badge.className = 'absolute bottom-0 left-0 right-0 bg-black/55 text-[10px] text-white px-1 py-0.5 truncate';
            badge.textContent = file.name;

            var pending = document.createElement('div');
            pending.className = 'absolute top-1 left-1 rounded bg-amber-500/90 text-[10px] px-1.5 py-0.5 text-white font-medium';
            pending.textContent = 'Pending';

            var rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'absolute top-1 right-1 rounded bg-red-600 text-white text-xs px-1.5 py-0.5 opacity-90 hover:opacity-100';
            rm.textContent = '×';
            rm.addEventListener('click', function () {
                var dt = new DataTransfer();
                Array.from(fileStore.files).forEach(function (f, i) {
                    if (i !== index) dt.items.add(f);
                });
                fileStore = dt;
                syncInputFiles();
                renderPreviews();
            });

            wrap.appendChild(img);
            wrap.appendChild(badge);
            wrap.appendChild(pending);
            wrap.appendChild(rm);
            previewList.appendChild(wrap);
        });

        if (fileStore.files.length > 0) {
            summary.classList.remove('hidden');
            summary.textContent = fileStore.files.length + ' image(s) selected — they will upload when you create the product.';
        }
    }

    fileInput.addEventListener('change', function () {
        Array.from(fileInput.files).forEach(function (f) {
            fileStore.items.add(f);
        });
        syncInputFiles();
        renderPreviews();
        fileInput.value = '';
    });

    clearAllBtn.addEventListener('click', function () {
        fileStore = new DataTransfer();
        syncInputFiles();
        renderPreviews();
    });

    function showFlash(ok, msg) {
        flash.textContent = msg;
        flash.className = 'mb-4 p-3 rounded-2xl border ' + (ok ? 'bg-green-100 text-green-900 border-green-200' : 'bg-red-100 text-red-900 border-red-200');
        flash.classList.remove('hidden');
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        flash.classList.add('hidden');
        progressWrap.classList.remove('hidden');
        progressBar.style.width = '0%';
        progressPct.textContent = '0%';
        progressLabel.textContent = 'Uploading…';
        progressNote.textContent = '';

        syncInputFiles();

        var xhr = new XMLHttpRequest();
        var fd = new FormData(form);

        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        if (csrf) xhr.setRequestHeader('X-CSRF-TOKEN', csrf);

        xhr.upload.onprogress = function (ev) {
            if (!ev.lengthComputable) return;
            var pct = Math.round((ev.loaded / ev.total) * 100);
            progressBar.style.width = pct + '%';
            progressPct.textContent = pct + '%';
            progressLabel.textContent = 'Uploading product & images…';
        };

        xhr.onload = function () {
            submitBtn.disabled = false;
            progressWrap.classList.add('hidden');

            if (xhr.status === 422) {
                try {
                    var err = JSON.parse(xhr.responseText);
                    var msg = err.message || 'Validation failed.';
                    if (err.errors) {
                        var parts = [];
                        Object.keys(err.errors).forEach(function (k) {
                            parts.push(err.errors[k].join(' '));
                        });
                        if (parts.length) msg = parts.join(' ');
                    }
                    showFlash(false, msg);

                    var imgErr = err.errors && (err.errors['images.0'] || err.errors.images);
                    if (imgErr) {
                        Array.from(previewList.children).forEach(function (el, i) {
                            var pending = el.querySelector('.absolute.top-1.left-1');
                            if (pending) {
                                pending.className = 'absolute top-1 left-1 rounded bg-red-600 text-[10px] px-1.5 py-0.5 text-white font-medium';
                                pending.textContent = 'Error';
                            }
                        });
                    }
                } catch (x) {
                    showFlash(false, 'Could not save product.');
                }
                return;
            }

            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    if (data.redirect) {
                        progressWrap.classList.remove('hidden');
                        progressBar.style.width = '100%';
                        progressPct.textContent = '100%';
                        progressLabel.textContent = 'Saved';
                        progressNote.textContent = data.message || '';
                        window.location.href = data.redirect;
                        return;
                    }
                } catch (x2) {}
            }

            showFlash(false, 'Unexpected response from server.');
        };

        xhr.onerror = function () {
            submitBtn.disabled = false;
            progressWrap.classList.add('hidden');
            showFlash(false, 'Network error. Try again.');
        };

        xhr.send(fd);
    });
})();
</script>
@endpush
