<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => $products,
        ]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::query()->create($request->validated());

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    public function lowStock(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'threshold' => ['nullable', 'integer', 'min:0'],
        ]);

        $threshold = isset($validated['threshold'])
            ? (int) $validated['threshold']
            : (int) config('inventory.low_stock_threshold', 5);

        $products = Product::query()
            ->lowStock($threshold)
            ->get();

        return response()->json([
            'threshold' => $threshold,
            'data' => $products,
        ]);
    }
}
