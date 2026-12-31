<?php

declare(strict_types=1);

namespace App\Domain\Curriculum\Queries;

use App\Domain\Cms\Concerns\PublishedConstraint;
use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Queries\PublishedExercises;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Http\Resources\Content\GrammarSummaryResource;
use App\Http\Resources\Content\LessonSummaryResource;
use App\Http\Resources\Content\LevelSummaryResource;
use App\Http\Resources\Content\VocabularySummaryResource;
use Illuminate\Database\Eloquent\Builder;

/** Read side for courses, levels and lessons on public pages. Returns cached plain arrays. */
final class PublishedCurriculum
{
    public function __construct(private readonly PublishedExercises $exercises) {}

    /** @return array<int, array<string, mixed>> */
    public function levels(): array
    {
        return ContentCache::remember('levels', fn () => Level::query()
            ->tap(fn (Builder $q) => PublicVisibility::levels($q))
            ->withCount([
                'lessons' => fn (Builder $q) => PublishedConstraint::apply($q),
                'grammarPoints' => fn (Builder $q) => PublishedConstraint::apply($q),
                'vocabulary' => fn (Builder $q) => PublishedConstraint::apply($q),
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Level $level) => LevelSummaryResource::make($level)->resolve())
            ->all());
    }

    /** @return array<string, mixed>|null */
    public function course(string $slug): ?array
    {
        return ContentCache::remember("course:{$slug}", function () use ($slug) {
            $course = Course::query()->published()->where('slug', $slug)->first();

            if ($course === null) {
                return null;
            }

            $levels = $course->levels()
                ->published()
                ->withCount(['lessons' => fn (Builder $q) => PublishedConstraint::apply($q)])
                ->get();

            return [
                'course' => [
                    'slug' => $course->slug,
                    'title_vi' => $course->title_vi,
                    'description_vi' => $course->description_vi,
                    'url' => route('courses.show', $course->slug),
                    'seo_title' => $course->seo_title,
                    'seo_description' => $course->seo_description,
                ],
                'levels' => $levels->map(fn (Level $level) => LevelSummaryResource::make($level)->resolve())->all(),
            ];
        });
    }

    /** @return array<string, mixed>|null */
    public function level(string $slug): ?array
    {
        return ContentCache::remember("level:{$slug}", function () use ($slug) {
            $level = Level::query()
                ->tap(fn (Builder $q) => PublicVisibility::levels($q))
                ->with('course')
                ->where('slug', $slug)
                ->first();

            if ($level === null) {
                return null;
            }

            $lessons = $level->lessons()
                ->published()
                ->withCount([
                    'grammarPoints' => fn (Builder $q) => PublishedConstraint::apply($q),
                    'vocabulary' => fn (Builder $q) => PublishedConstraint::apply($q),
                ])
                ->get()
                ->each(fn (Lesson $lesson) => $lesson->setRelation('level', $level));

            return [
                'level' => [
                    ...LevelSummaryResource::make($level)->resolve(),
                    'seo_title' => $level->seo_title,
                    'seo_description' => $level->seo_description,
                ],
                'course' => ['title_vi' => $level->course->title_vi, 'url' => route('courses.show', $level->course->slug)],
                'lessons' => $lessons->map(fn (Lesson $lesson) => LessonSummaryResource::make($lesson)->resolve())->all(),
            ];
        });
    }

    /** @return array<string, mixed>|null */
    public function lesson(string $levelSlug, int $number): ?array
    {
        return ContentCache::remember("lesson:{$levelSlug}:{$number}", function () use ($levelSlug, $number) {
            $lesson = Lesson::query()
                ->tap(fn (Builder $q) => PublicVisibility::lessons($q))
                ->whereHas('level', fn (Builder $q) => $q->where('slug', $levelSlug))
                ->where('number', $number)
                ->with([
                    'level',
                    'grammarPoints' => fn ($q) => $q->published(),
                    'vocabulary' => fn ($q) => $q->published(),
                ])
                ->first();

            if ($lesson === null) {
                return null;
            }

            $siblings = Lesson::query()
                ->published()
                ->where('level_id', $lesson->level_id)
                ->whereIn('number', [$number - 1, $number + 1])
                ->get(['id', 'level_id', 'number', 'title_vi'])
                ->keyBy('number');

            $link = fn (?Lesson $sibling) => $sibling === null ? null : [
                'number' => $sibling->number,
                'title_vi' => $sibling->title_vi,
                'url' => route('lessons.show', [$levelSlug, $sibling->number]),
            ];

            return [
                'lesson' => [
                    ...LessonSummaryResource::make($lesson)->resolve(),
                    'seo_title' => $lesson->seo_title,
                    'seo_description' => $lesson->seo_description,
                ],
                'level' => ['code' => $lesson->level->code, 'title_vi' => $lesson->level->title_vi, 'url' => route('levels.show', $levelSlug)],
                'grammar' => GrammarSummaryResource::collection($lesson->grammarPoints)->resolve(),
                'vocabulary' => VocabularySummaryResource::collection($lesson->vocabulary)->resolve(),
                'previous' => $link($siblings->get($number - 1)),
                'next' => $link($siblings->get($number + 1)),
                'exercises' => $this->exercises->listFor('lesson_id', $lesson->id),
            ];
        });
    }
}
