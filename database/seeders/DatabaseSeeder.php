<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LaundryShopSeeder::class,
        ]);
        
        // Create admin user (verified by default)
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@laundryshop.com',
            'password' => \Illuminate\Support\Facades\Hash::make('#Admin123'), 
            'role' => 'admin',
            'is_verified' => true, 
            'email_verified_at' => now(), 
        ]);

        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'super@laundryshop.com',
            'password' => \Illuminate\Support\Facades\Hash::make('#Super123'),
            'role' => 'superadmin',
            'is_verified' => true, 
            'email_verified_at' => now(), 
        ]);

        // Create customer user (needs OTP verification)
        \App\Models\User::create([
            'name' => 'Staff One',
            'email' => 'staff1@laundryshop.com',
            'password' => \Illuminate\Support\Facades\Hash::make('#Staff123'),
            'role' => 'staff',
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

    }
}