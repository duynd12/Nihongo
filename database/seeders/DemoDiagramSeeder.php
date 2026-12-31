<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;

/**
 * Demo diagrams (one of each type) and one comparison, for LOCAL development only.
 * Called by DemoContentSeeder; every definition is validated before it is saved, the
 * same way the CMS will do it. Not reviewed by a Japanese teacher yet.
 */
class DemoDiagramSeeder
{
    private DiagramValidator $validator;

    public function __construct()
    {
        $this->validator = app(DiagramValidator::class);
    }

    public function run(GrammarPoint $desu, GrammarPoint $agemasu, GrammarPoint $kuremasu, GrammarPoint $moraimasu, GrammarPoint $tekara): void
    {
        $this->diagrams($desu, [
            [DiagramType::GrammarStructure, 'Khung câu N1 は N2 です', 'Bấm vào từng ô để xem vai trò của nó trong câu.', $this->desuStructure()],
            [DiagramType::SentenceAnalysis, 'Phân tích câu {私|わたし}は{学生|がくせい}です', null, $this->desuSentence()],
        ]);
        $this->diagrams($agemasu, [
            [DiagramType::ActionFlow, 'Ai làm, ai nhận lợi ích?', 'Mũi tên cho thấy lợi ích đi từ người làm sang người nhận.', $this->agemasuFlow()],
            [DiagramType::ConjugationFlow, 'Từ thể ます đến Vて あげます', null, $this->agemasuConjugation()],
        ]);
        $this->diagrams($kuremasu, [
            [DiagramType::ActionFlow, 'Ai làm, ai nhận lợi ích?', 'Người làm là chủ ngữ, nhưng lợi ích đến với tôi.', $this->kuremasuFlow()],
        ]);
        $this->diagrams($moraimasu, [
            [DiagramType::ActionFlow, 'Ai làm, ai nhận lợi ích?', 'Người nhận là chủ ngữ; người làm đi với に.', $this->moraimasuFlow()],
        ]);
        $this->diagrams($tekara, [
            [DiagramType::Timeline, 'Việc nào xảy ra trước?', null, $this->tekaraTimeline()],
        ]);

        $this->comparison($agemasu, $kuremasu, $moraimasu);
    }

