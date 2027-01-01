<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Shared\Queries\PublicVisibility;
use App\Domain\Shared\Seo\SeoData;
use App\Domain\Vocabulary\Practice\PracticeGroup;
use App\Domain\Vocabulary\Practice\PracticeMode;
use App\Domain\Vocabulary\Practice\PracticeRound;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Self-check vocabulary practice for one lesson. Open to guests; nothing is saved. */
final class VocabularyPracticeController extends Controller
{
    public function show(Request $request, string $level, int $number, PracticeRound $round): Response
    {
        $lesson = Lesson::query()
            ->tap(fn (Builder $q) => PublicVisibility::lessons($q))
            ->whereHas('level', fn (Builder $q) => $q->where('slug', $level))
            ->where('number', $number)
            ->with('level')
            ->first() ?? abort(404);

        $words = $round->words($lesson);
        abort_if($words->isEmpty(), 404);

        $pool = $round->pool($lesson);
        $sentences = $round->sentences($lesson, $words);
        $modes = $round->availableModes($words, $pool->count(), $sentences);
        $requested = PracticeMode::tryFrom((string) $request->query('che-do'));
        $mode = collect($modes)->firstWhere('value', $requested?->value) ?? $modes[0] ?? abort(404);
        $selected = PracticeMode::from($mode['value']);

        $lessonUrl = route('lessons.show', [$level, $number]);
        $url = route('vocabulary.practice', [$level, $number]);

        $seo = SeoData::make(
            title: "Luyện từ vựng, nghe và phát âm bài {$number} ({$lesson->level->code})",
            description: "Luyện từ vựng tiếng Nhật bài {$number}: {$lesson->title_vi}. chọn nghĩa, nghe, chép chính tả, phát âm và thẻ ghi nhớ.",
            canonical: $url,
            // A random round each visit: useful for learners, thin for search engines.
            indexable: false,
        )
            ->breadcrumb($lesson->level->code, route('levels.show', $level))
            ->breadcrumb("Bài {$number}", $lessonUrl)
            ->breadcrumb('Luyện tập', $url);

        return Inertia::render('public/vocabulary/Practice', [
            'lesson' => ['number' => $lesson->number, 'title_vi' => $lesson->title_vi, 'url' => $lessonUrl, 'level_code' => $lesson->level->code],
            'groups' => array_values(array_filter(
                array_map(fn (PracticeGroup $group) => ['value' => $group->value, 'label' => $group->label()], PracticeGroup::cases()),
                fn (array $group) => in_array($group['value'], array_column($modes, 'group'), true),
            )),
            'modes' => $modes,
            'mode' => $selected->value,
            'items' => $round->build($selected, $words, $pool, random_int(1, 2_147_483_647), $sentences),
            'practice_url' => $url,
            'seo' => $seo->toArray(),
        ]);
    }
}
