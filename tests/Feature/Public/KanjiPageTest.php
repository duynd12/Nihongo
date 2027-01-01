<?php

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Identity\Enums\Role;
use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('lists published kanji by topic and hides drafts', function () {
    $level = Level::factory()->create();
    Kanji::factory()->for($level)->create(['character' => '山', 'topic' => KanjiTopic::Nature]);
    Kanji::factory()->for($level)->create(['character' => '一', 'topic' => KanjiTopic::Numbers]);
    $draft = Kanji::factory()->for($level)->draft()->create();

    $this->get(route('kanji.index'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('public/kanji/Index')
        ->where('total', 2)
        ->where('groups.0.topic', 'numbers')
        ->where('groups.1.kanji.0.character', '山'));

    $this->get(route('kanji.show', $draft->slug))->assertNotFound();
    $this->get(route('sitemap'))->assertDontSee(route('kanji.show', $draft->slug));
});

it('hides kanji of an unpublished level', function () {
    $kanji = Kanji::factory()->for(Level::factory()->draft())->create();

    $this->get(route('kanji.show', $kanji->slug))->assertNotFound();
});

it('shows readings, public vocabulary with the character, and neighbours', function () {
    $lesson = Lesson::factory()->create();
    $level = $lesson->level;
    $first = Kanji::factory()->for($level)->create(['sort_order' => 1]);
    $kanji = Kanji::factory()->for($level)->create([
        'character' => '行', 'sort_order' => 2, 'on_readings' => 'コウ、ギョウ', 'kun_readings' => 'い（く）', 'mnemonic_vi' => '**đi** <script>',
    ]);
    Vocabulary::factory()->forLesson($lesson)->create(['kanji' => '銀行']);
    Vocabulary::factory()->forLesson($lesson)->draft()->create(['kanji' => '旅行']);
    Vocabulary::factory()->forLesson($lesson)->create(['kanji' => '学校']);

    $this->get(route('kanji.show', $kanji->slug))->assertInertia(fn (Assert $page) => $page
        ->component('public/kanji/Show')
        ->where('kanji.on_readings', ['コウ', 'ギョウ'])
        ->where('kanji.mnemonic_html', fn (string $html) => str_contains($html, '<strong>đi</strong>') && ! str_contains($html, '<script>'))
        ->has('vocabulary', 1)
        ->where('vocabulary.0.kanji', '銀行')
        ->where('previous.slug', $first->slug)
        ->where('next', null));
});

it('takes a new kanji through the CMS: draft, preview, review, publish', function () {
    $level = Level::factory()->create();
    $editor = User::factory()->create()->assignRole(Role::Editor->value);
    $payload = [
        ...ContentType::Kanji->snapshotter()->normalize([]),
        'level_id' => $level->id, 'slug' => 'son-nui', 'character' => '山', 'han_viet' => 'Sơn', 'meaning_vi' => 'núi',
        'on_readings' => 'サン', 'stroke_count' => 3, 'topic' => 'nature',
        'words' => [['word_ja' => '{山|やま}', 'romaji' => 'yama', 'meaning_vi' => 'núi']],
    ];

    $this->actingAs($editor);
    $this->get(route('admin.content.create', 'kanji'))->assertOk();
    $this->post(route('admin.content.store', 'kanji'), [...$payload, 'character' => '山川', 'on_readings' => 'さん'])
        ->assertSessionHasErrors(['character', 'on_readings']);
    $this->post(route('admin.content.store', 'kanji'), $payload)->assertSessionHasNoErrors();

    $kanji = Kanji::sole();
    expect($kanji->status)->toBe(ContentStatus::Draft);
    $this->get(route('kanji.show', 'son-nui'))->assertNotFound();
    $this->get(route('admin.content.index', ['kanji', 'q' => '山']))->assertInertia(fn (Assert $page) => $page->has('items', 1));
    $this->get(route('admin.content.edit', ['kanji', $kanji->id]))->assertOk();
    $this->get(route('admin.content.preview', ['kanji', $kanji->id]))
        ->assertInertia(fn (Assert $page) => $page->component('public/kanji/Show')->where('kanji.character', '山'));

    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));
    $this->actingAs(User::factory()->create()->assignRole(Role::Admin->value))
        ->post(route('admin.revisions.publish', $revision))->assertSessionHasNoErrors();

    $this->get(route('kanji.show', 'son-nui'))->assertInertia(fn (Assert $page) => $page->has('kanji.words', 1));
});