    /** @param  list<array{0: DiagramType, 1: string, 2: string|null, 3: array<string, mixed>}>  $diagrams */
    private function diagrams(GrammarPoint $grammar, array $diagrams): void
    {
        $grammar->diagrams()->delete();

        foreach ($diagrams as $i => [$type, $title, $caption, $definition]) {
            $this->validator->assertValid($type, $definition);
            $grammar->diagrams()->create([
                'type' => $type,
                'title_vi' => $title,
                'caption_vi' => $caption,
                'definition' => $definition,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function comparison(GrammarPoint $agemasu, GrammarPoint $kuremasu, GrammarPoint $moraimasu): void
    {
        $definition = [
            'items' => [
                ['id' => 'ageru', 'label_ja' => 'Vて あげます', 'label_vi' => 'Tôi làm cho người khác', 'grammar_slug' => $agemasu->slug],
                ['id' => 'kureru', 'label_ja' => 'Vて くれます', 'label_vi' => 'Người khác làm cho tôi', 'grammar_slug' => $kuremasu->slug],
                ['id' => 'morau', 'label_ja' => 'Vて もらいます', 'label_vi' => 'Tôi được người khác làm cho', 'grammar_slug' => $moraimasu->slug],
            ],
            'dimensions' => [
                ['id' => 'actor', 'label_vi' => 'Ai làm?', 'values' => [
                    'ageru' => 'Chủ ngữ (thường là tôi hoặc người phía tôi)',
                    'kureru' => 'Người khác, là chủ ngữ (đi với が / は)',
                    'morau' => 'Người khác, đi với に',
                ]],
                ['id' => 'receiver', 'label_vi' => 'Ai nhận lợi ích?', 'values' => [
                    'ageru' => 'Người khác; trợ từ theo động từ gốc (に, を…)',
                    'kureru' => 'Tôi hoặc người phía tôi; {私|わたし}に thường lược bỏ',
                    'morau' => 'Chủ ngữ (thường là tôi), đi với は',
                ]],
                ['id' => 'subject', 'label_vi' => 'Chủ ngữ của câu', 'values' => [
                    'ageru' => 'Người làm',
                    'kureru' => 'Người làm',
                    'morau' => 'Người nhận',
                ]],
                ['id' => 'viewpoint', 'label_vi' => 'Góc nhìn', 'values' => [
                    'ageru' => 'Từ người làm',
                    'kureru' => 'Từ người nhận (tôi), thường kèm ý biết ơn',
                    'morau' => 'Từ người nhận (tôi), thường kèm ý biết ơn',
                ]],
            ],
            'examples' => [
                ['item' => 'ageru', 'ja' => '{私|わたし}は{友達|ともだち}に{日本語|にほんご}を{教|おし}えて あげました。', 'vi' => 'Tôi đã dạy tiếng Nhật cho bạn.'],
                ['item' => 'kureru', 'ja' => '{友達|ともだち}が{日本語|にほんご}を{教|おし}えて くれました。', 'vi' => 'Bạn đã dạy tiếng Nhật cho tôi.'],
                ['item' => 'morau', 'ja' => '{私|わたし}は{友達|ともだち}に{日本語|にほんご}を{教|おし}えて もらいました。', 'vi' => 'Tôi được bạn dạy tiếng Nhật.'],
            ],
            'notes_vi' => [
                'Câu với くれます và câu với もらいます có thể tả cùng một việc; khác nhau ở chỗ ai làm chủ ngữ.',
            ],
        ];
        $this->validator->assertValid(DiagramType::Comparison, $definition);

        $comparison = GrammarComparison::query()->withTrashed()->firstOrNew(['slug' => 'agemasu-kuremasu-moraimasu']);
        $comparison->fill([
            'level_id' => $agemasu->level_id,
            'title_vi' => 'あげます・くれます・もらいます',
            'summary_vi' => 'Ba cách nói về việc làm giúp người khác: ai làm, ai nhận, và ai là chủ ngữ của câu.',
            'body_md' => "Mẹo nhớ: hãy hỏi **ai làm chủ ngữ** và **lợi ích đi về phía ai**.\n\n- Lợi ích đi **ra khỏi** tôi → あげます.\n- Lợi ích đi **về phía** tôi, người làm là chủ ngữ → くれます.\n- Lợi ích đi **về phía** tôi, tôi là chủ ngữ → もらいます.",
            'definition' => $definition,
            'sort_order' => 1,
        ]);
        $comparison->markPublished();
        $comparison->deleted_at = null;
        $comparison->save();
        $comparison->grammarPoints()->sync([
            $agemasu->id => ['sort_order' => 1],
            $kuremasu->id => ['sort_order' => 2],
            $moraimasu->id => ['sort_order' => 3],
        ]);
    }

    /** @return array<string, mixed> */
    private function desuStructure(): array
    {
        return [
            'slots' => [
                ['id' => 'n1', 'ja' => 'N1', 'vi' => 'Chủ đề', 'role' => 'topic', 'explanation_vi' => 'Người hoặc vật mà câu nói đến. Có thể lược bỏ khi đã rõ, ví dụ khi đang nói về chính mình.', 'optional' => true,
                    'example' => ['ja' => '{私|わたし}', 'vi' => 'tôi']],
                ['id' => 'wa', 'ja' => 'は', 'romaji' => 'wa', 'vi' => 'Trợ từ chủ đề', 'role' => 'particle', 'explanation_vi' => 'Đánh dấu N1 là chủ đề. Viết は nhưng đọc là "wa".'],
                ['id' => 'n2', 'ja' => 'N2', 'vi' => 'Nội dung nói về N1', 'role' => 'predicate', 'explanation_vi' => 'Thông tin về chủ đề: tên, nghề nghiệp, quốc tịch…',
                    'example' => ['ja' => '{学生|がくせい}', 'vi' => 'sinh viên']],
                ['id' => 'desu', 'ja' => 'です', 'romaji' => 'desu', 'vi' => 'Kết thúc câu lịch sự', 'role' => 'copula', 'explanation_vi' => 'Đứng cuối câu danh từ. Ý "là" của câu nằm ở đây, không nằm ở は.'],
            ],
            'links' => [
                ['from' => 'wa', 'to' => 'n1', 'label_vi' => 'đánh dấu chủ đề'],
                ['from' => 'n2', 'to' => 'n1', 'label_vi' => 'nói về'],
            ],
            'notes_vi' => ['Tiếng Nhật không có từ nào đứng giữa câu ở vị trí của chữ "là"; です ở cuối câu.'],
        ];
    }

    /** @return array<string, mixed> */
    private function desuSentence(): array
    {
        return [
            'sentence' => ['ja' => '{私|わたし}は{学生|がくせい}です。', 'romaji' => 'watashi wa gakusei desu.', 'vi' => 'Tôi là sinh viên.'],
            'tokens' => [
                ['id' => 'watashi', 'ja' => '{私|わたし}', 'romaji' => 'watashi', 'vi' => 'tôi', 'role' => 'topic', 'particle' => 'は', 'explanation_vi' => 'Chủ đề của câu: câu đang nói về "tôi".'],
                ['id' => 'wa', 'ja' => 'は', 'romaji' => 'wa', 'vi' => 'trợ từ chủ đề', 'role' => 'particle', 'explanation_vi' => 'Cho biết {私|わたし} là chủ đề. Đọc là "wa".'],
                ['id' => 'gakusei', 'ja' => '{学生|がくせい}', 'romaji' => 'gakusei', 'vi' => 'sinh viên', 'role' => 'predicate', 'explanation_vi' => 'Thông tin về chủ đề.'],
                ['id' => 'desu', 'ja' => 'です', 'romaji' => 'desu', 'vi' => 'là (lịch sự)', 'role' => 'copula', 'explanation_vi' => 'Kết thúc câu danh từ một cách lịch sự.'],
            ],
            'relations' => [
                ['from' => 'wa', 'to' => 'watashi', 'label_vi' => 'đánh dấu chủ đề'],
                ['from' => 'gakusei', 'to' => 'watashi', 'label_vi' => 'nói về'],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private function agemasuFlow(): array
    {
        return [
            'sentence' => ['ja' => '{私|わたし}は{友達|ともだち}に{英語|えいご}を{教|おし}えて あげました。', 'romaji' => 'watashi wa tomodachi ni eigo o oshiete agemashita.', 'vi' => 'Tôi đã dạy tiếng Anh cho bạn.'],
            'actor' => ['id' => 'watashi', 'ja' => '{私|わたし}', 'romaji' => 'watashi', 'vi' => 'Tôi: người thực hiện hành động', 'role' => 'actor', 'particle' => 'は',
                'explanation_vi' => 'Người làm và đem lại lợi ích. Là chủ đề của câu, đi với は.',
                'example' => ['ja' => '{私|わたし}は{妹|いもうと}に{本|ほん}を{貸|か}して あげました。', 'vi' => 'Tôi đã cho em gái mượn sách.']],
            'receiver' => ['id' => 'tomodachi', 'ja' => '{友達|ともだち}', 'romaji' => 'tomodachi', 'vi' => 'Bạn: người nhận lợi ích', 'role' => 'receiver', 'particle' => 'に',
                'explanation_vi' => 'Đi với に vì động từ {教|おし}えます dùng に cho người được dạy. Với động từ khác, trợ từ có thể khác (ví dụ {送|おく}ります dùng を).'],
            'action' => ['id' => 'oshiete_ageru', 'ja' => '{教|おし}えて あげました', 'romaji' => 'oshiete agemashita', 'vi' => 'đã dạy (cho)', 'role' => 'action',
                'explanation_vi' => '{教|おし}えて (thể て) cho biết hành động; あげました cho biết lợi ích đi từ người làm sang người khác.'],
            'object' => ['id' => 'eigo', 'ja' => '{英語|えいご}', 'romaji' => 'eigo', 'vi' => 'tiếng Anh', 'role' => 'object', 'particle' => 'を',
                'explanation_vi' => 'Thứ được dạy: tân ngữ của {教|おし}えます.'],
            'benefit' => ['label_vi' => 'Lợi ích đi từ người làm sang người nhận', 'ja' => 'あげます'],
            'subject' => 'actor',
            'perspective_vi' => 'Câu nhìn từ phía người làm. Người làm là chủ ngữ, thường là tôi hoặc người phía tôi.',
        ];
    }

    /** @return array<string, mixed> */
    private function kuremasuFlow(): array
    {
        return [
            'sentence' => ['ja' => '{友達|ともだち}が{日本語|にほんご}を{教|おし}えて くれました。', 'romaji' => 'tomodachi ga nihongo o oshiete kuremashita.', 'vi' => 'Bạn đã dạy tiếng Nhật cho tôi.'],
            'actor' => ['id' => 'tomodachi', 'ja' => '{友達|ともだち}', 'romaji' => 'tomodachi', 'vi' => 'Bạn: người thực hiện hành động', 'role' => 'actor', 'particle' => 'が',
                'explanation_vi' => 'Người làm là chủ ngữ, đi với が (hoặc は).'],
            'receiver' => ['id' => 'watashi', 'ja' => '{私|わたし}', 'romaji' => 'watashi', 'vi' => 'Tôi: người nhận lợi ích', 'role' => 'receiver', 'particle' => 'に', 'optional' => true,
                'explanation_vi' => 'くれます đã cho biết người nhận là tôi, nên {私|わたし}に thường không nói ra.'],
            'action' => ['id' => 'oshiete_kureru', 'ja' => '{教|おし}えて くれました', 'romaji' => 'oshiete kuremashita', 'vi' => 'đã dạy (cho tôi)', 'role' => 'action',
                'explanation_vi' => 'くれました cho biết lợi ích đến với người nói.'],
            'object' => ['id' => 'nihongo', 'ja' => '{日本語|にほんご}', 'romaji' => 'nihongo', 'vi' => 'tiếng Nhật', 'role' => 'object', 'particle' => 'を',
                'explanation_vi' => 'Thứ được dạy: tân ngữ của {教|おし}えます.'],
            'benefit' => ['label_vi' => 'Lợi ích đến với tôi', 'ja' => 'くれます'],
            'subject' => 'actor',
            'perspective_vi' => 'Người làm là chủ ngữ, nhưng câu được nói từ phía người nhận (tôi), thường kèm ý biết ơn.',
        ];
    }

    /** @return array<string, mixed> */
    private function moraimasuFlow(): array
    {
        return [
            'sentence' => ['ja' => '{私|わたし}は{友達|ともだち}に{日本語|にほんご}を{教|おし}えて もらいました。', 'romaji' => 'watashi wa tomodachi ni nihongo o oshiete moraimashita.', 'vi' => 'Tôi được bạn dạy tiếng Nhật.'],
            'actor' => ['id' => 'tomodachi', 'ja' => '{友達|ともだち}', 'romaji' => 'tomodachi', 'vi' => 'Bạn: người thực hiện hành động', 'role' => 'actor', 'particle' => 'に',
                'explanation_vi' => 'Trong mẫu もらいます, に đánh dấu người làm (không phải người nhận).'],
            'receiver' => ['id' => 'watashi', 'ja' => '{私|わたし}', 'romaji' => 'watashi', 'vi' => 'Tôi: người nhận lợi ích', 'role' => 'receiver', 'particle' => 'は',
                'explanation_vi' => 'Người nhận là chủ ngữ của câu, đi với は.'],
            'action' => ['id' => 'oshiete_morau', 'ja' => '{教|おし}えて もらいました', 'romaji' => 'oshiete moraimashita', 'vi' => 'đã được dạy', 'role' => 'action',
                'explanation_vi' => 'もらいました cho biết chủ ngữ là người nhận hành động.'],
            'object' => ['id' => 'nihongo', 'ja' => '{日本語|にほんご}', 'romaji' => 'nihongo', 'vi' => 'tiếng Nhật', 'role' => 'object', 'particle' => 'を',
                'explanation_vi' => 'Thứ được dạy: tân ngữ của {教|おし}えます.'],
            'benefit' => ['label_vi' => 'Tôi nhận được hành động', 'ja' => 'もらいます'],
            'subject' => 'receiver',
            'perspective_vi' => 'Câu nói từ phía người nhận, và người nhận làm chủ ngữ.',
        ];
    }

    /** @return array<string, mixed> */
    private function agemasuConjugation(): array
    {
        return [
            'paths' => [
                ['id' => 'group2', 'label_vi' => 'Động từ nhóm II: {教|おし}えます', 'base' => ['id' => 'oshiemasu', 'ja' => '{教|おし}えます', 'romaji' => 'oshiemasu', 'label_vi' => 'thể ます'],
                    'steps' => [
                        ['rule_vi' => 'Bỏ ます, thêm て', 'result' => ['id' => 'oshiete', 'ja' => '{教|おし}えて', 'romaji' => 'oshiete', 'label_vi' => 'thể て']],
                        ['rule_vi' => 'Thêm あげます', 'result' => ['id' => 'oshiete_agemasu', 'ja' => '{教|おし}えて あげます', 'romaji' => 'oshiete agemasu', 'label_vi' => 'Vて あげます']],
                    ]],
                ['id' => 'group1', 'label_vi' => 'Động từ nhóm I: {貸|か}します', 'base' => ['id' => 'kashimasu', 'ja' => '{貸|か}します', 'romaji' => 'kashimasu', 'label_vi' => 'thể ます'],
                    'steps' => [
                        ['rule_vi' => 'し → して', 'result' => ['id' => 'kashite', 'ja' => '{貸|か}して', 'romaji' => 'kashite', 'label_vi' => 'thể て', 'explanation_vi' => 'Động từ nhóm I có đuôi し: đổi し thành して.']],
                        ['rule_vi' => 'Thêm あげます', 'result' => ['id' => 'kashite_agemasu', 'ja' => '{貸|か}して あげます', 'romaji' => 'kashite agemasu', 'label_vi' => 'Vて あげます']],
                    ]],
            ],
            'notes_vi' => ['Thì của câu nằm ở phần あげます: あげました (quá khứ), あげません (phủ định).'],
        ];
    }

    /** @return array<string, mixed> */
    private function tekaraTimeline(): array
    {
        return [
            'sentence' => ['ja' => '{手|て}を{洗|あら}ってから、ご{飯|はん}を{食|た}べます。', 'romaji' => 'te o aratte kara, gohan o tabemasu.', 'vi' => 'Tôi rửa tay xong rồi mới ăn cơm.'],
            'events' => [
                ['id' => 'wash', 'ja' => '{手|て}を{洗|あら}って', 'romaji' => 'te o aratte', 'vi' => 'rửa tay', 'role' => 'action',
                    'explanation_vi' => 'Việc làm trước, ở thể て. Thể て không mang thì.'],
                ['id' => 'eat', 'ja' => 'ご{飯|はん}を{食|た}べます', 'romaji' => 'gohan o tabemasu', 'vi' => 'ăn cơm', 'role' => 'action',
                    'explanation_vi' => 'Việc làm sau. Động từ cuối câu quyết định thì của cả câu.'],
            ],
            'connectors' => [
                ['from' => 'wash', 'to' => 'eat', 'label_vi' => 'xong rồi mới', 'ja' => 'から'],
            ],
            'notes_vi' => ['Sau thể て, から nghĩa là "sau khi", khác với から "vì" và から "từ".'],
        ];
    }
}
