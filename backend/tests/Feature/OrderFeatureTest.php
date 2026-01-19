<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_cannot_order_out_of_stock_items(): void
    {
        $user = User::factory()->create();

        $p = Product::factory()->create([
            'stock_quantity' => 0,
            'price' => 49.99,
        ]);

        $payload = [
            'items' => [
                ['product_id' => $p->id, 'quantity' => 1],
            ],
        ];

        $res = $this->actingAs($user)
            ->postJson('/api/orders', $payload);

        $res->assertStatus(422);

        // Stock unchanged
        $this->assertDatabaseHas('products', [
            'id' => $p->id,
            'stock_quantity' => 0,
        ]);

        // No order created
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    /** @test */
    public function inventory_decrements_correctly_when_order_is_created(): void
    {
        $user = User::factory()->create();

        $p1 = Product::factory()->create(['stock_quantity' => 10, 'price' => 49.99]);
        $p2 = Product::factory()->create(['stock_quantity' => 5,  'price' => 19.99]);

        $payload = [
            'items' => [
                ['product_id' => $p1->id, 'quantity' => 3],
                ['product_id' => $p2->id, 'quantity' => 2],
            ],
        ];

        $res = $this->actingAs($user)
            ->postJson('/api/orders', $payload);

        $res->assertCreated(); // 201

        // Stock decremented
        $this->assertDatabaseHas('products', [
            'id' => $p1->id,
            'stock_quantity' => 7,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $p2->id,
            'stock_quantity' => 3,
        ]);

        // Order exists + items exist
        $this->assertDatabaseCount('orders', 1);
        $orderId = Order::query()->first()->id;

        $this->assertDatabaseHas('order_items', [
            'order_id' => $orderId,
            'product_id' => $p1->id,
            'quantity' => 3,
            'price' => $p1->price,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $orderId,
            'product_id' => $p2->id,
            'quantity' => 2,
            'price' => $p2->price,
        ]);
    }

    /** @test */
    public function if_any_item_is_invalid_or_insufficient_nothing_is_decremented_and_no_order_is_created(): void
    {
        $user = User::factory()->create();

        $ok = Product::factory()->create(['stock_quantity' => 10, 'price' => 99.00]);
        $bad = Product::factory()->create(['stock_quantity' => 1,  'price' => 10.00]);

        $payload = [
            'items' => [
                ['product_id' => $ok->id, 'quantity' => 2],
                ['product_id' => $bad->id, 'quantity' => 5], // insufficient
            ],
        ];

        $res = $this->actingAs($user)
            ->postJson('/api/orders', $payload);

        $res->assertStatus(422);

        // Ensure both stocks unchanged (transaction rolled back)
        $this->assertDatabaseHas('products', [
            'id' => $ok->id,
            'stock_quantity' => 10,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $bad->id,
            'stock_quantity' => 1,
        ]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }
}
