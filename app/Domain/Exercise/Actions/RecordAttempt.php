<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Actions;

use App\Domain\Exercise\Enums\AttemptStatus;
use App\Domain\Exercise\Enums\ExerciseKind;
use App\Domain\Exercise\Grading\GraderRegistry;
use App\Domain\Exercise\Grading\InvalidResponse;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Exercise\Models\QuizAnswer;
use App\Domain\Exercise\Models\QuizAttempt;
use App\Domain\Progress\ProgressRecorder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Saved attempts for signed-in learners: start, answer (graded on the server and
 * stored once per question), finish (score computed from the stored answers).
 */
final class RecordAttempt
{
    public function __construct(
        private readonly GraderRegistry $graders,
        private readonly ProgressRecorder $progress,
    ) {}

    public function start(Exercise $exercise, User $user): QuizAttempt
    {
        return QuizAttempt::query()->create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'status' => AttemptStatus::InProgress,
            'max_score' => $exercise->questions()->count(),
            'started_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $response
     * @return array<string, mixed> the result for practice; for quizzes only that it was saved
     */
    public function answer(QuizAttempt $attempt, int $questionId, array $response, ?int $durationMs): array
    {
        $this->ensureOpen($attempt);

        $question = ExerciseQuestion::query()
            ->where('exercise_id', $attempt->exercise_id)
            ->with('options')
            ->find($questionId);
        if ($question === null) {
            throw ValidationException::withMessages(['question_id' => 'Câu hỏi không thuộc bài tập này.']);
        }

        try {
            $result = $this->graders->grade($question, $response);
        } catch (InvalidResponse $e) {
            throw ValidationException::withMessages(['response' => $e->getMessage()]);
        }

        // The first answer counts: answering again cannot improve the score.
        $answer = QuizAnswer::query()->firstOrCreate(
            ['quiz_attempt_id' => $attempt->id, 'exercise_question_id' => $question->id],
            ['response' => $response, 'is_correct' => $result->correct, 'duration_ms' => $durationMs],
        );
        if (! $answer->wasRecentlyCreated) {
            throw ValidationException::withMessages(['question_id' => 'Câu này đã được trả lời trong lượt làm này.']);
        }
        $this->progress->answered($attempt->user_id, $question->grammar_point_id ?? $attempt->exercise->grammar_point_id, $result->correct, now());

        return $attempt->exercise->kind === ExerciseKind::Quiz
            ? ['saved' => true]
            : $result->toArray();
    }

    /** @return array{score: int, max_score: int, results: array<int, array<string, mixed>>} */
    public function finish(QuizAttempt $attempt): array
    {
        $this->ensureOpen($attempt);

        return DB::transaction(function () use ($attempt) {
            $attempt = QuizAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->ensureOpen($attempt);

            $answers = $attempt->answers()->with('question.options')->get();
            $attempt->forceFill([
                'status' => AttemptStatus::Submitted,
                'score' => $answers->where('is_correct', true)->count(),
                'submitted_at' => now(),
            ])->save();

            // Re-grade stored responses so the reveal matches what was saved.
            $results = [];
            foreach ($answers as $answer) {
                try {
                    $reveal = $this->graders->grade($answer->question, $answer->response)->toArray();
                } catch (InvalidResponse) {
                    // The question was edited since (e.g. an option removed): keep the stored verdict.
                    $reveal = ['explanation_vi' => $answer->question->explanation_vi, 'answer' => null];
                }
                $results[$answer->exercise_question_id] = [...$reveal, 'correct' => $answer->is_correct];
            }

            return ['score' => $attempt->score, 'max_score' => $attempt->max_score, 'results' => $results];
        });
    }

    private function ensureOpen(QuizAttempt $attempt): void
    {
        if (! $attempt->isOpen()) {
            throw ValidationException::withMessages(['attempt' => 'Lượt làm này đã kết thúc.']);
        }
    }
}
