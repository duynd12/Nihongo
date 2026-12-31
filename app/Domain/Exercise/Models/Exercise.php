<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Enums\ExerciseKind;
use App\Domain\Grammar\Models\GrammarPoint;
use Database\Factories\ExerciseFactory;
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
 * @property int|null $lesson_id
 * @property int|null $grammar_point_id
 * @property string $slug
 * @property string $title_vi
 * @property string|null $description_vi
 * @property ExerciseKind $kind
 * @property bool $is_public_for_guests
 * @property int $sort_order
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property-read Level $level
 * @property-read Lesson|null $lesson
 * @property-read GrammarPoint|null $grammarPoint
 */
#[UseFactory(ExerciseFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Exercise extends Model
{
    /** @use HasFactory<ExerciseFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    protected function casts(): array
    {
        return ['kind' => ExerciseKind::class, 'is_public_for_guests' => 'boolean'];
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

    /** @return BelongsTo<GrammarPoint, $this> */
    public function grammarPoint(): BelongsTo
    {
        return $this->belongsTo(GrammarPoint::class);
    }

    /** @return HasMany<ExerciseQuestion, $this> */
    public function questions(): HasMany
    {
        return $this->hasMany(ExerciseQuestion::class)->orderBy('sort_order');
    }
}
