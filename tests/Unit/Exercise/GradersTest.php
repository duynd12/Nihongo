<?php

use App\Domain\Exercise\Grading\GraderRegistry;
use App\Domain\Exercise\Grading\InvalidResponse;
use App\Domain\Exercise\Grading\SentenceTokens;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function exerciseQuestions(): array
{
    $exercise = Exercise::factory()->withQuestions()->create();

    return $exercise->questions()->with('options')->get()->all();
}

function grade(ExerciseQuestion $question, array $response): array
{
    return app(GraderRegistry::class)->grade($question, $response)->toArray();
}

it('grades a choice and explains every option', function () {
    [$choice] = exerciseQuestions();
    $right = $choice->options->firstWhere('is_correct', true);
    $wrong = $choice->options->firstWhere('is_correct', false);

    expect(grade($choice, ['option' => $right->uid])['correct'])->toBeTrue();

    $result = grade($choice, ['option' => $wrong->uid]);
    expect($result['correct'])->toBeFalse()
        ->and($result['answer']['correct_option'])->toBe($right->uid)
        ->and($result['answer']['options'])->toHaveCount(3)
        ->and(collect($result['answer']['options'])->firstWhere('uid', $wrong->uid)['why_vi'])->not->toBeEmpty()
        ->and($result['explanation_vi'])->not->toBeEmpty();
});

it('grades typed answers in kanji or kana', function (string $typed, bool $correct) {
    [, $conjugation] = exerciseQuestions();

    expect(grade($conjugation, ['text' => $typed])['correct'])->toBe($correct);
})->with([
    'kanji' => ['食べて', true],
    'kana' => ['たべて', true],
    'with punctuation and width' => [' たべて。', true],
    'wrong form' => ['たべで', false],
    'masu form' => ['たべます', false],
    'empty' => ['', false],
]);

it('grades sentence order, including other accepted orders', function () {
    [, , $order] = exerciseQuestions();
    $tokens = app(SentenceTokens::class);
    $public = $tokens->forBrowser($order);
    $id = fn (string $text) => collect($public)->firstWhere('text', $text)['id'];

    $correct = [$id('{私|わたし}は'), $id('{毎日|まいにち}'), $id('{日本語|にほんご}を'), $id('{勉強|べんきょう}します')];
    $alternative = [$id('{毎日|まいにち}'), $id('{私|わたし}は'), $id('{日本語|にほんご}を'), $id('{勉強|べんきょう}します')];
    $wrong = [$id('{勉強|べんきょう}します'), $id('{私|わたし}は'), $id('{毎日|まいにち}'), $id('{日本語|にほんご}を')];

    expect(grade($order, ['order' => $correct])['correct'])->toBeTrue()
        ->and(grade($order, ['order' => $alternative])['correct'])->toBeTrue()
        ->and(grade($order, ['order' => $wrong])['correct'])->toBeFalse();
});

it('never reveals the correct order through token ids or their order', function () {
    [, , $order] = exerciseQuestions();
    $public = app(SentenceTokens::class)->forBrowser($order);

    foreach ($public as $token) {
        expect($token['id'])->toMatch('/^[0-9a-f]{12}$/')->not->toBe('0')->not->toBe('1');
    }
    // Ids are sorted, so the shown order is independent of the correct one.
    $ids = array_column($public, 'id');
    $sorted = $ids;
    sort($sorted);
    expect($ids)->toBe($sorted);
});

it('rejects responses that do not fit the question', function (int $index, array $response) {
    $question = exerciseQuestions()[$index];

    expect(fn () => grade($question, $response))->toThrow(InvalidResponse::class);
})->with([
    'unknown option' => [0, ['option' => 'nope']],
    'option missing' => [0, []],
    'text not a string' => [1, ['text' => ['x']]],
    'text too long' => [1, ['text' => str_repeat('あ', 501)]],
    'token missing' => [2, ['order' => []]],
    'token repeated' => [2, ['order' => ['a', 'a', 'a', 'a']]],
]);
