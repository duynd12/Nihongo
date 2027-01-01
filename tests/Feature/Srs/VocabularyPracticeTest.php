<?php

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Inertia\Testing\AssertableInertia as Assert;

function practiceUrl(Lesson $lesson, ?string $mode = null): string
{
    return route('vocabulary.practice', [$lesson->level->slug, $lesson->number]).($mode ? "?che-do={$mode}" : '');
}

function practiceLesson(): Lesson
{
    $lesson = Lesson::factory()->create();
    $words = [
        ['taberu', '食べる', 'たべる', 'ăn', WordType::Verb],
        ['nomu', '飲む', 'のむ', 'uống', WordType::Verb],
        ['miru', '見る', 'みる', 'xem', WordType::Verb],
        ['gakusei', '学生', 'がくせい', 'sinh viên', WordType::Noun],
        ['sensei', '先生', 'せんせい', 'giáo viên', WordType::Noun],
    ];
    foreach ($words as $i => [$slug, $kanji, $kana, $meaning, $type]) {
        Vocabulary::factory()->forLesson($lesson)->create([
            'slug' => $slug, 'kanji' => $kanji, 'hiragana' => $kana, 'meaning_vi' => $meaning, 'word_type' => $type, 'sort_order' => $i,
        ]);
    }

    Vocabulary::where('slug', 'taberu')->first()->examples()->create([
        'sentence_ja' => 'パンを{食|た}べる。', 'translation_vi' => 'Ăn bánh mì.', 'sort_order' => 1,
    ]);

    return $lesson;
}

it('builds a Japanese → Vietnamese round with one correct meaning among unique options', function () {
    $lesson = practiceLesson();

    $this->get(practiceUrl($lesson))->assertOk()->assertInertia(function (Assert $page) {
        $page->component('public/vocabulary/Practice')
            ->where('mode', 'nhat-viet')
            ->has('items', 5)
            ->where('seo.robots', 'noindex,nofollow');

        foreach ($page->toArray()['props']['items'] as $item) {
            $meanings = array_column($item['options'], 'meaning_vi');
            expect($meanings)->toHaveCount(4)
                ->and(array_unique($meanings))->toHaveCount(4)
                ->and($meanings[$item['answer']])->toBe($item['word']['meaning_vi']);
        }
    });
});

it('prefers wrong options of the same word type', function () {
    $lesson = practiceLesson();

    $this->get(practiceUrl($lesson, 'viet-nhat'))->assertInertia(function (Assert $page) {
        $item = collect($page->toArray()['props']['items'])->firstWhere('key', 'gakusei');
        $kana = array_column($item['options'], 'kana');

        // The only other noun is always offered; the rest are verbs.
        expect($kana)->toContain('せんせい')->toContain('がくせい');
    });
});

it('offers only the modes the words support', function () {
    $lesson = practiceLesson();

    $this->get(practiceUrl($lesson))->assertInertia(fn (Assert $page) => $page
        ->where('modes', fn ($modes) => collect($modes)->pluck('value')->all() === ['nhat-viet', 'viet-nhat', 'dien-cau', 'the-nho']));

    // An unsupported mode falls back to the first available one.
    $this->get(practiceUrl($lesson, 'nghe'))->assertInertia(fn (Assert $page) => $page->where('mode', 'nhat-viet'));

    Vocabulary::where('slug', 'nomu')->update(['audio_asset_id' => MediaAsset::query()->forceCreate([
        'kind' => 'audio', 'disk' => 'public', 'path' => 'media/a.mp3', 'mime_type' => 'audio/mpeg',
        'size_bytes' => 10, 'checksum_sha256' => str_repeat('a', 64),
    ])->id]);
    $this->get(practiceUrl($lesson, 'nghe'))->assertInertia(fn (Assert $page) => $page
        ->where('mode', 'nghe')
        ->has('items', 1)
        ->where('items.0.prompt.kind', 'audio'));
});

it('blanks the word in the example sentence', function () {
    $lesson = practiceLesson();

    $this->get(practiceUrl($lesson, 'dien-cau'))->assertInertia(fn (Assert $page) => $page
        ->has('items', 1)
        ->where('items.0.prompt.blanked', 'パンを＿＿＿。')
        ->where('items.0.prompt.translation_vi', 'Ăn bánh mì.'));
});

it('never uses drafts as questions or wrong options', function () {
    $lesson = practiceLesson();
    Vocabulary::where('slug', 'miru')->first()->forceFill(['status' => ContentStatus::Draft])->save();

    $this->get(practiceUrl($lesson, 'nhat-viet'))->assertInertia(function (Assert $page) {
        $props = $page->toArray()['props'];
        expect($props['items'])->toHaveCount(4);
        foreach ($props['items'] as $item) {
            expect(array_column($item['options'], 'meaning_vi'))->not->toContain('xem');
        }
    });
});

it('is not found for hidden lessons or lessons without words', function () {
    $lesson = practiceLesson();
    $empty = Lesson::factory()->create();

    $this->get(practiceUrl($empty))->assertNotFound();

    $lesson->forceFill(['status' => ContentStatus::Draft])->save();
    $this->get(practiceUrl($lesson))->assertNotFound();
});

it('offers listening and speaking for recorded words and sentences', function () {
    $lesson = practiceLesson();
    $audio = MediaAsset::query()->forceCreate([
        'kind' => 'audio', 'disk' => 'public', 'path' => 'media/a.mp3', 'mime_type' => 'audio/mpeg',
        'size_bytes' => 10, 'checksum_sha256' => str_repeat('a', 64),
    ]);
    Vocabulary::query()->update(['audio_asset_id' => $audio->id]);
    $word = Vocabulary::where('slug', 'taberu')->first();
    $word->examples()->update(['audio_asset_id' => $audio->id]);
    $word->examples()->create(['sentence_ja' => '{水|みず}を {飲|の}む。', 'translation_vi' => 'Uống nước.', 'audio_asset_id' => $audio->id, 'sort_order' => 2]);
    $word->examples()->create(['sentence_ja' => 'まだです。', 'translation_vi' => 'Chưa.', 'sort_order' => 3]);

    $this->get(practiceUrl($lesson, 'nghe-nghia'))->assertInertia(fn (Assert $page) => $page
        ->where('groups', fn ($groups) => collect($groups)->pluck('value')->all() === ['tu-vung', 'nghe', 'phat-am'])
        ->where('items.0.prompt.kind', 'audio')
        ->has('items.0.options.0.meaning_vi'));

    // Sentences without a recording are left out.
    $this->get(practiceUrl($lesson, 'nghe-cau'))->assertInertia(function (Assert $page) {
        $items = $page->toArray()['props']['items'];
        expect($items)->toHaveCount(2);
        foreach ($items as $item) {
            expect($item['word'])->toBeNull()
                ->and($item['options'][$item['answer']]['meaning_vi'])->toBe($item['sentence']['translation_vi']);
        }
    });

    foreach (['nghe-viet' => 'dictation', 'phat-am' => 'speak', 'phat-am-cau' => 'speak'] as $mode => $kind) {
        $this->get(practiceUrl($lesson, $mode))->assertInertia(fn (Assert $page) => $page
            ->where('mode', $mode)->where('items.0.prompt.kind', $kind)->where('items.0.options', []));
    }
});
