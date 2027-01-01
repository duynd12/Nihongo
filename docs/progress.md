# Nihongo Visual: tiến độ

Cập nhật: 2027-01-01. Kế hoạch gốc: [architecture-proposal.md](architecture-proposal.md), mục 10.

| Phase                      | Trạng thái                     | Git                |
| -------------------------- | ------------------------------ | ------------------ |
| 0. Nền tảng                | Xong                           | `c3eeb0a`, đã push |
| 1. Nội dung + trang public | Xong (có 1 lỗi, sửa ở Phase 2) | `699ff4f`, đã push |
| 2. Engine sơ đồ ngữ pháp   | Xong                           | Đã push            |
| 3a. CMS lõi + giao diện    | Xong                           | `bc23ce6`, đã push |
| 3b. Media, so sánh, diff   | Xong, đã push                  |                    |
| 4. Bài tập                 | Xong, đã push                  |                    |
| 5. Từ vựng + SRS           | Xong, đã push                  |                    |
| 6. Tiến độ học             | Xong, đã push                  |                    |
| 7. Hoàn thiện + ra mắt     | Xong bảo mật + vận hành        |                    |

Lần chạy kiểm tra gần nhất (nội dung N4): **337 test Pest, 106 test Vitest**, PHPStan, Pint, `vp check` và vue-tsc đều đạt.
Đã xem thử bằng trình duyệt thật (Chrome headless).

---

## Đã làm

### Phase 0: Nền tảng

- **Docker Compose:** app (PHP 8.4), queue, scheduler, nginx `:8000`, Vite `:5173`, MySQL 8.4, Redis, Mailpit `:8025`.
  Máy có PHP 8.1 nên mọi thứ chạy trong Docker.
- **Phiên bản:** Laravel 13 (không phải 12), Inertia 3 có SSR, Vue 3 + TS, Tailwind 4, Fortify (2FA, passkey), Wayfinder.
- **Phân quyền:** spatie/laravel-permission. Bốn vai trò guest / student / editor / admin, định nghĩa trong code.
  Người tự đăng ký luôn là student. Cấp quyền bằng lệnh `user:role`.
- **Bảo mật:** security headers; session lưu trong Redis và được mã hoá.
- **Test và CI:** Pest 5, Vitest (qua vite-plus), PHPStan, Pint, Oxlint/Oxfmt; workflow `.github/workflows/tests.yml`.

### Phase 1: Nội dung và trang công khai

- **Bảng dữ liệu:** khoá học, cấp độ, bài học, ngữ pháp (9 mục giải thích, cách chia, thành phần, ví dụ, lỗi sai,
  liên kết, trích dẫn), từ vựng, media.
- **Chặn bản nháp:** chỉ một quy tắc duy nhất (`PublicVisibility`). Nội dung chỉ hiện khi nó, cấp độ và khoá học chứa nó đều đã xuất bản.
- **Furigana `{漢字|かんじ}`:** bộ đọc PHP và TS cho cùng kết quả, có fixture chung.
- **Markdown an toàn:** HTML bị escape, link `javascript:` bị chặn.
- **SEO:** title, meta, canonical, breadcrumb, JSON-LD, `sitemap.xml`. `robots.txt` chặn toàn bộ ngoài production.
- **Cache Redis:** tự xoá khi nội dung thay đổi.

### Phase 2: Engine sơ đồ ngữ pháp

- **Bảng dữ liệu:** `grammar_diagrams`, `grammar_comparisons`, `grammar_comparison_items`. Sơ đồ chỉ lưu ý nghĩa, không lưu toạ độ.
- **Sáu loại sơ đồ:**
    - hướng hành động (action flow)
    - cấu trúc ngữ pháp
    - cách chia
    - so sánh
    - phân tích câu
    - trình tự thời gian (timeline)
- **Kiểm tra trước khi vẽ:** JSON Schema chung cho PHP (Opis) và TS (Ajv), cộng các quy tắc ngữ nghĩa, với 33 fixture chung.
  Server bỏ qua sơ đồ sai và ghi log; trình duyệt hiện thông báo thay vì vẽ.
- **Hiển thị:**
    - Mọi loại sơ đồ dùng chung một `DiagramHost` và một registry.
    - Dạng danh sách được render ở server (cho SEO, mobile và trình đọc màn hình).
    - Từ 768px trở lên có sơ đồ tương tác `@xyflow/vue`: chọn ô, làm nổi các ô liên quan, zoom, nút "Đặt lại".
    - So sánh hiển thị dạng bảng; trên mobile thành thẻ.
