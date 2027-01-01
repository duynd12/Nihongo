<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Grammar\Queries\PublishedGrammar;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Progress\ProgressRecorder;
use App\Domain\Shared\Furigana\FuriganaParser;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class GrammarController extends Controller
{
    public function index(Request $request, PublishedGrammar $grammar, PublishedCurriculum $curriculum): Response
    {
        $list = LevelList::fromRequest($request, $curriculum, 'grammar.index', 'grammar_points_count');

        $seo = SeoData::make(
            title: trim("Ngữ pháp tiếng Nhật {$list->code()}").' – giải thích dễ hiểu cho người Việt',
            description: trim("Danh sách mẫu ngữ pháp tiếng Nhật {$list->code()}").' theo từng bài, giải thích bằng tiếng Việt với ví dụ có furigana.',
            canonical: $list->url(),
        )->breadcrumb('Ngữ pháp', route('grammar.index'));

        return Inertia::render('public/grammar/Index', [
            'grammar' => $list->level === null ? [] : $grammar->index($list->level['slug']),
            ...$list->props(),
            'seo' => $seo->toArray(),
        ]);
    }

    public function show(Request $request, string $slug, PublishedGrammar $grammar, FuriganaParser $furigana, ProgressRecorder $progress): Response
    {
        $data = $grammar->show($slug) ?? abort(404);

        $user = $request->user();
        if ($user !== null && $user->can(Permission::TrackProgress->value)) {
            $id = GrammarPoint::query()->where('slug', $slug)->value('id');
            if ($id !== null) {
                $progress->viewedGrammar((int) $user->getAuthIdentifier(), (int) $id, CarbonImmutable::now());
            }
        }

        $point = $data['grammar'];
        $structure = $furigana->plainText($point['structure_ja']);

        $seo = SeoData::make(
            title: $data['seo_title'] ?? "Ngữ pháp {$structure}: {$point['meaning_vi']}",
            description: $data['seo_description'] ?? "{$structure} – {$point['meaning_vi']}. Giải thích cách dùng, trợ từ, ví dụ và lỗi hay gặp.",
            canonical: $point['url'],
        )
            ->breadcrumb('Ngữ pháp', route('grammar.index'))
            ->breadcrumb($structure, $point['url'])
            ->withJsonLd([
                '@type' => 'LearningResource',
                'name' => "{$structure} – {$point['meaning_vi']}",
                'description' => $point['meaning_vi'],
                'url' => $point['url'],
                'inLanguage' => 'vi',
                'learningResourceType' => 'Grammar explanation',
                'educationalLevel' => "JLPT {$point['level']['code']}",
                'teaches' => $structure,
                'dateModified' => $point['updated_at'],
            ]);

        return Inertia::render('public/grammar/Show', [
            'grammar' => $point,
            'exercises' => $data['exercises'],
            'seo' => $seo->toArray(),
        ]);
    }
}
