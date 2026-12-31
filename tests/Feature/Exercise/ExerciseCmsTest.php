<?php

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Grading\GraderRegistry;
use App\Domain\Exercise\Grading\SentenceTokens;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Exercise\Models\QuizAnswer;
use App\Domain\Identity\Enums\Role;
use App\Domain\Shared\Furigana\FuriganaParser;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Support\Facades\Validator;
use Inertia\Testing\AssertableInertia as Assert;

function exerciseEditor(Role $role = Role::Editor): User
{
    return User::factory()->create()->assignRole($role->value);
}

function exercisePayload(Exercise $exercise, array $overrides = []): array
{
    return array_replace(ContentType::Exercise->snapshotter()->snapshot($exercise->fresh()), $overrides);
}

function cmsExercise(): Exercise
{
    return Exercise::factory()->withQuestions()->create(['level_id' => Lesson::factory()->create()->level_id]);
}

it('round-trips an exercise with every question type through a snapshot', function () {
    $exercise = cmsExercise();
    $snapshotter = ContentType::Exercise->snapshotter();
    $snapshot = $snapshotter->snapshot($exercise);

    expect($snapshot['questions'])->toHaveCount(3)
        ->and($snapshot['questions'][0]['options'])->toHaveCount(3)
        ->and($snapshot['questions'][1]['accepted'])->toBe(['{食|た}べて'])
        ->and($snapshot['questions'][2]['tokens'])->toHaveCount(4);

    $snapshotter->apply($exercise, $snapshot);
    expect($snapshotter->snapshot($exercise->fresh()))->toEqual($snapshot);
});

it('keeps question rows, and learners\' answers, when an edited exercise is republished', function () {
    $exercise = cmsExercise();
    $question = $exercise->questions()->first();
    $student = User::factory()->create();
    $attempt = $exercise->getConnection()->table('quiz_attempts')->insertGetId([
        'user_id' => $student->id, 'exercise_id' => $exercise->id, 'status' => 'submitted', 'started_at' => now(),
    ]);
    QuizAnswer::query()->create(['quiz_attempt_id' => $attempt, 'exercise_question_id' => $question->id, 'response' => ['option' => 'x'], 'is_correct' => false]);

    $payload = exercisePayload($exercise);
    $payload['questions'][0]['prompt_vi'] = 'Đề bài đã sửa';
    array_pop($payload['questions']); // remove the last question

    $editor = exerciseEditor();
    $this->actingAs($editor)->put(route('admin.content.update', ['exercise', $exercise->id]), $payload)->assertSessionHasNoErrors();
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));
    $this->actingAs(exerciseEditor(Role::Admin))->post(route('admin.revisions.publish', $revision))->assertSessionHasNoErrors();

    expect(ExerciseQuestion::query()->where('exercise_id', $exercise->id)->count())->toBe(2)
        ->and($question->fresh()->prompt_vi)->toBe('Đề bài đã sửa')
        ->and(QuizAnswer::query()->where('exercise_question_id', $question->id)->exists())->toBeTrue();
});

it('validates each question for its type', function (array $change, string $errorKey) {
    $exercise = cmsExercise();
    $payload = exercisePayload($exercise);
    $payload['questions'][$change[0]] = array_replace($payload['questions'][$change[0]], $change[1]);

    $this->actingAs(exerciseEditor())
        ->put(route('admin.content.update', ['exercise', $exercise->id]), $payload)
        ->assertSessionHasErrors($errorKey);
})->with([
    'choice without a correct option' => [[0, ['options' => [
        ['uid' => null, 'label_ja' => 'は', 'label_vi' => null, 'is_correct' => false, 'why_vi' => 'x'],
        ['uid' => null, 'label_ja' => 'を', 'label_vi' => null, 'is_correct' => false, 'why_vi' => 'x'],
    ]]], 'questions.0'],
    'choice with one option' => [[0, ['options' => [
        ['uid' => null, 'label_ja' => 'は', 'label_vi' => null, 'is_correct' => true, 'why_vi' => null],
    ]]], 'questions.0'],
    'text without accepted answers' => [[1, ['accepted' => []]], 'questions.1'],
    'order with one token' => [[2, ['tokens' => ['わたしは']]], 'questions.2'],
    'broken furigana' => [[1, ['accepted' => ['{食|た']]], 'questions.1.accepted.0'],
    'unknown type' => [[0, ['type' => 'essay']], 'questions.0.type'],
    'difficulty out of range' => [[0, ['difficulty' => 9]], 'questions.0.difficulty'],
]);

