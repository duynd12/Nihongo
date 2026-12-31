<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class CourseController extends Controller
{
    public function show(string $course, PublishedCurriculum $curriculum): Response
    {
        $data = $curriculum->course($course) ?? abort(404);
        $info = $data['course'];

        $seo = SeoData::make(
            title: $info['seo_title'] ?? $info['title_vi'],
            description: $info['seo_description'] ?? $info['description_vi'] ?? $info['title_vi'],
            canonical: $info['url'],
        )->breadcrumb($info['title_vi'], $info['url']);

        return Inertia::render('public/Course', [...$data, 'seo' => $seo->toArray()]);
    }
}
