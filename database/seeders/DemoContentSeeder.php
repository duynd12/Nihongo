<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\FormationInput;
use App\Domain\Grammar\Enums\GrammarRelationType;
use App\Domain\Grammar\Enums\GrammarSectionKey as Section;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Sample N5 content for LOCAL development only, so the public pages can be seen and
 * tested. All text is written for Nihongo Visual (no textbook sentences, dialogues or
 * characters); only the lesson order follows Minna no Nihongo.
 *
 * It is published here so it shows up locally, but editorial_reviewed_at stays null:
 * a Japanese teacher must review it before any of it is used in production.
 * Idempotent: re-running updates the same rows (matched by slug).
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $course = $this->upsert(Course::class, 'tieng-nhat-so-cap', [
                'title_vi' => 'Tiếng Nhật sơ cấp',
                'description_vi' => 'Lộ trình cho người mới bắt đầu từ con số 0, đi theo trình tự bài học của giáo trình Minna no Nihongo.',
                'sort_order' => 1,
            ]);

            $n5 = $this->upsert(Level::class, 'n5', [
                'course_id' => $course->id,
                'code' => 'N5',
                'title_vi' => 'Sơ cấp N5',
                'description_vi' => 'Nền tảng: câu danh từ, động từ thể ます, trợ từ cơ bản và khoảng 800 từ vựng thông dụng.',
                'sort_order' => 1,
            ]);

            $lesson1 = $this->upsert(Lesson::class, 'n5-bai-1', [
                'level_id' => $n5->id,
                'number' => 1,
                'title_vi' => 'Giới thiệu bản thân',
                'title_ja' => '{自己紹介|じこしょうかい}',
                'summary_vi' => 'Nói tên, nghề nghiệp và quốc tịch với mẫu câu N1 は N2 です và dạng phủ định của nó.',
                'sort_order' => 1,
            ]);

            $lesson24 = $this->upsert(Lesson::class, 'n5-bai-24', [
                'level_id' => $n5->id,
                'number' => 24,
                'title_vi' => 'Làm việc gì đó cho người khác',
                'title_ja' => 'あげます・くれます・もらいます',
                'summary_vi' => 'Nói về việc làm giúp người khác và được người khác làm giúp mình, với Vて あげます / くれます / もらいます.',
                'sort_order' => 24,
            ]);

            $desu = $this->grammarDesu($lesson1);
            $negative = $this->grammarNegative($lesson1);
            $this->grammarAgemasu($lesson24);

            $this->relate($desu, $negative, GrammarRelationType::Related);
            $this->relate($negative, $desu, GrammarRelationType::Prerequisite);

            $this->vocabulary($n5, $lesson1, $lesson24);
        });
    }

    private function grammarDesu(Lesson $lesson): GrammarPoint
    {
        return $this->grammar($lesson, 'n1-wa-n2-desu', [
            'title_vi' => 'Câu khẳng định với danh từ',
            'structure_ja' => 'N1 は N2 です',
            'romaji' => 'N1 wa N2 desu',
            'meaning_vi' => 'N1 là N2',
            'literal_meaning_vi' => 'Nói về N1 thì: (đó) là N2.',
            'function_vi' => 'は đánh dấu chủ đề của câu (điều câu đang nói đến). です đứng cuối câu danh từ để kết thúc câu một cách lịch sự.',
            'speaker_perspective_vi' => 'Cách nói lịch sự, phù hợp khi nói với người mới gặp, người lớn tuổi hơn hoặc trong công việc.',
            'sort_order' => 1,
        ], sections: [
            Section::Meaning->value => "Mẫu câu dùng để nói **N1 là N2**: giới thiệu tên, nghề nghiệp, quốc tịch… của một người hay một vật.\n\n{私|わたし}は{学生|がくせい}です。 = Tôi là sinh viên.",
            Section::Purpose->value => "Đây là câu cơ bản nhất của tiếng Nhật. Tiếng Việt nói \"Tôi là sinh viên\", còn tiếng Nhật cần hai yếu tố:\n\n- **は** để người nghe biết câu đang nói về ai, cái gì (chủ đề).\n- **です** ở cuối câu để kết thúc câu một cách lịch sự.",
            Section::Formation->value => "Đặt danh từ chủ đề (N1) trước **は**, danh từ còn lại (N2) trước **です**.\n\nTrật tự câu: **chủ đề → nội dung → です**. Giữa câu không có từ nào đứng ở vị trí của chữ \"là\" như tiếng Việt; ý \"là\" nằm ở です cuối câu.",
            Section::Components->value => 'Câu gồm bốn phần, đọc từ trái sang phải:',
            Section::Particles->value => "**は** là trợ từ chủ đề. Nó đứng ngay sau N1 và báo cho người nghe: \"câu này nói về N1\".\n\n- Khi làm trợ từ, は **đọc là \"wa\"**, không đọc là \"ha\".\n- は không có nghĩa riêng để dịch sang tiếng Việt; nó chỉ đánh dấu chủ đề.",
            Section::Usage->value => "- Giới thiệu bản thân: {私|わたし}は○○です。\n- Nói nghề nghiệp, quốc tịch, vai trò của ai đó.\n- Khi đã rõ đang nói về ai (ví dụ đang nói về chính mình), người Nhật thường bỏ {私|わたし}は và chỉ nói {学生|がくせい}です。",
            Section::Comparison->value => 'Dạng phủ định là **N1 は N2 じゃ ありません** (N1 không phải là N2). Xem trong phần ngữ pháp liên quan.',
            Section::Mistakes->value => '',
        ], rules: [
            [FormationInput::Noun, 'N1 は N2 です', '{私|わたし}は{学生|がくせい}です', null],
        ], components: [
            ['N1', null, ComponentRole::Topic, 'Chủ đề', 'Người hoặc vật mà câu đang nói đến.'],
            ['は', 'wa', ComponentRole::Particle, 'Trợ từ chủ đề', 'Đánh dấu N1 là chủ đề. Đọc là "wa".'],
            ['N2', null, ComponentRole::Predicate, 'Nội dung nói về N1', 'Thông tin về N1: tên, nghề nghiệp, quốc tịch…'],
            ['です', 'desu', ComponentRole::Copula, 'Kết thúc câu lịch sự', 'Đứng cuối câu danh từ, làm câu lịch sự.'],
        ], examples: [
            ['{私|わたし}はリンです。', 'watashi wa Rin desu.', 'Tôi là Linh.', 'Tên người nước ngoài thường viết bằng katakana.'],
            ['ミンさんは{学生|がくせい}です。', 'Min-san wa gakusei desu.', 'Anh Minh là sinh viên.', null],
            ['{私|わたし}はベトナム{人|じん}です。', 'watashi wa Betonamu-jin desu.', 'Tôi là người Việt Nam.', 'Tên nước + {人|じん} = người nước đó.'],
            ['{鈴木|すずき}さんは{医者|いしゃ}です。', 'Suzuki-san wa isha desu.', 'Anh Suzuki là bác sĩ.', null],
        ], mistakes: [
            ['{私|わたし}わ{学生|がくせい}です。', '{私|わたし}は{学生|がくせい}です。', 'Trợ từ chủ đề đọc là "wa" nhưng luôn viết bằng chữ は, không viết わ.'],
            ['{私|わたし}はリンさんです。', '{私|わたし}はリンです。', 'さん là cách gọi lịch sự dành cho người khác; không thêm さん vào tên của chính mình.'],
            ['{私|わたし}は{学生|がくせい}。', '{私|わたし}は{学生|がくせい}です。', 'Bỏ です làm câu thành cách nói suồng sã, chỉ dùng với người thân. Khi nói với người chưa thân, hãy kết thúc bằng です.'],
        ]);
    }

    private function grammarNegative(Lesson $lesson): GrammarPoint
    {
        return $this->grammar($lesson, 'n1-wa-n2-ja-arimasen', [
            'title_vi' => 'Câu phủ định với danh từ',
            'structure_ja' => 'N1 は N2 じゃ ありません',
            'romaji' => 'N1 wa N2 ja arimasen',
            'meaning_vi' => 'N1 không phải là N2',
            'literal_meaning_vi' => 'Nói về N1 thì: không phải là N2.',
            'function_vi' => 'じゃ ありません là dạng phủ định lịch sự của です khi đi sau danh từ.',
            'speaker_perspective_vi' => 'Lịch sự, dùng trong hội thoại. では ありません trang trọng hơn, hay gặp trong văn viết.',
            'sort_order' => 2,
        ], sections: [
            Section::Meaning->value => "Dùng để phủ định: **N1 không phải là N2**.\n\n{私|わたし}は{先生|せんせい}じゃ ありません。 = Tôi không phải là giáo viên.",
            Section::Purpose->value => 'Khi muốn sửa một thông tin sai hoặc trả lời "không" cho câu hỏi về tên, nghề nghiệp, quốc tịch, ta đổi です sang dạng phủ định.',
            Section::Formation->value => 'Giữ nguyên phần **N1 は N2**, chỉ thay **です** bằng **じゃ ありません** (hoặc **では ありません**).',
            Section::Components->value => 'Khung câu giống câu khẳng định, chỉ khác phần cuối:',
            Section::Particles->value => "**は** vẫn là trợ từ chủ đề, đọc là \"wa\".\n\nTrong **では ありません**, chữ は cũng đọc là \"wa\": *dewa arimasen*. **じゃ** là dạng nói gọn của では trong hội thoại.",
            Section::Usage->value => "- **じゃ ありません**: hội thoại hằng ngày.\n- **では ありません**: trang trọng hơn, hay gặp trong văn viết và bài phát biểu.",
            Section::Comparison->value => "| Khẳng định | Phủ định |\n|---|---|\n| N1 は N2 です | N1 は N2 じゃ ありません |",
            Section::Mistakes->value => '',
        ], rules: [
            [FormationInput::Noun, 'N1 は N2 じゃ ありません', '{先生|せんせい}です → {先生|せんせい}じゃ ありません', 'Hội thoại'],
            [FormationInput::Noun, 'N1 は N2 では ありません', '{先生|せんせい}です → {先生|せんせい}では ありません', 'Trang trọng, văn viết'],
        ], components: [
            ['N1', null, ComponentRole::Topic, 'Chủ đề', 'Người hoặc vật mà câu đang nói đến.'],
            ['は', 'wa', ComponentRole::Particle, 'Trợ từ chủ đề', 'Đánh dấu N1 là chủ đề. Đọc là "wa".'],
            ['N2', null, ComponentRole::Predicate, 'Điều bị phủ định', 'Thông tin không đúng về N1.'],
            ['じゃ ありません', 'ja arimasen', ComponentRole::Copula, 'Không phải là (lịch sự)', 'Thay cho です trong câu phủ định.'],
        ], examples: [
            ['{私|わたし}は{先生|せんせい}じゃ ありません。', 'watashi wa sensei ja arimasen.', 'Tôi không phải là giáo viên.', null],
            ['ハイさんは{学生|がくせい}じゃ ありません。{会社員|かいしゃいん}です。', 'Hai-san wa gakusei ja arimasen. Kaishain desu.', 'Anh Hải không phải là sinh viên. Anh ấy là nhân viên công ty.', 'Câu thứ hai bỏ chủ đề vì đã rõ đang nói về anh Hải.'],
            ['{私|わたし}は{日本人|にほんじん}では ありません。ベトナム{人|じん}です。', 'watashi wa Nihon-jin dewa arimasen. Betonamu-jin desu.', 'Tôi không phải là người Nhật. Tôi là người Việt Nam.', null],
        ], mistakes: [
            ['{私|わたし}は{学生|がくせい}です ありません。', '{私|わたし}は{学生|がくせい}じゃ ありません。', 'Không giữ です trong câu phủ định: じゃ ありません thay hẳn cho です.'],
            ['{私|わたし}は{先生|せんせい}ないです。', '{私|わたし}は{先生|せんせい}じゃ ありません。', 'ない không gắn thẳng vào danh từ. Sau danh từ phải có じゃ (hoặc では).'],
        ]);
    }

    private function grammarAgemasu(Lesson $lesson): GrammarPoint
    {
        return $this->grammar($lesson, 'vte-agemasu', [
            'title_vi' => 'Làm việc gì đó cho người khác',
            'structure_ja' => 'Vて あげます',
            'romaji' => 'V-te agemasu',
            'meaning_vi' => 'Làm V cho ai đó',
            'literal_meaning_vi' => 'Làm V rồi "cho" người khác (あげます: cho, tặng).',
            'function_vi' => 'Diễn tả một hành động mang lại lợi ích cho người khác. Người làm là chủ ngữ; あげます cho biết lợi ích đi từ người làm sang người nhận.',
            'speaker_perspective_vi' => 'Nhìn từ phía người làm: người nói (hoặc người thuộc phía người nói) làm cho người khác. Khi người khác làm cho mình thì dùng てくれます.',
            'sort_order' => 1,
        ], sections: [
            Section::Meaning->value => "**Vて あげます** nghĩa là **làm V cho ai đó**, với ý hành động đó giúp ích cho người nhận.\n\n{私|わたし}は{友達|ともだち}に{英語|えいご}を{教|おし}えて あげました。 = Tôi đã dạy tiếng Anh cho bạn.",
            Section::Purpose->value => "Động từ thường, như {教|おし}えます (dạy), chỉ nói *ai làm gì*. Thêm あげます để nói rõ thêm: hành động này **mang lại lợi ích cho người khác**, và lợi ích đi **từ người làm sang người nhận**.\n\nTiếng Nhật luôn nói rõ hướng của việc cho và nhận, kể cả khi thứ được \"cho\" là một hành động giúp đỡ.",
            Section::Formation->value => 'Chia động từ sang **thể て** rồi thêm **あげます**. Phần あげます chia như một động từ bình thường: あげました (quá khứ), あげません (phủ định).',
            Section::Components->value => 'Trong câu {私|わたし}は{友達|ともだち}に{英語|えいご}を{教|おし}えて あげました:',
            Section::Particles->value => "- **は** đứng sau người làm: người làm là chủ đề của câu.\n- **Trợ từ của người nhận giữ nguyên theo động từ gốc.** {教|おし}えます dùng に cho người được dạy, nên nói {友達|ともだち}**に** {教|おし}えて あげます.\n- Với động từ dùng を cho người, như {送|おく}ります (đưa ai đó đi), người nhận đi với **を**: {友達|ともだち}**を** {駅|えき}まで {送|おく}って あげました.\n- Khi giúp với đồ vật của người nhận, dùng **の**: {友達|ともだち}**の** {荷物|にもつ}を {持|も}って あげました (xách hành lý giúp bạn).",
            Section::Usage->value => "- Khi **bạn (hoặc người phía bạn)** làm việc gì đó giúp người khác.\n- Khi kể chuyện một người làm giúp một người khác: {鈴木|すずき}さんは{高橋|たかはし}さんに{地図|ちず}を かいて あげました.\n- **Không dùng** khi người khác làm cho bạn: khi đó dùng **Vて くれます**.\n- Tránh nói thẳng với người trên, vì có thể nghe như đang kể công.",
            Section::Comparison->value => "| Mẫu | Ai làm? | Ai nhận lợi ích? | Góc nhìn |\n|---|---|---|---|\n| Vて あげます | Chủ ngữ (thường là tôi) | Người khác | Từ người làm |\n| Vて くれます | Người khác | Tôi / người phía tôi | Từ người nhận (tôi) |\n| Vて もらいます | Người khác (đi với に) | Chủ ngữ (thường là tôi) | Người nhận là chủ ngữ |",
            Section::Mistakes->value => '',
        ], rules: [
            [FormationInput::VerbTe, 'Vて + あげます', '{教|おし}えます → {教|おし}えて → {教|おし}えて あげます', 'Động từ nhóm II'],
            [FormationInput::VerbTe, 'Vて + あげます', '{貸|か}します → {貸|か}して → {貸|か}して あげます', 'Động từ nhóm I'],
        ], components: [
            ['{私|わたし}は', 'watashi wa', ComponentRole::Actor, 'Người làm', 'Người thực hiện hành động và đem lại lợi ích. Là chủ đề, đi với は.'],
            ['{友達|ともだち}に', 'tomodachi ni', ComponentRole::Receiver, 'Người nhận lợi ích', 'Đi với に vì động từ {教|おし}えます dùng に cho người được dạy.'],
            ['{英語|えいご}を', 'eigo o', ComponentRole::Object, 'Thứ được dạy', 'Tân ngữ của {教|おし}えます, đi với を.'],
            ['{教|おし}えて', 'oshiete', ComponentRole::Action, 'Hành động (thể て)', 'Động từ {教|おし}えます chia sang thể て để nối với あげます.'],
            ['あげました', 'agemashita', ComponentRole::Auxiliary, 'Hướng của lợi ích', 'Cho biết lợi ích đi từ người làm sang người nhận. Chia thì ở phần này.'],
        ], examples: [
            ['{私|わたし}は{友達|ともだち}に{英語|えいご}を{教|おし}えて あげました。', 'watashi wa tomodachi ni eigo o oshiete agemashita.', 'Tôi đã dạy tiếng Anh cho bạn.', null],
            ['{私|わたし}は{妹|いもうと}に{本|ほん}を{貸|か}して あげました。', 'watashi wa imōto ni hon o kashite agemashita.', 'Tôi đã cho em gái mượn sách.', null],
            ['{私|わたし}は{友達|ともだち}を{駅|えき}まで{送|おく}って あげました。', 'watashi wa tomodachi o eki made okutte agemashita.', 'Tôi đã đưa bạn ra ga.', 'Người nhận đi với を vì {送|おく}ります dùng を cho người được đưa đi.'],
            ['{鈴木|すずき}さんは{高橋|たかはし}さんに{地図|ちず}を かいて あげました。', 'Suzuki-san wa Takahashi-san ni chizu o kaite agemashita.', 'Anh Suzuki đã vẽ bản đồ cho chị Takahashi.', 'Cả người làm và người nhận đều là người khác.'],
        ], mistakes: [
            ['{友達|ともだち}は{私|わたし}に{英語|えいご}を{教|おし}えて あげました。', '{友達|ともだち}は{私|わたし}に{英語|えいご}を{教|おし}えて くれました。', 'Khi người khác làm cho mình, dùng くれます, không dùng あげます.'],
            ['{先生|せんせい}、{荷物|にもつ}を{持|も}って あげます。', '{先生|せんせい}、{荷物|にもつ}を{持|も}ちましょうか。', 'Nói thẳng あげます với người trên có thể nghe như kể công. Khi đề nghị giúp, dùng 〜ましょうか (để tôi … nhé?).'],
            ['{友達|ともだち}に{駅|えき}まで{送|おく}って あげました。', '{友達|ともだち}を{駅|えき}まで{送|おく}って あげました。', 'Trợ từ của người nhận giữ theo động từ gốc: {送|おく}ります dùng を cho người được đưa đi.'],
        ]);
    }

    private function vocabulary(Level $n5, Lesson $lesson1, Lesson $lesson24): void
    {
        // [slug, lesson, kanji, hiragana, romaji, meaning, type, verb group, note, examples]
        $words = [
            ['watashi', $lesson1, '私', 'わたし', 'watashi', 'tôi', WordType::Pronoun, null, null,
                [['{私|わたし}は{学生|がくせい}です。', 'watashi wa gakusei desu.', 'Tôi là sinh viên.']]],
            ['gakusei', $lesson1, '学生', 'がくせい', 'gakusei', 'học sinh, sinh viên', WordType::Noun, null, null,
                [['ミンさんは{学生|がくせい}です。', 'Min-san wa gakusei desu.', 'Anh Minh là sinh viên.']]],
            ['sensei', $lesson1, '先生', 'せんせい', 'sensei', 'thầy giáo, cô giáo; bác sĩ (cách gọi kính trọng)', WordType::Noun, null,
                'Dùng để gọi hoặc nói về người khác một cách kính trọng; không dùng để nói nghề của chính mình.', []],
            ['kaishain', $lesson1, '会社員', 'かいしゃいん', 'kaishain', 'nhân viên công ty', WordType::Noun, null, null,
                [['{私|わたし}は{会社員|かいしゃいん}です。', 'watashi wa kaishain desu.', 'Tôi là nhân viên công ty.']]],
            ['isha', $lesson1, '医者', 'いしゃ', 'isha', 'bác sĩ', WordType::Noun, null, null, []],
            ['jin', $lesson1, '人', 'じん', '-jin', 'người (nước …)', WordType::Suffix, null,
                'Gắn sau tên nước: ベトナム{人|じん} (người Việt Nam).', []],
            ['san', $lesson1, null, 'さん', '-san', 'anh, chị, ông, bà (gọi lịch sự)', WordType::Suffix, null,
                'Gắn sau tên người khác; không dùng cho tên của chính mình.', []],
            ['kuremasu', $lesson24, null, 'くれます', 'kuremasu', 'cho (tôi / người phía tôi)', WordType::Verb, VerbGroup::Two, null,
                [['{友達|ともだち}が{本|ほん}を くれました。', 'tomodachi ga hon o kuremashita.', 'Bạn đã cho tôi quyển sách.']]],
            ['okurimasu', $lesson24, '送ります', 'おくります', 'okurimasu', 'đưa (ai đó) đi; gửi', WordType::Verb, VerbGroup::One, null,
                [['{友達|ともだち}を{駅|えき}まで{送|おく}ります。', 'tomodachi o eki made okurimasu.', 'Tôi đưa bạn ra ga.']]],
            ['shoukai-shimasu', $lesson24, '紹介します', 'しょうかいします', 'shōkai shimasu', 'giới thiệu', WordType::Verb, VerbGroup::Three, null, []],
            ['annai-shimasu', $lesson24, '案内します', 'あんないします', 'annai shimasu', 'hướng dẫn, dẫn đường', WordType::Verb, VerbGroup::Three, null, []],
            ['oshiemasu', null, '教えます', 'おしえます', 'oshiemasu', 'dạy; chỉ (đường, cách làm)', WordType::Verb, VerbGroup::Two, null,
                [['{友達|ともだち}に{英語|えいご}を{教|おし}えます。', 'tomodachi ni eigo o oshiemasu.', 'Tôi dạy tiếng Anh cho bạn.']]],
        ];

        $saved = [];
        foreach ($words as $index => [$slug, $lesson, $kanji, $hiragana, $romaji, $meaning, $type, $group, $note, $examples]) {
            $word = $this->upsert(Vocabulary::class, $slug, [
                'level_id' => $n5->id,
                'lesson_id' => $lesson?->id,
                'kanji' => $kanji,
                'hiragana' => $hiragana,
                'romaji' => $romaji,
                'meaning_vi' => $meaning,
                'word_type' => $type,
                'verb_group' => $group,
                'note_vi' => $note,
                'sort_order' => $index + 1,
            ]);

            $word->examples()->delete();
            foreach ($examples as $i => [$sentence, $exampleRomaji, $translation]) {
                $word->examples()->create([
                    'sentence_ja' => $sentence,
                    'romaji' => $exampleRomaji,
                    'translation_vi' => $translation,
                    'sort_order' => $i + 1,
                ]);
            }

            $saved[$slug] = $word;
        }

        $word = fn (string $slug): Vocabulary => $saved[$slug] ?? throw new LogicException("Unknown demo word {$slug}");

        $word('gakusei')->relatedWords()->syncWithPivotValues([$word('sensei')->id], ['type' => 'related']);
        $word('kuremasu')->relatedWords()->syncWithPivotValues([$word('okurimasu')->id], ['type' => 'related']);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, string>  $sections
     * @param  list<array{0: FormationInput, 1: string, 2: string|null, 3: string|null}>  $rules
     * @param  list<array{0: string, 1: string|null, 2: ComponentRole, 3: string, 4: string|null}>  $components
     * @param  list<array{0: string, 1: string|null, 2: string, 3: string|null}>  $examples
     * @param  list<array{0: string, 1: string, 2: string}>  $mistakes
     */
    private function grammar(Lesson $lesson, string $slug, array $attributes, array $sections, array $rules, array $components, array $examples, array $mistakes): GrammarPoint
    {
        $grammar = $this->upsert(GrammarPoint::class, $slug, [
            ...$attributes,
            'level_id' => $lesson->level_id,
            'lesson_id' => $lesson->id,
        ]);

        // Rebuild child rows so re-running the seeder reflects edits made here.
        $grammar->sections()->delete();
        $grammar->formationRules()->delete();
        $grammar->components()->delete();
        $grammar->examples()->delete();
        $grammar->mistakes()->delete();
        $grammar->references()->delete();

        foreach ($sections as $key => $body) {
            $grammar->sections()->create(['section_key' => $key, 'body_md' => $body]);
        }
        foreach ($rules as $i => [$input, $pattern, $example, $note]) {
            $grammar->formationRules()->create(['input_form' => $input, 'pattern' => $pattern, 'example_ja' => $example, 'note_vi' => $note, 'sort_order' => $i + 1]);
        }
        foreach ($components as $i => [$text, $romaji, $role, $meaning, $explanation]) {
            $grammar->components()->create(['text_ja' => $text, 'romaji' => $romaji, 'role' => $role, 'meaning_vi' => $meaning, 'explanation_vi' => $explanation, 'sort_order' => $i + 1]);
        }
        foreach ($examples as $i => [$sentence, $romaji, $translation, $note]) {
            $grammar->examples()->create(['sentence_ja' => $sentence, 'romaji' => $romaji, 'translation_vi' => $translation, 'note_vi' => $note, 'sort_order' => $i + 1]);
        }
        foreach ($mistakes as $i => [$wrong, $correct, $explanation]) {
            $grammar->mistakes()->create(['wrong_ja' => $wrong, 'correct_ja' => $correct, 'explanation_vi' => $explanation, 'sort_order' => $i + 1]);
        }
        $grammar->references()->create([
            'source_title' => 'Minna no Nihongo Sơ cấp I (bản 2)',
            'locator' => "Bài {$lesson->number}",
            'note' => 'Chỉ dùng để đối chiếu trình tự bài học.',
            'sort_order' => 1,
        ]);

        return $grammar;
    }

    private function relate(GrammarPoint $from, GrammarPoint $to, GrammarRelationType $type): void
    {
        $from->relatedGrammar()->syncWithoutDetaching([$to->id => ['type' => $type->value]]);
    }

    /**
     * Create or update a content root by slug and publish it (local demo only).
     *
     * @template TModel of Course|Level|Lesson|GrammarPoint|Vocabulary
     *
     * @param  class-string<TModel>  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    private function upsert(string $model, string $slug, array $attributes): Course|Level|Lesson|GrammarPoint|Vocabulary
    {
        $record = $model::query()->withTrashed()->firstOrNew(['slug' => $slug]);
        $record->fill($attributes);
        $record->markPublished();
        $record->deleted_at = null;
        $record->save();

        /** @var TModel $record */
        return $record;
    }
}
