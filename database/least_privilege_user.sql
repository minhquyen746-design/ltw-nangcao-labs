-- LAB 04: Tai khoan MySQL quyen toi thieu cho ung dung (khong dung root)
CREATE USER IF NOT EXISTS 'ltw_app_user'@'localhost' IDENTIFIED BY 'AppUser@2026#';
GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE ON ltw_training_db.* TO 'ltw_app_user'@'localhost';
FLUSH PRIVILEGES;
