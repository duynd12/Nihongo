<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Shared\Furigana\FuriganaParser;

/**
 * Sentence ordering. The arranged sentence is compared as text, so repeated tokens
 * are interchangeable, and editors can list other natural word orders
 * (`also_accept`), e.g. 毎日 moved before 私は.
 */
final class OrderGrader implements Grader
{
    public function __construct(
        private readonly SentenceTokens $tokens,
        private readonly AnswerNormalizer $normalizer,
        private readonly FuriganaParser $furigana,
    ) {}

    public function grade(ExerciseQuestion $question, array $response): GradeResult
    {
        $order = $response['order'] ?? null;
        if (! is_array($order) || ! array_is_list($order)) {
            throw new InvalidResponse('Thứ tự không hợp lệ.');
        }

        $arranged = $this->tokens->arrange($question, $order);
        $sentence = implode('', $this->tokens->tokens($question));
        $alternatives = array_values(array_filter((array) ($question->answer_spec['also_accept'] ?? []), 'is_string'));

        $given = $this->normalizer->normalize($this->furigana->plainText(implode('', $arranged)));
        $accepted = $this->normalizer->acceptedForms([$sentence, ...$alternatives]);

        return new GradeResult(
            correct: in_array($given, $accepted, true),
            explanation: $question->explanation_vi,
            answer: ['mode' => 'order', 'given' => $arranged, 'sentence' => $sentence, 'also_accept' => $alternatives],
        );
    }
}
