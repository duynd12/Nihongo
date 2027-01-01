<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Queries\PublishedCurriculum;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Shared\Seo\SeoData;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Domain\Vocabulary\Queries\PublishedVocabulary;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class VocabularyController extends Controller
{
    public function index(Request $request, PublishedVocabulary $vocabulary, PublishedCurriculum $curriculum): Response
    {
        $list = LevelList::fromRequest($request, $curriculum, 'vocabulary.index', 'vocabulary_count');
        $page = max(1, (int) $request->integer('page', 1));
        $result = $vocabulary->index($list->level['slug'] ?? '', $page);

        if ($page > 1 && $page > $result['meta']['last_page']) {
            abort(404);
        }

        $seo = SeoData::make(
            title: trim("Từ vựng tiếng Nhật {$list->code()}").($page > 1 ? " – trang {$page}" : ''),
            description: trim("Từ vựng tiếng Nhật {$list->code()}").' theo từng bài với hiragana, romaji, nghĩa tiếng Việt và câu ví dụ.',
            canonical: $list->url($page === 1 ? [] : ['page' => $page]),
        )->breadcrumb('Từ vựng', route('vocabulary.index'));

        return Inertia::render('public/vocabulary/Index', [...$result, ...$list->props(), 'seo' => $seo->toArray()]);
    }

    public function show(Request $request, string $slug, PublishedVocabulary $vocabulary, ReviewDeck $deck): Response
    {
        $data = $vocabulary->show($slug) ?? abort(404);
        $word = $data['word'];
        $headword = $word['kanji'] ?? $word['hiragana'] ?? $word['katakana'];

        $seo = SeoData::make(
            title: "{$headword} ({$word['romaji']}) nghĩa là gì? – {$word['meaning_vi']}",
            description: "{$headword} – {$word['meaning_vi']}. Cách đọc, loại từ và câu ví dụ tiếng Nhật.",
            canonical: $word['url'],
        )
            ->breadcrumb('Từ vựng', route('vocabulary.index'))
            ->breadcrumb((string) $headword, $word['url']);

        $user = $request->user();
        $review = null;
        if ($user !== null && $user->can(Permission::TrackProgress->value)) {
            $id = $deck->wordId($slug);
            $review = [
                'in_deck' => $id !== null && $deck->countInDeck((int) $user->getAuthIdentifier(), [$id]) > 0,
                'add_url' => route('review.add-word', $slug),
                'remove_url' => route('review.remove-word', $slug),
                'review_url' => route('review.index'),
            ];
        }

        return Inertia::render('public/vocabulary/Show', [...$data, 'review' => $review, 'seo' => $seo->toArray()]);
    }
}
