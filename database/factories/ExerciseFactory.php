<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Enums\ExerciseKind;
use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseQuestion;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Exercise> */
class ExerciseFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Exercise::class;

    public function definition(): array
    {
        return [
            'level_id' => Level::factory(),
            'slug' => fake()->unique()->slug(3),
            'title_vi' => 'Bài tập '.fake()->unique()->word(),
            'description_vi' => 'Luyện tập nhanh.',
            'kind' => ExerciseKind::Practice,
            'is_public_for_guests' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }

    public function quiz(): static
    {
        return $this->state(['kind' => ExerciseKind::Quiz]);
    }

    /**
     * One question of each answer mode:
     * 1. particle choice (correct: は), 2. conjugation (たべて), 3. sentence order.
     */
    public function withQuestions(): static
    {
        return $this->afterCreating(function (Exercise $exercise) {
            $choice = $this->question($exercise, 0, QuestionType::ParticleSelect, [
                'prompt_vi' => 'Chọn trợ từ đúng.',
                'content_ja' => '{私|わたし}（　）{学生|がくせい}です。',
                'explanation_vi' => 'は đánh dấu chủ đề của câu.',
            ]);
            foreach ([['は', true, null], ['を', false, 'を đánh dấu tân ngữ.'], ['に', false, 'に chỉ đích đến hoặc thời điểm.']] as $i => [$label, $correct, $why]) {
                $choice->options()->create(['uid' => 'opt'.$i.Str::lower(Str::random(8)), 'label_ja' => $label, 'is_correct' => $correct, 'why_vi' => $why, 'sort_order' => $i]);
            }

            $this->question($exercise, 1, QuestionType::Conjugation, [
                'prompt_vi' => 'Chia sang thể て.',
                'content_ja' => '{食|た}べます',
                'answer_spec' => ['accepted' => ['{食|た}べて']],
                'explanation_vi' => 'Động từ nhóm 2: bỏ ます, thêm て.',
            ]);

            $this->question($exercise, 2, QuestionType::SentenceOrder, [
                'prompt_vi' => 'Sắp xếp thành câu đúng.',
                'answer_spec' => ['tokens' => ['{私|わたし}は', '{毎日|まいにち}', '{日本語|にほんご}を', '{勉強|べんきょう}します'], 'also_accept' => ['{毎日|まいにち}{私|わたし}は{日本語|にほんご}を{勉強|べんきょう}します']],
                'explanation_vi' => 'Động từ đứng cuối câu.',
            ]);
        });
    }

    /** @param  array<string, mixed>  $attributes */
    private function question(Exercise $exercise, int $order, QuestionType $type, array $attributes): ExerciseQuestion
    {
        return $exercise->questions()->create([
            'uid' => Str::lower(Str::random(12)),
            'type' => $type,
            'difficulty' => 1,
            'sort_order' => $order,
            ...$attributes,
        ]);
    }
}
