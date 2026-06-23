<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ChassisSeeder;
use Database\Seeders\DrivetrainSeeder;
use Database\Seeders\SeatsSeeder;
use Database\Seeders\SteeringSeeder;
use Database\Seeders\WheelsSeeder;
use Database\Seeders\PartsSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(UserSeeder::class);
        $this->call(ChassisSeeder::class);
        $this->call(DrivetrainSeeder::class);
        $this->call(SeatsSeeder::class);
        $this->call(SteeringSeeder::class);
        $this->call(WheelsSeeder::class);
        $this->call(PartsSeeder::class);
    }
}
