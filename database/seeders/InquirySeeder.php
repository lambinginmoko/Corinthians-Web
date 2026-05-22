<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Support\Str;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Juan Dela Cruz','Maria Santos','Pedro Reyes','Ana Garcia','Jose Rizal','Gabriela Silang'];
        $messages = [
            'I would like to know more about the financing options.',
            'Is there a model unit available for viewing next week?',
            'Can you send me the updated price list?',
            'Interested in the corner lot. Any discount for spot cash?',
            'Does this property allow pets? What is the HOA fee?',
            'How far is this from the nearest school and supermarket?'
        ];

        $properties = Property::inRandomOrder()->take(50)->get();
        foreach ($properties as $property) {
            for ($i = 0; $i < mt_rand(1, 3); $i++) {
                Inquiry::create([
                    'property_id' => $property->id,
                    'name' => $names[array_rand($names)],
                    'email' => Str::slug(Str::random(6)).'@example.com',
                    'phone' => '09'.mt_rand(100000000, 999999999),
                    'message' => $messages[array_rand($messages)],
                    'inquiry_type' => ['purchase','rent','general'][array_rand(['purchase','rent','general'])],
                    'created_at' => now()->subDays(mt_rand(0, 30)),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}


