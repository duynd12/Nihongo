<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Exercise\Actions\CheckAnswers;
use App\Domain\Exercise\Actions\RecordAttempt;
use App\Domain\Exercise\Enums\AttemptStatus;
use App\Domain\Exercise\Models\QuizAttempt;
use App\Domain\Exercise\Queries\PublishedExercises;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Exercise\CheckAnswersRequest;
use App\Http\Requests\Exercise\SubmitAnswerRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class ExerciseController extends Controller
{
    public function show(Request $request, string $slug, PublishedExercises $exercises): Response
    {
        $data = $exercises->show($slug) ?? abort(404);
        $exercise = $data['exercise'];

        $seo = SeoData::make(
            title: $data['seo_title'] ?? "{$exercise['title_vi']} – bài tập tiếng Nhật",
            description: $data['seo_description'] ?? ($exercise['description_vi'] ?? "Bài tập {$exercise['level']['code']} có giải thích bằng tiếng Việt."),
            canonical: $exercise['url'],
        )
            ->breadcrumb("JLPT {$exercise['level']['code']}", $exercise['level']['url'])
            ->breadcrumb($exercise['title_vi'], $exercise['url'])
            ->withJsonLd([
                '@type' => 'LearningResource',
                'name' => $exercise['title_vi'],
                'url' => $exercise['url'],
                'inLanguage' => 'vi',
                'learningResourceType' => 'Exercise',
                'educationalLevel' => "JLPT {$exercise['level']['code']}",
                'dateModified' => $exercise['updated_at'],
            ]);

        $user = $request->user();
        $last = $user === null ? null : QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('exercise_id', $exercise['id'])
            ->where('status', AttemptStatus::Submitted)
            ->latest('submitted_at')
            ->first(['score', 'max_score', 'submitted_at']);

        return Inertia::render('public/exercise/Show', [
            'exercise' => $exercise,
            'seo' => $seo->toArray(),
            'saves_progress' => $user !== null,
            'last_attempt' => $last === null ? null : [
                'score' => $last->score,
                'max_score' => $last->max_score,
                'submitted_at' => $last->submitted_at?->toIso8601String(),
            ],
        ]);
    }

    /** Stateless grading for guests (nothing is stored). */
    public function check(CheckAnswersRequest $request, string $slug, PublishedExercises $exercises, CheckAnswers $check): JsonResponse
    {
        $exercise = $exercises->forGrading($slug) ?? abort(404);
        abort_if(! $exercise->is_public_for_guests && $request->user() === null, 401, 'Hãy đăng nhập để làm bài này.');

        return response()->json(['results' => $check->handle($exercise, $request->answers())]);
    }

    public function start(Request $request, string $slug, PublishedExercises $exercises, RecordAttempt $attempts): JsonResponse
    {
        $exercise = $exercises->forGrading($slug) ?? abort(404);
        $attempt = $attempts->start($exercise, $request->user());

        return response()->json(['attempt' => ['id' => $attempt->id]], 201);
    }

    public function answer(SubmitAnswerRequest $request, QuizAttempt $attempt, RecordAttempt $attempts): JsonResponse
    {
        return response()->json(['result' => $attempts->answer(
            $attempt,
            (int) $request->validated('question_id'),
            (array) $request->validated('response'),
            $request->validated('duration_ms'),
        )]);
    }

    public function finish(Request $request, QuizAttempt $attempt, RecordAttempt $attempts): JsonResponse
    {
        Gate::authorize('update', $attempt);

        return response()->json($attempts->finish($attempt));
    }
}
