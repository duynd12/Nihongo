<?php

declare(strict_types=1);

namespace App\Domain\Media\Enums;

enum MediaKind: string
{
    case Audio = 'audio';
    case Image = 'image';
}
