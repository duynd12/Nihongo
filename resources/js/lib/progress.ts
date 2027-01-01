import type { ActivityDay } from '@/types/progress';

/** 0 (nothing) to 4 (a lot): how strongly a day is coloured in the heatmap. */
export function activityLevel(total: number): 0 | 1 | 2 | 3 | 4 {
    if (total <= 0) {
        return 0;
    }

    if (total < 5) {
        return 1;
    }

    if (total < 15) {
        return 2;
    }

    return total < 30 ? 3 : 4;
}

/**
 * Splits consecutive days (oldest first) into Monday-first weeks for a heatmap.
 * The first week is padded with nulls so every column starts on Monday.
 */
export function heatmapWeeks(days: ActivityDay[]): (ActivityDay | null)[][] {
    if (days.length === 0) {
        return [];
    }

    const cells: (ActivityDay | null)[] = [
        ...Array<null>(days[0].weekday).fill(null),
        ...days,
    ];
    const weeks: (ActivityDay | null)[][] = [];
    for (let i = 0; i < cells.length; i += 7) {
        weeks.push(cells.slice(i, i + 7));
    }

    return weeks;
}

const weekdayNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

export function weekdayLabel(weekday: number): string {
    return weekdayNames[weekday] ?? '';
}

/** "10/3" style short date for Vietnamese readers. */
export function shortDate(iso: string): string {
    const [, month, day] = iso.split('-').map(Number);

    return `${day}/${month}`;
}
