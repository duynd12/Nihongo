<?php

declare(strict_types=1);

namespace App\Domain\Srs\Data;

use InvalidArgumentException;

/** The tunable numbers of the scheduler, read from config/srs.php. */
final readonly class SchedulingConfig
{
    /**
     * @param  list<int>  $learningSteps  minutes
     * @param  list<int>  $relearningSteps  minutes
     */
    public function __construct(
        public array $learningSteps = [1, 10],
        public array $relearningSteps = [10],
        public int $graduatingInterval = 1,
        public int $easyInterval = 4,
        public float $startingEase = 2.5,
        public float $minimumEase = 1.3,
        public float $hardMultiplier = 1.2,
        public float $easyBonus = 1.3,
        public float $lapseMultiplier = 0.0,
        public int $maximumInterval = 36500,
    ) {
        if ($learningSteps === [] || $relearningSteps === []) {
            throw new InvalidArgumentException('SRS needs at least one learning and one relearning step.');
        }

        foreach ([...$learningSteps, ...$relearningSteps] as $step) {
            if ($step < 1) {
                throw new InvalidArgumentException('SRS steps must be at least one minute.');
            }
        }

        if ($graduatingInterval < 1 || $easyInterval < $graduatingInterval || $minimumEase < 1.0
            || $startingEase < $minimumEase || $maximumInterval < $easyInterval) {
            throw new InvalidArgumentException('Inconsistent SRS intervals or ease settings.');
        }
    }

    public static function fromConfig(): self
    {
        /** @var array<string, mixed> $c */
        $c = config('srs');

        return new self(
            learningSteps: array_values(array_map('intval', (array) $c['learning_steps_minutes'])),
            relearningSteps: array_values(array_map('intval', (array) $c['relearning_steps_minutes'])),
            graduatingInterval: (int) $c['graduating_interval_days'],
            easyInterval: (int) $c['easy_interval_days'],
            startingEase: (float) $c['starting_ease'],
            minimumEase: (float) $c['minimum_ease'],
            hardMultiplier: (float) $c['hard_multiplier'],
            easyBonus: (float) $c['easy_bonus'],
            lapseMultiplier: (float) $c['lapse_multiplier'],
            maximumInterval: (int) $c['maximum_interval_days'],
        );
    }
}
