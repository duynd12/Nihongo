<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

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
    public function index(Request $request, PublishedVocabulary $vocabulary): Response
    {
        $page = max(1, (int) $request->integer('page', 1));
        $result = $vocabulary->index($page);

        if ($page > 1 && $page > $result['meta']['last_page']) {
            abort(404);
        }

        $canonical = $page === 1 ? route('vocabulary.index') : route('vocabulary.index', ['page' => $page]);

        $seo = SeoData::make(
            title: 'Từ vựng tiếng Nhật N5'.($page > 1 ? " – trang {$page}" : ''),
            description: 'Từ vựng tiếng Nhật theo từng bài với hiragana, romaji, nghĩa tiếng Việt và câu ví dụ.',
            canonical: $canonical,
        )->breadcrumb('Từ vựng', route('vocabulary.index'));

        return Inertia::render('public/vocabulary/Index', [...$result, 'seo' => $seo->toArray()]);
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
