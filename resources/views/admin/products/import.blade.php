@extends('admin.layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-slate-600 hover:underline">← Products</a>
    </div>
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Bulk Import Products</h1>

    <div id="import-flash" class="hidden mb-4 p-3 rounded-2xl border backdrop-blur"></div>

    <div class="max-w-xl bg-white rounded-lg shadow p-6 mb-6 border border-slate-200">
        <form id="product-import-form" action="{{ route('admin.products.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Excel or CSV file *</label>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Choose file
                        <input type="file" name="file" id="import-file-input" accept=".xlsx,.xls,.csv" required class="sr-only">
                    </label>
                    <span id="import-file-placeholder" class="text-sm text-slate-500">No file selected</span>
                </div>
                <div id="import-file-selected" class="hidden mt-3 rounded-lg border border-emerald-200 bg-emerald-50/80 p-3">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl" aria-hidden="true">📄</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-emerald-900 truncate" id="import-file-name">—</p>
                            <p class="text-xs text-emerald-700" id="import-file-meta"></p>
                        </div>
                        <button type="button" id="import-file-clear" class="shrink-0 text-xs text-emerald-800 underline hover:no-underline">Clear</button>
                    </div>
                </div>
                @error('file')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div id="import-progress-wrap" class="hidden mb-4">
                <div class="flex justify-between text-xs text-slate-600 mb-1">
                    <span id="import-progress-label">Uploading…</span>
                    <span id="import-progress-pct">0%</span>
                </div>
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                    <div id="import-progress-bar" class="h-full w-0 rounded-full bg-slate-800 transition-[width] duration-150 ease-out"></div>
                </div>
                <div id="import-progress-indeterminate" class="hidden mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full w-1/3 animate-[shimmer_1.2s_ease-in-out_infinite] rounded-full bg-slate-600" style="animation: import-shimmer 1.2s ease-in-out infinite;"></div>
                </div>
                <p id="import-progress-help" class="mt-2 text-xs text-slate-500"></p>
            </div>

            <button type="submit" id="import-submit-btn" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">
                Import
            </button>
        </form>
    </div>

    <style>
        @keyframes import-shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(400%); }
        }
    </style>

    <div class="text-sm text-slate-600 max-w-xl">
        <p class="font-medium mb-2">Expected columns (first row = headers):</p>
        <ul class="list-disc list-inside space-y-1">
            <li><strong>name</strong>, <strong>product</strong>, <strong>product_name</strong>, <strong>title</strong>, or <strong>item</strong> (one column must identify the product name; headers are normalized to lowercase with underscores)</li>
            <li><strong>price</strong> (required)</li>
            <li><strong>pics</strong> — optional image URLs (space, comma, pipe, or newline separated), data URLs (<code>data:image/…;base64,…</code>), or paste pictures into the pics column in Excel (embedded images are imported for .xlsx)</li>
            <li><strong>brand</strong> — optional: <strong>brand</strong>, <strong>brand_slug</strong>, or <strong>brand_name</strong> (matches existing by slug, name, or id; creates a new brand if missing when auto-create is enabled)</li>
            <li><strong>category</strong> — optional: <strong>category</strong>, <strong>category_slug</strong>, <strong>category_name</strong>, or <strong>cat</strong> (same matching rules as brand)</li>
            <li>sku</li>
            <li>description, short_description</li>
            <li>compare_at_price, cost, weight, stock_quantity, sort_order</li>
            <li>is_active, is_featured, is_premium, track_quantity, allow_backorder</li>
            <li>meta_title, meta_description</li>
        </ul>
        <p class="mt-2">Brand and category values are normalized (spaces, hyphens, underscores). By default, new brands and categories are created automatically when the spreadsheet value does not match an existing record. Set <code>PRODUCT_IMPORT_CREATE_MISSING_TAXONOMY=false</code> in <code>.env</code> to only link existing records.</p>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('product-import-form');
    var input = document.getElementById('import-file-input');
    var placeholder = document.getElementById('import-file-placeholder');
    var selectedBox = document.getElementById('import-file-selected');
    var nameEl = document.getElementById('import-file-name');
    var metaEl = document.getElementById('import-file-meta');
    var clearBtn = document.getElementById('import-file-clear');
    var submitBtn = document.getElementById('import-submit-btn');
    var progressWrap = document.getElementById('import-progress-wrap');
    var progressBar = document.getElementById('import-progress-bar');
    var progressPct = document.getElementById('import-progress-pct');
    var progressLabel = document.getElementById('import-progress-label');
    var progressHelp = document.getElementById('import-progress-help');
    var indeterminate = document.getElementById('import-progress-indeterminate');
    var flash = document.getElementById('import-flash');
    var token = document.querySelector('meta[name="csrf-token"]');
    var csrf = token ? token.getAttribute('content') : '';

    function formatBytes(n) {
        if (!n && n !== 0) return '';
        var u = ['B', 'KB', 'MB', 'GB'];
        var i = 0;
        while (n >= 1024 && i < u.length - 1) { n /= 1024; i++; }
        return n.toFixed(n >= 10 || i === 0 ? 0 : 1) + ' ' + u[i];
    }

    function showFlash(ok, msg) {
        flash.textContent = msg;
        flash.className = 'mb-4 p-3 rounded-2xl border backdrop-blur ' + (ok
            ? 'bg-green-100/90 text-green-900 border-green-200'
            : 'bg-red-100/90 text-red-900 border-red-200');
        flash.classList.remove('hidden');
    }

    function updateFileUi() {
        var f = input.files && input.files[0];
        if (!f) {
            placeholder.classList.remove('hidden');
            selectedBox.classList.add('hidden');
            return;
        }
        placeholder.classList.add('hidden');
        selectedBox.classList.remove('hidden');
        nameEl.textContent = f.name;
        metaEl.textContent = formatBytes(f.size) + ' · ' + (f.type || 'spreadsheet');
    }

    input.addEventListener('change', updateFileUi);
    clearBtn.addEventListener('click', function () {
        input.value = '';
        updateFileUi();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!input.files || !input.files[0]) return;

        submitBtn.disabled = true;
        flash.classList.add('hidden');
        progressWrap.classList.remove('hidden');
        indeterminate.classList.add('hidden');
        progressBar.style.width = '0%';
        progressPct.textContent = '0%';
        progressLabel.textContent = 'Uploading file…';
        progressHelp.textContent = '';

        var xhr = new XMLHttpRequest();
        var fd = new FormData(form);

        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        if (csrf) xhr.setRequestHeader('X-CSRF-TOKEN', csrf);

        xhr.upload.onprogress = function (ev) {
            if (!ev.lengthComputable) return;
            var pct = Math.min(90, Math.round((ev.loaded / ev.total) * 90));
            progressBar.style.width = pct + '%';
            progressPct.textContent = pct + '%';
        };

        xhr.upload.addEventListener('load', function () {
            progressBar.style.width = '92%';
            progressPct.textContent = '92%';
            progressLabel.textContent = 'Processing spreadsheet…';
            progressHelp.textContent = 'This may take a while for large files. Please wait.';
            indeterminate.classList.remove('hidden');
        });

        xhr.onload = function () {
            submitBtn.disabled = false;

            var msg = 'Import failed.';
            try {
                var data = JSON.parse(xhr.responseText || '{}');
                if (xhr.status === 422) {
                    progressWrap.classList.add('hidden');
                    indeterminate.classList.add('hidden');
                    if (data.message) msg = data.message;
                    if (data.errors && data.errors.file) msg = Array.isArray(data.errors.file) ? data.errors.file[0] : data.errors.file;
                    if (data.stats && data.stats.validation_error_samples && data.stats.validation_error_samples.length) {
                        msg += ' Examples: ' + data.stats.validation_error_samples.slice(0, 3).join(' · ');
                    }
                    showFlash(false, msg);
                    return;
                }
                if (xhr.status >= 200 && xhr.status < 300 && data.redirect && data.success !== false) {
                    progressBar.style.width = '100%';
                    progressPct.textContent = '100%';
                    progressLabel.textContent = 'Done';
                    var okMsg = data.message || 'Import completed.';
                    if (data.stats && typeof data.stats.saved_count === 'number') {
                        progressHelp.textContent = okMsg + ' (peak memory ~' + Math.round((data.stats.peak_memory_bytes || 0) / 1048576 * 10) / 10 + ' MB)';
                    } else {
                        progressHelp.textContent = okMsg;
                    }
                    showFlash(true, okMsg);
                    setTimeout(function () { window.location.href = data.redirect; }, 600);
                    return;
                }
            } catch (err) {
                if (xhr.responseText && xhr.responseText.length < 400) msg = xhr.responseText;
            }

            progressWrap.classList.add('hidden');
            indeterminate.classList.add('hidden');
            showFlash(false, msg);
        };

        xhr.onerror = function () {
            submitBtn.disabled = false;
            progressWrap.classList.add('hidden');
            indeterminate.classList.add('hidden');
            showFlash(false, 'Network error. Try again.');
        };

        xhr.send(fd);
    });
})();
</script>
@endpush
