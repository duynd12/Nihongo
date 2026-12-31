<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\ContentType;
use App\Domain\Cms\ContentWorkflow;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Cms\Queries\AdminContent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveContentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/** Lists and edits lessons, grammar points and vocabulary through the editorial workflow. */
final class ContentController extends Controller
{
    use RespondsWithWorkflow;

    public function index(Request $request, ContentType $type, AdminContent $content): Response
    {
        Gate::authorize('viewAny', $type->modelClass());

        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $status = ContentStatus::tryFrom($request->string('status')->toString());

        return Inertia::render('admin/content/Index', [
            'type' => ['value' => $type->value, 'label' => $type->label()],
            ...$content->index($type, $search, $status),
            'filters' => ['q' => $search, 'status' => $status?->value],
            'statuses' => array_map(fn (ContentStatus $s) => ['value' => $s->value, 'label' => $s->label()], ContentStatus::cases()),
            'can_create' => $request->user()->can('create', $type->modelClass()),
        ]);
    }

    public function create(Request $request, ContentType $type, AdminContent $content): Response
    {
        Gate::authorize('create', $type->modelClass());

        return Inertia::render('admin/content/Edit', $content->editor($type, null, $request->user()));
    }

    public function store(SaveContentRequest $request, ContentType $type, ContentWorkflow $workflow): RedirectResponse
    {
        return $this->workflowStep(
            fn () => $workflow->create($type, $request->snapshot(), $request->user(), $request->changeSummary()),
            'Đã tạo bản nháp.',
            fn (ContentRevision $revision) => to_route('admin.content.edit', [$type, $revision->revisionable_id]),
        );
    }

    public function edit(Request $request, ContentType $type, int $id, AdminContent $content): Response
    {
        $model = $type->findOrFail($id);
        Gate::authorize('view', $model);

        return Inertia::render('admin/content/Edit', $content->editor($type, $model, $request->user()));
    }

    public function update(SaveContentRequest $request, ContentType $type, int $id, ContentWorkflow $workflow): RedirectResponse
    {
        $model = $request->content();

        return $this->workflowStep(
            fn () => $workflow->saveDraft($model, $request->snapshot(), $request->user(), $request->changeSummary()),
            'Đã lưu bản nháp.',
        );
    }

    public function unpublish(Request $request, ContentType $type, int $id, ContentWorkflow $workflow): RedirectResponse
    {
        $model = $type->findOrFail($id);
        Gate::authorize('unpublish', $model);

        return $this->workflowStep(fn () => $workflow->unpublish($model, $request->user()), 'Đã gỡ xuất bản. Trang công khai không còn hiển thị nội dung này.');
    }

    public function archive(Request $request, ContentType $type, int $id, ContentWorkflow $workflow): RedirectResponse
    {
        $model = $type->findOrFail($id);
        Gate::authorize('archive', $model);

        return $this->workflowStep(fn () => $workflow->archive($model, $request->user()), 'Đã lưu trữ nội dung.');
    }
}
