<?php

/*
| Diagrams of the N4 grammar points: 'grammar-slug' => [[type, title_vi, caption_vi, definition], …].
| Loaded and validated by N4DiagramSeeder; schemas in resources/diagram-schemas.
| Short ways to write a definition: ../diagram-helpers.php.
*/

[$conjugation, $structure, $analysis, $timeline, $flow, $words, $slots, $steps] = require __DIR__.'/../diagram-helpers.php';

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

    // Các mẫu còn lại, theo thứ tự bài
    'n-desu-ga-request' => [$words('Nêu hoàn cảnh trước, nhờ sau', 'Tôi muốn đến tòa thị chính, nhờ anh chỉ đường giúp.', [
        ['{市役所|しやくしょ}へ', 'shiyakusho e', 'đến tòa thị chính', 'place', 'Nơi muốn đến.'],
        ['{行|い}きたい', 'ikitai', 'muốn đi', 'action', 'Hoàn cảnh, ở thể thông thường.'],
        ['んですが、', 'n desu ga', 'chuyện là …', 'auxiliary', 'Mở lời nhẹ nhàng. が ở đây không có nghĩa là "nhưng".'],
        ['{道|みち}を', 'michi o', 'đường', 'object', 'Điều cần nhờ.'],
        ['{教|おし}えて ください', 'oshiete kudasai', 'hãy chỉ giúp', 'predicate', 'Lời nhờ. Có thể bỏ nếu người nghe đã hiểu.'],
    ], [[1, 4, 'dẫn đến lời nhờ']])],
    'tara-ii-desu-ka' => [$slots('Xin lời khuyên', [
        ['{疑問詞|ぎもんし}', 'gimonshi', 'Từ để hỏi', 'modifier', 'Điều chưa biết: gì, đâu, khi nào.', 'どこで', 'ở đâu'],
        ['V たら', 'V-tara', 'nếu làm V', 'action', 'Thể た + ら.', '{買|か}ったら', 'nếu mua'],
        ['いいですか', 'ii desu ka', 'thì tốt?', 'predicate', 'Hỏi cách làm nên chọn.'],
    ], [[0, 1, 'hỏi về'], [2, 1, 'có tốt không']], ['Trả lời: V たら いいですよ, hoặc V た ほうが いいです.'])],
    'miemasu-kikoemasu' => [$slots('Tự lọt vào mắt, tai hay chủ động?', [
        ['N が {見|み}えます', 'N ga miemasu', 'nhìn thấy N', 'predicate', 'N tự lọt vào tầm mắt, đi với が.', '{海|うみ}が {見|み}えます。', 'Nhìn thấy biển.'],
        ['N が {聞|き}こえます', 'N ga kikoemasu', 'nghe thấy N', 'predicate', 'Âm thanh tự lọt vào tai, đi với が.', '{声|こえ}が {聞|き}こえます。', 'Nghe thấy tiếng nói.'],
        ['N が {見|み}られます', 'N ga miraremasu', 'xem được N', 'predicate', 'Mình chủ động và có điều kiện để xem.', '{新宿|しんじゅく}で {映画|えいが}が {見|み}られます。', 'Ở Shinjuku xem phim được.'],
    ], [[0, 2, 'khác ở chỗ chủ động']], ['Tương tự: {聞|き}けます là nghe được vì mình chủ động nghe.'])],
    'dekimasu-completed' => [$words('できます nghĩa là "được làm xong"', 'Gần nhà tôi vừa có một cửa hàng tiện lợi.', [
        ['{家|いえ}の {近|ちか}くに', 'ie no chikaku ni', 'ở gần nhà', 'place', 'Nơi vật mới xuất hiện, đi với に.'],
        ['コンビニが', 'konbini ga', 'cửa hàng tiện lợi', 'subject', 'Thứ mới hình thành, đi với が.'],
        ['できました', 'dekimashita', 'đã mọc lên', 'predicate', 'Không phải "có thể". Dùng cho tòa nhà, món ăn, bài tập, bạn mới.'],
    ], [[1, 0, 'xuất hiện ở']])],
    'shika-nai' => [$words('しか luôn kéo theo phủ định', 'Sáng nay tôi chỉ uống cà phê thôi.', [
        ['{今朝|けさ}は', 'kesa wa', 'sáng nay', 'time', 'Thời gian làm chủ đề.'],
        ['コーヒー', 'kōhī', 'cà phê', 'object', 'Thứ duy nhất.'],
        ['しか', 'shika', 'chỉ', 'particle', 'Thay cho を và が. Kèm cảm giác "ít quá".'],
        ['{飲|の}みませんでした', 'nomimasen deshita', '(không) uống', 'predicate', 'Hình thức phủ định nhưng nghĩa là có uống.'],
    ], [[2, 1, 'giới hạn'], [2, 3, 'bắt buộc phủ định']])],
    'n-wa-contrast' => [$words('Hai chữ は đặt hai thứ cạnh nhau', 'Núi thì nhìn thấy, còn biển thì không.', [
        ['{山|やま}は', 'yama wa', 'núi thì', 'topic', 'は thay cho が để so sánh.'],
        ['{見|み}えますが、', 'miemasu ga', 'nhìn thấy, nhưng', 'predicate', 'が nối hai vế trái nhau.'],
        ['{海|うみ}は', 'umi wa', 'biển thì', 'topic', 'Vế đối lại, cũng dùng は.'],
        ['{見|み}えません', 'miemasen', 'không nhìn thấy', 'predicate', 'Ngược với vế đầu.'],
    ], [[0, 2, 'đối lập'], [1, 3, 'đối lập']])],
    'vte-imasu-habit' => [$slots('Thói quen hiện nay', [
        ['{毎朝|まいあさ}', 'maiasa', 'Tần suất', 'time', '{毎日|まいにち}, いつも, よく… cho biết đây là thói quen.'],
        ['V て', 'V-te', 'Việc lặp lại', 'action', 'Thể て.', 'ジョギングを して', 'chạy bộ'],
        ['います', 'imasu', 'vẫn đều đặn', 'auxiliary', 'Lặp lại trong một giai đoạn, không phải ngay lúc này.'],
    ], [[0, 1, 'lặp lại']], ['Thói quen trước đây, nay đã bỏ: V て いました.'])],
    'shi-reasons' => [$slots('Gom nhiều lý do về một phía', [
        ['{普通形|ふつうけい} し、', 'futsūkei shi', 'Lý do 1', 'modifier', 'Thể thông thường. Trợ từ hay đổi thành も.', '{駅|えき}から {近|ちか}いし、', 'gần ga'],
        ['{普通形|ふつうけい} し、', 'futsūkei shi', 'Lý do 2', 'modifier', 'Cùng chiều với lý do 1: cùng khen hoặc cùng chê.', '{車|くるま}でも {来|こ}られるし、', 'đi ô tô cũng đến được'],
        ['Kết luận', null, 'Kết luận', 'predicate', 'Điều muốn nói. Có thể thêm それで. Có khi để người nghe tự hiểu.', 'この {店|みせ}に しましょう。', 'chọn quán này đi.'],
    ], [[0, 1, 'thêm vào'], [1, 2, 'dẫn đến']])],
    'sorede' => [$steps('Câu trước là lý do, câu sau là hệ quả', ['{昨日|きのう} {財布|さいふ}を なくしました。それで、お{金|かね}が ないんです。', 'kinō saifu o nakushimashita. sorede, okane ga nai n desu.', 'Hôm qua tôi làm mất ví. Vì thế nên tôi không có tiền.'], [
        ['{財布|さいふ}を なくしました', 'saifu o nakushimashita', 'làm mất ví', 'action', 'Câu 1: sự việc.'],
        ['お{金|かね}が ないんです', 'okane ga nai n desu', 'không có tiền', 'predicate', 'Câu 2: hệ quả tự nhiên.'],
    ], [[0, 1, 'vì thế', 'それで']], ['Câu sau không dùng mời, nhờ, ý định. Khi đó dùng ですから.'])],
    'jidoushi-tadoushi' => [$conjugation('Cặp tự động từ và tha động từ', [
        ['Đóng', ['ドアが {閉|し}まります', 'doa ga shimarimasu', 'tự động từ: cửa đóng'], [['Có người làm: が → を, まる → める', 'ドアを {閉|し}めます', 'doa o shimemasu', 'tha động từ: đóng cửa']]],
        ['Mở', ['ドアが {開|あ}きます', 'doa ga akimasu', 'tự động từ: cửa mở'], [['Có người làm: が → を', 'ドアを {開|あ}けます', 'doa o akemasu', 'tha động từ: mở cửa']]],
        ['Tắt', ['{電気|でんき}が {消|き}えます', 'denki ga kiemasu', 'tự động từ: đèn tắt'], [['Có người làm: が → を', '{電気|でんき}を {消|け}します', 'denki o keshimasu', 'tha động từ: tắt đèn']]],
        ['Vỡ', ['コップが {割|わ}れます', 'koppu ga waremasu', 'tự động từ: cốc vỡ'], [['Có người làm: が → を', 'コップを {割|わ}ります', 'koppu o warimasu', 'tha động từ: làm vỡ cốc']]],
    ], ['Không có quy tắc chung, nên học theo cặp kèm trợ từ.'])],
    'mada-vte-imasu' => [$steps('Việc chưa dừng lại', ['まだ {話|はな}して います。', 'mada hanashite imasu.', 'Vẫn còn đang nói chuyện.'], [
        ['{話|はな}し{始|はじ}めました', 'hanashi-hajimemashita', 'đã bắt đầu nói', 'time', 'Bắt đầu từ trước.'],
        ['まだ {話|はな}して います', 'mada hanashite imasu', 'vẫn đang nói', 'action', 'Lúc này vẫn tiếp diễn, lâu hơn mong đợi.'],
        ['{終|お}わります', 'owarimasu', 'kết thúc', 'time', 'Chưa tới điểm này.'],
    ], [[0, 1, 'vẫn tiếp tục', 'まだ'], [1, 2, 'chưa tới']], ['Khẳng định là "vẫn còn đang". Phủ định まだ V て いません là "chưa".'])],
    'v-tsumori-desu' => [$conjugation('Nói dự định chắc chắn', [
        ['Định làm', ['{続|つづ}けます', 'tsuzukemasu', 'thể ます'], [['Thể từ điển', '{続|つづ}ける', 'tsuzukeru', 'thông thường'], ['Thêm つもりです', '{続|つづ}ける つもりです', 'tsuzukeru tsumori desu', 'định tiếp tục']]],
        ['Định không làm', ['{行|い}きます', 'ikimasu', 'thể ます'], [['Thể ない', '{行|い}かない', 'ikanai', 'thông thường'], ['Thêm つもりです', '{行|い}かない つもりです', 'ikanai tsumori desu', 'định không đi']]],
    ], ['Chắc hơn V よう と {思|おも}って います. Hỏi người trên bằng つもりですか là thất lễ.'])],
    'yotei-desu' => [$slots('Lịch đã được sắp', [
        ['V る', 'V-ru', 'Động từ', 'action', 'Thể từ điển.', '{出張|しゅっちょう}する', 'đi công tác'],
        ['N の', 'N no', 'Danh từ', 'modifier', 'Danh từ cần の.', '{会議|かいぎ}の', 'họp'],
        ['{予定|よてい}です', 'yotei desu', 'theo dự kiến', 'predicate', 'Lịch khách quan, không chỉ là ý muốn của mình.'],
    ], [[0, 2, 'nối thẳng'], [1, 2, 'nối bằng の']], ['つもり là ý định trong lòng. {予定|よてい} là lịch đã định.'])],
    'mada-vte-imasen' => [$steps('Chưa làm tính đến lúc này', ['レポートは まだ {出|だ}して いません。', 'repōto wa mada dashite imasen.', 'Tôi chưa nộp báo cáo.'], [
        ['{今|いま}', 'ima', 'bây giờ', 'time', 'Lúc nói, việc chưa xảy ra.'],
        ['レポートを {出|だ}します', 'repōto o dashimasu', 'nộp báo cáo', 'action', 'Còn ở phía trước: sẽ làm sau.'],
    ], [[0, 1, 'vẫn chưa', 'まだ']], ['もう V ましたか → いいえ、まだ V て いません. Không trả lời bằng V ませんでした.'])],
    'deshou-prediction' => [$slots('Dự đoán có cơ sở', [
        ['{普通形|ふつうけい}', 'futsūkei', 'Điều dự đoán', 'predicate', 'Tính từ な và danh từ bỏ だ.', '{雪|ゆき}が {降|ふ}る', 'tuyết rơi'],
        ['でしょう', 'deshō', 'chắc là', 'auxiliary', 'Xuống giọng. Hay gặp trong dự báo thời tiết.'],
        ['たぶん', 'tabun', 'có lẽ', 'modifier', 'Có thể thêm ở đầu câu.'],
    ], [[1, 0, 'đoán khá chắc'], [2, 1, 'hay đi cùng']], ['Độ chắc: でしょう cao hơn かも しれません.'])],
    'kamo-shiremasen' => [$slots('Chỉ là một khả năng', [
        ['{普通形|ふつうけい}', 'futsūkei', 'Điều có thể xảy ra', 'predicate', 'Tính từ な và danh từ bỏ だ.', '{間|ま}に {合|あ}わない', 'không kịp'],
        ['かも しれません', 'kamo shiremasen', 'có thể', 'auxiliary', 'Luôn ở dạng này, không có dạng khẳng định. Nói với bạn: かも.'],
    ], [[1, 0, 'khả năng thấp']], ['Hay dùng để nhắc phòng xa: {雨|あめ}が {降|ふ}るかも しれませんから、{傘|かさ}を {持|も}って いきます.'])],
    'to-yomimasu-to-kaite-arimasu' => [$slots('と trích nội dung chữ viết', [
        ['この {字|じ}は', 'kono ji wa', 'chữ này', 'topic', 'Chữ hoặc biển báo đang hỏi.'],
        ['{何|なん}と', 'nan to', 'là gì', 'object', 'Nội dung được trích bằng と. Trước と đọc là なん.', '「{立入禁止|たちいりきんし}」と', '"Cấm vào"'],
        ['{読|よ}みます', 'yomimasu', 'đọc là', 'predicate', 'Hỏi hoặc nói cách đọc.'],
        ['{書|か}いて あります', 'kaite arimasu', 'có ghi', 'predicate', 'て あります: có người viết sẵn ở đó.'],
    ], [[0, 1, 'nội dung'], [1, 2, 'cách đọc'], [1, 3, 'chữ ghi sẵn']])],
    'to-iu-imi-desu' => [$slots('Giải thích nghĩa', [
        ['X は', 'X wa', 'Từ, ký hiệu', 'topic', 'Điều cần giải thích.', 'この マークは', 'ký hiệu này'],
        ['Y', 'Y', 'Nội dung nghĩa', 'object', 'Câu ở thể thông thường, hoặc mệnh lệnh, cấm đoán.', '{水|みず}で {洗|あら}える', 'giặt được bằng nước'],
        ['と いう', 'to iu', 'rằng', 'particle', 'Nối nội dung với {意味|いみ}.'],
        ['{意味|いみ}です', 'imi desu', 'có nghĩa', 'predicate', 'Câu hỏi: どう いう {意味|いみ}ですか.'],
    ], [[0, 1, 'nghĩa là'], [2, 1, 'trích nội dung']])],
    'to-itte-imashita' => [$slots('Chuyển lời giữa ba người', [
        ['A は', 'A wa', 'Người đã nói', 'actor', 'Người vắng mặt, nhờ chuyển lời.', '{部長|ぶちょう}は', 'trưởng phòng'],
        ['{普通形|ふつうけい} と', 'futsūkei to', 'Lời nhắn', 'object', 'Nội dung ở thể thông thường.', '{会議|かいぎ}に {出|で}られないと', 'không dự họp được'],
        ['{言|い}って いました', 'itte imashita', 'đã nhắn là', 'predicate', 'Mình chuyển lời của A cho người nghe.'],
        ['{伝|つた}えて いただけませんか', 'tsutaete itadakemasen ka', 'nhờ nhắn lại giúp', 'predicate', 'Mình nhờ người nghe chuyển lời cho người khác.'],
    ], [[0, 1, 'nội dung nói'], [1, 2, 'kể lại'], [1, 3, 'nhờ chuyển']], ['{言|い}いました chỉ kể ai đã nói gì. {言|い}って いました là chuyển lời.'])],
    'vte-vnaide-v2' => [$conjugation('V1 là tình trạng đi kèm V2', [
        ['Có làm V1', ['{傘|かさ}を {持|も}ちます', 'kasa o mochimasu', 'mang ô'], [['Thể て', '{傘|かさ}を {持|も}って', 'kasa o motte', 'V1 て'], ['Thêm V2', '{傘|かさ}を {持|も}って {出|で}かけます', 'kasa o motte dekakemasu', 'mang ô đi ra ngoài']]],
        ['Không làm V1', ['{傘|かさ}を {持|も}ちます', 'kasa o mochimasu', 'mang ô'], [['Thể ない + で', '{傘|かさ}を {持|も}たないで', 'kasa o motanaide', 'V1 ないで'], ['Thêm V2', '{傘|かさ}を {持|も}たないで {出|で}かけます', 'kasa o motanaide dekakemasu', 'ra ngoài mà không mang ô']]],
    ], ['V1 và V2 cùng một người làm.'])],
    'ba-ii-desu-ka' => [$slots('Hỏi điều cần và đủ', [
        ['{疑問詞|ぎもんし}', 'gimonshi', 'Từ để hỏi', 'modifier', 'Điều chưa biết.', 'どう', 'thế nào'],
        ['V ば', 'V-ba', 'nếu làm V', 'action', 'Thể điều kiện.', 'すれば', 'nếu làm'],
        ['いいですか', 'ii desu ka', 'thì được?', 'predicate', 'Gần giống たら いいですか, nhấn vào cách làm đúng nhất.'],
    ], [[0, 1, 'hỏi về'], [2, 1, 'có được không']])],
    'n-nara' => [$slots('Bắt lấy chủ đề người kia vừa nêu', [
        ['N', 'N', 'Chủ đề vừa nghe', 'topic', 'Thường nhắc lại từ người kia vừa nói.', '{靴|くつ}', 'giày'],
        ['なら、', 'nara', 'nếu là … thì', 'particle', 'Gắn thẳng vào danh từ, không có だ.'],
        ['Thông tin, lời khuyên', null, 'Thông tin, lời khuyên', 'predicate', 'Điều mình biết về chủ đề đó.', '{駅前|えきまえ}の {店|みせ}が いいですよ。', 'thì cửa hàng trước ga tốt đấy.'],
    ], [[0, 2, 'nói về']])],
    'ba-hodo' => [$conjugation('Lặp lại động từ: ば rồi ほど', [
        ['Động từ', ['{聞|き}く', 'kiku', 'thể từ điển'], [['Thể điều kiện', '{聞|き}けば', 'kikeba', 'ば'], ['Thêm thể từ điển + ほど', '{聞|き}けば {聞|き}くほど', 'kikeba kiku hodo', 'càng nghe càng']]],
        ['Tính từ い', ['{安|やす}い', 'yasui', 'tính từ'], [['Đổi い thành ければ', '{安|やす}ければ', 'yasukereba', 'ば'], ['Thêm tính từ + ほど', '{安|やす}ければ {安|やす}いほど', 'yasukereba yasui hodo', 'càng rẻ càng']]],
        ['Tính từ な', ['{簡単|かんたん}', 'kantan', 'tính từ'], [['Thêm なら', '{簡単|かんたん}なら', 'kantan nara', 'なら'], ['Thêm tính từ + な + ほど', '{簡単|かんたん}なら {簡単|かんたん}なほど', 'kantan nara kantan na hodo', 'càng đơn giản càng']]],
    ])],
    'you-ni-goal' => [$slots('Mục tiêu là một trạng thái', [
        ['V る／V ない', 'V-ru / V-nai', 'Trạng thái mong muốn', 'action', 'Động từ không tự quyết được: thể khả năng, わかる, hoặc thể ない.', '{忘|わす}れない', 'không quên'],
        ['ように、', 'yō ni', 'để', 'particle', 'Nối mục tiêu với việc làm.'],
        ['V2', 'V2', 'Việc làm để đạt tới', 'predicate', 'Hành động có ý chí.', 'メモして ください。', 'hãy ghi lại.'],
    ], [[2, 0, 'hướng tới']], ['ために đi với việc mình tự quyết được: {家|いえ}を {買|か}う ために.'])],
    'you-ni-shite-imasu' => [$slots('Giữ nếp có ý thức', [
        ['V る', 'V-ru', 'Việc cố làm', 'action', 'Thể từ điển.', '{毎日|まいにち} {野菜|やさい}を {食|た}べる', 'ngày nào cũng ăn rau'],
        ['V ない', 'V-nai', 'Việc cố tránh', 'action', 'Thể ない.', '{甘|あま}い {物|もの}を {食|た}べない', 'không ăn đồ ngọt'],
        ['ように して います', 'yō ni shite imasu', 'cố gắng duy trì', 'predicate', 'Đang giữ nếp đó, dù không phải lần nào cũng được.'],
    ], [[2, 0, 'duy trì'], [2, 1, 'duy trì']], ['ように して ください: lời nhắc nhẹ hơn て ください. ように なりました: kết quả thay đổi.'])],
    'passive-objective' => [$words('Không cần nói ai làm', 'Tạp chí này được giới trẻ đọc nhiều.', [
        ['この {雑誌|ざっし}は', 'kono zasshi wa', 'tạp chí này', 'topic', 'Vật là chủ đề, không có cảm giác phiền.'],
        ['{若|わか}い {人|ひと}に', 'wakai hito ni', 'bởi người trẻ', 'actor', 'Người làm, có thể bỏ khi không quan trọng.'],
        ['よく', 'yoku', 'nhiều', 'modifier', 'Mức độ.'],
        ['{読|よ}まれて います', 'yomarete imasu', 'được đọc', 'predicate', 'Thể bị động.'],
    ], [[1, 3, 'người đọc'], [3, 0, 'tác động lên']])],
    'v-no-ga-adj' => [$words('の biến động từ thành danh từ', 'Em gái tôi thích hát.', [
        ['{妹|いもうと}は', 'imōto wa', 'em gái tôi', 'topic', 'Người có đặc điểm đó.'],
        ['{歌|うた}う', 'utau', 'hát', 'action', 'Thể từ điển.'],
        ['の', 'no', 'việc', 'particle', 'Biến "hát" thành "việc hát".'],
        ['が', 'ga', '(đối tượng)', 'particle', 'Đi với {好|す}き, {嫌|きら}い, {上手|じょうず}, {下手|へた}, {速|はや}い, {遅|おそ}い.'],
        ['{好|す}きです', 'suki desu', 'thích', 'predicate', 'Tính từ.'],
    ], [[2, 1, 'biến thành danh từ'], [4, 2, 'hướng tới']])],
    'v-no-o-wasuremashita' => [$slots('Cả một việc làm tân ngữ', [
        ['V る のを', 'V-ru no o', 'Việc quên làm', 'object', 'Thể từ điển, vì việc chưa làm.', '{牛乳|ぎゅうにゅう}を {買|か}うのを', 'việc mua sữa'],
        ['{忘|わす}れました', 'wasuremashita', 'đã quên', 'predicate', 'Quên không làm.'],
        ['{普通形|ふつうけい} のを', 'futsūkei no o', 'Việc hỏi có biết không', 'object', 'Thể thông thường. Danh từ và tính từ な thêm な.', '{駅前|えきまえ}に {大|おお}きい ホテルが できたのを', 'việc có khách sạn lớn mới mở trước ga'],
        ['{知|し}って いますか', 'shitte imasu ka', 'có biết không?', 'predicate', 'Trả lời: いいえ、{知|し}りませんでした.'],
    ], [[1, 0, 'quên'], [3, 2, 'biết']])],
    'no-wa-n-desu' => [$words('Đưa điều muốn nhấn về cuối câu', 'Thứ tôi muốn là thời gian.', [
        ['わたしが', 'watashi ga', 'tôi', 'actor', 'Trong mệnh đề phụ nên dùng が.'],
        ['{欲|ほ}しい', 'hoshii', 'muốn có', 'modifier', 'Thể thông thường.'],
        ['のは', 'no wa', 'cái mà …', 'topic', 'の thay cho người, vật, nơi, lúc hoặc lý do.'],
        ['{時間|じかん}です', 'jikan desu', 'là thời gian', 'predicate', 'Điều được nhấn mạnh.'],
    ], [[1, 2, 'bổ nghĩa'], [3, 2, 'chính là']])],
    'tochuu-de' => [$steps('Việc chen vào giữa đường', ['{駅|えき}へ {行|い}く {途中|とちゅう}で {先生|せんせい}に {会|あ}いました。', 'eki e iku tochū de sensei ni aimashita.', 'Giữa đường ra ga tôi gặp thầy giáo.'], [
        ['{家|いえ}を {出|で}ました', 'ie o demashita', 'ra khỏi nhà', 'time', 'Bắt đầu đi.'],
        ['{先生|せんせい}に {会|あ}いました', 'sensei ni aimashita', 'gặp thầy giáo', 'action', 'Xảy ra khi chưa tới nơi.'],
        ['{駅|えき}に {着|つ}きました', 'eki ni tsukimashita', 'tới ga', 'time', 'Kết thúc quãng đường.'],
    ], [[0, 1, 'đang đi', '{途中|とちゅう}で'], [1, 2, 'đi tiếp']], ['Động từ: V る {途中|とちゅう}で. Danh từ: ジョギングの {途中|とちゅう}で.'])],
    'vte-mimasu' => [$slots('Làm để biết kết quả', [
        ['N を', 'N o', 'Thứ muốn thử', 'object', 'Tân ngữ.', 'この ズボンを', 'cái quần này'],
        ['V て', 'V-te', 'Hành động', 'action', 'Thể て.', 'はいて', 'mặc'],
        ['みます', 'mimasu', 'thử xem sao', 'auxiliary', 'Viết bằng hiragana. Không còn nghĩa "nhìn".'],
    ], [[2, 1, 'làm thử'], [1, 0, 'tác động lên']], ['Muốn thử: V て みたいです. Xin phép: V て みても いいですか.'])],
    'adj-sa-noun' => [$conjugation('Từ tính từ thành danh từ chỉ mức độ', [
        ['Tính từ い', ['{高|たか}い', 'takai', 'cao'], [['Đổi い thành さ', '{高|たか}さ', 'takasa', 'độ cao']]],
        ['Tính từ な', ['{大切|たいせつ}な', 'taisetsu na', 'quan trọng'], [['Đổi な thành さ', '{大切|たいせつ}さ', 'taisetsusa', 'tầm quan trọng']]],
        ['Ngoại lệ', ['いい', 'ii', 'tốt'], [['Đổi cả từ', 'よさ', 'yosa', 'cái hay, điểm tốt']]],
    ], ['Kết quả là danh từ nên đi với は, が, を: {高|たか}さは どのくらいですか.'])],
    'itadakimasu-kudasaimasu' => [$flow('Người trên cho tôi', 'Mũi tên là hướng đi của món quà.', ['わたしは {先生|せんせい}に お{手紙|てがみ}を いただきました。', 'watashi wa sensei ni o-tegami o itadakimashita.', 'Tôi nhận được thư của thầy giáo.'],
        ['sensei', '{先生|せんせい}', 'sensei', 'Thầy: người cho', 'actor', 'Người trên đi với に. Với くださいます thì là chủ ngữ: {先生|せんせい}が くださいました.', 'に'],
        ['watashi', 'わたし', 'watashi', 'Tôi: người nhận', 'receiver', 'Chủ ngữ của いただきます, đi với は.', 'は'],
        ['itadaku', 'いただきました', 'itadakimashita', 'đã nhận', 'action', 'Khiêm nhường của もらいます. くださいます là kính trọng của くれます.'],
        ['tegami', 'お{手紙|てがみ}', 'o-tegami', 'lá thư', 'object', 'Món được nhận, đi với を.', 'を'],
        ['Từ người trên đến tôi', 'いただきます'], 'receiver', 'いただきます nhìn từ phía tôi. くださいます nhìn từ phía người trên. Món quà vẫn đi về phía tôi.')],
    'yarimasu-give' => [$flow('Cho người nhỏ, con vật, cây cối', 'Mũi tên là hướng đi của thứ được cho.', ['わたしは {花|はな}に {水|みず}を やります。', 'watashi wa hana ni mizu o yarimasu.', 'Tôi tưới nước cho hoa.'],
        ['watashi', 'わたし', 'watashi', 'Tôi: người cho', 'actor', 'Chủ ngữ, đi với は.', 'は'],
        ['hana', '{花|はな}', 'hana', 'Hoa: bên nhận', 'receiver', 'Cây, con vật, con hoặc em mình.', 'に'],
        ['yaru', 'やります', 'yarimasu', 'cho', 'action', 'Người ngang hàng: あげます. Người trên: さしあげます.'],
        ['mizu', '{水|みず}', 'mizu', 'nước', 'object', 'Thứ được cho, đi với を.', 'を'],
        ['Từ tôi đi xuống', 'やります'], 'actor', 'Câu nhìn từ phía người cho. Ngày nay với trẻ em hay dùng あげます cho nhẹ nhàng.')],
    'vte-kudasaimasen-ka' => [$slots('Nhờ người trên', [
        ['すみませんが、', 'sumimasen ga', 'xin lỗi, …', 'modifier', 'Mở lời.'],
        ['V て', 'V-te', 'Việc nhờ', 'action', 'Thể て. Người nghe làm.', '{写真|しゃしん}を {撮|と}って', 'chụp ảnh'],
        ['くださいませんか', 'kudasaimasen ka', 'giúp tôi được không ạ?', 'auxiliary', 'Lịch sự hơn V て ください.'],
    ], [[2, 1, 'nhờ việc này']], ['Từ thường đến lịch sự: V て ください → V て くださいませんか → V て いただけませんか.'])],
    'noni-use' => [$slots('のに chỉ công dụng', [
        ['V る のに', 'V-ru no ni', 'Để làm V', 'modifier', 'Thể từ điển.', 'スープを {作|つく}るのに', 'để nấu súp'],
        ['N に', 'N ni', 'Cho việc N', 'modifier', 'Danh từ chỉ việc.', '{買|か}い{物|もの}に', 'cho việc mua sắm'],
        ['{使|つか}います', 'tsukaimasu', 'dùng', 'predicate', 'Hoặc {便利|べんり}です, {必要|ひつよう}です, {時間|じかん}が かかります.'],
    ], [[0, 2, 'công dụng'], [1, 2, 'công dụng']], ['Khác のに "mặc dù" ở bài 45: ở đó trước のに là thể thông thường và vế sau trái mong đợi.'])],
    'quantity-mo-wa' => [$slots('Cùng một con số, hai thái độ', [
        ['{数量|すうりょう}', 'sūryō', 'Số lượng', 'modifier', 'Con số khách quan.', '{十時間|じゅうじかん}', '10 tiếng'],
        ['も', 'mo', 'những, tới', 'particle', 'Người nói thấy nhiều.', '{十時間|じゅうじかん}も {寝|ね}ました。', 'Ngủ tới 10 tiếng.'],
        ['は', 'wa', 'ít nhất', 'particle', 'Người nói nêu mức tối thiểu.', '{二時間|にじかん}は かかります。', 'Mất ít nhất 2 tiếng.'],
    ], [[0, 1, 'thấy nhiều'], [0, 2, 'mức tối thiểu']])],
    'sou-desu-appearance' => [$conjugation('Nhìn bề ngoài rồi đoán', [
        ['Tính từ い', ['{辛|から}い', 'karai', 'cay'], [['Bỏ い, thêm そうです', '{辛|から}そうです', 'kara-sō desu', 'trông có vẻ cay']]],
        ['Tính từ な', ['{元気|げんき}な', 'genki na', 'khỏe'], [['Bỏ な, thêm そうです', '{元気|げんき}そうです', 'genki-sō desu', 'trông có vẻ khỏe']]],
        ['Ngoại lệ いい', ['いい', 'ii', 'tốt'], [['Đổi cả từ', 'よさそうです', 'yosa-sō desu', 'trông có vẻ tốt']]],
        ['Đứng trước danh từ', ['おいしい', 'oishii', 'ngon'], [['Bỏ い, thêm そうな', 'おいしそうな ケーキ', 'oishi-sō na kēki', 'cái bánh trông ngon']]],
    ], ['Không dùng cho điều nhìn là biết ngay như きれい. Nghe người khác nói thì là {辛|から}い そうです (bài 47).'])],
    'yasui-nikui' => [$conjugation('Dễ làm, khó làm', [
        ['Dễ', ['{飲|の}みます', 'nomimasu', 'thể ます'], [['Bỏ ます, thêm やすいです', '{飲|の}みやすいです', 'nomi-yasui desu', 'dễ uống']]],
        ['Khó', ['{住|す}みます', 'sumimasu', 'thể ます'], [['Bỏ ます, thêm にくいです', '{住|す}みにくいです', 'sumi-nikui desu', 'khó sống']]],
    ], ['Kết quả chia như tính từ い: {飲|の}みやすくて, {飲|の}みやすかったです.'])],
    'ku-ni-shimasu' => [$conjugation('Có người làm cho thay đổi', [
        ['Tính từ い', ['{弱|よわ}い', 'yowai', 'yếu'], [['Đổi い thành く', '{弱|よわ}く', 'yowaku', 'dạng nối'], ['Thêm します', '{弱|よわ}く します', 'yowaku shimasu', 'làm cho yếu đi']]],
        ['Tính từ な', ['{静|しず}か', 'shizuka', 'yên tĩnh'], [['Thêm に', '{静|しず}かに', 'shizuka ni', 'dạng nối'], ['Thêm します', '{静|しず}かに します', 'shizuka ni shimasu', 'giữ yên lặng']]],
        ['Danh từ', ['{半分|はんぶん}', 'hanbun', 'một nửa'], [['Thêm に', '{半分|はんぶん}に', 'hanbun ni', 'dạng nối'], ['Thêm します', '{半分|はんぶん}に します', 'hanbun ni shimasu', 'giảm còn một nửa']]],
    ], ['なります: tự thay đổi. します: có người làm cho thay đổi. N に します còn là "chọn N".'])],
    'adj-adverb' => [$conjugation('Tính từ đứng trước động từ', [
        ['Tính từ い', ['{早|はや}い', 'hayai', 'sớm, nhanh'], [['Đổi い thành く', '{早|はや}く {食|た}べます', 'hayaku tabemasu', 'ăn nhanh']]],
        ['Tính từ な', ['きれいな', 'kirei na', 'sạch, đẹp'], [['Đổi な thành に', 'きれいに {書|か}きます', 'kirei ni kakimasu', 'viết đẹp']]],
        ['Ngoại lệ いい', ['いい', 'ii', 'tốt'], [['Đổi cả từ', 'よく {寝|ね}ます', 'yoku nemasu', 'ngủ kỹ']]],
    ])],
    'baai-wa' => [$conjugation('Nối với {場合|ばあい}は', [
        ['Động từ', ['{遅|おく}れます', 'okuremasu', 'thể ます'], [['Thể thông thường + {場合|ばあい}は', '{遅|おく}れる {場合|ばあい}は', 'okureru baai wa', 'trường hợp đến muộn']]],
        ['Tính từ い', ['{悪|わる}いです', 'warui desu', 'lịch sự'], [['Bỏ です + {場合|ばあい}は', '{悪|わる}い {場合|ばあい}は', 'warui baai wa', 'trường hợp xấu']]],
        ['Tính từ な', ['{必要|ひつよう}です', 'hitsuyō desu', 'lịch sự'], [['Đổi です thành な + {場合|ばあい}は', '{必要|ひつよう}な {場合|ばあい}は', 'hitsuyō na baai wa', 'trường hợp cần']]],
        ['Danh từ', ['{火事|かじ}です', 'kaji desu', 'lịch sự'], [['Đổi です thành の + {場合|ばあい}は', '{火事|かじ}の {場合|ばあい}は', 'kaji no baai wa', 'trường hợp hỏa hoạn']]],
    ], ['Vế sau là cách xử lý. Hay gặp trong thông báo và hướng dẫn.'])],
    'ta-bakari-desu' => [$steps('Cảm giác "mới đây thôi"', ['さっき {昼|ひる}ごはんを {食|た}べた ばかりです。', 'sakki hiru-gohan o tabeta bakari desu.', 'Tôi vừa mới ăn trưa xong.'], [
        ['{昼|ひる}ごはんを {食|た}べた', 'hiru-gohan o tabeta', 'ăn trưa xong', 'action', 'Việc đã xong, ở thể た.'],
        ['{今|いま}', 'ima', 'bây giờ', 'time', 'Người nói thấy khoảng cách này rất ngắn.'],
    ], [[0, 1, 'chưa lâu', 'ばかり']], ['Dùng được cả khi đã vài tháng, miễn là mình thấy chưa lâu. V た ところです thì chỉ là vừa xong ngay lúc này.'])],
    'hazu-desu' => [$slots('Chắc chắn vì có căn cứ', [
        ['{根拠|こんきょ}', 'konkyo', 'Căn cứ', 'modifier', 'Điều mình biết.', '{昨日|きのう} {電話|でんわ}が ありましたから、', 'vì hôm qua có điện thoại'],
        ['{普通形|ふつうけい}', 'futsūkei', 'Kết luận', 'predicate', 'Tính từ な thêm な, danh từ thêm の.', '{来|く}る', 'sẽ đến'],
        ['はずです', 'hazu desu', 'chắc chắn là', 'auxiliary', 'Mình tự suy ra từ căn cứ. Không dùng cho ý định của chính mình.'],
    ], [[0, 1, 'suy ra'], [2, 1, 'tin chắc']])],
    'you-desu' => [$slots('Giác quan thấy gì, đoán ra gì', [
        ['{様子|ようす}', 'yōsu', 'Dấu hiệu', 'modifier', 'Điều mình thấy, nghe, ngửi được.', '{人|ひと}の {声|こえ}が しますね。', 'Có tiếng người nhỉ.'],
        ['{普通形|ふつうけい}', 'futsūkei', 'Điều đoán ra', 'predicate', 'Tính từ な thêm な, danh từ thêm の.', '{誰|だれ}か {来|き}た', 'có ai đến'],
        ['ようです', 'yō desu', 'hình như', 'auxiliary', 'Phán đoán của chính mình. Hay đi với どうも.'],
    ], [[0, 1, 'suy đoán'], [2, 1, 'không chắc hẳn']], ['そうです (bài 47) là nghe người khác nói, không phải tự đoán.'])],
    'ga-shimasu-sense' => [$words('Cảm nhận được bằng giác quan', 'Có mùi thơm bay ra từ nhà bếp.', [
        ['{台所|だいどころ}から', 'daidokoro kara', 'từ nhà bếp', 'place', 'Nơi phát ra.'],
        ['いい', 'ii', 'thơm, tốt', 'modifier', 'Tả mùi, tiếng hoặc vị.'],
        ['においが', 'nioi ga', 'mùi', 'subject', 'Cũng dùng với {声|こえ}, {音|おと}, {味|あじ}.'],
        ['します', 'shimasu', 'có (cảm nhận được)', 'predicate', 'Không phải "làm".'],
    ], [[1, 2, 'bổ nghĩa'], [2, 0, 'phát ra từ']])],
    'honorific-rareru' => [$conjugation('Kính ngữ giống hình bị động', [
        ['Nhóm I', ['{書|か}きます', 'kakimasu', 'thể ます'], [['Đuôi き → か, thêm れます', '{書|か}かれます', 'kakaremasu', 'kính trọng']]],
        ['Nhóm II', ['{出|で}かけます', 'dekakemasu', 'thể ます'], [['Bỏ ます, thêm られます', '{出|で}かけられます', 'dekakeraremasu', 'kính trọng']]],
        ['Nhóm III', ['{散歩|さんぽ}します', 'sanpo-shimasu', 'thể ます'], [['Đổi します thành されます', '{散歩|さんぽ}されます', 'sanpo-saremasu', 'kính trọng']]],
        ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ', '{来|こ}られます', 'koraremasu', 'kính trọng']]],
    ], ['Phân biệt với bị động: ở kính ngữ, người làm là chủ ngữ (は, が) chứ không đi với に.'])],
    'special-honorific' => [$conjugation('Động từ kính trọng đặc biệt', [
        ['Đi, đến, ở', ['{行|い}きます・{来|き}ます・います', 'ikimasu / kimasu / imasu', 'thường'], [['Nói về người trên', 'いらっしゃいます', 'irasshaimasu', 'kính trọng']]],
        ['Ăn, uống', ['{食|た}べます・{飲|の}みます', 'tabemasu / nomimasu', 'thường'], [['Nói về người trên', '{召|め}し{上|あ}がります', 'meshiagarimasu', 'kính trọng']]],
        ['Nói', ['{言|い}います', 'iimasu', 'thường'], [['Nói về người trên', 'おっしゃいます', 'osshaimasu', 'kính trọng']]],
        ['Xem', ['{見|み}ます', 'mimasu', 'thường'], [['Nói về người trên', 'ご{覧|らん}に なります', 'goran ni narimasu', 'kính trọng']]],
        ['Làm', ['します', 'shimasu', 'thường'], [['Nói về người trên', 'なさいます', 'nasaimasu', 'kính trọng']]],
        ['Cho tôi', ['くれます', 'kuremasu', 'thường'], [['Nói về người trên', 'くださいます', 'kudasaimasu', 'kính trọng']]],
    ], ['Không dùng cho bản thân.'])],
    'o-kudasai' => [$conjugation('Mời một cách kính trọng', [
        ['Động từ thuần Nhật', ['{入|はい}ります', 'hairimasu', 'thể ます'], [['Bỏ ます', '{入|はい}り', 'hairi', 'gốc động từ'], ['Thêm お ở trước, ください ở sau', 'お{入|はい}りください', 'o-hairi kudasai', 'xin mời vào']]],
        ['Danh từ gốc Hán + します', ['{注意|ちゅうい}します', 'chūi-shimasu', 'thể ます'], [['Thêm ご ở trước, đổi します thành ください', 'ご{注意|ちゅうい}ください', 'go-chūi kudasai', 'xin hãy chú ý']]],
    ], ['Không dùng với {見|み}ます, {来|き}ます: nói ご{覧|らん}ください, お{越|こ}しください.'])],
    'special-humble' => [$conjugation('Động từ khiêm nhường đặc biệt', [
        ['Đi, đến', ['{行|い}きます・{来|き}ます', 'ikimasu / kimasu', 'thường'], [['Nói về mình', '{参|まい}ります', 'mairimasu', 'khiêm nhường']]],
        ['Ở', ['います', 'imasu', 'thường'], [['Nói về mình', 'おります', 'orimasu', 'khiêm nhường']]],
        ['Ăn, uống, nhận', ['{食|た}べます・{飲|の}みます・もらいます', 'tabemasu / nomimasu / moraimasu', 'thường'], [['Nói về mình', 'いただきます', 'itadakimasu', 'khiêm nhường']]],
        ['Nói', ['{言|い}います', 'iimasu', 'thường'], [['Nói về mình', '{申|もう}します', 'mōshimasu', 'khiêm nhường']]],
        ['Xem', ['{見|み}ます', 'mimasu', 'thường'], [['Nói về mình', '{拝見|はいけん}します', 'haiken-shimasu', 'khiêm nhường']]],
        ['Làm', ['します', 'shimasu', 'thường'], [['Nói về mình', 'いたします', 'itashimasu', 'khiêm nhường']]],
    ], ['Dùng cho mình và người nhà, người công ty mình khi nói với người ngoài.'])],
    'gozaimasu' => [$conjugation('Dạng rất lịch sự của あります và です', [
        ['Có', ['N が あります', 'N ga arimasu', 'thường'], [['Nói với khách', 'N が ございます', 'N ga gozaimasu', 'rất lịch sự']]],
        ['Ở', ['{二階|にかい}に あります', 'nikai ni arimasu', 'thường'], [['Nói với khách', '{二階|にかい}に ございます', 'nikai ni gozaimasu', 'rất lịch sự']]],
        ['Là', ['N です', 'N desu', 'thường'], [['Nói với khách', 'N で ございます', 'N de gozaimasu', 'rất lịch sự']]],
    ], ['Nhân viên cửa hàng, khách sạn hay dùng. Nói về người thì dùng でいらっしゃいます hoặc おります.'])],
];
