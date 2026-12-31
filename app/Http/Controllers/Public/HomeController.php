<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class HomeController extends Controller
{
    public function __invoke(PublishedCurriculum $curriculum): Response
    {
        $seo = SeoData::make(
            title: 'Nihongo Visual – Học tiếng Nhật bằng sơ đồ trực quan',
            description: 'Học ngữ pháp và từ vựng tiếng Nhật N5 cho người Việt mới bắt đầu, với giải thích dễ hiểu, sơ đồ trực quan và ví dụ có furigana.',
            canonical: route('home'),
        )->withJsonLd([
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => route('home'),
            'inLanguage' => 'vi',
        ]);

        return Inertia::render('public/Home', [
            'levels' => $curriculum->levels(),
            'seo' => $seo->toArray(),
        ]);
    }
}
