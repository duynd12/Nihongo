<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grammar_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            // The lesson that introduces the pattern; null for content outside the lesson order.
            $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title_vi');
            $table->string('structure_ja'); // e.g. "Vて + あげます" (furigana markup allowed)
            $table->string('reading_hiragana')->nullable();
            $table->string('romaji')->nullable();
            $table->string('meaning_vi', 500);
            $table->text('literal_meaning_vi')->nullable();
            $table->text('function_vi')->nullable();
            $table->text('speaker_perspective_vi')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('editorial_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('editorial_reviewed_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'level_id', 'sort_order']);
            $table->index(['lesson_id', 'status', 'sort_order']);
        });

        Schema::create('grammar_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('section_key', 32);
            $table->text('body_md'); // Markdown; HTML is escaped when rendered
            $table->timestamps();

            $table->unique(['grammar_point_id', 'section_key']);
        });

        Schema::create('grammar_formation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('input_form', 32);
            $table->string('pattern'); // e.g. "Vて + あげます"
            $table->string('example_ja')->nullable(); // e.g. "{教|おし}える → {教|おし}えてあげます"
            $table->text('note_vi')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grammar_point_id', 'sort_order']);
        });

        Schema::create('grammar_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('text_ja');
            $table->string('romaji')->nullable();
            $table->string('role', 32);
            $table->string('meaning_vi');
            $table->text('explanation_vi')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grammar_point_id', 'sort_order']);
        });

        Schema::create('grammar_examples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('sentence_ja', 500); // furigana markup: {漢字|かんじ}
            $table->string('romaji', 500)->nullable();
            $table->string('translation_vi', 500);
            $table->text('note_vi')->nullable();
            $table->foreignId('audio_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grammar_point_id', 'sort_order']);
        });

        Schema::create('grammar_mistakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('wrong_ja', 500);
            $table->string('correct_ja', 500);
            $table->text('explanation_vi');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grammar_point_id', 'sort_order']);
        });

        Schema::create('grammar_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->foreignId('related_grammar_point_id')->constrained('grammar_points')->cascadeOnDelete();
            $table->string('type', 32);
            $table->timestamps();

            $table->unique(['grammar_point_id', 'related_grammar_point_id', 'type'], 'grammar_relations_pair_type_unique');
        });

        Schema::create('grammar_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            // Citations only (title + location). Never store copied textbook text here.
            $table->string('source_title');
            $table->string('locator')->nullable();
            $table->string('note')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE grammar_relations ADD CONSTRAINT grammar_relations_not_self CHECK (grammar_point_id <> related_grammar_point_id)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('grammar_references');
        Schema::dropIfExists('grammar_relations');
        Schema::dropIfExists('grammar_mistakes');
        Schema::dropIfExists('grammar_examples');
        Schema::dropIfExists('grammar_components');
        Schema::dropIfExists('grammar_formation_rules');
        Schema::dropIfExists('grammar_sections');
        Schema::dropIfExists('grammar_points');
    }
};
