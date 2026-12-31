<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Models\User;
use Carbon\CarbonInterface;
use Database\Factories\GrammarPointFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $level_id
 * @property int|null $lesson_id
 * @property string $slug
 * @property string $title_vi
 * @property string $structure_ja
 * @property string|null $reading_hiragana
 * @property string|null $romaji
 * @property string $meaning_vi
 * @property string|null $literal_meaning_vi
 * @property string|null $function_vi
 * @property string|null $speaker_perspective_vi
 * @property int $sort_order
 * @property int|null $editorial_reviewed_by
 * @property CarbonInterface|null $editorial_reviewed_at
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property CarbonInterface|null $updated_at
 * @property-read Level $level
 * @property-read Lesson|null $lesson
 */
#[UseFactory(GrammarPointFactory::class)]
#[Guarded(['id', 'status', 'published_at', 'editorial_reviewed_by', 'editorial_reviewed_at'])]
class GrammarPoint extends Model
{
    /** @use HasFactory<GrammarPointFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    protected function casts(): array
    {
        return ['editorial_reviewed_at' => 'datetime'];
    }

    /** @return BelongsTo<Level, $this> */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** @return BelongsTo<Lesson, $this> */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editorial_reviewed_by');
    }

    /** @return HasMany<GrammarSection, $this> */
    public function sections(): HasMany
    {
        return $this->hasMany(GrammarSection::class);
    }

    /** @return HasMany<GrammarFormationRule, $this> */
    public function formationRules(): HasMany
    {
        return $this->hasMany(GrammarFormationRule::class)->orderBy('sort_order');
    }

    /** @return HasMany<GrammarComponent, $this> */
    public function components(): HasMany
    {
        return $this->hasMany(GrammarComponent::class)->orderBy('sort_order');
    }

    /** @return HasMany<GrammarExample, $this> */
    public function examples(): HasMany
    {
        return $this->hasMany(GrammarExample::class)->orderBy('sort_order');
    }

    /** @return HasMany<GrammarMistake, $this> */
    public function mistakes(): HasMany
    {
        return $this->hasMany(GrammarMistake::class)->orderBy('sort_order');
    }

    /** @return HasMany<GrammarReference, $this> */
    public function references(): HasMany
    {
        return $this->hasMany(GrammarReference::class)->orderBy('sort_order');
    }

    /** @return HasMany<GrammarDiagram, $this> */
    public function diagrams(): HasMany
    {
        return $this->hasMany(GrammarDiagram::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return BelongsToMany<GrammarComparison, $this> */
    public function comparisons(): BelongsToMany
    {
        return $this->belongsToMany(GrammarComparison::class, 'grammar_comparison_items')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    /** @return BelongsToMany<GrammarPoint, $this> */
    public function relatedGrammar(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'grammar_relations', 'grammar_point_id', 'related_grammar_point_id')
            ->withPivot('type')
            ->withTimestamps();
    }

    /**
     * Required teaching sections that are still missing or empty. Publishing is refused
     * while this is non-empty (enforced by the CMS publish action).
     *
     * @return list<GrammarSectionKey>
     */
    public function missingRequiredSections(): array
    {
        $written = $this->sections
            ->filter(fn (GrammarSection $section) => trim($section->body_md) !== '')
            ->map(fn (GrammarSection $section) => $section->section_key)
            ->all();

        return array_values(array_filter(
            GrammarSectionKey::required(),
            fn (GrammarSectionKey $key) => ! in_array($key, $written, true) && ! $this->hasStructuredContentFor($key),
        ));
    }

    /**
     * Some sections are filled by structured rows (formation table, component list,
     * mistake list) rather than prose. Same rule as the public page uses.
     */
    public function hasStructuredContentFor(GrammarSectionKey $key): bool
    {
        return match ($key) {
            GrammarSectionKey::Formation => $this->formationRules->isNotEmpty(),
            GrammarSectionKey::Components => $this->components->isNotEmpty(),
            GrammarSectionKey::Mistakes => $this->mistakes->isNotEmpty(),
            default => false,
        };
    }
}
