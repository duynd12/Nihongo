<?php

declare(strict_types=1);

namespace App\Domain\Srs\Exceptions;

use RuntimeException;

/** The card was graded elsewhere (double click, second tab) since this answer was shown. */
final class CardConflict extends RuntimeException {}
