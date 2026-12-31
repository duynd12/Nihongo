<?php

use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Diagrams\InvalidDiagram;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Shared\Furigana\FuriganaParser;

/** @return array<string, array{0: array<string, mixed>}> */
function diagramFixtures(): array
{
    $cases = json_decode((string) file_get_contents(__DIR__.'/../../fixtures/diagrams/cases.json'), true, flags: JSON_THROW_ON_ERROR);

    return collect($cases)->mapWithKeys(fn (array $case) => [$case['name'] => [$case]])->all();
}

function diagramValidator(): DiagramValidator
{
    return new DiagramValidator(new FuriganaParser);
}

it('gives the same verdict as the frontend validator on the shared fixtures', function (array $case) {
    $result = diagramValidator()->validate(DiagramType::from($case['type']), $case['definition']);

    expect($result->codes())->toEqualCanonicalizing($case['errors'])
        ->and($result->isValid())->toBe($case['errors'] === []);
})->with(diagramFixtures());

it('has a schema file for every diagram type', function (DiagramType $type) {
    expect(DiagramValidator::schemaDirectory()."/{$type->value}.json")->toBeReadableFile();
})->with(DiagramType::cases());

it('lists exactly the component roles in the schema', function () {
    $common = json_decode((string) file_get_contents(DiagramValidator::schemaDirectory().'/common.json'), true, flags: JSON_THROW_ON_ERROR);

    expect($common['$defs']['role']['enum'])
        ->toEqualCanonicalizing(array_map(fn (ComponentRole $r) => $r->value, ComponentRole::cases()));
});

it('reports where a schema error is', function () {
    $result = diagramValidator()->validate(DiagramType::Timeline, ['sentence' => ['ja' => 'あ', 'vi' => 'a'], 'events' => 'nope']);

    expect($result->isValid())->toBeFalse()
        ->and($result->errors[0]->path)->toBe('/events');
});

it('throws with the first problem when asserting', function () {
    diagramValidator()->assertValid(DiagramType::Comparison, ['items' => []]);
})->throws(InvalidDiagram::class, 'Invalid comparison diagram');
