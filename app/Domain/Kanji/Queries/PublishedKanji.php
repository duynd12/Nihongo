<?php

declare(strict_types=1);

namespace App\Domain\Kanji\Queries;

use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Http\Resources\Content\KanjiDetailResource;
use App\Http\Resources\Content\KanjiSummaryResource;
use App\Http\Resources\Content\VocabularySummaryResource;
use Illuminate\Database\Eloquent\Builder;

/** Read side for kanji on public pages. Returns cached plain arrays. */
final class PublishedKanji
{
    private const int VOCABULARY_LIMIT = 12;

    /** @return array{groups: list<array{topic: string, label: string, kanji: array<int, mixed>}>, total: int} */
    public function index(string $level): array
    {
        return ContentCache::remember("kanji:index:{$level}", function () use ($level) {
            $all = Kanji::query()
                ->tap(fn (Builder $q) => PublicVisibility::kanji($q))
                ->whereRelation('level', 'slug', $level)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $groups = [];
            foreach (KanjiTopic::cases() as $topic) {
                $kanji = $all->filter(fn (Kanji $k) => $k->topic === $topic)->values();
                if ($kanji->isNotEmpty()) {
                    $groups[] = [
                        'topic' => $topic->value,
                        'label' => $topic->label(),
                        'kanji' => KanjiSummaryResource::collection($kanji)->resolve(),
                    ];
                }
            }

            return ['groups' => $groups, 'total' => $all->count()];
        });
    }

    /** @return array<string, mixed>|null */
    public function show(string $slug): ?array
    {
        return ContentCache::remember("kanji:{$slug}", function () use ($slug) {
            $kanji = Kanji::query()
                ->tap(fn (Builder $q) => PublicVisibility::kanji($q))
                ->where('slug', $slug)
                ->with(['level', 'words'])
                ->first();

            if ($kanji === null) {
                return null;
            }

            $vocabulary = Vocabulary::query()
                ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
                ->where('kanji', 'like', "%{$kanji->character}%")
                ->with('audio')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(self::VOCABULARY_LIMIT)
                ->get();

            // Same order as the list page, so "next" walks through it from top to bottom.
            $order = array_merge(...array_column($this->index($kanji->level->slug)['groups'], 'kanji'));
            $position = (int) array_search($slug, array_column($order, 'slug'), true);

            return [
                'kanji' => KanjiDetailResource::make($kanji)->resolve(),
                'vocabulary' => VocabularySummaryResource::collection($vocabulary)->resolve(),
                'previous' => $order[$position - 1] ?? null,
                'next' => $order[$position + 1] ?? null,
            ];
        });
    }
}
