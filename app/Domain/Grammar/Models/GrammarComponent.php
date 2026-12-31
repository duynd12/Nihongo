<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Grammar\Enums\ComponentRole;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $text_ja
 * @property string|null $romaji
 * @property ComponentRole $role
 * @property string $meaning_vi
 * @property string|null $explanation_vi
 */
#[Guarded(['id'])]
class GrammarComponent extends Model
{
    protected function casts(): array
    {
        return ['role' => ComponentRole::class];
    }
}
