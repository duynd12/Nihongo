<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\ContentWorkflow;
use App\Domain\Cms\Models\ContentRevision;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectRevisionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class RevisionController extends Controller
{
    use RespondsWithWorkflow;

    public function submit(Request $request, ContentRevision $revision, ContentWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('submit', $revision);

        return $this->workflowStep(fn () => $workflow->submit($revision, $request->user()), 'Đã gửi duyệt.');
    }

    public function publish(Request $request, ContentRevision $revision, ContentWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('publish', $revision);

        return $this->workflowStep(fn () => $workflow->publish($revision, $request->user()), 'Đã duyệt và xuất bản.');
    }

    public function reject(RejectRevisionRequest $request, ContentRevision $revision, ContentWorkflow $workflow): RedirectResponse
    {
        return $this->workflowStep(
            fn () => $workflow->reject($revision, $request->user(), $request->string('note')->trim()->toString()),
            'Đã trả lại cho người viết.',
        );
    }

    public function restore(Request $request, ContentRevision $revision, ContentWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('restore', $revision);

        return $this->workflowStep(
            fn () => $workflow->restore($revision, $request->user()),
            "Đã tạo bản nháp mới từ phiên bản {$revision->version}.",
        );
    }
}