- **Trang mới:** `/so-sanh/{slug}`. Trang này chỉ hiện khi mọi điểm ngữ pháp trong đó đều đã xuất bản.
- **Nội dung mẫu mới:** Vてくれます, Vてもらいます (bài 24), V1てから V2 (bài 16), 7 sơ đồ và 1 bảng so sánh.
- **Sửa lỗi của Phase 1:**
    - Lỗi: cache lưu cả object `Collection`, Laravel 13 không đọc lại được. Từ lần tải thứ hai, trang ngữ pháp mất bảng, ví dụ và lỗi sai.
    - Sửa: giờ cache chỉ lưu mảng thuần, có test hồi quy.
    - Bản sửa đã có trên GitHub cùng commit Phase 2.

### Chỉnh giao diện (theo góp ý "trông như không có CSS")

- **Bảng màu thương hiệu:** xanh chàm (chính), đỏ son (nhấn), nền ấm. Không còn trắng–đen–xám mặc định.
- **Chữ đậm cho ý quan trọng:** trong nội dung Markdown, chữ `**đậm**` có nền "bút dạ" màu kem.
- **Trang công khai:** tất cả đã có tiêu đề nền màu và thẻ bo góc:
    - trang chủ, cấp độ, bài học
    - ngữ pháp (mục 1–9 đánh số), từ vựng, so sánh
    - Cấu trúc và nghĩa được in đậm; câu đúng/sai có màu riêng.
- **Header mobile:** gọn lại còn 2 dòng.
- **Đăng nhập/đăng ký:** dịch sang tiếng Việt, bỏ logo Laravel. Thêm `lang/vi` cho thông báo lỗi
  (sai mật khẩu, thiếu trường…).

### Phase 3a: CMS lõi (`/admin`)

- **Bảng mới:**
    - `content_revisions`: mỗi lần sửa là một phiên bản đầy đủ (snapshot JSON).
    - `audit_logs`: chỉ ghi thêm, không sửa hay xoá được.
- **Quy trình:** Nháp → Chờ duyệt → Xuất bản, có thêm "Trả lại để sửa" kèm góp ý.
    - Nội dung đang xuất bản **không đổi** khi editor sửa. Thay đổi chỉ ra trang công khai khi admin duyệt.
    - **Editor không xuất bản được.** Người viết hoặc sửa một bản **không tự duyệt** được bản đó,
      kể cả khi là admin.
    - Khi xuất bản, hệ thống kiểm tra lại toàn bộ dữ liệu và chặn nếu thiếu mục giải thích bắt buộc.
    - Admin có thể gỡ xuất bản, lưu trữ, và **khôi phục** phiên bản cũ thành bản nháp mới (vẫn phải duyệt lại).
- **Xem trước:** hiện bản nháp bằng đúng trang công khai, có banner cam.
    - Cơ chế: bản nháp được ghi vào database trong một transaction rồi luôn bị rollback.
    - Không bao giờ ghi vào cache. Trang có header `noindex`.
- **Trình soạn:** bài học, ngữ pháp và từ vựng.
    - Ngữ pháp có đủ 9 mục, cách chia, thành phần, ví dụ, lỗi hay gặp, liên kết, tham khảo, SEO.
    - Ô tiếng Nhật xem trước furigana ngay khi gõ.
    - Sơ đồ nhập dạng JSON, kiểm tra ngay bằng cùng bộ quy tắc với server và xem trước bằng renderer thật.
- **Trang quản trị:** tổng quan (đếm theo trạng thái, hàng chờ duyệt, bản nháp của tôi), nhật ký thao tác,
  người dùng và vai trò (không tự đổi vai trò của mình).
- **Sidebar:** hiện mục theo quyền: Học tập / Nội dung / Quản trị.
- **Test:** 16 test mới cho quy trình (167 test backend). Đã chạy thử cả luồng trong trình duyệt thật:
  editor lưu → xem trước → gửi duyệt → admin thấy trong hàng chờ → trả lại kèm góp ý.

### Phase 3b: phần còn lại của CMS

