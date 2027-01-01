<?php

/*
| N5 kanji, grouped by App\Domain\Kanji\Enums\KanjiTopic. Loaded by N5KanjiSeeder.
|
| The JLPT has published no official kanji list since 2010; this is the set most N5
| study lists agree on. Each row:
|   [slug, character, Hán Việt, meaning, on readings, kun readings, strokes, memory tip, words]
| Readings are separated by 、 and okurigana is in （）. Only readings useful at N5 (plus a
| few very common ones) are listed. words: [Japanese with {漢字|かんじ} furigana, romaji, meaning].
|
| Memory tips are learning aids written for Nihongo Visual, not etymology.
*/

return [
    'numbers' => [
        ['nhat-mot', '一', 'Nhất', 'một', 'イチ、イツ', 'ひと（つ）', 1, '**Một** nét ngang là số một.', [
            ['{一|いち}', 'ichi', 'số một'],
            ['{一|ひと}つ', 'hitotsu', 'một cái'],
            ['{一人|ひとり}', 'hitori', 'một người'],
        ]],
        ['nhi-hai', '二', 'Nhị', 'hai', 'ニ', 'ふた（つ）', 2, '**Hai** nét ngang là số hai.', [
            ['{二|に}', 'ni', 'số hai'],
            ['{二|ふた}つ', 'futatsu', 'hai cái'],
            ['{二人|ふたり}', 'futari', 'hai người'],
        ]],
        ['tam-ba', '三', 'Tam', 'ba', 'サン', 'みっ（つ）', 3, '**Ba** nét ngang là số ba.', [
            ['{三|さん}', 'san', 'số ba'],
            ['{三|みっ}つ', 'mittsu', 'ba cái'],
            ['{三月|さんがつ}', 'san-gatsu', 'tháng ba'],
        ]],
        ['tu-bon', '四', 'Tứ', 'bốn', 'シ', 'よ、よん、よっ（つ）', 5, 'Một khung **bốn** cạnh, bên trong có hai nét như tấm rèm.', [
            ['{四|よん}', 'yon', 'số bốn'],
            ['{四|よっ}つ', 'yottsu', 'bốn cái'],
            ['{四月|しがつ}', 'shi-gatsu', 'tháng tư'],
        ]],
        ['ngu-nam', '五', 'Ngũ', 'năm (số 5)', 'ゴ', 'いつ（つ）', 4, 'Nhìn gần giống chữ số **5** viết vuông góc.', [
            ['{五|ご}', 'go', 'số năm'],
            ['{五|いつ}つ', 'itsutsu', 'năm cái'],
            ['{五月|ごがつ}', 'go-gatsu', 'tháng năm'],
        ]],
        ['luc-sau', '六', 'Lục', 'sáu', 'ロク', 'むっ（つ）', 4, 'Cái nắp ở trên và chữ 八 (tám) ở dưới: đậy nắp lại, tám còn **sáu**.', [
            ['{六|ろく}', 'roku', 'số sáu'],
            ['{六|むっ}つ', 'muttsu', 'sáu cái'],
            ['{六月|ろくがつ}', 'roku-gatsu', 'tháng sáu'],
        ]],
        ['that-bay', '七', 'Thất', 'bảy', 'シチ', 'なな（つ）', 2, 'Số **7** lộn ngược, có gạch ngang ở giữa.', [
            ['{七|なな}', 'nana', 'số bảy'],
            ['{七|なな}つ', 'nanatsu', 'bảy cái'],
            ['{七時|しちじ}', 'shichi-ji', 'bảy giờ'],
        ]],
        ['bat-tam', '八', 'Bát', 'tám', 'ハチ', 'やっ（つ）', 2, 'Hai nét tách ra hai bên, đọc ハチ: gần âm với **"bát"**.', [
            ['{八|はち}', 'hachi', 'số tám'],
            ['{八|やっ}つ', 'yattsu', 'tám cái'],
            ['{八百|はっぴゃく}', 'happyaku', 'tám trăm'],
        ]],
        ['cuu-chin', '九', 'Cửu', 'chín', 'キュウ、ク', 'ここの（つ）', 2, 'Giống chữ 力 (sức) nhưng nét cuối hất lên: gắng sức đến số **chín**.', [
            ['{九|きゅう}', 'kyū', 'số chín'],
            ['{九|ここの}つ', 'kokonotsu', 'chín cái'],
            ['{九時|くじ}', 'ku-ji', 'chín giờ'],
        ]],
        ['thap-muoi', '十', 'Thập', 'mười', 'ジュウ、ジッ', 'とお', 2, 'Dấu cộng, và "chữ **thập**" trong tiếng Việt chính là chữ này.', [
            ['{十|じゅう}', 'jū', 'số mười'],
            ['{十|とお}', 'tō', 'mười cái'],
            ['{十分|じゅっぷん}', 'juppun', 'mười phút'],
        ]],
        ['bach-tram', '百', 'Bách', 'trăm', 'ヒャク', null, 6, 'Chữ 一 (một) đặt trên 白 (trắng): **một trăm**.', [
            ['{百|ひゃく}', 'hyaku', 'một trăm'],
            ['{三百|さんびゃく}', 'sanbyaku', 'ba trăm'],
            ['{六百|ろっぴゃく}', 'roppyaku', 'sáu trăm'],
        ]],
        ['thien-nghin', '千', 'Thiên', 'nghìn', 'セン', 'ち', 3, 'Chữ 十 (mười) đội thêm một nét phẩy: lớn hơn mười rất nhiều, thành **nghìn**.', [
            ['{千|せん}', 'sen', 'một nghìn'],
            ['{三千|さんぜん}', 'sanzen', 'ba nghìn'],
            ['{千円|せんえん}', 'sen-en', 'một nghìn yên'],
        ]],
        ['van-muoi-nghin', '万', 'Vạn', 'mười nghìn', 'マン、バン', null, 3, 'Tiếng Nhật đếm theo **vạn**: 10.000 là {一万|いちまん}, không phải "mười nghìn".', [
            ['{一万|いちまん}', 'ichi-man', 'mười nghìn'],
            ['{十万|じゅうまん}', 'jū-man', 'một trăm nghìn'],
            ['{一万円|いちまんえん}', 'ichiman-en', 'mười nghìn yên'],
        ]],
        ['vien-yen', '円', 'Viên', 'yên (tiền Nhật); hình tròn', 'エン', 'まる（い）', 4, 'Giống quầy thu ngân có ngăn kéo đựng **tiền yên**.', [
            ['{百円|ひゃくえん}', 'hyaku-en', 'một trăm yên'],
            ['{円|えん}', 'en', 'yên; hình tròn'],
            ['{円|まる}い', 'marui', 'tròn'],
        ]],
    ],

    'time' => [
        ['nhat-ngay', '日', 'Nhật', 'mặt trời, ngày', 'ニチ、ジツ', 'ひ、か', 4, 'Ô cửa sổ nhìn thấy **mặt trời**, mỗi lần mọc là một **ngày**.', [
            ['{日曜日|にちようび}', 'nichi-yōbi', 'chủ nhật'],
            ['{日本|にほん}', 'Nihon', 'Nhật Bản'],
            ['{三日|みっか}', 'mikka', 'ngày mồng ba; ba ngày'],
        ]],
        ['nguyet-thang', '月', 'Nguyệt', 'mặt trăng, tháng', 'ゲツ、ガツ', 'つき', 4, 'Hình **trăng** lưỡi liềm có hai vệt mây; một vòng trăng là một **tháng**.', [
            ['{月曜日|げつようび}', 'getsu-yōbi', 'thứ hai'],
            ['{一月|いちがつ}', 'ichi-gatsu', 'tháng một'],
            ['{月|つき}', 'tsuki', 'mặt trăng'],
        ]],
        ['hoa-lua', '火', 'Hoả', 'lửa', 'カ', 'ひ', 4, 'Đống củi cháy với hai tia **lửa** bắn ra hai bên.', [
            ['{火曜日|かようび}', 'ka-yōbi', 'thứ ba'],
            ['{火|ひ}', 'hi', 'lửa'],
            ['{花火|はなび}', 'hanabi', 'pháo hoa'],
        ]],
        ['thuy-nuoc', '水', 'Thuỷ', 'nước', 'スイ', 'みず', 4, 'Dòng chảy ở giữa, **nước** bắn sang hai bên.', [
            ['{水曜日|すいようび}', 'sui-yōbi', 'thứ tư'],
            ['{水|みず}', 'mizu', 'nước'],
        ]],
        ['moc-cay', '木', 'Mộc', 'cây', 'モク', 'き', 4, 'Thân **cây** với cành vươn ngang và rễ toả xuống.', [
            ['{木曜日|もくようび}', 'moku-yōbi', 'thứ năm'],
            ['{木|き}', 'ki', 'cây'],
        ]],
        ['kim-vang', '金', 'Kim', 'vàng, tiền, kim loại', 'キン', 'かね', 8, 'Dưới mái nhà có hai chấm lấp lánh như **vàng** cất kỹ.', [
            ['{金曜日|きんようび}', 'kin-yōbi', 'thứ sáu'],
            ['お{金|かね}', 'okane', 'tiền'],
        ]],
        ['tho-dat', '土', 'Thổ', 'đất', 'ド、ト', 'つち', 3, 'Mầm cây 十 nhô lên khỏi mặt **đất** 一.', [
            ['{土曜日|どようび}', 'do-yōbi', 'thứ bảy'],
            ['お{土産|みやげ}', 'omiyage', 'quà lưu niệm'],
            ['{土|つち}', 'tsuchi', 'đất'],
        ]],
        ['nien-nam', '年', 'Niên', 'năm (thời gian)', 'ネン', 'とし', 6, '"Niên" trong **"niên học, thiếu niên"**: nói về năm và tuổi.', [
            ['{来年|らいねん}', 'rainen', 'năm sau'],
            ['{去年|きょねん}', 'kyonen', 'năm ngoái'],
            ['{年|とし}', 'toshi', 'năm; tuổi'],
        ]],
        ['thoi-gio', '時', 'Thời', 'giờ, thời gian', 'ジ', 'とき', 10, '日 (mặt trời) bên 寺 (chùa): nhìn nắng, nghe chuông chùa để biết **giờ**.', [
            ['{三時|さんじ}', 'san-ji', 'ba giờ'],
            ['{時間|じかん}', 'jikan', 'thời gian'],
            ['{時計|とけい}', 'tokei', 'đồng hồ'],
        ]],
        ['phan-phut', '分', 'Phân', 'phút; phần; hiểu', 'フン、ブン、ブ', 'わ（かる）、わ（ける）', 4, '八 (tách ra) và 刀 (dao): dùng dao **chia phần**, chia giờ thành **phút**.', [
            ['{五分|ごふん}', 'go-fun', 'năm phút'],
            ['{半分|はんぶん}', 'hanbun', 'một nửa'],
            ['{分|わ}かります', 'wakarimasu', 'hiểu'],
        ]],
        ['ban-nua', '半', 'Bán', 'một nửa', 'ハン', 'なか（ば）', 5, 'Nét dọc ở giữa chia chữ thành hai **nửa** đều nhau.', [
            ['{半|はん}', 'han', 'rưỡi'],
            ['{三時半|さんじはん}', 'san-ji han', 'ba giờ rưỡi'],
            ['{半分|はんぶん}', 'hanbun', 'một nửa'],
        ]],
        ['kim-bay-gio', '今', 'Kim', 'bây giờ', 'コン', 'いま', 4, '"Kim" trong **"cổ kim"** (xưa và nay): là nay, bây giờ.', [
            ['{今|いま}', 'ima', 'bây giờ'],
            ['{今月|こんげつ}', 'kongetsu', 'tháng này'],
            ['{今日|きょう}', 'kyō', 'hôm nay'],
        ]],
        ['ngo-trua', '午', 'Ngọ', 'buổi trưa', 'ゴ', null, 4, '"Giờ **Ngọ**" là giữa trưa. Khác 牛 (bò): nét dọc của 午 không nhô lên đầu.', [
            ['{午前|ごぜん}', 'gozen', 'buổi sáng (trước 12 giờ trưa)'],
            ['{午後|ごご}', 'gogo', 'buổi chiều (sau 12 giờ trưa)'],
        ]],
        ['tien-truoc', '前', 'Tiền', 'trước', 'ゼン', 'まえ', 9, '"Tiền" trong **"tiền tuyến"**: phía trước.', [
            ['{前|まえ}', 'mae', 'phía trước; trước đây'],
            ['{名前|なまえ}', 'namae', 'tên'],
            ['{午前|ごぜん}', 'gozen', 'buổi sáng (trước 12 giờ trưa)'],
        ]],
        ['hau-sau', '後', 'Hậu', 'sau', 'ゴ、コウ', 'うし（ろ）、あと', 9, 'Bộ 彳 (bước chân) ở bên trái: bước chậm nên bị rớt lại phía **sau**.', [
            ['{後|うし}ろ', 'ushiro', 'phía sau'],
            ['{後|あと}で', 'ato de', 'để sau, lát nữa'],
            ['{午後|ごご}', 'gogo', 'buổi chiều (sau 12 giờ trưa)'],
        ]],
        ['moi-hang', '毎', 'Mỗi', 'mỗi, hằng', 'マイ', null, 6, 'Bên dưới gần giống 母 (mẹ): **mỗi** ngày mẹ đều ở bên.', [
            ['{毎日|まいにち}', 'mainichi', 'hằng ngày'],
            ['{毎朝|まいあさ}', 'maiasa', 'mỗi sáng'],
            ['{毎週|まいしゅう}', 'maishū', 'hằng tuần'],
        ]],
        ['chu-tuan', '週', 'Chu', 'tuần', 'シュウ', null, 11, 'Bộ ⻌ (đường đi) và 周 (vòng quanh): đi hết một vòng bảy ngày là một **tuần**.', [
            ['{今週|こんしゅう}', 'konshū', 'tuần này'],
            ['{来週|らいしゅう}', 'raishū', 'tuần sau'],
            ['{週末|しゅうまつ}', 'shūmatsu', 'cuối tuần'],
        ]],
        ['gian-khoang', '間', 'Gian', 'khoảng, ở giữa', 'カン', 'あいだ', 12, '日 (nắng) lọt qua **khe giữa** hai cánh cổng 門.', [
            ['{時間|じかん}', 'jikan', 'thời gian'],
            ['{間|あいだ}', 'aida', 'khoảng giữa'],
            ['{一週間|いっしゅうかん}', 'isshūkan', 'một tuần (khoảng thời gian)'],
        ]],
    ],

    'people' => [
        ['nhan-nguoi', '人', 'Nhân', 'người', 'ジン、ニン', 'ひと', 2, 'Một **người** đang bước đi với hai chân.', [
            ['{人|ひと}', 'hito', 'người'],
            ['{日本人|にほんじん}', 'Nihon-jin', 'người Nhật'],
            ['{三人|さんにん}', 'san-nin', 'ba người'],
        ]],
        ['nam-nam-gioi', '男', 'Nam', 'nam, đàn ông', 'ダン、ナン', 'おとこ', 7, '田 (ruộng) và 力 (sức): người **đàn ông** ra sức làm ruộng.', [
            ['{男|おとこ}の{人|ひと}', 'otoko no hito', 'người đàn ông'],
            ['{男|おとこ}の{子|こ}', 'otoko no ko', 'bé trai'],
        ]],
        ['nu-nu-gioi', '女', 'Nữ', 'nữ, phụ nữ', 'ジョ', 'おんな', 3, 'Dáng một người **phụ nữ** ngồi vắt chéo chân. Ghép く, ノ và 一.', [
            ['{女|おんな}の{人|ひと}', 'onna no hito', 'người phụ nữ'],
            ['{女|おんな}の{子|こ}', 'onna no ko', 'bé gái'],
            ['{彼女|かのじょ}', 'kanojo', 'cô ấy; bạn gái'],
        ]],
        ['tu-con', '子', 'Tử', 'con, trẻ em', 'シ', 'こ', 3, 'Em **bé** quấn tã, đang dang hai tay.', [
            ['{子|こ}ども', 'kodomo', 'trẻ em, con'],
            ['{女子|じょし}', 'joshi', 'nữ sinh, con gái'],
        ]],
        ['phu-cha', '父', 'Phụ', 'cha', 'フ', 'ちち', 4, 'Hai hàng lông mày và chòm râu bắt chéo của **cha**.', [
            ['{父|ちち}', 'chichi', 'bố (của mình)'],
            ['お{父|とう}さん', 'otōsan', 'bố (của người khác; cách gọi bố)'],
        ]],
        ['mau-me', '母', 'Mẫu', 'mẹ', 'ボ', 'はは', 5, 'Hai chấm là bầu sữa của **mẹ**.', [
            ['{母|はは}', 'haha', 'mẹ (của mình)'],
            ['お{母|かあ}さん', 'okāsan', 'mẹ (của người khác; cách gọi mẹ)'],
        ]],
        ['huu-ban', '友', 'Hữu', 'bạn bè', 'ユウ', 'とも', 4, '"Hữu" trong **"bằng hữu"**: ナ và 又 như hai bàn tay nắm lấy nhau.', [
            ['{友|とも}だち', 'tomodachi', 'bạn bè'],
            ['{友人|ゆうじん}', 'yūjin', 'bạn (trang trọng)'],
        ]],
        ['tien-truoc-tien', '先', 'Tiên', 'trước, đầu tiên', 'セン', 'さき', 6, '"Tiên" trong **"đầu tiên, tiên sinh"**.', [
            ['{先生|せんせい}', 'sensei', 'thầy cô giáo'],
            ['{先週|せんしゅう}', 'senshū', 'tuần trước'],
            ['{先|さき}に', 'saki ni', 'trước (làm trước)'],
        ]],
        ['sinh-song', '生', 'Sinh', 'sinh ra, sống', 'セイ、ショウ', 'い（きる）、う（まれる）', 5, 'Mầm cây **sinh** ra từ 土 (đất).', [
            ['{学生|がくせい}', 'gakusei', 'học sinh, sinh viên'],
            ['{先生|せんせい}', 'sensei', 'thầy cô giáo'],
            ['{生|う}まれます', 'umaremasu', 'được sinh ra'],
        ]],
        ['danh-ten', '名', 'Danh', 'tên', 'メイ、ミョウ', 'な', 6, '夕 (chiều tối) và 口 (miệng): trời tối phải gọi **tên** mới nhận ra nhau.', [
            ['{名前|なまえ}', 'namae', 'tên'],
            ['{有名|ゆうめい}', 'yūmei', 'nổi tiếng'],
        ]],
    ],

    'body' => [
        ['khau-mieng', '口', 'Khẩu', 'miệng', 'コウ', 'くち', 3, 'Cái **miệng** đang mở to.', [
            ['{口|くち}', 'kuchi', 'miệng'],
            ['{入口|いりぐち}', 'iriguchi', 'lối vào'],
            ['{出口|でぐち}', 'deguchi', 'lối ra'],
        ]],
        ['muc-mat', '目', 'Mục', 'mắt', 'モク', 'め', 5, 'Con **mắt** dựng đứng, hai nét giữa là con ngươi.', [
            ['{目|め}', 'me', 'mắt'],
            ['{二|ふた}つ{目|め}', 'futatsu-me', 'cái thứ hai'],
        ]],
        ['nhi-tai', '耳', 'Nhĩ', 'tai', 'ジ', 'みみ', 6, 'Hình vành **tai** với dái tai kéo dài xuống.', [
            ['{耳|みみ}', 'mimi', 'tai'],
        ]],
        ['thu-tay', '手', 'Thủ', 'tay', 'シュ', 'て', 4, 'Cổ tay và các ngón **tay** xoè ra.', [
            ['{手|て}', 'te', 'tay'],
            ['{手紙|てがみ}', 'tegami', 'thư'],
            ['{上手|じょうず}', 'jōzu', 'giỏi'],
        ]],
        ['tuc-chan', '足', 'Túc', 'chân; đủ', 'ソク', 'あし、た（りる）', 7, '口 là đầu gối, bên dưới là bàn **chân** đang bước.', [
            ['{足|あし}', 'ashi', 'chân'],
            ['{足|た}ります', 'tarimasu', 'đủ'],
        ]],
        ['luc-suc', '力', 'Lực', 'sức, lực', 'リョク、リキ', 'ちから', 2, 'Cánh tay gồng lên lấy **sức**. Trông giống katakana カ.', [
            ['{力|ちから}', 'chikara', 'sức lực'],
        ]],
    ],

    'position' => [
        ['thuong-tren', '上', 'Thượng', 'trên', 'ジョウ', 'うえ、あ（げる）、あ（がる）', 3, 'Phần nhô lên nằm **trên** vạch ngang.', [
            ['{上|うえ}', 'ue', 'phía trên'],
            ['{上手|じょうず}', 'jōzu', 'giỏi'],
        ]],
        ['ha-duoi', '下', 'Hạ', 'dưới', 'カ、ゲ', 'した、さ（げる）、くだ（さい）', 3, 'Phần thò xuống nằm **dưới** vạch ngang, ngược với 上.', [
            ['{下|した}', 'shita', 'phía dưới'],
            ['{地下鉄|ちかてつ}', 'chikatetsu', 'tàu điện ngầm'],
            ['{下手|へた}', 'heta', 'kém'],
        ]],
        ['trung-giua', '中', 'Trung', 'giữa, trong', 'チュウ、ジュウ', 'なか', 4, 'Một nét dọc xuyên qua chính **giữa** chiếc hộp.', [
            ['{中|なか}', 'naka', 'bên trong'],
            ['{中国|ちゅうごく}', 'Chūgoku', 'Trung Quốc'],
            ['{一日中|いちにちじゅう}', 'ichinichi-jū', 'suốt cả ngày'],
        ]],
        ['ngoai-ngoai', '外', 'Ngoại', 'ngoài', 'ガイ', 'そと、ほか', 5, '"Ngoại" trong **"ngoại quốc"**. Trông như タ và ト ghép lại.', [
            ['{外|そと}', 'soto', 'bên ngoài'],
            ['{外国|がいこく}', 'gaikoku', 'nước ngoài'],
            ['{外国人|がいこくじん}', 'gaikoku-jin', 'người nước ngoài'],
        ]],
        ['ta-trai', '左', 'Tả', 'bên trái', 'サ', 'ひだり', 5, 'Bên dưới là 工 (chữ có hình giống katakana エ): tay **trái** cầm thước thợ.', [
            ['{左|ひだり}', 'hidari', 'bên trái'],
            ['{左手|ひだりて}', 'hidarite', 'tay trái'],
        ]],
        ['huu-phai', '右', 'Hữu', 'bên phải', 'ウ、ユウ', 'みぎ', 5, 'Bên dưới là 口 (miệng): tay **phải** đưa cơm vào miệng.', [
            ['{右|みぎ}', 'migi', 'bên phải'],
            ['{右手|みぎて}', 'migite', 'tay phải'],
        ]],
        ['dong-phia-dong', '東', 'Đông', 'phía đông', 'トウ', 'ひがし', 8, '日 (mặt trời) ló ra sau 木 (cây): hướng **đông**.', [
            ['{東|ひがし}', 'higashi', 'phía đông'],
            ['{東京|とうきょう}', 'Tōkyō', 'Tokyo'],
        ]],
        ['tay-phia-tay', '西', 'Tây', 'phía tây', 'セイ、サイ', 'にし', 6, 'Gần giống 四 (bốn) có thêm nét trên đầu. Hướng mặt trời **lặn**.', [
            ['{西|にし}', 'nishi', 'phía tây'],
            ['{西口|にしぐち}', 'nishiguchi', 'cửa tây (nhà ga)'],
        ]],
        ['nam-phia-nam', '南', 'Nam', 'phía nam', 'ナン', 'みなみ', 9, 'Bên trong có hình giống ký hiệu **yên ¥**: về phương nam làm ăn.', [
            ['{南|みなみ}', 'minami', 'phía nam'],
            ['{南口|みなみぐち}', 'minamiguchi', 'cửa nam (nhà ga)'],
        ]],
        ['bac-phia-bac', '北', 'Bắc', 'phía bắc', 'ホク', 'きた', 5, 'Hai người ngồi quay lưng vào nhau cho đỡ gió lạnh phương **bắc**.', [
            ['{北|きた}', 'kita', 'phía bắc'],
            ['{北海道|ほっかいどう}', 'Hokkaidō', 'Hokkaido'],
        ]],
    ],

    'nature' => [
        ['son-nui', '山', 'Sơn', 'núi', 'サン', 'やま', 3, 'Ba đỉnh **núi**, đỉnh giữa cao nhất.', [
            ['{山|やま}', 'yama', 'núi'],
            ['{富士山|ふじさん}', 'Fuji-san', 'núi Phú Sĩ'],
        ]],
        ['xuyen-song', '川', 'Xuyên', 'sông', 'セン', 'かわ', 3, 'Ba dòng nước chảy song song thành **sông**.', [
            ['{川|かわ}', 'kawa', 'sông'],
        ]],
        ['thien-troi', '天', 'Thiên', 'trời', 'テン', 'あま', 4, '大 (người dang tay) với một vạch trên đầu: bầu **trời**.', [
            ['{天気|てんき}', 'tenki', 'thời tiết'],
            ['{天|てん}ぷら', 'tenpura', 'món tempura'],
        ]],
        ['khi-khong-khi', '気', 'Khí', 'khí, tinh thần', 'キ', null, 6, '"Khí" trong **"không khí, khí thế"**: hơi bay lên từ nồi.', [
            ['{天気|てんき}', 'tenki', 'thời tiết'],
            ['{元気|げんき}', 'genki', 'khoẻ mạnh'],
            ['{電気|でんき}', 'denki', 'điện; đèn điện'],
        ]],
        ['vu-mua', '雨', 'Vũ', 'mưa', 'ウ', 'あめ', 8, 'Bốn giọt **mưa** nhìn qua khung cửa sổ.', [
            ['{雨|あめ}', 'ame', 'mưa'],
            ['{大雨|おおあめ}', 'ōame', 'mưa to'],
        ]],
        ['khong-bau-troi', '空', 'Không', 'bầu trời; trống rỗng', 'クウ', 'そら、あ（く）', 8, '"Không" trong **"hàng không, không khí"**.', [
            ['{空|そら}', 'sora', 'bầu trời'],
            ['{空港|くうこう}', 'kūkō', 'sân bay'],
        ]],
        ['hoa-bong-hoa', '花', 'Hoa', 'hoa', 'カ', 'はな', 7, 'Bộ ⺾ (cỏ) ở trên, 化 (biến hoá) ở dưới: cỏ biến thành **hoa**.', [
            ['{花|はな}', 'hana', 'hoa'],
            ['{花見|はなみ}', 'hanami', 'ngắm hoa'],
            ['{花火|はなび}', 'hanabi', 'pháo hoa'],
        ]],
        ['ngu-ca', '魚', 'Ngư', 'cá', 'ギョ', 'さかな', 11, 'Trên là đầu, giữa là vảy, bốn chấm dưới là đuôi **cá**.', [
            ['{魚|さかな}', 'sakana', 'cá'],
        ]],
    ],

    'places' => [
        ['quoc-nuoc', '国', 'Quốc', 'đất nước', 'コク', 'くに', 8, '玉 (ngọc) được giữ trong biên giới 囗: **đất nước**.', [
            ['{国|くに}', 'kuni', 'đất nước; quê hương'],
            ['{外国|がいこく}', 'gaikoku', 'nước ngoài'],
            ['{中国|ちゅうごく}', 'Chūgoku', 'Trung Quốc'],
        ]],
        ['ban-sach', '本', 'Bản', 'sách; gốc', 'ホン', 'もと', 5, '木 (cây) có vạch đánh dấu ở **gốc**. Còn dùng để đếm vật dài.', [
            ['{本|ほん}', 'hon', 'sách'],
            ['{日本|にほん}', 'Nihon', 'Nhật Bản'],
            ['{一本|いっぽん}', 'ippon', 'một cái (vật dài)'],
        ]],
        ['hoc-hoc', '学', 'Học', 'học', 'ガク', 'まな（ぶ）', 8, '子 (đứa trẻ) ngồi dưới mái trường để **học**.', [
            ['{学生|がくせい}', 'gakusei', 'học sinh, sinh viên'],
            ['{学校|がっこう}', 'gakkō', 'trường học'],
            ['{大学|だいがく}', 'daigaku', 'trường đại học'],
        ]],
        ['hieu-truong', '校', 'Hiệu', 'trường học', 'コウ', null, 10, '"Hiệu" trong **"hiệu trưởng"**. Có bộ 木 (cây): ngôi trường bằng gỗ.', [
            ['{学校|がっこう}', 'gakkō', 'trường học'],
            ['{高校|こうこう}', 'kōkō', 'trường cấp ba'],
        ]],
        ['xa-cong-ty', '社', 'Xã', 'công ty; đền', 'シャ', 'やしろ', 7, '"Xã" trong **"xã hội"**. Đảo vị trí: {会社|かいしゃ} là công ty, {社会|しゃかい} là xã hội.', [
            ['{会社|かいしゃ}', 'kaisha', 'công ty'],
            ['{会社員|かいしゃいん}', 'kaishain', 'nhân viên công ty'],
            ['{社長|しゃちょう}', 'shachō', 'giám đốc'],
        ]],
        ['diem-cua-hang', '店', 'Điếm', 'cửa hàng', 'テン', 'みせ', 8, 'Dưới mái che 广 có người bày hàng bán: **cửa hàng**.', [
            ['{店|みせ}', 'mise', 'cửa hàng'],
            ['{喫茶店|きっさてん}', 'kissaten', 'quán giải khát'],
            ['{店員|てんいん}', 'ten-in', 'nhân viên cửa hàng'],
        ]],
        ['dich-nha-ga', '駅', 'Dịch', 'nhà ga', 'エキ', null, 14, 'Bên trái là 馬 (ngựa): trạm đổi ngựa ngày xưa, nay là **nhà ga**.', [
            ['{駅|えき}', 'eki', 'nhà ga'],
            ['{駅前|えきまえ}', 'ekimae', 'trước nhà ga'],
        ]],
        ['dao-duong', '道', 'Đạo', 'con đường', 'ドウ', 'みち', 12, '首 (cái đầu) đi trên ⻌ (đường): người dẫn đầu **con đường**.', [
            ['{道|みち}', 'michi', 'con đường'],
            ['{柔道|じゅうどう}', 'jūdō', 'nhu đạo (judo)'],
        ]],
        ['xa-xe', '車', 'Xa', 'xe', 'シャ', 'くるま', 7, 'Chiếc **xe** nhìn từ trên xuống: thùng xe ở giữa, hai bánh ở hai đầu.', [
            ['{車|くるま}', 'kuruma', 'ô tô'],
            ['{電車|でんしゃ}', 'densha', 'tàu điện'],
            ['{自転車|じてんしゃ}', 'jitensha', 'xe đạp'],
        ]],
        ['dien-dien', '電', 'Điện', 'điện', 'デン', null, 13, '雨 (mưa) ở trên, tia chớp ở dưới: **điện**.', [
            ['{電車|でんしゃ}', 'densha', 'tàu điện'],
            ['{電話|でんわ}', 'denwa', 'điện thoại'],
            ['{電気|でんき}', 'denki', 'điện; đèn điện'],
        ]],
    ],

    'qualities' => [
        ['dai-to', '大', 'Đại', 'to, lớn', 'ダイ、タイ', 'おお（きい）', 3, 'Người dang rộng tay chân để tỏ ra **to** lớn.', [
            ['{大|おお}きい', 'ōkii', 'to, lớn'],
            ['{大学|だいがく}', 'daigaku', 'trường đại học'],
            ['{大切|たいせつ}', 'taisetsu', 'quan trọng'],
        ]],
        ['tieu-nho', '小', 'Tiểu', 'nhỏ', 'ショウ', 'ちい（さい）、こ', 3, 'Người khép tay sát vào thân cho thật **nhỏ**.', [
            ['{小|ちい}さい', 'chiisai', 'nhỏ'],
            ['{小学校|しょうがっこう}', 'shōgakkō', 'trường tiểu học'],
        ]],
        ['cao-cao', '高', 'Cao', 'cao; đắt', 'コウ', 'たか（い）', 10, 'Toà tháp nhiều tầng rất **cao**. 高い còn có nghĩa là **đắt**.', [
            ['{高|たか}い', 'takai', 'cao; đắt'],
            ['{高校|こうこう}', 'kōkō', 'trường cấp ba'],
        ]],
        ['an-re', '安', 'An', 'rẻ; yên ổn', 'アン', 'やす（い）', 6, '女 (phụ nữ) ở dưới mái nhà 宀: **yên ổn**. Mua được giá **rẻ** cũng thấy yên tâm.', [
            ['{安|やす}い', 'yasui', 'rẻ'],
            ['{安全|あんぜん}', 'anzen', 'an toàn'],
        ]],
        ['tan-moi', '新', 'Tân', 'mới', 'シン', 'あたら（しい）', 13, '斤 (rìu) đốn 木 (cây) để có gỗ **mới**.', [
            ['{新|あたら}しい', 'atarashii', 'mới'],
            ['{新聞|しんぶん}', 'shinbun', 'báo'],
            ['{新幹線|しんかんせん}', 'shinkansen', 'tàu siêu tốc'],
        ]],
        ['co-cu', '古', 'Cổ', 'cũ', 'コ', 'ふる（い）', 5, '十 (mười) đời truyền qua 口 (miệng): chuyện **cũ**.', [
            ['{古|ふる}い', 'furui', 'cũ'],
        ]],
        ['truong-dai', '長', 'Trường, Trưởng', 'dài; người đứng đầu', 'チョウ', 'なが（い）', 8, 'Hình người có mái tóc **dài** bay trong gió.', [
            ['{長|なが}い', 'nagai', 'dài'],
            ['{社長|しゃちょう}', 'shachō', 'giám đốc'],
        ]],
        ['da-nhieu', '多', 'Đa', 'nhiều', 'タ', 'おお（い）', 6, 'Hai chữ タ chồng lên nhau thành **nhiều**.', [
            ['{多|おお}い', 'ōi', 'nhiều'],
            ['{多分|たぶん}', 'tabun', 'có lẽ'],
        ]],
        ['thieu-it', '少', 'Thiểu', 'ít', 'ショウ', 'すく（ない）、すこ（し）', 4, '小 (nhỏ) bị gạch bớt một nét: còn rất **ít**.', [
            ['{少|すこ}し', 'sukoshi', 'một chút'],
            ['{少|すく}ない', 'sukunai', 'ít'],
        ]],
        ['bach-trang', '白', 'Bạch', 'màu trắng', 'ハク', 'しろ、しろ（い）', 5, '日 (mặt trời) loé thêm một tia sáng **trắng**.', [
            ['{白|しろ}い', 'shiroi', 'trắng'],
            ['{白|しろ}', 'shiro', 'màu trắng'],
        ]],
    ],

    'actions' => [
        ['hanh-di', '行', 'Hành', 'đi; tiến hành', 'コウ、ギョウ', 'い（く）、おこな（う）', 6, 'Hình một ngã tư đường: nơi mọi người **đi** lại.', [
            ['{行|い}きます', 'ikimasu', 'đi'],
            ['{銀行|ぎんこう}', 'ginkō', 'ngân hàng'],
            ['{旅行|りょこう}', 'ryokō', 'du lịch'],
        ]],
        ['lai-den', '来', 'Lai', 'đến', 'ライ', 'く（る）', 7, '"Lai" trong **"tương lai"**: điều sắp đến. Cách đọc đổi theo thể: {来|き}ます, {来|く}る, {来|こ}ない.', [
            ['{来|き}ます', 'kimasu', 'đến'],
            ['{来年|らいねん}', 'rainen', 'năm sau'],
            ['{来月|らいげつ}', 'raigetsu', 'tháng sau'],
        ]],
        ['nhap-vao', '入', 'Nhập', 'vào', 'ニュウ', 'はい（る）、い（れる）', 2, 'Khác 人 (người): nét bên phải của 入 dài hơn và trùm lên, như đang cúi người chui **vào**.', [
            ['{入|はい}ります', 'hairimasu', 'vào'],
            ['{入|い}れます', 'iremasu', 'cho vào'],
            ['{入口|いりぐち}', 'iriguchi', 'lối vào'],
        ]],
        ['xuat-ra', '出', 'Xuất', 'ra; đưa ra', 'シュツ', 'で（る）、だ（す）', 5, 'Như hai chữ 山 (núi) chồng lên nhau: mầm cây nhô **ra**.', [
            ['{出|で}ます', 'demasu', 'ra, ra khỏi'],
            ['{出|だ}します', 'dashimasu', 'lấy ra; nộp; gửi'],
            ['{出口|でぐち}', 'deguchi', 'lối ra'],
        ]],
        ['kien-nhin', '見', 'Kiến', 'nhìn, xem', 'ケン', 'み（る）、み（せる）', 7, '目 (mắt) mọc thêm hai chân: đi khắp nơi để **nhìn**.', [
            ['{見|み}ます', 'mimasu', 'nhìn, xem'],
            ['{見|み}せます', 'misemasu', 'cho xem'],
            ['{花見|はなみ}', 'hanami', 'ngắm hoa'],
        ]],
        ['van-nghe', '聞', 'Văn', 'nghe; hỏi', 'ブン', 'き（く）', 14, '耳 (tai) áp vào cánh cổng 門 để **nghe**.', [
            ['{聞|き}きます', 'kikimasu', 'nghe; hỏi'],
            ['{新聞|しんぶん}', 'shinbun', 'báo'],
        ]],
        ['doc-doc', '読', 'Độc', 'đọc', 'ドク', 'よ（む）', 14, 'Bộ 言 (lời) bên 売 (bán): người bán hàng **đọc** to lời rao.', [
            ['{読|よ}みます', 'yomimasu', 'đọc'],
            ['{読書|どくしょ}', 'dokusho', 'việc đọc sách'],
        ]],
        ['thu-viet', '書', 'Thư', 'viết', 'ショ', 'か（く）', 10, 'Bàn tay cầm bút ở trên, trang giấy 日 ở dưới: **viết**.', [
            ['{書|か}きます', 'kakimasu', 'viết'],
            ['{辞書|じしょ}', 'jisho', 'từ điển'],
            ['{図書館|としょかん}', 'toshokan', 'thư viện'],
        ]],
        ['thoai-noi-chuyen', '話', 'Thoại', 'nói chuyện', 'ワ', 'はな（す）、はなし', 13, '言 (lời) và 舌 (lưỡi): dùng lưỡi để **nói chuyện**.', [
            ['{話|はな}します', 'hanashimasu', 'nói chuyện'],
            ['{電話|でんわ}', 'denwa', 'điện thoại'],
            ['{話|はなし}', 'hanashi', 'câu chuyện'],
        ]],
        ['ngon-noi', '言', 'Ngôn', 'nói, lời nói', 'ゲン、ゴン', 'い（う）、こと', 7, '口 (miệng) phát ra từng dòng **lời nói** bay lên.', [
            ['{言|い}います', 'iimasu', 'nói'],
            ['{言葉|ことば}', 'kotoba', 'từ ngữ, ngôn ngữ'],
        ]],
        ['thuc-an', '食', 'Thực', 'ăn', 'ショク', 'た（べる）', 9, 'Mái nhà ở trên, 良 (tốt, ngon) ở dưới: ngồi **ăn** món ngon.', [
            ['{食|た}べます', 'tabemasu', 'ăn'],
            ['{食堂|しょくどう}', 'shokudō', 'nhà ăn'],
            ['{食|た}べ{物|もの}', 'tabemono', 'đồ ăn'],
        ]],
        ['am-uong', '飲', 'Ẩm', 'uống', 'イン', 'の（む）', 12, 'Bộ 食 (ăn) bên 欠 (người há miệng): **uống**.', [
            ['{飲|の}みます', 'nomimasu', 'uống'],
            ['{飲|の}み{物|もの}', 'nomimono', 'đồ uống'],
        ]],
        ['mai-mua', '買', 'Mãi', 'mua', 'バイ', 'か（う）', 12, 'Cái giỏ 罒 ở trên, 貝 (vỏ sò, tiền thời xưa) ở dưới: đi **mua** đồ.', [
            ['{買|か}います', 'kaimasu', 'mua'],
            ['{買|か}い{物|もの}', 'kaimono', 'mua sắm'],
        ]],
        ['huu-nghi', '休', 'Hưu', 'nghỉ', 'キュウ', 'やす（む）、やす（み）', 6, '亻(người) tựa vào 木 (cây) để **nghỉ**.', [
            ['{休|やす}みます', 'yasumimasu', 'nghỉ'],
            ['{休|やす}み', 'yasumi', 'ngày nghỉ'],
            ['{夏休|なつやす}み', 'natsu-yasumi', 'nghỉ hè'],
        ]],
        ['lap-dung', '立', 'Lập', 'đứng', 'リツ', 'た（つ）、た（てる）', 5, 'Một người **đứng** vững trên mặt đất.', [
            ['{立|た}ちます', 'tachimasu', 'đứng'],
        ]],
        ['hoi-gap', '会', 'Hội', 'gặp; hội họp', 'カイ', 'あ（う）', 6, '"Hội" trong **"hội họp"**: mọi người **gặp** nhau dưới một mái nhà.', [
            ['{会|あ}います', 'aimasu', 'gặp'],
            ['{会社|かいしゃ}', 'kaisha', 'công ty'],
            ['{会議|かいぎ}', 'kaigi', 'cuộc họp'],
        ]],
    ],

    'other' => [
        ['ngu-ngon-ngu', '語', 'Ngữ', 'ngôn ngữ', 'ゴ', 'かた（る）', 14, '言 (lời), 五 (năm) và 口 (miệng): năm cái miệng nói năm **ngôn ngữ**.', [
            ['{日本語|にほんご}', 'Nihon-go', 'tiếng Nhật'],
            ['{英語|えいご}', 'eigo', 'tiếng Anh'],
        ]],
        ['ha-cai-gi', '何', 'Hà', 'cái gì; mấy', 'カ', 'なに、なん', 7, '亻(người) bên 可 (có thể): người này có thể làm **gì**?', [
            ['{何|なに}', 'nani', 'cái gì'],
            ['{何時|なんじ}', 'nan-ji', 'mấy giờ'],
            ['{何人|なんにん}', 'nan-nin', 'mấy người'],
        ]],
    ],
];
