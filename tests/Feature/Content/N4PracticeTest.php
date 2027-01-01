<?php

use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Grading\GraderRegistry;
use App\Domain\Exercise\Grading\SentenceTokens;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarDiagram;
use App\Domain\Shared\Furigana\FuriganaParser;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\N4CurriculumSeeder;
use Database\Seeders\N4DiagramSeeder;
use Database\Seeders\N4ExerciseSeeder;
use Database\Seeders\N5CurriculumSeeder;

beforeEach(fn () => $this->seed([DemoContentSeeder::class, N5CurriculumSeeder::class, N4CurriculumSeeder::class]));

it('seeds one exercise per N4 lesson that grades its own answers as correct', function () {
    $this->seed(N4ExerciseSeeder::class);
    $ids = ExerciseQuestion::query()->orderBy('id')->pluck('id')->all();
    $this->seed(N4ExerciseSeeder::class);
    expect(ExerciseQuestion::query()->orderBy('id')->pluck('id')->all())->toBe($ids, 'Reseeding must keep the question rows');

    $exercises = Exercise::query()->where('slug', 'like', 'n4-%')->with('questions.options', 'lesson')->get();
    expect($exercises->pluck('lesson.number')->sort()->values()->all())->toBe(range(26, 50));

    $furigana = app(FuriganaParser::class);
    foreach ($exercises as $exercise) {
        foreach ($exercise->questions as $i => $question) {
            $where = "{$exercise->slug} question ".($i + 1);
            $ids = array_column(app(SentenceTokens::class)->forBrowser($question), 'id', 'text');
            $response = match ($question->type->answerMode()) {
                AnswerMode::Choice => ['option' => $question->options->sole('is_correct', true)->uid],
                AnswerMode::Text => ['text' => $furigana->reading($question->answer_spec['accepted'][0])],
                AnswerMode::Order => ['order' => array_map(fn (string $t) => $ids[$t], $question->answer_spec['tokens'])],
            };
            expect(app(GraderRegistry::class)->grade($question, $response)->correct)->toBeTrue($where);

            // Another accepted order must use exactly the same pieces.
            $letters = function (string $markup) use ($furigana): array {
                $chars = mb_str_split((string) preg_replace('/\s/u', '', $furigana->plainText($markup)));
                sort($chars);

                return $chars;
            };
            foreach ($question->answer_spec['also_accept'] ?? [] as $alternative) {
                expect($letters($alternative))->toBe($letters(implode('', $question->answer_spec['tokens'])), $where);
            }
            foreach ([$question->prompt_vi, $question->explanation_vi, ...$question->options->pluck('why_vi')->filter()] as $text) {
                expect($furigana->isValid($text))->toBeTrue("{$where}: {$text}");
            }
        }
        $this->get(route('exercises.show', $exercise->slug))->assertOk();
    }
});

it('seeds valid N4 diagrams for every lesson, and comparison pages that open', function () {
    $this->seed(N4DiagramSeeder::class);
    $count = GrammarDiagram::query()->count();
    $this->seed(N4DiagramSeeder::class);
    expect(GrammarDiagram::query()->count())->toBe($count);

    $diagrams = GrammarDiagram::query()->with('grammarPoint.lesson')->get()
        ->filter(fn (GrammarDiagram $d) => $d->grammarPoint->lesson->number >= 26);
    expect($diagrams->pluck('grammarPoint.lesson.number')->unique()->sort()->values()->all())->toBe(range(26, 50));

    foreach ($diagrams->pluck('grammarPoint.slug')->unique() as $slug) {
        $this->get(route('grammar.show', $slug))->assertOk();
    }
    foreach (N4DiagramSeeder::comparisons() as $row) {
        expect($row['title_vi'].$row['summary_vi'])->not->toContain('{'); // also used in breadcrumbs and SEO tags
        expect(GrammarComparison::query()->where('slug', $row['slug'])->sole()->grammarPoints)->toHaveCount(count($row['items']));
        $this->get(route('comparisons.show', $row['slug']))->assertOk();
    }
});
