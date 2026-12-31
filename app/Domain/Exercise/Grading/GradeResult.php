<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

/**
 * The outcome of one answer, and what the learner may see once they have answered:
 * the correct answer, why, and why each other option is wrong.
 */
final readonly class GradeResult
{
    /** @param  array<string, mixed>  $answer  type-specific reveal (correct option, accepted texts, sentence) */
    public function __construct(
        public bool $correct,
        public string $explanation,
        public array $answer,
    ) {}

    /** @return array{correct: bool, explanation_vi: string, answer: array<string, mixed>} */
    public function toArray(): array
    {
        return ['correct' => $this->correct, 'explanation_vi' => $this->explanation, 'answer' => $this->answer];
    }
}
