<?php

/*
| Comparison pages for N5: patterns learners mix up. Loaded by N5DiagramSeeder.
| Format: see ../n4/comparisons.php. title_vi and summary_vi must not contain furigana markup.
*/

return [
    [
        'slug' => 'kore-kono-koko',
        'title_vi' => 'これ・この・ここ',
        'summary_vi' => 'Chỉ vật, chỉ danh từ hay chỉ nơi chốn: ba nhóm từ bắt đầu giống nhau nhưng dùng khác nhau.',
        'body_md' => "Chữ đầu cho biết **khoảng cách**: こ gần người nói, そ gần người nghe, あ xa cả hai, ど để hỏi.\n\nPhần sau cho biết **loại từ**:\n\n- **れ** đứng một mình, thay cho đồ vật.\n- **の** luôn cần danh từ ngay sau.\n- **こ** chỉ nơi chốn.",
        'items' => [
            'kore' => ['kore-sore-are', 'これ', 'Cái này'],
            'kono' => ['kono-sono-ano-n', 'この N', 'N này'],
            'koko' => ['koko-soko-asoko', 'ここ', 'Chỗ này'],
        ],
        'rows' => [
            ['near', 'Gần người nói', ['これ', 'この N', 'ここ']],
            ['listener', 'Gần người nghe', ['それ', 'その N', 'そこ']],
            ['far', 'Xa cả hai', ['あれ', 'あの N', 'あそこ']],
            ['ask', 'Để hỏi', ['どれ', 'どの N', 'どこ']],
            ['noun', 'Cần danh từ phía sau?', ['Không', 'Bắt buộc', 'Không']],
            ['person', 'Dùng cho người?', ['Không', 'Có: この {人|ひと}', 'Không']],
        ],
        'examples' => [
            ['kore', 'これは {辞書|じしょ}です。', 'Đây là từ điển.'],
            ['kono', 'この {辞書|じしょ}は わたしのです。', 'Quyển từ điển này là của tôi.'],
            ['koko', 'ここは {教室|きょうしつ}です。', 'Đây là lớp học.'],
        ],
    ],
    [
        'slug' => 'basho-ni-de-e',
        'title_vi' => 'Nơi chốn với に・で・へ',
        'summary_vi' => 'Cùng một địa điểm nhưng trợ từ thay đổi theo động từ: ở đó, làm gì ở đó, hay đi tới đó.',
        'body_md' => "Nhìn vào **động từ cuối câu**:\n\n- あります, います → **に**: có hoặc ở tại đó.\n- Hành động như {食|た}べます, {買|か}います → **で**: làm việc đó tại đó.\n- {行|い}きます, {来|き}ます, {帰|かえ}ります → **へ**: hướng đi tới (cũng dùng được に).",
        'items' => [
            'ni' => ['n-wa-basho-ni', '{場所|ばしょ} に', 'Ở tại'],
            'de' => ['n-basho-de-v', '{場所|ばしょ} で', 'Làm gì tại'],
            'e' => ['n-basho-e-ikimasu', '{場所|ばしょ} へ', 'Đi tới'],
        ],
        'rows' => [
            ['role', 'Vai trò của nơi chốn', ['Nơi tồn tại', 'Nơi diễn ra hành động', 'Đích đến']],
            ['verb', 'Động từ đi cùng', ['あります, います', '{食|た}べます, {買|か}います, {会|あ}います…', '{行|い}きます, {来|き}ます, {帰|かえ}ります']],
            ['park', 'Với {公園|こうえん}', ['{公園|こうえん}に います', '{公園|こうえん}で {遊|あそ}びます', '{公園|こうえん}へ {行|い}きます']],
        ],
        'examples' => [
            ['ni', 'ミンさんは {食堂|しょくどう}に います。', 'Anh Minh ở nhà ăn.'],
            ['de', '{食堂|しょくどう}で {昼|ひる}ごはんを {食|た}べます。', 'Tôi ăn trưa ở nhà ăn.'],
            ['e', '{食堂|しょくどう}へ {行|い}きます。', 'Tôi đi đến nhà ăn.'],
        ],
    ],
    [
        'slug' => 'masen-ka-mashou-mashou-ka',
        'title_vi' => '～ませんか・～ましょう・～ましょうか',
        'summary_vi' => 'Mời, rủ cùng làm và đề nghị làm giúp: ai là người làm việc đó?',
        'body_md' => "Hỏi hai câu:\n\n- **Người nghe đã đồng ý chưa?** Chưa biết → ませんか. Gần như đồng ý rồi → ましょう.\n- **Ai làm?** Cả hai cùng làm → ませんか, ましょう. Tôi làm cho bạn → ましょうか.",
        'items' => [
            'masenka' => ['v-masen-ka', 'V ませんか', 'Mời, rủ'],
            'mashou' => ['v-mashou', 'V ましょう', 'Cùng làm nào'],
            'mashouka' => ['v-mashou-ka', 'V ましょうか', 'Để tôi làm giúp nhé'],
        ],
        'rows' => [
            ['who', 'Ai làm?', ['Cả hai cùng làm', 'Cả hai cùng làm', 'Người nói làm']],
            ['tone', 'Sắc thái', ['Hỏi ý, dễ từ chối', 'Kéo người nghe cùng làm', 'Đề nghị giúp']],
            ['yes', 'Đồng ý', ['ええ、いいですね。', 'ええ、{行|い}きましょう。', 'ええ、お{願|ねが}いします。']],
            ['no', 'Từ chối', ['すみません、ちょっと…', 'すみません、ちょっと…', 'いいえ、けっこうです。']],
        ],
        'examples' => [
            ['masenka', '{一緒|いっしょ}に {映画|えいが}を {見|み}ませんか。', 'Anh đi xem phim cùng tôi không?'],
            ['mashou', '{五時|ごじ}に {会|あ}いましょう。', 'Gặp nhau lúc 5 giờ nhé.'],
            ['mashouka', '{荷物|にもつ}を {持|も}ちましょうか。', 'Để tôi xách hành lý giúp nhé?'],
        ],
    ],
    [
        'slug' => 'to-ya',
        'title_vi' => 'N1 と N2・N1 や N2',
        'summary_vi' => 'Cả hai đều là "và", nhưng một bên kể đủ, một bên chỉ nêu ví dụ.',
        'body_md' => "**と** kể hết mọi thứ: ngoài những thứ vừa nêu, không còn gì khác.\n\n**や** chỉ nêu vài thứ tiêu biểu: vẫn còn thứ khác. Hay đi với など ở cuối.\n\nCả hai **chỉ nối danh từ**, không nối động từ hay tính từ.",
        'items' => [
            'to' => ['n1-to-n2', 'N1 と N2', 'N1 và N2'],
            'ya' => ['n1-ya-n2', 'N1 や N2（など）', 'N1, N2 và những thứ khác'],
        ],
        'rows' => [
            ['all', 'Kể đủ chưa?', ['Đủ hết', 'Chỉ vài ví dụ']],
            ['nado', 'Đi với など?', ['Không', 'Thường có']],
        ],
        'examples' => [
            ['to', '{箱|はこ}の {中|なか}に {手紙|てがみ}と {写真|しゃしん}が あります。', 'Trong hộp có thư và ảnh (chỉ hai thứ đó).'],
            ['ya', '{箱|はこ}の {中|なか}に {手紙|てがみ}や {写真|しゃしん}などが あります。', 'Trong hộp có thư, ảnh và những thứ khác.'],
        ],
    ],
    [
        'slug' => 'ga-arimasu-wa-arimasu',
        'title_vi' => '～に N が あります・N は ～に あります',
        'summary_vi' => 'Ở đó có gì, hay vật đó ở đâu: khác nhau ở điều người nghe đã biết.',
        'body_md' => "- Muốn nói **ở đó có gì** → nơi chốn nói trước, vật là thông tin mới nên đi với **が**.\n- Muốn nói **vật đó ở đâu** → vật đã biết nên đi với **は**, nơi chốn là thông tin mới.",
        'items' => [
            'ga' => ['n-basho-ni-n-ga', '～に N が あります', 'Ở … có N'],
            'wa' => ['n-wa-basho-ni', 'N は ～に あります', 'N ở …'],
        ],
        'rows' => [
            ['question', 'Trả lời câu hỏi', ['{何|なに}が ありますか', 'どこに ありますか']],
            ['new', 'Thông tin mới', ['Vật hoặc người', 'Nơi chốn']],
            ['particle', 'N đi với', ['が', 'は']],
        ],
        'examples' => [
            ['ga', '{机|つくえ}の {上|うえ}に {本|ほん}が あります。', 'Trên bàn có một quyển sách.'],
            ['wa', '{本|ほん}は {机|つくえ}の {上|うえ}に あります。', 'Quyển sách ở trên bàn.'],
        ],
    ],
    [
        'slug' => 'hoshii-tai',
        'title_vi' => 'N が ほしい・V たい',
        'summary_vi' => 'Muốn có một thứ hay muốn làm một việc: nhìn từ đứng trước là danh từ hay động từ.',
        'body_md' => "- Trước là **danh từ** → が ほしいです.\n- Trước là **động từ** → bỏ ます, thêm たいです.\n\nCả hai chia như **tính từ い** và chỉ nói về mong muốn của chính mình, hoặc hỏi người nghe.",
        'items' => [
            'hoshii' => ['n-ga-hoshii', 'N が ほしいです', 'Muốn có N'],
            'tai' => ['v-masu-tai', 'V たいです', 'Muốn làm V'],
        ],
        'rows' => [
            ['before', 'Đi sau', ['Danh từ + が', 'Động từ bỏ ます']],
            ['negative', 'Phủ định', ['ほしくないです', '{行|い}きたくないです']],
            ['past', 'Quá khứ', ['ほしかったです', '{行|い}きたかったです']],
        ],
        'examples' => [
            ['hoshii', 'わたしは {車|くるま}が ほしいです。', 'Tôi muốn có ô tô.'],
            ['tai', 'わたしは {車|くるま}を {買|か}いたいです。', 'Tôi muốn mua ô tô.'],
        ],
    ],
    [
        'slug' => 'phep-cam-phai-khong-can',
        'title_vi' => 'Được phép, bị cấm, phải làm, không cần làm',
        'summary_vi' => 'Bốn mẫu quy định đi thành hai cặp đối nhau.',
        'body_md' => "Hai cặp ngược nghĩa:\n\n- **Được làm** (て も いいです) và **không được làm** (て は いけません): dùng thể **て**.\n- **Phải làm** (なければ なりません) và **không cần làm** (なくても いいです): dùng thể **ない**.",
        'items' => [
            'may' => ['vte-mo-ii', 'V て も いいです', 'Được phép'],
            'mustnot' => ['vte-wa-ikemasen', 'V て は いけません', 'Không được'],
            'must' => ['v-nakereba-narimasen', 'V なければ なりません', 'Phải'],
            'neednot' => ['v-nakute-mo-ii', 'V なくても いいです', 'Không cần'],
        ],
        'rows' => [
            ['form', 'Thể đi trước', ['Thể て', 'Thể て', 'Thể ない', 'Thể ない']],
            ['enter', '{入|はい}ります', ['{入|はい}っても いいです', '{入|はい}っては いけません', '{入|はい}らなければ なりません', '{入|はい}らなくても いいです']],
            ['opposite', 'Ngược với', ['て は いけません', 'て も いいです', 'なくても いいです', 'なければ なりません']],
        ],
        'examples' => [
            ['may', '{写真|しゃしん}を {撮|と}っても いいです。', 'Được chụp ảnh.'],
            ['mustnot', 'ここで たばこを {吸|す}っては いけません。', 'Không được hút thuốc ở đây.'],
            ['must', '{薬|くすり}を {飲|の}まなければ なりません。', 'Tôi phải uống thuốc.'],
            ['neednot', '{明日|あした} {来|こ}なくても いいです。', 'Ngày mai không cần đến.'],
        ],
    ],
    [
        'slug' => 'te-tekara-maeni',
        'title_vi' => 'V て・V てから・V る まえに',
        'summary_vi' => 'Ba cách sắp thứ tự hai việc: kể lần lượt, nhấn việc làm xong trước, hoặc nói việc sau trước.',
        'body_md' => "- **て** chỉ kể lần lượt, nối được nhiều việc.\n- **てから** nhấn mạnh: xong việc này rồi **mới** làm việc kia.\n- **まえに** đảo lại: nói việc xảy ra **sau** trước. Luôn dùng thể từ điển, kể cả khi đã qua.",
        'items' => [
            'te' => ['v1te-v2te', 'V1 て、V2', 'V1 rồi V2'],
            'tekara' => ['v1te-kara-v2', 'V1 てから、V2', 'Xong V1 mới V2'],
            'maeni' => ['v-mae-ni', 'V1 る まえに、V2', 'Trước khi V1 thì V2'],
        ],
        'rows' => [
            ['first', 'Việc nào làm trước?', ['V1', 'V1', 'V2']],
            ['count', 'Nối được mấy việc?', ['Hai việc trở lên', 'Hai việc', 'Hai việc']],
            ['form', 'Thể của V1', ['Thể て', 'Thể て + から', 'Thể từ điển']],
        ],
        'examples' => [
            ['te', '{手|て}を {洗|あら}って、ごはんを {食|た}べます。', 'Tôi rửa tay rồi ăn cơm.'],
            ['tekara', '{手|て}を {洗|あら}ってから、ごはんを {食|た}べます。', 'Rửa tay xong tôi mới ăn cơm.'],
            ['maeni', 'ごはんを {食|た}べる まえに、{手|て}を {洗|あら}います。', 'Trước khi ăn cơm tôi rửa tay.'],
        ],
    ],
    [
        'slug' => 'toki-to-tara',
        'title_vi' => '～とき・～と・～たら',
        'summary_vi' => 'Khi, hễ và nếu: chọn theo vế sau là gì.',
        'body_md' => "Nhìn **vế sau**:\n\n- Kết quả **lần nào cũng xảy ra** (máy móc, đường đi, tự nhiên) → **と**.\n- Ý muốn, lời nhờ, lời rủ sau một **điều kiện** → **たら**. Không dùng と.\n- Chỉ nói **vào lúc nào** → **とき**.",
        'items' => [
            'toki' => ['v-toki', '～とき', 'Khi, lúc'],
            'to' => ['v-to-s', '～と', 'Hễ … là'],
            'tara' => ['tara', '～たら', 'Nếu'],
        ],
        'rows' => [
            ['meaning', 'Nói điều gì?', ['Thời điểm', 'Kết quả tất yếu', 'Điều kiện']],
            ['form', 'Động từ trước nó', ['Thể thông thường', 'Thể từ điển hoặc thể ない', 'Thể た + ら']],
            ['request', 'Vế sau là nhờ, rủ, muốn?', ['Được', 'Không được', 'Được']],
        ],
        'examples' => [
            ['toki', '{道|みち}が わからない とき、{電話|でんわ}を かけて ください。', 'Khi không biết đường, hãy gọi điện.'],
            ['to', 'この ボタンを {押|お}すと、お{釣|つ}りが {出|で}ます。', 'Hễ nhấn nút này là tiền thừa ra.'],
            ['tara', '{雨|あめ}が {降|ふ}ったら、{出|で}かけません。', 'Nếu mưa thì tôi không ra ngoài.'],
        ],
    ],
];
