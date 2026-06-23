<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SteeringSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('steering')->insert([
            [
                'name' => 'standaard',
                'shape' => 'rond',
                'time' => 0.5,
                'price' => 30,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sport',
                'shape' => 'ovaal',
                'time' => 1,
                'price' => 90,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}


