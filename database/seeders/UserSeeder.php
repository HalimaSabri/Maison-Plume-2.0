<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@flowershop.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1234567890',
            'address' => '123 Admin Street, City, Country',
        ]);

        // Create supplier user
        $supplierUser = User::create([
            'name' => 'Supplier User',
            'email' => 'supplier@flowershop.com',
            'password' => Hash::make('password'),
            'role' => 'supplier',
            'phone' => '+1234567891',
            'address' => '456 Supplier Street, City, Country',
        ]);

        // Create supplier profile
        Supplier::create([
            'user_id' => $supplierUser->id,
            'company_name' => 'Beautiful Flowers Inc.',
            'contact_person' => 'Supplier User',
            'phone' => '+1234567891',
            'address' => '456 Supplier Street, City, Country',
            'tax_id' => 'TAX123456',
            'is_verified' => true,
        ]);

        // Create regular customers
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+1234567892',
                'address' => '789 Customer Street, City, Country',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+1234567893',
                'address' => '101 Customer Avenue, City, Country',
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+1234567894',
                'address' => '202 Customer Road, City, Country',
            ],
        ];

        foreach ($customers as $customer) {
            User::create($customer);
        }
    }
}
