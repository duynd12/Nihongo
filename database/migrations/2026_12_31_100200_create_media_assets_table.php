<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Created now so content tables can reference audio/images; uploads arrive in Phase 3.
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 16); // audio | image
            $table->string('disk', 32);
            $table->string('path');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->char('checksum_sha256', 64)->unique();
            $table->string('alt_vi')->nullable();
            $table->string('source')->nullable();
            $table->string('license')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('kind');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
