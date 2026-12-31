<?php

use App\Domain\Shared\Markdown\SafeMarkdown;

it('renders basic markdown', function () {
    $html = (new SafeMarkdown)->toHtml("**は** đọc là *wa*.\n\n- một\n- hai");

    expect($html)
        ->toContain('<strong>は</strong>')
        ->toContain('<em>wa</em>')
        ->toContain('<li>một</li>');
});

it('escapes raw HTML written by editors', function () {
    $html = (new SafeMarkdown)->toHtml('<script>alert(1)</script> <img src=x onerror=alert(1)>');

    expect($html)
        ->not->toContain('<script')
        ->not->toContain('<img')
        ->toContain('&lt;script&gt;');
});

it('drops unsafe link protocols', function () {
    $html = (new SafeMarkdown)->toHtml('[bấm](javascript:alert(1)) [ok](https://example.com)');

    expect($html)
        ->not->toContain('javascript:')
        ->toContain('href="https://example.com"');
});

it('turns furigana markup into ruby without allowing injection', function () {
    $html = (new SafeMarkdown)->toHtml('{友達|ともだち}に and {<b>|x}');

    expect($html)
        ->toContain('<ruby>友達<rp>(</rp><rt>ともだち</rt><rp>)</rp></ruby>に')
        ->not->toContain('<b>');
});
