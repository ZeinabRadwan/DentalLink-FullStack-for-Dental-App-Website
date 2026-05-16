<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Product;
use finfo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Throwable;

class ProductImportGalleryWriter
{
    /**
     * Normalize Excel drawing anchor (sheet prefix, ranges) to a single cell ref for indexing.
     */
    public static function normalizeDrawingAnchorTopLeft(string $coordinates): string
    {
        $coordinates = trim($coordinates);
        if ($coordinates === '') {
            return 'A1';
        }

        if (preg_match('/!(?<addr>[A-Z]{1,3}\d{1,7})$/i', $coordinates, $m)) {
            $coordinates = $m['addr'];
        }

        if (Coordinate::coordinateIsRange($coordinates)) {
            $ranges = Coordinate::splitRange($coordinates);
            $firstBlock = $ranges[0] ?? [];
            if (is_array($firstBlock) && isset($firstBlock[0])) {
                return (string) $firstBlock[0];
            }
        }

        return $coordinates;
    }

    /**
     * Structured metadata for logs (does not throw).
     *
     * @return array{anchor_raw: string, anchor_top_left: string, column_index: ?int, row_index: ?int, column_letters: ?string, php_class: string, mime_hint: string, path_preview: ?string, name: string}
     */
    public static function describeDrawingForLog(BaseDrawing $drawing): array
    {
        $rawCoord = $drawing->getCoordinates();
        $topLeft = self::normalizeDrawingAnchorTopLeft($rawCoord);

        $columnIndex = null;
        $rowIndex = null;
        $columnLetters = null;

        try {
            $idx = Coordinate::indexesFromString($topLeft);
            $columnIndex = $idx[0];
            $rowIndex = $idx[1];
            $columnLetters = $idx[2];
        } catch (Throwable) {
            //
        }

        $mimeHint = 'unknown';
        $pathPreview = null;

        if ($drawing instanceof MemoryDrawing) {
            $mimeHint = $drawing->getMimeType() ?: 'unknown';
        } elseif ($drawing instanceof Drawing) {
            $path = $drawing->getPath();
            $pathPreview = $path !== '' ? self::truncatePathForLog($path) : null;
            if ($path !== '' && preg_match('/^data:image\/[^;]+;base64,/i', $path)) {
                $mimeHint = 'data-url-image';
            } elseif ($path !== '') {
                $chunk = @file_get_contents($path, false, null, 0, 8192);
                if ($chunk !== false && $chunk !== '') {
                    $detected = self::detectMimeBuffer($chunk, null);
                    if ($detected !== null) {
                        $mimeHint = $detected;
                    }
                }
            }
        } else {
            $mimeHint = 'non-standard-drawing-type';
        }

        return [
            'anchor_raw' => $rawCoord,
            'anchor_top_left' => $topLeft,
            'column_index' => $columnIndex,
            'row_index' => $rowIndex,
            'column_letters' => $columnLetters,
            'php_class' => $drawing::class,
            'mime_hint' => $mimeHint,
            'path_preview' => $pathPreview,
            'name' => $drawing->getName(),
        ];
    }

    private static function truncatePathForLog(string $path, int $max = 120): string
    {
        if (strlen($path) <= $max) {
            return $path;
        }

        return substr($path, 0, $max).'…';
    }

