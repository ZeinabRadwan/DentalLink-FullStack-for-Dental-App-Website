<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array (full details for single product).
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price !== null ? (float) $this->compare_at_price : null,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'is_premium' => $this->is_premium,
            'weight' => $this->weight !== null ? (float) $this->weight : null,
            'stock_quantity' => $this->stock_quantity,
            'track_quantity' => $this->track_quantity,
            'allow_backorder' => $this->allow_backorder,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'sort_order' => $this->sort_order,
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
            'media' => $this->whenLoaded('media', fn () => $this->media->map(fn ($m) => [
                'id' => $m->id,
                'url' => $m->disk === 'public' ? asset('storage/' . $m->path) : $m->path,
                'alt' => $m->alt,
                'sort_order' => $m->sort_order,
            ])->values()->all()),
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id,
                'name' => $v->name,
                'sku' => $v->sku,
                'price' => (float) $v->price,
                'compare_at_price' => $v->compare_at_price !== null ? (float) $v->compare_at_price : null,
                'stock_quantity' => $v->stock_quantity,
                'attributes' => $v->attributes,
                'is_active' => $v->is_active,
            ])->values()->all()),
        ];
    }
}
