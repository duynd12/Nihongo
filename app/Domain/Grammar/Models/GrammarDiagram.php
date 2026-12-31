<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Grammar\Enums\DiagramType;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An interactive diagram of a grammar point. Published together with its grammar point.
 * The definition is validated by DiagramValidator before it is saved and again before
 * it is rendered.
 *
 * @property int $id
 * @property int $grammar_point_id
 * @property DiagramType $type
 * @property int $schema_version
 * @property string $title_vi
 * @property string|null $caption_vi
 * @property array<string, mixed> $definition
 * @property int $sort_order
 */
#[Guarded(['id'])]
class GrammarDiagram extends Model
{
    protected function casts(): array
    {
        return ['type' => DiagramType::class, 'definition' => 'array'];
    }

    /** @return BelongsTo<GrammarPoint, $this> */
    public function grammarPoint(): BelongsTo
    {
        return $this->belongsTo(GrammarPoint::class);
    }
}
