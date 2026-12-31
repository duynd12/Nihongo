<?php

declare(strict_types=1);

namespace App\Http\Requests\Exercise;

use Illuminate\Foundation\Http\FormRequest;

final class SubmitAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('attempt')) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'question_id' => ['required', 'integer'],
            'response' => ['required', 'array', 'max:20'],
            'duration_ms' => ['nullable', 'integer', 'min:0', 'max:3600000'],
        ];
    }
}
