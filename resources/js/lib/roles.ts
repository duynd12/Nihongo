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

/** The same role colours as a line under a pattern part, for the dark grammar header. */
export const roleUnderlines: Record<ComponentRole, string> = {
    topic: 'after:border-sky-300',
    subject: 'after:border-sky-300',
    actor: 'after:border-sky-300',
    receiver: 'after:border-amber-300',
    object: 'after:border-rose-300',
    predicate: 'after:border-emerald-300',
    action: 'after:border-emerald-300',
    particle: 'after:border-violet-300',
    copula: 'after:border-slate-300',
    auxiliary: 'after:border-teal-300',
    modifier: 'after:border-orange-300',
    place: 'after:border-lime-300',
    time: 'after:border-cyan-300',
};
