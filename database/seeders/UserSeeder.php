<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin Cinevora',   'email' => 'admin@cinevora.com',   'role' => 'admin'],
            ['name' => 'Manager Cinevora', 'email' => 'manager@cinevora.com', 'role' => 'manager'],
            ['name' => 'Petugas Cinevora', 'email' => 'petugas@cinevora.com', 'role' => 'petugas'],
            ['name' => 'User Demo',        'email' => 'user@cinevora.com',    'role' => 'user'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['password' => Hash::make('password123')])
            );
        }
    }
}
