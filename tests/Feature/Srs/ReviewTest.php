<?php

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Identity\Enums\Role;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Models\VocabularyReview;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

function srsStudent(): User
{
    return User::factory()->create()->assignRole(Role::Student->value);
}

/** @return array{0: Lesson, 1: list<Vocabulary>} */
function srsLesson(int $words = 3): array
{
    $lesson = Lesson::factory()->create();
    $list = [];
    foreach (range(1, $words) as $i) {
        $list[] = Vocabulary::factory()->forLesson($lesson)->create(['sort_order' => $i, 'hiragana' => "ことば{$i}", 'meaning_vi' => "nghĩa {$i}"]);
    }

    return [$lesson, $list];
}

function addLesson(Lesson $lesson)
{
    return test()->postJson(route('review.add-lesson', [$lesson->level->slug, $lesson->number]));
}

function gradeCard(array $card, string $rating)
{
    return test()->postJson(route('review.grade', $card['id']), ['rating' => $rating, 'review_count' => $card['review_count']]);
}

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-03-10 03:00:00', 'UTC'));
});

it('adds a lesson as two cards per word, once', function () {
    [$lesson] = srsLesson(3);
    $this->actingAs($student = srsStudent());

    addLesson($lesson)->assertOk()->assertJson(['added' => 3, 'in_deck' => 3, 'total' => 3]);
    addLesson($lesson)->assertOk()->assertJson(['added' => 0, 'in_deck' => 3]);

    expect(VocabularyCard::where('user_id', $student->id)->count())->toBe(6);
});

it('does not add drafts or words of hidden lessons', function () {
    [$lesson, $words] = srsLesson(2);
    $words[1]->forceFill(['status' => ContentStatus::Draft])->save();
    $this->actingAs(srsStudent());

    addLesson($lesson)->assertJson(['added' => 1, 'total' => 1]);
    $this->postJson(route('review.add-word', $words[1]->slug))->assertNotFound();

    $lesson->forceFill(['status' => ContentStatus::Draft])->save();
    addLesson($lesson)->assertNotFound();
});

it('requires a learner account', function () {
    [$lesson] = srsLesson(1);

    addLesson($lesson)->assertUnauthorized();
    $this->get(route('review.index'))->assertRedirect(route('login'));
});

it('shows new cards in lesson order, recognition before recall', function () {
    [$lesson, $words] = srsLesson(2);
    $this->actingAs(srsStudent());
    addLesson($lesson);

    $this->get(route('review.index'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('learner/Review')
        ->where('card.word.slug', $words[0]->slug)
        ->where('card.direction', 'ja_vi')
        ->where('counts.new', 2)
        ->where('card.ratings.0.interval', '1 phút')
        ->where('card.ratings.2.interval', '10 phút')
        ->where('card.ratings.3.interval', '4 ngày')
        ->where('seo.robots', 'noindex,nofollow'));
});

it('grades a card, logs the review and moves to the next card', function () {
    [$lesson, $words] = srsLesson(2);
    $this->actingAs($student = srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];

    $next = gradeCard($card, 'easy')->assertOk()->json();

    $graded = VocabularyCard::find($card['id']);
    expect($graded->state)->toBe(CardState::Review)
        ->and($graded->interval_days)->toBe(4)
        ->and($graded->review_count)->toBe(1)
        ->and($graded->success_count)->toBe(1)
        ->and($next['card']['word']['slug'])->toBe($words[1]->slug)
        ->and(VocabularyReview::where('user_id', $student->id)->sole())
        ->rating->value->toBe('easy')
        ->state_before->toBe(CardState::New)
        ->new_interval_days->toBe(4);
});

it('introduces the recall card only after the recognition card graduates', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];

    // Good: still learning (10 minutes). The recall card is not offered yet.
    $after = gradeCard($card, 'good')->json();
    expect($after['counts']['new'])->toBe(0)
        // Within the learn-ahead window the learning card comes back rather than stalling.
        ->and($after['card']['id'])->toBe($card['id']);

    // Graduates (due tomorrow). The recall card waits for the next study day too.
    $after = gradeCard($after['card'], 'good')->json();
    expect($after['card'])->toBeNull();

    // Next day the recognition card is due; reviewing it buries the recall card again.
    $this->travelTo(CarbonImmutable::parse('2026-03-10 21:00:00', 'UTC'));
    $tomorrow = $this->get(route('review.index'))->viewData('page')['props'];
    expect($tomorrow['card']['id'])->toBe($card['id'])
        ->and($tomorrow['counts']['new'])->toBe(1);
    expect(gradeCard($tomorrow['card'], 'good')->json('card'))->toBeNull();

    // The day after, the recognition card is not due (interval ≥ 2) and the recall card appears.
    $this->travelTo(CarbonImmutable::parse('2026-03-11 21:00:00', 'UTC'));
    $recall = $this->get(route('review.index'))->viewData('page')['props']['card'];
    expect($recall['direction'])->toBe('vi_ja')
        ->and($recall['asks_for_japanese'])->toBeTrue();
});

