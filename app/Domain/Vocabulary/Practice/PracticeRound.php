<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Practice;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Models\GrammarExample;
use App\Domain\Grammar\Models\GrammarPoint;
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
 * what it needs (audio, an image, an example sentence containing the word). Sentence modes
 * use the recorded example sentences of the lesson's words and grammar.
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
            ->with(['audio', 'image', 'examples.audio'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Recorded example sentences of the lesson, each once.
     *
     * @param  Collection<int, Vocabulary>  $words
     * @return list<VocabularyExample|GrammarExample>
     */
    public function sentences(Lesson $lesson, Collection $words): array
    {
        $grammar = GrammarPoint::query()
            ->tap(fn (Builder $q) => PublicVisibility::grammar($q))
            ->where('lesson_id', $lesson->id)
            ->with('examples.audio')
            ->orderBy('sort_order')
            ->get();

        $recorded = [];
        foreach ([...$grammar, ...$words] as $owner) {
            foreach ($owner->examples as $example) {
                if ($example->audio !== null) {
                    $recorded[$example->sentence_ja] ??= $example;
                }
            }
        }

        return array_values($recorded);
    }

    /**
     * @param  Collection<int, Vocabulary>  $words
     * @param  list<VocabularyExample|GrammarExample>  $sentences
     * @return list<array{value: string, label: string, description: string, count: int, group: string}>
     */
    public function availableModes(Collection $words, int $poolSize, array $sentences = []): array
    {
        $modes = [];
        foreach (PracticeMode::cases() as $mode) {
            $count = $mode->usesSentences() ? count($sentences) : $this->eligible($mode, $words)->count();
            $choices = $mode->usesSentences() ? count($sentences) : $poolSize;

            if ($count > 0 && (! $mode->needsOptions() || $choices >= 2)) {
                $modes[] = ['value' => $mode->value, 'label' => $mode->label(), 'description' => $mode->description(), 'count' => $count, 'group' => $mode->group()->value];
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
     * @param  list<VocabularyExample|GrammarExample>  $sentences
     * @return list<array<string, mixed>>
     */
    public function build(PracticeMode $mode, Collection $words, Collection $pool, int $seed, array $sentences = []): array
    {
        $random = new Randomizer(new Mt19937($seed));
        if ($mode->usesSentences()) {
            return array_map(
                fn (VocabularyExample|GrammarExample $sentence) => $this->sentenceItem($mode, $sentence, $sentences, $random),
                array_slice($random->shuffleArray($sentences), 0, self::MAX_ITEMS),
            );
        }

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
            PracticeMode::Audio, PracticeMode::AudioMeaning, PracticeMode::Dictation, PracticeMode::SpeakWord => $word->audio !== null,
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
                'pitch_accent' => $word->pitch_accent,
            ],
            'sentence' => null,
            'prompt' => $this->prompt($mode, $word),
        ];

        if (! $mode->needsOptions()) {
            return [...$item, 'options' => [], 'answer' => null];
        }

        $byMeaning = in_array($mode, [PracticeMode::JapaneseToVietnamese, PracticeMode::AudioMeaning], true);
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

    /**
     * @param  list<VocabularyExample|GrammarExample>  $all
     * @return array<string, mixed>
     */
    private function sentenceItem(PracticeMode $mode, VocabularyExample|GrammarExample $sentence, array $all, Randomizer $random): array
    {
        $item = [
            'key' => $sentence->getTable().'-'.$sentence->id,
            'word' => null,
            'sentence' => [
                'sentence_ja' => $sentence->sentence_ja,
                'romaji' => $sentence->romaji,
                'translation_vi' => $sentence->translation_vi,
                'audio' => $sentence->publicAudio(),
            ],
            'prompt' => ['kind' => $mode === PracticeMode::SpeakSentence ? 'speak' : 'audio', 'audio_url' => $sentence->audio?->url()],
        ];

        if (! $mode->needsOptions()) {
            return [...$item, 'options' => [], 'answer' => null];
        }

        $others = array_values(array_unique(array_filter(
            array_map(fn (VocabularyExample|GrammarExample $other) => $other->translation_vi, $all),
            fn (string $translation) => $translation !== $sentence->translation_vi,
        )));
        $options = $random->shuffleArray([$sentence->translation_vi, ...array_slice($random->shuffleArray($others), 0, self::OPTIONS - 1)]);

        return [
            ...$item,
            'options' => array_map(fn (string $translation) => ['meaning_vi' => $translation], $options),
            'answer' => array_search($sentence->translation_vi, $options, true),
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
            PracticeMode::Audio, PracticeMode::AudioMeaning, PracticeMode::AudioSentence => ['kind' => 'audio', 'audio_url' => $word->audio?->url()],
            PracticeMode::Dictation => ['kind' => 'dictation', 'audio_url' => $word->audio?->url()],
            PracticeMode::SpeakWord, PracticeMode::SpeakSentence => ['kind' => 'speak', 'audio_url' => $word->audio?->url()],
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
