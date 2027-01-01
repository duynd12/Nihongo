<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

/**
 * A stand-in for the engine.
 *
 * @param  array<string, array{string, int}>  $readings  text => [katakana reading, accent]
 */
function fakeEngine(array $readings): void
{
    Storage::fake('public');
    Process::fake(fn () => Process::result('mp3-'.bin2hex(random_bytes(4))));
    Http::preventStrayRequests();
    Http::fake([
        '*/audio_query*' => function (Request $request) use ($readings) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            [$reading, $accent] = $readings[$query['text']] ?? throw new RuntimeException("Unexpected text: {$query['text']}");

            return Http::response(['accent_phrases' => [[
                'moras' => array_map(fn (string $kana) => ['text' => $kana], mb_str_split($reading)), 'accent' => $accent,
            ]]]);
        },
        '*/synthesis*' => Http::response(str_repeat('h', 44).str_repeat("\0", 4800)),
    ]);
}

function wordToSay(string $slug, ?string $kanji, string $kana, WordType $type = WordType::Noun): Vocabulary
{
    $lesson = Lesson::first() ?? Lesson::factory()->create();

    return Vocabulary::factory()->forLesson($lesson)->create(['slug' => $slug, 'kanji' => $kanji, 'hiragana' => $kana, 'word_type' => $type]);
}

function generateAudio(): void
{
    test()->artisan('audio:generate', ['level' => Lesson::first()->level->slug])->assertSuccessful();
}

it('records a word once and works out its accent', function () {
    $flower = wordToSay('hana', '花', 'はな');
    $nose = wordToSay('hana-nose', '鼻', 'はな');
    fakeEngine(['花' => ['ハナ', 2], '花が' => ['ハナガ', 2], '鼻' => ['ハナ', 2], '鼻が' => ['ハナガ', 3]]);

    generateAudio();

    // Alone both sound alike; only the particle shows where the pitch drops.
    expect($flower->refresh()->pitch_accent)->toBe('2')
        ->and($nose->refresh()->pitch_accent)->toBe('0')
        ->and($flower->audio->duration_ms)->toBe(100)
        ->and($flower->audio->source)->toContain('VOICEVOX:四国めたん');
    Storage::disk('public')->assertExists($flower->audio->path);

    generateAudio();
    expect(MediaAsset::count())->toBe(2);
});

it('falls back to kana when the engine misreads the kanji', function () {
    $people = wordToSay('nin', '～人', '～にん', WordType::Counter);
    fakeEngine(['人' => ['ヒト', 2], 'にん' => ['ニン', 1]]);

    generateAudio();

    expect($people->refresh()->audio_asset_id)->not->toBeNull()
        ->and($people->pitch_accent)->toBeNull();
});

it('saves nothing when no spelling is read correctly', function () {
    $word = wordToSay('x', '行く', 'いく');
    fakeEngine(['行く' => ['ユク', 1], 'いく' => ['ユク', 1]]);

    generateAudio();

    expect($word->refresh()->audio_asset_id)->toBeNull()->and(MediaAsset::count())->toBe(0);
});

it('gives a misread kanji in kana and the answer a second voice', function () {
    $word = wordToSay('ie', 'いえ', 'いえ');
    $example = $word->examples()->create(['sentence_ja' => 'これは{家|いえ}ですか。…はい。', 'translation_vi' => 'Nhà?', 'sort_order' => 1]);
    fakeEngine([
        'いえ' => ['イエ', 2], 'いえが' => ['イエガ', 2],
        'これは家ですか。' => ['コレワウチデスカ', 1], 'これはいえですか。' => ['コレワイエデスカ', 1], 'はい。' => ['ハイ', 1],
    ]);

    generateAudio();

    expect($example->refresh()->audio_asset_id)->not->toBeNull();
    Http::assertSent(fn (Request $r) => str_contains($r->url(), '/synthesis?speaker=16'));
});

it('keeps audio and accents that were set by hand', function () {
    $word = wordToSay('hana', '花', 'はな');
    $word->forceFill(['pitch_accent' => '1'])->save();
    fakeEngine(['花' => ['ハナ', 2]]);

    generateAudio();

    expect($word->refresh()->pitch_accent)->toBe('1')->and($word->audio_asset_id)->not->toBeNull();
});

it('accepts numbers without furigana but still checks the words around them', function () {
    $word = wordToSay('en', 'えん', 'えん');
    $right = $word->examples()->create(['sentence_ja' => '80{円|えん}です。', 'translation_vi' => '80 yên.', 'sort_order' => 1]);
    $wrong = $word->examples()->create(['sentence_ja' => '5{人|にん}です。', 'translation_vi' => '5 người.', 'sort_order' => 2]);
    fakeEngine([
        'えん' => ['エン', 1], 'えんが' => ['エンガ', 1], '80円です。' => ['ハチジュウエンデス', 1],
        '5人です。' => ['ゴジンデス', 1], '5にんです。' => ['ゴジンデス', 1],
    ]);

    generateAudio();

    expect($right->refresh()->audio_asset_id)->not->toBeNull()
        ->and($wrong->refresh()->audio_asset_id)->toBeNull();
});
