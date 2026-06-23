<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WheelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('wheels')->insert([
            [
                'name' => 'standaard',
                'type_of_tire' => 'zomer',
                'diameter' => 15,
                'amount' => 4,
                'suitable_for' => 'personenauto, vrachtwagen',
                'time' => 1.5,
                'price' => 150,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sport',
                'type_of_tire' => 'zomer',
                'diameter' => 12,
                'amount' => 2,
                'suitable_for' => 'motor',
                'time' => 1.5,
                'price' => 150,
                'image_URL' => 'https://example.com/raceframe.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
