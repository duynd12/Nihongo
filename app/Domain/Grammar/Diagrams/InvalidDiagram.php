<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Diagrams;

use App\Domain\Grammar\Enums\DiagramType;
use RuntimeException;

final class InvalidDiagram extends RuntimeException
{
    public function __construct(
        public readonly DiagramType $type,
        public readonly DiagramValidationResult $result,
    ) {
        $first = $result->errors[0] ?? null;

        parent::__construct(sprintf(
            'Invalid %s diagram: %s',
            $type->value,
            $first === null ? 'unknown error' : "{$first->path}: {$first->message}",
        ));
    }
}
