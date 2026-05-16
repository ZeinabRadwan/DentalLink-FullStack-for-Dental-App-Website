<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasSlug
{
    /**
     * Ensure unique slug for the given model. If slug is empty, generate from nameAttribute.
     */
    public static function resolveSlug(Model $model, ?string $slug, string $nameAttribute = 'name', ?int $ignoreId = null): string
    {
        $base = $slug !== null && $slug !== '' ? $slug : Str::slug($model->getAttribute($nameAttribute));
        $slug = $base;
        $count = 0;
        $modelClass = get_class($model);
        $query = $modelClass::query()->where('slug', $slug);
        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }
        while ($query->exists()) {
            $count++;
            $slug = $base . '-' . $count;
            $query = $modelClass::query()->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }
        }
        return $slug;
    }
}
