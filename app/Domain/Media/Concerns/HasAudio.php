<?php

declare(strict_types=1);

namespace App\Domain\Media\Concerns;

use App\Domain\Media\Models\MediaAsset;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** For models with an optional audio_asset_id (words and example sentences). */
trait HasAudio
{
    /** @return BelongsTo<MediaAsset, $this> */
    public function audio(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'audio_asset_id');
    }

    /**
     * The audio for public pages, or null when none is attached or it was not loaded.
     *
     * @return array<string, mixed>|null
     */
    public function publicAudio(): ?array
    {
        return $this->relationLoaded('audio') ? $this->audio?->toPublicArray() : null;
    }
}
