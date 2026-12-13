<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@gmail.com'])
            ->forceFill(['name' => 'Admin', 'password' => 'password123', 'role' => 'admin', 'email_verified_at' => now()])->save();
    }
}
