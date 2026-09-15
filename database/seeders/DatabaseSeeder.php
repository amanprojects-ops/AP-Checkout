<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Site Settings ────────────────────────────────────────────────
        DB::table('site_settings')->insert([
            'brand_name'      => 'UPI Gateway',
            'logo_url'        => '/images/logo.png',
            'site_link'       => 'https://yoursite.link/',
            'whatsapp_number' => '9876543210',
            'copyright_text'  => '© UPI Gateway 2026',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // ─── API Settings ─────────────────────────────────────────────────
        DB::table('api_settings')->insert([
            'whatsapp_api_url' => 'web.imb.org.in',
            'sender_id'        => '1234567890',
            'api_key'          => 'your_api_key_here',
            'sender_email'     => 'noreply@upigateway.local',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // ─── Default Admin User ───────────────────────────────────────────
        User::create([
            'name'        => 'Admin',
            'mobile'      => '12345',
            'role'        => 'Admin',
            'password'    => 'admin123',  // Will be auto-hashed via $casts
            'email'       => 'admin@upigateway.local',
            'company'     => 'UPI Gateway',
            'pin'         => '234557',
            'pan'         => 'FGHIU5432Q',
            'aadhaar'     => '987654321021',
            'location'    => 'India',
            'user_token'  => '3b5a65c28184fb285ab2751307c8908c',
            'expiry'      => '2034-10-01',
            'instance_id' => User::generateInstanceId(),
            'is_otp'      => 'NO',
            'acc_ban'     => 'off',
            'acc_lock'    => 0,
        ]);

        // ─── Demo User ────────────────────────────────────────────────────
        User::create([
            'name'        => 'Test User',
            'mobile'      => '9876543210',
            'role'        => 'User',
            'password'    => 'user123',
            'email'       => 'test@upigateway.local',
            'company'     => 'Test Company',
            'pin'         => '123456',
            'pan'         => 'TESTI5421P',
            'aadhaar'     => '987654321022',
            'location'    => 'Test City',
            'user_token'  => '88c81a78b6db3f903ce13d65c82a7129',
            'expiry'      => '2034-10-01',
            'instance_id' => User::generateInstanceId(),
            'is_otp'      => 'YES',
            'acc_ban'     => 'off',
            'acc_lock'    => 0,
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   Admin Login: mobile=12345, password=admin123');
        $this->command->info('   User Login:  mobile=9876543210, password=user123');
    }
}
