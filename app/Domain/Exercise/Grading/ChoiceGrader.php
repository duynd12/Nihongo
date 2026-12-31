<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Models\ExerciseOption;
use App\Domain\Exercise\Models\ExerciseQuestion;

/** Multiple choice, particle selection, error identification and grammar comparison. */
final class ChoiceGrader implements Grader
{
    public function grade(ExerciseQuestion $question, array $response): GradeResult
    {
        $chosen = $response['option'] ?? null;
        $options = $question->options;

        if (! is_string($chosen) || ! $options->contains('uid', $chosen)) {
            throw new InvalidResponse('Phương án không hợp lệ.');
        }

        $correct = $options->firstWhere('is_correct', true);

        return new GradeResult(
            correct: $correct?->uid === $chosen,
            explanation: $question->explanation_vi,
            answer: [
                'mode' => 'choice',
                'chosen' => $chosen,
                'correct_option' => $correct?->uid,
                'options' => $options->map(fn (ExerciseOption $option) => [
                    'uid' => $option->uid,
                    'is_correct' => $option->is_correct,
                    'why_vi' => $option->why_vi,
                ])->values()->all(),
            ],
        );
    }
}
