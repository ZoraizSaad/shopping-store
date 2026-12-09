<?php

namespace Database\Seeders;

use App\Models\DeliveryCity;
use Illuminate\Database\Seeder;

class DeliveryCitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'Kathmandu', 'delivery_cost' => 100],
            ['name' => 'Lalitpur', 'delivery_cost' => 120],
            ['name' => 'Bhaktapur', 'delivery_cost' => 150],
            ['name' => 'Pokhara', 'delivery_cost' => 250],
            ['name' => 'Chitwan', 'delivery_cost' => 300],
            ['name' => 'Dharan', 'delivery_cost' => 350],
        ];

        foreach ($cities as $city) {
            DeliveryCity::updateOrCreate(
                ['name' => $city['name']],
                ['delivery_cost' => $city['delivery_cost'], 'is_active' => true],
            );
        }
    }
}
