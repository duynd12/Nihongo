<?php

declare(strict_types=1);

namespace App\Domain\Kanji\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * An example word showing how a kanji is read.
 *
 * @property int $id
 * @property int $kanji_id
 * @property string $word_ja with furigana markup
 * @property string|null $romaji
 * @property string $meaning_vi
 * @property int $sort_order
 */
#[Guarded(['id'])]
class KanjiWord extends Model {}
