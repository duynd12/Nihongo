<?php

declare(strict_types=1);

namespace App\Domain\Progress;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Enums\AttemptStatus;
use App\Domain\Exercise\Models\QuizAttempt;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Domain\Srs\Queries\ReviewQueue;
use App\Domain\Srs\Scheduling\StudyDay;
use App\Domain\Vocabulary\Models\Vocabulary;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Read side of a learner's progress, for the dashboard and the progress page.
 * Only public content is listed; everything is scoped to one user.
 */
final readonly class ProgressSummary
{
    /** A grammar point is "weak" after this many answers with accuracy below the threshold. */
    public const WEAK_MIN_ANSWERS = 3;

    public const WEAK_MAX_ACCURACY = 70;

    public function __construct(
        private StudyDay $day,
        private ReviewQueue $queue,
        private ReviewDeck $deck,
    ) {}

    /** @return array<string, mixed> */
    public function dashboard(int $userId, CarbonImmutable $now): array
    {
        $activity = $this->activityRows($userId);
        $today = $this->day->date($now);

        return [
            'streak' => Streak::from($activity->keys()->all(), $today)->toArray(),
            'today' => $this->todayCounts($activity->get($today)),
            'week' => $this->days($activity, $today, 7),
            'due' => $this->queue->counts($userId, $now),
            'deck' => $this->deck->summary($userId),
            'continue_lesson' => $this->continueLesson($userId),
            'weak_topics' => $this->grammar($userId)->filter(fn (array $g) => $g['weak'])->take(5)->values()->all(),
            'recent_attempts' => $this->attempts($userId, 5),
        ];
    }

    /** @return array<string, mixed> */
    public function page(int $userId, CarbonImmutable $now): array
    {
        $activity = $this->activityRows($userId);
        $today = $this->day->date($now);

        return [
            'streak' => Streak::from($activity->keys()->all(), $today)->toArray(),
            'heatmap' => $this->days($activity, $today, 7 * 12),
            'deck' => $this->deck->summary($userId),
            'lessons' => $this->lessons($userId),
            'grammar' => $this->grammar($userId)->values()->all(),
            'attempts' => $this->attempts($userId, 20),
        ];
    }

    /** @return Collection<string, \stdClass> activity rows keyed by date */
    private function activityRows(int $userId): Collection
    {
        return DB::table('daily_activity')
            ->where('user_id', $userId)
            ->orderBy('activity_date')
            ->get(['activity_date', 'reviews', 'answers', 'lessons_completed', 'grammar_views'])
            ->keyBy(fn (object $row) => substr((string) $row->activity_date, 0, 10));
    }

    /** @return array{reviews: int, answers: int, lessons_completed: int, grammar_views: int} */
    private function todayCounts(?object $row): array
    {
        return [
            'reviews' => (int) ($row->reviews ?? 0),
            'answers' => (int) ($row->answers ?? 0),
            'lessons_completed' => (int) ($row->lessons_completed ?? 0),
            'grammar_views' => (int) ($row->grammar_views ?? 0),
        ];
    }

    /**
     * The last $count study days, oldest first, with how much was done on each.
     *
     * @param  Collection<string, \stdClass>  $activity
     * @return list<array{date: string, weekday: int, total: int, today: bool}>
     */
    private function days(Collection $activity, string $today, int $count): array
    {
        $end = CarbonImmutable::parse($today);
        $days = [];
        for ($i = $count - 1; $i >= 0; $i--) {
            $date = $end->subDays($i);
            $key = $date->toDateString();
            $c = $this->todayCounts($activity->get($key));
            $days[] = [
                'date' => $key,
                'weekday' => $date->dayOfWeekIso - 1, // 0 = Monday
                'total' => $c['reviews'] + $c['answers'] + $c['lessons_completed'] + $c['grammar_views'],
                'today' => $key === $today,
            ];
        }

        return $days;
    }

    /**
     * The lesson to go on with: the last one opened and not finished, else the first
     * public lesson after the furthest finished one.
     *
     * @return array<string, mixed>|null
     */
    private function continueLesson(int $userId): ?array
    {
        $rows = DB::table('user_lesson_progress')->where('user_id', $userId)->get(['lesson_id', 'last_viewed_at', 'completed_at']);
        $lessons = $this->publicLessons();

        $open = $rows->whereNull('completed_at')->sortByDesc('last_viewed_at');
        foreach ($open as $row) {
            if ($lesson = $lessons->firstWhere('id', (int) $row->lesson_id)) {
                return [...$this->lessonLink($lesson), 'status' => 'in_progress'];
            }
        }

        $done = $rows->whereNotNull('completed_at')->pluck('lesson_id')->map(fn ($id) => (int) $id)->all();
        $next = $lessons->first(fn (Lesson $l) => ! in_array($l->id, $done, true));

        return $next === null ? null : [...$this->lessonLink($next), 'status' => $done === [] ? 'start' : 'next'];
    }

    /** @return Collection<int, Lesson> public lessons in course order */
    private function publicLessons(): Collection
    {
        return Lesson::query()
            ->tap(fn (Builder $q) => PublicVisibility::lessons($q))
            ->with('level:id,code,slug')
            ->orderBy('level_id')
            ->orderBy('number')
            ->get(['id', 'level_id', 'number', 'title_vi']);
    }

    /** @return array{number: int, title_vi: string, level_code: string, url: string} */
    private function lessonLink(Lesson $lesson): array
    {
        return [
            'number' => $lesson->number,
            'title_vi' => $lesson->title_vi,
            'level_code' => $lesson->level->code,
            'url' => route('lessons.show', [$lesson->level->slug, $lesson->number]),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function lessons(int $userId): array
    {
        $progress = DB::table('user_lesson_progress')->where('user_id', $userId)->get()->keyBy('lesson_id');

        // Words per lesson: total public, in the learner's deck, and mastered (recognition card).
        $words = DB::table('vocabulary')
            ->whereIn('vocabulary.id', $this->publicWordIds())
            ->leftJoin('user_vocabulary_progress as card', fn ($j) => $j
                ->on('card.vocabulary_id', '=', 'vocabulary.id')
                ->where('card.user_id', $userId)
                ->where('card.direction', CardDirection::JapaneseToVietnamese->value)
                ->whereNull('card.suspended_at'))
            ->groupBy('vocabulary.lesson_id')
            ->selectRaw('vocabulary.lesson_id, COUNT(*) as total, COUNT(card.id) as in_deck, SUM(card.state = ? AND card.interval_days >= ?) as mastered', [
                CardState::Review->value, (int) config('srs.mastered_interval_days'),
            ])
            ->get()
            ->keyBy('lesson_id');

        return $this->publicLessons()->map(function (Lesson $lesson) use ($progress, $words) {
            $p = $progress->get($lesson->id);
            $w = $words->get($lesson->id);

            return [
                ...$this->lessonLink($lesson),
                'status' => $p === null ? 'not_started' : ($p->completed_at !== null ? 'completed' : 'in_progress'),
                'words' => ['total' => (int) ($w->total ?? 0), 'in_deck' => (int) ($w->in_deck ?? 0), 'mastered' => (int) ($w->mastered ?? 0)],
            ];
        })->values()->all();
    }

    /** Subquery of public word ids. */
    private function publicWordIds(): QueryBuilder
    {
        return Vocabulary::query()
            ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
            ->select('vocabulary.id')
            ->toBase();
    }

    /**
     * Grammar points the learner viewed or answered questions on, weakest first.
     *
     * @return Collection<int, array{structure_ja: string, meaning_vi: string, url: string, views: int, correct: int, wrong: int, accuracy: int|null, weak: bool}>
     */
    private function grammar(int $userId): Collection
    {
        $rows = DB::table('user_grammar_progress')->where('user_id', $userId)->get()->keyBy('grammar_point_id');
        if ($rows->isEmpty()) {
            return collect();
        }

        return GrammarPoint::query()
            ->tap(fn (Builder $q) => PublicVisibility::grammar($q))
            ->whereIn('id', $rows->keys())
            ->get(['id', 'slug', 'structure_ja', 'meaning_vi'])
            ->map(function (GrammarPoint $point) use ($rows) {
                $row = $rows->get($point->id);
                $correct = (int) $row->correct_count;
                $wrong = (int) $row->wrong_count;
                $answered = $correct + $wrong;
                $accuracy = $answered === 0 ? null : (int) round($correct * 100 / $answered);

                return [
                    'structure_ja' => $point->structure_ja,
                    'meaning_vi' => $point->meaning_vi,
                    'url' => route('grammar.show', $point->slug),
                    'views' => (int) $row->view_count,
                    'correct' => $correct,
                    'wrong' => $wrong,
                    'accuracy' => $accuracy,
                    'weak' => $answered >= self::WEAK_MIN_ANSWERS && $accuracy < self::WEAK_MAX_ACCURACY,
                ];
            })
            ->sortBy([
                fn (array $a, array $b) => $b['weak'] <=> $a['weak'],
                fn (array $a, array $b) => ($a['accuracy'] ?? 101) <=> ($b['accuracy'] ?? 101),
                fn (array $a, array $b) => $b['wrong'] <=> $a['wrong'],
            ])
            ->values();
    }

    /** @return array<int, array<string, mixed>> */
    private function attempts(int $userId, int $limit): array
    {
        return QuizAttempt::query()
            ->where('user_id', $userId)
            ->where('status', AttemptStatus::Submitted->value)
            ->whereHas('exercise', fn (Builder $q) => PublicVisibility::exercises($q))
            ->with('exercise:id,slug,title_vi,kind')
            ->latest('submitted_at')
            ->limit($limit)
            ->get()
            ->map(fn (QuizAttempt $a) => [
                'title_vi' => $a->exercise->title_vi,
                'kind' => $a->exercise->kind->value,
                'url' => route('exercises.show', $a->exercise->slug),
                'score' => $a->score,
                'max_score' => $a->max_score,
                'submitted_at' => $a->submitted_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }
}
