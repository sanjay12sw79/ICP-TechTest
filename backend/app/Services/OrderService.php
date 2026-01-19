<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    public function create(array $items, int $userId): Order
    {
        return DB::transaction(function () use ($items, $userId) {

            $order = Order::create([
                'user_id' => $userId,
                'status'  => 'pending',
            ]);

            foreach ($items as $item) {
                $product = Product::lockForUpdate()
                    ->findOrFail($item['product_id']);
                    
                if ($product->stock_quantity < $item['quantity']) {
                    throw new Exception('Insufficient stock');
                }

                $product->decrement('stock_quantity', $item['quantity']);
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price, // snapshot price
                ]);
            }

            $order->update(['status' => 'completed']);

            return $order;
        });
    }
    public function listForUser(int $userId)
        {
            return \App\Models\Order::query()
                ->where('user_id', $userId)
                ->with([
                    'items.product', // eager load to avoid N+1
                ])
                ->latest()
                ->paginate(10);
        }

}
