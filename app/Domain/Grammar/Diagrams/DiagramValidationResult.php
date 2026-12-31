<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Diagrams;

final readonly class DiagramValidationResult
{
    /** @param  list<DiagramError>  $errors */
    public function __construct(public array $errors) {}

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    /** @return list<string> */
    public function codes(): array
    {
        return array_values(array_unique(array_map(fn (DiagramError $e) => $e->code, $this->errors)));
    }
}
