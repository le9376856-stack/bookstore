# PHP Bookstore - Bài thi GitHub CI/CD

Website PHP + MySQL, sử dụng cơ sở dữ liệu `bookstore.sql` được cung cấp: bảng `sach`, `loai`, `nhaxb` và các bảng quan hệ. Hiển thị danh sách sách, tìm kiếm, lọc theo loại, xem chi tiết.

## Chạy bằng Docker

1. Sao chép `.env.example` thành `.env`; đổi 2 mật khẩu MySQL (không commit `.env`).
2. `docker compose up -d --build`
3. Mở `http://localhost:8089`
4. Kiểm tra `http://localhost:8089/health.php`.

**Lưu ý:** MySQL chỉ tự nhập `database/bookstore.sql` khi volume lần đầu được tạo. Không dùng `docker compose down -v` khi cần giữ dữ liệu.

## GitHub Actions

Workflow `.github/workflows/deploy.yml` chạy kiểm tra cú pháp PHP + Docker Compose mỗi lần push lên `main`. Để tự động triển khai lên hosting hỗ trợ PHP/MySQL qua SSH, đặt GitHub repository variables `DEPLOY_ENABLED=true`, `DEPLOY_PATH` là document root đích; đặt secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY`, tùy chọn `DEPLOY_PORT`. Server đích phải có database MySQL `bookstore` đã import và các biến `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` cho PHP hoặc cấu hình tương đương. Không bật DEPLOY_ENABLED trước khi chuẩn bị hosting. Với hosting không hỗ trợ SSH, cần workflow theo giao thức nhà cung cấp.

Bản SQL trong repo **đã loại dữ liệu khách hàng, đơn hàng và mật khẩu mẫu cũ** trước khi chia sẻ công khai; giữ nguyên bảng và dữ liệu sách/danh mục/nhà xuất bản.
