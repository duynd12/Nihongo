<?php

use App\Domain\Shared\Furigana\FuriganaParser;

/** @return array<string, array{0: array<string, mixed>}> */
function furiganaFixtures(): array
{
    $cases = json_decode((string) file_get_contents(__DIR__.'/../../fixtures/furigana.json'), true, flags: JSON_THROW_ON_ERROR);

    return collect($cases)->mapWithKeys(fn (array $case) => [$case['name'] => [$case]])->all();
}

it('parses the shared fixtures exactly like the frontend parser', function (array $case) {
    $parser = new FuriganaParser;

    expect($parser->parse($case['input']))->toBe($case['segments'])
        ->and($parser->plainText($case['input']))->toBe($case['plain'])
        ->and($parser->reading($case['input']))->toBe($case['reading'])
        ->and($parser->isValid($case['input']))->toBe($case['valid']);
})->with(furiganaFixtures());

it('renders ruby HTML and escapes everything else', function () {
    $html = (new FuriganaParser)->toHtml('<script>x</script>{日本|にほん}&');

    expect($html)->toBe('&lt;script&gt;x&lt;/script&gt;<ruby>日本<rp>(</rp><rt>にほん</rt><rp>)</rp></ruby>&amp;');
});

it('escapes markup inside base text and reading', function () {
    $html = (new FuriganaParser)->toHtml('{"a"|\'b\'}');

    expect($html)->toBe('<ruby>&quot;a&quot;<rp>(</rp><rt>&#039;b&#039;</rt><rp>)</rp></ruby>');
});
