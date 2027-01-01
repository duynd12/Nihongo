<?php

declare(strict_types=1);

namespace App\Domain\Shared\Seo;

use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Vocabulary\Models\Vocabulary;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use XMLWriter;

/** sitemap.xml with every public page; uses the same visibility rules as the pages. */
final class SitemapBuilder
{
    public function xml(): string
    {
        return ContentCache::remember('sitemap', function (): string {
            $xml = new XMLWriter;
            $xml->openMemory();
            $xml->startDocument('1.0', 'UTF-8');
            $xml->startElement('urlset');
            $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

            foreach ($this->entries() as [$url, $lastModified]) {
                $xml->startElement('url');
                $xml->writeElement('loc', $url);
                if ($lastModified !== null) {
                    $xml->writeElement('lastmod', $lastModified->toAtomString());
                }
                $xml->endElement();
            }

            $xml->endElement();
            $xml->endDocument();

            return $xml->outputMemory();
        });
    }

    /** @return iterable<array{0: string, 1: CarbonInterface|null}> */
    private function entries(): iterable
    {
        yield [route('home'), null];
        yield [route('grammar.index'), null];
        yield [route('vocabulary.index'), null];
        yield [route('kanji.index'), null];

        foreach (Course::query()->published()->get(['slug', 'updated_at']) as $course) {
            yield [route('courses.show', $course->slug), $course->updated_at];
        }

        $levels = Level::query()->tap(fn (Builder $q) => PublicVisibility::levels($q))->orderBy('sort_order')->orderBy('id')->get(['id', 'slug', 'updated_at']);
        foreach ($levels as $i => $level) {
            yield [route('levels.show', $level->slug), $level->updated_at];
            // The first level's lists are the plain URLs above (see LevelList).
            foreach ($i === 0 ? [] : ['grammar.index', 'vocabulary.index', 'kanji.index'] as $list) {
                yield [route($list, ['level' => $level->slug]), null];
            }
        }

        $lessons = Lesson::query()
            ->tap(fn (Builder $q) => PublicVisibility::lessons($q))
            ->with('level:id,slug')
            ->get(['id', 'level_id', 'number', 'updated_at']);
        foreach ($lessons as $lesson) {
            yield [route('lessons.show', [$lesson->level->slug, $lesson->number]), $lesson->updated_at];
        }

        $grammar = GrammarPoint::query()->tap(fn (Builder $q) => PublicVisibility::grammar($q))->get(['slug', 'updated_at']);
        foreach ($grammar as $point) {
            yield [route('grammar.show', $point->slug), $point->updated_at];
        }

        $comparisons = GrammarComparison::query()->tap(fn (Builder $q) => PublicVisibility::comparisons($q))->get(['id', 'slug', 'updated_at']);
        foreach ($comparisons as $comparison) {
            yield [route('comparisons.show', $comparison->slug), $comparison->updated_at];
        }

        $exercises = Exercise::query()->tap(fn (Builder $q) => PublicVisibility::exercises($q))->get(['slug', 'updated_at']);
        foreach ($exercises as $exercise) {
            yield [route('exercises.show', $exercise->slug), $exercise->updated_at];
        }

        $vocabulary = Vocabulary::query()->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))->get(['slug', 'updated_at']);
        foreach ($vocabulary as $word) {
            yield [route('vocabulary.show', $word->slug), $word->updated_at];
        }

        $kanji = Kanji::query()->tap(fn (Builder $q) => PublicVisibility::kanji($q))->get(['slug', 'updated_at']);
        foreach ($kanji as $character) {
            yield [route('kanji.show', $character->slug), $character->updated_at];
        }
    }
}
