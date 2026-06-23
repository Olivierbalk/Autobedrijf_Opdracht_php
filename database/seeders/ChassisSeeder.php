<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChassisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chassis')->insert([
            [
                'name' => 'Raceframe',
                'wheels' => 4,
                'type' => 'personenauto',
                'contents' => 400,
                'width' => 200,
                'height' => 300,
                'time' => 2,
                'price' => 20000,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Truckframe',
                'wheels' => 6,
                'type' => 'vrachtwagen',
                'contents' => 1000,
                'width' => 250,
                'height' => 400,
                'time' => 5,
                'price' => 50000,
                'image_URL' => 'https://example.com/truckframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
