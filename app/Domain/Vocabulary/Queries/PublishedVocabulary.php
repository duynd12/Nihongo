<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Queries;

use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Http\Resources\Content\VocabularyDetailResource;
use App\Http\Resources\Content\VocabularySummaryResource;
use Illuminate\Database\Eloquent\Builder;

/** Read side for vocabulary on public pages. Returns cached plain arrays. */
final class PublishedVocabulary
{
    public const int PER_PAGE = 60;

    /**
     * @return array{data: array<int, mixed>, meta: array{current_page: int, last_page: int, total: int, per_page: int}}
     */
    public function index(string $level, int $page): array
    {
        $page = max(1, $page);

        return ContentCache::remember("vocabulary:index:{$level}:{$page}", function () use ($level, $page) {
            $paginator = Vocabulary::query()
                ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
                ->whereRelation('level', 'slug', $level)
                ->leftJoin('lessons', 'lessons.id', '=', 'vocabulary.lesson_id')
                ->orderByRaw('lessons.number IS NULL, lessons.number')
                ->orderBy('vocabulary.sort_order')
                ->orderBy('vocabulary.id')
                ->select('vocabulary.*')
                ->with('audio')
                ->paginate(self::PER_PAGE, page: $page);

            return [
                'data' => VocabularySummaryResource::collection($paginator->getCollection())->resolve(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                ],
            ];
        });
    }

    /** @return array<string, mixed>|null */
    public function show(string $slug): ?array
    {
        return ContentCache::remember("vocabulary:{$slug}", function () use ($slug) {
            $word = Vocabulary::query()
                ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
                ->where('slug', $slug)
                ->with([
                    'level', 'lesson', 'examples.audio', 'audio', 'image',
                    'relatedWords' => fn ($q) => $q->with('audio')->tap(fn (Builder $b) => PublicVisibility::vocabulary($b)),
                ])
                ->first();

            return $word === null ? null : ['word' => VocabularyDetailResource::make($word)->resolve()];
        });
    }
}
