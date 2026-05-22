<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\Subdivision;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            'Aspen', 'Birch', 'Cedar', 'Dahlia', 'Elm', 'Freesia', 'Gardenia', 'Hazel'
        ];

        Subdivision::all()->each(function (Subdivision $subdivision) use ($models) {
            for ($i = 0; $i < 10; $i++) {
                $modelName = $models[array_rand($models)].' '.mt_rand(100, 999);

                Property::firstOrCreate(
                    [
                        'subdivision_id' => $subdivision->id,
                        'house_model_name' => $modelName,
                    ],
                    [
                        'description' => 'Beautiful modern home with functional layout and quality finishes.',
                        'price' => mt_rand(2_000_000, 8_000_000),
                        'lot_square_meters' => mt_rand(80, 200),
                        'floor_square_meters' => mt_rand(60, 170),
                        'unit_specifications' => [
                            'bedrooms' => mt_rand(2, 5),
                            'bathrooms' => mt_rand(1, 3),
                            'carport' => (bool) mt_rand(0, 1),
                        ],
                        'address' => $subdivision->location,
                        'status' => ['active', 'inactive'][array_rand(['active', 'inactive'])],
                        'total_contract_price' => mt_rand(2_000_000, 8_000_000),
                        'reservation_fee' => mt_rand(20_000, 100_000),
                        'net_downpayment' => mt_rand(200_000, 1_000_000),
                        'loan_amount' => mt_rand(1_000_000, 6_000_000),
                        'monthly_amortization' => mt_rand(10_000, 60_000),
                        'required_income' => mt_rand(30_000, 120_000),
                    ]
                );
            }
        });
    }
}


