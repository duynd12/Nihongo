<?php

/*
| Diagrams of the N5 grammar points: 'grammar-slug' => [diagram, …], loaded by N5DiagramSeeder.
| How to write them: see ../diagram-helpers.php. The five points taught with the demo content
| (です, V1てから V2, Vて あげます・くれます・もらいます) have theirs in DemoDiagramSeeder.
*/

[$conjugation, , , , $flow, $words, $slots, $steps] = require __DIR__.'/../diagram-helpers.php';

return [
    // Bài 1
    'n1-wa-n2-ja-arimasen' => [$words('Phủ định nằm ở cuối câu', 'Tôi không phải là giáo viên.', [
        ['{私|わたし}は', 'watashi wa', 'tôi', 'topic', 'Chủ đề của câu, đi với は.'],
        ['{先生|せんせい}', 'sensei', 'giáo viên', 'predicate', 'Điều bị phủ định.'],
        ['じゃ ありません', 'ja arimasen', 'không phải là', 'copula', 'Thay cho です. Trang trọng hơn: では ありません.'],
    ], [[2, 1, 'phủ định']])],
    'n1-wa-n2-desu-ka' => [$slots('Thêm か là thành câu hỏi', [
        ['N1 は', 'N1 wa', 'Chủ đề', 'topic', 'Người hoặc vật được hỏi. Có thể lược bỏ.', 'ミンさんは', 'anh Minh'],
        ['N2', 'N2', 'Điều muốn xác nhận', 'predicate', 'Muốn hỏi "ai, cái gì" thì đặt từ để hỏi vào đây.', '{学生|がくせい}', 'sinh viên'],
        ['です', 'desu', 'là', 'copula', 'Giữ nguyên như câu khẳng định.'],
        ['か', 'ka', 'phải không?', 'particle', 'Biến câu thành câu hỏi. Lên giọng ở か.'],
    ], [[3, 2, 'hỏi cả câu']], ['Trật tự từ không đổi. Trả lời bằng はい hoặc いいえ.'])],
    'n-mo' => [$words('も thay chỗ は', 'Anh Minh cũng là người Việt Nam.', [
        ['ミンさん', 'Min-san', 'anh Minh', 'topic', 'Người giống với người vừa nói trước đó.'],
        ['も', 'mo', 'cũng', 'particle', 'Đứng đúng chỗ của は. Không dùng は và も cùng lúc.'],
        ['ベトナム{人|じん}です', 'Betonamu-jin desu', 'là người Việt Nam', 'predicate', 'Thông tin giống câu trước.'],
    ], [[1, 0, 'thêm vào nhóm']])],
    'n1-no-n2' => [$words('Từ bổ nghĩa đứng trước', 'Anh Rin là sinh viên của đại học Sakura.', [
        ['リンさんは', 'Rin-san wa', 'anh Rin', 'topic', 'Chủ đề của câu.'],
        ['さくら{大学|だいがく}', 'Sakura-daigaku', 'đại học Sakura', 'modifier', 'Bổ nghĩa cho danh từ phía sau.'],
        ['の', 'no', 'của', 'particle', 'Nối hai danh từ. Thứ tự ngược với tiếng Việt.'],
        ['{学生|がくせい}です', 'gakusei desu', 'là sinh viên', 'predicate', 'Danh từ chính luôn đứng sau の.'],
    ], [[1, 3, 'bổ nghĩa']])],

    // Bài 2
    'kore-sore-are' => [$slots('Chọn theo khoảng cách', [
        ['これ', 'kore', 'cái này', 'topic', 'Vật ở gần người nói.'],
        ['それ', 'sore', 'cái đó', 'topic', 'Vật ở gần người nghe.'],
        ['あれ', 'are', 'cái kia', 'topic', 'Vật ở xa cả hai người.'],
        ['は N です', 'wa N desu', 'là N', 'predicate', 'Giống nhau cho cả ba từ.', 'これは {辞書|じしょ}です。', 'Đây là từ điển.'],
    ], [[0, 1, 'sang phía người nghe'], [1, 2, 'xa cả hai']], ['Câu hỏi dùng どれ (cái nào). Không dùng これ cho người.'])],
    'kono-sono-ano-n' => [$words('この luôn cần danh từ phía sau', 'Quyển sách này là của tôi.', [
        ['この', 'kono', 'này', 'modifier', 'Chỉ vật gần người nói. Không đứng một mình.'],
        ['{本|ほん}は', 'hon wa', 'quyển sách', 'topic', 'Danh từ bắt buộc phải có ngay sau この.'],
        ['{私|わたし}のです', 'watashi no desu', 'là của tôi', 'predicate', 'の ở đây thay cho cả cụm "sách của tôi".'],
    ], [[0, 1, 'chỉ rõ cái nào']])],
    's1-ka-s2-ka' => [$slots('Hỏi lựa chọn', [
        ['N は', 'N wa', 'Chủ đề', 'topic', 'Chỉ cần nói một lần.', 'それは', 'cái đó'],
        ['S1 か、', 'S1 ka', 'Lựa chọn thứ nhất', 'predicate', 'Kết thúc bằng か.', 'ボールペンですか、', 'là bút bi'],
        ['S2 か', 'S2 ka', 'Lựa chọn thứ hai', 'predicate', 'Cũng kết thúc bằng か.', 'シャープペンシルですか。', 'hay là bút chì kim?'],
    ], [[1, 2, 'hay là']], ['Không trả lời はい hoặc いいえ. Hãy nói thẳng lựa chọn đúng.'])],
    'n-no-pronoun' => [$words('の thay cho danh từ đã biết', 'Cái cặp này là của tôi.', [
        ['この かばんは', 'kono kaban wa', 'cái cặp này', 'topic', 'Vật đang nói đến.'],
        ['{私|わたし}', 'watashi', 'tôi', 'modifier', 'Chủ của đồ vật.'],
        ['の', 'no', 'cái của', 'particle', 'Thay cho {私|わたし}の かばん, khỏi lặp lại かばん.'],
        ['です', 'desu', 'là', 'copula', 'Kết thúc câu.'],
    ], [[2, 0, 'thay cho']])],

    // Bài 3
    'koko-soko-asoko' => [$slots('Ba nơi, ba khoảng cách', [
        ['ここ', 'koko', 'chỗ này', 'place', 'Nơi người nói đang đứng.'],
        ['そこ', 'soko', 'chỗ đó', 'place', 'Nơi người nghe đang đứng.'],
        ['あそこ', 'asoko', 'chỗ kia', 'place', 'Nơi xa cả hai người.'],
        ['は N です', 'wa N desu', 'là N', 'predicate', 'Nói đó là nơi nào.', 'ここは {教室|きょうしつ}です。', 'Đây là lớp học.'],
    ], [[0, 1, 'sang phía người nghe'], [1, 2, 'xa cả hai']], ['Lịch sự hơn: こちら, そちら, あちら.'])],
    'n-wa-basho-desu' => [$words('Hỏi vị trí đơn giản nhất', 'Nhà vệ sinh ở đằng kia.', [
        ['トイレは', 'toire wa', 'nhà vệ sinh', 'topic', 'Nơi hoặc vật cần tìm.'],
        ['あそこ', 'asoko', 'đằng kia', 'place', 'Nơi chốn. Khi hỏi, thay bằng どこ.'],
        ['です', 'desu', 'ở', 'copula', 'Ở đây dịch là "ở", không phải "là".'],
    ], [[1, 0, 'vị trí của']])],
    'n-wa-ikura-desu-ka' => [$words('Hỏi giá', 'Cái đồng hồ này giá 3000 yên.', [
        ['この {時計|とけい}は', 'kono tokei wa', 'cái đồng hồ này', 'topic', 'Món hàng muốn biết giá.'],
        ['{三千円|さんぜんえん}', 'sanzen-en', '3000 yên', 'predicate', 'Giá tiền. Khi hỏi, thay bằng いくら.'],
        ['です', 'desu', 'là', 'copula', 'Câu hỏi: いくらですか.'],
    ], [[1, 0, 'giá của']])],

    // Bài 4
    'ima-nanji-desu-ka' => [$slots('Đọc giờ từ lớn đến nhỏ', [
        ['{今|いま}', 'ima', 'bây giờ', 'time', 'Không cần trợ từ.'],
        ['～{時|じ}', '-ji', 'giờ', 'time', 'Số + {時|じ}. Chú ý: {四時|よじ}, {七時|しちじ}, {九時|くじ}.', '{九時|くじ}', '9 giờ'],
        ['～{分|ふん}', '-fun / -pun', 'phút', 'time', 'Đọc là ふん hoặc ぷん tùy số. Nửa giờ là {半|はん}.', '{十分|じゅっぷん}', '10 phút'],
        ['です', 'desu', 'là', 'copula', 'Kết thúc câu. Hỏi: {何時|なんじ}ですか.'],
    ], [[1, 2, 'rồi đến']])],
    'v-masu-tenses' => [$conjugation('Bốn đuôi của thể ます', [
        ['Bây giờ, thói quen, tương lai', ['{起|お}きます', 'okimasu', 'khẳng định'], [['Đổi ます thành ません', '{起|お}きません', 'okimasen', 'phủ định']]],
        ['Đã qua', ['{起|お}きました', 'okimashita', 'khẳng định'], [['Đổi ました thành ませんでした', '{起|お}きませんでした', 'okimasen deshita', 'phủ định']]],
    ], ['Chỉ đuôi câu thay đổi, không phụ thuộc vào "tôi", "bạn" hay "họ".'])],
    'n-toki-ni-v' => [$words('に đánh dấu thời điểm', 'Tối nào tôi cũng ngủ lúc 11 giờ.', [
        ['{毎晩|まいばん}', 'maiban', 'mỗi tối', 'time', 'Từ không có con số thì không thêm に.'],
        ['{十一時|じゅういちじ}', 'jūichi-ji', '11 giờ', 'time', 'Thời điểm có con số.'],
        ['に', 'ni', 'vào lúc', 'particle', 'Đi sau giờ, ngày, tháng có số.'],
        ['{寝|ね}ます', 'nemasu', 'ngủ', 'predicate', 'Việc xảy ra đúng lúc đó.'],
    ], [[2, 1, 'đánh dấu'], [1, 3, 'thời điểm của']])],
    'n1-kara-n2-made' => [$steps('Điểm đầu và điểm cuối', ['{九時|くじ}から {五時|ごじ}まで {働|はたら}きます。', 'ku-ji kara go-ji made hatarakimasu.', 'Tôi làm việc từ 9 giờ đến 5 giờ.'], [
        ['{九時|くじ}から', 'ku-ji kara', 'từ 9 giờ', 'time', 'から đánh dấu điểm bắt đầu.'],
        ['{働|はたら}きます', 'hatarakimasu', 'làm việc', 'action', 'Việc kéo dài trong cả khoảng đó.'],
        ['{五時|ごじ}まで', 'go-ji made', 'đến 5 giờ', 'time', 'まで đánh dấu điểm kết thúc.'],
    ], [[0, 1, 'bắt đầu'], [1, 2, 'kết thúc']], ['Dùng được cho cả nơi chốn: {東京|とうきょう}から {大阪|おおさか}まで. Có thể chỉ dùng một trong hai.'])],
    'n1-to-n2' => [$words('と nối danh từ', 'Ngày nghỉ là thứ bảy và chủ nhật.', [
        ['{休|やす}みは', 'yasumi wa', 'ngày nghỉ', 'topic', 'Chủ đề.'],
        ['{土曜日|どようび}', 'doyōbi', 'thứ bảy', 'predicate', 'Danh từ thứ nhất.'],
        ['と', 'to', 'và', 'particle', 'Chỉ nối danh từ. Không nối động từ hay hai câu.'],
        ['{日曜日|にちようび}です', 'nichiyōbi desu', 'là chủ nhật', 'predicate', 'Danh từ thứ hai.'],
    ], [[2, 1, 'nối'], [2, 3, 'nối']])],

    // Bài 5
    'n-basho-e-ikimasu' => [$words('へ chỉ hướng đi', 'Ngày mai tôi đi Kyoto.', [
        ['{明日|あした}', 'ashita', 'ngày mai', 'time', 'Không cần に.'],
        ['{京都|きょうと}', 'Kyōto', 'Kyoto', 'place', 'Nơi đến.'],
        ['へ', 'e', 'đến', 'particle', 'Viết へ nhưng đọc là "e". Có thể thay bằng に.'],
        ['{行|い}きます', 'ikimasu', 'đi', 'predicate', '{行|い}きます: đi. {来|き}ます: đến đây. {帰|かえ}ります: về.'],
    ], [[3, 1, 'hướng tới']])],
    'doko-e-mo-ikimasen' => [$slots('Từ để hỏi + も + phủ định', [
        ['どこ', 'doko', 'đâu', 'place', 'Từ để hỏi. Cũng dùng được: {何|なに}, だれ.'],
        ['（へ）も', '(e) mo', 'cũng', 'particle', 'Biến "đâu" thành "bất cứ đâu". へ có thể bỏ.'],
        ['V ません', 'V-masen', 'không V', 'predicate', 'Bắt buộc ở thể phủ định.', 'どこも {行|い}きませんでした。', 'Tôi không đi đâu cả.'],
    ], [[1, 0, 'bao gồm tất cả'], [2, 1, 'phủ định hết']], ['{何|なに}も {食|た}べません: không ăn gì cả. だれも {来|き}ません: không ai đến.'])],
    'n-norimono-de-ikimasu' => [$words('で chỉ phương tiện', 'Tôi đến công ty bằng tàu điện.', [
        ['{電車|でんしゃ}', 'densha', 'tàu điện', 'modifier', 'Phương tiện đi lại.'],
        ['で', 'de', 'bằng', 'particle', 'Đánh dấu phương tiện. Đi bộ thì nói {歩|ある}いて, không có で.'],
        ['{会社|かいしゃ}へ', 'kaisha e', 'đến công ty', 'place', 'Nơi đến.'],
        ['{行|い}きます', 'ikimasu', 'đi', 'predicate', 'Động từ di chuyển.'],
    ], [[0, 3, 'cách đi'], [3, 2, 'hướng tới']])],
    'n-hito-to-v' => [$words('と chỉ người đi cùng', 'Tôi đã đến Nhật cùng gia đình.', [
        ['{家族|かぞく}', 'kazoku', 'gia đình', 'modifier', 'Người cùng làm.'],
        ['と', 'to', 'cùng với', 'particle', 'Sau người: "cùng với". Một mình là {一人|ひとり}で.'],
        ['{日本|にほん}へ', 'Nihon e', 'đến Nhật', 'place', 'Nơi đến.'],
        ['{来|き}ました', 'kimashita', 'đã đến', 'predicate', 'Việc làm cùng nhau.'],
    ], [[0, 3, 'cùng làm']])],
    'itsu-nangatsu-nannichi' => [$slots('Ngày tháng từ lớn đến nhỏ', [
        ['いつ', 'itsu', 'khi nào', 'time', 'Từ để hỏi chung, không đi với に.'],
        ['～{月|がつ}', '-gatsu', 'tháng', 'time', 'Chú ý: {四月|しがつ}, {七月|しちがつ}, {九月|くがつ}.', '{三月|さんがつ}', 'tháng ba'],
        ['～{日|にち}', '-nichi / -ka', 'ngày', 'time', 'Ngày 1 đến 10, 14, 20, 24 có cách đọc riêng.', '{二十日|はつか}', 'ngày 20'],
        ['に', 'ni', 'vào', 'particle', 'Ngày tháng có con số thì thêm に trước động từ.'],
    ], [[0, 1, 'trả lời bằng'], [1, 2, 'rồi đến'], [3, 2, 'đánh dấu']])],

    // Bài 6
    'n-o-v' => [$words('を đánh dấu thứ bị tác động', 'Sáng nào tôi cũng ăn bánh mì.', [
        ['{毎朝|まいあさ}', 'maiasa', 'mỗi sáng', 'time', 'Thời gian, không cần に.'],
        ['パン', 'pan', 'bánh mì', 'object', 'Thứ được ăn.'],
        ['を', 'o', '(tân ngữ)', 'particle', 'Viết を, đọc là "o".'],
        ['{食|た}べます', 'tabemasu', 'ăn', 'predicate', 'Hành động đứng cuối câu.'],
    ], [[3, 1, 'tác động lên']])],
    'n-basho-de-v' => [$words('で chỉ nơi diễn ra hành động', 'Tôi mua báo ở nhà ga.', [
        ['{駅|えき}', 'eki', 'nhà ga', 'place', 'Nơi việc mua diễn ra.'],
        ['で', 'de', 'ở, tại', 'particle', 'Dùng khi ở đó có hành động.'],
        ['{新聞|しんぶん}を', 'shinbun o', 'báo', 'object', 'Thứ được mua.'],
        ['{買|か}います', 'kaimasu', 'mua', 'predicate', 'Hành động.'],
    ], [[3, 0, 'diễn ra ở'], [3, 2, 'tác động lên']])],
    'v-masen-ka' => [$slots('Lời rủ lịch sự', [
        ['{一緒|いっしょ}に', 'issho ni', 'cùng nhau', 'modifier', 'Hay đi kèm khi rủ.'],
        ['N へ／を', 'N e / o', 'Đi đâu, làm gì', 'object', 'Nội dung rủ.', '{京都|きょうと}へ', 'đến Kyoto'],
        ['V ませんか', 'V-masen ka', 'anh có V cùng không?', 'predicate', 'Hình thức phủ định nhưng nghĩa là mời, để người nghe dễ từ chối.', '{行|い}きませんか', 'đi cùng không?'],
    ], [[0, 2, 'làm rõ ý rủ']], ['Nhận lời: ええ、いいですね. Từ chối khéo: すみません、ちょっと…'])],
    'v-mashou' => [$conjugation('Từ thể ます đến ましょう', [
        ['Mọi động từ', ['{行|い}きます', 'ikimasu', 'thể ます'], [['Đổi ます thành ましょう', '{行|い}きましょう', 'ikimashō', 'cùng đi nào']]],
        ['Mọi động từ', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Đổi ます thành ましょう', '{食|た}べましょう', 'tabemashō', 'cùng ăn nào']]],
    ], ['Mạnh hơn ませんか: dùng khi người kia gần như đã đồng ý, hoặc để đáp lại lời rủ.'])],

    // Bài 7
    'n-dougu-de-v' => [$words('で chỉ công cụ', 'Tôi ăn bằng đũa.', [
        ['はし', 'hashi', 'đũa', 'modifier', 'Dụng cụ, cách làm hoặc ngôn ngữ.'],
        ['で', 'de', 'bằng', 'particle', 'Cùng chữ với で chỉ nơi chốn; phân biệt nhờ danh từ phía trước.'],
        ['{食|た}べます', 'tabemasu', 'ăn', 'predicate', 'Hành động dùng công cụ đó.'],
    ], [[0, 2, 'dùng để']])],
    'go-de-nan-desu-ka' => [$slots('Hỏi từ này nói thế nào', [
        ['「Từ」は', null, 'Từ muốn hỏi', 'topic', 'Đặt trong 「 」.', '「Thank you」は', 'từ "Thank you"'],
        ['～{語|ご}で', '-go de', 'bằng tiếng …', 'modifier', 'で chỉ ngôn ngữ dùng để nói.', '{日本語|にほんご}で', 'bằng tiếng Nhật'],
        ['{何|なん}ですか', 'nan desu ka', 'là gì?', 'predicate', 'Đọc là なん trước です.', '「ありがとう」です。', 'Là "arigatō".'],
    ], [[1, 2, 'nói bằng']])],
    'n-ni-agemasu' => [$flow('Món quà đi ra khỏi tôi', 'Mũi tên là hướng đi của món quà.', ['わたしは {木村|きむら}さんに {花|はな}を あげました。', 'watashi wa Kimura-san ni hana o agemashita.', 'Tôi đã tặng hoa cho chị Kimura.'],
        ['watashi', 'わたし', 'watashi', 'Tôi: người tặng', 'actor', 'Người cho là chủ ngữ, đi với は.', 'は'],
        ['kimura', '{木村|きむら}さん', 'Kimura-san', 'Chị Kimura: người nhận', 'receiver', 'Người nhận đi với に.', 'に'],
        ['ageru', 'あげました', 'agemashita', 'đã tặng', 'action', 'Không dùng khi người nhận là tôi.'],
        ['hana', '{花|はな}', 'hana', 'hoa', 'object', 'Món quà đi với を.', 'を'],
        ['Món quà đi sang người khác', 'あげます'], 'actor', 'Câu nhìn từ phía người cho.')],
    'n-ni-moraimasu' => [$flow('Món quà đi về phía tôi', 'Mũi tên là hướng đi của món quà.', ['わたしは {父|ちち}に {時計|とけい}を もらいました。', 'watashi wa chichi ni tokei o moraimashita.', 'Tôi được bố tặng đồng hồ.'],
        ['chichi', '{父|ちち}', 'chichi', 'Bố: người tặng', 'actor', 'Người cho đi với に. Có thể thay bằng から.', 'に'],
        ['watashi', 'わたし', 'watashi', 'Tôi: người nhận', 'receiver', 'Người nhận là chủ ngữ, đi với は.', 'は'],
        ['morau', 'もらいました', 'moraimashita', 'đã nhận', 'action', 'Nhìn từ phía người nhận.'],
        ['tokei', '{時計|とけい}', 'tokei', 'đồng hồ', 'object', 'Món quà đi với を.', 'を'],
        ['Tôi nhận được', 'もらいます'], 'receiver', 'Câu nhìn từ phía người nhận. に ở đây là "từ", không phải "cho".')],
    'mou-v-mashita' => [$steps('Đã xong tính đến bây giờ', ['もう {昼|ひる}ご{飯|はん}を {食|た}べました。', 'mō hiru-gohan o tabemashita.', 'Tôi đã ăn trưa rồi.'], [
        ['{昼|ひる}ご{飯|はん}を {食|た}べました', 'hiru-gohan o tabemashita', 'ăn trưa', 'action', 'Việc đã hoàn thành trước lúc nói.'],
        ['{今|いま}', 'ima', 'bây giờ', 'time', 'Lúc nói, việc đó đã xong.'],
    ], [[0, 1, 'xong trước lúc nói', 'もう']], ['Chưa làm thì trả lời: いいえ、まだです.'])],

    // Bài 8
    'n-wa-adj-desu' => [$conjugation('Hai loại tính từ trước です', [
        ['Tính từ い', ['おもしろい', 'omoshiroi', 'từ điển'], [['Giữ い, thêm です', 'おもしろいです', 'omoshiroi desu', 'thú vị']]],
        ['Tính từ な', ['{親切|しんせつ}な', 'shinsetsu na', 'từ điển'], [['Bỏ な, thêm です', '{親切|しんせつ}です', 'shinsetsu desu', 'tốt bụng']]],
    ], ['きれい và {有名|ゆうめい} kết thúc bằng い nhưng là tính từ な.'])],
    'adj-negative' => [$conjugation('Phủ định của tính từ', [
        ['Tính từ い', ['{高|たか}いです', 'takai desu', 'khẳng định'], [['Đổi い thành くない', '{高|たか}くないです', 'takaku nai desu', 'phủ định']]],
        ['Tính từ な', ['{便利|べんり}です', 'benri desu', 'khẳng định'], [['Đổi です thành じゃ ありません', '{便利|べんり}じゃ ありません', 'benri ja arimasen', 'phủ định']]],
        ['Ngoại lệ いい', ['いいです', 'ii desu', 'khẳng định'], [['いい đổi thành よくない', 'よくないです', 'yoku nai desu', 'phủ định']]],
    ])],
    'adj-n' => [$conjugation('Tính từ đứng trước danh từ', [
        ['Tính từ い', ['{高|たか}い', 'takai', 'tính từ'], [['Ghép thẳng với danh từ', '{高|たか}い {山|やま}', 'takai yama', 'núi cao']]],
        ['Tính từ な', ['{静|しず}か', 'shizuka', 'tính từ'], [['Thêm な rồi đến danh từ', '{静|しず}かな {町|まち}', 'shizuka na machi', 'thành phố yên tĩnh']]],
    ], ['Không thêm の giữa tính từ và danh từ.'])],
    'totemo-amari' => [$slots('Mức độ quyết định đuôi câu', [
        ['とても', 'totemo', 'rất', 'modifier', 'Đi với câu khẳng định.', 'とても {暑|あつ}いです', 'rất nóng'],
        ['A です', 'A desu', 'khẳng định', 'predicate', 'Tính từ ở dạng khẳng định.'],
        ['あまり', 'amari', 'không … lắm', 'modifier', 'Bắt buộc đi với câu phủ định.', 'あまり {暑|あつ}くないです', 'không nóng lắm'],
        ['A くないです', 'A-ku nai desu', 'phủ định', 'predicate', 'Tính từ な: A じゃ ありません.'],
    ], [[0, 1, 'đi với'], [2, 3, 'đi với']])],
    'n-wa-dou-desu-ka' => [$words('Hỏi cảm nhận', 'Cuộc sống ở Nhật thế nào?', [
        ['{日本|にほん}の', 'Nihon no', 'của Nhật', 'modifier', 'Bổ nghĩa cho "cuộc sống".'],
        ['{生活|せいかつ}は', 'seikatsu wa', 'cuộc sống', 'topic', 'Điều muốn hỏi ý kiến.'],
        ['どう', 'dō', 'thế nào', 'predicate', 'Câu trả lời là tính từ: {楽|たの}しいです.'],
        ['ですか', 'desu ka', '(câu hỏi)', 'copula', 'Lịch sự hơn: いかがですか.'],
    ], [[0, 1, 'bổ nghĩa'], [2, 1, 'hỏi về']])],
    'donna-n' => [$words('どんな luôn đi với danh từ', 'Hà Nội là thành phố như thế nào?', [
        ['ハノイは', 'Hanoi wa', 'Hà Nội', 'topic', 'Điều muốn biết thêm.'],
        ['どんな', 'donna', 'như thế nào', 'modifier', 'Hỏi tính chất. Khác どう ở chỗ phải có danh từ phía sau.'],
        ['{町|まち}', 'machi', 'thành phố', 'predicate', 'Trả lời: tính từ + {町|まち}です.'],
        ['ですか', 'desu ka', '(câu hỏi)', 'copula', 'Kết thúc câu hỏi.'],
    ], [[1, 2, 'hỏi tính chất của']])],
    's1-ga-s2' => [$words('が nối hai ý trái nhau', 'Quán này ngon nhưng đắt.', [
        ['この {店|みせ}は', 'kono mise wa', 'quán này', 'topic', 'Chủ đề chung của hai vế.'],
        ['おいしいです', 'oishii desu', 'ngon', 'predicate', 'Ý thứ nhất, thường là điểm tốt.'],
        ['が、', 'ga', 'nhưng', 'particle', 'Đứng cuối vế đầu, nghỉ hơi sau が.'],
        ['{高|たか}いです', 'takai desu', 'đắt', 'predicate', 'Ý trái với vế đầu, là điều muốn nhấn.'],
    ], [[3, 1, 'trái với']])],

    // Bài 9
    'n-ga-suki-desu' => [$words('Thứ được thích đi với が', 'Tôi thích âm nhạc.', [
        ['わたしは', 'watashi wa', 'tôi', 'topic', 'Người có cảm giác đó.'],
        ['{音楽|おんがく}', 'ongaku', 'âm nhạc', 'object', 'Thứ được thích.'],
        ['が', 'ga', '(đối tượng)', 'particle', 'Vì {好|す}き là tính từ な nên không dùng を.'],
        ['{好|す}きです', 'suki desu', 'thích', 'predicate', 'Giống vậy: {嫌|きら}い, {上手|じょうず}, {下手|へた}.'],
    ], [[3, 1, 'hướng tới']])],
    'n-ga-wakarimasu' => [$words('わかります đi với が', 'Anh Minh hiểu tiếng Nhật.', [
        ['ミンさんは', 'Min-san wa', 'anh Minh', 'topic', 'Người hiểu.'],
        ['{日本語|にほんご}', 'Nihongo', 'tiếng Nhật', 'object', 'Thứ được hiểu.'],
        ['が', 'ga', '(đối tượng)', 'particle', 'Không dùng を với わかります.'],
        ['わかります', 'wakarimasu', 'hiểu', 'predicate', 'Nghĩa gốc: "trở nên rõ ràng".'],
    ], [[3, 1, 'hướng tới']])],
    'n-ga-arimasu-have' => [$words('Nói "tôi có"', 'Ngày mai tôi có hẹn với bạn.', [
        ['{明日|あした}', 'ashita', 'ngày mai', 'time', 'Thời gian.'],
        ['{友達|ともだち}と', 'tomodachi to', 'với bạn', 'modifier', 'Người cùng hẹn.'],
        ['{約束|やくそく}が', 'yakusoku ga', 'cuộc hẹn', 'object', 'Thứ mình có, đi với が.'],
        ['あります', 'arimasu', 'có', 'predicate', 'Dùng cho đồ vật, thời gian, việc bận.'],
    ], [[3, 2, 'sở hữu']])],
    'yoku-daitai-zenzen' => [$slots('Thang mức độ, từ nhiều đến không', [
        ['よく', 'yoku', 'rõ, nhiều', 'modifier', 'Đi với khẳng định.', 'よく わかります', 'hiểu rõ'],
        ['だいたい', 'daitai', 'đại khái', 'modifier', 'Đi với khẳng định.', 'だいたい わかります', 'hiểu đại khái'],
        ['{少|すこ}し', 'sukoshi', 'một chút', 'modifier', 'Đi với khẳng định.', '{少|すこ}し わかります', 'hiểu một chút'],
        ['あまり', 'amari', 'không … lắm', 'modifier', 'Đi với phủ định.', 'あまり わかりません', 'không hiểu lắm'],
        ['{全然|ぜんぜん}', 'zenzen', 'hoàn toàn không', 'modifier', 'Đi với phủ định.', '{全然|ぜんぜん} わかりません', 'không hiểu gì'],
    ], [[0, 1, 'ít hơn'], [1, 2, 'ít hơn'], [2, 3, 'chuyển sang phủ định'], [3, 4, 'không còn gì']])],
    's1-kara-s2' => [$steps('Lý do nói trước, kết quả nói sau', ['{時間|じかん}が ありませんから、タクシーで {行|い}きます。', 'jikan ga arimasen kara, takushī de ikimasu.', 'Vì không có thời gian nên tôi đi taxi.'], [
        ['{時間|じかん}が ありません', 'jikan ga arimasen', 'không có thời gian', 'modifier', 'Lý do. から đứng ngay sau.'],
        ['タクシーで {行|い}きます', 'takushī de ikimasu', 'đi taxi', 'predicate', 'Kết quả hoặc quyết định.'],
    ], [[0, 1, 'vì vậy', 'から']], ['から đứng sau lý do, khác "vì" của tiếng Việt đứng trước.'])],
    'doushite-desu-ka' => [$slots('Hỏi và trả lời lý do', [
        ['どうして', 'dōshite', 'tại sao', 'modifier', 'Đứng đầu câu hỏi.'],
        ['S か', 'S ka', 'Điều thắc mắc', 'predicate', 'Câu hỏi bình thường.', '{食|た}べませんか。', 'anh không ăn?'],
        ['S から', 'S kara', 'vì …', 'predicate', 'Câu trả lời kết thúc bằng から.', '{時間|じかん}が ありませんから。', 'Vì không có thời gian.'],
    ], [[0, 1, 'hỏi lý do của'], [2, 1, 'trả lời']])],

    // Bài 10
    'n-ga-arimasu-imasu' => [$slots('Có sự sống hay không?', [
        ['N が', 'N ga', 'Thứ tồn tại', 'subject', 'Thông tin mới nên đi với が.'],
        ['あります', 'arimasu', 'có (đồ vật)', 'predicate', 'Đồ vật, cây cối, nơi chốn, sự việc.', 'コンビニが あります。', 'Có cửa hàng tiện lợi.'],
        ['います', 'imasu', 'có (người, con vật)', 'predicate', 'Người và động vật tự cử động.', '{猫|ねこ}が います。', 'Có con mèo.'],
    ], [[0, 1, 'không tự cử động'], [0, 2, 'tự cử động']])],
    'n-basho-ni-n-ga' => [$words('Ở đó có gì?', 'Trong công viên có trẻ con.', [
        ['{公園|こうえん}', 'kōen', 'công viên', 'place', 'Nơi chốn nói trước.'],
        ['に', 'ni', 'ở', 'particle', 'Đánh dấu nơi tồn tại. Không dùng で.'],
        ['{子|こ}どもが', 'kodomo ga', 'trẻ con', 'subject', 'Người hoặc vật ở đó, thông tin mới.'],
        ['います', 'imasu', 'có', 'predicate', 'Trẻ con là người nên dùng います.'],
    ], [[2, 0, 'tồn tại ở']])],
    'n-wa-basho-ni' => [$words('Cái đó ở đâu?', 'Anh Minh ở nhà ăn.', [
        ['ミンさんは', 'Min-san wa', 'anh Minh', 'topic', 'Người hoặc vật đã biết, đi với は.'],
        ['{食堂|しょくどう}', 'shokudō', 'nhà ăn', 'place', 'Vị trí. Khi hỏi thay bằng どこ.'],
        ['に', 'ni', 'ở', 'particle', 'Đánh dấu nơi tồn tại.'],
        ['います', 'imasu', 'ở', 'predicate', 'Người: います. Đồ vật: あります.'],
    ], [[0, 1, 'đang ở']])],
    'n-no-ue' => [$words('Vị trí so với một vật', 'Trên bàn có quyển sách.', [
        ['{机|つくえ}の', 'tsukue no', 'của cái bàn', 'modifier', 'Vật làm mốc, nối bằng の.'],
        ['{上|うえ}に', 'ue ni', 'ở phía trên', 'place', 'Từ chỉ vị trí đứng sau vật mốc: {下|した}, {前|まえ}, {後|うし}ろ, {中|なか}, {隣|となり}.'],
        ['{本|ほん}が', 'hon ga', 'quyển sách', 'subject', 'Vật ở đó.'],
        ['あります', 'arimasu', 'có', 'predicate', 'Đồ vật nên dùng あります.'],
    ], [[0, 1, 'làm mốc cho'], [2, 1, 'nằm ở']])],
    'n1-ya-n2' => [$words('Kể vài thứ tiêu biểu', 'Trong hộp có thư, ảnh và những thứ khác.', [
        ['{箱|はこ}の {中|なか}に', 'hako no naka ni', 'trong hộp', 'place', 'Nơi chứa.'],
        ['{手紙|てがみ}', 'tegami', 'thư', 'subject', 'Ví dụ thứ nhất.'],
        ['や', 'ya', 'và (ví dụ)', 'particle', 'Ngầm hiểu còn thứ khác. と thì kể đủ hết.'],
        ['{写真|しゃしん}などが', 'shashin nado ga', 'ảnh và những thứ khác', 'subject', 'など nhấn rằng vẫn còn nữa, có thể bỏ.'],
        ['あります', 'arimasu', 'có', 'predicate', 'Động từ tồn tại.'],
    ], [[2, 1, 'kể tiêu biểu'], [2, 3, 'kể tiêu biểu']])],

    // Bài 11
    'josuushi' => [$slots('Đếm gì, dùng đuôi ấy', [
        ['～つ', '-tsu', 'cái (đồ vật chung)', 'modifier', 'ひとつ, ふたつ… đến とお (10).', 'りんごを {二|ふた}つ', 'hai quả táo'],
        ['～{人|にん}', '-nin', 'người', 'modifier', 'Ngoại lệ: {一人|ひとり}, {二人|ふたり}.', '{学生|がくせい}が {三人|さんにん}', 'ba sinh viên'],
        ['～{台|だい}', '-dai', 'chiếc (máy, xe)', 'modifier', 'Máy móc, xe cộ.', '{車|くるま}が {一台|いちだい}', 'một chiếc ô tô'],
        ['～{枚|まい}', '-mai', 'tờ, tấm', 'modifier', 'Vật mỏng, phẳng: giấy, áo, đĩa.', '{切手|きって}を {五枚|ごまい}', 'năm con tem'],
        ['～{回|かい}', '-kai', 'lần', 'modifier', 'Số lần làm.', '{一回|いっかい}', 'một lần'],
    ], [], ['Hỏi bằng いくつ, {何人|なんにん}, {何台|なんだい}, {何枚|なんまい}, {何回|なんかい}.'])],
    'suuryou-v' => [$words('Số lượng đứng ngay trước động từ', 'Tôi đã mua năm quả quýt.', [
        ['みかんを', 'mikan o', 'quýt', 'object', 'Danh từ và trợ từ đi trước.'],
        ['{五|いつ}つ', 'itsutsu', 'năm quả', 'modifier', 'Số lượng không có trợ từ phía sau.'],
        ['{買|か}いました', 'kaimashita', 'đã mua', 'predicate', 'Hành động.'],
    ], [[1, 0, 'đếm']])],
    'kikan-v' => [$words('Khoảng thời gian không cần に', 'Mỗi ngày tôi làm việc 8 tiếng.', [
        ['{毎日|まいにち}', 'mainichi', 'mỗi ngày', 'time', 'Tần suất.'],
        ['{八時間|はちじかん}', 'hachi-jikan', '8 tiếng', 'time', 'Độ dài: {時間|じかん}, {日|にち}, {週間|しゅうかん}, か{月|げつ}. Không thêm に.'],
        ['{働|はたら}きます', 'hatarakimasu', 'làm việc', 'predicate', 'Việc kéo dài suốt khoảng đó.'],
    ], [[1, 2, 'kéo dài']])],
    'dono-kurai-kakarimasu' => [$words('Nói việc gì tốn bao lâu', 'Từ nhà đến công ty đi tàu mất khoảng 40 phút.', [
        ['うちから', 'uchi kara', 'từ nhà', 'place', 'Điểm đầu.'],
        ['{会社|かいしゃ}まで', 'kaisha made', 'đến công ty', 'place', 'Điểm cuối.'],
        ['{電車|でんしゃ}で', 'densha de', 'bằng tàu điện', 'modifier', 'Phương tiện.'],
        ['{四十分|よんじゅっぷん}ぐらい', 'yonjuppun gurai', 'khoảng 40 phút', 'time', 'Khi hỏi thay bằng どのくらい. ぐらい là "khoảng".'],
        ['かかります', 'kakarimasu', 'mất, tốn', 'predicate', 'Dùng cho cả thời gian và tiền bạc.'],
    ], [[4, 3, 'tốn'], [0, 1, 'đi đến']])],
    'kikan-ni-kai-v' => [$words('Tần suất: trong … có mấy lần', 'Mỗi tháng tôi gọi điện cho bố mẹ hai lần.', [
        ['{一|いっ}か{月|げつ}', 'ikkagetsu', 'một tháng', 'time', 'Khoảng thời gian làm mốc.'],
        ['に', 'ni', 'trong mỗi', 'particle', 'Nối khoảng thời gian với số lần.'],
        ['{二回|にかい}', 'ni-kai', 'hai lần', 'modifier', 'Số lần, không có trợ từ.'],
        ['{両親|りょうしん}に', 'ryōshin ni', 'cho bố mẹ', 'receiver', 'Người nhận cuộc gọi.'],
        ['{電話|でんわ}を かけます', 'denwa o kakemasu', 'gọi điện', 'predicate', 'Việc lặp lại.'],
    ], [[2, 0, 'tính trong'], [2, 4, 'số lần']])],
    'suuryou-dake' => [$words('だけ giới hạn lại', 'Trong tủ lạnh chỉ có một quả trứng.', [
        ['{冷蔵庫|れいぞうこ}に', 'reizōko ni', 'trong tủ lạnh', 'place', 'Nơi chốn.'],
        ['{卵|たまご}が', 'tamago ga', 'trứng', 'subject', 'Thứ tồn tại.'],
        ['{一|ひと}つ', 'hitotsu', 'một quả', 'modifier', 'Số lượng.'],
        ['だけ', 'dake', 'chỉ', 'particle', 'Đứng sau từ bị giới hạn, đi với câu khẳng định.'],
        ['あります', 'arimasu', 'có', 'predicate', 'Động từ vẫn ở khẳng định.'],
    ], [[3, 2, 'giới hạn'], [2, 1, 'đếm']])],

    // Bài 12
    'adj-n-past' => [$conjugation('Quá khứ của tính từ và danh từ', [
        ['Tính từ い', ['{忙|いそが}しいです', 'isogashii desu', 'hiện tại'], [['Đổi い thành かった', '{忙|いそが}しかったです', 'isogashikatta desu', 'quá khứ']]],
        ['Tính từ い, phủ định', ['{忙|いそが}しくないです', 'isogashiku nai desu', 'hiện tại'], [['Đổi ない thành なかった', '{忙|いそが}しくなかったです', 'isogashiku nakatta desu', 'quá khứ']]],
        ['Tính từ な và danh từ', ['{静|しず}かです', 'shizuka desu', 'hiện tại'], [['Đổi です thành でした', '{静|しず}かでした', 'shizuka deshita', 'quá khứ']]],
        ['Tính từ な và danh từ, phủ định', ['{静|しず}かじゃ ありません', 'shizuka ja arimasen', 'hiện tại'], [['Thêm でした', '{静|しず}かじゃ ありませんでした', 'shizuka ja arimasen deshita', 'quá khứ']]],
    ], ['Ngoại lệ: いいです → よかったです. Không nói {忙|いそが}しいでした.'])],
    'n1-wa-n2-yori' => [$words('より đứng sau bên thua', 'Tàu điện ngầm nhanh hơn xe buýt.', [
        ['{地下鉄|ちかてつ}は', 'chikatetsu wa', 'tàu điện ngầm', 'topic', 'Bên hơn, là chủ đề.'],
        ['バス', 'basu', 'xe buýt', 'object', 'Mốc so sánh, bên kém.'],
        ['より', 'yori', 'so với', 'particle', 'Gắn vào bên làm mốc.'],
        ['{速|はや}いです', 'hayai desu', 'nhanh', 'predicate', 'Tính từ giữ nguyên, không thêm "hơn".'],
    ], [[0, 1, 'hơn']])],
    'n1-to-n2-to-dochira' => [$slots('Hỏi và trả lời khi so hai thứ', [
        ['N1 と N2 と', 'N1 to N2 to', 'N1 và N2', 'topic', 'Có hai chữ と.', '{電車|でんしゃ}と バスと', 'tàu điện và xe buýt'],
        ['どちらが A ですか', 'dochira ga A desu ka', 'bên nào A hơn?', 'predicate', 'Hai thứ thì luôn hỏi bằng どちら, kể cả với người.'],
        ['N1 の ほうが', 'N1 no hō ga', 'phía N1 thì', 'subject', 'Cách trả lời khi chọn một bên.', '{電車|でんしゃ}の ほうが', 'tàu điện thì'],
        ['A です', 'A desu', 'A hơn', 'predicate', 'Nếu ngang nhau: どちらも A です.', '{便利|べんり}です。', 'tiện hơn.'],
    ], [[0, 1, 'hỏi'], [2, 1, 'trả lời']])],
    'n-no-naka-de-ichiban' => [$words('Nhất trong một nhóm', 'Trong các món Nhật tôi thích tempura nhất.', [
        ['{日本|にほん}{料理|りょうり}の {中|なか}で', 'Nihon ryōri no naka de', 'trong các món Nhật', 'place', 'Phạm vi so sánh, kết thúc bằng で.'],
        ['てんぷらが', 'tenpura ga', 'tempura', 'subject', 'Thứ đứng đầu, đi với が.'],
        ['いちばん', 'ichiban', 'nhất', 'modifier', 'Đứng trước tính từ.'],
        ['{好|す}きです', 'suki desu', 'thích', 'predicate', 'Tính từ giữ nguyên.'],
    ], [[1, 0, 'nằm trong'], [2, 3, 'mức cao nhất']])],

    // Bài 13
    'n-ga-hoshii' => [$words('Muốn có một thứ', 'Tôi muốn có ngày nghỉ.', [
        ['わたしは', 'watashi wa', 'tôi', 'topic', 'Người muốn. Chỉ dùng cho mình, hoặc khi hỏi người nghe.'],
        ['{休|やす}み', 'yasumi', 'ngày nghỉ', 'object', 'Thứ muốn có, luôn là danh từ.'],
        ['が', 'ga', '(đối tượng)', 'particle', 'ほしい là tính từ い nên dùng が.'],
        ['ほしいです', 'hoshii desu', 'muốn có', 'predicate', 'Phủ định: ほしくないです.'],
    ], [[3, 1, 'hướng tới']])],
    'v-masu-tai' => [$conjugation('Từ thể ます đến たい', [
        ['Mọi động từ', ['{行|い}きます', 'ikimasu', 'thể ます'], [['Bỏ ます, thêm たいです', '{行|い}きたいです', 'ikitai desu', 'muốn đi'], ['Chia như tính từ い', '{行|い}きたくないです', 'ikitaku nai desu', 'không muốn đi']]],
        ['Mọi động từ', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm たいです', '{食|た}べたいです', 'tabetai desu', 'muốn ăn'], ['Chia như tính từ い', '{食|た}べたくないです', 'tabetaku nai desu', 'không muốn ăn']]],
    ], ['Chỉ nói mong muốn của mình, hoặc hỏi người nghe.'])],
    'v-masu-ni-ikimasu' => [$words('Đi để làm gì', 'Tôi đến thư viện để mượn sách.', [
        ['{図書館|としょかん}へ', 'toshokan e', 'đến thư viện', 'place', 'Nơi đến.'],
        ['{本|ほん}を', 'hon o', 'sách', 'object', 'Tân ngữ của việc mượn.'],
        ['{借|か}り', 'kari', 'mượn', 'action', 'Động từ bỏ ます.'],
        ['に', 'ni', 'để', 'particle', 'Đánh dấu mục đích. Cũng đi được với danh từ: {買|か}い{物|もの}に.'],
        ['{行|い}きます', 'ikimasu', 'đi', 'predicate', 'Chỉ dùng với {行|い}きます, {来|き}ます, {帰|かえ}ります.'],
    ], [[4, 2, 'mục đích'], [4, 0, 'hướng tới']])],
    'doko-ka-nani-ka' => [$slots('か: có một … nào đó', [
        ['どこ', 'doko', 'đâu', 'place', 'Từ để hỏi.'],
        ['か', 'ka', 'nào đó', 'particle', 'Biến từ để hỏi thành "nào đó".'],
        ['V か', 'V ka', 'có V không?', 'predicate', 'Cả câu thành câu hỏi có hoặc không.', 'どこか {行|い}きましたか。', 'Anh có đi đâu không?'],
    ], [[1, 0, 'chưa xác định']], ['{何|なに}か: cái gì đó. だれか: ai đó. So sánh: どこへ {行|い}きましたか hỏi cụ thể là đi đâu.'])],

    // Bài 14
    'v-te-form' => [$conjugation('Từ thể ます đến thể て', [
        ['Nhóm I: い, ち, り → って', ['{買|か}います', 'kaimasu', 'thể ます'], [['い → って', '{買|か}って', 'katte', 'thể て']]],
        ['Nhóm I: み, び, に → んで', ['{読|よ}みます', 'yomimasu', 'thể ます'], [['み → んで', '{読|よ}んで', 'yonde', 'thể て']]],
        ['Nhóm I: き → いて, ぎ → いで', ['{書|か}きます', 'kakimasu', 'thể ます'], [['き → いて', '{書|か}いて', 'kaite', 'thể て']]],
        ['Nhóm I: し → して', ['{話|はな}します', 'hanashimasu', 'thể ます'], [['し → して', '{話|はな}して', 'hanashite', 'thể て']]],
        ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm て', '{食|た}べて', 'tabete', 'thể て']]],
        ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Bỏ ます, thêm て', '{来|き}て', 'kite', 'thể て']]],
    ], ['Ngoại lệ: {行|い}きます → {行|い}って. します → して.'])],
    'vte-kudasai' => [$words('Nhờ hoặc chỉ dẫn lịch sự', 'Xin hãy viết tên vào đây.', [
        ['ここに', 'koko ni', 'vào đây', 'place', 'Nơi viết vào.'],
        ['{名前|なまえ}を', 'namae o', 'tên', 'object', 'Thứ cần viết.'],
        ['{書|か}いて', 'kaite', 'viết', 'action', 'Việc nhờ, ở thể て.'],
        ['ください', 'kudasai', 'xin hãy', 'auxiliary', 'Thêm すみませんが ở đầu cho mềm hơn.'],
    ], [[3, 2, 'yêu cầu việc này'], [2, 1, 'tác động lên']])],
    'vte-imasu-progress' => [$steps('Đang ở giữa hành động', ['{今|いま} {晩|ばん}ごはんを {作|つく}って います。', 'ima ban-gohan o tsukutte imasu.', 'Bây giờ tôi đang nấu bữa tối.'], [
        ['{作|つく}り{始|はじ}めました', 'tsukuri-hajimemashita', 'đã bắt đầu nấu', 'time', 'Bắt đầu trước lúc nói.'],
        ['{作|つく}って います', 'tsukutte imasu', 'đang nấu', 'action', 'Lúc nói, việc vẫn đang diễn ra.'],
        ['できました', 'dekimashita', 'nấu xong', 'time', 'Sẽ xong sau lúc nói.'],
    ], [[0, 1, 'tiếp diễn', 'て います'], [1, 2, 'rồi sẽ xong']])],
    'v-mashou-ka' => [$slots('Tôi làm giúp nhé?', [
        ['（わたしが）', '(watashi ga)', 'tôi', 'actor', 'Người làm là tôi, thường không nói ra.'],
        ['N を', 'N o', 'Việc gì', 'object', 'Thứ liên quan.', '{窓|まど}を', 'cửa sổ'],
        ['V ましょうか', 'V-mashō ka', 'để tôi V nhé?', 'predicate', 'Bỏ ます, thêm ましょうか.', '{開|あ}けましょうか', 'để tôi mở nhé?'],
    ], [[0, 2, 'sẽ làm']], ['Đồng ý: ええ、お{願|ねが}いします. Từ chối: いいえ、けっこうです.'])],

    // Bài 15
    'vte-mo-ii' => [$words('Xin phép', 'Tôi dùng quyển từ điển này được không?', [
        ['この {辞書|じしょ}を', 'kono jisho o', 'quyển từ điển này', 'object', 'Thứ muốn dùng.'],
        ['{使|つか}って', 'tsukatte', 'dùng', 'action', 'Việc xin phép, ở thể て.'],
        ['も', 'mo', 'dù', 'particle', 'Nghĩa gốc: "dù làm vậy".'],
        ['いいですか', 'ii desu ka', 'cũng được chứ?', 'predicate', 'Bỏ か thì thành lời cho phép.'],
    ], [[3, 1, 'hỏi có được phép']])],
    'vte-wa-ikemasen' => [$words('Cấm', 'Không được chụp ảnh ở bảo tàng mỹ thuật.', [
        ['{美術館|びじゅつかん}で', 'bijutsukan de', 'ở bảo tàng mỹ thuật', 'place', 'Nơi áp dụng.'],
        ['{写真|しゃしん}を', 'shashin o', 'ảnh', 'object', 'Tân ngữ.'],
        ['{撮|と}って', 'totte', 'chụp', 'action', 'Việc bị cấm, ở thể て.'],
        ['は', 'wa', '(nhấn vào việc đó)', 'particle', 'Đọc là "wa".'],
        ['いけません', 'ikemasen', 'không được', 'predicate', 'Mạnh, không dùng với người trên.'],
    ], [[4, 2, 'cấm']])],
    'vte-imasu-state' => [$steps('Việc đã xảy ra, trạng thái còn đó', ['{兄|あに}は {結婚|けっこん}して います。', 'ani wa kekkon-shite imasu.', 'Anh trai tôi đã lập gia đình.'], [
        ['{結婚|けっこん}しました', 'kekkon-shimashita', 'kết hôn', 'action', 'Thay đổi xảy ra một lần trong quá khứ.'],
        ['{結婚|けっこん}して います', 'kekkon-shite imasu', 'đang trong hôn nhân', 'predicate', 'Trạng thái kéo dài đến bây giờ, không phải "đang cưới".'],
    ], [[0, 1, 'kéo dài đến nay', 'て います']], ['Hay gặp: {住|す}んで います, {知|し}って います, {持|も}って います. Phủ định của {知|し}って います là {知|し}りません.'])],

    // Bài 16
    'v1te-v2te' => [$steps('Kể việc theo thứ tự', ['{公園|こうえん}を {散歩|さんぽ}して、{朝|あさ}ごはんを {食|た}べて、{会社|かいしゃ}へ {行|い}きます。', 'kōen o sanpo-shite, asa-gohan o tabete, kaisha e ikimasu.', 'Tôi đi dạo công viên, ăn sáng rồi đi làm.'], [
        ['{散歩|さんぽ}して', 'sanpo-shite', 'đi dạo', 'action', 'Việc 1, ở thể て.'],
        ['{食|た}べて', 'tabete', 'ăn sáng', 'action', 'Việc 2, ở thể て.'],
        ['{行|い}きます', 'ikimasu', 'đi làm', 'action', 'Việc cuối, quyết định thì của cả câu.'],
    ], [[0, 1, 'rồi', 'て'], [1, 2, 'rồi', 'て']])],
    'adj-te-n-de' => [$conjugation('Nối tính từ và danh từ', [
        ['Tính từ い', ['{広|ひろ}いです', 'hiroi desu', 'kết thúc câu'], [['Đổi い thành くて', '{広|ひろ}くて、{明|あか}るいです', 'hirokute, akarui desu', 'rộng và sáng']]],
        ['Tính từ な', ['{静|しず}かです', 'shizuka desu', 'kết thúc câu'], [['Đổi です thành で', '{静|しず}かで、きれいです', 'shizuka de, kirei desu', 'yên tĩnh và đẹp']]],
        ['Danh từ', ['{学生|がくせい}です', 'gakusei desu', 'kết thúc câu'], [['Đổi です thành で', '{学生|がくせい}で、{二十歳|はたち}です', 'gakusei de, hatachi desu', 'là sinh viên và 20 tuổi']]],
    ], ['いい → よくて. Hai ý trái nhau thì dùng が, không dùng くて hay で.'])],
    'n1-wa-n2-ga-adj' => [$words('Tả một phần của người hoặc vật', 'Bố tôi cao.', [
        ['{父|ちち}は', 'chichi wa', 'bố tôi', 'topic', 'Cả người: chủ đề lớn.'],
        ['{背|せ}が', 'se ga', 'chiều cao', 'subject', 'Một phần của người đó, đi với が.'],
        ['{高|たか}いです', 'takai desu', 'cao', 'predicate', 'Tính từ tả phần đó.'],
    ], [[1, 0, 'là một phần của'], [2, 1, 'tả']])],
    'douyatte' => [$slots('Hỏi cách làm', [
        ['N まで／N を', 'N made / N o', 'Việc gì', 'topic', 'Điều muốn biết cách.', '{大学|だいがく}まで', 'đến trường đại học'],
        ['どうやって', 'dō yatte', 'bằng cách nào', 'modifier', 'Hỏi các bước làm.'],
        ['V ますか', 'V-masu ka', 'V?', 'predicate', 'Động từ.', '{行|い}きますか。', 'đi?'],
        ['V1 て、V2 ます', 'V1-te, V2-masu', 'Trả lời theo các bước', 'action', 'Nối các bước bằng thể て.', 'バスに {乗|の}って、{大学前|だいがくまえ}で {降|お}ります。', 'Lên xe buýt rồi xuống ở trước trường.'],
    ], [[1, 2, 'hỏi cách'], [3, 1, 'trả lời']])],

    // Bài 17
    'v-nai-form' => [$conjugation('Từ thể ます đến thể ない', [
        ['Nhóm I', ['{書|か}きます', 'kakimasu', 'thể ます'], [['Đuôi き → か, thêm ない (cột い → cột あ)', '{書|か}かない', 'kakanai', 'thể ない']]],
        ['Nhóm I, đuôi い', ['{買|か}います', 'kaimasu', 'thể ます'], [['い → わ, thêm ない', '{買|か}わない', 'kawanai', 'thể ない']]],
        ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Bỏ ます, thêm ない', '{食|た}べない', 'tabenai', 'thể ない']]],
        ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Bỏ ます, thêm ない', 'しない', 'shinai', 'thể ない']]],
        ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cách đọc き → こ', '{来|こ}ない', 'konai', 'thể ない']]],
    ], ['Ngoại lệ: あります → ない.'])],
    'vnai-de-kudasai' => [$words('Nhờ đừng làm', 'Xin đừng đỗ xe ở đây.', [
        ['ここに', 'koko ni', 'ở đây', 'place', 'Nơi không được đỗ.'],
        ['{車|くるま}を', 'kuruma o', 'ô tô', 'object', 'Tân ngữ.'],
        ['{止|と}めない', 'tomenai', 'không đỗ', 'action', 'Động từ ở thể ない.'],
        ['で ください', 'de kudasai', 'xin đừng', 'auxiliary', 'Nhẹ hơn ては いけません.'],
    ], [[3, 2, 'yêu cầu không làm']])],
    'v-nakereba-narimasen' => [$conjugation('Từ thể ない đến "phải"', [
        ['Nhóm I', ['{払|はら}わない', 'harawanai', 'thể ない'], [['Đổi ない thành なければ', '{払|はら}わなければ', 'harawanakereba', 'nếu không trả'], ['Thêm なりません', '{払|はら}わなければ なりません', 'harawanakereba narimasen', 'phải trả']]],
        ['Nhóm III', ['{残業|ざんぎょう}しない', 'zangyō-shinai', 'thể ない'], [['Đổi ない thành なければ', '{残業|ざんぎょう}しなければ', 'zangyō-shinakereba', 'nếu không làm thêm'], ['Thêm なりません', '{残業|ざんぎょう}しなければ なりません', 'zangyō-shinakereba narimasen', 'phải làm thêm']]],
    ], ['Nghĩa gốc: "không làm thì không được". Hai lần phủ định thành "phải".'])],
    'v-nakute-mo-ii' => [$conjugation('Từ thể ない đến "không cần"', [
        ['Nhóm I', ['{行|い}かない', 'ikanai', 'thể ない'], [['Đổi ない thành なくて', '{行|い}かなくて', 'ikanakute', 'dạng nối'], ['Thêm も いいです', '{行|い}かなくても いいです', 'ikanakute mo ii desu', 'không đi cũng được']]],
        ['Nhóm II', ['{食|た}べない', 'tabenai', 'thể ない'], [['Đổi ない thành なくて', '{食|た}べなくて', 'tabenakute', 'dạng nối'], ['Thêm も いいです', '{食|た}べなくても いいです', 'tabenakute mo ii desu', 'không ăn cũng được']]],
    ], ['Ngược với なければ なりません (phải).'])],
    'n-made-ni' => [$steps('Hạn chót', ['{二十日|はつか}までに お{金|かね}を {払|はら}って ください。', 'hatsuka made ni okane o haratte kudasai.', 'Hãy trả tiền trước ngày 20.'], [
        ['{今日|きょう}', 'kyō', 'hôm nay', 'time', 'Lúc nói.'],
        ['お{金|かね}を {払|はら}います', 'okane o haraimasu', 'trả tiền', 'action', 'Làm một lần, lúc nào cũng được miễn là trước hạn.'],
        ['{二十日|はつか}', 'hatsuka', 'ngày 20', 'time', 'Hạn chót, đi với までに.'],
    ], [[0, 1, 'trong khoảng này'], [1, 2, 'chậm nhất là', 'までに']], ['まで là kéo dài đến: {五時|ごじ}まで {働|はたら}きます. までに là xong trước: {五時|ごじ}までに {帰|かえ}ります.'])],

    // Bài 18
    'v-dictionary-form' => [$conjugation('Từ thể ます đến thể từ điển', [
        ['Nhóm I', ['{弾|ひ}きます', 'hikimasu', 'thể ます'], [['Đuôi き → く, bỏ ます (cột い → cột う)', '{弾|ひ}く', 'hiku', 'thể từ điển']]],
        ['Nhóm II', ['{集|あつ}めます', 'atsumemasu', 'thể ます'], [['Bỏ ます, thêm る', '{集|あつ}める', 'atsumeru', 'thể từ điển']]],
        ['Nhóm III', ['します', 'shimasu', 'thể ます'], [['Đổi cả từ', 'する', 'suru', 'thể từ điển']]],
        ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Đổi cả từ', '{来|く}る', 'kuru', 'thể từ điển']]],
    ], ['Đây là dạng ghi trong từ điển.'])],
    'v-koto-ga-dekimasu' => [$words('Biến động từ thành danh từ rồi nói "có thể"', 'Anh Minh hát được bài hát Nhật.', [
        ['ミンさんは', 'Min-san wa', 'anh Minh', 'topic', 'Người có khả năng.'],
        ['{日本|にほん}の {歌|うた}を', 'Nihon no uta o', 'bài hát Nhật', 'object', 'Tân ngữ của {歌|うた}う, vẫn dùng を.'],
        ['{歌|うた}う', 'utau', 'hát', 'action', 'Thể từ điển.'],
        ['ことが', 'koto ga', 'việc', 'particle', 'こと biến động từ thành danh từ, rồi đi với が.'],
        ['できます', 'dekimasu', 'có thể', 'predicate', 'Với danh từ: {運転|うんてん}が できます.'],
    ], [[3, 2, 'biến thành danh từ'], [4, 3, 'có thể làm']])],
    'shumi-wa-v-koto' => [$words('Nói sở thích', 'Sở thích của tôi là sưu tầm tem.', [
        ['わたしの {趣味|しゅみ}は', 'watashi no shumi wa', 'sở thích của tôi', 'topic', 'Chủ đề.'],
        ['{切手|きって}を', 'kitte o', 'tem', 'object', 'Tân ngữ.'],
        ['{集|あつ}める', 'atsumeru', 'sưu tầm', 'action', 'Thể từ điển.'],
        ['こと', 'koto', 'việc', 'particle', 'Bắt buộc khi sở thích là động từ.'],
        ['です', 'desu', 'là', 'copula', 'Với danh từ thì không cần こと: {趣味|しゅみ}は {音楽|おんがく}です.'],
    ], [[3, 2, 'biến thành danh từ'], [3, 0, 'chính là']])],
    'v-mae-ni' => [$steps('まえに: câu nói ngược với thời gian', ['{日本|にほん}へ {来|く}る まえに、{日本語|にほんご}を {勉強|べんきょう}しました。', 'Nihon e kuru mae ni, Nihongo o benkyō-shimashita.', 'Trước khi đến Nhật, tôi đã học tiếng Nhật.'], [
        ['{日本語|にほんご}を {勉強|べんきょう}しました', 'Nihongo o benkyō-shimashita', 'học tiếng Nhật', 'action', 'Xảy ra trước, nhưng nói sau trong câu.'],
        ['{日本|にほん}へ {来|く}る', 'Nihon e kuru', 'đến Nhật', 'action', 'Xảy ra sau. Luôn ở thể từ điển, kể cả khi đã qua.'],
    ], [[0, 1, 'trước khi', 'まえに']], ['Danh từ: {食事|しょくじ}の まえに. Khoảng thời gian: {三年|さんねん}まえに (3 năm trước).'])],

    // Bài 19
    'v-ta-form' => [$conjugation('Thể た = thể て đổi đuôi', [
        ['Nhóm I', ['{聞|き}きます', 'kikimasu', 'thể ます'], [['Chia sang thể て', '{聞|き}いて', 'kiite', 'thể て'], ['Đổi て thành た', '{聞|き}いた', 'kiita', 'thể た']]],
        ['Nhóm I', ['{飲|の}みます', 'nomimasu', 'thể ます'], [['Chia sang thể て', '{飲|の}んで', 'nonde', 'thể て'], ['Đổi で thành だ', '{飲|の}んだ', 'nonda', 'thể た']]],
        ['Nhóm II', ['{食|た}べます', 'tabemasu', 'thể ます'], [['Chia sang thể て', '{食|た}べて', 'tabete', 'thể て'], ['Đổi て thành た', '{食|た}べた', 'tabeta', 'thể た']]],
        ['Nhóm III', ['{来|き}ます', 'kimasu', 'thể ます'], [['Chia sang thể て', '{来|き}て', 'kite', 'thể て'], ['Đổi て thành た', '{来|き}た', 'kita', 'thể た']]],
    ])],
    'vta-koto-ga-arimasu' => [$words('Kinh nghiệm trong đời', 'Tôi đã từng uống rượu Nhật.', [
        ['わたしは', 'watashi wa', 'tôi', 'topic', 'Người có kinh nghiệm.'],
        ['{日本|にほん}の お{酒|さけ}を', 'Nihon no osake o', 'rượu Nhật', 'object', 'Tân ngữ.'],
        ['{飲|の}んだ', 'nonda', 'đã uống', 'action', 'Thể た.'],
        ['ことが', 'koto ga', 'việc', 'particle', 'Biến việc đã làm thành một "kinh nghiệm".'],
        ['あります', 'arimasu', 'có', 'predicate', 'Chưa từng: ありません. Không dùng với {昨日|きのう}.'],
    ], [[3, 2, 'biến thành danh từ'], [4, 3, 'có kinh nghiệm']])],
    'v-tari-v-tari' => [$slots('Kể vài việc tiêu biểu', [
        ['V1 たり、', 'V1-tari', 'nào là V1', 'action', 'Thể た + り.', 'テレビを {見|み}たり、', 'xem ti vi'],
        ['V2 たり', 'V2-tari', 'nào là V2', 'action', 'Thể た + り. Không theo thứ tự thời gian.', '{家族|かぞく}と {話|はな}したり', 'nói chuyện với gia đình'],
        ['します', 'shimasu', 'làm', 'predicate', 'Bắt buộc có ở cuối, mang thì của câu.'],
    ], [[0, 1, 'và những việc như']], ['て、て、て kể đủ và đúng thứ tự. たり、たり chỉ nêu ví dụ.'])],
    'adj-n-narimasu' => [$conjugation('Trở nên …', [
        ['Tính từ い', ['{寒|さむ}い', 'samui', 'tính từ'], [['Đổi い thành く', '{寒|さむ}く', 'samuku', 'dạng nối'], ['Thêm なります', '{寒|さむ}く なります', 'samuku narimasu', 'trở lạnh']]],
        ['Tính từ な', ['{上手|じょうず}な', 'jōzu na', 'tính từ'], [['Đổi な thành に', '{上手|じょうず}に', 'jōzu ni', 'dạng nối'], ['Thêm なります', '{上手|じょうず}に なります', 'jōzu ni narimasu', 'trở nên giỏi']]],
        ['Danh từ', ['{医者|いしゃ}', 'isha', 'danh từ'], [['Thêm に', '{医者|いしゃ}に', 'isha ni', 'dạng nối'], ['Thêm なります', '{医者|いしゃ}に なります', 'isha ni narimasu', 'trở thành bác sĩ']]],
    ], ['Ngoại lệ: いい → よく なります.'])],

    // Bài 20
    'plain-form' => [$conjugation('Từ thể lịch sự sang thể thông thường', [
        ['Động từ, khẳng định', ['{行|い}きます', 'ikimasu', 'lịch sự'], [['Thể từ điển', '{行|い}く', 'iku', 'thông thường']]],
        ['Động từ, phủ định', ['{行|い}きません', 'ikimasen', 'lịch sự'], [['Thể ない', '{行|い}かない', 'ikanai', 'thông thường']]],
        ['Động từ, quá khứ', ['{行|い}きました', 'ikimashita', 'lịch sự'], [['Thể た', '{行|い}った', 'itta', 'thông thường']]],
        ['Động từ, quá khứ phủ định', ['{行|い}きませんでした', 'ikimasen deshita', 'lịch sự'], [['ない → なかった', '{行|い}かなかった', 'ikanakatta', 'thông thường']]],
        ['Tính từ い', ['{暑|あつ}いです', 'atsui desu', 'lịch sự'], [['Bỏ です', '{暑|あつ}い', 'atsui', 'thông thường']]],
        ['Tính từ な và danh từ', ['{雨|あめ}です', 'ame desu', 'lịch sự'], [['です → だ', '{雨|あめ}だ', 'ame da', 'thông thường']]],
    ])],
    'plain-style-conversation' => [$slots('Nói chuyện với bạn bè', [
        ['（は／を／へ）', null, 'trợ từ hay lược bỏ', 'particle', 'は, を, へ thường bỏ trong văn nói. に, で, と thì giữ.'],
        ['{普通形|ふつうけい}？', 'futsūkei?', 'câu hỏi', 'predicate', 'Bỏ か, lên giọng ở cuối.', '{今晩|こんばん} {何|なに} {食|た}べる？', 'Tối nay ăn gì?'],
        ['うん', 'un', 'ừ', 'modifier', 'Thay cho はい.'],
        ['ううん', 'uun', 'không', 'modifier', 'Thay cho いいえ. Đọc xuống rồi lên giọng.'],
    ], [[2, 1, 'đồng ý'], [3, 1, 'phủ định']], ['Câu hỏi với danh từ và tính từ な bỏ だ: {元気|げんき}？'])],

    // Bài 21
    'to-omoimasu' => [$words('Nêu ý kiến hoặc phỏng đoán', 'Tôi nghĩ là anh Minh đã về rồi.', [
        ['ミンさんは', 'Min-san wa', 'anh Minh', 'topic', 'Chủ đề của điều mình nghĩ.'],
        ['もう {帰|かえ}った', 'mō kaetta', 'đã về rồi', 'action', 'Nội dung suy nghĩ, ở thể thông thường.'],
        ['と', 'to', 'rằng', 'particle', 'Đóng nội dung suy nghĩ lại.'],
        ['{思|おも}います', 'omoimasu', 'tôi nghĩ', 'predicate', 'Người nghĩ là tôi nên không cần わたしは.'],
    ], [[2, 1, 'trích nội dung'], [3, 2, 'nghĩ']])],
    'to-iimasu' => [$slots('Hai cách kể lại lời nói', [
        ['「～」', null, 'Nguyên văn', 'object', 'Giữ đúng từng chữ, đặt trong 「 」.', '「ただいま」', '"Con về rồi"'],
        ['{普通形|ふつうけい}', 'futsūkei', 'Nội dung', 'object', 'Kể lại ý, đổi sang thể thông thường.', '{明日|あした} {来|く}る', 'mai sẽ đến'],
        ['と', 'to', 'rằng', 'particle', 'Dùng cho cả hai cách.'],
        ['{言|い}いました', 'iimashita', 'đã nói', 'predicate', 'Người nghe đi với に: {母|はは}に {言|い}いました.'],
    ], [[2, 0, 'trích nguyên văn'], [2, 1, 'trích ý'], [3, 2, 'nói']])],
    'deshou' => [$slots('Tìm sự đồng tình', [
        ['{普通形|ふつうけい}', 'futsūkei', 'Điều mình tin là đúng', 'predicate', 'Tính từ な và danh từ bỏ だ.', '{寒|さむ}かった', 'đã lạnh'],
        ['でしょう？', 'deshō?', 'đúng không?', 'auxiliary', 'Lên giọng. Chờ người nghe xác nhận.'],
    ], [[1, 0, 'xin xác nhận']], ['Xuống giọng ở でしょう thì thành phỏng đoán "chắc là" (bài 32).'])],

    // Bài 22
    'relative-clause' => [$words('Cả câu đứng trước để bổ nghĩa', 'Đây là bức ảnh tôi chụp ở Kyoto.', [
        ['これは', 'kore wa', 'đây', 'topic', 'Chủ đề của câu chính.'],
        ['わたしが', 'watashi ga', 'tôi', 'actor', 'Người làm trong mệnh đề phụ đi với が, không dùng は.'],
        ['{京都|きょうと}で', 'Kyōto de', 'ở Kyoto', 'place', 'Nơi chụp.'],
        ['{撮|と}った', 'totta', 'đã chụp', 'action', 'Thể thông thường, đứng sát danh từ.'],
        ['{写真|しゃしん}です', 'shashin desu', 'bức ảnh', 'predicate', 'Danh từ được bổ nghĩa, đứng sau cùng.'],
    ], [[3, 4, 'bổ nghĩa'], [1, 3, 'người làm'], [2, 3, 'nơi làm']])],
    'v-jikan-yakusoku' => [$words('Thời gian để làm gì', 'Tôi không có thời gian ăn sáng.', [
        ['{朝|あさ}ごはんを', 'asa-gohan o', 'bữa sáng', 'object', 'Tân ngữ của việc ăn.'],
        ['{食|た}べる', 'taberu', 'ăn', 'action', 'Thể từ điển, bổ nghĩa cho danh từ sau.'],
        ['{時間|じかん}が', 'jikan ga', 'thời gian', 'subject', 'Cũng dùng với {約束|やくそく} (hẹn), {用事|ようじ} (việc bận).'],
        ['ありません', 'arimasen', 'không có', 'predicate', 'Câu chính.'],
    ], [[1, 2, 'bổ nghĩa'], [3, 2, 'không có']])],

    // Bài 23
    'v-toki' => [
        $conjugation('Nối với とき', [
            ['Động từ', ['{借|か}ります', 'karimasu', 'thể ます'], [['Thể thông thường + とき', '{借|か}りる とき', 'kariru toki', 'khi mượn']]],
            ['Tính từ い', ['{眠|ねむ}いです', 'nemui desu', 'lịch sự'], [['Bỏ です + とき', '{眠|ねむ}い とき', 'nemui toki', 'khi buồn ngủ']]],
            ['Tính từ な', ['{暇|ひま}です', 'hima desu', 'lịch sự'], [['Đổi です thành な + とき', '{暇|ひま}な とき', 'hima na toki', 'khi rảnh']]],
            ['Danh từ', ['{子|こ}どもです', 'kodomo desu', 'lịch sự'], [['Đổi です thành の + とき', '{子|こ}どもの とき', 'kodomo no toki', 'hồi nhỏ']]],
        ]),
        $steps('V る とき hay V た とき?', ['{日本|にほん}へ {行|い}く とき、かばんを {買|か}いました。{日本|にほん}へ {行|い}った とき、{時計|とけい}を {買|か}いました。', 'Nihon e iku toki, kaban o kaimashita. Nihon e itta toki, tokei o kaimashita.', 'Lúc sắp đi Nhật tôi mua cặp. Lúc đã đến Nhật tôi mua đồng hồ.'], [
            ['{行|い}く とき: かばん', 'iku toki: kaban', 'mua cặp', 'action', 'V る とき: chưa đến Nhật, tức là mua ở nước mình.'],
            ['{日本|にほん}に {着|つ}きました', 'Nihon ni tsukimashita', 'đến Nhật', 'time', 'Mốc để so trước và sau.'],
            ['{行|い}った とき: {時計|とけい}', 'itta toki: tokei', 'mua đồng hồ', 'action', 'V た とき: đã đến Nhật rồi, tức là mua ở Nhật.'],
        ], [[0, 1, 'trước khi đến'], [1, 2, 'sau khi đến']]),
    ],
    'v-to-s' => [$steps('Làm thế này thì chắc chắn thế kia', ['この つまみを {回|まわ}すと、{音|おと}が {大|おお}きく なります。', 'kono tsumami o mawasu to, oto ga ōkiku narimasu.', 'Hễ vặn núm này thì tiếng to lên.'], [
        ['つまみを {回|まわ}す', 'tsumami o mawasu', 'vặn núm', 'action', 'Điều kiện, ở thể từ điển hoặc thể ない.'],
        ['{音|おと}が {大|おお}きく なります', 'oto ga ōkiku narimasu', 'tiếng to lên', 'predicate', 'Kết quả tự nhiên, lần nào cũng vậy.'],
    ], [[0, 1, 'hễ … là', 'と']], ['Vế sau không dùng ý muốn, mời, nhờ. Khi đó dùng たら.'])],

    // Bài 24
    'n-ni-kuremasu' => [$flow('Người khác cho tôi', 'Mũi tên là hướng đi của món quà.', ['{友|とも}だちは わたしに お{土産|みやげ}を くれました。', 'tomodachi wa watashi ni omiyage o kuremashita.', 'Bạn đã cho tôi quà du lịch.'],
        ['tomodachi', '{友|とも}だち', 'tomodachi', 'Bạn: người cho', 'actor', 'Người cho là chủ ngữ, đi với は hoặc が.', 'は'],
        ['watashi', 'わたし', 'watashi', 'Tôi: người nhận', 'receiver', 'Thường lược bỏ, vì くれます luôn hướng về phía tôi.', 'に'],
        ['kureru', 'くれました', 'kuremashita', 'đã cho (tôi)', 'action', 'Chỉ dùng khi người nhận là tôi hoặc người nhà tôi.'],
        ['omiyage', 'お{土産|みやげ}', 'omiyage', 'quà', 'object', 'Món quà đi với を.', 'を'],
        ['Món quà đến với tôi', 'くれます'], 'actor', 'Người cho là chủ ngữ, nhưng người nhận là tôi.')],
    'dare-ga-vte-kuremashita' => [$slots('Hỏi ai đã giúp', [
        ['だれが', 'dare ga', 'ai', 'actor', 'Từ để hỏi làm chủ ngữ luôn đi với が.'],
        ['V て', 'V-te', 'Việc được giúp', 'action', 'Thể て.', '{手伝|てつだ}って', 'giúp'],
        ['くれましたか', 'kuremashita ka', '(cho bạn)?', 'auxiliary', 'Lợi ích đến với người nghe.'],
        ['N が V て くれました', 'N ga V-te kuremashita', 'N đã giúp tôi', 'predicate', 'Trả lời cũng giữ が.', '{会社|かいしゃ}の {人|ひと}が {手伝|てつだ}って くれました。', 'Người ở công ty đã giúp tôi.'],
    ], [[3, 0, 'trả lời cho']])],

    // Bài 25
    'tara' => [$conjugation('Quá khứ thông thường + ら', [
        ['Động từ', ['{降|ふ}ります', 'furimasu', 'thể ます'], [['Thể た', '{降|ふ}った', 'futta', 'quá khứ'], ['Thêm ら', '{降|ふ}ったら', 'futtara', 'nếu mưa']]],
        ['Động từ, phủ định', ['{降|ふ}りません', 'furimasen', 'phủ định'], [['Đổi sang なかった', '{降|ふ}らなかった', 'furanakatta', 'quá khứ'], ['Thêm ら', '{降|ふ}らなかったら', 'furanakattara', 'nếu không mưa']]],
        ['Tính từ い', ['{安|やす}いです', 'yasui desu', 'lịch sự'], [['Đổi い thành かった', '{安|やす}かった', 'yasukatta', 'quá khứ'], ['Thêm ら', '{安|やす}かったら', 'yasukattara', 'nếu rẻ']]],
        ['Tính từ な và danh từ', ['{雨|あめ}です', 'ame desu', 'lịch sự'], [['Đổi です thành だった', '{雨|あめ}だった', 'ame datta', 'quá khứ'], ['Thêm ら', '{雨|あめ}だったら', 'ame dattara', 'nếu trời mưa']]],
    ], ['Vế sau dùng được ý muốn, mời, nhờ. もし ở đầu câu nhấn ý "nếu".'])],
    'vta-ra-after' => [$steps('Chắc chắn xảy ra, rồi làm tiếp', ['うちへ {帰|かえ}ったら、すぐ シャワーを {浴|あ}びます。', 'uchi e kaettara, sugu shawā o abimasu.', 'Về đến nhà là tôi tắm ngay.'], [
        ['うちへ {帰|かえ}った', 'uchi e kaetta', 'về nhà', 'action', 'Việc chắc chắn sẽ xảy ra, nên たら là "sau khi", không phải "nếu".'],
        ['シャワーを {浴|あ}びます', 'shawā o abimasu', 'tắm', 'action', 'Việc làm ngay sau đó.'],
    ], [[0, 1, 'xong là', 'たら']])],
    'te-mo' => [$conjugation('Dù … vẫn …', [
        ['Động từ', ['{調|しら}べます', 'shirabemasu', 'thể ます'], [['Thể て', '{調|しら}べて', 'shirabete', 'dạng nối'], ['Thêm も', '{調|しら}べても', 'shirabete mo', 'dù tra']]],
        ['Tính từ い', ['{高|たか}いです', 'takai desu', 'lịch sự'], [['Đổi い thành くて', '{高|たか}くて', 'takakute', 'dạng nối'], ['Thêm も', '{高|たか}くても', 'takakute mo', 'dù đắt']]],
        ['Tính từ な và danh từ', ['{雨|あめ}です', 'ame desu', 'lịch sự'], [['Đổi です thành で', '{雨|あめ}で', 'ame de', 'dạng nối'], ['Thêm も', '{雨|あめ}でも', 'ame de mo', 'dù mưa']]],
    ], ['たら: kết quả như dự đoán. ても: kết quả trái dự đoán. Hay đi với いくら ở đầu câu.'])],
];
