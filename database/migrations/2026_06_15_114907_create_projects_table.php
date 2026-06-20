// database/migrations/2025_01_15_000002_create_projects_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('client_email', 255)->nullable();
            $table->string('client_phone', 20)->nullable();
            $table->string('access_password', 255)->nullable();
            $table->string('gallery_token', 64)->unique();
            $table->timestamp('link_expires_at')->nullable();
            $table->integer('max_views')->nullable();
            $table->integer('views_count')->default(0);
            $table->enum('status', ['active', 'archived', 'delivered'])->default('active');
            $table->date('delivery_deadline')->nullable();
            $table->boolean('watermark_enabled')->default(false);
            $table->boolean('allow_download')->default(true);
            $table->boolean('allow_comments')->default(true);
            $table->string('theme', 50)->default('light');
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour optimiser les recherches
            $table->index(['user_id', 'status']);
            $table->index('gallery_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};