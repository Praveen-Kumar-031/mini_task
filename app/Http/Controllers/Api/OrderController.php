<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $orderService): JsonResponse
    {
        try {
            $order = $orderService->createOrder($request->validated());
        } catch (InsufficientStockException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => [
                    'items' => array_map(
                        fn (array $shortage) => sprintf(
                            '%s: requested %d, only %d available.',
                            $shortage['product_name'],
                            $shortage['requested'],
                            $shortage['available']
                        ),
                        $e->shortages
                    ),
                ],
                'shortages' => $e->shortages,
            ], 422);
        }

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }
}
