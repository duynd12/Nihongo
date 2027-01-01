<?php

declare(strict_types=1);

namespace App\Http\Controllers\Learner;

use App\Domain\Progress\ProgressRecorder;
use App\Domain\Progress\ProgressSummary;
use App\Domain\Shared\Seo\SeoData;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** The learner's dashboard, progress page and "lesson finished" toggle. Always the signed-in user's own data. */
final class ProgressController extends Controller
{
    public function __construct(private readonly ProgressSummary $summary) {}

    public function dashboard(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            ...$this->summary->dashboard($this->userId($request), CarbonImmutable::now()),
            'review_url' => route('review.index'),
            'progress_url' => route('progress.index'),
        ]);
    }

    public function index(Request $request): Response
    {
        $seo = SeoData::make(
            title: 'Tiến độ học',
            description: 'Bài đã học, ngữ pháp đã xem, từ đã thuộc và chuỗi ngày học của bạn.',
            canonical: route('progress.index'),
            indexable: false,
        )->breadcrumb('Tiến độ học', route('progress.index'));

        return Inertia::render('learner/Progress', [
            ...$this->summary->page($this->userId($request), CarbonImmutable::now()),
            'seo' => $seo->toArray(),
        ]);
    }

    public function completeLesson(Request $request, string $level, int $number, ReviewDeck $deck, ProgressRecorder $progress): JsonResponse
    {
        $lessonId = $deck->lessonId($level, $number) ?? abort(404);
        $completed = $request->validate(['completed' => ['required', 'boolean']])['completed'];

        $progress->completeLesson($this->userId($request), $lessonId, (bool) $completed, CarbonImmutable::now());

        return response()->json(['completed' => (bool) $completed]);
    }

    private function userId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }
}
