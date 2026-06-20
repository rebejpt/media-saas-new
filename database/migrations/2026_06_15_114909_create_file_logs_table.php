// database/migrations/2025_01_15_000003_create_file_logs_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('media_id')->nullable()->constrained('media')->onDelete('set null');
            $table->string('client_ip', 45);
            $table->string('client_country', 2)->nullable();
            $table->string('client_device', 50)->nullable();
            $table->string('client_os', 50)->nullable();
            $table->string('client_browser', 50)->nullable();
            $table->enum('action', ['view', 'download', 'comment', 'favorite', 'share']);
            $table->string('session_id', 100)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('referer')->nullable();
            $table->timestamps();
            
            // Index pour optimiser
            $table->index(['project_id', 'action']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_logs');
    }
};