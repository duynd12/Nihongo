<?php

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Enums\GrammarRelationType;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Vocabulary\Models\Vocabulary;
use Inertia\Testing\AssertableInertia as Assert;

/*
| The most important rule of the public site: only published content whose containers
| (level, course) are published too is ever visible, on pages and in the sitemap.
*/

function publicLesson(): Lesson
{
    return Lesson::factory()->create();
}

it('shows a published grammar point', function () {
    $grammar = GrammarPoint::factory()->forLesson(publicLesson())->create(['slug' => 'mau-cong-khai']);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/grammar/Show')
            ->where('grammar.slug', 'mau-cong-khai'));
});

it('hides grammar that is not published', function (string $state) {
    $grammar = GrammarPoint::factory()->forLesson(publicLesson())->{$state}()->create();

    $this->get(route('grammar.show', $grammar->slug))->assertNotFound();
})->with(['draft', 'pendingReview', 'archived', 'scheduled']);

it('hides soft-deleted grammar', function () {
    $grammar = GrammarPoint::factory()->forLesson(publicLesson())->create();
    $grammar->delete();

    $this->get(route('grammar.show', $grammar->slug))->assertNotFound();
});

it('hides content whose level or course is not published', function (string $container) {
    $lesson = publicLesson();
    $grammar = GrammarPoint::factory()->forLesson($lesson)->create();
    $word = Vocabulary::factory()->forLesson($lesson)->create();

    $target = $container === 'level' ? $lesson->level : $lesson->level->course;
    $target->forceFill(['status' => ContentStatus::Draft])->save();

    $this->get(route('grammar.show', $grammar->slug))->assertNotFound();
    $this->get(route('vocabulary.show', $word->slug))->assertNotFound();
    $this->get(route('lessons.show', [$lesson->level->slug, $lesson->number]))->assertNotFound();
    $this->get(route('levels.show', $lesson->level->slug))->assertNotFound();
})->with(['level', 'course']);

it('lists only published grammar and vocabulary on a lesson page', function () {
    $lesson = publicLesson();
    GrammarPoint::factory()->forLesson($lesson)->create(['slug' => 'da-xuat-ban']);
    GrammarPoint::factory()->forLesson($lesson)->draft()->create(['slug' => 'ban-nhap']);
    Vocabulary::factory()->forLesson($lesson)->create(['slug' => 'tu-cong-khai']);
    Vocabulary::factory()->forLesson($lesson)->pendingReview()->create(['slug' => 'tu-cho-duyet']);

    $this->get(route('lessons.show', [$lesson->level->slug, $lesson->number]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Lesson')
            ->has('grammar', 1)
            ->where('grammar.0.slug', 'da-xuat-ban')
            ->has('vocabulary', 1)
            ->where('vocabulary.0.slug', 'tu-cong-khai'));
});

it('does not link to unpublished related grammar', function () {
    $lesson = publicLesson();
    $grammar = GrammarPoint::factory()->forLesson($lesson)->create();
    $public = GrammarPoint::factory()->forLesson($lesson)->create(['slug' => 'lien-quan']);
    $draft = GrammarPoint::factory()->forLesson($lesson)->draft()->create();
    $grammar->relatedGrammar()->attach([
        $public->id => ['type' => GrammarRelationType::Related->value],
        $draft->id => ['type' => GrammarRelationType::Contrast->value],
    ]);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->has('grammar.related', 1)
            ->where('grammar.related.0.slug', 'lien-quan')
            ->where('grammar.related.0.relation', 'related'));
});

it('does not link to an unpublished lesson from a published grammar point', function () {
    $lesson = Lesson::factory()->draft()->create();
    $grammar = GrammarPoint::factory()->forLesson($lesson)->create();

    $this->get(route('grammar.show', $grammar->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('grammar.lesson', null));
});

it('only puts public pages in the sitemap', function () {
    $lesson = publicLesson();
    $public = GrammarPoint::factory()->forLesson($lesson)->create(['slug' => 'trong-sitemap']);
    $draft = GrammarPoint::factory()->forLesson($lesson)->draft()->create(['slug' => 'khong-trong-sitemap']);
    $hiddenLevel = Level::factory()->draft()->create(['slug' => 'cap-an']);
    Vocabulary::factory()->create(['slug' => 'tu-trong-cap-an', 'level_id' => $hiddenLevel->id]);

    $response = $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $xml = $response->getContent();

    expect($xml)
        ->toContain(route('grammar.show', $public->slug))
        ->toContain(route('lessons.show', [$lesson->level->slug, $lesson->number]))
        ->not->toContain($draft->slug)
        ->not->toContain('cap-an')
        ->not->toContain('tu-trong-cap-an');
    expect(simplexml_load_string((string) $xml))->not->toBeFalse();
});

it('shows only public levels on the home page', function () {
    Level::factory()->create(['slug' => 'n5', 'code' => 'N5']);
    Level::factory()->draft()->create(['slug' => 'n4', 'code' => 'N4']);
    Level::factory()->create(['course_id' => Course::factory()->draft(), 'slug' => 'n3', 'code' => 'N3']);

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Home')
            ->has('levels', 1)
            ->where('levels.0.code', 'N5'));
});
