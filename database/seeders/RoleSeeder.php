<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        $roles = [
            ['name' => 'System Adiministrator'],
            ['name' => 'Restaurant member'],
            ['name' => 'Customer']
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
