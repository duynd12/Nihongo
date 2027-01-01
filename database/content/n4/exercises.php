<?php

/*
| N4 exercises, one per lesson. Loaded by N4ExerciseSeeder.
| lesson number => [slug suffix, main grammar slug, title_vi, description_vi, questions]
| question => [type, grammar slug, prompt_vi, content_ja, explanation_vi, answers, also_accept?]
|   choice types (multiple_choice, particle_select, grammar_comparison, error_identification):
|     answers = [[label, why it is wrong | null for the right one], …]
|   text types (fill_blank, conjugation, translation): answers = accepted texts
|   sentence_order: answers = tokens in the right order, also_accept = other natural orders
| Labels without kana or kanji are stored as Vietnamese.
*/

$meaning = 'Câu sau có nghĩa là gì?';
$particle = 'Chọn trợ từ đúng.';
$pattern = 'Chọn cách nói đúng.';
$wrong = 'Câu sau có một phần sai. Đó là phần nào?';

return [
    26 => ['n-desu', 'n-desu-explanation', 'Bài 26: Giải thích và nhờ vả với んです', 'Nối ～んです, mở lời lịch sự và xin lời khuyên.', [
        ['grammar_comparison', 'n-desu-explanation', $pattern, 'どうして {休|やす}みましたか。…{病気|びょうき}（　）んです。', 'Danh từ và tính từ な cần な trước んです: {病気|びょうき}なんです.', [['な', null], ['だ', 'Trước んです, だ đổi thành な.'], ['の', 'の nối hai danh từ; trước んです phải là な.']]],
        ['conjugation', 'n-desu-explanation', 'Nối động từ với んです (hiện tại, khẳng định).', '{行|い}きます', 'Đổi sang thể thông thường {行|い}く rồi thêm んです.', ['{行|い}くんです']],
        ['multiple_choice', 'n-desu-ga-request', $meaning, '{写真|しゃしん}を {撮|と}って もらいたいんですが。', 'んですが mở lời trước khi nhờ. Phần nhờ vả được để người nghe tự hiểu.', [['Tôi muốn nhờ anh chụp ảnh giúp, (được không ạ?)', null], ['Tôi muốn chụp ảnh cho anh.', 'V て もらいたい là muốn người khác làm cho mình, không phải mình làm.'], ['Tôi đã được chụp ảnh rồi.', 'たい nói về mong muốn, không phải việc đã xong.']]],
        ['fill_blank', 'vte-itadakemasen-ka', 'Điền dạng đúng của {教|おし}えます: "Chỉ cho tôi được không ạ?"', '{使|つか}い{方|かた}を（　）いただけませんか。', 'Trước いただけませんか là thể て.', ['{教|おし}えて']],
        ['sentence_order', 'tara-ii-desu-ka', 'Sắp xếp thành câu "Tôi nên mua vé ở đâu thì được?"', null, 'Từ để hỏi + V たら いいですか: hỏi xin lời khuyên.', ['どこで', '{切符|きっぷ}を', '{買|か}ったら', 'いいですか'], ['{切符|きっぷ}をどこで{買|か}ったらいいですか']],
        ['error_identification', 'vte-itadakemasen-ka', $wrong, 'すみませんが、 この {漢字|かんじ}の {読|よ}み{方|かた}を {教|おし}える いただけませんか。', 'いただけませんか đi với thể て: {教|おし}えて いただけませんか.', [['すみませんが、', 'Phần này đúng: lời mở đầu lịch sự.'], ['{読|よ}み{方|かた}を', 'Phần này đúng: cách đọc là tân ngữ của {教|おし}えます.'], ['{教|おし}える', null], ['いただけませんか', 'Phần này đúng: lời nhờ lịch sự.']]],
    ]],
    27 => ['the-kha-nang', 'v-potential-form', 'Bài 27: Thể khả năng', 'Chia thể khả năng, 見えます và しか ～ない.', [
        ['conjugation', 'v-potential-form', 'Chia sang thể khả năng (lịch sự).', '{泳|およ}ぎます', 'Nhóm I: đuôi ぎ → げ, thành {泳|およ}げます.', ['{泳|およ}げます']],
        ['conjugation', 'v-potential-form', 'Chia sang thể khả năng (lịch sự).', '{来|き}ます', 'Bất quy tắc: {来|こ}られます. Cách đọc chữ {来|く}る đổi thành こ.', ['{来|こ}られます']],
        ['particle_select', 'v-potential-form', $particle, 'ミンさんは ピアノ（　）{弾|ひ}けます。', 'Thứ làm được đi với が khi động từ ở thể khả năng.', [['が', null], ['に', 'に chỉ đích đến hoặc người nhận, không chỉ thứ mình làm được.'], ['で', 'で chỉ công cụ hoặc nơi chốn; đàn piano ở đây là thứ chơi được.']]],
        ['grammar_comparison', 'miemasu-kikoemasu', $pattern, '{窓|まど}から {山|やま}が（　）。', 'Núi tự lọt vào tầm mắt nên dùng {見|み}えます.', [['{見|み}えます', null], ['{見|み}ます', '{見|み}ます là chủ động nhìn và cần を: {山|やま}を {見|み}ます.'], ['{聞|き}こえます', '{聞|き}こえます là nghe thấy; núi thì nhìn thấy.']]],
        ['multiple_choice', 'shika-nai', $meaning, '{財布|さいふ}に {百円|ひゃくえん}しか ありません。', 'しか luôn đi với phủ định nhưng nghĩa là "chỉ có", kèm cảm giác ít.', [['Trong ví chỉ có 100 yên.', null], ['Trong ví không có 100 yên.', 'しか ～ない nghĩa là "chỉ có", không phải "không có".'], ['Trong ví có hơn 100 yên.', 'しか nhấn mạnh là ít, không hơn.']]],
        ['sentence_order', 'shika-nai', 'Sắp xếp thành câu "Tối qua tôi chỉ ngủ được 4 tiếng."', null, 'Số lượng + しか + động từ phủ định.', ['ゆうべは', '{四時間|よじかん}', 'しか', '{寝|ね}られませんでした']],
    ]],
    28 => ['nagara-shi', 'v-nagara', 'Bài 28: Vừa … vừa, và liệt kê lý do', 'ながら, thói quen với て います, し và それで.', [
        ['conjugation', 'v-nagara', 'Nối với ながら.', '{歩|ある}きます', 'Bỏ ます rồi thêm ながら.', ['{歩|ある}きながら']],
        ['multiple_choice', 'v-nagara', $meaning, '{音楽|おんがく}を {聞|き}きながら {宿題|しゅくだい}を します。', 'Việc chính đứng cuối câu: làm bài tập. Nghe nhạc là việc kèm.', [['Tôi vừa nghe nhạc vừa làm bài tập.', null], ['Tôi nghe nhạc xong mới làm bài tập.', 'Xong rồi mới làm là ～てから; ながら là cùng lúc.'], ['Tôi nghe nhạc vì có bài tập.', 'ながら không nói lý do.']]],
        ['fill_blank', 'vte-imasu-habit', 'Điền dạng đúng của {走|はし}ります: "Sáng nào tôi cũng chạy bộ." (thói quen)', '{毎朝|まいあさ}（　）います。', 'Thói quen lặp lại: thể て + います.', ['{走|はし}って']],
        ['grammar_comparison', 'shi-reasons', $pattern, 'この アパートは {駅|えき}から {近|ちか}い（　）、{家賃|やちん}も {安|やす}いです。', 'し liệt kê các điểm cùng chiều; も ở vế sau là dấu hiệu quen thuộc.', [['し', null], ['ながら', 'ながら nối hai hành động cùng lúc, không nối tính từ.'], ['か', 'か là "hoặc" hay dấu hỏi.']]],
        ['grammar_comparison', 'sorede', 'Chọn từ nối đúng.', '{昨日|きのう} {財布|さいふ}を なくしました。（　）、お{金|かね}が ありません。', 'Câu sau là hệ quả của câu trước nên dùng それで.', [['それで', null], ['でも', 'でも nối ý trái ngược; ở đây là hệ quả.'], ['それから', 'それから là "sau đó", chỉ thêm việc tiếp theo.']]],
        ['sentence_order', 'v-nagara', 'Sắp xếp thành câu "Anh ấy vừa đi làm vừa học đại học."', null, 'V1 ながら V2: việc chính ở cuối câu.', ['{彼|かれ}は', '{働|はたら}きながら', '{大学|だいがく}で', '{勉強|べんきょう}して います'], ['{彼|かれ}は{大学|だいがく}で{働|はたら}きながら{勉強|べんきょう}しています']],
    ]],
    29 => ['tu-dong-tha-dong', 'jidoushi-tadoushi', 'Bài 29: Tự động từ, tha động từ', 'Chọn đúng が hay を, tả trạng thái, và てしまいました.', [
        ['particle_select', 'jidoushi-tadoushi', $particle, 'ドア（　）{閉|し}まりました。', '{閉|し}まります là tự động từ: cửa tự đóng, đi với が.', [['が', null], ['を', 'を đi với tha động từ: ドアを {閉|し}めました.'], ['に', 'に không đánh dấu vật thay đổi.']]],
        ['grammar_comparison', 'jidoushi-tadoushi', $pattern, '{暗|くら}いですね。{電気|でんき}を（　）ください。', 'Có を và có người làm nên dùng tha động từ つけます.', [['つけて', null], ['ついて', 'つきます là tự động từ, đi với が: {電気|でんき}が つきます.'], ['{消|け}して', '{消|け}します là tắt; trời tối thì phải bật.']]],
        ['multiple_choice', 'vte-imasu-result', $meaning, '{袋|ふくろ}が {破|やぶ}れて います。', 'Tự động từ + て います: trạng thái còn lại sau thay đổi.', [['Cái túi đang bị rách.', null], ['Có người đang xé cái túi.', 'Đang xé là tha động từ với を: {袋|ふくろ}を {破|やぶ}って います.'], ['Cái túi sắp rách.', 'Sắp rách là {破|やぶ}れそうです.']]],
        ['conjugation', 'vte-shimaimashita', 'Viết thành "… mất rồi" với しまいました.', '{忘|わす}れます', 'Thể て + しまいました.', ['{忘|わす}れてしまいました']],
        ['fill_blank', 'vte-imasu-result', 'Điền dạng đúng của {開|あ}きます: "Cửa sổ đang mở."', '{窓|まど}が（　）います。', 'Tả trạng thái: {開|あ}いて います.', ['{開|あ}いて']],
        ['sentence_order', 'vte-shimaimashita', 'Sắp xếp thành câu "Tôi để quên ô trên tàu mất rồi."', null, 'てしまいました thêm cảm giác tiếc.', ['{電車|でんしゃ}に', '{傘|かさ}を', '{忘|わす}れて', 'しまいました'], ['{傘|かさ}を{電車|でんしゃ}に{忘|わす}れてしまいました']],
    ]],
    30 => ['te-arimasu-te-okimasu', 'vte-arimasu', 'Bài 30: Làm sẵn và để sẵn', 'Phân biệt てあります, ておきます, ています.', [
        ['grammar_comparison', 'vte-arimasu', $pattern, '{壁|かべ}に ポスターが {貼|は}って（　）。', '{貼|は}ります là tha động từ; vật đi với が và có người cố ý dán nên dùng て あります.', [['あります', null], ['います', 'Với tha động từ, て います là "đang dán" và cần người làm.'], ['おきます', 'て おきます là hành động chuẩn bị, vật đi với を.']]],
        ['grammar_comparison', 'vte-okimasu', $pattern, 'パーティーの まえに、{飲|の}み{物|もの}を {買|か}って（　）。', 'Chuẩn bị trước cho một việc: て おきます.', [['おきます', null], ['あります', 'て あります tả kết quả và vật đi với が.'], ['いません', 'Câu nói về việc chuẩn bị, không phải việc chưa làm.']]],
        ['conjugation', 'vte-okimasu', 'Viết thành "làm sẵn" với おきます.', '{調|しら}べます', 'Thể て + おきます.', ['{調|しら}べておきます']],
        ['particle_select', 'vte-arimasu', $particle, '{机|つくえ}の {上|うえ}に {辞書|じしょ}（　）{置|お}いて あります。', 'Với て あります, vật được đặt đi với が.', [['が', null], ['で', 'で chỉ nơi hành động hoặc công cụ.'], ['に', 'に đã dùng cho vị trí ({机|つくえ}の {上|うえ}に).']]],
        ['multiple_choice', 'mada-vte-imasu', $meaning, 'まだ {雨|あめ}が {降|ふ}って います。', 'まだ + て います (khẳng định): việc vẫn tiếp diễn.', [['Trời vẫn đang mưa.', null], ['Trời chưa mưa.', 'Chưa mưa là まだ {降|ふ}って いません (phủ định).'], ['Trời đã tạnh mưa.', 'Tạnh rồi là もう やみました.']]],
        ['sentence_order', 'vte-okimasu', 'Sắp xếp thành câu "Hãy đọc trước tài liệu này trước cuộc họp."', null, 'て おいて ください: nhờ làm trước để chuẩn bị.', ['{会議|かいぎ}の まえに', 'この {資料|しりょう}を', '{読|よ}んで', 'おいて ください'], ['この{資料|しりょう}を{会議|かいぎ}のまえに{読|よ}んでおいてください']],
    ]],
    31 => ['the-y-chi', 'v-volitional-form', 'Bài 31: Ý định và kế hoạch', 'Thể ý chí, つもり, 予定 và まだ ～ていません.', [
        ['conjugation', 'v-volitional-form', 'Chia sang thể ý chí.', '{飲|の}みます', 'Nhóm I: đuôi み → も rồi thêm う.', ['{飲|の}もう']],
        ['conjugation', 'v-volitional-form', 'Chia sang thể ý chí.', '{始|はじ}めます', 'Nhóm II: bỏ ます, thêm よう.', ['{始|はじ}めよう']],
        ['fill_blank', 'v-you-to-omotte-imasu', 'Điền trợ từ: "Tôi định đi du học."', '{留学|りゅうがく}しよう（　）{思|おも}って います。', 'Nội dung suy nghĩ được trích bằng と.', ['と']],
        ['grammar_comparison', 'v-tsumori-desu', $pattern, '{来年|らいねん} {結婚|けっこん}（　）つもりです。', 'つもり đi sau thể từ điển hoặc thể ない.', [['する', null], ['しよう', 'Thể ý chí đi với と {思|おも}って います, không đi với つもり.'], ['します', 'Trước つもり phải là thể thông thường.']]],
        ['grammar_comparison', 'mada-vte-imasen', $pattern, 'レポートは もう {書|か}きましたか。…いいえ、まだ（　）。', 'Việc chưa xong tính đến bây giờ: まだ ～て いません.', [['{書|か}いて いません', null], ['{書|か}きませんでした', 'Đây là "đã không viết" trong quá khứ; với まだ phải dùng て いません.'], ['{書|か}いて います', 'Khẳng định nghĩa là "vẫn đang viết", không khớp với いいえ.']]],
        ['sentence_order', 'yotei-desu', 'Sắp xếp thành câu "Hội nghị dự kiến kết thúc lúc 5 giờ."', null, 'Thể từ điển + {予定|よてい}です.', ['{会議|かいぎ}は', '{五時|ごじ}に', '{終|お}わる', '{予定|よてい}です'], ['{五時|ごじ}に{会議|かいぎ}は{終|お}わる{予定|よてい}です']],
    ]],
    32 => ['khuyen-va-doan', 'hou-ga-ii-desu', 'Bài 32: Lời khuyên và phỏng đoán', 'ほうがいいです, でしょう, かもしれません.', [
        ['fill_blank', 'hou-ga-ii-desu', 'Điền dạng đúng của {寝|ね}ます: "Nên ngủ sớm thì hơn."', '{早|はや}く（　）ほうが いいですよ。', 'Khuyên nên làm: thể た + ほうが いいです.', ['{寝|ね}た']],
        ['fill_blank', 'hou-ga-ii-desu', 'Điền dạng đúng của {飲|の}みます: "Không nên uống rượu thì hơn."', 'お{酒|さけ}を（　）ほうが いいです。', 'Khuyên không nên: thể ない + ほうが いいです.', ['{飲|の}まない']],
        ['multiple_choice', 'kamo-shiremasen', $meaning, 'あしたは {雪|ゆき}が {降|ふ}るかも しれません。', 'かも しれません: có khả năng, nhưng không chắc.', [['Ngày mai có thể tuyết sẽ rơi.', null], ['Ngày mai chắc chắn tuyết rơi.', 'かも しれません chỉ là khả năng, độ chắc chắn thấp.'], ['Tôi không biết ngày mai có tuyết.', 'しれません ở đây nằm trong mẫu cố định, không phải "không biết".']]],
        ['grammar_comparison', 'deshou-prediction', $pattern, 'あしたは {天気|てんき}が いい（　）。{天気予報|てんきよほう}で {見|み}ました。', 'Dự đoán có cơ sở, khá chắc: でしょう.', [['でしょう', null], ['ほうが いいです', 'Đây là lời khuyên, không phải dự đoán.'], ['つもりです', 'つもり là ý định của người, thời tiết không có ý định.']]],
        ['conjugation', 'kamo-shiremasen', 'Viết thành "có thể là …" với かもしれません.', '{病気|びょうき}です', 'Danh từ bỏ です, thêm かも しれません trực tiếp.', ['{病気|びょうき}かもしれません']],
        ['error_identification', 'hou-ga-ii-desu', $wrong, 'そんなに {無理|むり}を しなかった ほうが いいです。', 'Khuyên không nên dùng thể ない: {無理|むり}を しない ほうが いいです.', [['そんなに', 'Phần này đúng: "đến mức đó".'], ['{無理|むり}を', 'Phần này đúng: {無理|むり}を します là "làm quá sức".'], ['しなかった', null], ['ほうが いいです', 'Phần này đúng: mẫu khuyên nhủ.']]],
    ]],
    33 => ['menh-lenh-nhan-loi', 'v-imperative-form', 'Bài 33: Mệnh lệnh, biển báo, nhắn lời', 'Hiểu thể mệnh lệnh, cấm đoán và chuyển lời.', [
        ['conjugation', 'v-imperative-form', 'Chia sang thể mệnh lệnh.', '{止|と}まります', 'Nhóm I: đuôi り → れ.', ['{止|と}まれ']],
        ['conjugation', 'v-prohibitive-form', 'Chia sang thể cấm đoán.', '{触|さわ}ります', 'Thể từ điển + な.', ['{触|さわ}るな']],
        ['multiple_choice', 'v-prohibitive-form', 'Biển báo này nghĩa là gì?', '{入|はい}るな', 'Thể từ điển + な: cấm.', [['Cấm vào', null], ['Hãy vào', 'Hãy vào là {入|はい}れ hoặc お{入|はい}りください.'], ['Lối vào', 'Lối vào là {入口|いりぐち}.']]],
        ['particle_select', 'to-yomimasu-to-kaite-arimasu', $particle, 'この {漢字|かんじ}は {何|なん}（　）{読|よ}みますか。', 'Nội dung đọc hoặc viết được trích bằng と.', [['と', null], ['を', 'を {読|よ}みます là "đọc cái gì"; hỏi cách đọc phải dùng と.'], ['が', 'が không trích nội dung.']]],
        ['grammar_comparison', 'to-itte-imashita', 'Chọn câu chuyển lời đúng.', 'リンさんは「あした {休|やす}みます」と（　）。', 'Kể lại lời người thứ ba: と {言|い}って いました.', [['{言|い}って いました', null], ['{言|い}って ください', 'Đây là lời nhờ, không phải kể lại.'], ['{言|い}いましょう', 'Đây là lời rủ cùng nói.']]],
        ['sentence_order', 'to-iu-imi-desu', 'Sắp xếp thành câu "Biển này có nghĩa là không được đỗ xe."', null, 'X は Y と いう {意味|いみ}です: giải thích ý nghĩa.', ['この マークは', '{車|くるま}を {止|と}めるな', 'と いう', '{意味|いみ}です']],
    ]],
    34 => ['toori-ato-de', 'toori-ni', 'Bài 34: Làm đúng theo, làm sau khi', 'とおりに, あとで, て／ないで.', [
        ['fill_blank', 'toori-ni', 'Điền dạng đúng của {言|い}います: "Hãy viết đúng như tôi vừa nói."', '{今|いま} わたしが（　）とおりに、{書|か}いて ください。', 'Việc đã nói xong nên dùng thể た.', ['{言|い}った']],
        ['particle_select', 'toori-ni', $particle, '{説明書|せつめいしょ}（　）とおりに、{組|く}み{立|た}てました。', 'Danh từ nối với とおりに bằng の.', [['の', null], ['を', 'とおり là danh từ nên danh từ trước nó cần の.'], ['が', 'Danh từ bổ nghĩa cho とおり phải dùng の.']]],
        ['fill_blank', 'ato-de-clause', 'Điền dạng đúng của {食|た}べます: "Ăn xong rồi tôi sẽ đánh răng."', 'ごはんを（　）あとで、{歯|は}を {磨|みが}きます。', 'Trước あとで luôn là thể た.', ['{食|た}べた']],
        ['grammar_comparison', 'vte-vnaide-v2', $pattern, '{朝|あさ}ごはんを（　）{学校|がっこう}へ {行|い}きました。おなかが すきました。', 'Không làm V1 mà làm V2: V ないで.', [['{食|た}べないで', null], ['{食|た}べて', 'Nếu đã ăn thì không đói ngay.'], ['{食|た}べながら', 'ながら là vừa ăn vừa đi.']]],
        ['multiple_choice', 'ato-de-clause', $meaning, '{会議|かいぎ}の あとで、{電話|でんわ}します。', 'N の あとで: sau N.', [['Họp xong tôi sẽ gọi điện.', null], ['Trước khi họp tôi sẽ gọi điện.', 'Trước khi là の まえに.'], ['Tôi gọi điện trong lúc họp.', 'Trong lúc họp là {会議|かいぎ}ちゅうに.']]],
        ['sentence_order', 'vte-vnaide-v2', 'Sắp xếp thành câu "Tôi uống cà phê không cho đường."', null, 'V ないで mô tả cách làm việc sau.', ['{砂糖|さとう}を', '{入|い}れないで', 'コーヒーを', '{飲|の}みます'], ['コーヒーを{砂糖|さとう}を{入|い}れないで{飲|の}みます']],
    ]],
    35 => ['dieu-kien-ba', 'v-ba-form', 'Bài 35: Câu điều kiện ～ば', 'Chia thể ば, なら và ～ば～ほど.', [
        ['conjugation', 'v-ba-form', 'Chia sang thể điều kiện ～ば.', '{押|お}します', 'Nhóm I: đuôi し → せ rồi thêm ば.', ['{押|お}せば']],
        ['conjugation', 'v-ba-form', 'Chia sang thể điều kiện ～ば.', 'いいです', 'Ngoại lệ: いい → よければ.', ['よければ']],
        ['grammar_comparison', 'n-nara', $pattern, 'いい {病院|びょういん}を {知|し}りませんか。…{歯医者|はいしゃ}（　）、さくら{病院|びょういん}が いいですよ。', 'Giới hạn chủ đề vừa được nhắc: N なら.', [['なら', null], ['ば', 'ば không gắn trực tiếp vào danh từ.'], ['より', 'より là so sánh "hơn".']]],
        ['fill_blank', 'ba-hodo', 'Điền dạng đúng của {練習|れんしゅう}します: "Càng luyện tập càng giỏi."', '（　）する ほど、{上手|じょうず}に なります。', 'V ば V る ほど, và します → すれば.', ['{練習|れんしゅう}すれば']],
        ['multiple_choice', 'ba-ii-desu-ka', $meaning, 'いつまでに {返|かえ}せば いいですか。', 'Từ để hỏi + V ば いいですか: xin chỉ dẫn.', [['Tôi cần trả trước khi nào?', null], ['Anh trả khi nào cũng được.', 'Đây là câu hỏi có か, không phải lời cho phép.'], ['Anh đã trả khi nào?', 'Câu không ở quá khứ.']]],
        ['sentence_order', 'v-ba-form', 'Sắp xếp thành câu "Nếu thời tiết đẹp, tôi sẽ đi dạo ở công viên."', null, 'いい → よければ. Vế điều kiện đứng trước.', ['{天気|てんき}が', 'よければ', '{公園|こうえん}を', '{散歩|さんぽ}します']],
    ]],
    36 => ['you-ni', 'you-ni-goal', 'Bài 36: ～ように', 'Mục tiêu, thay đổi và thói quen cố giữ.', [
        ['grammar_comparison', 'you-ni-goal', $pattern, '{日本語|にほんご}が（　）ように、{毎日|まいにち} {練習|れんしゅう}します。', 'Trước ように là trạng thái mong đạt: dạng khả năng.', [['{話|はな}せる', null], ['{話|はな}す', 'Hành động có ý chí đi với ために; với が phải là dạng khả năng.'], ['{話|はな}そう', 'Thể ý chí đi với と {思|おも}います.']]],
        ['fill_blank', 'you-ni-goal', 'Điền dạng đúng của {忘|わす}れます: "Tôi ghi lại để khỏi quên."', '（　）ように、メモして おきます。', 'Mục tiêu phủ định: thể ない + ように.', ['{忘|わす}れない']],
        ['multiple_choice', 'you-ni-narimashita', $meaning, '{泳|およ}げるように なりました。', 'V khả năng + ように なりました: trước không làm được, nay được.', [['Tôi đã biết bơi rồi (trước đây không biết).', null], ['Tôi quyết định đi bơi.', 'Quyết định không dùng ように なりました.'], ['Tôi cố gắng đi bơi đều đặn.', 'Cố gắng giữ thói quen là ように して います.']]],
        ['grammar_comparison', 'you-ni-shite-imasu', $pattern, '{健康|けんこう}の ために、{野菜|やさい}を {食|た}べるように（　）。', 'Cố giữ thói quen: ように して います.', [['して います', null], ['なりました', 'Với ý "cố gắng vì sức khỏe" cần して います; なりました chỉ nói sự thay đổi.'], ['あります', 'Không có mẫu ように あります.']]],
        ['conjugation', 'you-ni-narimashita', 'Viết thành "đã trở nên đọc được" (dùng thể khả năng + ようになりました).', '{読|よ}みます', '{読|よ}みます → {読|よ}める → {読|よ}めるように なりました.', ['{読|よ}めるようになりました']],
        ['sentence_order', 'you-ni-shite-imasu', 'Sắp xếp thành câu "Tôi cố gắng không ăn đồ ngọt."', null, 'V ない + ように して います: cố tránh.', ['{甘|あま}い {物|もの}を', '{食|た}べない', 'ように', 'して います']],
    ]],
    37 => ['the-bi-dong', 'v-passive-direct', 'Bài 37: Thể bị động', 'Chia thể bị động và xác định ai làm, ai chịu.', [
        ['conjugation', 'v-passive-direct', 'Chia sang thể bị động (lịch sự).', '{呼|よ}びます', 'Nhóm I: đuôi び → ば rồi thêm れます.', ['{呼|よ}ばれます']],
        ['conjugation', 'v-passive-direct', 'Chia sang thể bị động (lịch sự).', '{言|い}います', 'Đuôi い đổi thành わ: {言|い}われます.', ['{言|い}われます']],
        ['particle_select', 'v-passive-direct', $particle, 'わたしは {母|はは}（　）{叱|しか}られました。', 'Người làm hành động trong câu bị động đi với に.', [['に', null], ['を', 'を đánh dấu thứ bị tác động, không phải người làm.'], ['が', 'Chủ đề là わたし; người mắng đi với に.']]],
        ['multiple_choice', 'v-passive-direct', $meaning, '{弟|おとうと}は {犬|いぬ}に かまれました。', 'Người chịu đi với は, kẻ làm đi với に.', [['Em trai tôi bị chó cắn.', null], ['Em trai tôi cắn con chó.', 'Động từ ở thể bị động nên em trai là người chịu.'], ['Con chó bị em trai tôi đánh.', 'Chủ đề của câu là em trai, và かみます là "cắn".']]],
        ['error_identification', 'passive-possession', $wrong, 'わたしの {足|あし}は となりの {人|ひと}に {踏|ふ}まれました。', 'Khi đồ vật hay bộ phận cơ thể bị tác động, người là chủ đề: わたしは となりの {人|ひと}に {足|あし}を {踏|ふ}まれました.', [['わたしの {足|あし}は', null], ['となりの {人|ひと}に', 'Phần này đúng: người giẫm đi với に.'], ['{踏|ふ}まれました', 'Phần này đúng: thể bị động của {踏|ふ}みます.']]],
        ['sentence_order', 'passive-objective', 'Sắp xếp thành câu "Ngôi chùa này được xây cách đây 500 năm."', null, 'Nói khách quan về sự vật: N は V bị động, không cần nêu người làm.', ['この お{寺|てら}は', '{五百年|ごひゃくねん}まえに', '{建|た}てられました'], ['{五百年|ごひゃくねん}まえにこのお{寺|てら}は{建|た}てられました']],
    ]],
    38 => ['danh-tu-hoa-no', 'v-no-wa-adj', 'Bài 38: Biến hành động thành danh từ với の', 'のは, のが, のを và ～のは N です.', [
        ['grammar_comparison', 'v-no-wa-adj', $pattern, '{朝|あさ} {早|はや}く {起|お}きる（　）{気持|きも}ちが いいです。', 'の biến động từ thành danh từ, は đánh dấu chủ đề.', [['のは', null], ['は', 'は không gắn trực tiếp vào động từ thể từ điển.'], ['ものは', 'もの là đồ vật, không phải việc làm.']]],
        ['particle_select', 'v-no-ga-adj', $particle, '{父|ちち}は {料理|りょうり}を {作|つく}るの（　）{上手|じょうず}です。', '{上手|じょうず}, {好|す}き, {速|はや}い đi với が.', [['が', null], ['を', '{上手|じょうず}です là tính từ, không nhận を.'], ['に', 'に không đánh dấu việc mình giỏi.']]],
        ['particle_select', 'v-no-o-wasuremashita', $particle, '{窓|まど}を {閉|し}めるの（　）{忘|わす}れました。', 'Việc bị quên là tân ngữ của {忘|わす}れます nên dùng を.', [['を', null], ['が', '{忘|わす}れます là tha động từ, cần を.'], ['で', 'で chỉ nơi chốn hoặc công cụ.']]],
        ['multiple_choice', 'v-no-o-wasuremashita', $meaning, 'あした {会議|かいぎ}が あるのを {知|し}って いますか。', 'Cả mệnh đề + の là nội dung của {知|し}って います.', [['Anh có biết mai có họp không?', null], ['Anh có biết mai họp ở đâu không?', 'Câu không có từ hỏi nơi chốn.'], ['Mai anh có đi họp không?', 'Câu hỏi về việc biết, không hỏi về việc đi.']]],
        ['multiple_choice', 'no-wa-n-desu', $meaning, 'わたしが {生|う}まれたのは {小|ちい}さな {村|むら}です。', '～のは N です nhấn mạnh N.', [['Nơi tôi sinh ra là một ngôi làng nhỏ.', null], ['Tôi muốn sống ở một ngôi làng nhỏ.', 'Câu nói nơi sinh ra, không nói mong muốn.'], ['Tôi sinh ra khi ngôi làng còn nhỏ.', '{小|ちい}さな bổ nghĩa cho làng; câu không có ý "khi".']]],
        ['sentence_order', 'v-no-ga-adj', 'Sắp xếp thành câu "Con gái tôi nói nhanh."', null, 'N は V るのが Adj です: cách làm việc đó.', ['{娘|むすめ}は', '{話|はな}すのが', '{速|はや}いです']],
    ]],
    39 => ['ly-do-te-node', 'node-reason', 'Bài 39: Nêu lý do với て và ので', 'Nguyên nhân dẫn đến cảm xúc, và xin phép lịch sự.', [
        ['fill_blank', 'te-de-cause', 'Điền dạng đúng của {聞|き}きます: "Nghe tin đó xong tôi yên tâm."', 'その ニュースを（　）、{安心|あんしん}しました。', 'Nguyên nhân ở thể て, kết quả là cảm xúc.', ['{聞|き}いて']],
        ['conjugation', 'te-de-cause', 'Chia sang dạng nối chỉ nguyên nhân "vì không … được".', '{行|い}けません', 'Thể ない đổi い thành くて: {行|い}けなくて.', ['{行|い}けなくて']],
        ['grammar_comparison', 'node-reason', $pattern, '{今日|きょう}は {娘|むすめ}の {誕生日|たんじょうび}（　）、{早|はや}く {帰|かえ}っても いいですか。', 'Xin phép ở vế sau và danh từ ở vế trước: なので.', [['なので', null], ['ので', 'Sau danh từ cần な: なので.'], ['で', 'で chỉ nguyên nhân không dùng khi vế sau là xin phép.']]],
        ['particle_select', 'te-de-cause', $particle, '{地震|じしん}（　）ビルが {倒|たお}れました。', 'Danh từ chỉ nguyên nhân (thiên tai, tai nạn) đi với で.', [['で', null], ['を', '{倒|たお}れます là tự động từ, không có tân ngữ.'], ['に', 'Nguyên nhân là danh từ thì dùng で.']]],
        ['multiple_choice', 'tochuu-de', $meaning, '{会社|かいしゃ}へ {行|い}く {途中|とちゅう}で、{友達|ともだち}に {会|あ}いました。', 'V る + {途中|とちゅう}で: trên đường, giữa chừng.', [['Trên đường đến công ty tôi gặp bạn.', null], ['Tôi gặp bạn ở công ty.', '{途中|とちゅう} là giữa đường, chưa tới nơi.'], ['Tôi đến công ty cùng bạn.', '{友達|ともだち}に {会|あ}いました là gặp, không phải đi cùng.']]],
        ['sentence_order', 'node-reason', 'Sắp xếp thành câu "Vì có việc bận nên tôi xin phép về trước."', null, 'Thể thông thường + ので, vế sau là lời xin phép.', ['{用事|ようじ}が', 'あるので', 'お{先|さき}に', '{失礼|しつれい}します']],
    ]],
    40 => ['cau-hoi-long', 'embedded-question-ka', 'Bài 40: Câu hỏi lồng và ～てみます', 'か, かどうか, てみます và ～さ.', [
        ['grammar_comparison', 'ka-dou-ka', $pattern, 'パーティーに {行|い}ける（　）、まだ わかりません。', 'Không có từ để hỏi nên dùng か どうか.', [['か どうか', null], ['と', 'と trích lời nói hoặc suy nghĩ, không dùng cho điều chưa biết.'], ['のに', 'のに là "vậy mà".']]],
        ['grammar_comparison', 'embedded-question-ka', $pattern, 'どこで {買|か}った（　）、{忘|わす}れました。', 'Đã có từ để hỏi どこ nên chỉ dùng か.', [['か', null], ['か どうか', 'か どうか dùng khi không có từ để hỏi.'], ['ので', 'ので chỉ lý do.']]],
        ['conjugation', 'vte-mimasu', 'Viết thành "mặc thử" với みます.', '{着|き}ます', 'Thể て + みます.', ['{着|き}てみます']],
        ['conjugation', 'adj-sa-noun', 'Đổi tính từ thành danh từ chỉ mức độ.', '{高|たか}い', 'Bỏ い, thêm さ: chiều cao.', ['{高|たか}さ']],
        ['multiple_choice', 'vte-mimasu', $meaning, '{新|あたら}しい {店|みせ}に {行|い}って みませんか。', 'て みます: làm thử để biết thế nào.', [['Mình đi thử quán mới nhé?', null], ['Anh đã đi quán mới chưa?', '～ませんか ở đây là lời rủ, không hỏi việc đã qua.'], ['Anh có nhìn thấy quán mới không?', 'みます sau thể て không còn nghĩa "nhìn".']]],
        ['sentence_order', 'ka-dou-ka', 'Sắp xếp thành câu "Hãy kiểm tra xem có lỗi hay không."', null, 'Thể thông thường + か どうか + câu chính.', ['{間違|まちが}いが', 'ないか', 'どうか', '{調|しら}べて ください']],
    ]],
    41 => ['cho-nhan-kinh-ngu', 'itadakimasu-kudasaimasu', 'Bài 41: Cho và nhận với người trên', 'いただきます, くださいます, やります.', [
        ['grammar_comparison', 'itadakimasu-kudasaimasu', $pattern, 'わたしは {社長|しゃちょう}に お{土産|みやげ}を（　）。', 'Tôi là người nhận, người cho (に) là người trên: いただきます.', [['いただきました', null], ['くださいました', 'Với くださいます, người cho là chủ ngữ: {社長|しゃちょう}が くださいました.'], ['やりました', 'やります dùng khi mình cho người dưới, con vật, cây cối.']]],
        ['particle_select', 'itadakimasu-kudasaimasu', $particle, '{先生|せんせい}（　）わたしに {本|ほん}を くださいました。', 'Người cho là chủ ngữ của くださいます.', [['が', null], ['に', 'に đã đánh dấu người nhận (わたしに).'], ['を', 'を đã đánh dấu vật được cho.']]],
        ['grammar_comparison', 'yarimasu-give', $pattern, '{毎朝|まいあさ} {花|はな}に {水|みず}を（　）。', 'Cho cây, con vật: やります.', [['やります', null], ['くださいます', 'くださいます là người trên cho tôi.'], ['いただきます', 'いただきます là nhận từ người trên.']]],
        ['fill_blank', 'vte-itadakimasu', 'Điền dạng đúng của {教|おし}えます: "Tôi được cô giáo dạy thư pháp."', '{先生|せんせい}に {書道|しょどう}を（　）いただきました。', 'Thể て + いただきます: được người trên làm cho.', ['{教|おし}えて']],
        ['multiple_choice', 'vte-itadakimasu', $meaning, '{部長|ぶちょう}が {駅|えき}まで {送|おく}って くださいました。', 'Người làm là chủ ngữ với が, lợi ích về phía tôi.', [['Trưởng phòng đã đưa tôi ra ga.', null], ['Tôi đã đưa trưởng phòng ra ga.', 'くださいました: người trên làm cho tôi, không phải ngược lại.'], ['Trưởng phòng nhờ tôi ra ga.', 'Không có ý nhờ; {送|おく}ります là đưa tiễn.']]],
        ['sentence_order', 'vte-kudasaimasen-ka', 'Sắp xếp thành câu "Anh có thể giải thích lại một lần nữa giúp tôi không ạ?"', null, 'V て くださいませんか: nhờ lịch sự.', ['もう {一度|いちど}', '{説明|せつめい}して', 'くださいませんか']],
    ]],
    42 => ['muc-dich-tame-ni', 'tame-ni-purpose', 'Bài 42: Mục đích và công dụng', 'ために, のに và số lượng với も.', [
        ['grammar_comparison', 'tame-ni-purpose', $pattern, '{家|いえ}を {買|か}う（　）、{貯金|ちょきん}して います。', 'Mục đích là việc có ý chí, cùng chủ ngữ: ために.', [['ために', null], ['ように', 'ように đi với thể khả năng, thể ない hoặc động từ không theo ý chí.'], ['ながら', 'ながら là cùng lúc và gắn vào gốc ます.']]],
        ['particle_select', 'tame-ni-purpose', $particle, '{家族|かぞく}（　）ために、{働|はたら}きます。', 'Danh từ + の ために.', [['の', null], ['を', 'ため là danh từ nên cần の.'], ['に', 'に đứng sau ため, không đứng trước.']]],
        ['grammar_comparison', 'noni-use', $pattern, 'この はさみは {花|はな}を {切|き}る（　）{使|つか}います。', 'Nói công dụng: V る のに {使|つか}います.', [['のに', null], ['のを', '{使|つか}います ở đây cần に chỉ mục đích sử dụng.'], ['のは', 'のは làm chủ đề, không chỉ công dụng.']]],
        ['multiple_choice', 'quantity-mo-wa', $meaning, '{駅|えき}まで {一時間|いちじかん}も かかりました。', 'Số lượng + も: nhiều hơn mong đợi.', [['Ra ga mất tận một tiếng.', null], ['Ra ga chỉ mất một tiếng.', 'Chỉ là だけ hoặc しか; も nhấn mạnh là nhiều.'], ['Ra ga cũng mất một tiếng, như lần trước.', 'も sau số lượng nghĩa là "tận", không phải "cũng".']]],
        ['grammar_comparison', 'quantity-mo-wa', $pattern, '{結婚式|けっこんしき}を するのに {百万円|ひゃくまんえん}（　）{必要|ひつよう}です。', 'Số lượng + は: ít nhất cũng phải.', [['は', null], ['で', 'で không mang nghĩa "ít nhất" ở đây.'], ['を', '{必要|ひつよう}です là tính từ, không nhận を.']]],
        ['sentence_order', 'tame-ni-purpose', 'Sắp xếp thành câu "Tôi học để trở thành bác sĩ."', null, 'V る ために V2.', ['{医者|いしゃ}に', 'なる', 'ために', '{勉強|べんきょう}して います']],
    ]],
    43 => ['sou-desu-trong', 'sou-desu-appearance', 'Bài 43: Trông có vẻ, sắp xảy ra', 'そうです và てきます.', [
        ['conjugation', 'sou-desu-appearance', 'Viết thành "trông có vẻ …" với そうです.', 'おいしいです', 'Tính từ い: bỏ い, thêm そうです.', ['おいしそうです']],
        ['conjugation', 'sou-desu-appearance', 'Viết thành "trông có vẻ …" với そうです.', 'いいです', 'Ngoại lệ: いい → よさそうです.', ['よさそうです', '{良|よ}さそうです']],
        ['conjugation', 'v-sou-desu-imminent', 'Viết thành "sắp …" với そうです.', '{雨|あめ}が {降|ふ}ります', 'Bỏ ます, thêm そうです.', ['{雨|あめ}が{降|ふ}りそうです']],
        ['multiple_choice', 'v-sou-desu-imminent', $meaning, 'シャツの ボタンが {取|と}れそうです。', 'V ます + そうです: dấu hiệu sắp xảy ra.', [['Cúc áo sơ mi sắp tuột.', null], ['Cúc áo sơ mi đã tuột.', 'Đã tuột là {取|と}れました hoặc {取|と}れて います.'], ['Nghe nói cúc áo sơ mi bị tuột.', 'Nghe nói dùng thể thông thường: {取|と}れたそうです.']]],
        ['grammar_comparison', 'vte-kimasu', $pattern, 'ちょっと {切符|きっぷ}を {買|か}って（　）から、ここで {待|ま}って いて ください。', 'Đi làm rồi quay lại: て きます.', [['きます', null], ['いきます', 'Người nói sẽ quay lại chỗ này nên dùng きます.'], ['あります', 'て あります tả kết quả để sẵn.']]],
        ['error_identification', 'sou-desu-appearance', $wrong, 'あの {人|ひと}は とても {親切|しんせつ}なそうです。', 'Tính từ な nối thẳng với そうです: {親切|しんせつ}そうです.', [['あの {人|ひと}は', 'Phần này đúng: chủ đề của câu.'], ['とても', 'Phần này đúng: trạng từ mức độ.'], ['{親切|しんせつ}な', null], ['そうです', 'Phần này đúng: "trông có vẻ".']]],
    ]],
    44 => ['sugi-yasui-nikui', 'sugimasu', 'Bài 44: Quá mức, dễ và khó', 'すぎます, やすい, にくい, ～くします.', [
        ['conjugation', 'sugimasu', 'Viết thành "… quá nhiều" với すぎます.', '{食|た}べます', 'Bỏ ます, thêm すぎます.', ['{食|た}べすぎます', '{食|た}べ{過|す}ぎます']],
        ['conjugation', 'sugimasu', 'Viết thành "quá …" với すぎます.', '{高|たか}いです', 'Tính từ い: bỏ い, thêm すぎます.', ['{高|たか}すぎます', '{高|たか}{過|す}ぎます']],
        ['grammar_comparison', 'yasui-nikui', $pattern, 'この {薬|くすり}は {苦|にが}くて、{飲|の}み（　）です。', 'Đắng nên khó uống: にくい.', [['にくい', null], ['やすい', 'やすい là dễ; thuốc đắng thì khó uống.'], ['すぎ', 'すぎ là quá mức, không hợp với lý do "đắng".']]],
        ['grammar_comparison', 'ku-ni-shimasu', $pattern, '{音|おと}が うるさいです。もう {少|すこ}し {小|ちい}さく（　）ください。', 'Người nghe chủ động làm thay đổi: A く します.', [['して', null], ['なって', 'なります là tự thay đổi; nhờ người làm phải dùng します.'], ['すぎて', 'すぎます là quá mức.']]],
        ['conjugation', 'adj-adverb', 'Đổi thành trạng từ: "viết … một cách cẩn thận".', '{丁寧|ていねい}な', 'Tính từ な: đổi な thành に.', ['{丁寧|ていねい}に']],
        ['sentence_order', 'ku-ni-shimasu', 'Sắp xếp thành câu "Tôi đã cắt tóc ngắn đi."', null, 'N を A く します: làm cho thay đổi.', ['{髪|かみ}を', '{短|みじか}く', 'しました']],
    ]],
    45 => ['baai-noni', 'noni-although', 'Bài 45: Trường hợp và điều trái mong đợi', '場合は và のに.', [
        ['particle_select', 'baai-wa', $particle, '{火事|かじ}（　）{場合|ばあい}は、119{番|ばん}に {電話|でんわ}して ください。', 'Danh từ + の {場合|ばあい}は.', [['の', null], ['な', 'な dùng cho tính từ な, còn {火事|かじ} là danh từ.'], ['が', '{場合|ばあい} là danh từ nên cần の để nối.']]],
        ['fill_blank', 'baai-wa', 'Điền dạng đúng của {遅|おく}れます (khẳng định, chưa xảy ra): "Trường hợp đến muộn, hãy gọi điện."', '{時間|じかん}に（　）{場合|ばあい}は、{連絡|れんらく}して ください。', 'Trước {場合|ばあい} dùng thể thông thường.', ['{遅|おく}れる']],
        ['grammar_comparison', 'noni-although', $pattern, '{約束|やくそく}を した（　）、{彼女|かのじょ}は {来|き}ませんでした。', 'Kết quả trái mong đợi, kèm cảm giác trách móc: のに.', [['のに', null], ['ので', 'ので là lý do; đã hẹn không phải lý do để không đến.'], ['ために', 'ために là mục đích hoặc lợi ích.']]],
        ['fill_blank', 'noni-although', 'Điền một chữ: "Hôm nay là chủ nhật vậy mà vẫn phải làm việc."', '{今日|きょう}は {日曜日|にちようび}（　）のに、{働|はたら}かなければ なりません。', 'Danh từ + な + のに.', ['な']],
        ['multiple_choice', 'noni-although', $meaning, '{薬|くすり}を {飲|の}んだのに、{熱|ねつ}が {下|さ}がりません。', 'のに nối hai điều trái với mong đợi.', [['Đã uống thuốc mà sốt vẫn không hạ.', null], ['Vì uống thuốc nên không còn sốt.', 'Câu nói sốt không hạ, và のに không phải "vì".'], ['Nếu uống thuốc thì sốt sẽ hạ.', 'Đây là việc đã xảy ra, không phải điều kiện.']]],
        ['sentence_order', 'baai-wa', 'Sắp xếp thành câu "Trường hợp làm mất thẻ, hãy liên lạc ngay."', null, 'Thể た + {場合|ばあい}は: khi việc đó đã xảy ra.', ['カードを', 'なくした', '{場合|ばあい}は', 'すぐ {連絡|れんらく}して ください']],
    ]],
    46 => ['tokoro-bakari-hazu', 'tokoro-desu', 'Bài 46: Sắp, đang, vừa mới', 'ところです, たばかりです, はずです.', [
        ['grammar_comparison', 'tokoro-desu', $pattern, 'もう {食|た}べましたか。…いいえ、{今|いま}から（　）ところです。', '{今|いま}から cho biết sắp làm: thể từ điển + ところ.', [['{食|た}べる', null], ['{食|た}べた', 'Thể た là vừa làm xong, trái với いいえ.'], ['{食|た}べて いる', 'Đang ăn thì đi với {今|いま}, không đi với {今|いま}から.']]],
        ['fill_blank', 'tokoro-desu', 'Điền dạng đúng của {調|しら}べます: "Tôi đang tra đây."', '{今|いま}（　）いる ところです。', 'て いる ところ: đang giữa chừng.', ['{調|しら}べて']],
        ['conjugation', 'ta-bakari-desu', 'Viết thành "vừa mới …" với ばかりです.', '{日本|にほん}へ {来|き}ます', 'Thể た + ばかりです: {来|き}た ばかりです.', ['{日本|にほん}へ{来|き}たばかりです', '{日本|にほん}に{来|き}たばかりです']],
        ['grammar_comparison', 'ta-bakari-desu', $pattern, '{先月|せんげつ} {会社|かいしゃ}に {入|はい}った（　）です。', 'Một tháng vẫn có thể thấy là "mới": ばかり theo cảm nhận của người nói.', [['ばかり', null], ['ところ', 'た ところ chỉ dùng ngay sau khi xong, không dùng cho một tháng trước.'], ['つもり', 'つもり đi với thể từ điển hoặc thể ない, chỉ ý định.']]],
        ['multiple_choice', 'hazu-desu', $meaning, 'リンさんは {今日|きょう} {来|く}るはずです。', 'はず: suy luận có căn cứ, khá chắc.', [['Chắc chắn hôm nay chị Linh sẽ đến (tôi có căn cứ).', null], ['Chị Linh phải đến hôm nay (bắt buộc).', 'Bắt buộc là なければ なりません.'], ['Chị Linh định hôm nay đến.', 'Ý định là つもり; はず là suy luận của người nói.']]],
        ['sentence_order', 'hazu-desu', 'Sắp xếp thành câu "Anh ấy chắc là biết tiếng Nhật."', null, 'Thể thông thường + はずです.', ['{彼|かれ}は', '{日本語|にほんご}が', 'わかる', 'はずです']],
    ]],
    47 => ['nghe-noi-hinh-nhu', 'sou-desu-hearsay', 'Bài 47: Nghe nói và hình như', 'そうです (nghe nói), ようです, がします.', [
        ['grammar_comparison', 'sou-desu-hearsay', $pattern, '{天気予報|てんきよほう}に よると、あしたは {寒|さむ}い（　）。', 'Có nguồn tin nên là nghe nói: thể thông thường + そうです.', [['そうです', null], ['つもりです', 'つもり là ý định của người.'], ['ところです', 'ところ chỉ thời điểm của hành động.']]],
        ['conjugation', 'sou-desu-hearsay', 'Viết thành "nghe nói …" với そうです.', '{便利|べんり}です', 'Tính từ な giữ だ: {便利|べんり}だそうです. Bỏ だ sẽ thành "trông tiện".', ['{便利|べんり}だそうです']],
        ['particle_select', 'you-desu', $particle, '{部屋|へや}の {電気|でんき}が {消|き}えて います。{留守|るす}（　）ようです。', 'Danh từ + の ようです.', [['の', null], ['だ', 'だ dùng trước そうです; trước ようです là の.'], ['な', 'な dùng cho tính từ な.']]],
        ['particle_select', 'ga-shimasu-sense', $particle, 'いい におい（　）しますね。', 'Mùi, vị, tiếng mà mình cảm nhận được: が します.', [['が', null], ['を', 'Đây là cảm nhận tự đến, không phải hành động.'], ['に', 'に します là chọn hoặc làm cho thành.']]],
        ['multiple_choice', 'sou-desu-hearsay', 'Câu nào nghĩa là "Nghe nói ngon"?', null, 'Giữ い là nghe nói, bỏ い là trông có vẻ.', [['おいしいそうです。', null], ['おいしそうです。', 'Bỏ い là "trông ngon".'], ['おいしいです。', 'Đây là nhận xét trực tiếp của người nói.']]],
        ['sentence_order', 'ga-shimasu-sense', 'Sắp xếp thành câu "Nghe có tiếng lạ từ phòng bên."', null, 'N が します: cảm nhận được âm thanh.', ['となりの {部屋|へや}から', '{変|へん}な', '{音|おと}が', 'します'], ['{変|へん}な{音|おと}がとなりの{部屋|へや}からします']],
    ]],
    48 => ['the-sai-khien', 'v-causative-form', 'Bài 48: Thể sai khiến', 'Chia thể sai khiến, chọn を hay に, và xin phép.', [
        ['conjugation', 'v-causative-form', 'Chia sang thể sai khiến (lịch sự).', '{待|ま}ちます', 'Nhóm I: đuôi ち → た rồi thêm せます.', ['{待|ま}たせます']],
        ['conjugation', 'v-causative-form', 'Chia sang thể sai khiến (lịch sự).', '{習|なら}います', 'Đuôi い đổi thành わ: {習|なら}わせます.', ['{習|なら}わせます']],
        ['particle_select', 'v-causative-form', $particle, '{母|はは}は {弟|おとうと}（　）{野菜|やさい}を {食|た}べさせました。', 'Câu đã có {野菜|やさい}を nên người làm đi với に.', [['に', null], ['を', 'Một câu không dùng hai を: {野菜|やさい} đã dùng を.'], ['が', 'Người ra lệnh là {母|はは}は; người làm đi với に.']]],
        ['multiple_choice', 'v-causative-form', $meaning, '{部長|ぶちょう}は {鈴木|すずき}さんを {出張|しゅっちょう}させました。', 'Người ra lệnh đi với は, người làm đi với を vì {出張|しゅっちょう}します là tự động từ.', [['Trưởng phòng cử anh Suzuki đi công tác.', null], ['Trưởng phòng được anh Suzuki cử đi công tác.', 'Câu sai khiến: chủ đề là người ra lệnh.'], ['Trưởng phòng đi công tác với anh Suzuki.', 'Đi cùng là {鈴木|すずき}さんと.']]],
        ['grammar_comparison', 'sasete-itadakemasen-ka', 'Bạn muốn xin nghỉ. Chọn câu đúng.', 'すみませんが、あした（　）いただけませんか。', 'Người nghỉ là tôi, nên xin "cho tôi nghỉ": {休|やす}ませて.', [['{休|やす}ませて', null], ['{休|やす}んで', '{休|やす}んで いただけませんか là nhờ người nghe nghỉ.'], ['{休|やす}まれて', 'Đây là thể bị động, không dùng để xin phép.']]],
        ['sentence_order', 'v-causative-form', 'Sắp xếp thành câu "Tôi cho con học piano."', null, 'Người làm đi với に, thứ được học đi với を.', ['わたしは', '{子|こ}どもに', 'ピアノを', '{習|なら}わせて います'], ['わたしはピアノを{子|こ}どもに{習|なら}わせています']],
    ]],
    49 => ['ton-kinh-ngu', 'special-honorific', 'Bài 49: Tôn kính ngữ', 'Nói về việc người trên làm.', [
        ['conjugation', 'o-ni-narimasu', 'Đổi sang dạng お～になります.', '{待|ま}ちます', 'Bỏ ます, thêm お ở trước và に なります ở sau.', ['お{待|ま}ちになります']],
        ['conjugation', 'honorific-rareru', 'Đổi sang dạng kính trọng ～れます／られます.', '{読|よ}みます', 'Chia giống thể bị động: {読|よ}まれます.', ['{読|よ}まれます']],
        ['grammar_comparison', 'special-honorific', 'Chọn dạng kính trọng của {食|た}べます.', '{先生|せんせい}、{何|なに}を（　）か。', '{食|た}べます và {飲|の}みます → {召|め}し{上|あ}がります.', [['{召|め}し{上|あ}がります', null], ['いただきます', 'いただきます là khiêm nhường, chỉ dùng cho việc của mình.'], ['おっしゃいます', 'おっしゃいます là dạng kính trọng của {言|い}います.']]],
        ['multiple_choice', 'special-honorific', $meaning, '{社長|しゃちょう}は {今|いま} どちらに いらっしゃいますか。', 'いらっしゃいます là kính ngữ của います, {行|い}きます, {来|き}ます. Với どちらに {今|いま}, câu hỏi nơi đang ở.', [['Giám đốc hiện đang ở đâu ạ?', null], ['Giám đốc đã nói gì ạ?', 'Đã nói là おっしゃいました.'], ['Giám đốc đang xem gì ạ?', 'Xem là ご{覧|らん}に なります.']]],
        ['fill_blank', 'o-kudasai', 'Điền dạng đúng của {掛|か}けます: "Xin mời ngồi."', 'どうぞ お（　）ください。', 'お + V bỏ ます + ください.', ['{掛|か}け']],
        ['error_identification', 'special-honorific', $wrong, 'わたしは {毎朝|まいあさ} コーヒーを {召|め}し{上|あ}がります。', 'Không dùng tôn kính ngữ cho chính mình. Hãy nói {飲|の}みます.', [['わたしは', 'Phần này đúng: chủ đề là tôi.'], ['{毎朝|まいあさ}', 'Phần này đúng: trạng từ thời gian.'], ['コーヒーを', 'Phần này đúng: tân ngữ.'], ['{召|め}し{上|あ}がります', null]]],
    ]],
    50 => ['khiem-nhuong-ngu', 'special-humble', 'Bài 50: Khiêm nhường ngữ', 'Bài kiểm tra ngắn về việc mình làm cho người trên.', [
        ['conjugation', 'o-shimasu-humble', 'Đổi sang dạng khiêm nhường お～します.', '{持|も}ちます', 'Bỏ ます, thêm お ở trước và します ở sau.', ['お{持|も}ちします']],
        ['grammar_comparison', 'o-shimasu-humble', $pattern, '（　）{案内|あんない}します。こちらへ どうぞ。', '{案内|あんない} là danh từ gốc Hán nên dùng ご.', [['ご', null], ['お', 'Từ gốc Hán thường đi với ご; お{電話|でんわ} là ngoại lệ.'], ['を', 'を là trợ từ, không đứng đầu câu.']]],
        ['grammar_comparison', 'special-humble', 'Chọn dạng khiêm nhường của {言|い}います.', 'はじめまして。グエンと（　）。', 'Tự giới thiệu trang trọng: と {申|もう}します.', [['{申|もう}します', null], ['おっしゃいます', 'おっしゃいます là tôn kính, không dùng cho chính mình.'], ['{参|まい}ります', '{参|まい}ります là khiêm nhường của {行|い}きます và {来|き}ます.']]],
        ['grammar_comparison', 'special-humble', 'Ai làm việc này? Chọn dạng đúng.', '（わたしは）あした {三時|さんじ}に そちらへ（　）。', 'Người đi là tôi nên dùng khiêm nhường.', [['{参|まい}ります', null], ['いらっしゃいます', 'いらっしゃいます là tôn kính, dùng cho người trên.'], ['おいでに なります', 'Đây cũng là tôn kính, dùng cho người trên.']]],
        ['multiple_choice', 'gozaimasu', $meaning, 'エレベーターは あちらに ございます。', 'ございます là cách nói trang trọng của あります.', [['Thang máy ở đằng kia ạ.', null], ['Thang máy không có ở đằng kia ạ.', 'ございます là khẳng định.'], ['Mời đi thang máy đằng kia ạ.', 'Câu chỉ cho biết vị trí, không mời.']]],
        ['sentence_order', 'o-shimasu-humble', 'Sắp xếp thành câu "Để tôi mang hành lý giúp ạ."', null, 'Việc mình làm vì người nghe: お～します.', ['{荷物|にもつ}を', 'お{持|も}ち', 'します']],
    ], 'quiz'],
];
