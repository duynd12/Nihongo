<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Grammar\Enums\GrammarSectionKey;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One of the fixed teaching sections of a grammar point, written in Markdown.
 *
 * @property int $id
 * @property int $grammar_point_id
 * @property GrammarSectionKey $section_key
 * @property string $body_md
 */
#[Guarded(['id'])]
class GrammarSection extends Model
{
    protected function casts(): array
    {
        return ['section_key' => GrammarSectionKey::class];
    }

    /** @return BelongsTo<GrammarPoint, $this> */
    public function grammarPoint(): BelongsTo
    {
        return $this->belongsTo(GrammarPoint::class);
    }
}
