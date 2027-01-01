<?php

declare(strict_types=1);

namespace App\Http\Controllers\Learner;

use App\Domain\Shared\Seo\SeoData;
use App\Domain\Srs\Actions\AddWordsToReview;
use App\Domain\Srs\Actions\GradeCard;
use App\Domain\Srs\Exceptions\CardConflict;
use App\Domain\Srs\Exceptions\CardNotDue;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Queries\ReviewCardPresenter;
use App\Domain\Srs\Queries\ReviewDeck;
use App\Domain\Srs\Queries\ReviewQueue;
use App\Http\Controllers\Controller;
use App\Http\Requests\Srs\GradeCardRequest;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** The learner's vocabulary review (SRS): today's session, grading and adding words. */
final class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewQueue $queue,
        private readonly ReviewCardPresenter $presenter,
        private readonly ReviewDeck $deck,
    ) {}

    public function index(Request $request): Response
    {
        $userId = (int) $request->user()?->getAuthIdentifier();

        $seo = SeoData::make(
            title: 'Ôn tập từ vựng',
            description: 'Ôn tập từ vựng tiếng Nhật theo lịch ôn ngắt quãng của riêng bạn.',
            canonical: route('review.index'),
            indexable: false,
        )->breadcrumb('Ôn tập', route('review.index'));

        return Inertia::render('learner/Review', [
            ...$this->session($userId),
            'deck' => $this->deck->summary($userId),
            'seo' => $seo->toArray(),
        ]);
    }

    public function grade(GradeCardRequest $request, VocabularyCard $card, GradeCard $grade): JsonResponse
    {
        $userId = (int) $request->user()?->getAuthIdentifier();

        try {
            $grade->handle($card->id, $request->rating(), (int) $request->validated('review_count'), $request->validated('duration_ms'), CarbonImmutable::now());
        } catch (CardConflict) {
            return response()->json(['message' => 'Thẻ này vừa được chấm ở nơi khác. Mình chuyển sang thẻ tiếp theo.', ...$this->session($userId)], 409);
        } catch (CardNotDue) {
            return response()->json(['message' => 'Thẻ này chưa đến hạn ôn.', ...$this->session($userId)], 422);
        }

        return response()->json($this->session($userId));
    }

    public function addLesson(Request $request, string $level, int $number, AddWordsToReview $add): JsonResponse
    {
        $ids = $this->deck->lessonWordIds($level, $number) ?? abort(404);

        return $this->added($request, $ids, $add);
    }

    public function addWord(Request $request, string $slug, AddWordsToReview $add): JsonResponse
    {
        $id = $this->deck->wordId($slug) ?? abort(404);

        return $this->added($request, [$id], $add);
    }

    public function removeWord(Request $request, string $slug, AddWordsToReview $add): JsonResponse
    {
        $id = $this->deck->wordId($slug) ?? abort(404);
        $userId = (int) $request->user()?->getAuthIdentifier();
        $add->remove($userId, $id, CarbonImmutable::now());

        return response()->json(['in_deck' => $this->deck->countInDeck($userId, [$id]), 'total' => 1, ...$this->session($userId)]);
    }

    /** @param  array<int, int>  $ids */
    private function added(Request $request, array $ids, AddWordsToReview $add): JsonResponse
    {
        $userId = (int) $request->user()?->getAuthIdentifier();
        $added = $add->handle($userId, $ids, CarbonImmutable::now());

        return response()->json([
            'added' => $added,
            'in_deck' => $this->deck->countInDeck($userId, $ids),
            'total' => count($ids),
        ]);
    }

    /** @return array{card: array<string, mixed>|null, counts: array{learning: int, review: int, new: int, total: int}} */
    private function session(int $userId): array
    {
        $now = CarbonImmutable::now();
        $card = $this->queue->next($userId, $now);

        return [
            'card' => $card === null ? null : $this->presenter->present($card, $now),
            'counts' => $this->queue->counts($userId, $now),
        ];
    }
}
