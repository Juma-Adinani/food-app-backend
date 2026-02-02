<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Msukuma Cafe',
                'address' => '101 Mzumbe, Morogoro',
                'location' => 'Mzumbe near Mabwawani - Uswazi Chini'
            ],
            [
                'name' => 'Da Gift a.k.a Shemeji',
                'address' => '202 Mzumbe, Morogoro',
                'location' => 'Uswazi Chini'
            ],
            [
                'name' => 'IDM restaurant',
                'address' => '01 Mzumbe',
                'location' => 'Mzumbe Inside Campus'
            ],
        ];

        foreach ($restaurants as $d) {
            Restaurant::create($d);
        }
    }
}
