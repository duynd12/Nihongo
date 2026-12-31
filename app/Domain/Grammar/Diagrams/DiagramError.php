<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Diagrams;

/**
 * One problem found in a diagram definition. `code` is stable and shared with the
 * frontend validator (resources/js/diagrams/validate.ts); `message` is for editors.
 */
final readonly class DiagramError
{
    public const string Schema = 'schema';

    public const string DuplicateId = 'duplicate_id';

    public const string UnknownReference = 'unknown_reference';

    public const string SelfLink = 'self_link';

    public const string MissingValue = 'missing_value';

    public const string InvalidFurigana = 'invalid_furigana';

    public const string TokensMismatch = 'tokens_mismatch';

    public const string TimelineOrder = 'timeline_order';

    public function __construct(
        public string $path,
        public string $code,
        public string $message,
    ) {}

    /** @return array{path: string, code: string, message: string} */
    public function toArray(): array
    {
        return ['path' => $this->path, 'code' => $this->code, 'message' => $this->message];
    }
}
