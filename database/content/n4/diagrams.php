<?php

/*
| Diagrams of the N4 grammar points: 'grammar-slug' => [[type, title_vi, caption_vi, definition], …].
| Loaded and validated by N4DiagramSeeder; schemas in resources/diagram-schemas.
| The closures below only shorten the definitions; ids are generated from the position.
*/

/** [id, ja, romaji, vi, role, explanation, particle?, exampleJa?, exampleVi?] */
$term = fn (array $t): array => array_filter([
    'id' => $t[0], 'ja' => $t[1], 'romaji' => $t[2], 'vi' => $t[3], 'role' => $t[4], 'explanation_vi' => $t[5],
    'particle' => $t[6] ?? null,
    'example' => isset($t[7]) ? ['ja' => $t[7], 'vi' => $t[8]] : null,
], fn ($v) => $v !== null);

$links = fn (array $links): array => array_map(fn (array $l) => array_filter(
    ['from' => $l[0], 'to' => $l[1], 'label_vi' => $l[2], 'ja' => $l[3] ?? null], fn ($v) => $v !== null), $links);

$sentence = fn (array $s): array => ['ja' => $s[0], 'romaji' => $s[1], 'vi' => $s[2]];

/** Paths: [label, [ja, romaji, form], [[rule, ja, romaji, form], …]] */
$conjugation = fn (string $title, array $paths, array $notes = []): array => ['conjugation_flow', $title, 'Mỗi hàng là một nhóm, đọc từ trái sang phải.', [
    'paths' => array_map(fn (array $p, int|string $i) => [
        'id' => "p{$i}",
        'label_vi' => $p[0],
        'base' => ['id' => "p{$i}_base", 'ja' => $p[1][0], 'romaji' => $p[1][1], 'label_vi' => $p[1][2]],
        'steps' => array_map(fn (array $s, int|string $j) => [
            'rule_vi' => $s[0],
            'result' => ['id' => "p{$i}_s{$j}", 'ja' => $s[1], 'romaji' => $s[2], 'label_vi' => $s[3]],
        ], $p[2], array_keys($p[2])),
    ], $paths, array_keys($paths)),
    'notes_vi' => $notes,
]];

$structure = fn (string $title, array $slots, array $rel = [], array $notes = []): array => ['grammar_structure', $title, 'Bấm vào từng ô để xem vai trò của nó trong câu.', [
    'slots' => array_map($term, $slots), 'links' => $links($rel), 'notes_vi' => $notes,
]];

$analysis = fn (string $title, array $s, array $tokens, array $rel = []): array => ['sentence_analysis', $title, null, [
    'sentence' => $sentence($s), 'tokens' => array_map($term, $tokens), 'relations' => $links($rel),
]];

$timeline = fn (string $title, array $s, array $events, array $rel, array $notes = []): array => ['timeline', $title, null, [
    'sentence' => $sentence($s), 'events' => array_map($term, $events), 'connectors' => $links($rel), 'notes_vi' => $notes,
]];

/** $arrow: [label_vi, ja] from actor to receiver. */
$flow = fn (string $title, string $caption, array $s, array $actor, array $receiver, array $action, ?array $object, array $arrow, string $subject, string $view): array => ['action_flow', $title, $caption, array_filter([
    'sentence' => $sentence($s), 'actor' => $term($actor), 'receiver' => $term($receiver), 'action' => $term($action),
    'object' => $object === null ? null : $term($object),
    'benefit' => ['label_vi' => $arrow[0], 'ja' => $arrow[1]], 'subject' => $subject, 'perspective_vi' => $view,
], fn ($v) => $v !== null)];

