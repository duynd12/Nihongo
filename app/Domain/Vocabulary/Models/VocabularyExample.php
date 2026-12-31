<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Models;

use App\Domain\Media\Concerns\HasAudio;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $audio_asset_id
 * @property string $sentence_ja Furigana markup
 * @property string|null $romaji
 * @property string $translation_vi
 */
#[Guarded(['id'])]
class VocabularyExample extends Model
{
    use HasAudio;
}
