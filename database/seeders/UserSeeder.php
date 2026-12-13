<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Character Coffee',
                'email' => 'admin@charactercoffee.com',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Cashier Character Coffee',
                'email' => 'cashier@charactercoffee.com',
                'role' => 'cashier',
                'is_active' => true,
            ],
            [
                'name' => 'Barista Character Coffee',
                'email' => 'barista@charactercoffee.com',
                'role' => 'barista',
                'is_active' => true,
            ],
            [
                'name' => 'Pelanggan Character Coffee',
                'email' => 'customer@charactercoffee.com',
                'role' => 'customer',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            if (User::where('email', $user['email'])->exists()) {
                continue;
            }

            User::factory()->create([
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'is_active' => $user['is_active'],
            ]);
        }
    }
}
