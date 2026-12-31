<?php

declare(strict_types=1);

namespace App\Domain\Srs\Queries;

use App\Domain\Srs\Contracts\Scheduler;
use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\Rating;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Scheduling\IntervalLabel;
use App\Domain\Vocabulary\Models\VocabularyExample;
use App\Http\Resources\Content\VocabularySummaryResource;
use Carbon\CarbonImmutable;

/**
 * A card as the review page shows it: the word (both sides, since the learner grades
 * themselves) and the wait each answer button would schedule.
 */
final readonly class ReviewCardPresenter
{
    public function __construct(private Scheduler $scheduler) {}

    /** @return array<string, mixed> */
    public function present(VocabularyCard $card, CarbonImmutable $now): array
    {
        $card->loadMissing(['vocabulary.audio', 'vocabulary.image', 'vocabulary.examples']);
        $word = $card->vocabulary;
        /** @var VocabularyExample|null $example */
        $example = $word->examples->first();

        $preview = $this->scheduler->preview($card->schedule(), $now, $card->fuzzSeed());

        return [
            'id' => $card->id,
            'direction' => $card->direction->value,
            'direction_label' => $card->direction->label(),
            'asks_for_japanese' => $card->direction === CardDirection::VietnameseToJapanese,
            'state' => $card->state->value,
            'state_label' => $card->state->label(),
            'review_count' => $card->review_count,
            'word' => [
                ...VocabularySummaryResource::make($word)->resolve(),
                'audio' => $word->publicAudio(),
                'image' => $word->image?->toPublicArray(),
                'example' => $example === null ? null : [
                    'sentence_ja' => $example->sentence_ja,
                    'romaji' => $example->romaji,
                    'translation_vi' => $example->translation_vi,
                ],
            ],
            'ratings' => array_map(fn (Rating $rating) => [
                'value' => $rating->value,
                'label' => $rating->label(),
                'interval' => IntervalLabel::for($preview[$rating->value], $now),
            ], Rating::cases()),
        ];
    }
}
