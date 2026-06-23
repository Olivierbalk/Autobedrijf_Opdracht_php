<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SeatsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('seats')->insert([
            [
                'name' => 'comfort',
                'amount' => 5,
                'material' => 'stof',
                'time' => 1,
                'price' => 150,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'licht gewicht',
                'amount' => 2,
                'material' => 'carbon',
                'time' => 1,
                'price' => 250,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
