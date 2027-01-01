<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\ContentType;
use App\Domain\Cms\ContentWorkflow;
use App\Domain\Cms\DraftPreview;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\ComparisonController;
use App\Http\Controllers\Public\ExerciseController;
use App\Http\Controllers\Public\GrammarController;
use App\Http\Controllers\Public\KanjiController;
use App\Http\Controllers\Public\LessonController;
use App\Http\Controllers\Public\VocabularyController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/** Shows a draft (or any revision) through the real public page, without publishing it. */
final class PreviewController extends Controller
{
    public function __invoke(Request $request, ContentType $type, int $id, DraftPreview $preview, ContentWorkflow $workflow): Response|RedirectResponse
    {
        $model = $type->findOrFail($id);
        Gate::authorize('preview', $model);

        $revision = $request->filled('revision')
            ? ContentRevision::query()->whereMorphedTo('revisionable', $model)->findOrFail($request->integer('revision'))
            : $workflow->openRevision($model);
        $snapshot = $revision !== null ? $revision->snapshot : $type->snapshotter()->snapshot($model);

        try {
            $page = $preview->render($model, $snapshot, fn (Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $draft) => $this->renderPublicPage($draft));
        } catch (NotFoundHttpException) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Không xem trước được: cấp độ hoặc khoá học chứa nội dung này chưa xuất bản.']);

            return back();
        }

        return $page->with('preview', [
            'label' => $revision !== null ? "Phiên bản {$revision->version} · {$revision->status->label()}" : 'Bản đang xuất bản',
            'edit_url' => route('admin.content.edit', [$type, $model->getKey()]),
        ]);
    }

    private function renderPublicPage(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $draft): Response
    {
        return match (true) {
            $draft instanceof Lesson => app()->call([app(LessonController::class), 'show'], ['level' => $draft->level->slug, 'number' => $draft->number]),
            $draft instanceof GrammarPoint => app()->call([app(GrammarController::class), 'show'], ['slug' => $draft->slug]),
            $draft instanceof Vocabulary => app()->call([app(VocabularyController::class), 'show'], ['slug' => $draft->slug]),
            $draft instanceof GrammarComparison => app()->call([app(ComparisonController::class), 'show'], ['slug' => $draft->slug]),
            $draft instanceof Exercise => app()->call([app(ExerciseController::class), 'show'], ['slug' => $draft->slug]),
            $draft instanceof Kanji => app()->call([app(KanjiController::class), 'show'], ['slug' => $draft->slug]),
        };
    }
}
