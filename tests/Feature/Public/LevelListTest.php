<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Kanji\Models\Kanji;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->n5 = Level::factory()->create(['code' => 'N5', 'slug' => 'n5', 'sort_order' => 1]);
    $this->n4 = Level::factory()->for($this->n5->course)->create(['code' => 'N4', 'slug' => 'n4', 'sort_order' => 2]);
});

it('opens each list on the first level and switches with ?level', function (string $route) {
    $this->get(route($route))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('level.slug', 'n5')
        ->where('levels.0.url', route($route))
        ->where('levels.1.url', route($route, ['level' => 'n4'])));

    $this->get(route($route, ['level' => 'n4']))->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('level.slug', 'n4'));
})->with(['grammar.index', 'vocabulary.index', 'kanji.index']);

it('gives 404 for an unknown or unpublished level', function (string $route) {
    Level::factory()->draft()->for($this->n5->course)->create(['code' => 'N3', 'slug' => 'n3', 'sort_order' => 3]);

    $this->get(route($route, ['level' => 'n9']))->assertNotFound();
    $this->get(route($route, ['level' => 'n3']))->assertNotFound();
})->with(['grammar.index', 'vocabulary.index', 'kanji.index']);

it('keeps the kanji of each level, and its neighbours, apart', function () {
    $last = Kanji::factory()->for($this->n5)->create(['character' => '何', 'sort_order' => 9]);
    Kanji::factory()->for($this->n4)->create(['character' => '朝', 'sort_order' => 1]);

    $this->get(route('kanji.index', ['level' => 'n4']))->assertInertia(fn (Assert $page) => $page
        ->where('total', 1)
        ->where('groups.0.kanji.0.character', '朝'));
    $this->get(route('kanji.show', $last->slug))->assertInertia(fn (Assert $page) => $page->where('next', null));
});

it('links the last lesson of a level to the first of the next', function () {
    Lesson::factory()->for($this->n5)->create(['number' => 25]);
    Lesson::factory()->for($this->n4)->create(['number' => 26]);

    $this->get(route('lessons.show', ['n5', 25]))->assertInertia(fn (Assert $page) => $page
        ->where('next.number', 26)->where('next.level_code', 'N4'));
    $this->get(route('lessons.show', ['n4', 26]))->assertInertia(fn (Assert $page) => $page
        ->where('previous.number', 25)->where('previous.level_code', 'N5'));
});

it('puts the lists of later levels in the sitemap', function () {
    $this->get(route('sitemap'))->assertOk()
        ->assertSee(route('grammar.index', ['level' => 'n4']))
        ->assertDontSee(route('grammar.index', ['level' => 'n5']));
});
