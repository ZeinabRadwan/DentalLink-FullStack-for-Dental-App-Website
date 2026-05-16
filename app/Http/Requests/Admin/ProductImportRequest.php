<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->importWantsJson()) {
            throw new HttpResponseException(response()->json([
                'message' => (string) $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422));
        }

        parent::failedValidation($validator);
    }

    /**
     * Match ProductImportController so XHR/fetch always get JSON instead of a 302 redirect.
     */
    private function importWantsJson(): bool
    {
        return $this->expectsJson()
            || $this->ajax()
            || $this->wantsJson()
            || $this->acceptsJson();
    }

    public function rules(): array
    {
        $maxKb = (int) config('product_import.max_file_kb', 102400);

        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:'.$maxKb],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimes' => 'The file must be an Excel (.xlsx, .xls) or CSV file.',
        ];
    }
}
