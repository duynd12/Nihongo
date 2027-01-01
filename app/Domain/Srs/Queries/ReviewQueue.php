<?php

declare(strict_types=1);

namespace App\Domain\Srs\Queries;

use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Models\VocabularyReview;
use App\Domain\Srs\Scheduling\StudyDay;
use App\Domain\Vocabulary\Models\Vocabulary;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * Which card a learner sees next, and how many are waiting. Order:
 * 1. learning/relearning cards whose step is over (they are the most fragile),
 * 2. review cards that are due, oldest first,
 * 3. new cards, up to the daily limit, in lesson order,
 * 4. learning cards due within the learn-ahead window, so a session does not stall on a
 *    one-minute step.
 *
 * Only cards for words that are still public count: unpublishing a word pauses its cards.
 * A word's Vietnamese → Japanese card is introduced only after its Japanese → Vietnamese
 * card has graduated on an earlier study day, so learners recognise a word before they
 * must recall it, and never see both sides of one word in the same session.
 */
final readonly class ReviewQueue
{
    public function __construct(private StudyDay $day) {}

    public function next(int $userId, CarbonImmutable $now): ?VocabularyCard
    {
        $learnAhead = $now->addMinutes((int) config('srs.learn_ahead_minutes'));

        $card = $this->steps($userId)->where('due_at', '<=', $now)->orderBy('due_at')->first()
            ?? $this->reviews($userId)->where('due_at', '<=', $now)->orderBy('due_at')->orderBy('id')->first();

        if ($card === null && $this->newRemaining($userId, $now) > 0) {
            $card = $this->newCards($userId, $now)
                ->join('vocabulary', 'vocabulary.id', '=', 'user_vocabulary_progress.vocabulary_id')
                ->leftJoin('lessons', 'lessons.id', '=', 'vocabulary.lesson_id')
                ->orderBy('user_vocabulary_progress.direction')
                ->orderByRaw('lessons.number IS NULL, lessons.number')
                ->orderBy('vocabulary.sort_order')
                ->orderBy('vocabulary.id')
                ->select('user_vocabulary_progress.*')
                ->first();
        }

        $card ??= $this->steps($userId)->where('due_at', '<=', $learnAhead)->orderBy('due_at')->first();

        return $card;
    }

    /** @return array{learning: int, review: int, new: int, total: int} */
    public function counts(int $userId, CarbonImmutable $now): array
    {
        $learning = $this->steps($userId)->where('due_at', '<=', $now)->count();
        $review = $this->reviews($userId)->where('due_at', '<=', $now)->count();
        $new = min($this->newRemaining($userId, $now), $this->newCards($userId, $now)->count());

        return ['learning' => $learning, 'review' => $review, 'new' => $new, 'total' => $learning + $review + $new];
    }

    /** How many more new cards the learner may start today. */
    public function newRemaining(int $userId, CarbonImmutable $now): int
    {
        $started = VocabularyReview::query()
            ->where('user_id', $userId)
            ->where('state_before', CardState::New->value)
            ->where('reviewed_at', '>=', $this->day->start($now))
            ->count();

        return max(0, (int) config('srs.new_cards_per_day') - $started);
    }

    /** True when the card is one the learner may grade now (not a review card graded early). */
    public function isGradable(VocabularyCard $card, CarbonImmutable $now): bool
    {
        if ($card->suspended_at !== null) {
            return false;
        }

        return match ($card->state) {
            CardState::New => true,
            CardState::Learning, CardState::Relearning => $card->due_at->lessThanOrEqualTo(
                $now->addMinutes((int) config('srs.learn_ahead_minutes'))
            ),
            CardState::Review => $card->due_at->lessThanOrEqualTo($now),
        };
    }

    /** @return Builder<VocabularyCard> */
    public function visible(int $userId): Builder
    {
        return VocabularyCard::query()
            ->where('user_vocabulary_progress.user_id', $userId)
            ->whereNull('user_vocabulary_progress.suspended_at')
            ->whereIn('user_vocabulary_progress.vocabulary_id', Vocabulary::query()
                ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
                ->select('vocabulary.id'));
    }

    /** @return Builder<VocabularyCard> */
    private function steps(int $userId): Builder
    {
        return $this->visible($userId)->whereIn('state', [CardState::Learning->value, CardState::Relearning->value]);
    }

    /** @return Builder<VocabularyCard> */
    private function reviews(int $userId): Builder
    {
        return $this->visible($userId)->where('state', CardState::Review->value);
    }

    /** @return Builder<VocabularyCard> */
    private function newCards(int $userId, CarbonImmutable $now): Builder
    {
        $today = $this->day->start($now);

        return $this->visible($userId)
            ->where('user_vocabulary_progress.state', CardState::New->value)
            ->where(fn (Builder $q) => $q
                ->where('user_vocabulary_progress.direction', CardDirection::JapaneseToVietnamese->value)
                ->orWhereExists(fn (QueryBuilder $sibling) => $sibling
                    ->selectRaw('1')
                    ->from('user_vocabulary_progress as sibling')
                    ->whereColumn('sibling.user_id', 'user_vocabulary_progress.user_id')
                    ->whereColumn('sibling.vocabulary_id', 'user_vocabulary_progress.vocabulary_id')
                    ->where('sibling.direction', CardDirection::JapaneseToVietnamese->value)
                    ->where('sibling.state', CardState::Review->value)
                    ->where('sibling.last_reviewed_at', '<', $today)));
    }
}