- **Trình dựng sơ đồ dạng biểu mẫu:** biểu mẫu được **sinh tự động từ JSON Schema** của từng loại sơ đồ
  (thêm/xoá/đổi thứ tự mục, chọn vai trò bằng danh sách, ô tiếng Nhật có furigana). Lỗi hiện **ngay cạnh ô sai**,
  bằng tiếng Việt. Vẫn chuyển được sang chế độ JSON. Loại mới tự có khung trống đủ phần bắt buộc.
- **Trình soạn bảng so sánh** (`/admin/content/comparison`): chọn 2–4 mẫu theo thứ tự cột, soạn bảng bằng biểu mẫu.
  Server **chặn `grammar_slug` không thuộc các mẫu đã chọn**, và không cho xuất bản khi còn mẫu chưa xuất bản.
- **Xem khác biệt:** khi sửa nội dung đã xuất bản, khung bên phải liệt kê **từng trường thay đổi**
  (cũ gạch đỏ, mới màu xanh), để người duyệt biết chính xác mình đang duyệt gì.
- **Media** (`/admin/media` và bộ chọn trong trình soạn từ vựng, ví dụ ngữ pháp):
    - Ảnh được **giải mã và mã hoá lại thành WebP** (tối đa 1600px). Vì chỉ giữ lại điểm ảnh nên **EXIF/GPS, mã độc
      và tệp giả dạng đều bị loại**. Bắt buộc có mô tả ảnh.
    - Âm thanh được kiểm tra **bằng nội dung thật của tệp**, không tin đuôi tên tệp: chỉ MP3, M4A/AAC, OGG, tối đa 5 MB.
    - Tên tệp là mã SHA-256 của nội dung: một tệp tải lên hai lần chỉ lưu một lần.
    - Chỉ editor/admin tải được; giới hạn 30 lần/phút; mỗi lần tải được ghi nhật ký.
    - nginx phục vụ `/storage` trực tiếp (không cần symlink `storage:link`, vốn không ổn định trên Windows).
    - Trang từ vựng công khai hiện **ảnh minh hoạ và nút nghe**; câu ví dụ có nút nghe. Âm thanh chỉ tải khi bấm.
- **Cache:** xoá cache sau khi đổi danh sách mẫu của bảng so sánh; bản xem trước không còn xoá cache thật.
- **Test mới:** 26 test backend (quy trình bảng so sánh, diff, tải media kể cả tệp PHP/SVG/HTML giả dạng),
  14 test frontend (biểu mẫu sinh từ schema).

### Phase 4: Bài tập

- **8 dạng câu hỏi**, chấm bằng 3 bộ chấm ở server: chọn phương án (chọn đáp án, chọn trợ từ, tìm chỗ sai,
  chọn mẫu ngữ pháp), gõ chữ (điền chỗ trống, chia động từ, dịch câu) và sắp xếp câu.
- **Đáp án không bao giờ xuống trình duyệt trước khi trả lời.** Trang bài tập không chứa cờ đúng/sai, giải thích hay
  đáp án; có test quét cả HTML. Các mảnh câu sắp xếp bị xáo với mã không đoán được (HMAC theo khoá ứng dụng),
  và **thứ tự phương án cũng được xáo** để đáp án đúng không luôn ở vị trí A.
- **Chấm chữ gõ vào:** bỏ qua dấu câu, khoảng trắng, chữ hoa/thường, chữ full-width; nhưng **vẫn khắt khe với tiếng Nhật**
  (たべて ≠ たべで, コーヒー ≠ コヒー). Đáp án có furigana {食|た}べて chấp nhận cả 食べて và たべて.
- **Sau khi trả lời:** đúng/sai, đáp án đúng, giải thích, **"Vì sao sai" cho từng phương án sai**, và liên kết ôn lại ngữ pháp.
- **Luyện tập** (biết kết quả ngay) và **Kiểm tra** (kết quả khi nộp bài).
- **Khách** làm thử không cần đăng nhập, không lưu gì. **Học viên** được lưu lượt làm bài: câu trả lời đầu tiên mới tính,
  điểm tính ở server, chỉ chủ lượt làm mới xem và trả lời được. Trang hiện điểm lần làm trước.
- **CMS:** bài tập đi qua đúng quy trình duyệt như nội dung khác. Trình soạn có hướng dẫn cho từng dạng.
  **Không xuất bản được khi còn phương án sai chưa có giải thích.** Mỗi câu hỏi có mã cố định, nên sửa và xuất bản lại
  **không làm mất câu trả lời cũ** của người học.
