<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\FormationInput;
use App\Domain\Grammar\Enums\GrammarRelationType;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Loads one level'"'"'s lessons, grammar and vocabulary from database/content/{level}/bai-XX.php
 * (one file per lesson, see n5/bai-01.php for the format). LOCAL development only, like
 * DemoContentSeeder: everything is published but editorial_reviewed_at stays null until
 * a Japanese teacher has reviewed it. All text is written for Nihongo Visual; only the
 * lesson order follows Minna no Nihongo. Idempotent: rows are matched by slug.
 */
abstract class LevelCurriculumSeeder extends Seeder
{
    /** Level slug; also the folder name under database/content. */
    public const string LEVEL = '';

    public function run(): void
    {
        DB::transaction(function (): void {
            $level = $this->level();
            $relations = [];

            foreach (static::files() as $file) {
                /** @var array<string, mixed> $data */
                $data = require $file;
                $lesson = $this->lesson($level, $data);

                foreach ($data['grammar'] ?? [] as $i => $grammar) {
                    $point = $this->grammar($lesson, $grammar, $i + 1);
                    foreach ($grammar['related'] ?? [] as [$slug, $type]) {
                        $relations[] = [$point, $slug, GrammarRelationType::from($type)];
                    }
                }

                foreach ($data['vocabulary'] ?? [] as $i => $word) {
                    $this->word($level, $lesson, $word, $lesson->number * 100 + $i + 1);
                }
            }

            foreach ($relations as [$from, $slug, $type]) {
                $to = GrammarPoint::query()->where('slug', $slug)->first()
                    ?? throw new RuntimeException("Unknown related grammar [{$slug}] in [{$from->slug}].");
                $from->relatedGrammar()->syncWithoutDetaching([$to->id => ['type' => $type->value]]);
            }
        });
    }

    protected function level(): Level
    {
        return Level::query()->where('slug', static::LEVEL)->firstOrFail();
    }

    /** @return list<string> */
    public static function files(): array
    {
        $files = glob(database_path('content/'.static::LEVEL.'/bai-*.php')) ?: [];
        sort($files);

        return $files;
    }

    /** @param  array<string, mixed>  $data */
    private function lesson(Level $level, array $data): Lesson
    {
        return $this->upsert(Lesson::class, static::LEVEL."-bai-{$data['number']}", [
            'level_id' => $level->id,
            'number' => $data['number'],
            'title_vi' => $data['title_vi'],
            'title_ja' => $data['title_ja'] ?? null,
            'summary_vi' => $data['summary_vi'] ?? null,
            'sort_order' => $data['number'],
        ]);
    }

    /** @param  array<string, mixed>  $g */
    private function grammar(Lesson $lesson, array $g, int $order): GrammarPoint
    {
        $point = $this->upsert(GrammarPoint::class, $g['slug'], [
            'level_id' => $lesson->level_id,
            'lesson_id' => $lesson->id,
            'title_vi' => $g['title_vi'],
            'structure_ja' => $g['structure_ja'],
            'reading_hiragana' => $g['reading_hiragana'] ?? null,
            'romaji' => $g['romaji'] ?? null,
            'meaning_vi' => $g['meaning_vi'],
            'literal_meaning_vi' => $g['literal_meaning_vi'] ?? null,
            'function_vi' => $g['function_vi'] ?? null,
            'speaker_perspective_vi' => $g['speaker_perspective_vi'] ?? null,
            'sort_order' => $g['sort_order'] ?? 10 + $order,
        ]);

        // Rebuild child rows so re-running the seeder reflects edits to the data files.
        $point->sections()->delete();
        $point->formationRules()->delete();
        $point->components()->delete();
        $point->examples()->delete();
        $point->mistakes()->delete();
        $point->references()->delete();

        foreach ($g['sections'] as $key => $body) {
            $point->sections()->create(['section_key' => GrammarSectionKey::from($key), 'body_md' => $body]);
        }
        foreach ($g['rules'] ?? [] as $i => [$input, $pattern, $example, $note]) {
            $point->formationRules()->create(['input_form' => FormationInput::from($input), 'pattern' => $pattern, 'example_ja' => $example, 'note_vi' => $note, 'sort_order' => $i + 1]);
        }
        foreach ($g['components'] ?? [] as $i => [$text, $romaji, $role, $meaning, $explanation]) {
            $point->components()->create(['text_ja' => $text, 'romaji' => $romaji, 'role' => ComponentRole::from($role), 'meaning_vi' => $meaning, 'explanation_vi' => $explanation, 'sort_order' => $i + 1]);
        }
        foreach ($g['examples'] ?? [] as $i => [$sentence, $romaji, $translation, $note]) {
            $point->examples()->create(['sentence_ja' => $sentence, 'romaji' => $romaji, 'translation_vi' => $translation, 'note_vi' => $note, 'sort_order' => $i + 1]);
        }
        foreach ($g['mistakes'] ?? [] as $i => [$wrong, $correct, $explanation]) {
            $point->mistakes()->create(['wrong_ja' => $wrong, 'correct_ja' => $correct, 'explanation_vi' => $explanation, 'sort_order' => $i + 1]);
        }
        $point->references()->create([
            'source_title' => 'Minna no Nihongo Sơ cấp I/II (bản 2)',
            'locator' => "Bài {$lesson->number}",
            'note' => 'Chỉ dùng để đối chiếu trình tự bài học.',
            'sort_order' => 1,
        ]);

        return $point;
    }

    /** @param  array{0: string, 1: ?string, 2: string, 3: string, 4: string, 5: string, 6?: ?string, 7?: ?string, 8?: list<array{0: string, 1: string, 2: string}>}  $w */
    private function word(Level $level, Lesson $lesson, array $w, int $order): void
    {
        [$slug, $kanji, $hiragana, $romaji, $meaning, $type] = $w;
        $group = $w[6] ?? null;

        $word = $this->upsert(Vocabulary::class, $slug, [
            'level_id' => $level->id,
            'lesson_id' => $lesson->id,
            'kanji' => $kanji,
            'hiragana' => $hiragana,
            'romaji' => $romaji,
            'meaning_vi' => $meaning,
            'word_type' => WordType::from($type),
            'verb_group' => $group === null ? null : VerbGroup::from($group),
            'note_vi' => $w[7] ?? null,
            'sort_order' => $order,
        ]);

        $word->examples()->delete();
        foreach ($w[8] ?? [] as $i => [$sentence, $romajiEx, $translation]) {
            $word->examples()->create(['sentence_ja' => $sentence, 'romaji' => $romajiEx, 'translation_vi' => $translation, 'sort_order' => $i + 1]);
        }
    }

    /**
     * @template TModel of Level|Lesson|GrammarPoint|Vocabulary
     *
     * @param  class-string<TModel>  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    protected function upsert(string $model, string $slug, array $attributes): Model
    {
        $record = $model::query()->withTrashed()->firstOrNew(['slug' => $slug]);
        $record->fill($attributes);
        $record->markPublished();
        $record->deleted_at = null;
        $record->save();

        /** @var TModel $record */
        return $record;
    }
}
