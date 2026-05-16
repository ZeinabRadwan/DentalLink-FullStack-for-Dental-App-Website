<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $arr = [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'added_at' => $this->created_at->toIso8601String(),
        ];
        if ($this->relationLoaded('product')) {
            $arr['product'] = [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
                'price' => (float) $this->product->price,
                'reviews_avg_rating' => $this->product->reviews_avg_rating !== null ? (float) $this->product->reviews_avg_rating : null,
                'reviews_count' => (int) ($this->product->reviews_count ?? 0),
            ];
        }
        return $arr;
    }
}
