// database/migrations/2025_01_15_000007_create_favorites_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('media_id')->constrained('media')->onDelete('cascade');
            $table->string('client_session', 100);
            $table->string('client_email', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'media_id', 'client_session']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};