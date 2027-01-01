<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Kanji\Queries\PublishedKanji;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class KanjiController extends Controller
{
    public function index(PublishedKanji $kanji): Response
    {
        $seo = SeoData::make(
            title: 'Kanji N5 theo chủ đề',
            description: 'Kanji N5 chia theo chủ đề, có âm Hán Việt, âm on, âm kun, số nét, mẹo nhớ và từ ví dụ.',
            canonical: route('kanji.index'),
        )->breadcrumb('Kanji', route('kanji.index'));

        return Inertia::render('public/kanji/Index', [...$kanji->index(), 'seo' => $seo->toArray()]);
    }

    public function show(string $slug, PublishedKanji $kanji): Response
    {
        $data = $kanji->show($slug) ?? abort(404);
        $item = $data['kanji'];

        $seo = SeoData::make(
            title: "Kanji {$item['character']} ({$item['han_viet']}) – {$item['meaning_vi']}",
            description: "Kanji {$item['character']}, âm Hán Việt {$item['han_viet']}, nghĩa là {$item['meaning_vi']}. Cách đọc, {$item['stroke_count']} nét, mẹo nhớ và từ ví dụ.",
            canonical: $item['url'],
        )
            ->breadcrumb('Kanji', route('kanji.index'))
            ->breadcrumb($item['character'], $item['url']);

        return Inertia::render('public/kanji/Show', [...$data, 'seo' => $seo->toArray()]);
    }
}