it('rejects a second grade of the same showing (double click or second tab)', function () {
    [$lesson] = srsLesson(2);
    $this->actingAs($student = srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];

    gradeCard($card, 'good')->assertOk();
    gradeCard($card, 'again')->assertStatus(409)->assertJsonStructure(['message', 'card', 'counts']);

    expect(VocabularyReview::where('user_id', $student->id)->count())->toBe(1)
        ->and(VocabularyCard::find($card['id'])->fail_count)->toBe(0);
});

it('refuses to grade a review card before it is due', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];
    gradeCard($card, 'easy')->assertOk();

    gradeCard(['id' => $card['id'], 'review_count' => 1], 'easy')->assertStatus(422);
    expect(VocabularyCard::find($card['id'])->interval_days)->toBe(4);
});

it('brings review cards back when due, counting a lapse on Again', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];
    gradeCard($card, 'easy');

    // Due at 04:00 local four study days later.
    $this->travelTo(CarbonImmutable::parse('2026-03-13 20:59:00', 'UTC'));
    expect($this->get(route('review.index'))->viewData('page')['props']['card']['id'] ?? null)->not->toBe($card['id']);

    $this->travelTo(CarbonImmutable::parse('2026-03-13 21:00:00', 'UTC'));
    $due = $this->get(route('review.index'))->viewData('page')['props'];
    expect($due['card']['id'])->toBe($card['id'])
        ->and($due['counts']['review'])->toBe(1);

    gradeCard($due['card'], 'again')->assertOk();
    $lapsed = VocabularyCard::find($card['id']);
    expect($lapsed->state)->toBe(CardState::Relearning)
        ->and($lapsed->lapses)->toBe(1)
        ->and($lapsed->fail_count)->toBe(1)
        ->and($lapsed->ease_permille)->toBe(2300);
});

it('limits new cards per study day and resets the limit at 04:00 local', function () {
    config(['srs.new_cards_per_day' => 2]);
    [$lesson] = srsLesson(4);
    $this->actingAs(srsStudent());
    addLesson($lesson);

    foreach (range(1, 2) as $_) {
        $card = $this->get(route('review.index'))->viewData('page')['props']['card'];
        gradeCard($card, 'easy')->assertOk();
    }

    $props = $this->get(route('review.index'))->viewData('page')['props'];
    expect($props['card'])->toBeNull()->and($props['counts']['total'])->toBe(0);

    // 03:59 local next day: still the same study day. 04:00: two more.
    $this->travelTo(CarbonImmutable::parse('2026-03-10 20:59:00', 'UTC'));
    expect($this->get(route('review.index'))->viewData('page')['props']['counts']['new'])->toBe(0);
    $this->travelTo(CarbonImmutable::parse('2026-03-10 21:00:00', 'UTC'));
    expect($this->get(route('review.index'))->viewData('page')['props']['counts']['new'])->toBe(2);
});

it('pauses cards whose word is unpublished', function () {
    [$lesson, $words] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);

    $words[0]->forceFill(['status' => ContentStatus::Archived])->save();

    expect($this->get(route('review.index'))->viewData('page')['props']['card'])->toBeNull();
});

it('keeps each learner\'s cards private', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];

    $this->actingAs(User::factory()->create()->assignRole(Role::Admin->value));
    gradeCard($card, 'good')->assertForbidden();
    expect($this->get(route('review.index'))->viewData('page')['props']['card'])->toBeNull();
});

it('validates the rating', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];

    gradeCard($card, 'perfect')->assertUnprocessable()->assertJsonValidationErrors('rating');
});

it('tells lesson and word pages what is already in the deck', function () {
    [$lesson, $words] = srsLesson(2);
    $student = srsStudent();
    $lessonUrl = route('lessons.show', [$lesson->level->slug, $lesson->number]);

    $this->get($lessonUrl)->assertInertia(fn (Assert $page) => $page
        ->where('review', null)
        ->where('practice_url', route('vocabulary.practice', [$lesson->level->slug, $lesson->number])));

    $this->actingAs($student)->postJson(route('review.add-word', $words[0]->slug))->assertJson(['added' => 1]);

    $this->get($lessonUrl)->assertInertia(fn (Assert $page) => $page
        ->where('review.in_deck', 1)
        ->where('review.total', 2));
    $this->get(route('vocabulary.show', $words[0]->slug))->assertInertia(fn (Assert $page) => $page->where('review.in_deck', true));
    $this->get(route('vocabulary.show', $words[1]->slug))->assertInertia(fn (Assert $page) => $page->where('review.in_deck', false));
});

it('makes the review log append-only', function () {
    [$lesson] = srsLesson(1);
    $this->actingAs(srsStudent());
    addLesson($lesson);
    $card = $this->get(route('review.index'))->viewData('page')['props']['card'];
    gradeCard($card, 'good');

    VocabularyReview::first()->update(['rating' => 'easy']);
})->throws(LogicException::class);
