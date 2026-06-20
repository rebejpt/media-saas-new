<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('avatar', 255)->nullable()->after('phone');
            $table->enum('role', ['admin', 'pro', 'client'])->default('pro')->after('avatar');
            $table->enum('status', ['active', 'suspended', 'banned'])->default('active')->after('role');
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->timestamp('last_login_at')->nullable()->after('phone_verified_at');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->bigInteger('storage_used')->default(0)->after('last_login_ip');
            $table->bigInteger('storage_limit')->default(10737418240)->after('storage_used');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'avatar', 'role', 'status', 'phone_verified_at',
                'last_login_at', 'last_login_ip', 'storage_used', 'storage_limit', 'deleted_at'
            ]);
        });
    }
};