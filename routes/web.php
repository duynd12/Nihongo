<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Learner\ProgressController;
use App\Http\Controllers\Learner\ReviewController;
use App\Http\Controllers\Public\ComparisonController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\ExerciseController;
use App\Http\Controllers\Public\GrammarController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\KanjiController;
use App\Http\Controllers\Public\LessonController;
use App\Http\Controllers\Public\LevelController;
use App\Http\Controllers\Public\SeoFilesController;
use App\Http\Controllers\Public\VocabularyController;
use App\Http\Controllers\Public\VocabularyPracticeController;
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
Route::get('jlpt/{level}/bai-{number}/luyen-tu-vung', [VocabularyPracticeController::class, 'show'])
    ->where(['level' => $slug, 'number' => '[1-9][0-9]{0,3}'])
    ->name('vocabulary.practice');
Route::get('ngu-phap', [GrammarController::class, 'index'])->name('grammar.index');
Route::get('ngu-phap/{slug}', [GrammarController::class, 'show'])->where('slug', $slug)->name('grammar.show');
Route::get('so-sanh/{slug}', [ComparisonController::class, 'show'])->where('slug', $slug)->name('comparisons.show');
Route::get('tu-vung', [VocabularyController::class, 'index'])->name('vocabulary.index');
Route::get('tu-vung/{slug}', [VocabularyController::class, 'show'])->where('slug', $slug)->name('vocabulary.show');
Route::get('kanji', [KanjiController::class, 'index'])->name('kanji.index');
Route::get('kanji/{slug}', [KanjiController::class, 'show'])->where('slug', $slug)->name('kanji.show');

Route::get('bai-tap/{slug}', [ExerciseController::class, 'show'])->where('slug', $slug)->name('exercises.show');

/*
| Answer checking (JSON, same-origin session + CSRF). Graded only on the server; the
| browser never receives correct answers before it has answered.
*/
Route::post('bai-tap/{slug}/kiem-tra', [ExerciseController::class, 'check'])
    ->where('slug', $slug)->middleware('throttle:60,1')->name('exercises.check');
Route::middleware(['auth', 'throttle:120,1'])->group(function () use ($slug) {
    Route::post('bai-tap/{slug}/luot-lam', [ExerciseController::class, 'start'])->where('slug', $slug)->name('exercises.attempts.start');
    Route::post('luot-lam/{attempt}/tra-loi', [ExerciseController::class, 'answer'])->whereNumber('attempt')->name('attempts.answer');
    Route::post('luot-lam/{attempt}/hoan-thanh', [ExerciseController::class, 'finish'])->whereNumber('attempt')->name('attempts.finish');
});

/*
| Vocabulary review (SRS). Personal: learners only, every card checked against its owner.
*/
Route::middleware(['auth', 'can:progress.track', 'throttle:180,1'])->group(function () use ($slug) {
    Route::get('on-tap', [ReviewController::class, 'index'])->name('review.index');
    Route::post('on-tap/the/{card}/danh-gia', [ReviewController::class, 'grade'])->whereNumber('card')->name('review.grade');
    Route::post('jlpt/{level}/bai-{number}/on-tap', [ReviewController::class, 'addLesson'])
        ->where(['level' => $slug, 'number' => '[1-9][0-9]{0,3}'])
        ->name('review.add-lesson');
    Route::post('tu-vung/{slug}/on-tap', [ReviewController::class, 'addWord'])->where('slug', $slug)->name('review.add-word');
    Route::delete('tu-vung/{slug}/on-tap', [ReviewController::class, 'removeWord'])->where('slug', $slug)->name('review.remove-word');

    Route::get('tien-do', [ProgressController::class, 'index'])->name('progress.index');
    Route::post('jlpt/{level}/bai-{number}/hoan-thanh', [ProgressController::class, 'completeLesson'])
        ->where(['level' => $slug, 'number' => '[1-9][0-9]{0,3}'])
        ->name('lessons.complete');
});

Route::middleware(['guest', 'throttle:20,1'])->group(function () {
    Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

Route::get('sitemap.xml', [SeoFilesController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoFilesController::class, 'robots'])->name('robots');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ProgressController::class, 'dashboard'])->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
