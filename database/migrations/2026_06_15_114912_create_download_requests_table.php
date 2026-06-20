// database/migrations/2025_01_15_000008_create_download_requests_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('download_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->json('media_ids');
            $table->string('client_email', 255);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('zip_url', 500)->nullable();
            $table->timestamp('zip_expires_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_requests');
    }
};