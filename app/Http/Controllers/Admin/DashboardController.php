<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\Queries\AdminContent;
use App\Domain\Identity\Enums\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, AdminContent $content): Response
    {
        $user = $request->user();

        return Inertia::render('admin/Dashboard', [
            'counts' => $content->statusCounts(),
            'pending' => $user->can(Permission::PublishContent->value) ? $content->pendingReviews() : [],
            'mine' => $content->openRevisionsBy($user),
        ]);
    }
}
