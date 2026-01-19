<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'sku'      => $this->sku,
            'price'    => $this->price,
            'stock'    => $this->stock_quantity,
            'in_stock' => $this->stock_quantity > 0,
            'category' => [
                'id'   => $this->category?->id,
                'name' => $this->category?->name,
            ],
        ];
    }
}
