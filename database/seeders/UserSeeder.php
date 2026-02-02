<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Juma',
                'middle_name' => 'Kassim',
                'last_name' => 'Ali',
                'email' => 'admin@foodorder.com',
                'phone' => '1234567890',
                'role_id' => 1, // System Administrator
                'password' => Hash::make('admin123'),
            ],
            [
                'first_name' => 'Fatuma',
                'middle_name' => null,
                'last_name' => 'Hassan',
                'email' => 'fatuma@example.com',
                'phone' => '1234567891',
                'role_id' => 2, // Restaurant Owner
                'role' => 'owner',
                'password' => Hash::make('password123'),
            ],
            [
                'first_name' => 'Zubeda',
                'middle_name' => null,
                'last_name' => 'Mohamed',
                'email' => 'zubeda@example.com',
                'phone' => '1234567892',
                'role_id' => 2, // Restaurant Owner
                'role' => 'owner',
                'password' => Hash::make('password123'),
            ],
            [
                'first_name' => 'Hamisi',
                'middle_name' => null,
                'last_name' => 'Shabani',
                'email' => 'hamisi@example.com',
                'phone' => '1234567893',
                'role_id' => 2, // Restaurant Owner
                'role' => 'owner',
                'password' => Hash::make('password123'),
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
