<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function orders(string $email): JsonResponse
    {
        $normalizedEmail = strtolower(trim(urldecode($email)));

        $customer = Customer::query()
            ->where('email', $normalizedEmail)
            ->first();

        if (! $customer) {
            return response()->json([
                'message' => 'Customer not found.',
            ], 404);
        }

        $orders = $customer->orders()
            ->with('items.product')
            ->latest('id')
            ->get();

        return response()->json([
            'customer' => $customer,
            'orders' => $orders,
        ]);
    }
}
