<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\QuizAnswer;
use App\Domain\Exercise\Models\QuizAttempt;
use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

function publicExercise(array $state = []): Exercise
{
    return Exercise::factory()->withQuestions()->create(['level_id' => Lesson::factory()->create()->level_id, ...$state]);
}

function choiceIds(Exercise $exercise): array
{
    $q = $exercise->questions()->with('options')->first();

    return [$q->id, $q->options->firstWhere('is_correct', true)->uid, $q->options->firstWhere('is_correct', false)->uid];
}

it('shows questions without any answer data', function () {
    $exercise = publicExercise();

    $response = $this->get(route('exercises.show', $exercise->slug))->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('public/exercise/Show')
        ->has('exercise.questions', 3)
        ->where('exercise.questions.0.mode', 'choice')
        ->has('exercise.questions.0.options', 3)
        ->missing('exercise.questions.0.options.0.is_correct')
        ->missing('exercise.questions.0.options.0.why_vi')
        ->missing('exercise.questions.0.explanation_vi')
        ->missing('exercise.questions.1.answer_spec')
        ->has('exercise.questions.2.tokens', 4));

    // Nothing that would give the answer away anywhere in the HTML.
    $html = $response->getContent();
    expect($html)->not->toContain('is_correct')
        ->not->toContain('why_vi')
        ->not->toContain('answer_spec')
        ->not->toContain('accepted')
        ->not->toContain('explanation_vi')
        ->not->toContain('also_accept');
});

it('hides draft exercises and exercises in hidden levels', function () {
    $draft = publicExercise(['status' => 'draft', 'published_at' => null]);
    $this->get(route('exercises.show', $draft->slug))->assertNotFound();
    $this->postJson(route('exercises.check', $draft->slug), ['answers' => [['question_id' => 1, 'response' => ['option' => 'x']]]])->assertNotFound();
    $this->get(route('sitemap'))->assertDontSee($draft->slug);
});

it('lets guests check answers without saving anything', function () {
    $exercise = publicExercise();
    [$questionId, $right, $wrong] = choiceIds($exercise);

    $this->postJson(route('exercises.check', $exercise->slug), ['answers' => [['question_id' => $questionId, 'response' => ['option' => $wrong]]]])
        ->assertOk()
        ->assertJsonPath("results.{$questionId}.correct", false)
        ->assertJsonPath("results.{$questionId}.answer.correct_option", $right);

    expect(QuizAttempt::count())->toBe(0);
});

it('rejects answers to questions from another exercise', function () {
    $exercise = publicExercise();
    [$otherQuestion] = choiceIds(publicExercise());

    $this->postJson(route('exercises.check', $exercise->slug), ['answers' => [['question_id' => $otherQuestion, 'response' => ['option' => 'x']]]])
        ->assertUnprocessable();
});

it('asks guests to sign in for members-only exercises', function () {
    $exercise = publicExercise(['is_public_for_guests' => false]);
    [$questionId, $right] = choiceIds($exercise);
    $payload = ['answers' => [['question_id' => $questionId, 'response' => ['option' => $right]]]];

    $this->postJson(route('exercises.check', $exercise->slug), $payload)->assertUnauthorized();
    $this->actingAs(User::factory()->create()->assignRole(Role::Student->value))
        ->postJson(route('exercises.check', $exercise->slug), $payload)->assertOk();
});

it('saves a practice attempt, counts only the first answer, and scores it', function () {
    $exercise = publicExercise();
    [$questionId, $right, $wrong] = choiceIds($exercise);
    $student = User::factory()->create()->assignRole(Role::Student->value);

    $attemptId = $this->actingAs($student)->postJson(route('exercises.attempts.start', $exercise->slug))
        ->assertCreated()->json('attempt.id');

    $this->postJson(route('attempts.answer', $attemptId), ['question_id' => $questionId, 'response' => ['option' => $wrong]])
        ->assertOk()->assertJsonPath('result.correct', false);
    $this->postJson(route('attempts.answer', $attemptId), ['question_id' => $questionId, 'response' => ['option' => $right]])
        ->assertUnprocessable();

    $conjugation = $exercise->questions()->skip(1)->first();
    $this->postJson(route('attempts.answer', $attemptId), ['question_id' => $conjugation->id, 'response' => ['text' => 'たべて'], 'duration_ms' => 4200])
        ->assertJsonPath('result.correct', true);

    $this->postJson(route('attempts.finish', $attemptId))
        ->assertOk()->assertJsonPath('score', 1)->assertJsonPath('max_score', 3);

    $attempt = QuizAttempt::sole();
    expect($attempt->status->value)->toBe('submitted')
        ->and(QuizAnswer::count())->toBe(2)
        ->and(QuizAnswer::query()->where('exercise_question_id', $conjugation->id)->value('duration_ms'))->toBe(4200);

    $this->postJson(route('attempts.answer', $attemptId), ['question_id' => $conjugation->id, 'response' => ['text' => 'x']])
        ->assertUnprocessable();
    $this->get(route('exercises.show', $exercise->slug))
        ->assertInertia(fn (Assert $page) => $page->where('last_attempt.score', 1)->where('saves_progress', true));
});

