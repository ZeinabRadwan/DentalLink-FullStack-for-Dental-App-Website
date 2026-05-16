<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Requests\Admin\ProductImportRequest;
use App\Imports\ProductsImport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;
use Throwable;

class ProductImportController extends BaseAdminController
{
    public function index(): View
    {
        return $this->view('products.import');
    }

    public function store(ProductImportRequest $request): RedirectResponse|JsonResponse
    {
        $json = $this->importWantsJson($request);

        $uploaded = $request->file('file');
        $realPath = $uploaded->getRealPath();
        $import = new ProductsImport(null, is_string($realPath) ? $realPath : null);

        try {
            Excel::import($import, $uploaded);
        } catch (ExcelValidationException $e) {
            $failures = $e->failures();
            $messages = [];
            foreach ($failures as $f) {
                $messages[] = 'Row '.$f->row().': '.implode(', ', $f->errors());
            }
            $msg = 'Validation failed: '.implode(' ', $messages);

            Log::warning('product_import.excel_validation_exception', [
                'message' => $msg,
                'failure_count' => count($failures),
            ]);

            if ($json) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        } catch (Throwable $e) {
            Log::error('product_import.throwable', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'partial_stats' => $import->getImportStatistics(),
            ]);

            $msg = 'Import failed: '.$e->getMessage();

            if ($json) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'stats' => $this->statsForClient($import),
                ], 422);
            }

            return back()->with('error', $msg);
        }

        $stats = $import->getImportStatistics();
        $statsPayload = $this->statsForClient($import);

        if ($stats['saved_count'] === 0) {
            Log::warning('product_import.completed_without_saves', $stats);

            $msg = $import->userFacingSummary();

            if ($json) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'stats' => $statsPayload,
                ], 422);
            }

            return back()->with('error', $msg)->with('import_stats', $statsPayload);
        }

        $msg = $import->userFacingSummary();

        if ($json) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'redirect' => route('admin.products.index'),
                'stats' => $statsPayload,
            ]);
        }

        return redirect()->route('admin.products.index')->with('status', $msg)->with('import_stats', $statsPayload);
    }

    /**
     * @return array<string, mixed>
     */
    private function statsForClient(ProductsImport $import): array
    {
        $stats = $import->getImportStatistics();
        $stats['saved_product_ids'] = array_slice($stats['saved_product_ids'], 0, 200);

        return $stats;
    }

    /**
     * Laravel's expectsJson() is false for some XHR/fetch combos (Accept header quirks).
     * The import page uses JS and needs JSON, not a 302 redirect.
     */
    private function importWantsJson(Request $request): bool
    {
        return $request->expectsJson()
            || $request->ajax()
            || $request->wantsJson()
            || $request->acceptsJson();
    }
}
