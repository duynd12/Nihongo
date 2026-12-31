<?php

declare(strict_types=1);

namespace App\Http\Requests\Srs;

use App\Domain\Srs\Enums\Rating;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GradeCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('card')) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'rating' => ['required', Rule::enum(Rating::class)],
            'review_count' => ['required', 'integer', 'min:0'],
            'duration_ms' => ['nullable', 'integer', 'min:0', 'max:3600000'],
        ];
    }

    public function rating(): Rating
    {
        return Rating::from((string) $this->validated('rating'));
    }
}
