<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'items' => $this->items->map(function ($p) {
                return [
                    'product' => [
                        'id' => $p->product->id,
                        'name' => $p->product->name,
                        'sku' => $p->product->sku,
                        'price' => $p->product->price,
                    ],
                    'quantity' => (int) $p->quantity,
                ];
            })->values(),
        ];
    }
}