it('keeps quiz results hidden until the attempt is finished', function () {
    $exercise = publicExercise(['kind' => 'quiz']);
    [$questionId, $right] = choiceIds($exercise);
    $student = User::factory()->create()->assignRole(Role::Student->value);

    $attemptId = $this->actingAs($student)->postJson(route('exercises.attempts.start', $exercise->slug))->json('attempt.id');
    $this->postJson(route('attempts.answer', $attemptId), ['question_id' => $questionId, 'response' => ['option' => $right]])
        ->assertOk()->assertExactJson(['result' => ['saved' => true]]);

    $this->postJson(route('attempts.finish', $attemptId))
        ->assertJsonPath('score', 1)
        ->assertJsonPath("results.{$questionId}.correct", true)
        ->assertJsonPath("results.{$questionId}.answer.correct_option", $right);
});

it('keeps attempts private to their owner', function () {
    $exercise = publicExercise();
    [$questionId, $right] = choiceIds($exercise);
    $owner = User::factory()->create()->assignRole(Role::Student->value);
    $attemptId = $this->actingAs($owner)->postJson(route('exercises.attempts.start', $exercise->slug))->json('attempt.id');

    $intruder = User::factory()->create()->assignRole(Role::Student->value);
    $this->actingAs($intruder)
        ->postJson(route('attempts.answer', $attemptId), ['question_id' => $questionId, 'response' => ['option' => $right]])
        ->assertForbidden();
    $this->postJson(route('attempts.finish', $attemptId))->assertForbidden();

    auth()->logout();
    $this->postJson(route('exercises.attempts.start', $exercise->slug))->assertUnauthorized();
});

it('lists the exercise on its lesson page and in the sitemap', function () {
    $lesson = Lesson::factory()->create();
    $exercise = Exercise::factory()->withQuestions()->create(['level_id' => $lesson->level_id, 'lesson_id' => $lesson->id]);

    $this->get(route('lessons.show', [$lesson->level->slug, $lesson->number]))
        ->assertInertia(fn (Assert $page) => $page->where('exercises.0.slug', $exercise->slug)->where('exercises.0.questions_count', 3));
    $this->get(route('sitemap'))->assertSee(route('exercises.show', $exercise->slug), false);
});

it('does not always show the correct option first', function () {
    $this->seed(DemoContentSeeder::class);
    $positions = [];

    foreach (Exercise::query()->with('questions.options')->get() as $exercise) {
        $page = $this->get(route('exercises.show', $exercise->slug))->viewData('page')['props']['exercise'];
        foreach ($exercise->questions as $i => $question) {
            if ($question->type->answerMode()->value !== 'choice' || $question->type->value === 'error_identification') {
                continue;
            }
            $shown = array_column($page['questions'][$i]['options'], 'uid');
            $positions[] = array_search($question->options->firstWhere('is_correct', true)->uid, $shown, true);
        }
    }

    // Every demo choice question lists the correct option first in the editor.
    expect(count($positions))->toBeGreaterThan(4)
        ->and(array_unique($positions))->not->toBe([0]);
});

it('keeps the sentence order of error identification options', function () {
    $this->seed(DemoContentSeeder::class);
    $exercise = Exercise::query()->where('slug', 'n5-bai-1-cau-danh-tu')->with('questions.options')->sole();
    $question = $exercise->questions->first(fn ($q) => $q->type->value === 'error_identification');
    $index = $exercise->questions->search($question);

    $page = $this->get(route('exercises.show', $exercise->slug))->viewData('page')['props']['exercise'];
    expect(array_column($page['questions'][$index]['options'], 'uid'))->toBe($question->options->pluck('uid')->all());
});
