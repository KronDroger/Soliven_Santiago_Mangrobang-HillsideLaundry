<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Account Locking Fields
            $table->boolean('account_locked')->default(false)->after('is_verified');
            $table->integer('failed_login_attempts')->default(0)->after('account_locked');
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            
            // Password Policy Fields
            $table->timestamp('password_last_changed')->useCurrent()->after('locked_until');
            $table->timestamp('password_must_change_at')->nullable()->after('password_last_changed');
            
            // Add indexes for better query performance
            $table->index('account_locked');
            $table->index('locked_until');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'account_locked',
                'failed_login_attempts',
                'locked_until',
                'password_last_changed',
                'password_must_change_at'
            ]);
            $table->dropIndex(['account_locked']);
            $table->dropIndex(['locked_until']);
        });
    }
};
