<?php

declare(strict_types=1);

namespace App\Domain\Media\Upload;

use App\Domain\Cms\Audit\AuditLogger;
use App\Domain\Media\Enums\MediaKind;
use App\Domain\Media\Models\MediaAsset;
use App\Models\User;
use GdImage;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Stores uploaded media safely.
 *
 * - Images are decoded and re-encoded to WebP with GD. Only pixels survive, so
 *   EXIF/GPS data, embedded scripts and polyglot payloads are dropped, and the
 *   longest side is capped so pages stay light.
 * - Audio is accepted only when its real type (read from the bytes, not the file
 *   name) is MP3, M4A/AAC or Ogg, and it is stored under an extension we choose.
 * - Files are named by the SHA-256 of the stored bytes: the same file uploaded
 *   twice is stored once and returns the existing record.
 */
final class MediaUploader
{
    public const int MAX_IMAGE_SIDE = 1600;

    public const int WEBP_QUALITY = 82;

    /** Detected MIME type => stored extension. */
    public const array AUDIO_TYPES = [
        'audio/mpeg' => 'mp3',
        'audio/mp3' => 'mp3',
        'audio/mp4' => 'm4a',
        'audio/x-m4a' => 'm4a',
        'audio/aac' => 'aac',
        'audio/ogg' => 'ogg',
        'application/ogg' => 'ogg',
    ];

    public const string DISK = 'public';

    public function __construct(private readonly AuditLogger $audit) {}

    /**
     * @param  array{alt_vi?: string|null, source?: string|null, license?: string|null}  $meta
     *
     * @throws MediaRejected when the file is not a readable image or allowed audio
     */
    public function store(UploadedFile $file, MediaKind $kind, array $meta, User $uploader): MediaAsset
    {
        [$bytes, $mime, $extension, $width, $height] = match ($kind) {
            MediaKind::Image => $this->image($file),
            MediaKind::Audio => $this->audio($file),
        };

        $checksum = hash('sha256', $bytes);

        $existing = MediaAsset::query()->where('checksum_sha256', $checksum)->first();
        if ($existing !== null) {
            return $existing;
        }

        $path = sprintf('media/%s/%s/%s.%s', $kind->value, substr($checksum, 0, 2), $checksum, $extension);
        Storage::disk(self::DISK)->put($path, $bytes);

        try {
            return $this->record($kind, $path, $mime, $bytes, $width, $height, $checksum, $meta, $uploader);
        } catch (UniqueConstraintViolationException) {
            // Someone uploaded the same bytes at the same moment: reuse their record.
            return MediaAsset::query()->where('checksum_sha256', $checksum)->firstOrFail();
        }
    }

    /** @param  array{alt_vi?: string|null, source?: string|null, license?: string|null}  $meta */
    private function record(MediaKind $kind, string $path, string $mime, string $bytes, ?int $width, ?int $height, string $checksum, array $meta, User $uploader): MediaAsset
    {
        return DB::transaction(function () use ($kind, $path, $mime, $bytes, $width, $height, $checksum, $meta, $uploader) {
            $asset = MediaAsset::query()->create([
                'kind' => $kind,
                'disk' => self::DISK,
                'path' => $path,
                'mime_type' => $mime,
                'size_bytes' => strlen($bytes),
                'width' => $width,
                'height' => $height,
                'checksum_sha256' => $checksum,
                'alt_vi' => $meta['alt_vi'] ?? null,
                'source' => $meta['source'] ?? null,
                'license' => $meta['license'] ?? null,
                'uploaded_by' => $uploader->id,
            ]);

            $this->audit->record($uploader, 'media.uploaded', $asset, [
                'kind' => $kind->value, 'size_bytes' => $asset->size_bytes, 'mime_type' => $mime,
            ], $asset->alt_vi ?? basename($path));

            return $asset;
        });
    }

    /** @return array{string, string, string, int, int} */
    private function image(UploadedFile $file): array
    {
        $raw = (string) file_get_contents($file->getRealPath());
        $info = @getimagesizefromstring($raw);
        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
            throw new MediaRejected('Ảnh phải là JPG, PNG, WebP hoặc GIF.');
        }
        if ($info[0] * $info[1] > 40_000_000) {
            throw new MediaRejected('Ảnh quá lớn (tối đa 40 megapixel).');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source instanceof GdImage) {
            throw new MediaRejected('Không đọc được ảnh.');
        }

        $image = $this->fit($source);
        ob_start();
        imagewebp($image, null, self::WEBP_QUALITY);
        $bytes = (string) ob_get_clean();

        return [$bytes, 'image/webp', 'webp', imagesx($image), imagesy($image)];
    }

    /** Scale down so the longest side is at most MAX_IMAGE_SIDE, keeping transparency. */
    private function fit(GdImage $source): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::MAX_IMAGE_SIDE / max($width, $height));

        if (! imageistruecolor($source)) {
            imagepalettetotruecolor($source);
        }
        imagealphablending($source, false);
        imagesavealpha($source, true);

        if ($scale >= 1) {
            return $source;
        }

        $scaled = imagescale($source, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)), IMG_BICUBIC);
        if (! $scaled instanceof GdImage) {
            throw new MediaRejected('Không thu nhỏ được ảnh.');
        }
        imagesavealpha($scaled, true);

        return $scaled;
    }

    /** @return array{string, string, string, null, null} */
    private function audio(UploadedFile $file): array
    {
        $bytes = (string) file_get_contents($file->getRealPath());
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);

        $extension = self::AUDIO_TYPES[$mime] ?? null;
        if ($extension === null) {
            throw new MediaRejected('Âm thanh phải là MP3, M4A/AAC hoặc OGG.');
        }

        return [$bytes, $mime === 'audio/mp3' ? 'audio/mpeg' : $mime, $extension, null, null];
    }
}
