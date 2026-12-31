<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Diagrams;

use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Shared\Furigana\FuriganaParser;
use JsonException;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Opis\JsonSchema\Validator;

/**
 * Validates a diagram definition before it is saved or rendered, in two passes:
 *
 * 1. Structure, against the JSON Schema in resources/diagram-schemas (the same files
 *    the frontend validates with).
 * 2. Rules a schema cannot express: unique ids, links that point at real elements,
 *    valid furigana, tokens that spell the sentence, timelines that run forward.
 *
 * The rule set and error codes mirror resources/js/diagrams/validate.ts; both run
 * against tests/fixtures/diagrams/cases.json.
 *
 * The validator only checks consistency. It never decides whether the grammar is
 * right: that is the editor's job and the editorial review's.
 */
final class DiagramValidator
{
    public const string SchemaBaseUri = 'https://nihongo-visual.app/diagram-schemas/';

    /** Whitespace and punctuation ignored when comparing tokens with their sentence. */
    private const string IgnoredInSentence = '/[\s\x{3000}。、？！?!.,「」]/u';

    private ?Validator $schemaValidator = null;

    public function __construct(private readonly FuriganaParser $furigana) {}

    /** @param  array<mixed>  $definition */
    public function validate(DiagramType $type, array $definition): DiagramValidationResult
    {
        $errors = $this->schemaErrors($type, $definition);

        // Semantic rules assume the structure is right; skip them otherwise.
        if ($errors === []) {
            $errors = [
                ...$this->furiganaErrors($definition, ''),
                ...$this->semanticErrors($type, $definition),
            ];
        }

        return new DiagramValidationResult($errors);
    }

    /**
     * @param  array<mixed>  $definition
     *
     * @throws InvalidDiagram
     */
    public function assertValid(DiagramType $type, array $definition): void
    {
        $result = $this->validate($type, $definition);

        if (! $result->isValid()) {
            throw new InvalidDiagram($type, $result);
        }
    }

