<?php

use App\Domain\Identity\Enums\Permission;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PreviewController;
use App\Http\Controllers\Admin\RevisionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\NoIndex;
use Illuminate\Support\Facades\Route;

/*
| Admin CMS. Client-rendered (excluded from SSR), never indexed, and every route
| sits behind cms.access; individual actions are authorized again by policies.
*/
Route::middleware(['auth', 'verified', 'can:'.Permission::AccessCms->value, NoIndex::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('content/{type}', [ContentController::class, 'index'])->name('content.index');
        Route::get('content/{type}/create', [ContentController::class, 'create'])->name('content.create');
        Route::post('content/{type}', [ContentController::class, 'store'])->name('content.store');
        Route::get('content/{type}/{id}', [ContentController::class, 'edit'])->whereNumber('id')->name('content.edit');
        Route::put('content/{type}/{id}', [ContentController::class, 'update'])->whereNumber('id')->name('content.update');
        Route::post('content/{type}/{id}/unpublish', [ContentController::class, 'unpublish'])->whereNumber('id')->name('content.unpublish');
        Route::post('content/{type}/{id}/archive', [ContentController::class, 'archive'])->whereNumber('id')->name('content.archive');
        Route::get('content/{type}/{id}/preview', PreviewController::class)->whereNumber('id')->name('content.preview');

        Route::post('revisions/{revision}/submit', [RevisionController::class, 'submit'])->name('revisions.submit');
        Route::post('revisions/{revision}/publish', [RevisionController::class, 'publish'])->name('revisions.publish');
        Route::post('revisions/{revision}/reject', [RevisionController::class, 'reject'])->name('revisions.reject');
        Route::post('revisions/{revision}/restore', [RevisionController::class, 'restore'])->name('revisions.restore');

        Route::middleware('can:'.Permission::UploadMedia->value)->group(function () {
            Route::get('media', [MediaController::class, 'index'])->name('media.index');
            Route::get('media/search', [MediaController::class, 'search'])->name('media.search');
            Route::post('media', [MediaController::class, 'store'])->middleware('throttle:30,1')->name('media.store');
        });

        Route::get('audit-logs', [AuditLogController::class, 'index'])
            ->middleware('can:'.Permission::ViewAuditLogs->value)->name('audit-logs.index');

        Route::middleware('can:'.Permission::ManageUsers->value)->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::put('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        });
    });
