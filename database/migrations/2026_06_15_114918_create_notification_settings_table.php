// database/migrations/2025_01_15_000014_create_notification_settings_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('email_downloads')->default(true);
            $table->boolean('email_comments')->default(true);
            $table->boolean('email_deadline')->default(true);
            $table->boolean('whatsapp_downloads')->default(false);
            $table->boolean('whatsapp_daily_summary')->default(false);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('daily_digest')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};