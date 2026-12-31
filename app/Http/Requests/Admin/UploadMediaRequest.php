<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Domain\Identity\Enums\Permission;
use App\Domain\Media\Enums\MediaKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * First line of defence for uploads (size, declared type, metadata). The real
 * content check happens in MediaUploader, which reads the bytes themselves.
 */
final class UploadMediaRequest extends FormRequest
{
    public const int MAX_IMAGE_KB = 8 * 1024;

    public const int MAX_AUDIO_KB = 5 * 1024;

    public function authorize(): bool
    {
        return $this->user()?->can(Permission::UploadMedia->value) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $image = $this->kind() === MediaKind::Image;

        return [
            'kind' => ['required', Rule::enum(MediaKind::class)],
            'file' => $image
                ? ['required', 'file', 'max:'.self::MAX_IMAGE_KB, 'mimes:jpg,jpeg,png,webp,gif']
                : ['required', 'file', 'max:'.self::MAX_AUDIO_KB, 'mimetypes:audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/aac,audio/ogg,application/ogg'],
            // Images need a description for screen readers; audio does not.
            'alt_vi' => [$image ? 'required' : 'nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['file' => 'tệp', 'alt_vi' => 'mô tả ảnh', 'source' => 'nguồn', 'license' => 'giấy phép'];
    }

    public function kind(): ?MediaKind
    {
        return MediaKind::tryFrom((string) $this->input('kind'));
    }

    /** @return array{alt_vi: string|null, source: string|null, license: string|null} */
    public function meta(): array
    {
        $text = fn (string $key) => ($value = trim((string) $this->input($key))) === '' ? null : $value;

        return ['alt_vi' => $text('alt_vi'), 'source' => $text('source'), 'license' => $text('license')];
    }
}