return [
    // Bài 26
    'n-desu-explanation' => [
        $conjugation('Từ thể thông thường đến ～んです', [
            ['Động từ', ['{行|い}きます', 'ikimasu', 'thể ます'], [['Đổi sang thể thông thường', '{行|い}く', 'iku', 'thể thông thường'], ['Thêm んです', '{行|い}くんです', 'iku n desu', '～んです']]],
            ['Tính từ い', ['{痛|いた}いです', 'itai desu', 'thể lịch sự'], [['Bỏ です', '{痛|いた}い', 'itai', 'thể thông thường'], ['Thêm んです', '{痛|いた}いんです', 'itai n desu', '～んです']]],
            ['Tính từ な và danh từ', ['{病気|びょうき}です', 'byōki desu', 'thể lịch sự'], [['Đổi です thành な', '{病気|びょうき}な', 'byōki na', 'dạng nối'], ['Thêm んです', '{病気|びょうき}なんです', 'byōki na n desu', '～んです']]],
        ], ['Chỉ tính từ な và danh từ ở hiện tại khẳng định mới cần な. Các dạng khác giữ nguyên: {病気|びょうき}だったんです.']),
    ],
    'vte-itadakemasen-ka' => [
        $structure('Khung câu nhờ vả lịch sự', [
            ['thing', 'N を', 'N o', 'Thứ liên quan', 'object', 'Thứ mà người kia sẽ sửa, xem, chỉ giúp…', null, '{作文|さくぶん}を', 'bài văn'],
            ['verb', 'V て', 'V te', 'Việc nhờ làm', 'action', 'Hành động của người nghe, ở thể て.', null, '{見|み}て', 'xem'],
            ['ask', 'いただけませんか', 'itadakemasen ka', 'Anh/chị có thể … giúp tôi không ạ?', 'auxiliary', 'Nghĩa gốc: "tôi có thể nhận được việc đó từ anh/chị không?". Lịch sự hơn ください.'],
        ], [['ask', 'verb', 'xin nhận hành động này']]),
    ],

    // Bài 27
    'v-potential-form' => [
        $conjugation('Từ thể ます đến thể khả năng', [
            ['Nhóm I', ['{書|か}きます', 'kakimasu', 'thể ます'], [['Đuôi き → け (cột い → cột え)', '{書|か}けます', 'kakemasu', 'thể khả năng']]],
            ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm られます', '{食|た}べられます', 'taberaremasu', 'thể khả năng']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'できます', 'dekimasu', 'thể khả năng']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ, thêm られます', '{来|こ}られます', 'koraremasu', 'thể khả năng']]],
        ], ['Mọi động từ ở thể khả năng đều chia tiếp như nhóm II: {書|か}ける, {書|か}けない, {書|か}けて.']),
        $analysis('Phân tích câu nói về khả năng', ['わたしは {漢字|かんじ}が {読|よ}めます。', 'watashi wa kanji ga yomemasu.', 'Tôi đọc được chữ Hán.'], [
            ['who', 'わたしは', 'watashi wa', 'tôi', 'topic', 'Người có khả năng, đi với は.', 'は'],
            ['what', '{漢字|かんじ}が', 'kanji ga', 'chữ Hán', 'object', 'Thứ làm được. を của {漢字|かんじ}を {読|よ}みます đổi thành が.', 'が'],
            ['can', '{読|よ}めます', 'yomemasu', 'đọc được', 'predicate', 'Thể khả năng của {読|よ}みます.'],
        ], [['can', 'what', 'khả năng đối với'], ['can', 'who', 'khả năng của']]),
    ],

    // Bài 28
    'v-nagara' => [
        $structure('Hai việc cùng một người, cùng một lúc', [
            ['side', 'V1 ます', 'V1 masu', 'Việc phụ', 'action', 'Bỏ ます rồi gắn ながら. Đây là việc làm kèm.', null, '{音楽|おんがく}を {聞|き}き', 'nghe nhạc'],
            ['nagara', 'ながら', 'nagara', 'vừa', 'auxiliary', 'Nối hai việc diễn ra cùng lúc.'],
            ['main', 'V2', 'V2', 'Việc chính', 'predicate', 'Việc quan trọng hơn, đứng cuối câu và quyết định thì.', null, '{勉強|べんきょう}します', 'học bài'],
        ], [['side', 'main', 'làm kèm theo']], ['Hai việc phải do cùng một người làm.']),
    ],

    // Bài 29
    'vte-imasu-result' => [
        $timeline('Trạng thái còn lại sau thay đổi', ['{窓|まど}が {割|わ}れて います。', 'mado ga warete imasu.', 'Cửa sổ bị vỡ (và đang ở tình trạng đó).'], [
            ['change', '{窓|まど}が {割|わ}れました', 'mado ga waremashita', 'cửa sổ vỡ', 'action', 'Thay đổi đã xảy ra trước lúc nói. {割|わ}れます là tự động từ.'],
            ['state', '{窓|まど}が {割|わ}れて います', 'mado ga warete imasu', 'cửa sổ đang vỡ', 'predicate', 'Kết quả vẫn còn khi người nói nhìn thấy.'],
        ], [['change', 'state', 'kết quả còn đó', 'て います']], ['て います ở đây không phải "đang làm", mà là "đang ở trạng thái".']),
    ],
    'vte-shimaimashita' => [
        $structure('Một mẫu, hai sắc thái', [
            ['verb', 'V て', 'V te', 'Việc xảy ra', 'action', 'Động từ ở thể て.', null, '{忘|わす}れて', 'quên'],
            ['shimau', 'しまいました', 'shimaimashita', 'mất rồi / xong hết rồi', 'auxiliary', 'Với việc không mong muốn: tiếc nuối. Với việc đang làm dở: đã làm xong hẳn.', null, '{傘|かさ}を {忘|わす}れて しまいました。', 'Tôi để quên ô mất rồi.'],
        ], [['shimau', 'verb', 'thêm cảm xúc hoặc ý "xong hẳn"']], ['Từ đi kèm giúp nhận ra nghĩa: {全部|ぜんぶ}, もう thường là "xong hết".']),
    ],

    // Bài 30
    'vte-arimasu' => [
        $timeline('Có người đã làm, kết quả vẫn để đó', ['{壁|かべ}に {地図|ちず}が {貼|は}って あります。', 'kabe ni chizu ga hatte arimasu.', 'Trên tường có dán bản đồ.'], [
            ['did', '（だれかが）{地図|ちず}を {貼|は}りました', '(dare ka ga) chizu o harimashita', 'ai đó dán bản đồ', 'action', 'Việc làm có mục đích, dùng tha động từ {貼|は}ります. Người làm không được nói ra.'],
            ['now', '{地図|ちず}が {貼|は}って あります', 'chizu ga hatte arimasu', 'bản đồ đang được dán ở đó', 'predicate', 'Kết quả còn lại. Vật đi với が.'],
        ], [['did', 'now', 'để lại kết quả', 'て あります']]),
    ],
    'vte-okimasu' => [
        $timeline('Làm trước để chuẩn bị', ['{旅行|りょこう}の まえに、{切符|きっぷ}を {買|か}って おきます。', 'ryokō no mae ni, kippu o katte okimasu.', 'Trước chuyến du lịch, tôi mua vé sẵn.'], [
            ['prepare', '{切符|きっぷ}を {買|か}って おきます', 'kippu o katte okimasu', 'mua vé sẵn', 'action', 'Việc chuẩn bị, làm trước.'],
            ['event', '{旅行|りょこう}', 'ryokō', 'chuyến du lịch', 'time', 'Việc chính sẽ diễn ra sau đó.'],
        ], [['prepare', 'event', 'chuẩn bị cho', 'て おきます']]),
    ],

    // Bài 31
    'v-volitional-form' => [
        $conjugation('Từ thể ます đến thể ý chí', [
            ['Nhóm I', ['{行|い}きます', 'ikimasu', 'thể ます'], [['Đuôi き → こ, thêm う (cột い → cột お)', '{行|い}こう', 'ikō', 'thể ý chí']]],
            ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm よう', '{食|た}べよう', 'tabeyō', 'thể ý chí']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'しよう', 'shiyō', 'thể ý chí']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ, thêm よう', '{来|こ}よう', 'koyō', 'thể ý chí']]],
        ], ['Đây là dạng thân mật của ～ましょう.']),
    ],
    'v-you-to-omotte-imasu' => [
        $structure('Nói dự định của mình', [
            ['plan', 'V {意向形|いこうけい}', 'V ikōkei', 'Việc định làm', 'action', 'Động từ ở thể ý chí.', null, '{留学|りゅうがく}しよう', 'sẽ đi du học'],
            ['to', 'と', 'to', 'rằng', 'particle', 'Trích lại nội dung suy nghĩ.'],
            ['think', '{思|おも}って います', 'omotte imasu', 'đang định', 'predicate', 'Ý định đã có từ trước và vẫn còn. Ngôi thứ ba cũng dùng được.'],
        ], [['to', 'plan', 'đánh dấu nội dung'], ['think', 'plan', 'nghĩ về']]),
    ],

    // Bài 32
    'hou-ga-ii-desu' => [
        $structure('Khuyên nên và không nên', [
            ['advice', 'V た ／ V ない', 'V ta / V nai', 'Việc được khuyên', 'action', 'Nên làm: thể た. Không nên làm: thể ない.', null, '{早|はや}く {寝|ね}た', 'ngủ sớm'],
            ['hou', 'ほうが', 'hō ga', 'phương án này thì', 'particle', 'ほう là "phía", ngầm so với việc không làm theo.'],
            ['good', 'いいです', 'ii desu', 'tốt hơn', 'predicate', 'Thêm よ cuối câu cho thân thiện hơn.'],
        ], [['good', 'advice', 'đánh giá']], ['Dù dùng thể た, câu vẫn nói về việc sắp làm, không phải quá khứ.']),
    ],

    // Bài 33
    'v-imperative-form' => [
        $conjugation('Từ thể ます đến thể mệnh lệnh', [
            ['Nhóm I', ['{急|いそ}ぎます', 'isogimasu', 'thể ます'], [['Đuôi ぎ → げ, bỏ ます (cột い → cột え)', '{急|いそ}げ', 'isoge', 'thể mệnh lệnh']]],
            ['Nhóm II', ['{逃|に}げます', 'nigemasu', 'thể ます'], [['Bỏ ます, thêm ろ', '{逃|に}げろ', 'nigero', 'thể mệnh lệnh']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'しろ', 'shiro', 'thể mệnh lệnh']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cả từ', '{来|こ}い', 'koi', 'thể mệnh lệnh']]],
        ], ['Rất mạnh, dễ thành thô. Người học chủ yếu cần nghe và đọc hiểu.', 'Ngoại lệ: くれます → くれ.']),
    ],
    'v-prohibitive-form' => [
        $conjugation('Từ thể ます đến thể cấm đoán', [
            ['Nhóm I', ['{入|はい}ります', 'hairimasu', 'thể ます'], [['Đổi sang thể từ điển', '{入|はい}る', 'hairu', 'thể từ điển'], ['Thêm な', '{入|はい}るな', 'hairu na', 'thể cấm đoán']]],
            ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Đổi sang thể từ điển', '{食|た}べる', 'taberu', 'thể từ điển'], ['Thêm な', '{食|た}べるな', 'taberu na', 'thể cấm đoán']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi sang thể từ điển', 'する', 'suru', 'thể từ điển'], ['Thêm な', 'するな', 'suru na', 'thể cấm đoán']]],
        ]),
    ],

    // Bài 34
    'toori-ni' => [
        $structure('Làm đúng theo mẫu', [
            ['model', 'V る ／ V た ／ N の', 'V ru / V ta / N no', 'Mẫu để làm theo', 'modifier', 'Sắp được thấy hoặc nghe: thể từ điển. Đã thấy hoặc nghe: thể た. Danh từ thêm の.', null, '{見|み}た', 'đã nhìn thấy'],
            ['toori', 'とおりに', 'tōri ni', 'đúng như', 'particle', 'Không thêm, không bớt so với mẫu.'],
            ['do', 'V2', 'V2', 'Việc làm theo', 'predicate', 'Hành động lặp lại đúng mẫu.', null, '{話|はな}して ください', 'hãy kể lại'],
        ], [['do', 'model', 'giống hệt']]),
    ],
    'ato-de-clause' => [
        $timeline('Việc nào trước, việc nào sau?', ['{仕事|しごと}が {終|お}わった あとで、{飲|の}みに {行|い}きます。', 'shigoto ga owatta ato de, nomi ni ikimasu.', 'Xong việc rồi tôi đi uống.'], [
            ['first', '{仕事|しごと}が {終|お}わった', 'shigoto ga owatta', 'xong việc', 'action', 'Việc trước luôn ở thể た, kể cả khi cả câu nói về tương lai.'],
            ['then', '{飲|の}みに {行|い}きます', 'nomi ni ikimasu', 'đi uống', 'action', 'Việc sau, quyết định thì của cả câu.'],
        ], [['first', 'then', 'sau khi', 'あとで']]),
    ],

    // Bài 35
    'v-ba-form' => [
        $conjugation('Từ thể ます đến thể điều kiện ～ば', [
            ['Nhóm I', ['{読|よ}みます', 'yomimasu', 'thể ます'], [['Đuôi み → め, thêm ば (cột い → cột え)', '{読|よ}めば', 'yomeba', 'thể điều kiện']]],
            ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm れば', '{食|た}べれば', 'tabereba', 'thể điều kiện']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'すれば', 'sureba', 'thể điều kiện']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cả từ', '{来|く}れば', 'kureba', 'thể điều kiện']]],
            ['Tính từ い', ['{安|やす}いです', 'yasui desu', 'thể lịch sự'], [['Đổi い thành ければ', '{安|やす}ければ', 'yasukereba', 'thể điều kiện']]],
            ['Phủ định', ['{行|い}きません', 'ikimasen', 'thể ます'], [['Đổi sang thể ない', '{行|い}かない', 'ikanai', 'thể ない'], ['Đổi い thành ければ', '{行|い}かなければ', 'ikanakereba', 'thể điều kiện']]],
        ], ['Ngoại lệ: いい → よければ. Tính từ な và danh từ dùng なら.']),
    ],

    // Bài 36
    'you-ni-narimashita' => [
        $timeline('Trước chưa được, giờ được', ['やっと {漢字|かんじ}が {読|よ}めるように なりました。', 'yatto kanji ga yomeru yō ni narimashita.', 'Cuối cùng tôi đã đọc được chữ Hán.'], [
            ['before', '{漢字|かんじ}が {読|よ}めませんでした', 'kanji ga yomemasen deshita', 'trước đây không đọc được', 'time', 'Trạng thái ban đầu, thường không nói ra.'],
            ['now', '{漢字|かんじ}が {読|よ}めます', 'kanji ga yomemasu', 'bây giờ đọc được', 'predicate', 'Trạng thái mới sau một quá trình.'],
        ], [['before', 'now', 'dần dần thay đổi', 'ように なりました']], ['Hay đi với thể khả năng: {話|はな}せるように, {泳|およ}げるように.']),
    ],

    // Bài 37
    'v-passive-direct' => [
        $conjugation('Từ thể ます đến thể bị động', [
            ['Nhóm I', ['{叱|しか}ります', 'shikarimasu', 'thể ます'], [['Đuôi り → ら, thêm れます (cột い → cột あ)', '{叱|しか}られます', 'shikararemasu', 'thể bị động']]],
            ['Nhóm II', ['{褒|ほ}めます', 'homemasu', 'thể ます'], [['Bỏ ます, thêm られます', '{褒|ほ}められます', 'homeraremasu', 'thể bị động']]],
            ['Nhóm III', ['{招待|しょうたい}します', 'shōtai-shimasu', 'thể ます'], [['します → されます', '{招待|しょうたい}されます', 'shōtai-saremasu', 'thể bị động']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ, thêm られます', '{来|こ}られます', 'koraremasu', 'thể bị động']]],
        ], ['Đuôi い đổi thành わ, không phải あ: {言|い}います → {言|い}われます.']),
        $flow('Ai làm, ai chịu?', 'Mũi tên cho thấy hành động tác động từ ai đến ai.', ['わたしは {先生|せんせい}に {褒|ほ}められました。', 'watashi wa sensei ni homeraremashita.', 'Tôi được thầy khen.'],
            ['sensei', '{先生|せんせい}', 'sensei', 'Thầy: người khen', 'actor', 'Người làm hành động đi với に, không đi với が.', 'に'],
            ['watashi', 'わたし', 'watashi', 'Tôi: người được khen', 'receiver', 'Người chịu tác động trở thành chủ đề của câu, đi với は.', 'は'],
            ['homerareru', '{褒|ほ}められました', 'homeraremashita', 'được khen', 'action', 'Thể bị động của {褒|ほ}めます.'],
            null, ['Hành động tác động đến tôi', '{受身|うけみ}'], 'receiver', 'Câu nhìn từ phía người chịu tác động. So sánh: {先生|せんせい}は わたしを {褒|ほ}めました nhìn từ phía thầy.'),
    ],
    'passive-possession' => [
        $flow('Đồ của tôi bị tác động, tôi là người phiền lòng', 'Chủ đề của câu là người, không phải đồ vật.', ['わたしは {弟|おとうと}に パソコンを {壊|こわ}されました。', 'watashi wa otōto ni pasokon o kowasaremashita.', 'Tôi bị em trai làm hỏng máy tính.'],
            ['otouto', '{弟|おとうと}', 'otōto', 'Em trai: người làm hỏng', 'actor', 'Người gây ra việc đó, đi với に.', 'に'],
            ['watashi', 'わたし', 'watashi', 'Tôi: chủ của đồ vật', 'receiver', 'Người bị ảnh hưởng, đi với は.', 'は'],
            ['kowasareru', '{壊|こわ}されました', 'kowasaremashita', 'bị làm hỏng', 'action', 'Thể bị động của {壊|こわ}します.'],
            ['pasokon', 'パソコン', 'pasokon', 'máy tính của tôi', 'object', 'Đồ vật vẫn giữ を. Không nói わたしの パソコンは.', 'を'],
            ['Gây phiền cho tôi', '{受身|うけみ}'], 'receiver', 'Câu nói từ phía người bị phiền, nên thường mang ý khó chịu.'),
    ],

    // Bài 38
    'v-no-wa-adj' => [
        $analysis('Biến cả một hành động thành chủ đề', ['{一人|ひとり}で {旅行|りょこう}するのは {楽|たの}しいです。', 'hitori de ryokō-suru no wa tanoshii desu.', 'Đi du lịch một mình thì vui.'], [
            ['alone', '{一人|ひとり}で', 'hitori de', 'một mình', 'modifier', 'Bổ nghĩa cho hành động.'],
            ['travel', '{旅行|りょこう}する', 'ryokō-suru', 'đi du lịch', 'action', 'Động từ ở thể từ điển, đứng trước の.'],
            ['no', 'の', 'no', 'việc', 'particle', 'Biến cụm động từ phía trước thành danh từ: "việc đi du lịch một mình".'],
            ['wa', 'は', 'wa', 'trợ từ chủ đề', 'particle', 'Đánh dấu cả cụm là chủ đề.'],
            ['fun', '{楽|たの}しいです', 'tanoshii desu', 'vui', 'predicate', 'Nhận xét về việc đó.'],
        ], [['no', 'travel', 'biến thành danh từ'], ['fun', 'no', 'nhận xét về']]),
    ],

    // Bài 39
    'te-de-cause' => [
        $timeline('Nguyên nhân trước, kết quả sau', ['ニュースを {聞|き}いて、びっくりしました。', 'nyūsu o kiite, bikkuri-shimashita.', 'Nghe tin xong tôi giật mình.'], [
            ['cause', 'ニュースを {聞|き}いて', 'nyūsu o kiite', 'nghe tin', 'action', 'Nguyên nhân, ở thể て.'],
            ['result', 'びっくりしました', 'bikkuri-shimashita', 'giật mình', 'predicate', 'Kết quả là cảm xúc hoặc trạng thái, không phải việc do ý chí.'],
        ], [['cause', 'result', 'nên', 'て']], ['Vế sau không dùng được nhờ vả, mời, ý định. Khi đó hãy dùng から hoặc ので.']),
    ],
    'node-reason' => [
        $structure('Nêu lý do nhẹ nhàng', [
            ['why', '{普通形|ふつうけい}', 'futsūkei', 'Lý do', 'modifier', 'Thể thông thường. Tính từ な và danh từ: đổi だ thành な.', null, '{用事|ようじ}が ある', 'có việc bận'],
            ['node', 'ので', 'node', 'vì … nên', 'particle', 'Khách quan và mềm hơn から, hợp khi xin phép.'],
            ['then', '～', null, 'Kết quả hoặc lời xin phép', 'predicate', 'Việc xảy ra vì lý do đó.', null, 'お{先|さき}に {失礼|しつれい}します', 'tôi xin phép về trước'],
        ], [['why', 'then', 'dẫn đến']]),
    ],

    // Bài 40
    'embedded-question-ka' => [
        $analysis('Câu hỏi nằm trong câu khác', ['{会議|かいぎ}は {何時|なんじ}に {始|はじ}まるか、{教|おし}えて ください。', 'kaigi wa nan-ji ni hajimaru ka, oshiete kudasai.', 'Hãy cho tôi biết cuộc họp bắt đầu lúc mấy giờ.'], [
            ['topic', '{会議|かいぎ}は', 'kaigi wa', 'cuộc họp', 'topic', 'Chủ đề của câu hỏi bên trong.', 'は'],
            ['when', '{何時|なんじ}に', 'nan-ji ni', 'lúc mấy giờ', 'time', 'Từ để hỏi.', 'に'],
            ['start', '{始|はじ}まる', 'hajimaru', 'bắt đầu', 'action', 'Trong câu hỏi lồng, động từ ở thể thông thường.'],
            ['ka', 'か', 'ka', '(câu hỏi)', 'particle', 'Đóng câu hỏi bên trong lại.'],
            ['tell', '{教|おし}えて ください', 'oshiete kudasai', 'hãy cho tôi biết', 'predicate', 'Câu chính.'],
        ], [['ka', 'when', 'đi cùng từ để hỏi'], ['tell', 'ka', 'hỏi về điều này']]),
    ],
    'ka-dou-ka' => [
        $structure('Có hay không?', [
            ['what', '{普通形|ふつうけい}', 'futsūkei', 'Điều chưa chắc', 'modifier', 'Thể thông thường. Tính từ な và danh từ bỏ だ.', null, '{間違|まちが}いが ない', 'không có lỗi'],
            ['ka', 'か どうか', 'ka dō ka', 'có … hay không', 'particle', 'Dùng khi trong câu không có từ để hỏi.'],
            ['main', '～', null, 'Câu chính', 'predicate', 'Thường là kiểm tra, không biết, cho biết…', null, '{調|しら}べて ください', 'hãy kiểm tra'],
        ], [['main', 'what', 'xác nhận']], ['Có từ để hỏi (いつ, {何|なに}, どこ) thì chỉ dùng か, không thêm どうか.']),
    ],

    // Bài 41
    'vte-itadakimasu' => [
        $flow('Tôi được người trên giúp', 'Cùng hướng với もらいます, nhưng khiêm nhường hơn.', ['わたしは {部長|ぶちょう}に レポートを {直|なお}して いただきました。', 'watashi wa buchō ni repōto o naoshite itadakimashita.', 'Tôi được trưởng phòng sửa báo cáo giúp.'],
            ['buchou', '{部長|ぶちょう}', 'buchō', 'Trưởng phòng: người sửa', 'actor', 'Người làm việc giúp, đi với に.', 'に'],
            ['watashi', 'わたし', 'watashi', 'Tôi: người được giúp', 'receiver', 'Người nhận là chủ ngữ, đi với は.', 'は'],
            ['naoshite', '{直|なお}して いただきました', 'naoshite itadakimashita', 'được sửa giúp', 'action', 'いただきます là dạng khiêm nhường của もらいます.'],
            ['report', 'レポート', 'repōto', 'báo cáo', 'object', 'Thứ được sửa.', 'を'],
            ['Giúp tôi', 'いただきます'], 'receiver', 'Câu nói từ phía người nhận, kèm lòng biết ơn.'),
        $flow('Người trên giúp tôi', 'Cùng hướng với くれます, nhưng kính trọng hơn.', ['{部長|ぶちょう}が レポートを {直|なお}して くださいました。', 'buchō ga repōto o naoshite kudasaimashita.', 'Trưởng phòng đã sửa báo cáo giúp tôi.'],
            ['buchou', '{部長|ぶちょう}', 'buchō', 'Trưởng phòng: người sửa', 'actor', 'Người làm việc giúp là chủ ngữ, đi với が.', 'が'],
            ['watashi', 'わたし', 'watashi', 'Tôi: người được giúp', 'receiver', 'Thường không nói ra, vì くださいます đã cho biết người nhận là tôi.'],
            ['naoshite', '{直|なお}して くださいました', 'naoshite kudasaimashita', 'đã sửa giúp', 'action', 'くださいます là dạng kính trọng của くれます.'],
            ['report', 'レポート', 'repōto', 'báo cáo', 'object', 'Thứ được sửa.', 'を'],
            ['Giúp tôi', 'くださいます'], 'actor', 'Người làm là chủ ngữ, nhưng lợi ích đến với tôi.'),
    ],

    // Bài 42
    'tame-ni-purpose' => [
        $structure('Mục đích do mình quyết định', [
            ['goal', 'V る ／ N の', 'V ru / N no', 'Mục đích', 'modifier', 'Động từ chỉ việc có ý chí, ở thể từ điển. Danh từ thêm の.', null, '{家|いえ}を {買|か}う', 'mua nhà'],
            ['tame', 'ために', 'tame ni', 'để', 'particle', 'Hai vế phải cùng chủ ngữ.'],
            ['effort', '～', null, 'Việc làm để đạt mục đích', 'predicate', 'Nỗ lực hoặc hành động cụ thể.', null, '{貯金|ちょきん}して います', 'đang tiết kiệm tiền'],
        ], [['effort', 'goal', 'nhằm đạt']]),
    ],

    // Bài 43
    'v-sou-desu-imminent' => [
        $conjugation('Từ thể ます đến "sắp …", "trông …"', [
            ['Động từ: sắp xảy ra', ['{落|お}ちます', 'ochimasu', 'thể ます'], [['Bỏ ます, thêm そうです', '{落|お}ちそうです', 'ochisō desu', 'sắp rơi']]],
            ['Tính từ い: trông có vẻ', ['おいしいです', 'oishii desu', 'thể lịch sự'], [['Bỏ い, thêm そうです', 'おいしそうです', 'oishisō desu', 'trông ngon']]],
            ['Tính từ な: trông có vẻ', ['{丈夫|じょうぶ}です', 'jōbu desu', 'thể lịch sự'], [['Bỏ です, thêm そうです', '{丈夫|じょうぶ}そうです', 'jōbusō desu', 'trông chắc chắn']]],
        ], ['Ngoại lệ: いい → よさそうです, ない → なさそうです.']),
    ],
    'vte-kimasu' => [
        $timeline('Đi, làm, rồi quay lại', ['ちょっと {飲|の}み{物|もの}を {買|か}って きます。', 'chotto nomimono o katte kimasu.', 'Tôi đi mua đồ uống một lát rồi về.'], [
            ['go', '{行|い}きます', 'ikimasu', 'đi khỏi chỗ này', 'action', 'Không nói ra, nhưng người nghe tự hiểu.'],
            ['do', '{飲|の}み{物|もの}を {買|か}って', 'nomimono o katte', 'mua đồ uống', 'action', 'Việc làm ở nơi khác, ở thể て.'],
            ['back', 'きます', 'kimasu', 'quay lại đây', 'predicate', 'Trở về chỗ đang nói chuyện.'],
        ], [['go', 'do', 'đến nơi'], ['do', 'back', 'xong thì về', 'て きます']]),
    ],

    // Bài 44
    'sugimasu' => [
        $conjugation('Gắn すぎます vào động từ và tính từ', [
            ['Động từ', ['{飲|の}みます', 'nomimasu', 'thể ます'], [['Bỏ ます, thêm すぎます', '{飲|の}みすぎます', 'nomisugimasu', 'uống quá nhiều']]],
            ['Tính từ い', ['{大|おお}きいです', 'ōkii desu', 'thể lịch sự'], [['Bỏ い, thêm すぎます', '{大|おお}きすぎます', 'ōkisugimasu', 'quá to']]],
            ['Tính từ な', ['{簡単|かんたん}です', 'kantan desu', 'thể lịch sự'], [['Bỏ です, thêm すぎます', '{簡単|かんたん}すぎます', 'kantan-sugimasu', 'quá dễ']]],
        ], ['すぎます chia như động từ nhóm II: すぎて, すぎました, すぎない.']),
    ],

    // Bài 45
    'noni-although' => [
        $structure('Kết quả trái với mong đợi', [
            ['fact', '{普通形|ふつうけい}', 'futsūkei', 'Sự thật', 'modifier', 'Thể thông thường. Tính từ な và danh từ: đổi だ thành な.', null, '{約束|やくそく}を した', 'đã hẹn'],
            ['noni', 'のに', 'noni', 'vậy mà', 'particle', 'Mang cảm xúc: tiếc, bực, ngạc nhiên.'],
            ['but', '～', null, 'Kết quả bất ngờ', 'predicate', 'Việc đã hoặc đang xảy ra, không dùng nhờ vả hay ý định.', null, '{彼|かれ}は {来|き}ませんでした', 'anh ấy không đến'],
        ], [['but', 'fact', 'trái với']], ['が và けど chỉ nối hai ý trái nhau, không có cảm xúc mạnh như のに.']),
    ],

    // Bài 46
    'tokoro-desu' => [
        $timeline('Ba thời điểm của một việc', ['ちょうど {今|いま}から {食|た}べる ところです。', 'chōdo ima kara taberu tokoro desu.', 'Tôi đang chuẩn bị ăn ngay bây giờ.'], [
            ['before', '{食|た}べる ところです', 'taberu tokoro desu', 'sắp ăn', 'time', 'Thể từ điển + ところ: ngay trước khi làm.'],
            ['during', '{食|た}べて いる ところです', 'tabete iru tokoro desu', 'đang ăn', 'action', 'て いる + ところ: đang ở giữa việc đó.'],
            ['after', '{食|た}べた ところです', 'tabeta tokoro desu', 'vừa ăn xong', 'predicate', 'Thể た + ところ: ngay sau khi xong.'],
        ], [['before', 'during', 'bắt đầu'], ['during', 'after', 'kết thúc']]),
    ],

    // Bài 47
    'sou-desu-hearsay' => [
        $structure('Kể lại thông tin nghe được', [
            ['source', 'N に よると', 'N ni yoru to', 'Nguồn tin', 'modifier', 'Cho biết nghe từ đâu. Có thể lược bỏ.', null, '{天気予報|てんきよほう}に よると', 'theo dự báo thời tiết'],
            ['news', '{普通形|ふつうけい}', 'futsūkei', 'Nội dung tin', 'predicate', 'Thể thông thường, giữ nguyên だ với tính từ な và danh từ.', null, 'あした {雨|あめ}が {降|ふ}る', 'mai mưa'],
            ['sou', 'そうです', 'sō desu', 'nghe nói', 'auxiliary', 'Người nói chỉ chuyển tin, không tự phán đoán.'],
        ], [['source', 'news', 'nguồn của'], ['sou', 'news', 'kể lại']]),
    ],

    // Bài 48
    'v-causative-form' => [
        $conjugation('Từ thể ます đến thể sai khiến', [
            ['Nhóm I', ['{読|よ}みます', 'yomimasu', 'thể ます'], [['Đuôi み → ま, thêm せます (cột い → cột あ)', '{読|よ}ませます', 'yomasemasu', 'thể sai khiến']]],
            ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm させます', '{食|た}べさせます', 'tabesasemasu', 'thể sai khiến']]],
            ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'させます', 'sasemasu', 'thể sai khiến']]],
            ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ, thêm させます', '{来|こ}させます', 'kosasemasu', 'thể sai khiến']]],
        ], ['Đuôi い đổi thành わ: {習|なら}います → {習|なら}わせます.']),
        $flow('Ai bảo, ai làm?', 'Mũi tên đi từ người ra lệnh hoặc cho phép đến người thực hiện.', ['{母|はは}は {妹|いもうと}に {部屋|へや}を {掃除|そうじ}させました。', 'haha wa imōto ni heya o sōji-sasemashita.', 'Mẹ bắt em gái dọn phòng.'],
            ['haha', '{母|はは}', 'haha', 'Mẹ: người bảo làm', 'actor', 'Người ra lệnh hoặc cho phép, đi với は.', 'は'],
            ['imouto', '{妹|いもうと}', 'imōto', 'Em gái: người dọn phòng', 'receiver', 'Người thật sự làm việc đó. Câu đã có を nên dùng に.', 'に'],
            ['souji', '{掃除|そうじ}させました', 'sōji-sasemashita', 'bắt dọn', 'action', 'Thể sai khiến của {掃除|そうじ}します.'],
            ['heya', '{部屋|へや}', 'heya', 'căn phòng', 'object', 'Thứ được dọn.', 'を'],
            ['Bảo làm hoặc cho phép', '{使役|しえき}'], 'actor', 'Câu nhìn từ phía người ra lệnh. Không dùng với người trên.'),
    ],
    'sasete-itadakemasen-ka' => [
        $structure('Xin phép cho mình làm', [
            ['me', '（わたしに）', '(watashi ni)', 'tôi', 'receiver', 'Người sẽ làm là tôi, thường không nói ra.'],
            ['let', 'V (さ)せて', 'V (sa)sete', 'cho tôi làm', 'action', 'Thể sai khiến ở dạng て: "để cho tôi làm".', null, '{休|やす}ませて', 'cho tôi nghỉ'],
            ['ask', 'いただけませんか', 'itadakemasen ka', 'được không ạ?', 'auxiliary', 'Xin nhận sự cho phép từ người nghe.'],
        ], [['let', 'me', 'người làm'], ['ask', 'let', 'xin phép việc này']], ['So sánh: {休|やす}んで いただけませんか là nhờ người nghe nghỉ.']),
    ],

    // Bài 49
    'o-ni-narimasu' => [
        $conjugation('Từ thể ます đến お～に なります', [
            ['Nhóm I', ['{帰|かえ}ります', 'kaerimasu', 'thể ます'], [['Bỏ ます', '{帰|かえ}り', 'kaeri', 'gốc động từ'], ['Thêm お ở trước, に なります ở sau', 'お{帰|かえ}りに なります', 'okaeri ni narimasu', 'kính trọng']]],
            ['Nhóm II', ['{出|で}かけます', 'dekakemasu', 'thể ます'], [['Bỏ ます', '{出|で}かけ', 'dekake', 'gốc động từ'], ['Thêm お ở trước, に なります ở sau', 'お{出|で}かけに なります', 'odekake ni narimasu', 'kính trọng']]],
        ], ['Không dùng cho nhóm III và động từ một âm tiết trước ます ({見|み}ます, {寝|ね}ます). Các từ đó có dạng riêng, như ご{覧|らん}に なります.']),
    ],

    // Bài 50
    'o-shimasu-humble' => [
        $conjugation('Từ thể ます đến お～します', [
            ['Động từ thuần Nhật', ['{持|も}ちます', 'mochimasu', 'thể ます'], [['Bỏ ます', '{持|も}ち', 'mochi', 'gốc động từ'], ['Thêm お ở trước, します ở sau', 'お{持|も}ちします', 'omochi-shimasu', 'khiêm nhường']]],
            ['Danh từ gốc Hán + します', ['{案内|あんない}します', 'annai-shimasu', 'thể ます'], [['Thêm ご ở trước', 'ご{案内|あんない}します', 'go-annai-shimasu', 'khiêm nhường']]],
        ], ['Chỉ dùng cho việc mình làm vì người nghe hoặc có liên quan đến họ.']),
    ],
];
