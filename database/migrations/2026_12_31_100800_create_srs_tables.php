<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One SRS card per user, word and direction. Mutable scheduling state.
        Schema::create('user_vocabulary_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->string('direction', 8);
            $table->string('state', 16)->default('new');
            $table->unsignedTinyInteger('step_index')->default(0);
            $table->unsignedInteger('interval_days')->default(0);
            // Ease factor in permille (2500 = 2.5), exact for tests and comparisons.
            $table->unsignedSmallInteger('ease_permille');
            $table->timestamp('due_at');
            $table->timestamp('last_reviewed_at')->nullable();
            $table->unsignedInteger('success_count')->default(0);
            $table->unsignedInteger('fail_count')->default(0);
            $table->unsignedInteger('lapses')->default(0);
            // Optimistic lock: a grade must name the review count it was shown, so a double
            // click or a second tab cannot grade the same card twice.
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'vocabulary_id', 'direction'], 'user_vocabulary_progress_card_unique');
            $table->index(['user_id', 'state', 'due_at']);
            $table->index(['user_id', 'due_at']);
        });

        // Append-only log of every answer: progress statistics and a future FSRS scheduler read it.
        Schema::create('vocabulary_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_vocabulary_progress_id')->constrained('user_vocabulary_progress')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('rating', 8);
            $table->string('state_before', 16);
            $table->string('state_after', 16);
            $table->timestamp('reviewed_at');
            $table->unsignedInteger('elapsed_days')->nullable();
            $table->unsignedInteger('prev_interval_days');
            $table->unsignedInteger('new_interval_days');
            $table->unsignedSmallInteger('prev_ease_permille');
            $table->unsignedSmallInteger('new_ease_permille');
            $table->unsignedInteger('duration_ms')->nullable();

            $table->index(['user_id', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabulary_reviews');
        Schema::dropIfExists('user_vocabulary_progress');
    }
};
