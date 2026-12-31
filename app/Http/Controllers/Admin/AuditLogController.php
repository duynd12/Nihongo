<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\Models\AuditLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $action = $request->string('action')->limit(64, '')->toString();

        $logs = AuditLog::query()
            ->with('actor:id,name,email')
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return Inertia::render('admin/AuditLogs', [
            'logs' => collect($logs->items())->map(fn (AuditLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'actor' => $log->actor?->name,
                'subject_type' => $log->subject_type,
                'subject_id' => $log->subject_id,
                'subject_label' => $log->subject_label,
                'changes' => $log->changes,
                'ip_address' => $log->ip_address,
                'created_at' => $log->created_at->toIso8601String(),
            ])->all(),
            'meta' => ['current_page' => $logs->currentPage(), 'last_page' => $logs->lastPage(), 'total' => $logs->total()],
            'actions' => AuditLog::query()->distinct()->orderBy('action')->pluck('action')->all(),
            'filters' => ['action' => $action],
        ]);
    }
}
