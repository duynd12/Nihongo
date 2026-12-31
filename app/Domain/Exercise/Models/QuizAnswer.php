<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $quiz_attempt_id
 * @property int $exercise_question_id
 * @property array<string, mixed> $response
 * @property bool $is_correct
 * @property int|null $duration_ms
 * @property-read ExerciseQuestion $question
 */
#[Guarded(['id'])]
class QuizAnswer extends Model
{
    protected function casts(): array
    {
        return ['response' => 'array', 'is_correct' => 'boolean', 'duration_ms' => 'integer'];
    }

    /** @return BelongsTo<ExerciseQuestion, $this> */
    public function question(): BelongsTo
    {
        return $this->belongsTo(ExerciseQuestion::class, 'exercise_question_id');
    }
}
