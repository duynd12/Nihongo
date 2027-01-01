<?php

// Bài 48. Format: see ../n5/bai-01.php.

return [
    'number' => 48,
    'title_vi' => 'Sai khiến: bắt làm và cho phép làm',
    'title_ja' => '{使役形|しえきけい}',
    'summary_vi' => 'Chia thể sai khiến để nói "bắt … làm", "cho … làm" và xin phép lịch sự bằng ～させて いただけませんか.',

    'grammar' => [
        [
            'slug' => 'v-causative-form',
            'title_vi' => 'Thể sai khiến (使役形)',
            'structure_ja' => 'N1 は N2 を／に V {使役|しえき}',
            'romaji' => 'N1 wa N2 o / ni V-(sa)seru',
            'meaning_vi' => 'N1 bắt / cho N2 làm …',
            'literal_meaning_vi' => null,
            'function_vi' => 'N1 (người trên) khiến N2 (người dưới) làm một việc: ép buộc hoặc cho phép, tùy ngữ cảnh.',
            'speaker_perspective_vi' => 'Quan hệ trên dưới rõ ràng: bố mẹ với con, thầy với trò, sếp với nhân viên.',
            'sections' => [
                'meaning' => "- {母|はは}は {弟|おとうと}**に** {野菜|やさい}**を** {食|た}べ**させました**。 = Mẹ **bắt** em trai ăn rau. (ép)\n- {父|ちち}は わたし**を** アメリカへ {留学|りゅうがく}**させて** くれました。 = Bố đã **cho** tôi đi du học Mỹ. (cho phép)",
                'purpose' => 'Nói ai là người **ra quyết định** đằng sau hành động của người khác.',
                'formation' => "**Nhóm I**: âm cuối い → **あ** + せます.\n\n- {行|い}**き**ます → {行|い}**かせ**ます\n- {飲|の}**み**ます → {飲|の}**ませ**ます\n- {習|なら}**い**ます → {習|なら}**わせ**ます (い → **わ**)\n\n**Nhóm II**: bỏ ます + **させます**: {食|た}べ**させ**ます\n\n**Nhóm III**: します → **させます**, {来|き}ます → **{来|こ}させます**\n\nChia tiếp như nhóm II.",
                'particles' => "Người bị khiến làm:\n\n- **を** khi động từ **không có tân ngữ を**: {子|こ}ども**を** {学校|がっこう}へ {行|い}かせます.\n- **に** khi động từ **đã có を**: {子|こ}ども**に** {本|ほん}**を** {読|よ}ませます.",
                'usage' => "- Ép: {部長|ぶちょう}は {社員|しゃいん}を {出張|しゅっちょう}させました。\n- Cho phép: {子|こ}どもを {自由|じゆう}に {遊|あそ}ばせます。\n- Gây cảm xúc: {両親|りょうしん}を {心配|しんぱい}させました。\n- Không dùng với **người trên**. Khi đó dùng ～て いただきます.",
                'comparison' => "- {読|よ}**まれ**ます (bị động) và {読|よ}**ませ**ます (sai khiến): **れ** là nhận, **せ** là khiến.\n- ～て もらいます: nhờ, hai bên ngang hàng.",
            ],
            'rules' => [
                ['verb_masu', 'Nhóm I: -i ます → -a せます', '{書|か}きます → {書|か}かせます', null],
                ['verb_masu', 'Nhóm II: bỏ ます + させます', '{調|しら}べます → {調|しら}べさせます', null],
                ['verb_masu', 'Nhóm III', 'します → させます／{来|き}ます → {来|こ}させます', 'Học thuộc'],
            ],
            'components' => [
                ['N1 は', 'N1 wa', 'topic', 'người ra lệnh, cho phép', null],
                ['N2 を／に', 'N2 o / ni', 'actor', 'người thực hiện', null],
                ['V (さ)せます', 'V-(sa)semasu', 'action', 'bắt / cho làm', null],
            ],
            'examples' => [
                ['{先生|せんせい}は {学生|がくせい}に {本|ほん}を {読|よ}ませました。', 'sensei wa gakusei ni hon o yomasemashita.', 'Thầy cho sinh viên đọc sách.', 'Có を nên người làm đi với に.'],
                ['わたしは {子|こ}どもに {好|す}きな {仕事|しごと}を させたいです。', 'watashi wa kodomo ni suki na shigoto o sasetai desu.', 'Tôi muốn cho con làm công việc nó thích.', 'Cho phép.'],
                ['{娘|むすめ}を {一人|ひとり}で {旅行|りょこう}に {行|い}かせました。', 'musume o hitori de ryokō ni ikasemashita.', 'Tôi cho con gái đi du lịch một mình.', null],
            ],
            'mistakes' => [
                ['{弟|おとうと}を {野菜|やさい}を {食|た}べさせます。', '{弟|おとうと}に {野菜|やさい}を {食|た}べさせます。', 'Một câu không có hai を; người làm đổi sang に.'],
                ['わたしは {先生|せんせい}に {説明|せつめい}させました。', 'わたしは {先生|せんせい}に {説明|せつめい}して いただきました。', 'Không dùng sai khiến với người trên.'],
            ],
            'related' => [['v-passive-direct', 'contrast'], ['sasete-itadakemasen-ka', 'related'], ['vte-moraimasu', 'contrast']],
        ],
        [
            'slug' => 'sasete-itadakemasen-ka',
            'title_vi' => 'Xin phép lịch sự: ～(さ)せて いただけませんか',
            'structure_ja' => 'V (さ)せて いただけませんか',
            'romaji' => 'V-(sa)sete itadakemasen ka',
            'meaning_vi' => 'Cho phép tôi … được không ạ?',
            'literal_meaning_vi' => 'Tôi có thể nhận được việc anh cho tôi làm … không ạ?',
            'function_vi' => 'Xin phép người trên để chính mình làm một việc.',
            'speaker_perspective_vi' => 'Người nói là người sẽ làm, người nghe là người cho phép.',
            'sections' => [
                'meaning' => 'すみませんが、{今日|きょう}は {早|はや}く {帰|かえ}ら**せて いただけませんか**。 = Xin lỗi, **cho phép tôi** hôm nay về sớm **được không ạ**?',
                'purpose' => 'Lịch sự hơn **～ても いいですか**, rất hay dùng ở **nơi làm việc**.',
                'formation' => '**Động từ sai khiến thể て + いただけませんか**: {休|やす}ませて, {使|つか}わせて, {撮|と}らせて + いただけませんか.',
                'particles' => 'Người làm là "tôi", không cần nói ra. Trợ từ của động từ giữ nguyên.',
                'usage' => "- Xin nghỉ: {明日|あした} {休|やす}ませて いただけませんか。\n- Hay đi sau ～んですが: {気分|きぶん}が {悪|わる}いんですが、{帰|かえ}らせて いただけませんか。",
                'comparison' => "- {撮|と}**って** いただけませんか。 = Nhờ **anh** chụp.\n- {撮|と}**らせて** いただけませんか。 = Cho **tôi** chụp.",
            ],
            'rules' => [
                ['verb_te', 'V (さ)せて + いただけませんか', 'ここに {車|くるま}を {止|と}めさせて いただけませんか', null],
            ],
            'components' => [
                ['V (さ)せて', 'V-(sa)sete', 'action', 'cho tôi làm', 'Người làm là người nói.'],
                ['いただけませんか', 'itadakemasen ka', 'auxiliary', 'được không ạ?', null],
            ],
            'examples' => [
                ['{来週|らいしゅう}の {金曜日|きんようび}に {休|やす}ませて いただけませんか。', 'raishū no kin’yōbi ni yasumasete itadakemasen ka.', 'Cho phép tôi nghỉ thứ sáu tuần sau được không ạ?', null],
                ['コピー{機|き}を {使|つか}わせて いただけませんか。', 'kopīki o tsukawasete itadakemasen ka.', 'Cho tôi dùng máy photo được không ạ?', null],
                ['{工場|こうじょう}を {見学|けんがく}させて いただけませんか。', 'kōjō o kengaku-sasete itadakemasen ka.', 'Cho phép tôi tham quan nhà máy được không ạ?', null],
            ],
            'mistakes' => [
                ['{早|はや}く {帰|かえ}って いただけませんか。(muốn xin về sớm)', '{早|はや}く {帰|かえ}らせて いただけませんか。', 'Câu đầu nghĩa là nhờ **người nghe** về sớm.'],
            ],
            'related' => [['v-causative-form', 'prerequisite'], ['vte-itadakemasen-ka', 'contrast'], ['vte-mo-ii', 'contrast']],
        ],
    ],

    'vocabulary' => [
        ['oroshimasu-down', '下ろします', 'おろします', 'oroshimasu', 'hạ xuống, dỡ xuống', 'verb', '1', null, []],
        ['sewa-o-shimasu', '世話をします', 'せわをします', 'sewa o shimasu', 'chăm sóc', 'expression', null, null, [['{犬|いぬ}の {世話|せわ}を して います。', 'inu no sewa o shite imasu.', 'Tôi chăm sóc con chó.']]],
        ['rokuon-shimasu', '録音します', 'ろくおんします', 'rokuon-shimasu', 'ghi âm', 'verb', '3', null, [['{講義|こうぎ}を {録音|ろくおん}させて いただけませんか。', 'kōgi o rokuon-sasete itadakemasen ka.', 'Cho phép tôi ghi âm bài giảng được không ạ?']]],
        ['kibishiku', '厳しく', 'きびしく', 'kibishiku', 'một cách nghiêm khắc', 'adverb', null, null, []],
        ['juku', '塾', 'じゅく', 'juku', 'lớp học thêm', 'noun', null, null, [['{息子|むすこ}を {塾|じゅく}に {通|かよ}わせて います。', 'musuko o juku ni kayowasete imasu.', 'Tôi cho con trai đi học thêm.']]],
        ['seito', '生徒', 'せいと', 'seito', 'học sinh (cấp 1–3)', 'noun', null, 'Sinh viên đại học là {学生|がくせい}.', []],
        ['mono-person', '者', 'もの', 'mono', 'người (khiêm nhường)', 'noun', null, null, []],
        ['nyuukan', '入管', 'にゅうかん', 'nyūkan', 'cục quản lý nhập cảnh', 'noun', null, null, []],
        ['sainyuukoku', '再入国ビザ', 'さいにゅうこくビザ', 'sainyūkoku biza', 'thị thực tái nhập cảnh', 'noun', null, null, []],
        ['jiyuu', '自由', 'じゆう', 'jiyū', 'tự do', 'na_adjective', null, null, []],
        ['kan-duration', '～間', '～かん', '-kan', 'trong khoảng …', 'suffix', null, '{三日間|みっかかん}: trong ba ngày.', []],
        ['ii-koto-desu-ne', null, 'いいことですね', 'ii koto desu ne', 'Hay quá nhỉ', 'expression', null, null, []],
        ['oisogashii-desu-ka', 'お忙しいですか', 'おいそがしいですか', 'oisogashii desu ka', 'Anh/chị có bận không ạ?', 'expression', null, null, []],
        ['hisashiburi', '久しぶり', 'ひさしぶり', 'hisashiburi', 'lâu rồi mới …', 'noun', null, null, [['お{久|ひさ}しぶりです。', 'ohisashiburi desu.', 'Lâu quá không gặp.']]],
        ['eigyou', '営業', 'えいぎょう', 'eigyō', 'kinh doanh, bán hàng', 'noun', null, null, []],
        ['sore-made-ni', null, 'それまでに', 'sore made ni', 'trước lúc đó', 'adverb', null, null, []],
        ['kamaimasen', null, 'かまいません', 'kamaimasen', 'Không sao, được thôi', 'expression', null, 'Câu cho phép lịch sự.', []],
        ['tanoshimimasu', '楽しみます', 'たのしみます', 'tanoshimimasu', 'tận hưởng', 'verb', '1', null, []],
        ['oya', '親', 'おや', 'oya', 'bố mẹ', 'noun', null, null, []],
        ['shougakusei', '小学生', 'しょうがくせい', 'shōgakusei', 'học sinh tiểu học', 'noun', null, null, []],
        ['buka', '部下', 'ぶか', 'buka', 'cấp dưới', 'noun', null, null, [['{部下|ぶか}に レポートを {書|か}かせました。', 'buka ni repōto o kakasemashita.', 'Tôi giao cấp dưới viết báo cáo.']]],
        ['joushi', '上司', 'じょうし', 'jōshi', 'cấp trên', 'noun', null, null, []],
        ['junbi', '準備', 'じゅんび', 'junbi', 'sự chuẩn bị', 'noun', null, null, []],
        ['kengaku', '見学', 'けんがく', 'kengaku', 'tham quan học tập', 'noun', null, null, []],
        ['shiekikei', '使役形', 'しえきけい', 'shiekikei', 'thể sai khiến', 'noun', null, null, []],
    ],
];
