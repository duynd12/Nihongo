<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Models;

use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Grammar\Models\GrammarPoint;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $exercise_id
 * @property string $uid
 * @property QuestionType $type
 * @property string $prompt_vi
 * @property string|null $content_ja
 * @property int $difficulty
 * @property int|null $grammar_point_id
 * @property array<string, mixed>|null $answer_spec
 * @property string $explanation_vi
 * @property int $sort_order
 * @property-read Exercise $exercise
 * @property-read GrammarPoint|null $grammarPoint
 */
#[Guarded(['id'])]
#[Hidden(['answer_spec', 'explanation_vi'])]
class ExerciseQuestion extends Model
{
    protected function casts(): array
    {
        return ['type' => QuestionType::class, 'answer_spec' => 'array', 'difficulty' => 'integer'];
    }

    /** @return BelongsTo<Exercise, $this> */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /** @return BelongsTo<GrammarPoint, $this> */
    public function grammarPoint(): BelongsTo
    {
        return $this->belongsTo(GrammarPoint::class);
    }

    /** @return HasMany<ExerciseOption, $this> */
    public function options(): HasMany
    {
        return $this->hasMany(ExerciseOption::class)->orderBy('sort_order');
    }
}
