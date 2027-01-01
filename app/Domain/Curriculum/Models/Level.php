<?php

declare(strict_types=1);

namespace App\Domain\Curriculum\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use Database\Factories\LevelFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A JLPT level (N5, N4…) inside a course.
 *
 * @property int $id
 * @property int $course_id
 * @property string $code
 * @property string $slug
 * @property string $title_vi
 * @property string|null $description_vi
 * @property int $sort_order
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property-read Course $course
 */
#[UseFactory(LevelFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Level extends Model
{
    /** @use HasFactory<LevelFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    /** @return BelongsTo<Course, $this> */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** @return HasMany<Lesson, $this> */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order')->orderBy('number');
    }

    /** @return HasMany<GrammarPoint, $this> */
    public function grammarPoints(): HasMany
    {
        return $this->hasMany(GrammarPoint::class);
    }

    /** @return HasMany<Vocabulary, $this> */
    public function vocabulary(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }

    /** @return HasMany<Kanji, $this> */
    public function kanji(): HasMany
    {
        return $this->hasMany(Kanji::class);
    }
}
