<?php

declare(strict_types=1);

namespace App\Domain\Srs\Contracts;

use App\Domain\Srs\Data\CardSchedule;
use App\Domain\Srs\Enums\Rating;
use Carbon\CarbonImmutable;

/**
 * Decides when a card is shown next. Implementations must be pure: the same card, rating,
 * time and seed always give the same result. The seed makes interval fuzz reproducible.
 */
interface Scheduler
{
    public function next(CardSchedule $card, Rating $rating, CarbonImmutable $now, int $seed): CardSchedule;

    /** @return array<string, CardSchedule> keyed by Rating value, for the answer buttons */
    public function preview(CardSchedule $card, CarbonImmutable $now, int $seed): array;
}