- **Liên kết:** bài tập hiện ở trang bài học, ở bước 9 (Luyện tập) của trang ngữ pháp, và trong sitemap.
- **Nội dung mẫu (local):** 3 bài tập, 16 câu, cho bài 1, 16, 24. Có test kiểm tra mọi câu mẫu hợp lệ và tự chấm đúng.
  **Chưa được giáo viên duyệt.**
- **Test mới:** 49 test backend (bộ chấm, chuẩn hoá chữ, rò rỉ đáp án, quyền, lượt làm, CMS), 4 test frontend.

### Phase 5: Từ vựng và ôn tập ngắt quãng (SRS)

- **Luyện từ vựng theo bài** (`/jlpt/n5/bai-16/luyen-tu-vung`), mở cho cả khách, **không lưu kết quả**. 6 chế độ:
  Nhật → Việt, Việt → Nhật, nghe, nhìn hình, điền từ vào câu, thẻ ghi nhớ.
    - **Chỉ hiện chế độ mà dữ liệu cho phép** (từ không có âm thanh/hình thì không có chế độ nghe/hình).
    - Phương án sai lấy từ cùng cấp độ, **ưu tiên cùng loại từ**, không trùng nghĩa hay cách viết.
    - Chế độ điền câu chỉ dùng câu ví dụ có chứa đúng từ đó.
    - Trang có `noindex` vì mỗi lần mở là một vòng ngẫu nhiên.
- **Ôn tập ngắt quãng** (`/on-tap`), chỉ cho học viên đã đăng nhập:
    - Nút **"Thêm vào ôn tập"** ở trang bài học và trang từ. Mỗi từ có **2 thẻ riêng** (Nhật → Việt, Việt → Nhật).
    - **Thuật toán SM-2 theo cách của Anki** (bước 1 và 10 phút, độ dễ 2,5, tối thiểu 1,3, Khó ×1,2, Dễ ×1,3,
      fuzz để thẻ không dồn cùng ngày). Mọi thông số nằm trong `config/srs.php`.
    - **Ngày học bắt đầu lúc 04:00 giờ Việt Nam**: ôn lúc 23:00 thì "1 ngày" là sáng hôm sau.
    - Tối đa **20 từ mới mỗi ngày**. Thẻ Việt → Nhật chỉ xuất hiện sau khi thẻ Nhật → Việt đã thuộc và **không
      cùng ngày** với nó.
    - Mỗi nút hiện trước thời gian ôn lại ("ôn lại sau 4 ngày"). Phím tắt: Space lật thẻ, 1–4 để chọn.
    - **Bấm hai lần hoặc mở hai tab không bị tính hai lần** (khoá thẻ + đếm số lần ôn). Không chấm được thẻ
      chưa đến hạn.
    - **Lịch sử ôn chỉ ghi thêm**, đủ dữ liệu để sau này chuyển sang FSRS.
    - Từ bị gỡ xuất bản thì thẻ của nó **tạm dừng**. Mỗi người chỉ thấy và chấm thẻ của mình, kể cả admin.
- **Dữ liệu mẫu:** thêm 8 từ cho bài 16 (tự viết, **chưa được duyệt**).
- **Sửa thêm:** ghi chú của từ trước đây hiện nguyên ký hiệu `{人|じん}`; giờ hiện furigana đúng.
- **Test mới:** 22 test thuật toán (khoảng cách, quên, giới hạn độ dễ, fuzz, ngày học theo múi giờ),
  21 test tích hợp (thêm từ, hàng đợi, giới hạn từ mới, chấm trùng, quyền riêng tư, luyện tập), 6 test frontend.

### Phase 6: Tiến độ học

- **Bảng mới:** `user_lesson_progress`, `user_grammar_progress`, `daily_activity` (mỗi người một dòng mỗi ngày học),
  thêm cột `suspended_at` cho thẻ ôn tập.
- **Ghi tự động** (chỉ học viên đã đăng nhập, khách không để lại gì): mở bài học, xem trang ngữ pháp, mỗi câu trả lời
  bài tập (tính đúng/sai cho mẫu ngữ pháp của câu, nếu không có thì của bài tập), mỗi lần chấm thẻ ôn tập.
  Mỗi lần ghi là **một câu upsert**, hai request cùng lúc không làm mất số đếm.
