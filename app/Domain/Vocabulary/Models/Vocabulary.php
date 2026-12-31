<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Media\Concerns\HasAudio;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\WordType;
use Database\Factories\VocabularyFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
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
 * @property string|null $kanji
 * @property string|null $hiragana
 * @property string|null $katakana
 * @property string $romaji
 * @property string $meaning_vi
 * @property WordType $word_type
 * @property VerbGroup|null $verb_group
 * @property string|null $pitch_accent
 * @property string|null $note_vi
 * @property int|null $audio_asset_id
 * @property int|null $image_asset_id
 * @property int $sort_order
 * @property-read Level $level
 * @property-read Lesson|null $lesson
 */
#[Table('vocabulary')]
#[UseFactory(VocabularyFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Vocabulary extends Model
{
    use HasAudio;

    /** @use HasFactory<VocabularyFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    protected function casts(): array
    {
        return [
            'word_type' => WordType::class,
            'verb_group' => VerbGroup::class,
        ];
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

    /** @return BelongsTo<MediaAsset, $this> */
    public function image(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'image_asset_id');
    }

    /** @return HasMany<VocabularyExample, $this> */
    public function examples(): HasMany
    {
        return $this->hasMany(VocabularyExample::class)->orderBy('sort_order');
    }

    /** @return BelongsToMany<Vocabulary, $this> */
    public function relatedWords(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'vocabulary_relations', 'vocabulary_id', 'related_vocabulary_id')
            ->withPivot('type')
            ->withTimestamps();
    }

    /** The kana spelling learners read first: hiragana, else katakana. */
    public function kana(): string
    {
        return (string) ($this->hiragana ?? $this->katakana);
    }

    /** How the word is normally written: kanji when it has one, otherwise kana. */
    public function headword(): string
    {
        return $this->kanji ?? $this->kana();
    }
}
