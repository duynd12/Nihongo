<?php

declare(strict_types=1);

namespace App\Domain\Curriculum\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Vocabulary\Models\Vocabulary;
use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $level_id
 * @property int $number
 * @property string $slug
 * @property string|null $title_ja
 * @property string $title_vi
 * @property string|null $summary_vi
 * @property int $sort_order
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property-read Level $level
 */
#[UseFactory(LessonFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    /** @return BelongsTo<Level, $this> */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** @return HasMany<GrammarPoint, $this> */
    public function grammarPoints(): HasMany
    {
        return $this->hasMany(GrammarPoint::class)->orderBy('sort_order');
    }

    /** @return HasMany<Vocabulary, $this> */
    public function vocabulary(): HasMany
    {
        return $this->hasMany(Vocabulary::class)->orderBy('sort_order');
    }
}
