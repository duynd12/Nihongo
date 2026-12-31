<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Queries;

use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use Illuminate\Database\Eloquent\Builder;

/** Read side for public exercise pages. Cached arrays never contain answers. */
final class PublishedExercises
{
    public function __construct(private readonly QuestionPresenter $presenter) {}

    /** @return array<string, mixed>|null */
    public function show(string $slug): ?array
    {
        return ContentCache::remember("exercise:{$slug}", function () use ($slug) {
            $exercise = $this->find($slug, withQuestions: true);
            if ($exercise === null) {
                return null;
            }

            $lesson = $exercise->lesson !== null && $exercise->lesson->isPublished() ? $exercise->lesson : null;
            $grammar = $exercise->grammarPoint !== null && $exercise->grammarPoint->isPublished() ? $exercise->grammarPoint : null;

            return [
                'exercise' => [
                    'id' => $exercise->id,
                    'slug' => $exercise->slug,
                    'title_vi' => $exercise->title_vi,
                    'description_vi' => $exercise->description_vi,
                    'kind' => $exercise->kind->value,
                    'kind_label' => $exercise->kind->label(),
                    'is_public_for_guests' => $exercise->is_public_for_guests,
                    'url' => route('exercises.show', $exercise->slug),
                    'level' => ['code' => $exercise->level->code, 'url' => route('levels.show', $exercise->level->slug)],
                    'lesson' => $lesson === null ? null : [
                        'number' => $lesson->number,
                        'title_vi' => $lesson->title_vi,
                        'url' => route('lessons.show', [$exercise->level->slug, $lesson->number]),
                    ],
                    'grammar' => $grammar === null ? null : [
                        'structure_ja' => $grammar->structure_ja,
                        'url' => route('grammar.show', $grammar->slug),
                    ],
                    'questions' => $exercise->questions
                        ->values()
                        ->map(fn (ExerciseQuestion $q, int $i) => $this->presenter->present($q, $i + 1))
                        ->all(),
                    'updated_at' => $exercise->updated_at?->toIso8601String(),
                ],
                'seo_title' => $exercise->seo_title,
                'seo_description' => $exercise->seo_description,
            ];
        });
    }

    /** A public exercise with its questions and answer data loaded, for grading (never cached). */
    public function forGrading(string $slug): ?Exercise
    {
        return $this->find($slug, withQuestions: true);
    }

    /**
     * Public exercises attached to a lesson or a grammar point, for links on those pages.
     *
     * @return array<int, array{slug: string, title_vi: string, kind_label: string, questions_count: int, url: string}>
     */
    public function listFor(string $column, int $id): array
    {
        return Exercise::query()
            ->tap(fn (Builder $q) => PublicVisibility::exercises($q))
            ->where($column, $id)
            ->withCount('questions')
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->map(fn (Exercise $e) => [
                'slug' => $e->slug,
                'title_vi' => $e->title_vi,
                'kind_label' => $e->kind->label(),
                'questions_count' => (int) $e->getAttribute('questions_count'),
                'url' => route('exercises.show', $e->slug),
            ])->values()->all();
    }

    private function find(string $slug, bool $withQuestions): ?Exercise
    {
        return Exercise::query()
            ->tap(fn (Builder $q) => PublicVisibility::exercises($q))
            ->where('slug', $slug)
            ->with(['level', 'lesson', 'grammarPoint'])
            ->when($withQuestions, fn (Builder $q) => $q->with([
                'questions.options',
                'questions.grammarPoint' => fn ($g) => $g->tap(fn (Builder $b) => PublicVisibility::grammar($b)),
            ]))
            ->first();
    }
}
