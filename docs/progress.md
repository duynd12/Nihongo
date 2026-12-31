# Nihongo Visual: tiến độ

Cập nhật: 2026-12-31. Kế hoạch gốc: [architecture-proposal.md](architecture-proposal.md), mục 10.

| Phase                      | Trạng thái                     | Git                |
| -------------------------- | ------------------------------ | ------------------ |
| 0. Nền tảng                | Xong                           | `c3eeb0a`, đã push |
| 1. Nội dung + trang public | Xong (có 1 lỗi, sửa ở Phase 2) | `699ff4f`, đã push |
| 2. Engine sơ đồ ngữ pháp   | Xong                           | Đã push            |
| 3. CMS                     | Chưa làm                       |                    |
| 4. Bài tập                 | Chưa làm                       |                    |
| 5. Từ vựng + SRS           | Chưa làm                       |                    |
| 6. Tiến độ học             | Chưa làm                       |                    |
| 7. Hoàn thiện + ra mắt     | Chưa làm                       |                    |

Lần chạy kiểm tra gần nhất (Phase 2): 151 test Pest, 74 test Vitest, PHPStan, Pint, `vp check`,
vue-tsc và `build:ssr` đều đạt. Đã xem thử bằng trình duyệt thật (Edge headless), desktop và mobile.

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

### Phase 3: CMS (bước tiếp theo)

- [ ] Giao diện admin.
- [ ] Quy trình: Nháp → Chờ duyệt → Xuất bản → Lưu trữ. Editor không được tự xuất bản.
- [ ] Lịch sử chỉnh sửa (`content_revisions`), khôi phục bản cũ, xem trước trước khi xuất bản.
- [ ] Trình soạn bài học, ngữ pháp, từ vựng, ví dụ.
- [ ] Trình dựng sơ đồ. Khi lưu phải dùng `DiagramValidator`.
- [ ] Tải media lên: kiểm tra mime và dung lượng, xử lý lại ảnh.
- [ ] Nhật ký thao tác (`audit_logs`).
- [ ] Khi lưu bảng so sánh, kiểm tra `grammar_slug` trong định nghĩa khớp với các điểm ngữ pháp được gắn.
      Hiện chưa có kiểm tra này.
- [ ] Khi đổi danh sách ngữ pháp của một bảng so sánh (bảng trung gian) phải xoá cache.
      Hiện chỉ sự kiện lưu model mới xoá cache.

### Phase 4–7

- [ ] **4. Bài tập:** 8 dạng câu hỏi, chấm điểm ở server, đáp án không bao giờ gửi xuống trình duyệt trước khi nộp,
      giải thích cho từng phương án, lưu lượt làm bài.
- [ ] **5. Từ vựng + SRS:**
    - 6 chế độ luyện.
    - Bộ lập lịch SM-2 (có unit test), hàng đợi ôn tập, lịch sử ôn.
- [ ] **6. Tiến độ học:** bài đã học, ngữ pháp đã xem, từ đã thuộc, chuỗi ngày học, chủ đề yếu, dashboard.
- [ ] **7. Hoàn thiện:**
    - Content-Security-Policy. Cần biên dịch trước bộ kiểm tra Ajv để không phải cho phép `unsafe-eval`.
    - Dockerfile production, hiệu năng, trang lỗi, giám sát, sao lưu.
    - Duyệt toàn bộ nội dung N5.

### Nợ kỹ thuật và chỗ lệch so với kế hoạch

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
