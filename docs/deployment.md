# Triển khai lên máy chủ (một VPS)

Cần: VPS Linux có Docker và Docker Compose (nên có từ 2 GB RAM), một tên miền, một dịch vụ gửi email (SMTP).

Caddy là cổng duy nhất mở ra ngoài, và tự xin chứng chỉ HTTPS. Sau nó là nginx → PHP, hàng đợi, lịch chạy, SSR,
MySQL, Redis và container sao lưu. Cấu hình nằm ở `docker-compose.prod.yml` và `docker/production/`.

## Lần đầu

1. Trỏ bản ghi DNS `A` của tên miền về IP của VPS. Mở cổng 80 và 443.
2. Lấy mã nguồn về, rồi tạo tệp cấu hình:
    ```sh
    cp .env.production.example .env.production && chmod 600 .env.production
    ```
    Điền mọi chỗ `CHANGE_ME`. Tạo `APP_KEY` bằng lệnh ghi sẵn trong tệp. **Cất một bản `.env.production` ở nơi khác**:
    mất `APP_KEY` thì dữ liệu đã mã hoá (ví dụ mã 2 lớp) không đọc lại được.
3. Đăng nhập Google: tạo client secret **mới** cho production, và thêm redirect URI
   `https://<tên miền>/auth/google/callback` trong Google Cloud Console.
4. Chạy `sh scripts/deploy.sh`.
5. Đăng ký tài khoản trên trang web, rồi cấp quyền admin:
    ```sh
    alias dc='docker compose --env-file .env.production -f docker-compose.prod.yml'
    dc exec app php artisan user:role ban@example.com admin
    ```
6. Nạp nội dung **sau khi giáo viên đã duyệt**, vì các lệnh này xuất bản ngay. Chỉ chạy một lần, trên cơ sở dữ liệu trống:

    ```sh
    dc exec app php artisan db:seed --force --class=DemoContentSeeder
    dc exec app php artisan db:seed --force --class=N5CurriculumSeeder
    dc exec app php artisan db:seed --force --class=N5KanjiSeeder
    dc exec app php artisan db:seed --force --class=N4CurriculumSeeder
    dc exec app php artisan db:seed --force --class=N4KanjiSeeder
    dc exec app php artisan db:seed --force --class=N5DiagramSeeder
    dc exec app php artisan db:seed --force --class=N5ExerciseSeeder
    dc exec app php artisan db:seed --force --class=N4DiagramSeeder
    dc exec app php artisan db:seed --force --class=N4ExerciseSeeder
    ```

    Không chạy `db:seed` không kèm `--class` với `APP_ENV=local`: nó tạo tài khoản mẫu có mật khẩu `password`.

7. Tạo âm thanh (sau khi nạp nội dung, mỗi cấp độ khoảng 1 giờ trên CPU). Engine cần khoảng 2 GB RAM, chạy xong thì tắt:
    ```sh
    dc --profile audio up -d voicevox
    dc exec app php artisan audio:generate n5
    dc exec app php artisan audio:generate n4
    dc --profile audio stop voicevox
    ```
    Lệnh chỉ bù phần còn thiếu nên chạy lại được. Giấy phép giọng đọc yêu cầu giữ dòng ghi nguồn ở chân trang.

## Cập nhật phiên bản

```sh
git pull && sh scripts/deploy.sh
```

Script build image, **sao lưu trước**, chạy migration, khởi động lại và chờ đến khi trang khoẻ.
Luôn build các image cùng lúc như script: nếu chỉ build lại `web`, tên tệp CSS/font có thể lệch với `app` và bị 404.

Quay lại bản cũ: `git checkout <commit cũ>` rồi chạy lại script. Migration không tự lùi; nếu bản mới đã đổi
cấu trúc bảng thì khôi phục thêm bản sao lưu vừa tạo.

## Sao lưu và khôi phục

Container `backup` tự sao lưu cơ sở dữ liệu và media vào `backups/`, giữ `BACKUP_KEEP_DAYS` ngày (mặc định 14).

```sh
dc exec backup sh /scripts/backup.sh                       # sao lưu ngay
dc exec backup sh /scripts/restore.sh db-….sql.gz media-….tar.gz --yes
dc exec app php artisan migrate --force && dc exec app php artisan cache:clear
```

Khôi phục **ghi đè** cơ sở dữ liệu. Media được giải nén đè lên; tệp tải lên sau bản sao lưu vẫn còn.

> Các bản sao lưu nằm trên chính VPS. Hãy chép `backups/` sang nơi khác mỗi ngày (rclone, rsync…),
> nếu không thì mất VPS là mất cả bản sao lưu.

## Giám sát

- `https://<tên miền>/up` trả 200 khi PHP, MySQL và Redis đều chạy, 500 khi có thứ hỏng. Cho một dịch vụ
  kiểm tra từ bên ngoài (UptimeRobot, Better Stack…) gọi mỗi phút.
- Log: `dc logs -f app web queue`. Nhận cảnh báo lỗi qua Slack: đặt `LOG_STACK=stderr,slack` và `LOG_SLACK_WEBHOOK_URL`.
- SSR hỏng thì trang vẫn mở được (trình duyệt tự dựng), nhưng SEO giảm: `dc ps ssr`.

## Thử trên máy cá nhân

Trong `.env.production` đặt `APP_DOMAIN=localhost`, `HTTP_PORT=8480`, `HTTPS_PORT=8443`,
`APP_URL=https://localhost:8443`. Chạy script, mở https://localhost:8443 (chứng chỉ tự ký).
