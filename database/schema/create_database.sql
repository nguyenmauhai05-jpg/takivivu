-- ============================================================
-- Tạo Database TAKIVIVU
-- Ngày tạo: 2026-01-11
-- ============================================================

-- Tạo database nếu chưa tồn tại
CREATE DATABASE IF NOT EXISTS `takivivu` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

-- Sử dụng database
USE `takivivu`;

-- Thông báo kết quả
SELECT 'Database takivivu đã được tạo thành công!' AS Message;
