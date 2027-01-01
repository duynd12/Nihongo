<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Progress\ProgressRecorder;
use App\Domain\Shared\Seo\SeoData;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

final class LessonController extends Controller
{
    public function show(Request $request, string $level, int $number, PublishedCurriculum $curriculum, ReviewDeck $deck, ProgressRecorder $progress): Response
    {
        $data = $curriculum->lesson($level, $number) ?? abort(404);
        $lesson = $data['lesson'];

        $seo = SeoData::make(
            title: $lesson['seo_title'] ?? "Bài {$lesson['number']}: {$lesson['title_vi']} ({$data['level']['code']})",
            description: $lesson['seo_description'] ?? $lesson['summary_vi'] ?? $lesson['title_vi'],
            canonical: $lesson['url'],
        )
            ->breadcrumb($data['level']['code'], $data['level']['url'])
            ->breadcrumb("Bài {$lesson['number']}", $lesson['url']);

        $hasWords = $data['vocabulary'] !== [];

        return Inertia::render('public/Lesson', [
            ...$data,
            'practice_url' => $hasWords ? route('vocabulary.practice', [$level, $number]) : null,
            // Personal, so outside the shared page cache.
            'review' => $hasWords ? $this->review($request, $deck, $level, $number) : null,
            'progress' => $this->progress($request, $deck, $progress, $level, $number),
            'seo' => $seo->toArray(),
        ]);
    }

    /**
     * Records the visit for learners and tells the page whether the lesson is finished.
     *
     * @return array{completed: bool, complete_url: string}|null
     */
    private function progress(Request $request, ReviewDeck $deck, ProgressRecorder $progress, string $level, int $number): ?array
    {
        $user = $request->user();
        if ($user === null || ! $user->can(Permission::TrackProgress->value)) {
            return null;
        }

        $lessonId = $deck->lessonId($level, $number);
        if ($lessonId === null) {
            return null;
        }

        $userId = (int) $user->getAuthIdentifier();
        $progress->viewedLesson($userId, $lessonId, CarbonImmutable::now());

        return [
            'completed' => DB::table('user_lesson_progress')->where('user_id', $userId)->where('lesson_id', $lessonId)->whereNotNull('completed_at')->exists(),
            'complete_url' => route('lessons.complete', [$level, $number]),
        ];
    }

    /** @return array<string, mixed>|null */
    private function review(Request $request, ReviewDeck $deck, string $level, int $number): ?array
    {
        $user = $request->user();
        if ($user === null || ! $user->can(Permission::TrackProgress->value)) {
            return null;
        }

        $ids = $deck->lessonWordIds($level, $number) ?? [];

        return [
            'in_deck' => $deck->countInDeck((int) $user->getAuthIdentifier(), $ids),
            'total' => count($ids),
            'add_url' => route('review.add-lesson', [$level, $number]),
            'review_url' => route('review.index'),
        ];
    }
}
