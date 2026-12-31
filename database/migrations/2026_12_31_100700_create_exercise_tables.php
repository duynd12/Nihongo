<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A set of questions with its own public page (/bai-tap/{slug}). Attached to a
        // lesson and/or grammar point so those pages can link to it.
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('grammar_point_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title_vi');
            $table->string('description_vi', 500)->nullable();
            // practice: feedback after each answer. quiz: feedback after the last answer.
            $table->string('kind', 16)->default('practice');
            // Guests may try it without an account (nothing is saved for them).
            $table->boolean('is_public_for_guests')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'level_id', 'sort_order']);
            $table->index(['lesson_id', 'sort_order']);
            $table->index(['grammar_point_id', 'sort_order']);
        });

        // `uid` is a stable key kept in revision snapshots, so republishing updates the
        // same rows and past answers stay attached to their question.
        Schema::create('exercise_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->char('uid', 12);
            $table->string('type', 32);
            $table->text('prompt_vi');
            $table->text('content_ja')->nullable();
            $table->unsignedTinyInteger('difficulty')->default(1);
            $table->foreignId('grammar_point_id')->nullable()->constrained()->nullOnDelete();
            // Type-specific answer data (accepted texts, token order). Never sent to the
            // browser before the learner answers.
            $table->json('answer_spec')->nullable();
            $table->text('explanation_vi');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['exercise_id', 'uid']);
            $table->index(['exercise_id', 'sort_order']);
            $table->index('grammar_point_id');
        });

        // Choices for choice-based questions. `uid` is what the browser sends back, so
        // database ids never matter to answers.
        Schema::create('exercise_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_question_id')->constrained()->cascadeOnDelete();
            $table->char('uid', 12);
            $table->string('label_ja', 500)->nullable();
            $table->string('label_vi', 500)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->text('why_vi')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['exercise_question_id', 'uid']);
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->string('status', 16)->default('in_progress');
            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedSmallInteger('max_score')->default(0);
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'exercise_id', 'status']);
            $table->index(['user_id', 'submitted_at']);
        });

        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_question_id')->constrained()->cascadeOnDelete();
            $table->json('response');
            $table->boolean('is_correct');
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();

            $table->unique(['quiz_attempt_id', 'exercise_question_id'], 'quiz_answers_unique');
            $table->index('exercise_question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('exercise_options');
        Schema::dropIfExists('exercise_questions');
        Schema::dropIfExists('exercises');
    }
};
