export type StreakInfo = {
    current: number;
    longest: number;
    active_today: boolean;
};

export type ActivityDay = {
    date: string;
    /** 0 = Monday … 6 = Sunday. */
    weekday: number;
    total: number;
    today: boolean;
};

export type LessonProgressLink = {
    number: number;
    title_vi: string;
    level_code: string;
    url: string;
};

export type GrammarProgress = {
    structure_ja: string;
    meaning_vi: string;
    url: string;
    views: number;
    correct: number;
    wrong: number;
    /** Percent correct, null before any answer. */
    accuracy: number | null;
    weak: boolean;
};

export type AttemptSummary = {
    title_vi: string;
    kind: 'practice' | 'quiz';
    url: string;
    score: number;
    max_score: number;
    submitted_at: string | null;
};

export type DeckSummary = { words: number; mastered: number };
