<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $password = env('SEED_ADMIN_PASSWORD', 'ChangeMe!Strong123');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
                'role' => 'admin',
                // keep is_admin if column exists
                'is_admin' => true,
            ]
        );

        if (($user->role ?? null) !== 'admin') {
            $user->role = 'admin';
            if (isset($user->is_admin)) {
                $user->is_admin = true;
            }
            $user->save();
        }
    }
}


