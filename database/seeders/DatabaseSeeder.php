<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MajorSeeder::class,
            CareerSeeder::class,
            PklSeeder::class,
            UserSeeder::class,
        ]);
    }
}
