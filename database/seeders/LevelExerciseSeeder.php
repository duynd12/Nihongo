<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Snapshots\ExerciseSnapshotter;
use App\Domain\Grammar\Models\GrammarPoint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

/**
 * Loads one level's exercises from database/content/{level}/exercises.php (format in that
 * file) under the same rules as the CMS. Question and option ids come from the slug and the
 * position, so reseeding updates the same rows. LOCAL development only, and unreviewed.
 */
abstract class LevelExerciseSeeder extends Seeder
{
    public const string LEVEL = '';

    public function run(ExerciseSnapshotter $snapshotter): void
    {
        DB::transaction(function () use ($snapshotter): void {
            $grammar = GrammarPoint::query()->pluck('id', 'slug');

            foreach (static::data() as $number => $row) {
                $lesson = Lesson::query()->where('slug', static::LEVEL."-bai-{$number}")->firstOrFail();
                $this->exercise($snapshotter, $lesson, $grammar->all(), $row);
            }
        });
    }

    /** @return array<int, array<int, mixed>> */
    public static function data(): array
    {
        return require database_path('content/'.static::LEVEL.'/exercises.php');
    }

    /**
     * @param  array<string, int>  $grammar
     * @param  array<int, mixed>  $row
     */
    private function exercise(ExerciseSnapshotter $snapshotter, Lesson $lesson, array $grammar, array $row): void
    {
        [$suffix, $main, $title, $description, $questions] = $row;
        $slug = static::LEVEL."-bai-{$lesson->number}-{$suffix}";
        $id = fn (string $key): int => $grammar[$key] ?? throw new RuntimeException("Unknown grammar [{$key}] in exercise [{$slug}].");

        $exercise = Exercise::query()->withTrashed()->firstOrNew(['slug' => $slug]);
        $data = [
            'level_id' => $lesson->level_id,
            'lesson_id' => $lesson->id,
            'grammar_point_id' => $id($main),
            'slug' => $slug,
            'title_vi' => $title,
            'description_vi' => $description,
            'kind' => $row[5] ?? 'practice',
            'is_public_for_guests' => true,
            'sort_order' => 0,
            'seo_title' => null,
            'seo_description' => null,
            'questions' => array_map(fn (array $q, int|string $i) => $this->question($slug, (int) $i, $q, $id($q[1])), $questions, array_keys($questions)),
        ];
        Validator::make($data, $snapshotter->rules($exercise->exists ? $exercise : null, $data))->validate();

        $snapshot = $snapshotter->normalize($data);
        $problems = $snapshotter->publishProblems($snapshot);
        if ($problems !== []) {
            throw new RuntimeException("[{$slug}] ".implode(' ', $problems));
        }

        $exercise->deleted_at = null;
        $snapshotter->apply($exercise, $snapshot);
        $exercise->markPublished();
        $exercise->save();
    }

    /**
     * @param  array<int, mixed>  $q
     * @return array<string, mixed>
     */
    private function question(string $slug, int $index, array $q, int $grammarId): array
    {
        [$type, , $prompt, $ja, $explanation, $answers] = $q;
        $mode = QuestionType::from($type)->answerMode();
        $options = [];

        foreach ($mode === AnswerMode::Choice ? $answers : [] as $j => [$label, $why]) {
            $japanese = preg_match('/[\p{Hiragana}\p{Katakana}\p{Han}]/u', $label) === 1;
            $options[] = [
                'uid' => substr(md5("{$slug}:q{$index}:o{$j}"), 0, 12),
                'label_ja' => $japanese ? $label : null,
                'label_vi' => $japanese ? null : $label,
                'is_correct' => $why === null,
                'why_vi' => $why,
            ];
        }

        return [
            'uid' => substr(md5("{$slug}:q{$index}"), 0, 12),
            'type' => $type,
            'prompt_vi' => $prompt,
            'content_ja' => $ja,
            'difficulty' => 2,
            'grammar_point_id' => $grammarId,
            'explanation_vi' => $explanation,
            'accepted' => $mode === AnswerMode::Text ? $answers : [],
            'tokens' => $mode === AnswerMode::Order ? $answers : [],
            'also_accept' => $mode === AnswerMode::Order ? ($q[6] ?? []) : [],
            'options' => $options,
        ];
    }
}
