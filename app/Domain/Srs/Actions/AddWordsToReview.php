<?php

declare(strict_types=1);

namespace App\Domain\Srs\Actions;

use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Models\VocabularyCard;
use Carbon\CarbonImmutable;

/**
 * Adds words to a learner's review deck: one new card per direction. Words already in the
 * deck are left untouched, so adding a lesson twice never resets progress.
 */
final class AddWordsToReview
{
    /**
     * @param  array<int, int>  $vocabularyIds  public words only (the caller checks visibility)
     * @return int how many words were new to the deck
     */
    public function handle(int $userId, array $vocabularyIds, CarbonImmutable $now): int
    {
        if ($vocabularyIds === []) {
            return 0;
        }

        $already = VocabularyCard::query()
            ->where('user_id', $userId)
            ->whereIn('vocabulary_id', $vocabularyIds)
            ->whereNull('suspended_at')
            ->distinct()
            ->pluck('vocabulary_id')
            ->all();

        $ease = (int) round((float) config('srs.starting_ease') * 1000);
        $rows = [];

        foreach ($vocabularyIds as $vocabularyId) {
            foreach (CardDirection::cases() as $direction) {
                $rows[] = [
                    'user_id' => $userId,
                    'vocabulary_id' => $vocabularyId,
                    'direction' => $direction->value,
                    'state' => CardState::New->value,
                    'ease_permille' => $ease,
                    'due_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // The unique (user, word, direction) index makes this safe under concurrent requests.
        VocabularyCard::query()->insertOrIgnore($rows);

        // Words removed from review earlier come back with their progress intact.
        VocabularyCard::query()
            ->where('user_id', $userId)
            ->whereIn('vocabulary_id', $vocabularyIds)
            ->whereNotNull('suspended_at')
            ->update(['suspended_at' => null, 'updated_at' => $now]);

        return count(array_diff(array_unique($vocabularyIds), $already));
    }

    /** Takes a word out of the review queue (both directions). Its cards and history are kept. */
    public function remove(int $userId, int $vocabularyId, CarbonImmutable $now): void
    {
        VocabularyCard::query()
            ->where('user_id', $userId)
            ->where('vocabulary_id', $vocabularyId)
            ->whereNull('suspended_at')
            ->update(['suspended_at' => $now, 'updated_at' => $now]);
    }
}
