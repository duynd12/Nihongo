<?php

declare(strict_types=1);

namespace App\Domain\Shared\Queries;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Database\Eloquent\Builder;

/**
 * The single definition of "a guest may see this". Content is public only when it is
 * published AND every container above it is published too, so unpublishing a level or
 * course hides everything inside it.
 */
final class PublicVisibility
{
    /** @param  Builder<Level>  $query */
    public static function levels(Builder $query): void
    {
        $query->published()->whereHas('course', fn (Builder $course) => $course->published());
    }

    /** @param  Builder<Lesson>  $query */
    public static function lessons(Builder $query): void
    {
        $query->published()->whereHas('level', fn (Builder $level) => self::levels($level));
    }

    /** @param  Builder<GrammarPoint>  $query */
    public static function grammar(Builder $query): void
    {
        $query->published()->whereHas('level', fn (Builder $level) => self::levels($level));
    }

    /**
     * A comparison is public only when every grammar point it compares is public too,
     * so it never links to (or describes) a draft.
     *
     * @param  Builder<GrammarComparison>  $query
     */
    public static function comparisons(Builder $query): void
    {
        $query->published()
            ->whereHas('level', fn (Builder $level) => self::levels($level))
            ->has('grammarPoints', '>=', 2)
            ->whereDoesntHave('grammarPoints', fn (Builder $point) => $point
                ->withTrashed()
                ->whereNotIn('grammar_points.id', GrammarPoint::query()
                    ->tap(fn (Builder $visible) => self::grammar($visible))
                    ->select('grammar_points.id')));
    }

    /** @param  Builder<Exercise>  $query */
    public static function exercises(Builder $query): void
    {
        $query->published()->whereHas('level', fn (Builder $level) => self::levels($level));
    }

    /** @param  Builder<Vocabulary>  $query */
    public static function vocabulary(Builder $query): void
    {
        $query->published()->whereHas('level', fn (Builder $level) => self::levels($level));
    }

    /** @param  Builder<Kanji>  $query */
    public static function kanji(Builder $query): void
    {
        $query->published()->whereHas('level', fn (Builder $level) => self::levels($level));
    }
}
