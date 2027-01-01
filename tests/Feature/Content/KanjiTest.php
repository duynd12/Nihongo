<?php

use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Kanji\Snapshots\KanjiSnapshotter;
use App\Domain\Shared\Furigana\FuriganaParser;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\N4CurriculumSeeder;
use Database\Seeders\N4KanjiSeeder;
use Database\Seeders\N5CurriculumSeeder;
use Database\Seeders\N5KanjiSeeder;

it('has well-formed kanji data', function () {
    $furigana = app(FuriganaParser::class);
    $slugs = $characters = [];

    $all = [...array_values(N5KanjiSeeder::data()), ...array_values(N4KanjiSeeder::data())];
    foreach ([N5KanjiSeeder::data(), N4KanjiSeeder::data()] as $data) {
        array_map(KanjiTopic::from(...), array_keys($data));
    }
    foreach ($all as $rows) {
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

it('seeds kanji idempotently, and every row passes the CMS rules and opens', function (string $seeder, array $before) {
    $this->seed([DemoContentSeeder::class, ...$before]);
    $this->seed($seeder);
    $this->seed($seeder);

    $total = array_sum(array_map('count', $seeder::data()));
    expect(Kanji::count())->toBe($total);

    $snapshotter = app(KanjiSnapshotter::class);
    foreach (Kanji::all() as $kanji) {
        $snapshot = $snapshotter->snapshot($kanji);
        expect(validator($snapshot, $snapshotter->rules($kanji, $snapshot))->errors()->all())->toBe([], $kanji->slug);
        $this->get(route('kanji.show', $kanji->slug))->assertOk();
    }
})->with([
    'N5' => [N5KanjiSeeder::class, []],
    'N4' => [N4KanjiSeeder::class, [N5CurriculumSeeder::class, N4CurriculumSeeder::class]],
]);
