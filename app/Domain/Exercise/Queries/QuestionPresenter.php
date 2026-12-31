<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Queries;

use App\Domain\Exercise\Enums\AnswerMode;
use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Exercise\Grading\SentenceTokens;
use App\Domain\Exercise\Models\ExerciseOption;
use App\Domain\Exercise\Models\ExerciseQuestion;

/**
 * A question as the browser may see it BEFORE it is answered: no correct flags,
 * no explanations, no accepted answers, and sentence tokens shuffled with opaque ids.
 * Everything else comes back only from a grader, after an answer.
 */
final class QuestionPresenter
{
    public function __construct(private readonly SentenceTokens $tokens) {}

    /**
     * Options in a stable but unguessable order, so the correct one is not always
     * first (editors tend to type it first). Error identification keeps the editor's
     * order, because its options are the parts of one sentence.
     *
     * @return array<int, array{uid: string, label_ja: string|null, label_vi: string|null}>
     */
    private function options(ExerciseQuestion $question): array
    {
        $options = $question->options->map(fn (ExerciseOption $o) => [
            'uid' => $o->uid,
            'label_ja' => $o->label_ja,
            'label_vi' => $o->label_vi,
        ])->values()->all();

        if ($question->type !== QuestionType::ErrorIdentification) {
            $key = (string) config('app.key');
            usort($options, fn (array $a, array $b) => strcmp(
                hash_hmac('sha256', "{$question->uid}:{$a['uid']}", $key),
                hash_hmac('sha256', "{$question->uid}:{$b['uid']}", $key),
            ));
        }

        return $options;
    }

    /** @return array<string, mixed> */
    public function present(ExerciseQuestion $question, int $number): array
    {
        $mode = $question->type->answerMode();
        $grammar = $question->relationLoaded('grammarPoint') ? $question->grammarPoint : null;

        return [
            'id' => $question->id,
            'number' => $number,
            'type' => $question->type->value,
            'type_label' => $question->type->label(),
            'mode' => $mode->value,
            'prompt_vi' => $question->prompt_vi,
            'content_ja' => $question->content_ja,
            'difficulty' => $question->difficulty,
            'options' => $mode === AnswerMode::Choice ? $this->options($question) : [],
            'tokens' => $mode === AnswerMode::Order ? $this->tokens->forBrowser($question) : [],
            'grammar' => $grammar === null ? null : [
                'structure_ja' => $grammar->structure_ja,
                'url' => route('grammar.show', $grammar->slug),
            ],
        ];
    }
}
