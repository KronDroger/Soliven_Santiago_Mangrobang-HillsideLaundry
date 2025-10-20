<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'staff'])->default('staff');
            
            // OTP Verification Fields
            $table->string('otp')->nullable(); // Stores the OTP code
            $table->timestamp('otp_expires_at')->nullable(); // OTP expiration time
            $table->boolean('is_verified')->default(false); // Email verification status
            $table->timestamp('email_verified_at')->nullable(); // When email was verified
            
            // For OTP every login (if you implement it later)
            $table->string('login_attempt_id')->nullable(); // Track login sessions
            $table->string('trusted_device_token')->nullable(); // Remember device token
            $table->timestamp('device_token_expires_at')->nullable(); // Token expiration
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};