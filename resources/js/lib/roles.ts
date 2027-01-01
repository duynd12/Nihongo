import type { ComponentRole } from '@/types/content';

/**
 * One colour per grammatical role, used identically in component tables, example
 * highlighting and (Phase 2) diagram nodes, so learners can rely on colour meaning.
 * Class names are written out in full so Tailwind can find them.
 */
export const roleStyles: Record<ComponentRole, string> = {
    topic: 'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-700 dark:bg-sky-950 dark:text-sky-100',
    subject:
        'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-700 dark:bg-sky-950 dark:text-sky-100',
    actor: 'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-700 dark:bg-sky-950 dark:text-sky-100',
    receiver:
        'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-100',
    object: 'border-rose-300 bg-rose-50 text-rose-900 dark:border-rose-700 dark:bg-rose-950 dark:text-rose-100',
    predicate:
        'border-emerald-300 bg-emerald-50 text-emerald-900 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-100',
    action: 'border-emerald-300 bg-emerald-50 text-emerald-900 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-100',
    particle:
        'border-violet-300 bg-violet-50 text-violet-900 dark:border-violet-700 dark:bg-violet-950 dark:text-violet-100',
    copula: 'border-slate-300 bg-slate-50 text-slate-900 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100',
    auxiliary:
        'border-teal-300 bg-teal-50 text-teal-900 dark:border-teal-700 dark:bg-teal-950 dark:text-teal-100',
    modifier:
        'border-orange-300 bg-orange-50 text-orange-900 dark:border-orange-700 dark:bg-orange-950 dark:text-orange-100',
    place: 'border-lime-300 bg-lime-50 text-lime-900 dark:border-lime-700 dark:bg-lime-950 dark:text-lime-100',
    time: 'border-cyan-300 bg-cyan-50 text-cyan-900 dark:border-cyan-700 dark:bg-cyan-950 dark:text-cyan-100',
};

/** The same role colours as a CSS variable, for a thin line or dot instead of a filled box. */
export const roleAccents: Record<ComponentRole, string> = {
    topic: '[--role:var(--color-sky-400)]',
    subject: '[--role:var(--color-sky-400)]',
    actor: '[--role:var(--color-sky-400)]',
    receiver: '[--role:var(--color-amber-400)]',
    object: '[--role:var(--color-rose-400)]',
    predicate: '[--role:var(--color-emerald-400)]',
    action: '[--role:var(--color-emerald-400)]',
    particle: '[--role:var(--color-violet-400)]',
    copula: '[--role:var(--color-slate-400)]',
    auxiliary: '[--role:var(--color-teal-400)]',
    modifier: '[--role:var(--color-orange-400)]',
    place: '[--role:var(--color-lime-400)]',
    time: '[--role:var(--color-cyan-400)]',
};
