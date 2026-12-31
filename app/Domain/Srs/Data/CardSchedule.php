<?php

declare(strict_types=1);

namespace App\Domain\Srs\Data;

use App\Domain\Srs\Enums\CardState;
use Carbon\CarbonImmutable;

/**
 * The scheduling state of one card, independent of storage. Ease is in permille
 * (2500 = 2.5) so it stays exact in the database and in tests.
 */
final readonly class CardSchedule
{
    public function __construct(
        public CardState $state,
        public int $stepIndex,
        public int $intervalDays,
        public int $easePermille,
        public CarbonImmutable $dueAt,
        public ?CarbonImmutable $lastReviewedAt = null,
    ) {}

    public static function fresh(int $easePermille, CarbonImmutable $now): self
    {
        return new self(CardState::New, 0, 0, $easePermille, $now);
    }

    public function ease(): float
    {
        return $this->easePermille / 1000;
    }
}
