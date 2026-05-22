<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DeveloperSeeder::class,
            SubdivisionSeeder::class,
            PropertySeeder::class,
            InquirySeeder::class,
            ViewingSeeder::class,
        ]);
    }
}