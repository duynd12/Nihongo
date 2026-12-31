<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Snapshots;

use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Enums\ExerciseKind;
use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseOption;
use App\Domain\Exercise\Models\ExerciseQuestion;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * An exercise with its questions and options. The type-specific answer data is
 * flattened into each question (accepted / tokens / also_accept) so the editor form
 * stays simple; apply() stores it back as answer_spec.
 *
 * Questions are matched by their stable `uid`, so republishing updates rows in place
 * and learners' past answers stay attached to their question.
 *
 * @implements Snapshotter<Exercise>
 */
final class ExerciseSnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'lesson_id', 'grammar_point_id', 'slug', 'title_vi', 'description_vi', 'kind',
        'is_public_for_guests', 'sort_order', 'seo_title', 'seo_description',
    ];

    private const array QUESTION = [
        'uid', 'type', 'prompt_vi', 'content_ja', 'difficulty', 'grammar_point_id', 'explanation_vi',
    ];

    private const array OPTION = ['uid', 'label_ja', 'label_vi', 'is_correct', 'why_vi'];

    private const string UID = '/^[a-z0-9]{12}$/';

    public function snapshot(Model $model): array
    {
        $model->loadMissing('questions.options');

        return [
            ...SnapshotRules::only($model->only(self::FIELDS), self::FIELDS),
            'kind' => $model->kind->value,
            'is_public_for_guests' => (bool) $model->is_public_for_guests,
            'questions' => $model->questions->map(fn (ExerciseQuestion $q) => [
                ...SnapshotRules::only($q->only(self::QUESTION), self::QUESTION),
                'type' => $q->type->value,
                'accepted' => array_values((array) ($q->answer_spec['accepted'] ?? [])),
                'tokens' => array_values((array) ($q->answer_spec['tokens'] ?? [])),
                'also_accept' => array_values((array) ($q->answer_spec['also_accept'] ?? [])),
                'options' => $q->options->map(fn (ExerciseOption $o) => [
                    ...SnapshotRules::only($o->only(self::OPTION), self::OPTION),
                    'is_correct' => (bool) $o->is_correct,
                ])->values()->all(),
            ])->values()->all(),
        ];
    }

    public function rules(?Model $model, array $input): array
    {
        $furigana = SnapshotRules::furigana();
        $levelId = (int) ($input['level_id'] ?? 0);

        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'lesson_id' => ['nullable', 'integer', Rule::exists('lessons', 'id')->where('level_id', $levelId)],
            'grammar_point_id' => ['nullable', 'integer', Rule::exists('grammar_points', 'id')],
            'slug' => ['required', 'string', 'max:160', 'regex:'.SnapshotRules::SLUG, Rule::unique('exercises', 'slug')->ignore($model?->getKey())],
            'title_vi' => ['required', 'string', 'max:255'],
            'description_vi' => ['nullable', 'string', 'max:500'],
            'kind' => ['required', Rule::enum(ExerciseKind::class)],
            'is_public_for_guests' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],

            'questions' => ['present', 'array', 'max:50'],
            'questions.*' => ['array', $this->questionRule()],
            'questions.*.uid' => ['nullable', 'string', 'regex:'.self::UID, 'distinct'],
            'questions.*.type' => ['required', Rule::enum(QuestionType::class)],
            'questions.*.prompt_vi' => ['required', 'string', 'max:1000'],
            'questions.*.content_ja' => ['nullable', 'string', 'max:1000', $furigana],
            'questions.*.difficulty' => ['required', 'integer', 'min:1', 'max:5'],
            'questions.*.grammar_point_id' => ['nullable', 'integer', Rule::exists('grammar_points', 'id')],
            'questions.*.explanation_vi' => ['required', 'string', 'max:3000'],
            'questions.*.accepted' => ['present', 'array', 'max:10'],
            'questions.*.accepted.*' => ['required', 'string', 'max:255', $furigana],
            'questions.*.tokens' => ['present', 'array', 'max:15'],
            'questions.*.tokens.*' => ['required', 'string', 'max:100', $furigana],
            'questions.*.also_accept' => ['present', 'array', 'max:5'],
            'questions.*.also_accept.*' => ['required', 'string', 'max:300', $furigana],
            'questions.*.options' => ['present', 'array', 'max:8'],
            'questions.*.options.*.uid' => ['nullable', 'string', 'regex:'.self::UID],
            'questions.*.options.*.label_ja' => ['nullable', 'string', 'max:500', $furigana],
            'questions.*.options.*.label_vi' => ['nullable', 'string', 'max:500'],
            'questions.*.options.*.is_correct' => ['required', 'boolean'],
            'questions.*.options.*.why_vi' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_public_for_guests'] = (bool) $data['is_public_for_guests'];

        $questions = [];
        foreach ((array) ($validated['questions'] ?? []) as $question) {
            $mode = QuestionType::from($question['type'])->answerMode();
            $strings = fn (string $key) => array_values(array_filter(
                array_map(fn ($v) => is_string($v) ? trim($v) : '', (array) ($question[$key] ?? [])),
                fn (string $v) => $v !== '',
            ));

            $questions[] = [
                ...SnapshotRules::only($question, self::QUESTION),
                'uid' => $question['uid'] ?? self::newUid(),
                'difficulty' => (int) $question['difficulty'],
                // Keep only the answer data this type uses, so a changed type leaves nothing stale.
                'accepted' => $mode === AnswerMode::Text ? $strings('accepted') : [],
                'tokens' => $mode === AnswerMode::Order ? $strings('tokens') : [],
                'also_accept' => $mode === AnswerMode::Order ? $strings('also_accept') : [],
                'options' => $mode === AnswerMode::Choice
                    ? array_map(fn (array $option) => [
                        ...SnapshotRules::only($option, self::OPTION),
                        'uid' => $option['uid'] ?? self::newUid(),
                        'is_correct' => (bool) $option['is_correct'],
                    ], array_values((array) ($question['options'] ?? [])))
                    : [],
            ];
        }

        return [...$data, 'questions' => $questions];
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();

        $existing = $model->questions()->get()->keyBy('uid');
        $keep = [];

        foreach (array_values((array) ($snapshot['questions'] ?? [])) as $index => $row) {
            $mode = QuestionType::from($row['type'])->answerMode();

            /** @var ExerciseQuestion $question */
            $question = $existing->get($row['uid']) ?? $model->questions()->make(['uid' => $row['uid']]);
            $question->fill([
                ...SnapshotRules::only($row, self::QUESTION),
                'answer_spec' => match ($mode) {
                    AnswerMode::Text => ['accepted' => $row['accepted']],
                    AnswerMode::Order => ['tokens' => $row['tokens'], 'also_accept' => $row['also_accept']],
                    AnswerMode::Choice => null,
                },
                'sort_order' => $index,
            ])->save();

            SnapshotRules::replaceChildren($question->options(), $row['options'] ?? []);
            $keep[] = $row['uid'];
        }

        $model->questions()->whereNotIn('uid', $keep)->delete();
        $model->unsetRelations();
    }

    public function publishProblems(array $snapshot): array
    {
        $questions = (array) ($snapshot['questions'] ?? []);
        if ($questions === []) {
            return ['Bài tập chưa có câu hỏi nào.'];
        }

        $problems = [];
        foreach (array_values($questions) as $i => $question) {
            foreach (array_values((array) ($question['options'] ?? [])) as $j => $option) {
                if (! $option['is_correct'] && trim((string) $option['why_vi']) === '') {
                    $problems[] = sprintf('Câu %d, phương án %d: chưa giải thích vì sao sai.', $i + 1, $j + 1);
                }
            }
        }

        return $problems;
    }

    public function label(array $snapshot): string
    {
        return (string) ($snapshot['title_vi'] ?? '');
    }

    /** Checks that each question has the answer data its type needs. */
    private function questionRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $type = is_array($value) ? QuestionType::tryFrom((string) ($value['type'] ?? '')) : null;
            if ($type === null) {
                return; // reported by the type rule
            }

            $filled = fn (string $key) => array_filter((array) ($value[$key] ?? []), fn ($v) => is_string($v) && trim($v) !== '');

            match ($type->answerMode()) {
                AnswerMode::Choice => $this->checkOptions((array) ($value['options'] ?? []), $fail),
                AnswerMode::Text => $filled('accepted') === [] ? $fail('Cần ít nhất một đáp án được chấp nhận.') : null,
                AnswerMode::Order => count($filled('tokens')) < 2 ? $fail('Câu sắp xếp cần ít nhất 2 mảnh.') : null,
            };
        };
    }

    /** @param  array<mixed>  $options */
    private function checkOptions(array $options, Closure $fail): void
    {
        if (count($options) < 2) {
            $fail('Cần ít nhất 2 phương án.');

            return;
        }

        $correct = array_filter($options, fn ($o) => is_array($o) && filter_var($o['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN));
        if (count($correct) !== 1) {
            $fail('Cần đúng một phương án đúng.');
        }

        foreach ($options as $option) {
            if (is_array($option) && trim((string) ($option['label_ja'] ?? '')) === '' && trim((string) ($option['label_vi'] ?? '')) === '') {
                $fail('Mỗi phương án cần có chữ (tiếng Nhật hoặc tiếng Việt).');

                return;
            }
        }
    }

    private static function newUid(): string
    {
        return Str::lower(Str::random(12));
    }
}
