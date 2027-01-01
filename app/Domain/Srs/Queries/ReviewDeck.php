<?php

declare(strict_types=1);

namespace App\Domain\Srs\Queries;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Database\Eloquent\Builder;

/** Which public words can be added to a deck, and what a learner's deck already holds. */
final readonly class ReviewDeck
{
    public function __construct(private ReviewQueue $queue) {}

    /** @return array<int, int>|null public word ids of a public lesson, or null when the lesson is not public */
    public function lessonWordIds(string $levelSlug, int $number): ?array
    {
        $lessonId = $this->lessonId($levelSlug, $number);

        if ($lessonId === null) {
            return null;
        }

        return Vocabulary::query()
            ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
            ->where('lesson_id', $lessonId)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /** The id of a public lesson, or null when it is not public. */
    public function lessonId(string $levelSlug, int $number): ?int
    {
        $id = Lesson::query()
            ->tap(fn (Builder $q) => PublicVisibility::lessons($q))
            ->whereHas('level', fn (Builder $q) => $q->where('slug', $levelSlug))
            ->where('number', $number)
            ->value('id');

        return $id === null ? null : (int) $id;
    }

    public function wordId(string $slug): ?int
    {
        $id = Vocabulary::query()
            ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
            ->where('slug', $slug)
            ->value('id');

        return $id === null ? null : (int) $id;
    }

    /** @param  array<int, int>  $vocabularyIds */
    public function countInDeck(int $userId, array $vocabularyIds): int
    {
        if ($vocabularyIds === []) {
            return 0;
        }

        return VocabularyCard::query()
            ->where('user_id', $userId)
            ->where('direction', CardDirection::JapaneseToVietnamese->value)
            ->whereIn('vocabulary_id', $vocabularyIds)
            ->whereNull('suspended_at')
            ->count();
    }

    /** @return array{words: int, mastered: int} */
    public function summary(int $userId): array
    {
        $cards = $this->queue->visible($userId);

        return [
            'words' => (clone $cards)->distinct()->count('vocabulary_id'),
            // A word counts as mastered by its recognition (Japanese → Vietnamese) card.
            'mastered' => (clone $cards)
                ->where('direction', CardDirection::JapaneseToVietnamese->value)
                ->where('state', CardState::Review->value)
                ->where('interval_days', '>=', (int) config('srs.mastered_interval_days'))
                ->count(),
        ];
    }
}
