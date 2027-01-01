<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->string('slug', 160)->unique();
            // Binary collation: two different characters must never count as duplicates.
            $table->string('character', 4)->collation('utf8mb4_bin')->unique();
            $table->string('han_viet', 50);
            $table->string('meaning_vi');
            // Several readings are separated by 、; okurigana is in （）, e.g. い（く）.
            $table->string('on_readings', 100)->nullable();
            $table->string('kun_readings', 150)->nullable();
            $table->unsignedTinyInteger('stroke_count');
            $table->string('topic', 32);
            $table->text('mnemonic_vi')->nullable();
            $table->text('note_vi')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['level_id', 'status', 'sort_order']);
        });

        Schema::create('kanji_words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kanji_id')->constrained('kanji')->cascadeOnDelete();
            $table->string('word_ja', 200);
            $table->string('romaji', 150)->nullable();
            $table->string('meaning_vi');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['kanji_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanji_words');
        Schema::dropIfExists('kanji');
    }
};
