# AI Prompt Log

**Project:** Store Order & Inventory Mini-System  
**Client / Assignment:** Mallow Technologies – Laravel Developer Mini Task  
**Repository:** `Praveen-Kumar-031/mini_task`  
**Development Assistant:** Antigravity (Google DeepMind)  
**Development Date:** 22–23 December 2026

---

## Development Prompt History

### 1. Implementation Planning & Architecture
**Date:** 22 December 2026

**Prompt:**
> Based on the assignment requirements and reference image, provide a detailed implementation plan.

**Outcome:**
- Defined the database structure and application architecture.
- Planned models, migrations, API endpoints, and relationships.
- Designed a transaction-safe `OrderService` with stock locking.
- Planned queued order confirmation notifications.
- Defined the billing interface and testing strategy.

### 2. GitHub Repository Setup
**Date:** 22 December 2026

**Prompt:**
> Before implementing the plan, we need to create a repository on GitHub.

**Outcome:**
- Created the GitHub repository.
- Configured the local Git repository and remote origin.
- Successfully pushed the project to the `main` branch.

### 3. Core Application Implementation
**Date:** 22 December 2026

**Prompt:**
> Proceed with the above implementation.

**Outcome:**
- Installed and configured Laravel Boost.
- Created migrations and models for Products, Customers, Orders, and Order Items.
- Implemented factories, seeders, and inventory configuration.
- Developed a transactional `OrderService` with:
  - Database transactions.
  - Row-level locking using `lockForUpdate()`.
  - Server-side price and tax calculations.
  - Atomic inventory deduction.
- Implemented the queued `SendOrderConfirmationJob`.
- Developed the required API endpoints:
  - `POST /api/orders`
  - `GET /api/customers/{email}/orders`
  - `GET /api/products`
  - `GET /api/products/low-stock`
- Developed the Store Billing interface using Blade and Tailwind CSS.
- Added PHPUnit feature tests for order API functionality.

### 4. MySQL Database Configuration
**Date:** 22 December 2026

**Prompt:**
> Create a database in MySQL.

**Outcome:**
- Configured Laravel to use MySQL.
- Updated database connection settings in `.env`.
- Configured the application to use the `mini_task` database.
- Prepared the database for migrations and seeding.

### 5. Database Seeding
**Date:** 22 December 2026

**Prompt:**
> Provide the commands to run the database seeders.

**Outcome:**
- Provided Laravel Artisan commands for:
  - Running all seeders.
  - Running migrations with seeders.
  - Refreshing the database with seed data.
  - Executing individual seeders.

### 6. Product Creation from Billing Interface
**Date:** 22 December 2026

**Prompt:**
> On clicking Add Product, provide an option to create a new product within the same interface with all mandatory fields.

**Outcome:**
- Implemented the `POST /api/products` endpoint.
- Added `StoreProductRequest` for server-side validation.
- Implemented product creation in `ProductController`.
- Added a Create New Product modal to the billing interface.
- Included mandatory product fields:
  - Product Name
  - Product Code
  - Price
  - Tax Percentage
  - Stock on Hand
- Added automatic product catalog refresh after creation.
- Updated the low-stock sidebar and automatically selected the newly created product.
- Added PHPUnit tests for product creation and validation.

---

## Summary

The project was developed incrementally, covering application architecture, repository setup, core Laravel implementation, database configuration, inventory management, billing functionality, and automated testing.

All implementation changes were made with the objective of fulfilling the Mallow Technologies Laravel Developer Mini Task requirements.