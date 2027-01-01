import type { Example, MediaRef, VocabularySummary } from '@/types/content';

export type RatingValue = 'again' | 'hard' | 'good' | 'easy';

export type ReviewCard = {
    id: number;
    direction: 'ja_vi' | 'vi_ja';
    direction_label: string;
    asks_for_japanese: boolean;
    state: string;
    state_label: string;
    review_count: number;
    word: VocabularySummary & {
        audio: MediaRef | null;
        image: MediaRef | null;
        example: {
            sentence_ja: string;
            romaji: string | null;
            translation_vi: string;
        } | null;
    };
    ratings: { value: RatingValue; label: string; interval: string }[];
};

export type ReviewCounts = {
    learning: number;
    review: number;
    new: number;
    total: number;
};

export type ReviewSession = {
    card: ReviewCard | null;
    counts: ReviewCounts;
    message?: string;
};

/** Personal deck state shown on lesson and word pages (null for guests). */
export type DeckStatus = {
    in_deck: number | boolean;
    total?: number;
    add_url: string;
    /** Word pages only: takes the word out of review again. */
    remove_url?: string;
    review_url: string;
};

export type PracticeModeOption = {
    value: string;
    label: string;
    description: string;
    count: number;
    /** Value of the practice tab it belongs to. */
    group: string;
};

export type PracticePrompt =
    | { kind: 'word'; kanji: string | null; kana: string }
    | { kind: 'meaning'; meaning_vi: string }
    | { kind: 'audio' | 'dictation' | 'speak'; audio_url: string }
    | { kind: 'image'; image: MediaRef }
    | {
          kind: 'sentence';
          blanked: string;
          sentence_ja: string;
          translation_vi: string;
      };

export type PracticeOption =
    | { meaning_vi: string }
    | { kanji: string | null; kana: string };

export type PracticeItem = {
    key: string;
    /** Exactly one of word and sentence is set. */
    word: (VocabularySummary & { pitch_accent: string | null }) | null;
    sentence: Example | null;
    prompt: PracticePrompt;
    options: PracticeOption[];
    answer: number | null;
};
