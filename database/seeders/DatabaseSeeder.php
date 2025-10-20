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
            'password' => \Illuminate\Support\Facades\Hash::make('password'), 
            'role' => 'admin',
            'is_verified' => true, // ✅ Admin is verified by default
            'email_verified_at' => now(), // ✅ Set verification timestamp
        ]);

        // Create customer user (needs OTP verification)
        \App\Models\User::create([
            'name' => 'Customer One',
            'email' => 'customer1@laundryshop.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'), 
            'role' => 'customer',
            'is_verified' => false, // Customer needs OTP verification
        ]);
    }
}