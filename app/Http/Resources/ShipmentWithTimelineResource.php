<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentWithTimelineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = (new ShipmentResource($this))->toArray($request);
        $data['timeline'] = $this->whenLoaded('statusEvents', function () {
            return $this->statusEvents->map(fn ($e) => [
                'status' => $e->status,
                'note' => $e->note,
                'occurred_at' => $e->occurred_at->toIso8601String(),
            ]);
        });
        return $data;
    }
}