- **Nút "Đánh dấu đã học xong"** cuối trang bài học (bấm lại để bỏ). Chỉ lần đầu mới cộng vào hoạt động trong ngày.
- **Chuỗi ngày học:** ngày học tính theo giờ Việt Nam, **đổi ngày lúc 04:00** (giống SRS). Chưa học hôm nay thì chuỗi
  vẫn còn đến hết ngày. Có kỷ lục chuỗi dài nhất. Mọi hoạt động đều tính: ôn thẻ, trả lời bài tập, xem ngữ pháp, học xong bài.
- **Chủ đề yếu:** mẫu ngữ pháp có **từ 3 câu trả lời và đúng dưới 70%**, xếp yếu nhất lên đầu, kèm link ôn lại.
  Mẫu bị gỡ xuất bản tự biến mất khỏi danh sách.
- **Góc học tập (`/dashboard`):** chuỗi ngày + 7 ngày gần nhất, số thẻ cần ôn, số từ đã thuộc, **bài nên học tiếp**
  (bài đang học dở gần nhất, nếu không thì bài đầu tiên chưa xong), chủ đề yếu, bài tập gần đây.
- **Trang Tiến độ (`/tien-do`):** bản đồ hoạt động 12 tuần, từng bài học (trạng thái, số từ đang ôn/đã thuộc),
  ngữ pháp kèm tỉ lệ đúng, lịch sử bài tập. Có link trong menu trên và sidebar.
- **"Bỏ khỏi ôn tập"** ở trang từ và ngay trong phiên ôn. Thẻ được **tạm dừng chứ không xoá**: thêm lại thì giữ nguyên tiến độ cũ.
  Thẻ đã bỏ không chấm được.
- **Sửa:** "từ đã thuộc" trước đây đếm thẻ (một từ có 2 thẻ); giờ đếm theo từ.
- **Test mới:** 6 test chuỗi ngày/ngày học (qua 04:00, cuối tháng, ngày tương lai), 6 test tích hợp (ghi tiến độ,
  bài tiếp theo, chủ đề yếu, bỏ/thêm lại từ, quyền riêng tư), 3 test frontend.
- **Tài khoản demo local:** `hocvien@example.test` / `password` (học viên).

### Nội dung N5 đầy đủ (xong, chưa duyệt)

Bạn chọn: **ngữ pháp viết đầy đủ** (7 mục bắt buộc, 3–5 ví dụ, lỗi hay gặp), **từ vựng đủ theo bài**, **kanji N5 có cả CMS**.

- **Cách làm:** mỗi bài một tệp `database/content/n5/bai-XX.php` (định dạng ghi ở đầu `bai-01.php`), nạp bằng
  `N5CurriculumSeeder` (chạy sau `DemoContentSeeder`). Chạy lại nhiều lần không bị trùng.
- **Test tự kiểm tra mọi tệp** (`tests/Feature/Content/CurriculumTest.php`): furigana hợp lệ, đủ mục bắt buộc,
  từ 3 ví dụ và 1 lỗi sai trở lên, động từ có nhóm, slug không trùng, mọi trang bài và trang ngữ pháp mở được.
- **Đã xong:** bài 1 (thêm ですか, も, の), bài 2 (これ/この, A hay B, の thay danh từ), bài 3 (ここ, vị trí, いくら),
  bài 4 (giờ, thể ます 4 dạng, に thời điểm, から～まで, と "và"), bài 5 (へ, どこも, で phương tiện, と "cùng với",
  いつ + ngày tháng), bài 6 (を, で nơi hành động, Vませんか, Vましょう), bài 7 (で công cụ, あげます, もらいます, もう Vました),
  bài 8 (tính từ い/な, phủ định, とても/あまり, どう/どんな, が "nhưng"), bài 9 (が すき/わかります/あります, mức độ, から, どうして),
  bài 10 (あります/います, vị trí, や～など), bài 11 (từ đếm, vị trí số lượng, khoảng thời gian, かかります/ぐらい, tần suất ～に～回,
  だけ), bài 12–15 (quá khứ của tính từ, so sánh, ほしい/たい, thể て và các mẫu ～て), bài 16–18 (nối câu, thể ない, thể từ điển),
  bài 19–21 (thể た, thể thông thường, と思います/と言います, でしょう), bài 22–25 (mệnh đề định ngữ, とき/と, くれます, たら/ても).
  **Đủ 25 bài: 99 mẫu ngữ pháp, 980 từ** (chưa tính bản demo).
