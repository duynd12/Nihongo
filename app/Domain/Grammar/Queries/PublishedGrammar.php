<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Queries;

use App\Domain\Exercise\Queries\PublishedExercises;
use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Models\GrammarDiagram;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Http\Resources\Content\GrammarDetailResource;
use App\Http\Resources\Content\GrammarSummaryResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

/** Read side for grammar on public pages. Returns cached plain arrays. */
final class PublishedGrammar
{
    public function __construct(
        private readonly PublishedExercises $exercises,
        private readonly DiagramValidator $validator,
        private readonly PublishedComparisons $comparisons,
    ) {}

    /**
     * The public grammar points of one level in curriculum order. A level holds roughly 100–150 points,
     * so the list is grouped by lesson on one page rather than paginated.
     *
     * @return array<int, array<string, mixed>>
     */
    public function index(string $level): array
    {
        return ContentCache::remember("grammar:index:{$level}", fn () => GrammarPoint::query()
            ->tap(fn (Builder $q) => PublicVisibility::grammar($q))
            ->whereRelation('level', 'slug', $level)
            ->with(['level:id,code,sort_order', 'lesson:id,number,status,published_at'])
            ->get()
            ->sortBy(fn (GrammarPoint $g) => [$g->lesson->number ?? PHP_INT_MAX, $g->sort_order, $g->id])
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
                    'examples.audio', 'mistakes', 'references', 'diagrams',
                    'relatedGrammar' => fn ($q) => $q->tap(fn (Builder $b) => PublicVisibility::grammar($b))
                        ->orderBy('sort_order'),
                ])
                ->first();

            if ($grammar === null) {
                return null;
            }

            $grammar->setRelation('diagrams', $grammar->diagrams->filter(fn (GrammarDiagram $d) => $this->isRenderable($d))->values());
            $grammar->setAttribute('public_comparisons', $this->comparisons->forGrammar($grammar->id));

            return [
                'grammar' => GrammarDetailResource::make($grammar)->resolve(),
                'exercises' => $this->exercises->listFor('grammar_point_id', $grammar->id),
                'seo_title' => $grammar->seo_title,
                'seo_description' => $grammar->seo_description,
            ];
        });
    }

    /**
     * Invalid diagrams are left out of the page (and logged), never drawn wrongly.
     * The CMS refuses to save them; this guards data written any other way.
     */
    private function isRenderable(GrammarDiagram $diagram): bool
    {
        $result = $this->validator->validate($diagram->type, $diagram->definition);

        if (! $result->isValid()) {
            Log::warning('Invalid grammar diagram was not rendered.', [
                'diagram_id' => $diagram->id,
                'grammar_point_id' => $diagram->grammar_point_id,
                'errors' => array_map(fn ($e) => $e->toArray(), $result->errors),
            ]);
        }

        return $result->isValid();
    }
}
