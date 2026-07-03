<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'aetrading@gmail.com'],
            [
                'name' => 'Referral Admin',
                'phone' => '0900000000',
                'password' => Hash::make('aetrading2026@T'),
                'role' => 'admin',
                'status' => 'active',
                'ref_code' => 'ADM001',
                'ref_link' => url('/r/ADM001'),
                'telegram_key' => 'TG-ADMIN-2026',
                'is_referral_enabled' => true,
            ]
        );
    }
}
