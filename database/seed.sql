USE ltw_training_db;

INSERT IGNORE INTO roles (id, name, description) VALUES
(1, 'Admin', 'Quan tri vien he thong'),
(2, 'Manager', 'Quan ly dao tao'),
(3, 'Lecturer', 'Giang vien'),
(4, 'Student', 'Sinh vien');

INSERT IGNORE INTO permissions (id, name, description) VALUES
(1, 'students.view', 'Xem danh sach sinh vien'),
(2, 'students.manage', 'Them, sua, xoa sinh vien'),
(3, 'courses.view', 'Xem khoa hoc'),
(4, 'courses.manage', 'Quan ly khoa hoc'),
(5, 'audit.view', 'Xem nhat ky he thong'),
(6, 'backup.run', 'Sao luu co so du lieu');

INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
(1,1),(1,2),(1,3),(1,4),(1,5),(1,6),
(2,1),(2,2),(2,3),(2,4),(2,5),
(3,1),(3,3),
(4,3);

-- Mat khau mac dinh cho tat ca tai khoan mau: 123456
INSERT IGNORE INTO users (id, full_name, email, password_hash, role_id) VALUES
(1, 'Nguyen Van Admin', 'admin@ltw.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
(2, 'Tran Thi Quan Ly', 'manager@ltw.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
(3, 'Le Van Giang Vien', 'lecturer@ltw.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3),
(4, 'Lam Minh Quyen', 'student@ltw.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4);

INSERT IGNORE INTO departments (id, code, name) VALUES
(1, 'CNTT', 'Cong nghe Thong tin'),
(2, 'ATTT', 'An toan Thong tin');

INSERT IGNORE INTO classes (id, code, name, department_id) VALUES
(1, 'LTW24A', 'Lap trinh Web K24A', 1),
(2, 'ANM24B', 'An ninh Mang K24B', 2);

INSERT IGNORE INTO students (id, user_id, student_code, full_name, email, phone, national_id, class_id, gpa) VALUES
(1, 4, 'SV001', 'Lam Minh Quyen', 'student@ltw.edu.vn', '0912345678', '094204001234', 1, 3.65),
(2, NULL, 'SV002', 'Nguyen Minh Anh', 'anh.nm@ltw.edu.vn', '0987654321', '094204005678', 2, 3.40);

INSERT IGNORE INTO courses (id, course_code, title, credits, lecturer_id, max_students) VALUES
(1, 'WEB301', 'Lap trinh Web Nang cao PHP OOP', 4, 3, 40),
(2, 'SEC201', 'An ninh Mang va Bao mat Web', 3, 3, 35);

INSERT IGNORE INTO enrollments (id, student_id, course_id, score, status) VALUES
(1, 1, 1, 8.75, 'enrolled'),
(2, 2, 2, 8.20, 'enrolled');
