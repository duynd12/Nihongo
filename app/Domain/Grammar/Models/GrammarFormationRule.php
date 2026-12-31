<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use App\Domain\Grammar\Enums\FormationInput;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property FormationInput $input_form
 * @property string $pattern
 * @property string|null $example_ja
 * @property string|null $note_vi
 */
#[Guarded(['id'])]
class GrammarFormationRule extends Model
{
    protected function casts(): array
    {
        return ['input_form' => FormationInput::class];
    }
}
