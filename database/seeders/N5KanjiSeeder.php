<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Level;
use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the N5 kanji from database/content/n5/kanji.php. LOCAL development only and not
 * yet reviewed by a Japanese teacher, like N5CurriculumSeeder. Idempotent: matched by slug.
 */
class N5KanjiSeeder extends Seeder
{
    public const FILE = 'content/n5/kanji.php';

    public function run(): void
    {
        DB::transaction(function (): void {
            $level = Level::query()->where('slug', 'n5')->firstOrFail();
            $order = 0;

            foreach (self::data() as $topic => $rows) {
                foreach ($rows as [$slug, $character, $hanViet, $meaning, $on, $kun, $strokes, $mnemonic, $words]) {
                    $kanji = Kanji::query()->withTrashed()->firstOrNew(['slug' => $slug]);
                    $kanji->fill([
                        'level_id' => $level->id,
                        'character' => $character,
                        'han_viet' => $hanViet,
                        'meaning_vi' => $meaning,
                        'on_readings' => $on,
                        'kun_readings' => $kun,
                        'stroke_count' => $strokes,
                        'topic' => KanjiTopic::from($topic),
                        'mnemonic_vi' => $mnemonic,
                        'sort_order' => ++$order,
                    ]);
                    $kanji->markPublished();
                    $kanji->deleted_at = null;
                    $kanji->save();

                    $kanji->words()->delete();
                    foreach ($words as $i => [$word, $romaji, $wordMeaning]) {
                        $kanji->words()->create(['word_ja' => $word, 'romaji' => $romaji, 'meaning_vi' => $wordMeaning, 'sort_order' => $i]);
                    }
                }
            }
        });
    }

    /** @return array<string, list<array{0: string, 1: string, 2: string, 3: string, 4: ?string, 5: ?string, 6: int, 7: string, 8: list<array{0: string, 1: string, 2: string}>}>> rows keyed by topic */
    public static function data(): array
    {
        return require database_path(self::FILE);
    }
}