it('blocks publishing until every wrong option explains why it is wrong', function () {
    $exercise = cmsExercise();
    $payload = exercisePayload($exercise);
    $payload['questions'][0]['options'][1]['why_vi'] = null;

    $this->actingAs(exerciseEditor())->put(route('admin.content.update', ['exercise', $exercise->id]), $payload)->assertSessionHasNoErrors();
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));

    $this->actingAs(exerciseEditor(Role::Admin))
        ->post(route('admin.revisions.publish', $revision))
        ->assertSessionHasErrors('workflow');
});

it('creates a new exercise as a hidden draft and gives every question a stable id', function () {
    $level = Lesson::factory()->create()->level;
    $payload = [
        'level_id' => $level->id, 'lesson_id' => null, 'grammar_point_id' => null,
        'slug' => 'bai-tap-moi', 'title_vi' => 'Bài tập mới', 'description_vi' => null,
        'kind' => 'quiz', 'is_public_for_guests' => true, 'sort_order' => 0, 'seo_title' => null, 'seo_description' => null,
        'questions' => [[
            'uid' => null, 'type' => 'translation', 'prompt_vi' => 'Dịch sang tiếng Nhật: Tôi là sinh viên.',
            'content_ja' => null, 'difficulty' => 2, 'grammar_point_id' => null, 'explanation_vi' => 'N は N です.',
            'accepted' => ['{私|わたし}は{学生|がくせい}です'], 'tokens' => ['ignored'], 'also_accept' => [], 'options' => [],
        ]],
    ];

    $this->actingAs(exerciseEditor())->post(route('admin.content.store', 'exercise'), $payload)->assertSessionHasNoErrors();

    $exercise = Exercise::sole();
    $question = $exercise->questions()->sole();
    expect($exercise->status->value)->toBe('draft')
        ->and($question->uid)->toMatch('/^[a-z0-9]{12}$/')
        ->and($question->answer_spec)->toBe(['accepted' => ['{私|わたし}は{学生|がくせい}です']]);
    $this->get(route('exercises.show', 'bai-tap-moi'))->assertNotFound();
});

it('opens the exercise editor with its question types', function () {
    $exercise = cmsExercise();

    $this->actingAs(exerciseEditor())
        ->get(route('admin.content.edit', ['exercise', $exercise->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/content/Edit')
            ->has('options.question_types', 8)
            ->has('snapshot.questions', 3));
});

it('seeds demo exercises that pass the editor rules and grade their own answers as correct', function () {
    $this->seed(DemoContentSeeder::class);
    $snapshotter = ContentType::Exercise->snapshotter();
    $graders = app(GraderRegistry::class);
    $tokens = app(SentenceTokens::class);

    $exercises = Exercise::query()->with('questions.options')->get();
    expect($exercises)->toHaveCount(3);

    foreach ($exercises as $exercise) {
        $snapshot = $snapshotter->snapshot($exercise);
        $validator = Validator::make($snapshot, $snapshotter->rules($exercise, $snapshot));
        expect($validator->errors()->all())->toBe([], $exercise->slug)
            ->and($snapshotter->publishProblems($snapshot))->toBe([], $exercise->slug);

        foreach ($exercise->questions as $question) {
            $response = match ($question->type->answerMode()) {
                AnswerMode::Choice => ['option' => $question->options->firstWhere('is_correct', true)->uid],
                AnswerMode::Text => ['text' => app(FuriganaParser::class)->plainText($question->answer_spec['accepted'][0])],
                AnswerMode::Order => ['order' => collect($tokens->tokens($question))
                    ->map(fn (string $text) => collect($tokens->forBrowser($question))->firstWhere('text', $text)['id'])->all()],
            };
            expect($graders->grade($question, $response)->correct)->toBeTrue("{$exercise->slug} #{$question->sort_order}");
        }
    }
});
