# Store Order & Inventory Mini-System

A Laravel 13 application for recording retail counter orders against a shared product catalog while keeping stock synchronized across multiple billing counters.

## Tech Stack
- PHP 8.3+ / Laravel 13
- SQLite (default) or MySQL
- Tailwind CSS v4 + Vite
- PHPUnit 12

## Setup Instructions

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Run migrations & seed sample products/customers
php artisan migrate --seed

# 4. Build frontend assets
npm run build

# 5. Start the application and queue worker
php artisan serve
php artisan queue:work
```

> **Note (Windows PHP)**: If `pdo_sqlite` is not enabled globally in `php.ini`, run artisan commands with `php -d extension=pdo_sqlite -d extension=sqlite3 artisan ...` or enable `extension=pdo_sqlite` in `php.ini`.

## API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/orders` | Create an order, validate & deduct stock, queue confirmation email |
| `GET` | `/api/customers/{email}/orders` | Fetch a customer's profile and order history by email |
| `GET` | `/api/products` | List all products in the catalog |
| `GET` | `/api/products/low-stock?threshold=5` | List products at or below the configurable low-stock threshold |

### Sample `POST /api/orders` Payload
```json
{
  "customer_email": "thomas@example.com",
  "customer_name": "Thomas",
  "amount_given": 250,
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 2, "quantity": 5 }
  ]
}
```

## Design Decisions & Assumptions
- **Concurrency across multiple billing counters**: `OrderService::createOrder()` wraps the checkout in `DB::transaction()` and acquires pessimistic row locks (`lockForUpdate()`) on `products` ordered by `id` ascending to prevent overselling and deadlocks.
- **Duplicate product lines**: If the same `product_id` is submitted multiple times in `items`, quantities are merged before validating stock.
- **Server-side pricing & tax**: Line subtotals (`unit_price * quantity`), line tax (`line_subtotal * tax_percentage / 100`), and grand total are always computed server-side and snapshotted onto `order_items`.
- **Low-stock threshold**: Configured via `LOW_STOCK_THRESHOLD` in `.env` (`config/inventory.php`, default `5`), matching `stock_on_hand <= threshold`, and overridable per request via `?threshold=`.
- **Queued email confirmation**: `SendOrderConfirmationJob` (`ShouldQueue`) is dispatched with `->afterCommit()` and writes a structured confirmation entry to `storage/logs/laravel.log`.

## Running Tests

```bash
php artisan test
```
