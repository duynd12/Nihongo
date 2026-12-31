<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Shared\Seo\SeoData;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class LessonController extends Controller
{
    public function show(Request $request, string $level, int $number, PublishedCurriculum $curriculum, ReviewDeck $deck): Response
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
            'seo' => $seo->toArray(),
        ]);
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
