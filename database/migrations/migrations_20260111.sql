-- Migrations for Flight advanced features
USE `takivivu`;

-- Extend chuyen_bay with filters-related columns if missing
ALTER TABLE `chuyen_bay`
  ADD COLUMN IF NOT EXISTS `so_diem_dung` INT DEFAULT 0 AFTER `tong_so_ghe`,
  ADD COLUMN IF NOT EXISTS `has_wifi` TINYINT(1) DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `has_meal` TINYINT(1) DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `has_entertainment` TINYINT(1) DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `cabin` ENUM('Phổ thông','Phổ thông đặc biệt','Thương gia','Hạng nhất') DEFAULT 'Phổ thông';

-- Create price alerts table
CREATE TABLE IF NOT EXISTS `price_alerts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `route_from_id` INT NOT NULL,
  `route_to_id` INT NOT NULL,
  `travel_date` DATE NOT NULL,
  `expected_price` DECIMAL(12,2) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `status` ENUM('active','paused','triggered') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Optional: update sample data with stops/features
UPDATE `chuyen_bay` SET so_diem_dung = 0, has_wifi = 1, has_meal = 1, has_entertainment = 1, cabin = 'Phổ thông' WHERE so_diem_dung IS NULL;
