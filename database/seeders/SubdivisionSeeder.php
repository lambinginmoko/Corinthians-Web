<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subdivision;
use App\Models\Developer;

class SubdivisionSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Quezon City, Metro Manila',
            'Imus, Cavite',
            'Santa Rosa, Laguna',
            'Angeles, Pampanga',
            'Lipa, Batangas',
        ];

        Developer::all()->each(function (Developer $developer, int $index) use ($locations) {
            for ($i = 1; $i <= 3; $i++) {
                $name = $developer->name.' Phase '.$i;
                Subdivision::firstOrCreate(
                    ['developer_id' => $developer->id, 'subdivision_name' => $name],
                    [
                        'developer_name' => $developer->name,
                        'location' => $locations[$index % count($locations)],
                    ]
                );
            }
        });
    }
}


