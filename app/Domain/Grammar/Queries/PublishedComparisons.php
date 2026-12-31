<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Queries;

use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Markdown\SafeMarkdown;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Http\Resources\Content\GrammarSummaryResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

/** Read side for grammar comparison pages. Returns cached plain arrays. */
final class PublishedComparisons
{
    public function __construct(
        private readonly DiagramValidator $validator,
        private readonly SafeMarkdown $markdown,
    ) {}

    /** @return array<string, mixed>|null */
    public function show(string $slug): ?array
    {
        return ContentCache::remember("comparison:{$slug}", function () use ($slug) {
            $comparison = GrammarComparison::query()
                ->tap(fn (Builder $q) => PublicVisibility::comparisons($q))
                ->where('slug', $slug)
                ->with(['level', 'grammarPoints' => fn ($q) => $q->with(['level:id,code', 'lesson:id,number'])])
                ->first();

            if ($comparison === null) {
                return null;
            }

            $grammar = $comparison->grammarPoints;

            return [
                'comparison' => [
                    'slug' => $comparison->slug,
                    'title_vi' => $comparison->title_vi,
                    'summary_vi' => $comparison->summary_vi,
                    'html' => blank($comparison->body_md) ? null : $this->markdown->toHtml((string) $comparison->body_md),
                    'url' => route('comparisons.show', $comparison->slug),
                    'level' => ['code' => $comparison->level->code, 'url' => route('levels.show', $comparison->level->slug)],
                    'diagram' => $this->diagram($comparison),
                    'grammar' => $grammar->map(fn (GrammarPoint $g) => GrammarSummaryResource::make($g)->resolve())->values()->all(),
                    'grammar_urls' => $grammar->mapWithKeys(fn (GrammarPoint $g) => [$g->slug => route('grammar.show', $g->slug)])->all(),
                    'updated_at' => $comparison->updated_at?->toIso8601String(),
                ],
                'seo_title' => $comparison->seo_title,
                'seo_description' => $comparison->seo_description,
            ];
        });
    }

    /**
     * Public comparisons that include a grammar point, for links on its page.
     *
     * @return array<int, array{slug: string, title_vi: string, url: string}>
     */
    public function forGrammar(int $grammarPointId): array
    {
        return GrammarComparison::query()
            ->tap(fn (Builder $q) => PublicVisibility::comparisons($q))
            ->whereHas('grammarPoints', fn (Builder $q) => $q->whereKey($grammarPointId))
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title_vi'])
            ->map(fn (GrammarComparison $c) => ['slug' => $c->slug, 'title_vi' => $c->title_vi, 'url' => route('comparisons.show', $c->slug)])
            ->all();
    }

    /** @return array<string, mixed>|null */
    private function diagram(GrammarComparison $comparison): ?array
    {
        $result = $this->validator->validate(DiagramType::Comparison, $comparison->definition);

        if (! $result->isValid()) {
            Log::warning('Invalid comparison diagram was not rendered.', [
                'comparison_id' => $comparison->id,
                'errors' => array_map(fn ($e) => $e->toArray(), $result->errors),
            ]);

            return null;
        }

        return [
            'id' => $comparison->id,
            'type' => DiagramType::Comparison->value,
            'type_label' => DiagramType::Comparison->label(),
            'title_vi' => $comparison->title_vi,
            'caption_vi' => null,
            'definition' => $comparison->definition,
        ];
    }
}
