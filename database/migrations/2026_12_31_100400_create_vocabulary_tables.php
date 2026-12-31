<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vocabulary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 160)->unique();
            // Kanji, image and audio are optional; a word needs at least one kana spelling.
            $table->string('kanji', 100)->nullable();
            $table->string('hiragana', 100)->nullable();
            $table->string('katakana', 100)->nullable();
            $table->string('romaji', 150);
            $table->string('meaning_vi');
            $table->string('word_type', 32);
            $table->string('verb_group', 1)->nullable();
            $table->string('pitch_accent', 32)->nullable();
            $table->text('note_vi')->nullable();
            $table->foreignId('audio_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('image_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['lesson_id', 'status', 'sort_order']);
            $table->index(['level_id', 'status']);
        });

        Schema::create('vocabulary_examples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->string('sentence_ja', 500);
            $table->string('romaji', 500)->nullable();
            $table->string('translation_vi', 500);
            $table->foreignId('audio_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['vocabulary_id', 'sort_order']);
        });

        Schema::create('vocabulary_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->foreignId('related_vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->string('type', 32);
            $table->timestamps();

            $table->unique(['vocabulary_id', 'related_vocabulary_id', 'type'], 'vocabulary_relations_pair_type_unique');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE vocabulary ADD CONSTRAINT vocabulary_has_kana CHECK (hiragana IS NOT NULL OR katakana IS NOT NULL)');
            DB::statement('ALTER TABLE vocabulary_relations ADD CONSTRAINT vocabulary_relations_not_self CHECK (vocabulary_id <> related_vocabulary_id)');
            // Japanese search: ngram parser (token size 2 is set on the server). Vietnamese meaning uses the default parser.
            DB::statement('ALTER TABLE vocabulary ADD FULLTEXT INDEX vocabulary_japanese_fulltext (kanji, hiragana, katakana) WITH PARSER ngram');
            DB::statement('ALTER TABLE vocabulary ADD FULLTEXT INDEX vocabulary_meaning_fulltext (meaning_vi)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabulary_relations');
        Schema::dropIfExists('vocabulary_examples');
        Schema::dropIfExists('vocabulary');
    }
};
