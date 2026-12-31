<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Curriculum\Models\Level;
use Database\Factories\GrammarComparisonFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A side-by-side comparison of grammar points (e.g. あげます / くれます / もらいます).
 * `definition` is a COMPARISON diagram; its items point at grammarPoints by slug.
 *
 * @property int $id
 * @property int $level_id
 * @property string $slug
 * @property string $title_vi
 * @property string $summary_vi
 * @property string|null $body_md
 * @property array<string, mixed> $definition
 * @property int $sort_order
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property-read Level $level
 */
#[UseFactory(GrammarComparisonFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class GrammarComparison extends Model
{
    /** @use HasFactory<GrammarComparisonFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    protected function casts(): array
    {
        return ['definition' => 'array'];
    }

    /** @return BelongsTo<Level, $this> */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** @return BelongsToMany<GrammarPoint, $this> */
    public function grammarPoints(): BelongsToMany
    {
        return $this->belongsToMany(GrammarPoint::class, 'grammar_comparison_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }
}
