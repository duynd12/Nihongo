<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A diagram belongs to one grammar point and is published with it (the editorial
        // review of the point covers its diagrams). `definition` holds the diagram's
        // meaning (terms, roles, links) as JSON, never screen coordinates: layout is
        // computed by each renderer so desktop and mobile can lay it out differently.
        Schema::create('grammar_diagrams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32);
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->string('title_vi');
            $table->text('caption_vi')->nullable();
            $table->json('definition');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grammar_point_id', 'sort_order']);
        });

        // A comparison of two to four grammar points, with its own public page.
        Schema::create('grammar_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title_vi');
            $table->string('summary_vi', 500);
            $table->text('body_md')->nullable();
            // COMPARISON diagram definition: items and the dimensions they are compared on.
            $table->json('definition');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'level_id', 'sort_order']);
        });

        // Which grammar points a comparison covers: the relational source of truth for
        // links and visibility. Items in the JSON definition refer to these by slug.
        Schema::create('grammar_comparison_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grammar_comparison_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['grammar_comparison_id', 'grammar_point_id'], 'grammar_comparison_items_unique');
            $table->index('grammar_point_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grammar_comparison_items');
        Schema::dropIfExists('grammar_comparisons');
        Schema::dropIfExists('grammar_diagrams');
    }
};
