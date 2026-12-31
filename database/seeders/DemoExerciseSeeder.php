<?php

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Snapshots\ExerciseSnapshotter;
use App\Domain\Grammar\Models\GrammarPoint;

/**
 * Local demo exercises (independently written, not taken from any textbook).
 * Like the rest of the demo content they still need review by a Japanese teacher.
 * Question and option ids are derived from the slug, so reseeding updates the same rows.
 */
class DemoExerciseSeeder
{
    public function run(Lesson $lesson1, Lesson $lesson16, Lesson $lesson24, GrammarPoint $desu, GrammarPoint $negative, GrammarPoint $tekara, GrammarPoint $agemasu, GrammarPoint $kuremasu, GrammarPoint $moraimasu): void
    {
        $this->exercise('n5-bai-1-cau-danh-tu', $lesson1, $desu, [
            'title_vi' => 'Bài 1: Câu "N は N です"',
            'description_vi' => 'Giới thiệu bản thân, phủ định và câu hỏi với です.',
            'kind' => 'practice',
        ], [
            $this->choice('particle_select', 'Chọn trợ từ đúng.', '{私|わたし}（　）{田中|たなか}です。', $desu, 'は đánh dấu chủ đề của câu: "Còn tôi thì, tôi là Tanaka".', [
                ['は', true, null],
                ['を', false, 'を đánh dấu tân ngữ của một động từ hành động; câu này không có động từ như vậy.'],
                ['に', false, 'に chỉ đích đến hoặc thời điểm, không dùng cho chủ đề của câu.'],
            ]),
            $this->choice('multiple_choice', 'Câu nào có nghĩa "Tôi không phải là giáo viên"?', null, $negative, 'Phủ định lịch sự của です là じゃ ありません (hoặc では ありません).', [
                ['{私|わたし}は{先生|せんせい}じゃ ありません。', true, null],
                ['{私|わたし}は{先生|せんせい}です。', false, 'Đây là câu khẳng định: "Tôi là giáo viên".'],
                ['{私|わたし}は{先生|せんせい}でした。', false, 'でした là quá khứ: "Tôi đã từng là giáo viên".'],
                ['{私|わたし}は{先生|せんせい}ですか。', false, 'Thêm か cuối câu biến nó thành câu hỏi: "Tôi là giáo viên à?".'],
            ]),
            $this->text('fill_blank', 'Điền vào chỗ trống để thành câu hỏi "Người kia là giáo viên phải không?".', 'あの{人|ひと}は{先生|せんせい}です（　）。', $desu, ['か'], 'Thêm か vào cuối câu để biến câu khẳng định thành câu hỏi. Không cần đổi trật tự từ.'),
            $this->text('translation', 'Dịch sang tiếng Nhật: "Tôi là sinh viên."', null, $desu, ['{私|わたし}は{学生|がくせい}です', '{私|わたし}はがくせいです', 'わたしは{学生|がくせい}です', '{学生|がくせい}です'], 'N1 は N2 です: 私は (tôi) + 学生 (sinh viên) + です. Khi đã rõ đang nói về mình, có thể bỏ 私は.'),
            $this->order('Sắp xếp thành câu "Anh Tanaka là giảng viên của đại học Sakura."', $desu, ['{田中|たなか}さんは', 'さくら{大学|だいがく}の', '{先生|せんせい}', 'です'], [], 'の nối hai danh từ: さくら大学の先生 = giảng viên của đại học Sakura. です luôn đứng cuối câu.'),
            $this->choice('error_identification', 'Câu sau có một phần sai. Đó là phần nào?', '{私|わたし}は ベトナム{人|じん} じゃ ありません です。', $negative, 'じゃ ありません đã là dạng phủ định lịch sự hoàn chỉnh, không thêm です phía sau.', [
                ['{私|わたし}は', false, 'Phần này đúng: chủ đề của câu đi với は.'],
                ['ベトナム{人|じん}', false, 'Phần này đúng: tên nước + 人 = người nước đó.'],
                ['じゃ ありません', false, 'Phần này đúng: phủ định lịch sự của です.'],
                ['です', true, null],
            ]),
        ]);

        $this->exercise('n5-bai-16-te-kara', $lesson16, $tekara, [
            'title_vi' => 'Bài 16: Thể て và Vてから',
            'description_vi' => 'Chia thể て và nói "làm xong việc này rồi mới làm việc kia".',
            'kind' => 'practice',
        ], [
            $this->choice('multiple_choice', 'Câu sau có nghĩa là gì?', '{朝|あさ}ごはんを{食|た}べて から、{学校|がっこう}へ{行|い}きます。', $tekara, 'V1てから V2: làm xong V1 rồi mới làm V2. Hành động đứng trước てから luôn xảy ra trước.', [
                ['Ăn sáng xong rồi mới đi học.', true, null],
                ['Đi học xong rồi mới ăn sáng.', false, 'Thứ tự bị đảo: hành động trước てから (ăn sáng) xảy ra trước.'],
                ['Vừa ăn sáng vừa đi học.', false, '"Vừa … vừa" là một mẫu khác (ながら); てから nói về thứ tự trước sau.'],
            ], labelsInVietnamese: true),
            $this->text('conjugation', 'Chia sang thể て.', '{書|か}きます', $tekara, ['{書|か}いて'], 'Động từ nhóm I có đuôi き: き → いて. 書きます → 書いて.'),
            $this->text('conjugation', 'Chia sang thể て.', '{行|い}きます', $tekara, ['{行|い}って'], '行きます là ngoại lệ: tuy có đuôi き nhưng thể て là 行って, không phải 行いて.'),
            $this->order('Sắp xếp thành câu "Rửa tay xong rồi mới ăn cơm."', $tekara, ['{手|て}を', '{洗|あら}って から', 'ごはんを', '{食|た}べます'], [], 'Hành động làm trước (rửa tay) đứng trước てから; hành động sau (ăn cơm) đứng cuối câu.'),
        ]);

        $this->exercise('n5-bai-24-cho-va-nhan', $lesson24, $agemasu, [
            'title_vi' => 'Bài 24: あげます・くれます・もらいます',
            'description_vi' => 'Bài kiểm tra ngắn: ai làm, ai nhận, và chọn đúng mẫu.',
            'kind' => 'quiz',
        ], [
            $this->choice('grammar_comparison', 'Chọn mẫu đúng.', '{友達|ともだち}が{私|わたし}に{傘|かさ}を{貸|か}して（　）。', $kuremasu, 'Người khác (友達) làm cho tôi (私) nên dùng くれます. Người làm là chủ ngữ, đi với が.', [
                ['くれました', true, null],
                ['あげました', false, 'あげます dùng khi người làm cho người khác, không dùng khi người khác làm cho tôi.'],
                ['もらいました', false, 'Với もらいます, chủ ngữ là người nhận: 私は友達に傘を貸して もらいました.'],
            ]),
            $this->choice('grammar_comparison', 'Chọn mẫu đúng.', '{私|わたし}は{友達|ともだち}に{引|ひ}っ{越|こ}しを{手伝|てつだ}って（　）。', $moraimasu, 'Chủ ngữ là người nhận (私は), người làm đi với に: đó là cấu trúc của もらいます.', [
                ['もらいました', true, null],
                ['くれました', false, 'Với くれます, người làm là chủ ngữ: 友達が引っ越しを手伝って くれました.'],
                ['あげました', false, 'Nếu tôi giúp bạn thì câu phải là 友達の引っ越しを手伝って あげました; ở đây に đánh dấu người làm, hợp với もらいます.'],
            ]),
            $this->choice('particle_select', 'Chọn trợ từ đúng.', '{私|わたし}は{田中|たなか}さん（　）{写真|しゃしん}を{撮|と}って もらいました。', $moraimasu, 'Với Vて もらいます, người làm hành động đi với に.', [
                ['に', true, null],
                ['を', false, 'を đã dùng cho 写真 (thứ được chụp); người làm không đi với を.'],
                ['が', false, 'Trong câu もらいます, chủ ngữ là người nhận (私は); người làm đi với に, không đi với が.'],
            ]),
            $this->text('conjugation', 'Viết lại động từ dưới đây thành "(ai đó) đã cho tôi mượn" với くれます.', '{貸|か}します', $kuremasu, ['{貸|か}してくれました'], 'Chia 貸します sang thể て (貸して) rồi thêm くれました (quá khứ lịch sự).'),
            $this->order('Sắp xếp thành câu "Tôi được mẹ gửi cho cái áo len."', $moraimasu, ['{私|わたし}は', '{母|はは}に', 'セーターを', '{送|おく}って', 'もらいました'], ['{私|わたし}はセーターを{母|はは}に{送|おく}ってもらいました'], 'Người nhận là chủ ngữ (私は), người làm đi với に (母に), và もらいました đứng cuối.'),
            $this->text('translation', 'Dịch sang tiếng Việt.', '{友達|ともだち}が{日本語|にほんご}を{教|おし}えて くれました。', $kuremasu, ['Bạn đã dạy tiếng Nhật cho tôi', 'Bạn tôi đã dạy tiếng Nhật cho tôi', 'Bạn đã dạy tôi tiếng Nhật', 'Bạn tôi đã dạy tôi tiếng Nhật'], 'くれました cho biết người được giúp là "tôi", dù câu không có chữ 私.'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  list<array<string, mixed>>  $questions
     */
    private function exercise(string $slug, Lesson $lesson, GrammarPoint $grammar, array $attributes, array $questions): void
    {
        $exercise = Exercise::query()->withTrashed()->firstOrNew(['slug' => $slug]);
        $snapshotter = app(ExerciseSnapshotter::class);

        foreach ($questions as $i => &$question) {
            $question['uid'] = substr(md5("{$slug}:q{$i}"), 0, 12);
            foreach ($question['options'] as $j => &$option) {
                $option['uid'] = substr(md5("{$slug}:q{$i}:o{$j}"), 0, 12);
            }
        }
        unset($question, $option);

        $snapshot = $snapshotter->normalize([
            'level_id' => $lesson->level_id,
            'lesson_id' => $lesson->id,
            'grammar_point_id' => $grammar->id,
            'slug' => $slug,
            'is_public_for_guests' => true,
            'sort_order' => 0,
            'seo_title' => null,
            'seo_description' => null,
            ...$attributes,
            'questions' => $questions,
        ]);

        $exercise->deleted_at = null;
        $snapshotter->apply($exercise, $snapshot);
        $exercise->markPublished();
        $exercise->save();
    }

    /**
     * @param  list<array{0: string, 1: bool, 2: string|null}>  $options
     * @return array<string, mixed>
     */
    private function choice(string $type, string $prompt, ?string $ja, GrammarPoint $grammar, string $explanation, array $options, bool $labelsInVietnamese = false): array
    {
        return [
            ...$this->base($type, $prompt, $ja, $grammar, $explanation),
            'options' => array_map(fn (array $o) => [
                'label_ja' => $labelsInVietnamese ? null : $o[0],
                'label_vi' => $labelsInVietnamese ? $o[0] : null,
                'is_correct' => $o[1],
                'why_vi' => $o[2],
            ], $options),
        ];
    }

    /**
     * @param  list<string>  $accepted
     * @return array<string, mixed>
     */
    private function text(string $type, string $prompt, ?string $ja, GrammarPoint $grammar, array $accepted, string $explanation): array
    {
        return [...$this->base($type, $prompt, $ja, $grammar, $explanation), 'accepted' => $accepted];
    }

    /**
     * @param  list<string>  $tokens
     * @param  list<string>  $alsoAccept
     * @return array<string, mixed>
     */
    private function order(string $prompt, GrammarPoint $grammar, array $tokens, array $alsoAccept, string $explanation): array
    {
        return [...$this->base('sentence_order', $prompt, null, $grammar, $explanation), 'tokens' => $tokens, 'also_accept' => $alsoAccept];
    }

    /** @return array<string, mixed> */
    private function base(string $type, string $prompt, ?string $ja, GrammarPoint $grammar, string $explanation): array
    {
        return [
            'type' => $type, 'prompt_vi' => $prompt, 'content_ja' => $ja, 'difficulty' => 1,
            'grammar_point_id' => $grammar->id, 'explanation_vi' => $explanation,
            'accepted' => [], 'tokens' => [], 'also_accept' => [], 'options' => [],
        ];
    }
}
