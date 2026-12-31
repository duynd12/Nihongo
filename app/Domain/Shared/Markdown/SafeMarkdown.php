<?php

declare(strict_types=1);

namespace App\Domain\Shared\Markdown;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Renders editor-written Markdown to HTML that is safe to output as-is:
 * raw HTML is escaped, unsafe link protocols are dropped, and furigana markup
 * "{漢字|かんじ}" becomes <ruby>. This is the only place content HTML is produced.
 */
final class SafeMarkdown
{
    /** Same grammar as FuriganaParser; groups never span tags because < and > are excluded. */
    private const string FURIGANA = '/\{([^{}|<>\r\n]+)\|([^{}|<>\r\n]+)\}/u';

    private readonly MarkdownConverter $converter;

    public function __construct()
    {
        $environment = new Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
            'renderer' => ['soft_break' => "<br>\n"],
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new TableExtension);

        $this->converter = new MarkdownConverter($environment);
    }

    public function toHtml(string $markdown): string
    {
        $html = $this->converter->convert($markdown)->getContent();

        // Text was already HTML-escaped by CommonMark, so the captured parts are safe to reuse.
        return (string) preg_replace(
            self::FURIGANA,
            '<ruby>$1<rp>(</rp><rt>$2</rt><rp>)</rp></ruby>',
            $html,
        );
    }
}
