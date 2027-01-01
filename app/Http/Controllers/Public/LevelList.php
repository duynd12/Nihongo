<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use Illuminate\Http\Request;

/**
 * The level shown by a list page (grammar, vocabulary, kanji) and the links to the others.
 * The first level lives at the plain URL; the others add ?level=n4.
 */
final readonly class LevelList
{
    /**
     * @param  array<string, mixed>|null  $level  null only while no level is published
     * @param  list<array{code: string, slug: string, count: int, url: string}>  $levels
     */
    private function __construct(
        public ?array $level,
        private array $levels,
        private string $route,
        private bool $isDefault,
    ) {}

    /** An unknown or unpublished level is a 404, never an empty list. */
    public static function fromRequest(Request $request, PublishedCurriculum $curriculum, string $route, string $count): self
    {
        $requested = $request->query('level');
        $slug = is_string($requested) && $requested !== '' ? $requested : null;
        $level = $curriculum->listLevel($slug);
        abort_if($slug !== null && $level === null, 404);

        $default = $curriculum->listLevel(null)['slug'] ?? null;
        $levels = array_map(fn (array $item) => [
            'code' => $item['code'],
            'slug' => $item['slug'],
            'count' => $item[$count] ?? 0,
            'url' => route($route, $item['slug'] === $default ? [] : ['level' => $item['slug']]),
        ], $curriculum->levels());

        return new self($level, array_values($levels), $route, ($level['slug'] ?? null) === $default);
    }

    public function code(): string
    {
        return $this->level['code'] ?? '';
    }

    /** @param  array<string, int|string>  $query */
    public function url(array $query = []): string
    {
        return route($this->route, [...($this->isDefault ? [] : ['level' => $this->level['slug'] ?? '']), ...$query]);
    }

    /** @return array{level: array<string, mixed>|null, levels: list<array{code: string, slug: string, count: int, url: string}>} */
    public function props(): array
    {
        return ['level' => $this->level, 'levels' => $this->levels];
    }
}
