<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DrivetrainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('drivetrain')->insert([
            [
                'name' => 'waterstof moter',
                'kind' => 'waterstof',
                'power' => '520 pk',
                'time' => 2,
                'price' => 500,
                'image_URL' => 'https://example.com/motor.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'sport moter',
                'kind' => 'benzine',
                'power' => '790 pk',
                'time' => 2.5,
                'price' => 900,
                'image_URL' => 'https://example.com/motor.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
