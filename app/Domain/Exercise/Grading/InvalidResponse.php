<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use RuntimeException;

/** The response does not fit the question (unknown option, missing tokens…). */
final class InvalidResponse extends RuntimeException {}
