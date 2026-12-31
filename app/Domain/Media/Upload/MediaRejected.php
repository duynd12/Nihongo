<?php

declare(strict_types=1);

namespace App\Domain\Media\Upload;

use RuntimeException;

/** The upload is not an acceptable image or audio file; the message is shown to editors. */
final class MediaRejected extends RuntimeException {}
