<?php

namespace Database\Seeders;

use App\Models\RestaurantWorker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantWorkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        $workers = [
            ['user_id' => 2, 'restaurant_id' => 3],
            ['user_id' => 3, 'restaurant_id' => 2],
            ['user_id' => 4, 'restaurant_id' => 1]
        ];

        foreach ($workers as $w) {
            RestaurantWorker::create($w);
        }
    }
}
