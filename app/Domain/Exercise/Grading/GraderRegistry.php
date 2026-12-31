<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Models\ExerciseQuestion;

/** Picks the grader for a question's type. The only place answers are checked. */
final class GraderRegistry
{
    public function __construct(
        private readonly ChoiceGrader $choice,
        private readonly TextGrader $text,
        private readonly OrderGrader $order,
    ) {}

    /** @param  array<string, mixed>  $response */
    public function grade(ExerciseQuestion $question, array $response): GradeResult
    {
        $grader = match ($question->type->answerMode()) {
            AnswerMode::Choice => $this->choice,
            AnswerMode::Text => $this->text,
            AnswerMode::Order => $this->order,
        };

        return $grader->grade($question, $response);
    }
}
