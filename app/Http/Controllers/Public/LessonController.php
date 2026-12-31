<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class LessonController extends Controller
{
    public function show(string $level, int $number, PublishedCurriculum $curriculum): Response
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

        return Inertia::render('public/Lesson', [...$data, 'seo' => $seo->toArray()]);
    }
}
