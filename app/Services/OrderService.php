<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Jobs\SendOrderConfirmationJob;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Create an order atomically, deducting stock under pessimistic row locks.
     *
     * @param  array{
     *     customer_email: string,
     *     customer_name: string,
     *     amount_given?: float|int|string|null,
     *     items: array<int, array{product_id: int, quantity: int}>
     * }  $payload
     */
    public function createOrder(array $payload): Order
    {
        $mergedQuantities = $this->mergeItemQuantities($payload['items']);
        $productIds = array_keys($mergedQuantities);
        sort($productIds);

        $order = DB::transaction(function () use ($payload, $mergedQuantities, $productIds): Order {
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $shortages = [];
            foreach ($productIds as $productId) {
                $product = $products->get($productId);
                $requested = $mergedQuantities[$productId];

                if (! $product || $product->stock_on_hand < $requested) {
                    $shortages[] = [
                        'product_id' => $productId,
                        'product_name' => $product?->name ?? 'Unknown Product',
                        'requested' => $requested,
                        'available' => $product?->stock_on_hand ?? 0,
                    ];
                }
            }

            if ($shortages !== []) {
                throw new InsufficientStockException($shortages);
            }

            $email = strtolower(trim($payload['customer_email']));
            $customer = Customer::query()->updateOrCreate(
                ['email' => $email],
                ['name' => trim($payload['customer_name'])]
            );

            $subtotal = 0.0;
            $taxTotal = 0.0;
            $orderItemsData = [];

            foreach ($productIds as $productId) {
                /** @var Product $product */
                $product = $products->get($productId);
                $quantity = $mergedQuantities[$productId];
                $unitPrice = (float) $product->price;
                $taxPercentage = (float) $product->tax_percentage;

                $lineSubtotal = round($unitPrice * $quantity, 2);
                $lineTax = round($lineSubtotal * ($taxPercentage / 100), 2);
                $lineTotal = round($lineSubtotal + $lineTax, 2);

                $subtotal = round($subtotal + $lineSubtotal, 2);
                $taxTotal = round($taxTotal + $lineTax, 2);

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'tax_percentage' => $taxPercentage,
                    'line_subtotal' => $lineSubtotal,
                    'line_tax' => $lineTax,
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock_on_hand', $quantity);
            }

            $grandTotal = round($subtotal + $taxTotal, 2);
            $amountGiven = isset($payload['amount_given']) && $payload['amount_given'] !== ''
                ? round((float) $payload['amount_given'], 2)
                : null;
            $balanceReturned = $amountGiven !== null
                ? round($amountGiven - $grandTotal, 2)
                : null;

            $order = Order::query()->create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $customer->id,
                'subtotal' => $subtotal,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
                'amount_given' => $amountGiven,
                'balance_returned' => $balanceReturned,
            ]);

            $order->items()->createMany($orderItemsData);

            return $order;
        });

        SendOrderConfirmationJob::dispatch($order->id)->afterCommit();

        return $order->load(['customer', 'items.product']);
    }

    /**
     * Combine duplicate product_id lines so stock is validated against total quantity.
     *
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     * @return array<int, int>
     */
    private function mergeItemQuantities(array $items): array
    {
        $merged = [];

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $merged[$productId] = ($merged[$productId] ?? 0) + $quantity;
        }

        return $merged;
    }

    private function generateOrderNumber(): string
    {
        return sprintf('ORD-%s-%s', now()->format('Ymd'), strtoupper(Str::random(6)));
    }
}
