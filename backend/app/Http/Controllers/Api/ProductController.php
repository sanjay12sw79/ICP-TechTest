<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /api/products
     * List products with optional search & category filters
     */
    public function index(Request $request, ProductService $service)
    {
        $products = $service->list(
            $request->only(['category', 'search'])
        );

        return ProductResource::collection($products);
    }

    /**
     * POST /api/products
     * Create a new product
     */
    public function store(ProductStoreRequest $request, ProductService $service)
    {

        $product = $service->create($request->validated());

        return (new ProductResource(
            $product->load('category')
        ))->response()->setStatusCode(201);
    }
}
