<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Queries;

use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Http\Resources\Content\GrammarDetailResource;
use App\Http\Resources\Content\GrammarSummaryResource;
use Illuminate\Database\Eloquent\Builder;

/** Read side for grammar on public pages. Returns cached plain arrays. */
final class PublishedGrammar
{
    /**
     * All public grammar points in curriculum order. A level holds roughly 100–150 points,
     * so the list is grouped by lesson on one page rather than paginated.
     *
     * @return array<int, array<string, mixed>>
     */
    public function index(): array
    {
        return ContentCache::remember('grammar:index', fn () => GrammarPoint::query()
            ->tap(fn (Builder $q) => PublicVisibility::grammar($q))
            ->with(['level:id,code,sort_order', 'lesson:id,number,status,published_at'])
            ->get()
            ->sortBy(fn (GrammarPoint $g) => [$g->level->sort_order, $g->lesson->number ?? PHP_INT_MAX, $g->sort_order, $g->id])
            ->map(fn (GrammarPoint $g) => GrammarSummaryResource::make($g)->resolve())
            ->values()
            ->all());
    }

    /** @return array<string, mixed>|null */
    public function show(string $slug): ?array
    {
        return ContentCache::remember("grammar:{$slug}", function () use ($slug) {
            $grammar = GrammarPoint::query()
                ->tap(fn (Builder $q) => PublicVisibility::grammar($q))
                ->where('slug', $slug)
                ->with([
                    'level', 'lesson', 'sections', 'formationRules', 'components',
                    'examples', 'mistakes', 'references',
                    'relatedGrammar' => fn ($q) => $q->tap(fn (Builder $b) => PublicVisibility::grammar($b))
                        ->orderBy('sort_order'),
                ])
                ->first();

            if ($grammar === null) {
                return null;
            }

            return [
                'grammar' => GrammarDetailResource::make($grammar)->resolve(),
                'seo_title' => $grammar->seo_title,
                'seo_description' => $grammar->seo_description,
            ];
        });
    }
}
