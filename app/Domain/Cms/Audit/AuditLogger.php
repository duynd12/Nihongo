<?php

declare(strict_types=1);

namespace App\Domain\Cms\Audit;

use App\Domain\Cms\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Records privileged actions (who, what, on which item, from where). */
final class AuditLogger
{
    public function __construct(private readonly Request $request) {}

    /** @param array<string, mixed> $changes */
    public function record(?User $actor, string $action, ?Model $subject = null, array $changes = [], ?string $label = null): AuditLog
    {
        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'subject_label' => $label !== null ? Str::limit($label, 250) : null,
            'changes' => $changes === [] ? null : $changes,
            'ip_address' => $this->request->ip(),
            'user_agent' => Str::limit((string) $this->request->userAgent(), 250, ''),
        ]);
    }
}
