<?php

declare(strict_types=1);

namespace App\Domain\Srs\Models;

use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Enums\Rating;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * One answer in the append-only review log.
 *
 * @property int $id
 * @property int $user_vocabulary_progress_id
 * @property int $user_id
 * @property Rating $rating
 * @property CardState $state_before
 * @property CardState $state_after
 * @property CarbonImmutable $reviewed_at
 * @property int|null $elapsed_days
 * @property int $prev_interval_days
 * @property int $new_interval_days
 * @property int $prev_ease_permille
 * @property int $new_ease_permille
 * @property int|null $duration_ms
 */
#[Table('vocabulary_reviews')]
#[Guarded(['id'])]
class VocabularyReview extends Model
{
    public $timestamps = false;

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('The review log is append-only.'));
    }

    protected function casts(): array
    {
        return [
            'rating' => Rating::class,
            'state_before' => CardState::class,
            'state_after' => CardState::class,
            'reviewed_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<VocabularyCard, $this> */
    public function card(): BelongsTo
    {
        return $this->belongsTo(VocabularyCard::class, 'user_vocabulary_progress_id');
    }
}
