<?php

use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Kanji\Snapshots\KanjiSnapshotter;
use App\Domain\Shared\Furigana\FuriganaParser;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\N5KanjiSeeder;

it('has well-formed kanji data', function () {
    $furigana = app(FuriganaParser::class);
    $slugs = $characters = [];

    foreach (N5KanjiSeeder::data() as $topic => $rows) {
        KanjiTopic::from($topic);
        foreach ($rows as $row) {
            expect($row)->toHaveCount(9, $row[0]);
            [$slug, $character, , , , , , $mnemonic, $words] = $row;
            $slugs[] = $slug;
            $characters[] = $character;

            expect($furigana->isValid($mnemonic))->toBeTrue("Bad furigana in tip of {$slug}");
            expect($words)->not->toBeEmpty("{$slug} needs an example word");
            foreach ($words as [$word]) {
                expect($furigana->isValid($word))->toBeTrue("Bad furigana in {$slug}: {$word}");
                expect($word)->toContain($character);
            }
        }
    }

    expect(array_diff_assoc($slugs, array_unique($slugs)))->toBe([], 'Duplicate slugs');
    expect(array_diff_assoc($characters, array_unique($characters)))->toBe([], 'Duplicate characters');
});

it('seeds kanji idempotently, and every row passes the CMS rules and opens', function () {
    $this->seed(DemoContentSeeder::class);
    $this->seed(N5KanjiSeeder::class);
    $this->seed(N5KanjiSeeder::class);

    $total = array_sum(array_map('count', N5KanjiSeeder::data()));
    expect(Kanji::count())->toBe($total);

    $snapshotter = app(KanjiSnapshotter::class);
    foreach (Kanji::all() as $kanji) {
        $snapshot = $snapshotter->snapshot($kanji);
        expect(validator($snapshot, $snapshotter->rules($kanji, $snapshot))->errors()->all())->toBe([], $kanji->slug);
        $this->get(route('kanji.show', $kanji->slug))->assertOk();
    }
});
