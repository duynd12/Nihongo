<?php

use App\Http\Controllers\Public\ComparisonController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\GrammarController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LessonController;
use App\Http\Controllers\Public\LevelController;
use App\Http\Controllers\Public\SeoFilesController;
use App\Http\Controllers\Public\VocabularyController;
use Illuminate\Support\Facades\Route;

/*
| Public learning pages (server-side rendered, Vietnamese URLs). Every page reads
| through the Published* query classes, which only ever return public content.
*/
$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';

Route::get('/', HomeController::class)->name('home');
Route::get('khoa-hoc/{course}', [CourseController::class, 'show'])->where('course', $slug)->name('courses.show');
Route::get('jlpt/{level}', [LevelController::class, 'show'])->where('level', $slug)->name('levels.show');
Route::get('jlpt/{level}/bai-{number}', [LessonController::class, 'show'])
    ->where(['level' => $slug, 'number' => '[1-9][0-9]{0,3}'])
    ->name('lessons.show');
Route::get('ngu-phap', [GrammarController::class, 'index'])->name('grammar.index');
Route::get('ngu-phap/{slug}', [GrammarController::class, 'show'])->where('slug', $slug)->name('grammar.show');
Route::get('so-sanh/{slug}', [ComparisonController::class, 'show'])->where('slug', $slug)->name('comparisons.show');
Route::get('tu-vung', [VocabularyController::class, 'index'])->name('vocabulary.index');
Route::get('tu-vung/{slug}', [VocabularyController::class, 'show'])->where('slug', $slug)->name('vocabulary.show');

Route::get('sitemap.xml', [SeoFilesController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoFilesController::class, 'robots'])->name('robots');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
