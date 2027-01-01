<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            // Hash of text + voices for generated speech, so the same sentence is made only once.
            $table->char('tts_key', 64)->nullable()->unique()->after('checksum_sha256');
        });
    }

    public function down(): void
    {
        Schema::table('media_assets', fn (Blueprint $table) => $table->dropColumn('tts_key'));
    }
};
