<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    /**
     * Transform the resource into an array (listing: minimal fields).
     */
    public function toArray(Request $request): array
    {
        $firstMedia = $this->whenLoaded('media', fn () => $this->media->first());
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price !== null ? (float) $this->compare_at_price : null,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'is_premium' => $this->is_premium,
            'stock_quantity' => $this->stock_quantity,
            'reviews_avg_rating' => $this->reviews_avg_rating !== null ? (float) $this->reviews_avg_rating : null,
            'reviews_count' => (int) ($this->reviews_count ?? 0),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'brand' => $this->whenLoaded('brand', fn () => [
                'id' => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ]),
            'image_url' => $firstMedia && $firstMedia->disk === 'public'
                ? asset('storage/' . $firstMedia->path)
                : ($firstMedia ? $firstMedia->path : null),
        ];
    }
}