    /**
     * @param  array<mixed>  $definition
     * @return list<DiagramError>
     */
    private function schemaErrors(DiagramType $type, array $definition): array
    {
        try {
            // The schema validator works on decoded JSON (objects, not PHP arrays).
            $data = json_decode(json_encode($definition, JSON_THROW_ON_ERROR), flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return [new DiagramError('', DiagramError::Schema, $e->getMessage())];
        }

        $result = $this->schemaValidator()->validate($data, self::SchemaBaseUri.$type->value.'.json');

        if ($result->isValid()) {
            return [];
        }

        $errors = [];
        $error = $result->error();
        if ($error !== null) {
            foreach ((new ErrorFormatter)->format($error, true) as $path => $messages) {
                foreach ($messages as $message) {
                    $errors[] = new DiagramError((string) $path, DiagramError::Schema, (string) $message);
                }
            }
        }

        return $errors === [] ? [new DiagramError('', DiagramError::Schema, 'Invalid structure.')] : $errors;
    }

    /** resources/diagram-schemas, found without the container so unit tests stay light. */
    public static function schemaDirectory(): string
    {
        return dirname(__DIR__, 4).'/resources/diagram-schemas';
    }

    private function schemaValidator(): Validator
    {
        if ($this->schemaValidator === null) {
            $this->schemaValidator = new Validator;
            $this->schemaValidator->setMaxErrors(10);
            $this->schemaValidator->resolver()?->registerPrefix(self::SchemaBaseUri, self::schemaDirectory());
        }

        return $this->schemaValidator;
    }

    /**
     * Every string in the definition may carry furigana markup, so every string must
     * be well-formed markup.
     *
     * @param  array<mixed>  $node
     * @return list<DiagramError>
     */
    private function furiganaErrors(array $node, string $path): array
    {
        $errors = [];
        foreach ($node as $key => $value) {
            $childPath = "{$path}/{$key}";
            if (is_array($value)) {
                $errors = [...$errors, ...$this->furiganaErrors($value, $childPath)];
            } elseif (is_string($value) && ! $this->furigana->isValid($value)) {
                $errors[] = new DiagramError($childPath, DiagramError::InvalidFurigana, 'Furigana markup is incomplete: use {漢字|かんじ}.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<mixed>  $d
     * @return list<DiagramError>
     */
    private function semanticErrors(DiagramType $type, array $d): array
    {
        return match ($type) {
            DiagramType::ActionFlow => $this->uniqueIds([
                '/actor/id' => $d['actor']['id'],
                '/receiver/id' => $d['receiver']['id'],
                '/action/id' => $d['action']['id'],
                ...(isset($d['object']) ? ['/object/id' => $d['object']['id']] : []),
            ]),
            DiagramType::GrammarStructure => $this->graphErrors($d['slots'], 'slots', $d['links'] ?? [], 'links'),
            DiagramType::SentenceAnalysis => [
                ...$this->graphErrors($d['tokens'], 'tokens', $d['relations'] ?? [], 'relations'),
                ...$this->tokensSpellSentence($d),
            ],
            DiagramType::Timeline => [
                ...$this->graphErrors($d['events'], 'events', $d['connectors'] ?? [], 'connectors'),
                ...$this->timelineRunsForward($d),
            ],
            DiagramType::ConjugationFlow => $this->conjugationErrors($d),
            DiagramType::Comparison => $this->comparisonErrors($d),
        };
    }

    /**
     * @param  array<string, string>  $idsByPath
     * @return list<DiagramError>
     */
    private function uniqueIds(array $idsByPath): array
    {
        $errors = [];
        $seen = [];
        foreach ($idsByPath as $path => $id) {
            if (isset($seen[$id])) {
                $errors[] = new DiagramError($path, DiagramError::DuplicateId, "Id \"{$id}\" is used more than once.");
            }
            $seen[$id] = true;
        }

        return $errors;
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     * @param  list<array<string, mixed>>  $links
     * @return list<DiagramError>
     */
    private function graphErrors(array $nodes, string $nodesKey, array $links, string $linksKey): array
    {
        $ids = [];
        foreach ($nodes as $i => $node) {
            $ids["/{$nodesKey}/{$i}/id"] = (string) $node['id'];
        }

        return [...$this->uniqueIds($ids), ...$this->linkErrors($links, $linksKey, array_values($ids))];
    }

    /**
     * @param  list<array<string, mixed>>  $links
     * @param  list<string>  $ids
     * @return list<DiagramError>
     */
    private function linkErrors(array $links, string $linksKey, array $ids): array
    {
        $errors = [];
        foreach ($links as $i => $link) {
            foreach (['from', 'to'] as $end) {
                if (! in_array($link[$end], $ids, true)) {
                    $errors[] = new DiagramError("/{$linksKey}/{$i}/{$end}", DiagramError::UnknownReference, "No element with id \"{$link[$end]}\".");
                }
            }
            if ($link['from'] === $link['to']) {
                $errors[] = new DiagramError("/{$linksKey}/{$i}", DiagramError::SelfLink, 'A link must join two different elements.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<mixed>  $d
     * @return list<DiagramError>
     */
    private function tokensSpellSentence(array $d): array
    {
        $normalise = fn (string $markup): string => (string) preg_replace(self::IgnoredInSentence, '', $this->furigana->plainText($markup));

        $tokens = implode('', array_map(fn (array $t): string => $normalise($t['ja']), $d['tokens']));

        return $tokens === $normalise($d['sentence']['ja'])
            ? []
            : [new DiagramError('/tokens', DiagramError::TokensMismatch, 'The tokens, joined in order, must spell the sentence.')];
    }

    /**
     * @param  array<mixed>  $d
     * @return list<DiagramError>
     */
    private function timelineRunsForward(array $d): array
    {
        $position = array_flip(array_map(fn (array $e): string => $e['id'], $d['events']));
        $errors = [];
        foreach ($d['connectors'] ?? [] as $i => $connector) {
            $from = $position[$connector['from']] ?? null;
            $to = $position[$connector['to']] ?? null;
            if ($from !== null && $to !== null && $from >= $to) {
                $errors[] = new DiagramError("/connectors/{$i}", DiagramError::TimelineOrder, 'A connector must go from an earlier event to a later one.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<mixed>  $d
     * @return list<DiagramError>
     */
    private function conjugationErrors(array $d): array
    {
        $ids = [];
        foreach ($d['paths'] as $p => $path) {
            $ids["/paths/{$p}/id"] = $path['id'];
            $ids["/paths/{$p}/base/id"] = $path['base']['id'];
            foreach ($path['steps'] as $s => $step) {
                $ids["/paths/{$p}/steps/{$s}/result/id"] = $step['result']['id'];
            }
        }

        return $this->uniqueIds($ids);
    }

    /**
     * @param  array<mixed>  $d
     * @return list<DiagramError>
     */
    private function comparisonErrors(array $d): array
    {
        $itemIds = [];
        foreach ($d['items'] as $i => $item) {
            $itemIds["/items/{$i}/id"] = $item['id'];
        }
        $dimensionIds = [];
        foreach ($d['dimensions'] as $i => $dimension) {
            $dimensionIds["/dimensions/{$i}/id"] = $dimension['id'];
        }

        $errors = $this->uniqueIds([...$itemIds, ...$dimensionIds]);
        $items = array_values($itemIds);

        foreach ($d['dimensions'] as $i => $dimension) {
            foreach (array_keys($dimension['values']) as $key) {
                if (! in_array($key, $items, true)) {
                    $errors[] = new DiagramError("/dimensions/{$i}/values/{$key}", DiagramError::UnknownReference, "No item with id \"{$key}\".");
                }
            }
            foreach ($items as $item) {
                if (! array_key_exists($item, $dimension['values'])) {
                    $errors[] = new DiagramError("/dimensions/{$i}/values", DiagramError::MissingValue, "No value for item \"{$item}\".");
                }
            }
        }

        foreach ($d['examples'] ?? [] as $i => $example) {
            if (! in_array($example['item'], $items, true)) {
                $errors[] = new DiagramError("/examples/{$i}/item", DiagramError::UnknownReference, "No item with id \"{$example['item']}\".");
            }
        }

        return $errors;
    }
}
