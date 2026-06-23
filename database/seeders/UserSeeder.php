<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'test',
                'email' => 'test@test.nl',
                'job_function' => 'customer',
                'password' => bcrypt('password'),
                'email_verified_at' => now()
            ],
            [
                'name' => 'planner',
                'email' => 'planner@test.nl',
                'job_function' => 'planner',
                'email_verified_at' => now(),
                'password' => bcrypt('planner')
            ],
            [
                'name' => 'mechanic',
                'email' => 'mechanic@test.nl',
                'job_function' => 'mechanic',
                'email_verified_at' => now(),
                'password' => bcrypt('mechanic')
            ],
            [
                'name' => 'buyer',
                'email' => 'buyer@test.nl',
                'job_function' => 'buyer',
                'email_verified_at' => now(),
                'password' => bcrypt('buyer')
            ],
        ]);
    }
}
