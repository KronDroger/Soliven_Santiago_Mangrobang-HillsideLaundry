<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('approval_status')->default('approved')->after('role');
            $table->boolean('is_active')->default(true)->after('approval_status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('is_active');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->unsignedBigInteger('deactivated_by')->nullable()->after('approved_at');
            $table->timestamp('deactivated_at')->nullable()->after('deactivated_by');
            $table->text('deactivation_reason')->nullable()->after('deactivated_at');
        });

        DB::table('users')->update([
            'approval_status' => 'approved',
            'is_active' => true,
            'approved_at' => DB::raw('COALESCE(approved_at, CURRENT_TIMESTAMP)'),
        ]);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'superadmin', 'staff') NOT NULL DEFAULT 'staff'");
        }

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->unsignedBigInteger('subject_user_id')->nullable();
            $table->string('action');
            $table->string('description');
            $table->json('meta')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'approval_status',
                'is_active',
                'approved_by',
                'approved_at',
                'deactivated_by',
                'deactivated_at',
                'deactivation_reason',
            ]);
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff'");
        }
    }
};