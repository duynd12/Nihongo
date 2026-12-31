<?php

declare(strict_types=1);

namespace App\Domain\Media\Models;

use App\Domain\Media\Enums\MediaKind;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * An uploaded image or audio file. Files are content-addressed (path from the
 * SHA-256 of the stored bytes), so they never change once written.
 *
 * @property int $id
 * @property MediaKind $kind
 * @property string $disk
 * @property string $path
 * @property string $mime_type
 * @property int $size_bytes
 * @property int|null $width
 * @property int|null $height
 * @property int|null $duration_ms
 * @property string $checksum_sha256
 * @property string|null $alt_vi
 * @property string|null $source
 * @property string|null $license
 * @property int|null $uploaded_by
 * @property CarbonInterface $created_at
 */
class MediaAsset extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'kind' => MediaKind::class,
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'duration_ms' => 'integer',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /** @return array{id: int, kind: string, url: string, alt_vi: string|null, mime_type: string, width: int|null, height: int|null} */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind->value,
            'url' => $this->url(),
            'alt_vi' => $this->alt_vi,
            'mime_type' => $this->mime_type,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
