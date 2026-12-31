<?php

declare(strict_types=1);

namespace App\Domain\Srs\Exceptions;

use RuntimeException;

/** Review cards can only be graded once due; grading early would inflate intervals. */
final class CardNotDue extends RuntimeException {}
