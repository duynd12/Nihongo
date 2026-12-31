<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Enums;

/** How a learner answers, and so which grader checks it. */
enum AnswerMode: string
{
    /** Pick one option (`{"option": "<uid>"}`). */
    case Choice = 'choice';

    /** Type text (`{"text": "..."}`), compared with the accepted answers after normalisation. */
    case Text = 'text';

    /** Arrange shuffled tokens (`{"order": ["t1", "t4", ...]}`). */
    case Order = 'order';
}
