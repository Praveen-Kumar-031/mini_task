<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Colgate Toothpaste',
                'code' => 'PRD-COL-001',
                'price' => 50.00,
                'tax_percentage' => 12.00,
                'stock_on_hand' => 45,
            ],
            [
                'name' => 'Parle-G Biscuit',
                'code' => 'PRD-PRL-002',
                'price' => 10.00,
                'tax_percentage' => 5.00,
                'stock_on_hand' => 120,
            ],
            [
                'name' => 'Aashirvaad Atta 5kg',
                'code' => 'PRD-ASH-003',
                'price' => 260.00,
                'tax_percentage' => 5.00,
                'stock_on_hand' => 28,
            ],
            [
                'name' => 'Tata Salt 1kg',
                'code' => 'PRD-TAT-004',
                'price' => 28.00,
                'tax_percentage' => 0.00,
                'stock_on_hand' => 60,
            ],
            [
                'name' => 'Amul Butter 100g',
                'code' => 'PRD-AML-005',
                'price' => 58.00,
                'tax_percentage' => 12.00,
                'stock_on_hand' => 22,
            ],
            [
                'name' => 'Bread',
                'code' => 'PRD-BRD-006',
                'price' => 45.00,
                'tax_percentage' => 0.00,
                'stock_on_hand' => 4,
            ],
            [
                'name' => 'Milk 1L',
                'code' => 'PRD-MLK-007',
                'price' => 64.00,
                'tax_percentage' => 0.00,
                'stock_on_hand' => 3,
            ],
            [
                'name' => 'Eggs (12)',
                'code' => 'PRD-EGG-008',
                'price' => 84.00,
                'tax_percentage' => 0.00,
                'stock_on_hand' => 2,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
