<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\ExcelDispimgResolver;
use App\Services\ProductImportGalleryWriter;
use App\Traits\HasSlug;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\BeforeSheet as ExcelBeforeSheet;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\RichText\RichText as SpreadsheetRichText;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsImport implements OnEachRow, SkipsOnFailure, WithCalculatedFormulas, WithEvents, WithHeadingRow, WithValidation
{
    use HasSlug;

    /** @var array<string, int> normalized lookup keys → category id */
    protected array $categoryLookup = [];

    /** @var array<string, int> normalized lookup keys → brand id */
    protected array $brandLookup = [];

    /** @var array<int, true> */
    protected array $validBrandIds = [];

    /** @var array<int, true> */
    protected array $validCategoryIds = [];

    protected ?Worksheet $phpWorksheet = null;

    protected ?string $picsColumnLetter = null;

    /** @var array<int, array<int, \PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing>> */
    protected array $embeddedDrawingsByRow = [];

    /** @var array<int, array<int, \PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing>> Row-only fallback when anchor column ≠ pics column */
    protected array $embeddedDrawingsFallbackByRow = [];

    protected ProductImportGalleryWriter $galleryWriter;

    protected ?ExcelDispimgResolver $dispimgResolver = null;

    /** @var array<int, true> Spreadsheet row numbers that failed Laravel row validation (distinct rows). */
    protected array $failedValidationRows = [];

    /** @var list<string> Capped list for logs and API responses */
    protected array $validationFailureSamples = [];

    protected int $savedProductsCount = 0;

    protected int $brandsCreatedCount = 0;

    protected int $categoriesCreatedCount = 0;

    /** @var list<int> */
    protected array $savedProductIds = [];

    protected ?float $importStartedAt = null;

    protected ?float $importEndedAt = null;

    private const VALIDATION_SAMPLE_LIMIT = 40;

    public function __construct(
        ?ProductImportGalleryWriter $galleryWriter = null,
        protected ?string $sourceXlsxPath = null,
    ) {
        $this->galleryWriter = $galleryWriter ?? app(ProductImportGalleryWriter::class);
        $this->buildCategoryLookup();
        $this->buildBrandLookup();
    }

    protected function dispimgResolver(): ?ExcelDispimgResolver
    {
        if ($this->sourceXlsxPath === null || ! is_file($this->sourceXlsxPath)) {
            return null;
        }

        return $this->dispimgResolver ??= new ExcelDispimgResolver($this->sourceXlsxPath);
    }

    private function buildBrandLookup(): void
    {
        $this->brandLookup = [];
        $this->validBrandIds = [];

        foreach (Brand::query()->select('id', 'slug', 'name')->get() as $brand) {
            $id = (int) $brand->id;
            $this->validBrandIds[$id] = true;

            foreach ($this->lookupKeysForTaxonomy((string) $brand->slug, (string) $brand->name) as $key) {
                $this->brandLookup[$key] = $id;
            }
        }
    }

    private function buildCategoryLookup(): void
    {
        $this->categoryLookup = [];
        $this->validCategoryIds = [];

        foreach (Category::query()->select('id', 'slug', 'name')->get() as $category) {
            $id = (int) $category->id;
            $this->validCategoryIds[$id] = true;

            foreach ($this->lookupKeysForTaxonomy((string) $category->slug, (string) $category->name) as $key) {
                $this->categoryLookup[$key] = $id;
            }
        }
    }

    /**
     * @return list<string>
     */
    private function lookupKeysForTaxonomy(string $slug, string $name): array
    {
        $keys = [
            mb_strtolower(trim($slug)),
            mb_strtolower(trim(str_replace(['_', ' '], '-', $slug))),
            Str::slug($slug),
            Str::slug($slug, '_'),
            Str::slug($name),
            Str::slug($name, '_'),
            mb_strtolower(preg_replace('/\s+/u', ' ', trim($name))),
        ];

        return array_values(array_unique(array_filter($keys, fn ($k) => $k !== '')));
    }

    private function resolveBrandId(mixed $raw): ?int
    {
        $text = $this->normalizeImportText($raw);
        if ($text === '') {
            return null;
        }

        if (ctype_digit($text) && isset($this->validBrandIds[(int) $text])) {
            return (int) $text;
        }

        foreach ($this->candidateLookupKeys($text) as $key) {
            if (isset($this->brandLookup[$key])) {
                return $this->brandLookup[$key];
            }
        }

        $norm = mb_strtolower(trim($this->stripInvisibleUnicode($text)));
        if ($norm === '') {
            return null;
        }

        $id = Brand::query()
            ->where(function ($q) use ($norm): void {
                $q->whereRaw('LOWER(TRIM(slug)) = ?', [$norm])
                    ->orWhereRaw('LOWER(TRIM(name)) = ?', [$norm]);
            })
            ->value('id');

        return $id !== null ? (int) $id : null;
    }

    private function resolveCategoryId(mixed $raw): ?int
    {
        $text = $this->normalizeImportText($raw);
        if ($text === '') {
            return null;
        }

        if (ctype_digit($text) && isset($this->validCategoryIds[(int) $text])) {
            return (int) $text;
        }

        foreach ($this->candidateLookupKeys($text) as $key) {
            if (isset($this->categoryLookup[$key])) {
                return $this->categoryLookup[$key];
            }
        }

        $norm = mb_strtolower(trim($this->stripInvisibleUnicode($text)));
        if ($norm === '') {
            return null;
        }

        $id = Category::query()
            ->where(function ($q) use ($norm): void {
                $q->whereRaw('LOWER(TRIM(slug)) = ?', [$norm])
                    ->orWhereRaw('LOWER(TRIM(name)) = ?', [$norm]);
            })
            ->value('id');

        return $id !== null ? (int) $id : null;
    }

    private function resolveOrCreateBrandId(mixed $raw): ?int
    {
        $id = $this->resolveBrandId($raw);
        if ($id !== null) {
            return $id;
        }

        $text = $this->normalizeImportText($raw);
        if ($text === '') {
            return null;
        }

        if (! config('product_import.create_missing_taxonomy', true)) {
            return null;
        }

        $brand = new Brand([
            'name' => $text,
            'is_active' => true,
            'sort_order' => 0,
        ]);
        $brand->slug = self::resolveSlug($brand, Str::slug($text));
        $brand->save();
        $this->registerBrandInLookup($brand);
        $this->brandsCreatedCount++;

        Log::info('product_import.brand.created', [
            'brand_id' => $brand->getKey(),
            'name' => $brand->name,
            'slug' => $brand->slug,
        ]);

        return (int) $brand->getKey();
    }

    private function resolveOrCreateCategoryId(mixed $raw): ?int
    {
        $id = $this->resolveCategoryId($raw);
        if ($id !== null) {
            return $id;
        }

        $text = $this->normalizeImportText($raw);
        if ($text === '') {
            return null;
        }

        if (! config('product_import.create_missing_taxonomy', true)) {
            return null;
        }

        $category = new Category([
            'name' => $text,
            'is_active' => true,
            'sort_order' => 0,
        ]);
        $category->slug = self::resolveSlug($category, Str::slug($text));
        $category->save();
        $this->registerCategoryInLookup($category);
        $this->categoriesCreatedCount++;

        Log::info('product_import.category.created', [
            'category_id' => $category->getKey(),
            'name' => $category->name,
            'slug' => $category->slug,
        ]);

        return (int) $category->getKey();
    }

    private function registerBrandInLookup(Brand $brand): void
    {
        $id = (int) $brand->id;
        $this->validBrandIds[$id] = true;

        foreach ($this->lookupKeysForTaxonomy((string) $brand->slug, (string) $brand->name) as $key) {
            $this->brandLookup[$key] = $id;
        }
    }

    private function registerCategoryInLookup(Category $category): void
    {
        $id = (int) $category->id;
        $this->validCategoryIds[$id] = true;

        foreach ($this->lookupKeysForTaxonomy((string) $category->slug, (string) $category->name) as $key) {
            $this->categoryLookup[$key] = $id;
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<string>  $sourceKeys  First non-empty wins
     * @return array<string, mixed>
     */
    private function coalesceImportColumn(array $row, string $target, array $sourceKeys): array
    {
        if ($this->normalizeImportText($row[$target] ?? null) !== '') {
            return $row;
        }

        foreach ($sourceKeys as $key) {
            if (! array_key_exists($key, $row)) {
                continue;
            }
            if ($this->normalizeImportText($row[$key]) === '') {
                continue;
            }
            $row[$target] = $row[$key];
            break;
        }

        return $row;
    }

    /**
     * @return list<string>
     */
    private function candidateLookupKeys(string $text): array
    {
        $t = mb_strtolower(trim($text));
        $hyphen = Str::slug($text);
        $underscore = Str::slug($text, '_');
        $spacesToHyphen = mb_strtolower(preg_replace('/\s+/u', '-', trim($text)));
        $normalizedUnderscore = str_replace('-', '_', $hyphen);

        return array_values(array_unique(array_filter([
            $t,
            $hyphen,
            $underscore,
            $spacesToHyphen,
            $normalizedUnderscore,
            str_replace('_', '-', $t),
        ], fn ($k) => $k !== '')));
    }

    private function normalizeImportText(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        if ($value instanceof SpreadsheetRichText) {
            return $this->stripInvisibleUnicode(trim($value->getPlainText()));
        }
        if (is_bool($value)) {
            return $value ? '1' : '';
        }
        if (is_numeric($value)) {
            $s = (string) $value;
            if (preg_match('/^-?\d+\.0+$/', $s)) {
                return (string) (int) $value;
            }

            return trim($s);
        }

        $s = trim((string) $value);

        return $this->stripInvisibleUnicode($s);
    }

    private function stripInvisibleUnicode(string $s): string
    {
        return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $s) ?? $s;
    }

    public function registerEvents(): array
    {
        return [
            BeforeImport::class => function (BeforeImport $event): void {
                $this->importStartedAt = microtime(true);
                Log::info('product_import.lifecycle.before_import', [
                    'source_xlsx_path' => $this->sourceXlsxPath,
                    'memory_usage_bytes' => memory_get_usage(true),
                    'peak_memory_bytes' => memory_get_peak_usage(true),
                ]);
            },
            ExcelBeforeSheet::class => function (ExcelBeforeSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $this->phpWorksheet = $sheet;
                $this->picsColumnLetter = $this->detectPicsColumnLetter($sheet);
                $this->indexEmbeddedDrawings($sheet, $this->picsColumnLetter);

                if ($this->importDebug()) {
                    Log::info('product_import.sheet.pics_column_detected', [
                        'pics_column_letter' => $this->picsColumnLetter,
                    ]);
                    $this->logWorksheetDrawingsInventory($sheet);

                    $disp = $this->dispimgResolver();
                    if ($disp !== null) {
                        $disp->preload();
                        Log::info('product_import.dispimg_workbook', [
                            'has_cellimages_xml' => $disp->hasCellImagesXml(),
                            'mapped_dispimg_ids' => $disp->mappedIdCount(),
                            'dispimg_discovery_paths' => $disp->discoverySummary(),
                            'source_xlsx' => $this->sourceXlsxPath,
                        ]);
                    }
                }
            },
            AfterImport::class => function (AfterImport $event): void {
                $this->importEndedAt = microtime(true);
                Log::info('product_import.lifecycle.after_import', $this->lifecycleSummaryPayload());
            },
        ];
    }

    /**
     * Statistics after Excel finished (validation skips do not call onRow;
     * Maatwebsite Excel catches RowSkippedException silently in Sheet.php).
     */
    public function getImportStatistics(): array
    {
        $skippedValidation = count($this->failedValidationRows);
        $duration = ($this->importStartedAt !== null && $this->importEndedAt !== null)
            ? round($this->importEndedAt - $this->importStartedAt, 3)
            : null;

        return [
            'saved_count' => $this->savedProductsCount,
            'skipped_validation_rows' => $skippedValidation,
            'saved_product_ids' => $this->savedProductIds,
            'saved_product_ids_are_sample' => $this->savedProductsCount > 500,
            'validation_error_samples' => $this->validationFailureSamples,
            'brands_created' => $this->brandsCreatedCount,
            'categories_created' => $this->categoriesCreatedCount,
            'duration_seconds' => $duration,
            'peak_memory_bytes' => memory_get_peak_usage(true),
            'execution_mode' => 'sync',
            'note' => 'Imports run synchronously (not queued). Each saved row commits independently; there is no wrapping DB transaction.',
        ];
    }

    public function userFacingSummary(): string
    {
        $stats = $this->getImportStatistics();

        if ($stats['saved_count'] > 0) {
            $parts = [
                $stats['saved_count'].' product'.($stats['saved_count'] === 1 ? '' : 's').' saved',
            ];
            if ($stats['brands_created'] > 0) {
                $parts[] = $stats['brands_created'].' brand'.($stats['brands_created'] === 1 ? '' : 's').' created';
            }
            if ($stats['categories_created'] > 0) {
                $parts[] = $stats['categories_created'].' categor'.($stats['categories_created'] === 1 ? 'y' : 'ies').' created';
            }
            if ($stats['skipped_validation_rows'] > 0) {
                $parts[] = $stats['skipped_validation_rows'].' row'.($stats['skipped_validation_rows'] === 1 ? '' : 's').' skipped (validation)';
            }

            return implode('; ', $parts).'.';
        }

        if ($stats['skipped_validation_rows'] > 0) {
            $sample = $stats['validation_error_samples'][0] ?? null;

            return 'No products were saved. '.$stats['skipped_validation_rows'].' row(s) failed validation.'
                .($sample ? ' Example: '.$sample : '');
        }

        return 'No products were saved. No data rows passed validation (check headers: name/product, price required; see docs).';
    }

    private function lifecycleSummaryPayload(): array
    {
        $stats = $this->getImportStatistics();

        return array_merge($stats, [
            'elapsed_seconds' => $stats['duration_seconds'],
            'memory_usage_bytes' => memory_get_usage(true),
            'validation_skipped_row_numbers_count' => $stats['skipped_validation_rows'],
        ]);
    }

    private function importDebug(): bool
    {
        return (bool) config('product_import.debug_log', false);
    }

    private function importTrace(): bool
    {
        return (bool) config('product_import.trace_log', false);
    }

    private function pushValidationSample(int $row, string $attribute, string $message): void
    {
        if (count($this->validationFailureSamples) >= self::VALIDATION_SAMPLE_LIMIT) {
            return;
        }

        $this->validationFailureSamples[] = 'Row '.$row.' ('.$attribute.'): '.$message;
    }

    /**
     * Maps common spreadsheet headers (slugged as product_name, title, …) onto name/product
     * so validation matches {@see onRow()}. Excel uses Str::slug($header, '_'); headers like
     * "Product Name" become product_name, not name.
     *
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    public function prepareForValidation(array $row, int $index): array
    {
        $aliases = [
            'name',
            'product',
            'product_name',
            'product_title',
            'title',
            'item_name',
            'item',
            'productname',
        ];

        $nameFilled = $this->normalizeImportText($row['name'] ?? null) !== '';
        $productFilled = $this->normalizeImportText($row['product'] ?? null) !== '';

        if (! $nameFilled && ! $productFilled) {
            foreach ($aliases as $key) {
                if (! array_key_exists($key, $row)) {
                    continue;
                }
                if ($this->normalizeImportText($row[$key]) === '') {
                    continue;
                }
                $row['name'] = $row[$key];
                $row['product'] = $row[$key];
                $nameFilled = true;
                $productFilled = true;
                break;
            }
        }

        if ($nameFilled && ! $productFilled) {
            $row['product'] = $row['name'];
        }
        if ($productFilled && ! $nameFilled) {
            $row['name'] = $row['product'];
        }

        $row = $this->coalesceImportColumn($row, 'brand', [
            'brand_slug',
            'brand',
            'brand_name',
            'brandname',
        ]);

        $row = $this->coalesceImportColumn($row, 'category', [
            'category_slug',
            'category',
            'category_name',
            'categoryname',
            'cat',
        ]);

        return $row;
    }

    /**
     * Human-readable attributes for row validation messages.
     *
     * @return array<string, string>
     */
    public function customValidationAttributes(): array
    {
        return [
            'name' => 'product name',
            'product' => 'product',
            'price' => 'price',
            'sku' => 'SKU',
            'pics' => 'pics',
            'brand' => 'brand',
            'category' => 'category',
        ];
    }

    /**
     * Log every PhpSpreadsheet drawing with anchor, row/column indices, class, and mime hint.
     */
    private function logWorksheetDrawingsInventory(Worksheet $ws): void
    {
        $drawings = $ws->getDrawingCollection();
        Log::info('product_import.sheet.drawings_inventory', ['drawing_count' => count($drawings)]);

        $i = 0;
        foreach ($drawings as $drawing) {
            $meta = ProductImportGalleryWriter::describeDrawingForLog($drawing);
            Log::info('product_import.sheet.drawing', array_merge(['inventory_index' => $i], $meta));
            $i++;
        }
    }

    public function onRow(Row $row): void
    {
        $excelRowIndex = $row->getIndex();

        if ($this->importTrace()) {
            Log::debug('product_import.row.begin', [
                'excel_row' => $excelRowIndex,
                'memory_usage_bytes' => memory_get_usage(true),
            ]);
        }

        $data = $row->toArray();

        $name = $this->normalizeImportText($data['product'] ?? $data['name'] ?? null);

        $brandRaw = $data['brand'] ?? $data['brand_slug'] ?? $data['brand_name'] ?? null;
        $categoryRaw = $data['category'] ?? $data['category_slug'] ?? $data['category_name'] ?? null;

        $product = new Product([
            'category_id' => $this->resolveOrCreateCategoryId($categoryRaw),
            'brand_id' => $this->resolveOrCreateBrandId($brandRaw),
            'name' => $name !== '' ? $name : 'Product',
            'slug' => '',
            'sku' => isset($data['sku']) && $data['sku'] !== '' ? (string) $data['sku'] : null,
            'description' => $data['description'] ?? null,
            'short_description' => $data['short_description'] ?? null,
            'price' => (float) ($data['price'] ?? 0),
            'compare_at_price' => isset($data['compare_at_price']) ? (float) $data['compare_at_price'] : null,
            'cost' => isset($data['cost']) ? (float) $data['cost'] : null,
            'is_active' => $this->bool($data['is_active'] ?? true),
            'is_featured' => $this->bool($data['is_featured'] ?? false),
            'is_premium' => $this->bool($data['is_premium'] ?? false),
            'weight' => isset($data['weight']) ? (float) $data['weight'] : null,
            'stock_quantity' => (int) ($data['stock_quantity'] ?? 0),
            'track_quantity' => $this->bool($data['track_quantity'] ?? true),
            'allow_backorder' => $this->bool($data['allow_backorder'] ?? false),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $slugSource = $name !== '' ? $name : ($data['sku'] ?? 'product');
        $product->slug = self::resolveSlug($product, Str::slug((string) $slugSource));

        $product->save();

        $this->savedProductsCount++;
        if (count($this->savedProductIds) < 500) {
            $this->savedProductIds[] = (int) $product->getKey();
        }

        if ($this->importTrace()) {
            Log::info('product_import.product.saved', [
                'product_id' => $product->getKey(),
                'excel_row' => $excelRowIndex,
                'name' => $product->name,
            ]);
        }

        $picsCell = $this->normalizeImportText($data['pics'] ?? null);
        $excelRow = $excelRowIndex;
        $hyperlinkUrl = $this->hyperlinkUrlForPicsCell($excelRow);

        $nPrimary = count($this->embeddedDrawingsByRow[$excelRow] ?? []);
        $nFallbackAvailable = count($this->embeddedDrawingsFallbackByRow[$excelRow] ?? []);
        $embedded = $this->popEmbeddedDrawingsForRow($excelRow);
        $embeddedSource = $nPrimary > 0 ? 'primary' : ($embedded !== [] ? 'fallback' : 'none');

        if ($this->importTrace()) {
            Log::debug('product_import.gallery.attach_invoking', [
                'product_id' => $product->getKey(),
                'excel_row' => $excelRow,
            ]);
        }

        if ($this->importDebug()) {
            Log::info('product_import.row', [
                'excel_row' => $excelRow,
                'pics_column_letter' => $this->picsColumnLetter,
                'drawings_matched_pics_column' => $nPrimary,
                'drawings_fallback_available_on_row' => $nFallbackAvailable,
                'drawings_used_for_gallery' => count($embedded),
                'embedded_source' => $embeddedSource,
                'product_id' => $product->getKey(),
                'product_name' => $product->name,
                'pics_cell_text_present' => $picsCell !== '',
            ]);
        }

        $this->galleryWriter->attachAll(
            $product,
            $picsCell !== '' ? $picsCell : null,
            $hyperlinkUrl,
            $embedded,
            [
                'excel_row' => $excelRow,
                'pics_column_letter' => $this->picsColumnLetter,
                'embedded_source' => $embeddedSource,
                'product_name' => $product->name,
                'dispimg_resolver' => $this->dispimgResolver(),
            ]
        );

        if ($this->importTrace()) {
            Log::debug('product_import.row.complete', [
                'excel_row' => $excelRow,
                'product_id' => $product->getKey(),
                'memory_usage_bytes' => memory_get_usage(true),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'product' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'sku' => ['nullable', 'string', 'max:100'],
            'pics' => ['nullable', 'string', 'max:500000'],
            'brand' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function onFailure(Failure ...$failures): void
    {
        foreach ($failures as $failure) {
            $this->failedValidationRows[$failure->row()] = true;
            foreach ($failure->errors() as $message) {
                $this->pushValidationSample($failure->row(), $failure->attribute(), (string) $message);
            }
        }

        Log::warning('product_import.validation.failed', [
            'batch_size' => count($failures),
            'distinct_failed_rows_total' => count($this->failedValidationRows),
            'samples' => array_slice($this->validationFailureSamples, -10),
        ]);
    }

    private function bool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        $s = strtolower(trim((string) $value));

        return in_array($s, ['1', 'true', 'yes', 'y'], true);
    }

    private function detectPicsColumnLetter(Worksheet $ws): ?string
    {
        $row = null;
        foreach ($ws->getRowIterator(1, 1) as $r) {
            $row = $r;
            break;
        }
        if ($row === null) {
            return null;
        }

        foreach ($row->getCellIterator() as $cell) {
            $v = $cell->getValue();
            if ($v === null || $v === '') {
                continue;
            }
            if (Str::slug((string) $v, '_') === 'pics') {
                return preg_replace('/^\$/', '', $cell->getColumn());
            }
        }

        return null;
    }

    private function indexEmbeddedDrawings(Worksheet $ws, ?string $picsColumnLetter): void
    {
        $byRowCol = [];
        $byRowAny = [];

        $picsColIdx = null;
        if ($picsColumnLetter !== null && $picsColumnLetter !== '') {
            $picsColIdx = Coordinate::columnIndexFromString(strtoupper(preg_replace('/^\$/', '', $picsColumnLetter)));
        }

        foreach ($ws->getDrawingCollection() as $drawing) {
            $topLeft = ProductImportGalleryWriter::normalizeDrawingAnchorTopLeft($drawing->getCoordinates());

            try {
                $idx = Coordinate::indexesFromString($topLeft);
            } catch (\Throwable) {
                continue;
            }

            $drawColIdx = $idx[0];
            $rowNum = $idx[1];

            $byRowAny[$rowNum][] = $drawing;

            if ($picsColIdx !== null && $drawColIdx === $picsColIdx) {
                $byRowCol[$rowNum][] = $drawing;
            }
        }

        $this->embeddedDrawingsByRow = $byRowCol;
        $this->embeddedDrawingsFallbackByRow = $byRowAny;
    }

    /**
     * @return array<int, \PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing>
     */
    private function popEmbeddedDrawingsForRow(int $rowIndex): array
    {
        $primary = $this->embeddedDrawingsByRow[$rowIndex] ?? [];
        unset($this->embeddedDrawingsByRow[$rowIndex]);

        if ($primary !== []) {
            unset($this->embeddedDrawingsFallbackByRow[$rowIndex]);

            return $primary;
        }

        $fallback = $this->embeddedDrawingsFallbackByRow[$rowIndex] ?? [];
        unset($this->embeddedDrawingsFallbackByRow[$rowIndex]);

        return $fallback;
    }

    private function hyperlinkUrlForPicsCell(int $rowIndex): ?string
    {
        if ($this->phpWorksheet === null || $this->picsColumnLetter === null) {
            return null;
        }

        $coord = $this->picsColumnLetter.$rowIndex;
        $cell = $this->phpWorksheet->getCell($coord);
        $link = $cell->getHyperlink();
        $url = $link->getUrl();

        return $url !== '' ? $url : null;
    }
}