- **Kanji N5 (xong 2027-01-01):** 104 chữ, 261 từ ví dụ trong `database/content/n5/kanji.php`, nạp bằng `N5KanjiSeeder`.
  Trang `/kanji` (chia 10 chủ đề) và `/kanji/{slug}`: âm Hán Việt, âm on/kun, số nét, mẹo nhớ, từ ví dụ, từ vựng trong bài có chữ đó,
  chữ trước/sau. CMS: loại nội dung `kanji` dùng chung quy trình nháp → duyệt → xuất bản, có xem trước và lịch sử.
  Test: dữ liệu hợp lệ theo đúng luật của CMS, mọi trang mở được, ẩn bản nháp, quy trình CMS.
- **Sơ đồ N5 (xong 2027-01-01):** 108 sơ đồ, **đủ cả 105 mẫu ngữ pháp**, trong `database/content/n5/diagrams.php`; 9 trang so sánh trong
  `comparisons.php` (thêm 1 trang demo). Nạp bằng `N5DiagramSeeder`. Hàm viết tắt dùng chung cho N5 và N4: `database/content/diagram-helpers.php`.
- **Bài tập N5:** 28 bộ, 201 câu, **đủ 25 bài**, mẫu ngữ pháp nào cũng có ít nhất một câu. Trong `exercises.php`, nạp bằng `N5ExerciseSeeder`.
  `LevelPracticeTest` tự chấm từng câu và báo lỗi nếu một mẫu ngữ pháp không có sơ đồ.
- **Lưu ý kanji:** JLPT không công bố danh sách chính thức; đây là các chữ thường gặp ở N5. Chưa có hình thứ tự nét (cần nguồn có
  giấy phép phù hợp) và chưa có ôn tập SRS cho kanji.
- Như nội dung demo: **chưa được giáo viên duyệt**, chỉ dùng ở local. Câu ví dụ do mình tự viết, không chép giáo trình.

### Nội dung N4 và chuyển cấp độ (xong 2027-01-01, chưa duyệt)

- **Bài 26–50:** 87 mẫu ngữ pháp, 743 từ, trong `database/content/n4/bai-XX.php`, cùng định dạng và cùng bài test với N5.
- **Kanji N4:** 179 chữ trong `database/content/n4/kanji.php`, không trùng chữ nào của N5.
- **Nạp dữ liệu:** `N4CurriculumSeeder` rồi `N4KanjiSeeder` (chạy sau N5; chạy lại không bị trùng).
- **Chuyển cấp độ:** trang ngữ pháp, từ vựng, kanji có nút N5/N4. N5 giữ URL cũ, N4 dùng `?level=n4`; cấp độ lạ trả 404.
  Bài 25 nối sang bài 26. Danh sách N4 có trong sitemap.
- **Giao diện:** mỗi cấp độ một màu (N5 chàm, N4 mận), đặt bằng `data-level` trong `app.css`.
- **Sơ đồ:** 91 sơ đồ, **đủ cả 87 mẫu**, trong `diagrams.php`; 6 trang so sánh các mẫu dễ nhầm trong `comparisons.php`.
  Nạp bằng `N4DiagramSeeder`.
- **Bài tập:** 25 bộ, 150 câu (mỗi bài 6 câu), trong `exercises.php`, nạp bằng `N4ExerciseSeeder`. Test tự chấm từng câu.
- **Chưa có:** giáo viên duyệt.

### Giao diện dễ đọc hơn cho trang học (2027-01-01)

- **Font nằm trong dự án** (trước đây tải qua mạng, hỏng là rơi về font của Windows): **Be Vietnam Pro** cho tiếng Việt,
  **BIZ UDPGothic** cho tiếng Nhật (font thiết kế cho dễ đọc). Lớp `.learn` trong `app.css` đặt **một thang cỡ chữ gọn** cho mọi trang học (chữ thường 15px, furigana từ 13px).
- **Trang chi tiết ngữ pháp tóm tắt trước:** mẫu, nghĩa, cách ghép, ví dụ, sơ đồ, lỗi hay gặp. Phần giải thích dài thu gọn trong
  "Giải thích chi tiết". Chữ quan trọng chỉ in đậm, **không bôi màu nền**; N4 dùng màu xanh ngọc, mỗi phần nằm trong khung trắng.
