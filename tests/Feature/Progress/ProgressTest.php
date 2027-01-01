<?php

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Identity\Enums\Role;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

function learner(): User
{
    return User::factory()->create()->assignRole(Role::Student->value);
}

/** Answers the first (choice) question of a fresh attempt, right or wrong. */
function answerFirst(Exercise $exercise, bool $correct): void
{
    $question = $exercise->questions()->with('options')->first();
    $option = $question->options->firstWhere('is_correct', $correct)->uid;
    $attemptId = test()->postJson(route('exercises.attempts.start', $exercise->slug))->json('attempt.id');
    test()->postJson(route('attempts.answer', $attemptId), ['question_id' => $question->id, 'response' => ['option' => $option]])->assertOk();
}

beforeEach(function () {
    // 10:00 in Vietnam.
    $this->travelTo(CarbonImmutable::parse('2026-03-10 03:00:00', 'UTC'));
});

it('records lessons opened and finished, and suggests where to continue', function () {
    $first = Lesson::factory()->create(['number' => 1]);
    $second = Lesson::factory()->create(['number' => 2, 'level_id' => $first->level_id]);
    $url = fn (Lesson $l) => route('lessons.show', [$l->level->slug, $l->number]);
    $this->actingAs($student = learner());

    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->component('Dashboard')
        ->where('continue_lesson.number', 1)->where('continue_lesson.status', 'start')
        ->where('streak.current', 0));

    $this->get($url($first))->assertInertia(fn (Assert $page) => $page->where('progress.completed', false));
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page->where('continue_lesson.status', 'in_progress'));

    $complete = route('lessons.complete', [$first->level->slug, 1]);
    $this->postJson($complete, ['completed' => true])->assertOk();
    $this->postJson($complete, ['completed' => true])->assertOk();
    $this->get($url($first))->assertInertia(fn (Assert $page) => $page->where('progress.completed', true));

    expect(DB::table('daily_activity')->where('user_id', $student->id)->value('lessons_completed'))->toBe(1);
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->where('continue_lesson.number', 2)->where('continue_lesson.status', 'next')
        ->where('streak.current', 1)->where('streak.active_today', true));

    $this->postJson($complete, ['completed' => false])->assertOk();
    $this->get(route('progress.index'))->assertInertia(fn (Assert $page) => $page
        ->component('learner/Progress')
        ->where('lessons.0.status', 'in_progress')
        ->where('lessons.1.status', 'not_started'));
});

it('finds weak grammar topics from exercise answers', function () {
    $grammar = GrammarPoint::factory()->withAllSections()->create();
    $exercise = Exercise::factory()->withQuestions()->create(['level_id' => $grammar->level_id, 'grammar_point_id' => $grammar->id]);
    $this->actingAs(learner());

    $this->get(route('grammar.show', $grammar->slug))->assertOk();
    answerFirst($exercise, false);
    answerFirst($exercise, true);
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page->where('weak_topics', []));

    answerFirst($exercise, false);
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->where('weak_topics.0.meaning_vi', $grammar->meaning_vi)
        ->where('weak_topics.0.accuracy', 33)
        ->where('weak_topics.0.views', 1)
        ->where('today.answers', 3)
        ->where('today.grammar_views', 1));

    // Once the grammar point is unpublished it leaves the list.
    $grammar->forceFill(['status' => ContentStatus::Draft])->save();
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page->where('weak_topics', []));
});

it('counts reviews on the study day, which starts at 04:00 local time', function () {
    $lesson = Lesson::factory()->create();
    Vocabulary::factory()->forLesson($lesson)->create();
    $this->actingAs($student = learner());
    $this->postJson(route('review.add-lesson', [$lesson->level->slug, $lesson->number]));

    // 03:30 on the 11th in Vietnam still belongs to the 10th.
    $this->travelTo(CarbonImmutable::parse('2026-03-10 20:30:00', 'UTC'));
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];
    $this->postJson(route('review.grade', $card['id']), ['rating' => 'good', 'review_count' => $card['review_count']])->assertOk();

    expect(DB::table('daily_activity')->where('user_id', $student->id)->pluck('reviews', 'activity_date')->all())
        ->toBe(['2026-03-10' => 1]);

    // Next evening: yesterday counts, today not yet.
    $this->travelTo(CarbonImmutable::parse('2026-03-11 12:00:00', 'UTC'));
    $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->where('streak.current', 1)->where('streak.active_today', false)
        ->where('week.6.today', true)->where('week.5.total', 1));
});

it('removes a word from review and brings it back with its progress', function () {
    $lesson = Lesson::factory()->create();
    $word = Vocabulary::factory()->forLesson($lesson)->create();
    $this->actingAs($student = learner());
    $this->postJson(route('review.add-word', $word->slug));
    VocabularyCard::query()->update(['success_count' => 3]);

    $this->deleteJson(route('review.remove-word', $word->slug))
        ->assertOk()->assertJson(['in_deck' => 0, 'card' => null]);
    $this->get(route('review.index'))->assertInertia(fn (Assert $page) => $page->where('card', null)->where('deck.words', 0));

    $this->postJson(route('review.add-word', $word->slug))->assertJson(['added' => 1, 'in_deck' => 1]);
    expect(VocabularyCard::where('user_id', $student->id)->count())->toBe(2)
        ->and(VocabularyCard::where('user_id', $student->id)->value('success_count'))->toBe(3);
});

it('cannot grade a removed card', function () {
    $lesson = Lesson::factory()->create();
    $word = Vocabulary::factory()->forLesson($lesson)->create();
    $this->actingAs(learner());
    $this->postJson(route('review.add-word', $word->slug));
    $card = VocabularyCard::query()->where('direction', 'ja_vi')->first();
    $this->deleteJson(route('review.remove-word', $word->slug));

    $this->postJson(route('review.grade', $card->id), ['rating' => 'good', 'review_count' => 0])->assertUnprocessable();
});

it('keeps progress private and learner-only', function () {
    $lesson = Lesson::factory()->create();
    $this->actingAs($other = learner());
    $this->get(route('lessons.show', [$lesson->level->slug, $lesson->number]));
    $this->postJson(route('lessons.complete', [$lesson->level->slug, $lesson->number]), ['completed' => true]);

    $this->actingAs(learner());
    $this->get(route('progress.index'))->assertInertia(fn (Assert $page) => $page
        ->where('lessons.0.status', 'not_started')->where('streak.longest', 0));

    $lesson->forceFill(['status' => ContentStatus::Draft])->save();
    $this->postJson(route('lessons.complete', [$lesson->level->slug, $lesson->number]), ['completed' => true])->assertNotFound();

    auth()->logout();
    $this->get(route('progress.index'))->assertRedirect(route('login'));
    $this->postJson(route('lessons.complete', [$lesson->level->slug, $lesson->number]), ['completed' => true])->assertUnauthorized();

    // Guests reading pages leave no trace.
    $this->get(route('lessons.show', [Lesson::factory()->create()->level->slug, 1]));
    expect(DB::table('user_lesson_progress')->count())->toBe(1);
});