    /**
     * Attach gallery images from URLs/text, hyperlinks, and embedded drawings.
     *
     * @param  array<int, BaseDrawing>  $embeddedDrawings
     * @param  array<string, mixed>  $context  Keys: excel_row, pics_column_letter, embedded_source, product_name (optional)
     */
    public function attachAll(Product $product, ?string $picsCellValue, ?string $hyperlinkUrl, array $embeddedDrawings, array $context = []): void
    {
        $debug = (bool) config('product_import.debug_log', false);
        $sortBase = (int) ($product->media()->max('sort_order') ?? 0);

        $excelRow = $context['excel_row'] ?? null;
        $picsCol = $context['pics_column_letter'] ?? null;
        $embeddedSource = $context['embedded_source'] ?? null;

        if ($debug) {
            $disp = $context['dispimg_resolver'] ?? null;
            Log::info('product_import.gallery.attach_start', [
                'product_id' => $product->getKey(),
                'excel_row' => $excelRow,
                'pics_column_letter' => $picsCol,
                'embedded_source' => $embeddedSource,
                'pics_cell_has_text' => $picsCellValue !== null && trim($picsCellValue) !== '',
                'hyperlink_present' => $hyperlinkUrl !== null && $hyperlinkUrl !== '',
                'embedded_drawings_count' => count($embeddedDrawings),
                'dispimg_resolver_active' => $disp instanceof ExcelDispimgResolver,
                'dispimg_ids_in_cell' => self::extractDispimgIdsFromCell((string) ($picsCellValue ?? '')),
            ]);
        }

        foreach ($this->collectBinarySources($picsCellValue, $hyperlinkUrl, $embeddedDrawings, $context) as $item) {
            if ($item['type'] === 'warning') {
                Log::warning('product_import.gallery.source_skipped', array_merge(self::logSafeContext($context), [
                    'product_id' => $product->getKey(),
                    'reason' => $item['reason'],
                    'source' => $item['source'],
                ]));

                continue;
            }

            /** @var array{binary: string, mime: string, filename: string} $source */
            $source = $item['payload'];

            try {
                $sortBase++;
                $media = $this->persistMedia($product, $source['binary'], $source['mime'], $source['filename'], $sortBase, $debug, $context);
                if ($debug) {
                    Log::info('product_import.gallery.media_saved', [
                        'product_id' => $product->getKey(),
                        'excel_row' => $excelRow,
                        'media_id' => $media->getKey(),
                        'path' => $media->path,
                        'disk' => $media->disk,
                        'mime_type' => $media->mime_type,
                    ]);
                }
            } catch (Throwable $e) {
                Log::warning('product_import.gallery.persist_failed', array_merge(self::logSafeContext($context), [
                    'product_id' => $product->getKey(),
                    'filename' => $source['filename'],
                    'mime' => $source['mime'],
                    'error' => $e->getMessage(),
                ]));
            }
        }
    }

    /**
     * @param  array<string, mixed>  $context
     * @return iterable<int, array{type: 'payload', payload: array{binary: string, mime: string, filename: string}}|array{type: 'warning', reason: string, source: string}>
     */
    private function collectBinarySources(?string $picsCellValue, ?string $hyperlinkUrl, array $embeddedDrawings, array $context): iterable
    {
        $seen = [];

        $cellRaw = (string) ($picsCellValue ?? '');
        $resolver = $context['dispimg_resolver'] ?? null;

        if ($resolver instanceof ExcelDispimgResolver && $resolver->supportsArchive()) {
            foreach (self::extractDispimgIdsFromCell($cellRaw) as $dispId) {
                $bin = $resolver->getImageByDispimgId($dispId);
                if ($bin !== null) {
                    $key = md5($bin['binary']);
                    if (! isset($seen[$key])) {
                        $seen[$key] = true;
                        yield ['type' => 'payload', 'payload' => $bin];
                    }
                } else {
                    yield ['type' => 'warning', 'reason' => 'DISPIMG cell image could not be loaded (check xl/cellimages.xml / xl/media for this id).', 'source' => $dispId];
                }
            }
        }

        foreach ($this->parseUrlsAndDataFromCell(self::stripDispimgFormulas($cellRaw)) as $token) {
            $bin = $this->resolveToken($token);
            if ($bin !== null) {
                $key = md5($bin['binary']);
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    yield ['type' => 'payload', 'payload' => $bin];
                }
            } elseif (trim((string) $token) !== '' && trim((string) $token) !== '=') {
                yield ['type' => 'warning', 'reason' => 'Could not resolve pics cell token as URL or data URL.', 'source' => Str::limit((string) $token, 200)];
            }
        }