- **Danh sách từ vựng và ngữ pháp** thành hàng thẳng cột. Furigana chỉ nằm trên kanji (`wordFurigana.ts`), ẩn được bằng nút "Ẩn furigana".
- **Trang bài học:** nút nhảy tới Ngữ pháp / Từ vựng / Bài tập; ba kiểu luyện tập nằm cùng một hàng.
- **Máy chủ dev** không còn canh `storage` và các thư mục dữ liệu: hàng nghìn file âm thanh từng làm nó bị treo.

### Đăng nhập Google và giao diện tài khoản (xong 2027-01-01)

- Laravel Socialite, cột `users.google_id`. Chỉ tự liên kết với tài khoản cũ khi **cả hai phía đã xác minh email**; tài khoản bật 2FA vẫn
  phải nhập mã. Khoá đặt trong `.env` (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`), redirect URI: `{APP_URL}/auth/google/callback`.
- Các trang tài khoản dùng bố cục hai cột (`AuthSplitLayout`).
- **Đã bỏ passkey** (tắt trong `config/fortify.php`, xoá giao diện). Bảng `passkeys` vẫn giữ, đang trống.
- **Trước khi ra mắt:** tạo client secret mới, thêm redirect URI của tên miền thật.

### Phase 7: bảo mật và vận hành (xong 2027-01-01)

- **Content-Security-Policy** cho mọi trang, không có `unsafe-eval` hay `unsafe-inline` cho script. Bộ kiểm tra sơ đồ
  (Ajv) được biên dịch sẵn: đổi schema thì chạy `npm run build:validators`, quên chạy là test báo lỗi.
- **Thư viện:** `cbor-php` đã vá; `composer audit` và `npm audit` (production) không còn cảnh báo.
- **Trang lỗi** tiếng Việt (403, 404, 419, 429, 500, 503). Hết phiên khi gửi form thì quay lại trang kèm thông báo.
- **Production:** `docker-compose.prod.yml`, `scripts/deploy.sh`, HTTPS tự động, sao lưu hằng ngày, `/up` báo lỗi khi
  MySQL hoặc Redis hỏng. CI build thử các image.
- **Đã thử trên máy:** deploy, trang công khai và `/admin` không lỗi CSP trong Chrome, sao lưu rồi khôi phục,
  tắt Redis (`/up` trả 500), tắt SSR (trang vẫn chạy). **Chưa thử** trên VPS thật, với tên miền và email thật.

### Âm thanh, luyện nghe và phát âm (N5 và N4, 2027-01-01)

- **Giọng đọc:** `php artisan audio:generate n5` (hoặc `n4`) tạo MP3 cho từ và câu ví dụ bằng VOICEVOX (chạy trên máy, không gửi dữ liệu đi đâu).
  Câu hỏi – đáp có hai giọng. Máy đọc khác furigana của mình thì **không lưu** và báo ra. Bắt buộc ghi nguồn giọng ở chân trang.
- **Luyện nghe** (mỗi bài): nghe chọn từ, nghe chọn nghĩa, nghe câu, nghe và viết lại (kana hoặc romaji).
- **Luyện phát âm:** nghe mẫu (thường, chậm), thu âm, nghe lại rồi tự so sánh. Bản thu chỉ nằm trên máy người học.
- **Trọng âm** do máy ước lượng, **cần giáo viên duyệt**. Sửa trong CMS thì lệnh trên không ghi đè.
- Chạy lại seeder nội dung sẽ tạo lại câu ví dụ và làm mất liên kết âm thanh: chạy lại lệnh trên để gắn lại (rất nhanh).

---

## Chưa làm

### Việc cần bạn làm

- [ ] Mở tab **Actions** trên GitHub xem CI có xanh không. Mình chưa xem được vì máy không có `gh`.
- [ ] Xoá tay thư mục rác tên `C` trong `nihongo-visual`. Nó đã bị loại khỏi git.
- [ ] Nhờ giáo viên tiếng Nhật duyệt **toàn bộ nội dung mẫu**. Tất cả đều chưa được duyệt (`editorial_reviewed_at` trống).
      Chú ý: trợ từ に trong もらいます, から trong てから, và phần trợ từ của あげます.
- [ ] Trả lời các câu hỏi còn mở ở mục 12 của bản đề xuất. Hiện mình đang dùng phương án mặc định:
      URL tiếng Việt, SM-2 trước, chỉ admin được xuất bản, chưa chọn cách tính thẻ SRS, chưa chọn nơi deploy.
- [ ] Kiểm tra pháp lý về bản quyền Minna no Nihongo trước khi ra mắt, nhất là danh sách từ vựng theo bài.

### Còn lại của CMS (để sau, không chặn Phase 4)

- [ ] Kéo-thả trên sơ đồ: mình chọn **biểu mẫu** thay vì kéo-thả, vì vị trí ô do hệ thống tự sắp xếp
      (desktop và mobile khác nhau), nên kéo-thả vị trí không có tác dụng. Nếu bạn vẫn muốn kéo-thả, báo mình.
- [ ] Sửa mô tả/nguồn/giấy phép của media đã tải, và xoá media không còn dùng.
- [ ] Chưa có tệp âm thanh hay ảnh thật nào: cần **tự thu âm hoặc dùng nguồn có giấy phép**.

### Phase 7: phần còn lại

- [ ] Chọn VPS và tên miền, rồi triển khai theo [deployment.md](deployment.md).
- [ ] Đo tốc độ và SEO (Lighthouse) trên bản production.
- [ ] Duyệt toàn bộ nội dung N5 và N4, rồi mới nạp lên production.
- [ ] Đặt nơi chứa bản sao lưu ngoài VPS, và dịch vụ gọi `/up` mỗi phút.

### Nợ kỹ thuật và chỗ lệch so với kế hoạch

- **Luyện từ vựng** chấm ngay trên trình duyệt (đáp án đi kèm câu hỏi), vì từ vựng vốn đã công khai và
  không lưu gì. Phần có lưu (ôn tập) chấm ở server.
- **Múi giờ** của ngày học và chuỗi ngày là chung cho mọi người (`config/srs.php`), chưa có cài đặt múi giờ riêng
  cho từng người như kế hoạch. Đủ cho người học ở Việt Nam.
- **Chủ đề yếu** tính trên toàn bộ lịch sử trả lời, nên một mẫu đã yếu cần trả lời đúng nhiều lần mới hết yếu.
- **Trạng thái "đã thuộc"** không lưu riêng: là thẻ đang ôn có khoảng cách từ 21 ngày.
- Chế độ điền câu chỉ khớp đúng cách viết trong từ điển (thể ます), nên câu dùng thể khác của từ sẽ không được chọn.

- **API bài tập:** kế hoạch là `/api/v1` với Sanctum. Thực tế là route JSON dùng phiên đăng nhập + CSRF của web
  (`/bai-tap/{slug}/kiem-tra`, `/luot-lam/{id}/...`), an toàn như nhau cho web. Sanctum để khi có app mobile.
- **Câu trả lời trước Phase 6** không được tính vào chủ đề yếu (chỉ tính từ khi có bảng tiến độ).
- **Dịch sang tiếng Việt** chỉ chấm theo danh sách câu được chấp nhận, nên câu dịch đúng nhưng khác chữ có thể bị chấm sai.
  Nên ưu tiên dịch Việt → Nhật, hoặc liệt kê nhiều cách dịch.

- **Lighthouse SEO ≥ 95** (tiêu chí của Phase 1): chưa đo.
- **Test bàn phím cho sơ đồ** (tiêu chí của Phase 2): mỗi ô là một nút bấm nên dùng được bằng bàn phím,
  nhưng chưa có test riêng cho điều hướng bằng bàn phím.
- **Dạng mobile:** kế hoạch là mỗi loại sơ đồ có renderer mobile riêng. Thực tế dùng chung một dạng danh sách,
  được dựng từ dữ liệu riêng của từng loại; bảng so sánh có dạng riêng.
- **Nội dung mẫu:** kế hoạch là để ở trạng thái "chờ duyệt". Thực tế đang để "đã xuất bản" để xem được ở local
  (chỉ chạy ở môi trường `local`, và đánh dấu chưa duyệt).
- **Cảnh báo dev `Extraneous non-props attributes`** ở các trang public (có từ Phase 1): vô hại, chưa sửa.
- **Collation cho cột tiếng Nhật có ràng buộc unique** (rủi ro đã nêu trong bản đề xuất): chưa kiểm tra lại.
- **Editor:** VS Code báo lỗi "Undefined type" vì `vendor/` nằm trong Docker volume. Lỗi giả, PHPStan vẫn đạt.
  Chuyển dự án sang WSL2 sẽ hết lỗi này.
