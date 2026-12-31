<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Models\ExerciseQuestion;

/** Fill in the blank, conjugation and translation: compared with every accepted answer. */
final class TextGrader implements Grader
{
    public const int MAX_LENGTH = 500;

    public function __construct(private readonly AnswerNormalizer $normalizer) {}

    public function grade(ExerciseQuestion $question, array $response): GradeResult
    {
        $text = $response['text'] ?? null;
        if (! is_string($text) || mb_strlen($text) > self::MAX_LENGTH) {
            throw new InvalidResponse('Câu trả lời không hợp lệ.');
        }

        /** @var list<string> $accepted */
        $accepted = array_values(array_filter((array) ($question->answer_spec['accepted'] ?? []), 'is_string'));
        $given = $this->normalizer->normalize($text);

        return new GradeResult(
            correct: $given !== '' && in_array($given, $this->normalizer->acceptedForms($accepted), true),
            explanation: $question->explanation_vi,
            answer: ['mode' => 'text', 'given' => $text, 'accepted' => $accepted],
        );
    }
}
