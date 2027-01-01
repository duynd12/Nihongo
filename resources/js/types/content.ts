import type { DiagramPayload } from '@/diagrams/types';

/** Shapes of the content props sent by the public controllers (app/Http/Resources/Content). */

export type Seo = {
    title: string;
    description: string;
    canonical: string;
    robots: string;
    breadcrumbs: { name: string; url: string }[];
    jsonLd: Record<string, unknown>[];
};

export type LevelSummary = {
    code: string;
    slug: string;
    title_vi: string;
    description_vi: string | null;
    url: string;
    lessons_count?: number;
    grammar_points_count?: number;
    vocabulary_count?: number;
    kanji_count?: number;
};

/** One entry of the N5 / N4 switcher; count is what the current page lists. */
export type LevelLink = {
    code: string;
    slug: string;
    count: number;
    url: string;
};

export type LessonSummary = {
    number: number;
    slug: string;
    title_ja: string | null;
    title_vi: string;
    summary_vi: string | null;
    url: string;
    grammar_points_count?: number;
    vocabulary_count?: number;
};

export type LessonLink = {
    number: number;
    title_vi: string;
    url: string;
    /** Set on previous/next links, which can cross into another level. */
    level_code?: string;
};

export type GrammarSummary = {
    slug: string;
    title_vi: string;
    structure_ja: string;
    romaji: string | null;
    meaning_vi: string;
    url: string;
    level_code?: string;
    lesson_number?: number | null;
};

export type ComponentRole =
    | 'topic'
    | 'subject'
    | 'actor'
    | 'receiver'
    | 'object'
    | 'predicate'
    | 'action'
    | 'particle'
    | 'copula'
    | 'auxiliary'
    | 'modifier'
    | 'place'
    | 'time';

export type GrammarDetail = {
    slug: string;
    title_vi: string;
    structure_ja: string;
    reading_hiragana: string | null;
    romaji: string | null;
    meaning_vi: string;
    literal_meaning_vi: string | null;
    function_vi: string | null;
    speaker_perspective_vi: string | null;
    url: string;
    level: { code: string; title_vi: string; url: string };
    lesson: LessonLink | null;
    sections: {
        key: string;
        position: number;
        heading: string;
        /** Server-rendered, sanitized Markdown; null when only structured data exists. */
        html: string | null;
    }[];
    formation_rules: {
        input_form: string;
        input_label: string;
        pattern: string;
        example_ja: string | null;
        note_vi: string | null;
    }[];
    components: {
        text_ja: string;
        romaji: string | null;
        role: ComponentRole;
        role_label: string;
        meaning_vi: string;
        explanation_vi: string | null;
    }[];
    examples: Example[];
    mistakes: {
        wrong_ja: string;
        correct_ja: string;
        explanation_vi: string;
    }[];
    diagrams: DiagramPayload[];
    comparisons: ComparisonLink[];
    role_labels: Record<ComponentRole, string>;
    related: (GrammarSummary & { relation: string | null })[];
    references: {
        source_title: string;
        locator: string | null;
        note: string | null;
    }[];
    updated_at: string | null;
};

/** An uploaded image or audio file, as public pages receive it. */
export type MediaRef = {
    id: number;
    kind: 'audio' | 'image';
    url: string;
    alt_vi: string | null;
    mime_type: string;
    width: number | null;
    height: number | null;
};

export type Example = {
    sentence_ja: string;
    romaji: string | null;
    translation_vi: string;
    note_vi?: string | null;
    audio?: MediaRef | null;
};

export type VocabularySummary = {
    slug: string;
    kanji: string | null;
    hiragana: string | null;
    katakana: string | null;
    romaji: string;
    meaning_vi: string;
    word_type: string;
    word_type_label: string;
    /** Null when there is no recording; absent where the page does not load audio. */
    audio?: MediaRef | null;
    url: string;
};

export type VocabularyDetail = VocabularySummary & {
    verb_group: string | null;
    verb_group_label: string | null;
    pitch_accent: string | null;
    note_vi: string | null;
    audio: MediaRef | null;
    image: MediaRef | null;
    level: { code: string; url: string };
    lesson: LessonLink | null;
    examples: Example[];
    related: (VocabularySummary & { relation: string | null })[];
};

export type PageMeta = {
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
};

export type ComparisonLink = { slug: string; title_vi: string; url: string };

export type ComparisonDetail = {
    slug: string;
    title_vi: string;
    summary_vi: string;
    /** Server-rendered, sanitized Markdown. */
    html: string | null;
    url: string;
    level: { code: string; url: string };
    diagram: DiagramPayload<'comparison'> | null;
    grammar: GrammarSummary[];
    grammar_urls: Record<string, string>;
    updated_at: string | null;
};

/** A link to an exercise from a lesson or grammar page. */
export type ExerciseLink = {
    slug: string;
    title_vi: string;
    kind_label: string;
    questions_count: number;
    url: string;
};

export type AnswerMode = 'choice' | 'text' | 'order';

/** A question as shown before answering: it never contains the answer. */
export type ExerciseQuestion = {
    id: number;
    number: number;
    type: string;
    type_label: string;
    mode: AnswerMode;
    prompt_vi: string;
    content_ja: string | null;
    difficulty: number;
    options: {
        uid: string;
        label_ja: string | null;
        label_vi: string | null;
    }[];
    tokens: { id: string; text: string }[];
    grammar: { structure_ja: string; url: string } | null;
};

export type ExerciseDetail = {
    id: number;
    slug: string;
    title_vi: string;
    description_vi: string | null;
    kind: 'practice' | 'quiz';
    kind_label: string;
    is_public_for_guests: boolean;
    url: string;
    level: { code: string; url: string };
    lesson: LessonLink | null;
    grammar: { structure_ja: string; url: string } | null;
    questions: ExerciseQuestion[];
    updated_at: string | null;
};

export type ExerciseResponse =
    | { option: string }
    | { text: string }
    | { order: string[] };

/** What the server reveals once a question is answered. */
export type GradeResult = {
    correct: boolean;
    explanation_vi: string;
    answer:
        | {
              mode: 'choice';
              chosen: string;
              correct_option: string | null;
              options: {
                  uid: string;
                  is_correct: boolean;
                  why_vi: string | null;
              }[];
          }
        | { mode: 'text'; given: string; accepted: string[] }
        | {
              mode: 'order';
              given: string[];
              sentence: string;
              also_accept: string[];
          }
        | null;
};

export type KanjiSummary = {
    slug: string;
    character: string;
    han_viet: string;
    meaning_vi: string;
    url: string;
};

export type KanjiGroup = {
    topic: string;
    label: string;
    kanji: KanjiSummary[];
};

export type KanjiDetail = KanjiSummary & {
    on_readings: string[];
    kun_readings: string[];
    stroke_count: number;
    topic_label: string;
    /** Server-rendered, sanitized Markdown. */
    mnemonic_html: string | null;
    note_vi: string | null;
    level: { code: string; url: string };
    words: { word_ja: string; romaji: string | null; meaning_vi: string }[];
};
