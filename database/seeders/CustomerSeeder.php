<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Thomas',
                'email' => 'thomas@example.com',
            ],
            [
                'name' => 'Ananya Sharma',
                'email' => 'ananya@example.com',
            ],
            [
                'name' => 'Karthik Raj',
                'email' => 'karthik@example.com',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }

        if (Customer::count() < 8) {
            Customer::factory()->count(5)->create();
        }
    }
}
