// database/migrations/2025_01_15_000009_create_chunks_upload_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chunks_upload', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('file_name', 255);
            $table->bigInteger('file_size');
            $table->integer('total_chunks');
            $table->integer('received_chunks')->default(0);
            $table->integer('chunk_size');
            $table->string('temp_path', 500);
            $table->enum('status', ['uploading', 'processing', 'completed', 'failed'])->default('uploading');
            $table->string('resume_token', 100)->unique();
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chunks_upload');
    }
};