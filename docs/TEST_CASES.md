# Bảng Test Case & Kiểm thử Hệ thống (LAB 01 – LAB 04)

## 1. Kiểm thử Chức năng & Phân quyền (LAB 01 – LAB 02)
| Mã TC | Kịch bản | Đầu vào | Kết quả mong đợi | Trạng thái |
| :--- | :--- | :--- | :--- | :---: |
| TC-01 | Đăng nhập Admin | `admin@ltw.edu.vn` / đúng mật khẩu | Tái tạo Session ID, vào `/dashboard` | Đạt |
| TC-02 | Đăng nhập sai | `admin@ltw.edu.vn` / sai mật khẩu | Báo lỗi chung, ghi `LOGIN_FAILED` vào `audit_logs` | Đạt |
| TC-03 | Đăng ký tài khoản | Họ tên, email mới, mật khẩu >= 6 ký tự | Hash mật khẩu bằng `password_hash`, gán quyền `Student` | Đạt |
| TC-04 | Phân quyền Lecturer | Đăng nhập `lecturer@ltw.edu.vn` | Che SĐT, CCCD, Email qua `DataMaskingService` | Đạt |
| TC-05 | Chống IDOR (Student) | `student@ltw.edu.vn` truy cập `/students/show?id=2` | Trả về `403 Forbidden` | Đạt |

## 2. Kiểm thử Bảo mật (LAB 03)
| Mã TC | Lỗ hổng | Dữ liệu tấn công mô phỏng | Cơ chế ngăn chặn | Trạng thái |
| :--- | :--- | :--- | :--- | :---: |
| SEC-01 | SQL Injection | `' OR '1'='1` | PDO Prepared Statements | Đạt |
| SEC-02 | XSS | `<script>alert(1)</script>` | `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` | Đạt |
| SEC-03 | CSRF | Gửi POST thiếu `_csrf_token` | `CsrfTokenService::verify()` trả `403` | Đạt |

## 3. Kiểm thử Database, Transaction & Audit Logs (LAB 04)
- **Transaction:** `EnrollmentRepository::enrollWithTransaction()` và `ResultRepository::updateScoreAndRecalculate()` tự động `rollBack()` khi có lỗi.
- **Stored Procedure & Cursor:** `sp_recalculate_student_gpa` cập nhật GPA tự động sau khi chấm điểm; `sp_summary_course_scores` duyệt điểm bằng `CURSOR`.
- **Triggers:** `trg_students_after_insert` và `trg_students_after_delete` tự động ghi vết vào `audit_logs`.
