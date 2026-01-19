<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function list(array $filters = [])
    {
        return Product::query()
            ->with('category') 
            ->when(
                $filters['category'] ?? null,
                fn ($q, $c) => $q->where('category_id', $c)
            )
            ->when(
                $filters['search'] ?? null,
                fn ($q, $s) => $q->where(function ($query) use ($s) {
                    $query->where('name', 'like', "%{$s}%")
                          ->orWhere('sku', 'like', "%{$s}%");
                })
            )
            ->paginate(10);
    }

    public function create(array $data): Product
    {
               
        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }
}
