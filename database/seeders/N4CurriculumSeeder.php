<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Level;

/** Lessons 26–50. Related grammar points back into N5, so N5CurriculumSeeder must run first. */
class N4CurriculumSeeder extends LevelCurriculumSeeder
{
    public const string LEVEL = 'n4';

    /** Creates N4 next to N5, in the same course. */
    protected function level(): Level
    {
        $n5 = Level::query()->where('slug', N5CurriculumSeeder::LEVEL)->firstOrFail();

        return $this->upsert(Level::class, self::LEVEL, [
            'course_id' => $n5->course_id,
            'code' => 'N4',
            'title_vi' => 'Sơ cấp N4',
            'description_vi' => 'Học tiếp sau N5: thể khả năng, ý chí, bị động, sai khiến, câu điều kiện và kính ngữ, để nói tự nhiên hơn trong đời sống và công việc.',
            'sort_order' => 2,
        ]);
    }
}
