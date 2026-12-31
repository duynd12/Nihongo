<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Actions;

use App\Domain\Exercise\Grading\GraderRegistry;
use App\Domain\Exercise\Grading\InvalidResponse;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use Illuminate\Validation\ValidationException;

/**
 * Grades answers without saving anything: used by guests. Practice exercises send
 * one answer at a time; quizzes send all answers at the end.
 */
final class CheckAnswers
{
    public function __construct(private readonly GraderRegistry $graders) {}

    /**
     * @param  list<array{question_id: int, response: array<string, mixed>}>  $answers
     * @return array<int, array<string, mixed>> results keyed by question id
     */
    public function handle(Exercise $exercise, array $answers): array
    {
        $questions = $exercise->questions->keyBy('id');
        $results = [];

        foreach ($answers as $index => $answer) {
            $question = $questions->get($answer['question_id']);
            if (! $question instanceof ExerciseQuestion) {
                throw ValidationException::withMessages(["answers.{$index}.question_id" => 'Câu hỏi không thuộc bài tập này.']);
            }

            try {
                $results[$question->id] = $this->graders->grade($question, $answer['response'])->toArray();
            } catch (InvalidResponse $e) {
                throw ValidationException::withMessages(["answers.{$index}.response" => $e->getMessage()]);
            }
        }

        return $results;
    }
}
