import { describe, expect, it } from 'vite-plus/test';
import { activityLevel, heatmapWeeks, shortDate } from '@/lib/progress';
import type { ActivityDay } from '@/types/progress';

const day = (date: string, weekday: number, total = 0): ActivityDay => ({
    date,
    weekday,
    total,
    today: false,
});

describe('progress helpers', () => {
    it('buckets activity into heatmap levels', () => {
        expect([0, 1, 4, 5, 14, 15, 29, 30, 200].map(activityLevel)).toEqual([
            0, 1, 1, 2, 2, 3, 3, 4, 4,
        ]);
    });

    it('pads the first week so every column starts on Monday', () => {
        // Wednesday to the next Tuesday: 7 days over two columns.
        const days = [
            day('2026-03-11', 2),
            day('2026-03-12', 3),
            day('2026-03-13', 4),
            day('2026-03-14', 5),
            day('2026-03-15', 6),
            day('2026-03-16', 0),
            day('2026-03-17', 1, 3),
        ];
        const weeks = heatmapWeeks(days);

        expect(weeks).toHaveLength(2);
        expect(weeks[0].slice(0, 2)).toEqual([null, null]);
        expect(weeks[0][2]?.date).toBe('2026-03-11');
        expect(weeks[1].map((d) => d?.date)).toEqual([
            '2026-03-16',
            '2026-03-17',
        ]);
        expect(heatmapWeeks([])).toEqual([]);
    });

    it('formats short Vietnamese dates', () => {
        expect(shortDate('2026-03-05')).toBe('5/3');
    });
});
