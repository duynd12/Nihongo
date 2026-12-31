<?php

/*
| Spaced repetition settings (SM-2, Anki-style). See App\Domain\Srs\Scheduling\Sm2Scheduler
| for how each value is used.
*/
return [
    // Study days roll over at this local hour, so a late-night session still counts as "today".
    'timezone' => env('SRS_TIMEZONE', 'Asia/Ho_Chi_Minh'),
    'day_starts_at_hour' => 4,

    // How many never-seen cards a learner meets per study day.
    'new_cards_per_day' => (int) env('SRS_NEW_CARDS_PER_DAY', 20),

    // A learning card waiting less than this is shown early when nothing else is due.
    'learn_ahead_minutes' => 20,

    'learning_steps_minutes' => [1, 10],
    'relearning_steps_minutes' => [10],
    'graduating_interval_days' => 1,
    'easy_interval_days' => 4,

    'starting_ease' => 2.5,
    'minimum_ease' => 1.3,
    'hard_multiplier' => 1.2,
    'easy_bonus' => 1.3,
    // New interval after forgetting a review card, as a share of the old one (0 = start again at 1 day).
    'lapse_multiplier' => 0.0,
    'maximum_interval_days' => 36500,

    // A review card counts as "mastered" (progress pages) once its interval reaches this.
    'mastered_interval_days' => 21,
];
