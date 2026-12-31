<?php

declare(strict_types=1);

namespace Database\Factories\Concerns;

use App\Domain\Cms\Enums\ContentStatus;

/** Status states shared by all content factories. */
trait HasContentStatusStates
{
    public function published(): static
    {
        return $this->state(fn () => ['status' => ContentStatus::Published, 'published_at' => now()->subDay()]);
    }

    /** Published, but scheduled for a future time: must not be public yet. */
    public function scheduled(): static
    {
        return $this->state(fn () => ['status' => ContentStatus::Published, 'published_at' => now()->addDay()]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => ContentStatus::Draft, 'published_at' => null]);
    }

    public function pendingReview(): static
    {
        return $this->state(fn () => ['status' => ContentStatus::PendingReview, 'published_at' => null]);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['status' => ContentStatus::Archived]);
    }
}
