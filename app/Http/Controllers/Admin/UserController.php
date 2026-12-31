<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\Audit\AuditLogger;
use App\Domain\Identity\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

final class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $like = '%'.addcslashes($search, '%_\\').'%';

        $users = User::query()
            ->with('roles:id,name')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('admin/Users', [
            'users' => collect($users->items())->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
                'verified' => $user->email_verified_at !== null,
                'created_at' => $user->created_at?->toIso8601String(),
                'is_self' => $user->is($request->user()),
            ])->all(),
            'meta' => ['current_page' => $users->currentPage(), 'last_page' => $users->lastPage(), 'total' => $users->total()],
            'roles' => array_map(fn (Role $r) => ['value' => $r->value, 'label' => $r->label()], Role::cases()),
            'filters' => ['q' => $search],
        ]);
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user, AuditLogger $audit): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['role' => 'Bạn không thể tự đổi vai trò của chính mình.']);
        }

        $role = Role::from($request->string('role')->toString());
        $from = $user->getRoleNames()->first();

        DB::transaction(function () use ($user, $role, $from, $request, $audit) {
            $user->syncRoles([$role->value]);
            $audit->record($request->user(), 'user.role_changed', $user, ['from' => $from, 'to' => $role->value], $user->email);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => "Đã đổi vai trò của {$user->name} thành {$role->label()}."]);

        return back();
    }
}
