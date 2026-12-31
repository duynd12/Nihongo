<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Models\ExerciseQuestion;

/**
 * Tokens of a sentence-order question as the browser sees them: shuffled, with ids
 * that reveal nothing about the correct position. Ids are an HMAC of the position
 * with the application key, so they cannot be recomputed from the public source.
 */
final class SentenceTokens
{
    /** @return list<array{id: string, text: string}> shuffled */
    public function forBrowser(ExerciseQuestion $question): array
    {
        $tokens = $this->tokens($question);
        $public = [];
        foreach ($tokens as $index => $text) {
            $public[] = ['id' => $this->id($question, $index), 'text' => $text];
        }

        usort($public, fn (array $a, array $b) => strcmp($a['id'], $b['id']));

        return $public;
    }

    /**
     * The token texts in the order the learner chose.
     *
     * @param  list<mixed>  $ids
     * @return list<string>
     *
     * @throws InvalidResponse unless the ids are exactly the question's tokens, each once
     */
    public function arrange(ExerciseQuestion $question, array $ids): array
    {
        $byId = [];
        foreach ($this->tokens($question) as $index => $text) {
            $byId[$this->id($question, $index)] = $text;
        }

        $seen = [];
        foreach ($ids as $id) {
            if (! is_string($id) || ! isset($byId[$id]) || isset($seen[$id])) {
                throw new InvalidResponse('Thứ tự không hợp lệ.');
            }
            $seen[$id] = true;
        }
        if (count($seen) !== count($byId)) {
            throw new InvalidResponse('Hãy dùng đủ tất cả các mảnh.');
        }

        return array_map(fn (string $id) => $byId[$id], $ids);
    }

    /** @return list<string> in the correct order */
    public function tokens(ExerciseQuestion $question): array
    {
        return array_values(array_filter((array) ($question->answer_spec['tokens'] ?? []), 'is_string'));
    }

    private function id(ExerciseQuestion $question, int $index): string
    {
        return substr(hash_hmac('sha256', "{$question->id}:{$question->uid}:{$index}", (string) config('app.key')), 0, 12);
    }
}
