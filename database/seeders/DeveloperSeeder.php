<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Developer;

class DeveloperSeeder extends Seeder
{
    public function run(): void
    {
        $developers = [
            'GreenLeaf Communities',
            'Sunrise Estates',
            'Horizon Builders',
            'Cedar Homes',
            'BlueSky Developments',
        ];

        foreach ($developers as $name) {
            Developer::firstOrCreate(
                ['name' => $name],
                ['logo_path' => null]
            );
        }
    }
}


