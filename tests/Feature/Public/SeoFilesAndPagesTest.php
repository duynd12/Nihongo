<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarDiagram;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Vocabulary\Models\Vocabulary;
use Database\Seeders\DemoContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

it('blocks all crawling outside production', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee("Disallow: /\n", false)
        ->assertDontSee('Sitemap:');
});

it('allows crawling of public pages in production and points to the sitemap', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.route('sitemap'))
        ->assertDontSee("Disallow: /\n", false);
});

it('paginates vocabulary and returns 404 past the last page', function () {
    $lesson = Lesson::factory()->create();
    Vocabulary::factory()->count(61)->forLesson($lesson)->create();

    $this->get(route('vocabulary.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('data', 60)
            ->where('meta.last_page', 2)
            ->where('seo.canonical', route('vocabulary.index')));

    $this->get(route('vocabulary.index', ['page' => 2]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('data', 1)
            ->where('seo.canonical', route('vocabulary.index', ['page' => 2])));

    $this->get(route('vocabulary.index', ['page' => 3]))->assertNotFound();
});

it('rejects malformed lesson numbers and slugs at the router', function (string $url) {
    $this->get($url)->assertNotFound();
})->with(['/jlpt/n5/bai-0', '/jlpt/n5/bai-abc', '/ngu-phap/Khong_Hop_Le', '/tu-vung/%3Cscript%3E']);

it('renders every public page with the local demo content', function () {
    $this->seed(DemoContentSeeder::class);

    $pages = [
        [route('home'), 'public/Home'],
        [route('courses.show', 'tieng-nhat-so-cap'), 'public/Course'],
        [route('levels.show', 'n5'), 'public/Level'],
        [route('lessons.show', ['n5', 1]), 'public/Lesson'],
        [route('lessons.show', ['n5', 24]), 'public/Lesson'],
        [route('grammar.index'), 'public/grammar/Index'],
        [route('grammar.show', 'vte-agemasu'), 'public/grammar/Show'],
        [route('grammar.show', 'n1-wa-n2-desu'), 'public/grammar/Show'],
        [route('vocabulary.index'), 'public/vocabulary/Index'],
        [route('vocabulary.show', 'okurimasu'), 'public/vocabulary/Show'],
    ];

    foreach ($pages as [$url, $component]) {
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component)->has('seo.title'));
    }
});

it('seeds demo grammar that has every required teaching section and is marked unreviewed', function () {
    $this->seed(DemoContentSeeder::class);
    $this->seed(DemoContentSeeder::class); // idempotent

    $grammar = GrammarPoint::with('sections')->get();

    expect($grammar)->toHaveCount(6)
        ->and(GrammarDiagram::count())->toBe(7)
        ->and(GrammarComparison::count())->toBe(1);
    foreach ($grammar as $point) {
        expect($point->missingRequiredSections())->toBe([])
            ->and($point->editorial_reviewed_at)->toBeNull();
    }
});
