<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Practice;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Shared\Furigana\FuriganaParser;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Domain\Vocabulary\Models\VocabularyExample;
use App\Http\Resources\Content\VocabularySummaryResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Builds a self-check practice round for one lesson's words. Nothing is saved and the
 * words are already public, so the answer travels with each question and the browser
 * checks it; saved, graded learning goes through SRS reviews and exercises instead.
 *
 * Wrong options come from the same level, preferring the same word type, and never
 * repeat the correct meaning or spelling. A mode is offered only when enough words have
 * what it needs (audio, an image, an example sentence containing the word).
 */
final readonly class PracticeRound
{
    public const int MAX_ITEMS = 10;

    public const int OPTIONS = 4;

    public function __construct(private FuriganaParser $furigana) {}

    /** @return Collection<int, Vocabulary> public words of the lesson */
    public function words(Lesson $lesson): Collection
    {
        return Vocabulary::query()
            ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
            ->where('lesson_id', $lesson->id)
            ->with(['audio', 'image', 'examples'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  Collection<int, Vocabulary>  $words
     * @return list<array{value: string, label: string, description: string, count: int}>
     */
    public function availableModes(Collection $words, int $poolSize): array
    {
        $modes = [];
        foreach (PracticeMode::cases() as $mode) {
            $count = $this->eligible($mode, $words)->count();
            $needsOptions = $mode !== PracticeMode::Flashcard;

            if ($count > 0 && (! $needsOptions || $poolSize >= 2)) {
                $modes[] = ['value' => $mode->value, 'label' => $mode->label(), 'description' => $mode->description(), 'count' => $count];
            }
        }

        return $modes;
    }

    /** @return Collection<int, Vocabulary> words of the level that may appear as wrong options */
    public function pool(Lesson $lesson): Collection
    {
        return Vocabulary::query()
            ->tap(fn (Builder $q) => PublicVisibility::vocabulary($q))
            ->where('level_id', $lesson->level_id)
            ->get();
    }

    /**
     * @param  Collection<int, Vocabulary>  $words
     * @param  Collection<int, Vocabulary>  $pool
     * @return list<array<string, mixed>>
     */
    public function build(PracticeMode $mode, Collection $words, Collection $pool, int $seed): array
    {
        $random = new Randomizer(new Mt19937($seed));
        $chosen = $this->eligible($mode, $words)->values()->all();
        $chosen = array_slice($random->shuffleArray($chosen), 0, self::MAX_ITEMS);

        return array_map(fn (Vocabulary $word) => $this->item($mode, $word, $pool, $random), $chosen);
    }

    /**
     * @param  Collection<int, Vocabulary>  $words
     * @return Collection<int, Vocabulary>
     */
    private function eligible(PracticeMode $mode, Collection $words): Collection
    {
        return $words->filter(fn (Vocabulary $word) => match ($mode) {
            PracticeMode::Audio => $word->audio !== null,
            PracticeMode::Image => $word->image !== null,
            PracticeMode::Sentence => $this->sentenceFor($word) !== null,
            default => true,
        });
    }

    /**
     * @param  Collection<int, Vocabulary>  $pool
     * @return array<string, mixed>
     */
    private function item(PracticeMode $mode, Vocabulary $word, Collection $pool, Randomizer $random): array
    {
        $item = [
            'key' => $word->slug,
            'word' => [
                ...VocabularySummaryResource::make($word)->resolve(),
                'audio' => $word->publicAudio(),
            ],
            'prompt' => $this->prompt($mode, $word),
        ];

        if ($mode === PracticeMode::Flashcard) {
            return [...$item, 'options' => [], 'answer' => null];
        }

        $byMeaning = $mode === PracticeMode::JapaneseToVietnamese;
        $distractors = $this->distractors($word, $pool, $byMeaning, $random);
        $options = $random->shuffleArray([$word, ...$distractors]);

        return [
            ...$item,
            'options' => array_map(fn (Vocabulary $option) => $byMeaning
                ? ['meaning_vi' => $option->meaning_vi]
                : ['kanji' => $option->kanji, 'kana' => $option->kana()], $options),
            'answer' => array_search($word, $options, true),
        ];
    }

    /** @return array<string, mixed> */
    private function prompt(PracticeMode $mode, Vocabulary $word): array
    {
        return match ($mode) {
            PracticeMode::JapaneseToVietnamese, PracticeMode::Flashcard => [
                'kind' => 'word', 'kanji' => $word->kanji, 'kana' => $word->kana(),
            ],
            PracticeMode::VietnameseToJapanese => ['kind' => 'meaning', 'meaning_vi' => $word->meaning_vi],
            PracticeMode::Audio => ['kind' => 'audio', 'audio_url' => $word->audio?->url()],
            // The image description would give the answer away, so the image gets a neutral label.
            PracticeMode::Image => ['kind' => 'image', 'image' => [...(array) $word->image?->toPublicArray(), 'alt_vi' => 'Hình minh hoạ cho từ cần chọn']],
            PracticeMode::Sentence => ['kind' => 'sentence', ...(array) $this->sentenceFor($word)],
        };
    }

    /**
     * The first example sentence that contains the word as written, with it blanked out.
     *
     * @return array{blanked: string, sentence_ja: string, translation_vi: string}|null
     */
    private function sentenceFor(Vocabulary $word): ?array
    {
        foreach ($word->examples as $example) {
            /** @var VocabularyExample $example */
            $plain = $this->furigana->plainText($example->sentence_ja);

            foreach (array_filter([$word->kanji, $word->kana()]) as $form) {
                $at = mb_strpos($plain, $form);
                if ($at !== false) {
                    return [
                        'blanked' => mb_substr($plain, 0, $at).'＿＿＿'.mb_substr($plain, $at + mb_strlen($form)),
                        'sentence_ja' => $example->sentence_ja,
                        'translation_vi' => $example->translation_vi,
                    ];
                }
            }
        }

        return null;
    }

    /**
     * @param  Collection<int, Vocabulary>  $pool
     * @return list<Vocabulary>
     */
    private function distractors(Vocabulary $word, Collection $pool, bool $byMeaning, Randomizer $random): array
    {
        $seen = [$byMeaning ? $word->meaning_vi : $word->headword()];
        $candidates = $random->shuffleArray($pool->reject(fn (Vocabulary $v) => $v->id === $word->id)->values()->all());
        // Same word type first: "ăn" vs "uống" is a real choice, "ăn" vs "giáo viên" is not.
        usort($candidates, fn (Vocabulary $a, Vocabulary $b) => ($b->word_type === $word->word_type) <=> ($a->word_type === $word->word_type));

        $picked = [];
        foreach ($candidates as $candidate) {
            $key = $byMeaning ? $candidate->meaning_vi : $candidate->headword();
            if (in_array($key, $seen, true) || ($byMeaning === false && $candidate->kana() === $word->kana())) {
                continue;
            }
            $seen[] = $key;
            $picked[] = $candidate;
            if (count($picked) === self::OPTIONS - 1) {
                break;
            }
        }

        return $picked;
    }
}
