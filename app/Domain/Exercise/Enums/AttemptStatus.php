<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Enums;

enum AttemptStatus: string
{
    case InProgress = 'in_progress';
    case Submitted = 'submitted';
}
