<?php

declare(strict_types=1);

namespace App\Domain\Shared\Seo;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

/**
 * Everything a public page needs in <head>: title, description, canonical URL, robots,
 * breadcrumbs and JSON-LD. Passed to the page as the "seo" prop; JSON-LD is printed by
 * the root Blade template (server side), the rest by the SeoHead Vue component.
 *
 * @implements Arrayable<string, mixed>
 */
final class SeoData implements Arrayable
{
    /** @var list<array{name: string, url: string}> */
    private array $breadcrumbs = [];

    /** @var list<array<string, mixed>> */
    private array $jsonLd = [];

    private function __construct(
        private readonly string $title,
        private readonly string $description,
        private readonly string $canonical,
        private readonly string $robots,
    ) {}

    public static function make(string $title, string $description, string $canonical, bool $indexable = true): self
    {
        return new self(
            title: Str::limit(trim($title), 70, ''),
            description: Str::limit(trim(preg_replace('/\s+/u', ' ', $description) ?? ''), 160),
            canonical: $canonical,
            robots: $indexable ? 'index,follow' : 'noindex,nofollow',
        );
    }

    /** Home is added automatically as the first crumb. */
    public function breadcrumb(string $name, string $url): self
    {
        if ($this->breadcrumbs === []) {
            $this->breadcrumbs[] = ['name' => 'Trang chủ', 'url' => route('home')];
        }

        $this->breadcrumbs[] = ['name' => $name, 'url' => $url];

        return $this;
    }

    /** @param  array<string, mixed>  $data  A schema.org object (without @context). */
    public function withJsonLd(array $data): self
    {
        $this->jsonLd[] = ['@context' => 'https://schema.org', ...$data];

        return $this;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $jsonLd = $this->jsonLd;

        if (count($this->breadcrumbs) > 1) {
            $jsonLd[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_map(fn (array $crumb, int $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ], $this->breadcrumbs, array_keys($this->breadcrumbs)),
            ];
        }

        return [
            'title' => $this->title,
            'description' => $this->description,
            'canonical' => $this->canonical,
            'robots' => $this->robots,
            'breadcrumbs' => $this->breadcrumbs,
            'jsonLd' => $jsonLd,
        ];
    }
}
