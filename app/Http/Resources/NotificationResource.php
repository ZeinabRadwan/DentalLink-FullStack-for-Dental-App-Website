<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * @var \Illuminate\Notifications\DatabaseNotification
     */
    public $resource;

    public function toArray(Request $request): array
    {
        $data = is_array($this->resource->data) ? $this->resource->data : json_decode($this->resource->data, true);
        return [
            'id' => $this->resource->id,
            'type' => $this->resource->type,
            'data' => $data,
            'read_at' => $this->resource->read_at?->toIso8601String(),
            'created_at' => $this->resource->created_at->toIso8601String(),
        ];
    }
}
