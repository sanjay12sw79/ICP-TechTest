<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    /**
     * GET /api/orders
     * List current user's orders
     */
    public function index(Request $request, OrderService $service)
    {
        $orders = $service->listForUser($request->user()->id);

        return OrderResource::collection($orders);
    }

    /**
     * POST /api/orders
     * Create a new order (transaction-safe)
     */
    public function store(OrderStoreRequest $request, OrderService $service): JsonResponse
    {
        try {
            $order = $service->create(
                $request->validated()['items'],
                $request->user()->id
            );

            return response()->json([
                'message'  => 'Order placed successfully',
                'order_id' => $order->id,
                'status'   => $order->status,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
