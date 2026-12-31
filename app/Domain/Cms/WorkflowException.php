<?php

declare(strict_types=1);

namespace App\Domain\Cms;

use RuntimeException;

/** A workflow step that is not allowed in the current state. Message is Vietnamese, shown to editors. */
final class WorkflowException extends RuntimeException
{
    /** @param list<string> $problems */
    public function __construct(string $message, public readonly array $problems = [])
    {
        parent::__construct($message);
    }
}
