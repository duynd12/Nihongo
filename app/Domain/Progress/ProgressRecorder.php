<?php

declare(strict_types=1);

namespace App\Domain\Progress;

use App\Domain\Srs\Scheduling\StudyDay;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Writes a learner's progress: lessons opened and finished, grammar viewed, exercise
 * answers per grammar point, and the per-study-day activity behind streaks. Every write
 * is a single upsert, so concurrent requests never lose a count.
 */
final readonly class ProgressRecorder
{
    public function __construct(private StudyDay $day) {}

    public function viewedLesson(int $userId, int $lessonId, CarbonInterface $now): void
    {
        DB::table('user_lesson_progress')->upsert(
            [['user_id' => $userId, 'lesson_id' => $lessonId, 'started_at' => $now, 'last_viewed_at' => $now, 'created_at' => $now, 'updated_at' => $now]],
            ['user_id', 'lesson_id'],
            ['last_viewed_at', 'updated_at'],
        );
    }

    /** Marks a lesson finished (or not). Counts towards the day's activity only the first time. */
    public function completeLesson(int $userId, int $lessonId, bool $completed, CarbonInterface $now): void
    {
        DB::transaction(function () use ($userId, $lessonId, $completed, $now) {
            $this->viewedLesson($userId, $lessonId, $now);

            $changed = DB::table('user_lesson_progress')
                ->where('user_id', $userId)
                ->where('lesson_id', $lessonId)
                ->when($completed, fn ($q) => $q->whereNull('completed_at'), fn ($q) => $q->whereNotNull('completed_at'))
                ->update(['completed_at' => $completed ? $now : null, 'updated_at' => $now]);

            if ($completed && $changed > 0) {
                $this->bump($userId, 'lessons_completed', $now);
            }
        });
    }

    public function viewedGrammar(int $userId, int $grammarPointId, CarbonInterface $now): void
    {
        DB::table('user_grammar_progress')->upsert(
            [['user_id' => $userId, 'grammar_point_id' => $grammarPointId, 'first_viewed_at' => $now, 'last_viewed_at' => $now, 'view_count' => 1, 'created_at' => $now, 'updated_at' => $now]],
            ['user_id', 'grammar_point_id'],
            [
                'last_viewed_at',
                // A row created by an exercise answer has no first view yet. MySQL applies these
                // in order, so last_viewed_at already holds this view.
                'first_viewed_at' => DB::raw('COALESCE(first_viewed_at, last_viewed_at)'),
                'view_count' => DB::raw('view_count + 1'),
                'updated_at',
            ],
        );
        $this->bump($userId, 'grammar_views', $now);
    }

    /** One saved exercise answer; counted against its grammar point when it has one. */
    public function answered(int $userId, ?int $grammarPointId, bool $correct, CarbonInterface $now): void
    {
        if ($grammarPointId !== null) {
            $column = $correct ? 'correct_count' : 'wrong_count';
            DB::table('user_grammar_progress')->upsert(
                [['user_id' => $userId, 'grammar_point_id' => $grammarPointId, $column => 1, 'created_at' => $now, 'updated_at' => $now]],
                ['user_id', 'grammar_point_id'],
                [$column => DB::raw("{$column} + 1"), 'updated_at'],
            );
        }
        $this->bump($userId, 'answers', $now);
    }

    public function reviewed(int $userId, CarbonInterface $now): void
    {
        $this->bump($userId, 'reviews', $now);
    }

    /** @param  'reviews'|'answers'|'lessons_completed'|'grammar_views'  $column */
    private function bump(int $userId, string $column, CarbonInterface $now): void
    {
        DB::table('daily_activity')->upsert(
            [['user_id' => $userId, 'activity_date' => $this->day->date($now), $column => 1, 'created_at' => $now, 'updated_at' => $now]],
            ['user_id', 'activity_date'],
            [$column => DB::raw("{$column} + 1"), 'updated_at'],
        );
    }
}