        if ($hyperlinkUrl !== null && filter_var($hyperlinkUrl, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $hyperlinkUrl)) {
            $bin = $this->downloadUrl($hyperlinkUrl);
            if ($bin !== null) {
                $key = md5($bin['binary']);
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    yield ['type' => 'payload', 'payload' => $bin];
                }
            } else {
                yield ['type' => 'warning', 'reason' => 'Hyperlink URL download failed or did not return a valid image.', 'source' => $hyperlinkUrl];
            }
        }

        foreach ($embeddedDrawings as $drawing) {
            $desc = self::describeDrawingForLog($drawing);
            $bin = $this->drawingToBinary($drawing, $desc);
            if ($bin !== null) {
                $key = md5($bin['binary']);
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    yield ['type' => 'payload', 'payload' => $bin];
                }
            } else {
                yield ['type' => 'warning', 'reason' => 'Embedded Excel drawing could not be converted to image binary.', 'source' => json_encode($desc)];
            }
        }
    }

    /**
     * Excel / WPS picture-in-cell: =DISPIMG("ID_…") — IDs match cNvPr/@name in xl/cellimages.xml.
     *
     * @return list<string>
     */
    public static function extractDispimgIdsFromCell(string $cell): array
    {
        if (trim($cell) === '') {
            return [];
        }

        if (! preg_match_all('/(?:_xlfn\.)?DISPIMG\s*\(\s*["\']([^"\']+)["\']/iu', $cell, $m)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            $m[1] ?? [],
            fn ($id) => trim((string) $id) !== ''
        )));
    }

    /** Remove DISPIMG formulas before splitting the cell into URL tokens (avoids bogus "=" / "1)" fragments). */
    public static function stripDispimgFormulas(string $cell): string
    {
        if ($cell === '') {
            return '';
        }

        $out = preg_replace('/=\s*(?:_xlfn\.)?DISPIMG\s*\([^)]*\)/iu', ' ', $cell);
        if (! is_string($out)) {
            $out = $cell;
        } else {
            $out = preg_replace('/(?:^|\s)(?:_xlfn\.)?DISPIMG\s*\([^)]*\)/iu', ' ', $out) ?? $out;
        }

        return trim(preg_replace('/\s+/u', ' ', $out) ?? '');
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    private static function logSafeContext(array $context): array
    {
        unset($context['dispimg_resolver']);

        return $context;
    }

    /**
     * @return list<string>
     */
    private function parseUrlsAndDataFromCell(?string $cell): array
    {
        if ($cell === null || trim($cell) === '') {
            return [];
        }

        $cell = trim($cell);

        if (preg_match('/^data:image\/[^;]+;base64,/i', $cell)) {
            return [$cell];
        }

        $parts = preg_split('/[\s|,\n\r;]+/', $cell, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter(array_map('trim', $parts ?: [])));
    }

    /**
     * @return array{binary: string, mime: string, filename: string}|null
     */
    private function resolveToken(string $token): ?array
    {
        if (preg_match('/^data:image\/(\w+);base64,(.+)$/is', $token, $m)) {
            $raw = base64_decode((string) $m[2], true);
            if ($raw === false || $raw === '') {
                return null;
            }

            $mime = 'image/'.strtolower($m[1]);
            if (! str_starts_with($mime, 'image/')) {
                return null;
            }

            return [
                'binary' => $raw,
                'mime' => $mime,
                'filename' => 'embedded.'.strtolower($m[1]),
            ];
        }

        if (filter_var($token, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $token)) {
            return $this->downloadUrl($token);
        }

        return null;
    }

    /**
     * @return array{binary: string, mime: string, filename: string}|null
     */
    private function downloadUrl(string $url): ?array
    {
        if (! preg_match('#^https?://#i', $url)) {
            return null;
        }

        try {
            $response = Http::timeout(45)
                ->connectTimeout(15)
                ->withHeaders([
                    'Accept' => 'image/avif,image/webp,image/apng,image/*,*/*;q=0.8',
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $binary = $response->body();
            if ($binary === '' || strlen($binary) > 15 * 1024 * 1024) {
                return null;
            }

            $mime = $this->detectMime($binary, $response->header('Content-Type'));
            if ($mime === null || ! str_starts_with((string) $mime, 'image/')) {
                return null;
            }

            $filename = $this->guessFilenameFromUrl($url, $mime);

            return ['binary' => $binary, 'mime' => $mime, 'filename' => $filename];
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $desc  from describeDrawingForLog
     * @return array{binary: string, mime: string, filename: string}|null
     */
    private function drawingToBinary(BaseDrawing $drawing, array $desc): ?array
    {
        try {
            if ($drawing instanceof MemoryDrawing) {
                return $this->memoryDrawingToBinary($drawing);
            }

            if ($drawing instanceof Drawing) {
                return $this->fileDrawingToBinary($drawing);
            }

            return null;
        } catch (Throwable $e) {
            Log::warning('product_import.gallery.drawing_exception', [
                'php_class' => $desc['php_class'] ?? $drawing::class,
                'anchor' => $desc['anchor_top_left'] ?? $drawing->getCoordinates(),
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @return array{binary: string, mime: string, filename: string}|null
     */
    private function memoryDrawingToBinary(MemoryDrawing $drawing): ?array
    {
        $resource = $drawing->getImageResource();
        if ($resource === null) {
            return null;
        }

        ob_start();
        $fn = $drawing->getRenderingFunction();
        if ($fn === MemoryDrawing::RENDERING_JPEG) {
            imagejpeg($resource, null, 90);
        } elseif ($fn === MemoryDrawing::RENDERING_GIF) {
            imagegif($resource);
        } elseif (is_callable($fn)) {
            call_user_func($fn, $resource);
        } else {
            imagepng($resource);
        }

        $binary = ob_get_clean();
        if ($binary === false || $binary === '') {
            return null;
        }

        $mime = $drawing->getMimeType();

        return [
            'binary' => $binary,
            'mime' => $mime,
            'filename' => $drawing->getIndexedFilename(),
        ];
    }

    /**
     * @return array{binary: string, mime: string, filename: string}|null
     */
    private function fileDrawingToBinary(Drawing $drawing): ?array
    {
        $path = $drawing->getPath();
        if ($path === '') {
            return null;
        }

        if (preg_match('/^data:image\/[^;]+;base64,/i', $path)) {
            return $this->resolveToken($path);
        }

        $binary = @file_get_contents($path);
        if ($binary === false || $binary === '') {
            return null;
        }

        $mime = $this->detectMime($binary, null);
        if ($mime === null || ! str_starts_with((string) $mime, 'image/')) {
            return null;
        }

        return [
            'binary' => $binary,
            'mime' => $mime,
            'filename' => $drawing->getFilename() ?: 'image.bin',
        ];
    }

    private function detectMime(string $binary, ?string $headerContentType): ?string
    {
        return self::detectMimeBuffer($binary, $headerContentType);
    }

    private static function detectMimeBuffer(string $binary, ?string $headerContentType): ?string
    {
        if ($headerContentType && str_contains($headerContentType, ';')) {
            $headerContentType = trim(explode(';', $headerContentType)[0]);
        }
        if ($headerContentType && str_starts_with($headerContentType, 'image/')) {
            return $headerContentType;
        }

        if (! function_exists('finfo_open')) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($binary);

        return $mime ?: null;
    }

    private function guessFilenameFromUrl(string $url, string $mime): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        $base = $path ? basename($path) : '';
        if ($base !== '' && preg_match('/\.(jpe?g|png|gif|webp|bmp|svg)$/i', $base)) {
            return $base;
        }

        $ext = match (true) {
            str_contains($mime, 'jpeg') => 'jpg',
            str_contains($mime, 'png') => 'png',
            str_contains($mime, 'gif') => 'gif',
            str_contains($mime, 'webp') => 'webp',
            default => 'bin',
        };

        return Str::uuid()->toString().'.'.$ext;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function persistMedia(Product $product, string $binary, string $mime, string $filename, int $sortOrder, bool $debug, array $context): Media
    {
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if ($ext === '' || strlen($ext) > 8) {
            $ext = match (true) {
                str_contains($mime, 'jpeg') => 'jpg',
                str_contains($mime, 'png') => 'png',
                str_contains($mime, 'gif') => 'gif',
                str_contains($mime, 'webp') => 'webp',
                default => 'img',
            };
            $filename = Str::uuid()->toString().'.'.$ext;
        }

        $relativeDir = 'products/'.$product->id;
        $relativePath = $relativeDir.'/'.Str::uuid()->toString().'.'.$ext;

        Storage::disk('public')->put($relativePath, $binary);

        $absPublic = Storage::disk('public')->path($relativePath);
        if (! is_file($absPublic) || filesize($absPublic) === 0) {
            Log::warning('product_import.gallery.storage_file_missing', array_merge(self::logSafeContext($context), [
                'product_id' => $product->getKey(),
                'relative_path' => $relativePath,
                'absolute_path' => $absPublic,
                'note' => 'Run php artisan storage:link and check storage/app/public is writable.',
            ]));
        }

        $media = $product->media()->create([
            'model_type' => Product::class,
            'model_id' => $product->getKey(),
            'collection' => 'gallery',
            'disk' => 'public',
            'path' => $relativePath,
            'filename' => $filename,
            'mime_type' => $mime,
            'size' => strlen($binary),
            'alt' => null,
            'sort_order' => $sortOrder,
        ]);

        if ($debug) {
            $exists = Storage::disk('public')->exists($relativePath);
            Log::info('product_import.gallery.storage_verify', [
                'product_id' => $product->getKey(),
                'excel_row' => $context['excel_row'] ?? null,
                'relative_path' => $relativePath,
                'exists_on_disk' => $exists,
                'bytes_on_disk' => $exists ? Storage::disk('public')->size($relativePath) : null,
            ]);
        }

        return $media;
    }
}
