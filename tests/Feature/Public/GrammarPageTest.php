<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarPoint;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

it('renders sections in the fixed teaching order, whatever order they were written in', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    foreach ([GrammarSectionKey::Mistakes, GrammarSectionKey::Meaning, GrammarSectionKey::Usage] as $key) {
        $grammar->sections()->create(['section_key' => $key, 'body_md' => "Mục {$key->value}"]);
    }

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->has('grammar.sections', 3)
            ->where('grammar.sections.0.key', 'meaning')
            ->where('grammar.sections.0.position', 1)
            ->where('grammar.sections.0.heading', GrammarSectionKey::Meaning->heading())
            ->where('grammar.sections.1.key', 'usage')
            ->where('grammar.sections.2.key', 'mistakes'));
});

it('shows a section that only has structured data, without prose', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    $grammar->components()->create([
        'text_ja' => 'は', 'role' => ComponentRole::Particle, 'meaning_vi' => 'Trợ từ chủ đề',
    ]);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->has('grammar.sections', 1)
            ->where('grammar.sections.0.key', 'components')
            ->where('grammar.sections.0.html', null)
            ->where('grammar.components.0.role', 'particle'));
});

it('sends section prose as sanitized HTML', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    $grammar->sections()->create([
        'section_key' => GrammarSectionKey::Meaning,
        'body_md' => '**{友達|ともだち}** <script>alert(1)</script>',
    ]);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.sections.0.html', fn (string $html) => str_contains($html, '<strong><ruby>友達')
            && ! str_contains($html, '<script>')));
});

it('provides SEO data: title, canonical, breadcrumbs and JSON-LD', function () {
    $lesson = Lesson::factory()->create();
    $grammar = GrammarPoint::factory()->forLesson($lesson)->create([
        'slug' => 'vte-agemasu', 'structure_ja' => 'Vて あげます', 'meaning_vi' => 'Làm V cho ai đó',
    ]);

    $response = $this->get(route('grammar.show', $grammar->slug));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('seo.title', 'Ngữ pháp Vて あげます: Làm V cho ai đó')
        ->where('seo.canonical', route('grammar.show', 'vte-agemasu'))
        ->where('seo.robots', 'index,follow')
        ->where('seo.breadcrumbs.0.name', 'Trang chủ')
        ->where('seo.breadcrumbs.2.url', route('grammar.show', 'vte-agemasu'))
        ->where('seo.jsonLd.0.@type', 'LearningResource')
        ->where('seo.jsonLd.1.@type', 'BreadcrumbList'));

    expect($response->getContent())->toContain('<script type="application/ld+json">{"@context":"https://schema.org","@type":"LearningResource"');
});

it('cannot break out of the JSON-LD script tag with content', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create([
        'meaning_vi' => '</script><script>alert(1)</script>',
    ]);

    $html = $this->get(route('grammar.show', $grammar->slug))->getContent();

    expect($html)->not->toContain('</script><script>alert(1)')
        ->and($html)->toContain('\u003C/script\u003E');
});

it('shows content changes immediately, despite caching', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create(['meaning_vi' => 'Nghĩa cũ']);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.meaning_vi', 'Nghĩa cũ'));

    $grammar->update(['meaning_vi' => 'Nghĩa mới']);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.meaning_vi', 'Nghĩa mới'));
});

it('serves a cached grammar page without querying the database again', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->withAllSections()->create();
    $this->get(route('grammar.show', $grammar->slug))->assertOk();

    DB::enableQueryLog();
    $this->get(route('grammar.show', $grammar->slug))->assertOk();

    expect(DB::getQueryLog())->toBeEmpty();
});

it('loads a lesson page with a fixed number of queries, however much content it has', function () {
    $lesson = Lesson::factory()->create();
    GrammarPoint::factory()->count(8)->forLesson($lesson)->create();

    DB::enableQueryLog();
    $this->get(route('lessons.show', [$lesson->level->slug, $lesson->number]))->assertOk();

    // level+course check, lesson, grammar, vocabulary, siblings, exercises (+ session): fixed, not per item.
    expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(7);
});

it('knows which required teaching sections are still missing', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    $grammar->sections()->create(['section_key' => GrammarSectionKey::Meaning, 'body_md' => 'Có nội dung']);
    $grammar->sections()->create(['section_key' => GrammarSectionKey::Purpose, 'body_md' => '   ']);

    $missing = $grammar->load('sections')->missingRequiredSections();

    expect($missing)->not->toContain(GrammarSectionKey::Meaning)
        ->toContain(GrammarSectionKey::Purpose)
        ->not->toContain(GrammarSectionKey::Practice)
        ->toHaveCount(count(GrammarSectionKey::required()) - 1);

    $complete = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->withAllSections()->create();
    expect($complete->load('sections')->missingRequiredSections())->toBe([]);
});

it('serves the same lists from cache as on the first, uncached request', function () {
    // Like Redis in production: values are serialized and classes are refused on read.
    config(['cache.stores.array.serialize' => true, 'cache.serializable_classes' => false]);
    app('cache')->forgetDriver('array');

    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    $grammar->components()->create(['text_ja' => 'は', 'role' => ComponentRole::Particle, 'meaning_vi' => 'Trợ từ chủ đề']);
    $grammar->examples()->create(['sentence_ja' => 'あ', 'translation_vi' => 'a']);

    foreach ([1, 2] as $request) {
        $this->get(route('grammar.show', $grammar->slug))
            ->assertInertia(fn (Assert $page) => $page
                ->has('grammar.components', 1)
                ->has('grammar.examples', 1)
                ->where('grammar.components.0.role', 'particle'));
    }
});
