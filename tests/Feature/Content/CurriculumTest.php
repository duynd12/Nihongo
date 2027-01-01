<?php

use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\FormationInput;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Furigana\FuriganaParser;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\LevelCurriculumSeeder;
use Database\Seeders\N4CurriculumSeeder;
use Database\Seeders\N5CurriculumSeeder;

/**
 * @param  class-string<LevelCurriculumSeeder>  $seeder
 * @return array<string, array<string, mixed>> lesson data keyed by file name
 */
function lessonFiles(string $seeder): array
{
    $data = [];
    foreach ($seeder::files() as $file) {
        $data[basename($file)] = require $file;
    }

    return $data;
}

it('has well-formed lesson files', function () {
    $furigana = app(FuriganaParser::class);
    $grammarSlugs = ['n1-wa-n2-desu', 'n1-wa-n2-ja-arimasen', 'vte-agemasu', 'vte-kuremasu', 'vte-moraimasu', 'v1te-kara-v2'];
    $wordSlugs = [];
    $related = [];
    $ja = function (?string $text, string $where) use ($furigana) {
        if ($text !== null) {
            expect($furigana->isValid($text))->toBeTrue("Bad furigana in {$where}: {$text}");
        }
    };

    foreach ([...lessonFiles(N5CurriculumSeeder::class), ...lessonFiles(N4CurriculumSeeder::class)] as $name => $lesson) {
        expect($name)->toBe(sprintf('bai-%02d.php', $lesson['number']));

        foreach ($lesson['grammar'] ?? [] as $g) {
            $where = "{$name} {$g['slug']}";
            $grammarSlugs[] = $g['slug'];
            foreach ($g['related'] ?? [] as [$slug]) {
                $related[$slug] = $where;
            }
            $ja($g['structure_ja'], $where);

            foreach ($g['sections'] as $key => $body) {
                GrammarSectionKey::from($key);
                $ja($body, "{$where} section {$key}");
            }
            foreach (GrammarSectionKey::required() as $key) {
                $structured = match ($key) {
                    GrammarSectionKey::Formation => ($g['rules'] ?? []) !== [],
                    GrammarSectionKey::Components => ($g['components'] ?? []) !== [],
                    GrammarSectionKey::Mistakes => ($g['mistakes'] ?? []) !== [],
                    default => false,
                };
                expect($structured || trim($g['sections'][$key->value] ?? '') !== '')->toBeTrue("{$where} is missing section {$key->value}");
            }
            foreach ($g['rules'] ?? [] as [$input, , $example]) {
                FormationInput::from($input);
                $ja($example, $where);
            }
            foreach ($g['components'] ?? [] as [$text, , $role]) {
                ComponentRole::from($role);
                $ja($text, $where);
            }
            expect(count($g['examples']))->toBeGreaterThanOrEqual(3, "{$where} needs 3+ examples");
            foreach ($g['examples'] as [$sentence]) {
                $ja($sentence, $where);
            }
            expect(count($g['mistakes']))->toBeGreaterThanOrEqual(1, "{$where} needs a common mistake");
            foreach ($g['mistakes'] as [$wrong, $correct]) {
                $ja($wrong, $where);
                $ja($correct, $where);
            }
        }

        foreach ($lesson['vocabulary'] ?? [] as $w) {
            $where = "{$name} word {$w[0]}";
            expect($w)->toHaveCount(9, $where);
            $wordSlugs[] = $w[0];
            WordType::from($w[5]);
            expect($w[5] === 'verb')->toBe($w[6] !== null, "{$where}: verbs (and only verbs) need a group");
            if ($w[6] !== null) {
                VerbGroup::from($w[6]);
            }
            $ja($w[7], $where);
            foreach ($w[8] as [$sentence]) {
                $ja($sentence, $where);
            }
        }
    }

    expect(array_diff_key($related, array_flip($grammarSlugs)))->toBe([], 'Unknown related grammar');
    expect(array_diff_assoc($grammarSlugs, array_unique($grammarSlugs)))->toBe([], 'Duplicate grammar slugs');
    expect(array_diff_assoc($wordSlugs, array_unique($wordSlugs)))->toBe([], 'Duplicate word slugs');
});

it('seeds every lesson file completely and idempotently', function (string $seeder, array $before) {
    $this->seed([DemoContentSeeder::class, ...$before]);
    $demoWords = Vocabulary::count();
    $this->seed($seeder);

    $files = lessonFiles($seeder);
    $fileWords = array_sum(array_map(fn ($l) => count($l['vocabulary'] ?? []), $files));
    expect(Vocabulary::count())->toBe($demoWords + $fileWords, 'A file word reuses a demo slug');

    $counts = [GrammarPoint::count(), Vocabulary::count()];
    $this->seed($seeder);
    expect([GrammarPoint::count(), Vocabulary::count()])->toBe($counts);

    GrammarPoint::query()->with(['sections', 'formationRules', 'components', 'mistakes'])->get()
        ->each(fn (GrammarPoint $g) => expect($g->missingRequiredSections())->toBe([], $g->slug));

    foreach ($files as $lesson) {
        $this->get(route('lessons.show', [$seeder::LEVEL, $lesson['number']]))->assertOk();
        foreach ($lesson['grammar'] ?? [] as $g) {
            $this->get(route('grammar.show', $g['slug']))->assertOk();
        }
    }
})->with([
    'N5' => [N5CurriculumSeeder::class, []],
    'N4' => [N4CurriculumSeeder::class, [N5CurriculumSeeder::class]],
]);
