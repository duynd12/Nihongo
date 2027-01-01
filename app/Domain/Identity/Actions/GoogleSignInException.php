<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use RuntimeException;

/** The Google account cannot be used to sign in; the message is shown to the user. */
final class GoogleSignInException extends RuntimeException {}
