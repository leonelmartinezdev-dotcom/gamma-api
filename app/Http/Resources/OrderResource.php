<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'priority' => $this->priority,
            'sector' => $this->whenLoaded('sector', fn() => [
                'id' => $this->sector->id,
                'name' => $this->sector->name,
            ]),
            'type' => $this->whenLoaded('type', fn() => [
                'id' => $this->type->id,
                'name' => $this->type->name,
            ]),
            'owner' => $this->whenLoaded('owner', fn() => [
                'id' => $this->owner->id,
                'name' => $this->owner->name
            ]),
            'order_status' => $this->whenLoaded('status', fn() => [
                'id' => $this->status->id,
                'name' => $this->status->name
            ]),
            'status_change_reason' => $this->status_change_reason,
            'status_change_by' => $this->status_change_by,
            'status_change_at' => $this->status_change_at,
            'items' => $this->whenLoaded('items', fn() => $this->items->map(fn($item) => [
                'id' => $item->id,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'subtotal' => number_format($item->quantity * $item->unit_price, 2, '.', ''),
            ])),
            'parent' => $this->whenLoaded('parentOrder', fn() => [
                'id' => $this->parentOrder->id,
                'name' => $this->parentOrder->description
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
