<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $sentence_ja Furigana markup, e.g. "{友達|ともだち}に…"
 * @property string|null $romaji
 * @property string $translation_vi
 * @property string|null $note_vi
 */
#[Guarded(['id'])]
class GrammarExample extends Model {}
