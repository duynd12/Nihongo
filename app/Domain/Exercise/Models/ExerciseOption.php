<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $exercise_question_id
 * @property string $uid
 * @property string|null $label_ja
 * @property string|null $label_vi
 * @property bool $is_correct
 * @property string|null $why_vi
 * @property int $sort_order
 */
#[Guarded(['id'])]
#[Hidden(['is_correct', 'why_vi'])]
class ExerciseOption extends Model
{
    protected function casts(): array
    {
        return ['is_correct' => 'boolean'];
    }
}
