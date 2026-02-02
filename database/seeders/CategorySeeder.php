<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        $category = [
            ['name' => 'Food'],
            ['name' => 'Drinks']
        ];

        foreach ($category as $d) {
            Category::create($d);
        }
    }
}
