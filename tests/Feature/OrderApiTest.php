<?php

namespace Tests\Feature;

use App\Jobs\SendOrderConfirmationJob;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_billing_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Store Billing');
    }

    public function test_creates_order_deducts_stock_and_dispatches_confirmation_job(): void
    {
        Queue::fake();

        $toothpaste = Product::factory()->create([
            'name' => 'Colgate Toothpaste',
            'price' => 50.00,
            'tax_percentage' => 12.00,
            'stock_on_hand' => 10,
        ]);

        $biscuit = Product::factory()->create([
            'name' => 'Parle-G Biscuit',
            'price' => 10.00,
            'tax_percentage' => 5.00,
            'stock_on_hand' => 20,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_email' => 'Thomas@Example.com',
            'customer_name' => 'Thomas',
            'amount_given' => 200,
            'items' => [
                ['product_id' => $toothpaste->id, 'quantity' => 2],
                ['product_id' => $biscuit->id, 'quantity' => 5],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.customer.email', 'thomas@example.com')
            ->assertJsonPath('data.subtotal', '150.00')
            ->assertJsonPath('data.tax_total', '14.50')
            ->assertJsonPath('data.grand_total', '164.50')
            ->assertJsonPath('data.balance_returned', '35.50');

        $this->assertDatabaseHas('products', [
            'id' => $toothpaste->id,
            'stock_on_hand' => 8,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $biscuit->id,
            'stock_on_hand' => 15,
        ]);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 2);

        $order = Order::firstOrFail();
        Queue::assertPushed(SendOrderConfirmationJob::class, fn (SendOrderConfirmationJob $job) => $job->orderId === $order->id);
    }

    public function test_rejects_order_and_rolls_back_when_stock_is_insufficient(): void
    {
        Queue::fake();

        $availableProduct = Product::factory()->create([
            'name' => 'Milk 1L',
            'price' => 64.00,
            'tax_percentage' => 0.00,
            'stock_on_hand' => 10,
        ]);

        $lowProduct = Product::factory()->create([
            'name' => 'Eggs (12)',
            'price' => 84.00,
            'tax_percentage' => 0.00,
            'stock_on_hand' => 2,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_email' => 'thomas@example.com',
            'customer_name' => 'Thomas',
            'items' => [
                ['product_id' => $availableProduct->id, 'quantity' => 3],
                ['product_id' => $lowProduct->id, 'quantity' => 5],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['items']);

        $this->assertDatabaseHas('products', [
            'id' => $availableProduct->id,
            'stock_on_hand' => 10,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $lowProduct->id,
            'stock_on_hand' => 2,
        ]);

        $this->assertDatabaseCount('orders', 0);
        Queue::assertNothingPushed();
    }

    public function test_merges_duplicate_product_lines_when_validating_stock(): void
    {
        Queue::fake();

        $product = Product::factory()->create([
            'name' => 'Bread',
            'price' => 45.00,
            'tax_percentage' => 0.00,
            'stock_on_hand' => 4,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_email' => 'ananya@example.com',
            'customer_name' => 'Ananya',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['items']);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_on_hand' => 4,
        ]);
        Queue::assertNothingPushed();
    }

    public function test_fetches_customer_order_history_by_email(): void
    {
        Queue::fake();

        $product = Product::factory()->create([
            'price' => 100.00,
            'tax_percentage' => 10.00,
            'stock_on_hand' => 10,
        ]);

        $this->postJson('/api/orders', [
            'customer_email' => 'karthik@example.com',
            'customer_name' => 'Karthik',
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertCreated();

        $historyResponse = $this->getJson('/api/customers/karthik@example.com/orders');

        $historyResponse->assertOk()
            ->assertJsonPath('customer.email', 'karthik@example.com')
            ->assertJsonCount(1, 'orders')
            ->assertJsonPath('orders.0.grand_total', '220.00');

        $this->getJson('/api/customers/unknown@example.com/orders')
            ->assertNotFound();
    }

    public function test_returns_products_below_configurable_low_stock_threshold(): void
    {
        config(['inventory.low_stock_threshold' => 5]);

        Product::factory()->create(['name' => 'In Stock Item', 'stock_on_hand' => 12]);
        Product::factory()->create(['name' => 'Boundary Item', 'stock_on_hand' => 5]);
        Product::factory()->create(['name' => 'Critical Item', 'stock_on_hand' => 2]);

        $defaultResponse = $this->getJson('/api/products/low-stock');

        $defaultResponse->assertOk()
            ->assertJsonPath('threshold', 5)
            ->assertJsonCount(2, 'data');

        $customResponse = $this->getJson('/api/products/low-stock?threshold=2');

        $customResponse->assertOk()
            ->assertJsonPath('threshold', 2)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Critical Item');
    }

    public function test_creates_new_product_and_validates_mandatory_fields(): void
    {
        $this->postJson('/api/products', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'code', 'price', 'tax_percentage', 'stock_on_hand']);

        $response = $this->postJson('/api/products', [
            'name' => 'Organic Honey 500g',
            'code' => 'PRD-HNY-009',
            'price' => 240.00,
            'tax_percentage' => 5.00,
            'stock_on_hand' => 15,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Organic Honey 500g')
            ->assertJsonPath('data.code', 'PRD-HNY-009')
            ->assertJsonPath('data.stock_on_hand', 15);

        $this->assertDatabaseHas('products', [
            'code' => 'PRD-HNY-009',
            'stock_on_hand' => 15,
        ]);

        // Duplicate code must be rejected
        $this->postJson('/api/products', [
            'name' => 'Duplicate Honey',
            'code' => 'PRD-HNY-009',
            'price' => 200.00,
            'tax_percentage' => 5.00,
            'stock_on_hand' => 5,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['code']);
    }
}
