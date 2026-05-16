<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'status' => $this->status,
            'priority' => $this->priority,
            'closed_at' => $this->closed_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'messages' => $this->whenLoaded('publicMessages', fn () => SupportMessageResource::collection($this->publicMessages->load('user:id,name'))),
            'messages_count' => $this->when(isset($this->messages_count), fn () => $this->messages_count),
        ];
    }
}
