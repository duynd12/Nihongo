<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Domain\Cms\ContentType;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Foundation\Http\FormRequest;

/** Validates a whole content snapshot from the admin editor. */
final class SaveContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->content();

        return $model === null
            ? (bool) $this->user()?->can('create', $this->contentType()->modelClass())
            : (bool) $this->user()?->can('update', $model);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...$this->contentType()->snapshotter()->rules($this->content(), $this->all()),
            'change_summary' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** @return array<string, mixed> */
    public function snapshot(): array
    {
        return $this->contentType()->snapshotter()->normalize($this->safe()->except('change_summary'));
    }

    public function changeSummary(): ?string
    {
        $summary = $this->validated('change_summary');

        return is_string($summary) && trim($summary) !== '' ? trim($summary) : null;
    }

    public function contentType(): ContentType
    {
        $type = $this->route('type');

        return $type instanceof ContentType ? $type : ContentType::from((string) $type);
    }

    public function content(): Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji|null
    {
        $id = $this->route('id');

        return $id === null ? null : $this->contentType()->findOrFail((int) $id);
    }
}
