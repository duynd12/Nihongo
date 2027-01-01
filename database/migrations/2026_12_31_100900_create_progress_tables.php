<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lessons a learner has opened, and which ones they marked as finished.
        Schema::create('user_lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('last_viewed_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'lesson_id']);
            $table->index(['user_id', 'last_viewed_at']);
        });

        // Grammar pages viewed, plus exercise answers per grammar point (weak topics come from these).
        Schema::create('user_grammar_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grammar_point_id')->constrained()->cascadeOnDelete();
            $table->timestamp('first_viewed_at')->nullable();
            $table->timestamp('last_viewed_at')->nullable();
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('wrong_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'grammar_point_id']);
        });

        // One row per learner and study day (local date, rolling over at 04:00): streaks and the heatmap.
        Schema::create('daily_activity', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('activity_date');
            $table->unsignedInteger('reviews')->default(0);
            $table->unsignedInteger('answers')->default(0);
            $table->unsignedInteger('lessons_completed')->default(0);
            $table->unsignedInteger('grammar_views')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'activity_date']);
        });

        // "Remove from review": cards are kept (with their history) but leave the queue.
        Schema::table('user_vocabulary_progress', function (Blueprint $table) {
            $table->timestamp('suspended_at')->nullable()->after('review_count');
        });
    }

    public function down(): void
    {
        Schema::table('user_vocabulary_progress', function (Blueprint $table) {
            $table->dropColumn('suspended_at');
        });
        Schema::dropIfExists('daily_activity');
        Schema::dropIfExists('user_grammar_progress');
        Schema::dropIfExists('user_lesson_progress');
    }
};
