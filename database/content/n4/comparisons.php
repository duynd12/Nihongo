<?php

/*
| Comparison pages for N4: patterns learners mix up. Loaded by N4DiagramSeeder.
| items: id => [grammar slug, label_ja, label_vi]; rows: [id, label_vi, one value per item, in order];
| examples: [item id, ja, vi]. title_vi and summary_vi also go to breadcrumbs and SEO tags: no furigana markup.
*/

return [
    [
        'slug' => 'kha-nang-bi-dong-sai-khien',
        'title_vi' => 'Khả năng, bị động, sai khiến (可能・受身・使役)',
        'summary_vi' => 'Ba thể có hình dạng gần giống nhau nhưng nghĩa và trợ từ khác hẳn.',
        'body_md' => "Nhìn vào **âm trước đuôi** với động từ nhóm I:\n\n- Cột **え** + ます → khả năng ({読|よ}**め**ます).\n- Cột **あ** + れます → bị động ({読|よ}**ま**れます).\n- Cột **あ** + せます → sai khiến ({読|よ}**ま**せます).\n\nNhóm II và {来|き}ます có khả năng và bị động **giống hệt nhau**, phải nhìn trợ từ: が là khả năng, に chỉ người làm là bị động.",
        'items' => [
            'can' => ['v-potential-form', '{可能形|かのうけい}', 'Làm được'],
            'passive' => ['v-passive-direct', '{受身形|うけみけい}', 'Bị, được'],
            'causative' => ['v-causative-form', '{使役形|しえきけい}', 'Bắt, cho phép'],
        ],
        'rows' => [
            ['group1', 'Nhóm I: {読|よ}みます', ['{読|よ}めます', '{読|よ}まれます', '{読|よ}ませます']],
            ['group2', 'Nhóm II: {食|た}べます', ['{食|た}べられます', '{食|た}べられます', '{食|た}べさせます']],
            ['suru', 'します', ['できます', 'されます', 'させます']],
            ['kuru', '{来|き}ます', ['{来|こ}られます', '{来|こ}られます', '{来|こ}させます']],
            ['topic', 'は đi với ai?', ['Người có khả năng', 'Người chịu tác động', 'Người ra lệnh hoặc cho phép']],
            ['particle', 'Trợ từ cần nhớ', ['Thứ làm được: が', 'Người làm: に', 'Người làm: に (câu có を) hoặc を']],
        ],
        'examples' => [
            ['can', 'わたしは {漢字|かんじ}が {読|よ}めます。', 'Tôi đọc được chữ Hán.'],
            ['passive', 'わたしは {母|はは}に {日記|にっき}を {読|よ}まれました。', 'Tôi bị mẹ đọc nhật ký.'],
            ['causative', '{先生|せんせい}は {学生|がくせい}に {本|ほん}を {読|よ}ませました。', 'Thầy cho sinh viên đọc sách.'],
        ],
    ],
    [
        'slug' => 'te-imasu-te-arimasu-te-okimasu',
        'title_vi' => '～て います・～て あります・～て おきます',
        'summary_vi' => 'Ba cách nói quanh một kết quả: nó tự ra thế, có người làm sẵn, hay mình sẽ chuẩn bị trước.',
        'body_md' => "Hỏi hai câu:\n\n- **Có ai cố ý làm không?** Không cần biết → て います. Có → て あります.\n- **Đang tả kết quả hay nói về việc chuẩn bị?** Việc chuẩn bị → て おきます.",
        'items' => [
            'iru' => ['vte-imasu-result', 'N が V て います', 'Đang ở trạng thái'],
            'aru' => ['vte-arimasu', 'N が V て あります', 'Đã được làm sẵn'],
            'oku' => ['vte-okimasu', 'N を V て おきます', 'Làm sẵn để chuẩn bị'],
        ],
        'rows' => [
            ['verb', 'Loại động từ', ['Tự động từ: {開|あ}きます', 'Tha động từ: {開|あ}けます', 'Chủ yếu là tha động từ: {開|あ}けます']],
            ['particle', 'Trợ từ của vật', ['が', 'が', 'を']],
            ['focus', 'Nói về điều gì?', ['Trạng thái nhìn thấy', 'Trạng thái do ai đó cố ý để lại', 'Hành động chuẩn bị']],
            ['person', 'Người làm', ['Không quan tâm', 'Có, nhưng không nói ra', 'Chủ ngữ của câu']],
        ],
        'examples' => [
            ['iru', '{窓|まど}が {開|あ}いて います。', 'Cửa sổ đang mở.'],
            ['aru', '{窓|まど}が {開|あ}けて あります。', 'Cửa sổ được mở sẵn (có lý do).'],
            ['oku', '{暑|あつ}いですから、{窓|まど}を {開|あ}けて おきます。', 'Vì nóng nên tôi mở sẵn cửa sổ.'],
        ],
    ],
    [
        'slug' => 'you-ni-tame-ni',
        'title_vi' => '～ように・～ために',
        'summary_vi' => 'Cùng dịch là "để", nhưng khác ở chỗ đích đến có do mình quyết định được không.',
        'body_md' => "- Mục đích là **việc mình chủ động làm** ({買|か}う, なる, {勉強|べんきょう}する) → ために.\n- Mục đích là **trạng thái mong đạt** (thể khả năng, thể ない, {聞|き}こえる, {治|なお}る) → ように.",
        'items' => [
            'you' => ['you-ni-goal', '～ように', 'Để (đạt trạng thái)'],
            'tame' => ['tame-ni-purpose', '～ために', 'Để (làm việc gì)'],
        ],
        'rows' => [
            ['verb', 'Động từ đứng trước', ['Không theo ý chí: {話|はな}せる, {忘|わす}れない, {聞|き}こえる', 'Theo ý chí: {買|か}う, {作|つく}る, する']],
            ['form', 'Dạng nối', ['V る, V ない', 'V る, N の']],
            ['subject', 'Chủ ngữ hai vế', ['Có thể khác nhau', 'Phải giống nhau']],
        ],
        'examples' => [
            ['you', '{忘|わす}れないように、メモします。', 'Tôi ghi lại để khỏi quên.'],
            ['tame', '{車|くるま}を {買|か}うために、{働|はたら}いて います。', 'Tôi đang đi làm để mua ô tô.'],
        ],
    ],
    [
        'slug' => 'souda-youda',
        'title_vi' => '～そうです (trông)・～そうです (nghe nói)・～ようです',
        'summary_vi' => 'Nhìn mà đoán, nghe rồi kể lại, hay suy luận từ bằng chứng.',
        'body_md' => "Hai mẫu そうです phân biệt bằng **cách nối**:\n\n- おいし**そうです** (bỏ い): trông ngon.\n- おいし**いそうです** (giữ nguyên い): nghe nói ngon.",
        'items' => [
            'look' => ['sou-desu-appearance', '～そうです', 'Trông có vẻ'],
            'hear' => ['sou-desu-hearsay', '～そうです', 'Nghe nói'],
            'infer' => ['you-desu', '～ようです', 'Hình như'],
        ],
        'rows' => [
            ['basis', 'Dựa vào đâu?', ['Vẻ ngoài vừa nhìn thấy', 'Lời người khác, báo, đài', 'Tổng hợp điều thấy, nghe, ngửi']],
            ['adj_i', 'Tính từ い: おいしい', ['おいしそうです', 'おいしいそうです', 'おいしいようです']],
            ['adj_na', 'Tính từ な: {元気|げんき}', ['{元気|げんき}そうです', '{元気|げんき}だそうです', '{元気|げんき}なようです']],
            ['noun', 'Danh từ: {学生|がくせい}', ['Không dùng', '{学生|がくせい}だそうです', '{学生|がくせい}のようです']],
            ['self', 'Người nói tự phán đoán?', ['Có, theo ấn tượng', 'Không, chỉ kể lại', 'Có, theo bằng chứng']],
        ],
        'examples' => [
            ['look', 'この ケーキは おいしそうです。', 'Cái bánh này trông ngon.'],
            ['hear', 'あの {店|みせ}の ケーキは おいしいそうです。', 'Nghe nói bánh của tiệm kia ngon.'],
            ['infer', '{人|ひと}が {並|なら}んで います。あの {店|みせ}は おいしいようです。', 'Có người xếp hàng. Hình như tiệm đó ngon.'],
        ],
    ],
    [
        'slug' => 'te-node-noni',
        'title_vi' => '～て・～ので・～のに',
        'summary_vi' => 'Hai cách nói lý do và một cách nói điều trái mong đợi.',
        'body_md' => "- Kết quả **đúng như dự đoán** → て hoặc ので.\n- Kết quả **trái dự đoán** → のに.\n- Muốn **xin phép, nhờ vả** ở vế sau → chỉ ので.",
        'items' => [
            'te' => ['te-de-cause', '～て／～で', 'Vì … nên (cảm xúc, trạng thái)'],
            'node' => ['node-reason', '～ので', 'Vì … nên'],
            'noni' => ['noni-although', '～のに', 'Vậy mà'],
        ],
        'rows' => [
            ['form', 'Dạng nối với động từ', ['Thể て', 'Thể thông thường', 'Thể thông thường']],
            ['na', 'Tính từ な và danh từ', ['で', 'なので', 'なのに']],
            ['result', 'Vế sau', ['Cảm xúc, không làm được, trạng thái', 'Kết quả, xin phép, nhờ vả', 'Việc trái mong đợi']],
            ['feeling', 'Sắc thái', ['Trung tính', 'Nhẹ nhàng, lịch sự', 'Tiếc, bực, ngạc nhiên']],
        ],
        'examples' => [
            ['te', '{頭|あたま}が {痛|いた}くて、{眠|ねむ}れません。', 'Đau đầu nên tôi không ngủ được.'],
            ['node', '{頭|あたま}が {痛|いた}いので、{帰|かえ}っても いいですか。', 'Tôi đau đầu, cho tôi về được không?'],
            ['noni', '{薬|くすり}を {飲|の}んだのに、まだ {頭|あたま}が {痛|いた}いです。', 'Uống thuốc rồi mà vẫn đau đầu.'],
        ],
    ],
    [
        'slug' => 'kinh-ngu-ton-kinh-khiem-nhuong',
        'title_vi' => 'Kính ngữ: tôn kính và khiêm nhường (尊敬語・謙譲語)',
        'summary_vi' => 'Nâng người khác lên hay hạ mình xuống: trước hết hãy hỏi ai là người làm.',
        'body_md' => "Chỉ cần hỏi **ai làm việc đó?**\n\n- **Người trên, khách** làm → tôn kính.\n- **Tôi hoặc người phía tôi** làm → khiêm nhường.\n\nDùng ngược lại là lỗi nặng: わたしが {召|め}し{上|あ}がります nghe như tự đề cao mình.",
        'items' => [
            'respect' => ['special-honorific', '{尊敬語|そんけいご}', 'Người trên làm'],
            'humble' => ['special-humble', '{謙譲語|けんじょうご}', 'Tôi làm'],
        ],
        'rows' => [
            ['rule', 'Mẫu chung', ['お{待|ま}ちに なります', 'お{待|ま}ちします']],
            ['go', '{行|い}きます、{来|き}ます', ['いらっしゃいます', '{参|まい}ります']],
            ['be', 'います', ['いらっしゃいます', 'おります']],
            ['eat', '{食|た}べます、{飲|の}みます', ['{召|め}し{上|あ}がります', 'いただきます']],
            ['say', '{言|い}います', ['おっしゃいます', '{申|もう}します']],
            ['do', 'します', ['なさいます', 'いたします']],
            ['see', '{見|み}ます', ['ご{覧|らん}に なります', '{拝見|はいけん}します']],
        ],
        'examples' => [
            ['respect', '{社長|しゃちょう}は {何時|なんじ}に いらっしゃいますか。', 'Giám đốc mấy giờ đến ạ?'],
            ['humble', '{三時|さんじ}に {参|まい}ります。', 'Tôi sẽ đến lúc 3 giờ ạ.'],
        ],
    ],
];
