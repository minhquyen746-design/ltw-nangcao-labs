# Hệ thống Quản lý Đào tạo Trực tuyến (PHP OOP - 5 Labs)

Kiến trúc: **MVC + Repository + Service** (PSR-4 Autoload, PDO Prepared Statements).

## Cài đặt nhanh trên Ubuntu Server
1. `composer install`
2. `cp .env.example .env` và chỉnh thông tin DB.
3. Import `database/schema.sql`, `database/seed.sql`, `database/procedures_triggers.sql`.
4. Trỏ Apache VirtualHost DocumentRoot vào thư mục `public/`.
5. Tài khoản mẫu (mật khẩu mặc định `123456`):
   - `admin@ltw.edu.vn` (Admin)
   - `manager@ltw.edu.vn` (Manager)
   - `lecturer@ltw.edu.vn` (Lecturer)
   - `student@ltw.edu.vn` (Student)
