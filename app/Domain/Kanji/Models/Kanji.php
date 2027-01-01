<?php

declare(strict_types=1);

namespace App\Domain\Kanji\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Kanji\Enums\KanjiTopic;
use Database\Factories\KanjiFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $level_id
 * @property string $slug
 * @property string $character
 * @property string $han_viet
 * @property string $meaning_vi
 * @property string|null $on_readings
 * @property string|null $kun_readings
 * @property int $stroke_count
 * @property KanjiTopic $topic
 * @property string|null $mnemonic_vi
 * @property string|null $note_vi
 * @property int $sort_order
 * @property-read Level $level
 */
#[Table('kanji')]
#[UseFactory(KanjiFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Kanji extends Model
{
    /** @use HasFactory<KanjiFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    protected function casts(): array
    {
        return ['topic' => KanjiTopic::class];
    }

    /** @return BelongsTo<Level, $this> */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /** @return HasMany<KanjiWord, $this> */
    public function words(): HasMany
    {
        return $this->hasMany(KanjiWord::class)->orderBy('sort_order');
    }
}
