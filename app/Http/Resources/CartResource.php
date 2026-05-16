<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totals = app(\App\Services\CartService::class)->getTotals($this->resource);
        $items = $this->items->map(function ($item) {
            $price = $item->productVariant?->price ?? $item->product->price;
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,
                'product_name' => $item->product->name,
                'sku' => $item->productVariant?->sku ?? $item->product->sku,
                'quantity' => $item->quantity,
                'unit_price' => (float) $price,
                'total_price' => (float) ($price * $item->quantity),
            ];
        });
        return [
            'id' => $this->id,
            'subtotal' => $totals['subtotal'],
            'item_count' => $totals['item_count'],
            'items' => $items,
        ];
    }
}
