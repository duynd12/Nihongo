<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

final class RejectRevisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('reject', $this->route('revision'));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['note' => ['required', 'string', 'min:5', 'max:2000']];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['note' => 'góp ý'];
    }
}
