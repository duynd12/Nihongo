<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Exercise\Models\ExerciseQuestion;

interface Grader
{
    /**
     * @param  array<string, mixed>  $response  as sent by the browser
     *
     * @throws InvalidResponse when the response does not fit the question
     */
    public function grade(ExerciseQuestion $question, array $response): GradeResult;
}
