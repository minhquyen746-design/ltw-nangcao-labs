# Hệ thống Quản lý Đào tạo Trực tuyến (PHP OOP — LAB 01 đến LAB 04)

Kiến trúc: **MVC + Repository + Service** (PSR-4 Autoload, PDO Prepared Statements, Bootstrap 5).

## Tài liệu & Sơ đồ đi kèm
- `docs/diagrams/ltw_diagrams.drawio`: Sơ đồ **Use Case**, **Class Diagram**, và **ERD** (mở bằng [app.diagrams.net](https://app.diagrams.net)).
- `docs/TEST_CASES.md`: Bảng Test Case chức năng, bảo mật và kiểm thử CSDL.

## Hướng dẫn cài đặt & chạy từ GitHub (Windows PHP 8 + MySQL 8)
1. Tải mã nguồn: `git clone https://github.com/minhquyen746-design/ltw-nangcao-labs.git`
2. Tạo bộ nạp PSR-4: `composer dump-autoload`
3. Cấu hình `.env`: `copy .env.example .env` và điền thông tin MySQL.
4. Nạp CSDL theo thứ tự: `database/schema.sql`, `database/seed.sql`, `database/procedures_triggers.sql` (tùy chọn `database/least_privilege_user.sql` để tạo user quyền tối thiểu).
5. Khởi chạy: `php -S localhost:8000 -t public` rồi mở `http://localhost:8000`.
