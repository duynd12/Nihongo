<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class LevelController extends Controller
{
    public function show(string $level, PublishedCurriculum $curriculum): Response
    {
        $data = $curriculum->level($level) ?? abort(404);
        $info = $data['level'];

        $seo = SeoData::make(
            title: $info['seo_title'] ?? "Tiếng Nhật {$info['code']} – {$info['title_vi']}",
            description: $info['seo_description'] ?? $info['description_vi'] ?? "Các bài học tiếng Nhật trình độ {$info['code']}.",
            canonical: $info['url'],
        )->breadcrumb($info['code'], $info['url']);

        $levels = array_map(fn (array $item) => [
            'code' => $item['code'],
            'slug' => $item['slug'],
            'count' => $item['lessons_count'] ?? 0,
            'url' => $item['url'],
        ], $curriculum->levels());

        return Inertia::render('public/Level', [...$data, 'levels' => $levels, 'seo' => $seo->toArray()]);
    }
}
