<?php

declare(strict_types=1);

namespace App\Http\Requests\Exercise;

use Illuminate\Foundation\Http\FormRequest;

/** Shape only; whether each response fits its question is decided by the grader. */
final class CheckAnswersRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'answers' => ['required', 'array', 'min:1', 'max:50'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.response' => ['required', 'array', 'max:20'],
        ];
    }

    /** @return list<array{question_id: int, response: array<string, mixed>}> */
    public function answers(): array
    {
        return array_values(array_map(fn (array $a) => [
            'question_id' => (int) $a['question_id'],
            'response' => (array) $a['response'],
        ], (array) $this->validated('answers')));
    }
}
