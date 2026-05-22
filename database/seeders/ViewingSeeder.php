<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ViewingSchedule;
use App\Models\Inquiry;

class ViewingSeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = Inquiry::inRandomOrder()->take(30)->get();
        foreach ($inquiries as $inquiry) {
            if (!$inquiry->scheduled_at && mt_rand(0, 1)) {
                ViewingSchedule::create([
                    'inquiry_id' => $inquiry->id,
                    'scheduled_at' => now()->addDays(mt_rand(1, 14))->setTime(mt_rand(9, 16), [0, 30][mt_rand(0,1)]),
                    'status' => ['pending','confirmed','declined'][mt_rand(0,2)],
                    'notes' => 'Auto-generated viewing schedule for testing.'
                ]);
            }
        }
    }
}


