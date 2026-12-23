<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $orderId,
    ) {}

    public function handle(): void
    {
        $order = Order::with(['customer', 'items.product'])->find($this->orderId);

        if (! $order) {
            return;
        }

        $lines = $order->items->map(fn ($item) => sprintf(
            '%s x%d (₹%s)',
            $item->product?->name ?? 'Product #'.$item->product_id,
            $item->quantity,
            number_format((float) $item->line_total, 2)
        ))->implode(', ');

        Log::info('Simulated order confirmation email sent.', [
            'order_number' => $order->order_number,
            'customer_email' => $order->customer?->email,
            'customer_name' => $order->customer?->name,
            'subtotal' => (string) $order->subtotal,
            'tax_total' => (string) $order->tax_total,
            'grand_total' => (string) $order->grand_total,
            'items' => $lines,
        ]);
    }
}
