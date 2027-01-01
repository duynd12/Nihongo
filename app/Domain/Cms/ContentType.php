<?php

declare(strict_types=1);

namespace App\Domain\Cms;

use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Snapshots\LessonSnapshotter;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Snapshots\ExerciseSnapshotter;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Grammar\Snapshots\GrammarComparisonSnapshotter;
use App\Domain\Grammar\Snapshots\GrammarPointSnapshotter;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Kanji\Snapshots\KanjiSnapshotter;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Domain\Vocabulary\Snapshots\VocabularySnapshotter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Registry of content that goes through the editorial workflow. The value is used
 * in admin URLs and as the polymorphic type stored in content_revisions/audit_logs.
 */
enum ContentType: string
{
    case Lesson = 'lesson';
    case Grammar = 'grammar';
    case Vocabulary = 'vocabulary';
    case Comparison = 'comparison';
    case Exercise = 'exercise';
    case Kanji = 'kanji';

    /** @return class-string<Model> */
    public function modelClass(): string
    {
        return match ($this) {
            self::Lesson => Lesson::class,
            self::Grammar => GrammarPoint::class,
            self::Vocabulary => Vocabulary::class,
            self::Comparison => GrammarComparison::class,
            self::Exercise => Exercise::class,
            self::Kanji => Kanji::class,
        };
    }

    /** @return Snapshotter<Model> */
    public function snapshotter(): Snapshotter
    {
        /** @var Snapshotter<Model> $snapshotter */
        $snapshotter = app(match ($this) {
            self::Lesson => LessonSnapshotter::class,
            self::Grammar => GrammarPointSnapshotter::class,
            self::Vocabulary => VocabularySnapshotter::class,
            self::Comparison => GrammarComparisonSnapshotter::class,
            self::Exercise => ExerciseSnapshotter::class,
            self::Kanji => KanjiSnapshotter::class,
        });

        return $snapshotter;
    }

    public function label(): string
    {
        return match ($this) {
            self::Lesson => 'Bài học',
            self::Grammar => 'Ngữ pháp',
            self::Vocabulary => 'Từ vựng',
            self::Comparison => 'So sánh ngữ pháp',
            self::Exercise => 'Bài tập',
            self::Kanji => 'Kanji',
        };
    }

    /** @return Builder<Model> */
    public function query(): Builder
    {
        return $this->modelClass()::query();
    }

    public function findOrFail(int $id): Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji
    {
        /** @var Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model */
        $model = $this->query()->findOrFail($id);

        return $model;
    }

    public static function forModel(Model $model): self
    {
        foreach (self::cases() as $type) {
            if ($model instanceof ($type->modelClass())) {
                return $type;
            }
        }

        throw new \InvalidArgumentException($model::class.' is not editorial content.');
    }

    /** @return array<string, class-string<Model>> */
    public static function morphMap(): array
    {
        $map = [];
        foreach (self::cases() as $type) {
            $map[$type->value] = $type->modelClass();
        }

        return $map;
    }
}
