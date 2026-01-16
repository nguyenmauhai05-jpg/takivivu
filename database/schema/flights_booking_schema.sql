-- ============================================================
-- Schema cho hệ thống đặt vé máy bay
-- ============================================================

USE `takivivu`;

-- Bảng tuyến bay
CREATE TABLE IF NOT EXISTS `flight_routes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `from_city` VARCHAR(100) NOT NULL,
  `to_city` VARCHAR(100) NOT NULL,
  `from_code` VARCHAR(10),
  `to_code` VARCHAR(10),
  UNIQUE KEY `route_unique` (`from_city`, `to_city`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Bảng chuyến bay
CREATE TABLE IF NOT EXISTS `flights` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `flight_number` VARCHAR(20) NOT NULL UNIQUE,
  `airline` VARCHAR(100) NOT NULL,
  `from_city` VARCHAR(100) NOT NULL,
  `to_city` VARCHAR(100) NOT NULL,
  `departure_time` DATETIME NOT NULL,
  `arrival_time` DATETIME NOT NULL,
  `economy_price` DECIMAL(12,2) NOT NULL,
  `business_price` DECIMAL(12,2) NOT NULL,
  `total_seats` INT DEFAULT 180,
  `economy_seats_available` INT DEFAULT 150,
  `business_seats_available` INT DEFAULT 30,
  `status` ENUM('active','cancelled') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_from_to` (`from_city`, `to_city`),
  KEY `idx_departure` (`departure_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Bảng đơn đặt vé máy bay (mới)
CREATE TABLE IF NOT EXISTS `flight_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `flight_id` INT NOT NULL,
  `booking_reference` VARCHAR(20) UNIQUE NOT NULL,
  `passengers_count` INT NOT NULL,
  `seat_class` ENUM('economy','business') NOT NULL,
  
  -- Thông tin liên hệ
  `contact_first_name` VARCHAR(100) NOT NULL,
  `contact_last_name` VARCHAR(100) NOT NULL,
  `contact_email` VARCHAR(150) NOT NULL,
  `contact_phone` VARCHAR(20) NOT NULL,
  
  -- Chi tiết giá
  `subtotal` DECIMAL(12,2) NOT NULL,
  `vat` DECIMAL(12,2) NOT NULL,
  `service_fee` DECIMAL(12,2) NOT NULL,
  `insurance` DECIMAL(12,2) NOT NULL,
  `baggage_fee` DECIMAL(12,2) DEFAULT 0,
  `meal_fee` DECIMAL(12,2) DEFAULT 0,
  `total_price` DECIMAL(12,2) NOT NULL,
  
  -- Trạng thái
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `payment_status` ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
  `booking_status` ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  
  -- Thời gian
  `booking_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`flight_id`) REFERENCES `flights`(`id`),
  KEY `idx_booking_ref` (`booking_reference`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_booking_date` (`booking_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Bảng hành khách chi tiết
CREATE TABLE IF NOT EXISTS `flight_passengers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `title` VARCHAR(10) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `date_of_birth` DATE NOT NULL,
  `has_baggage` TINYINT(1) DEFAULT 0,
  `has_meal` TINYINT(1) DEFAULT 0,
  `seat_number` VARCHAR(10) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`booking_id`) REFERENCES `flight_bookings`(`id`) ON DELETE CASCADE,
  KEY `idx_booking_id` (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Bảng thanh toán chuyến bay
CREATE TABLE IF NOT EXISTS `flight_payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `transaction_id` VARCHAR(50) UNIQUE NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_status` ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
  `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `payment_gateway_response` TEXT NULL,
  
  FOREIGN KEY (`booking_id`) REFERENCES `flight_bookings`(`id`) ON DELETE CASCADE,
  KEY `idx_transaction` (`transaction_id`),
  KEY `idx_booking_id` (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dữ liệu mẫu cho các tuyến bay
INSERT INTO `flight_routes` (`from_city`, `to_city`, `from_code`, `to_code`) VALUES
('Hà Nội', 'TP.HCM', 'HAN', 'SGN'),
('Hà Nội', 'Đà Nẵng', 'HAN', 'DAD'),
('TP.HCM', 'Hà Nội', 'SGN', 'HAN'),
('TP.HCM', 'Đà Nẵng', 'SGN', 'DAD'),
('Đà Nẵng', 'Hà Nội', 'DAD', 'HAN'),
('Đà Nẵng', 'TP.HCM', 'DAD', 'SGN');

-- Dữ liệu mẫu cho chuyến bay
INSERT INTO `flights` 
(`flight_number`, `airline`, `from_city`, `to_city`, `departure_time`, `arrival_time`, `economy_price`, `business_price`, `total_seats`, `economy_seats`, `business_seats`) 
VALUES
('VN123', 'Vietnam Airlines', 'Hà Nội', 'TP.HCM', '2026-01-15 08:00:00', '2026-01-15 10:15:00', 2500000, 6500000, 180, 150, 30),
('VJ456', 'VietJet Air', 'Hà Nội', 'TP.HCM', '2026-01-15 09:30:00', '2026-01-15 11:45:00', 1200000, 4500000, 180, 150, 30),
('BB789', 'Bamboo Airways', 'Hà Nội', 'TP.HCM', '2026-01-15 14:00:00', '2026-01-15 16:15:00', 1800000, 5200000, 180, 150, 30),
('VN234', 'Vietnam Airlines', 'Hà Nội', 'Đà Nẵng', '2026-01-15 07:00:00', '2026-01-15 08:30:00', 1500000, 4000000, 180, 150, 30),
('VJ567', 'VietJet Air', 'Hà Nội', 'Đà Nẵng', '2026-01-15 10:00:00', '2026-01-15 11:30:00', 900000, 3000000, 180, 150, 30),
('BB890', 'Bamboo Airways', 'Hà Nội', 'Đà Nẵng', '2026-01-15 16:00:00', '2026-01-15 17:30:00', 1200000, 3500000, 180, 150, 30),
('VN345', 'Vietnam Airlines', 'TP.HCM', 'Hà Nội', '2026-01-15 11:00:00', '2026-01-15 13:15:00', 2500000, 6500000, 180, 150, 30),
('VJ678', 'VietJet Air', 'TP.HCM', 'Hà Nội', '2026-01-15 13:30:00', '2026-01-15 15:45:00', 1200000, 4500000, 180, 150, 30),
('VN456', 'Vietnam Airlines', 'TP.HCM', 'Đà Nẵng', '2026-01-15 06:00:00', '2026-01-15 07:45:00', 1800000, 5200000, 180, 150, 30),
('VJ789', 'VietJet Air', 'TP.HCM', 'Đà Nẵng', '2026-01-15 15:00:00', '2026-01-15 16:45:00', 1500000, 4200000, 180, 150, 30);

SELECT 'Schema flights booking đã được tạo thành công!' AS Message;
SELECT COUNT(*) AS total_flights FROM flights;
