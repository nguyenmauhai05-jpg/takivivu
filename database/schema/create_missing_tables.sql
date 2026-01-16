-- ============================================================
-- Tạo các bảng còn thiếu cho TAKIVIVU
-- Ngày tạo: 2026-01-11
-- ============================================================

USE `takivivu`;

-- ============================================================
-- 1. Bảng Chuyến Bay (chuyen_bay)
-- ============================================================

CREATE TABLE IF NOT EXISTS `chuyen_bay` (
  `id_chuyen_bay` INT NOT NULL AUTO_INCREMENT,
  `ma_chuyen_bay` VARCHAR(20) NOT NULL COMMENT 'Mã chuyến bay (VD: VN123)',
  `hang_bay` VARCHAR(100) NOT NULL COMMENT 'Tên hãng bay',
  `id_san_bay_di` INT NOT NULL COMMENT 'ID sân bay đi',
  `id_san_bay_den` INT NOT NULL COMMENT 'ID sân bay đến',
  `gio_khoi_hanh` DATETIME NOT NULL COMMENT 'Giờ khởi hành',
  `gio_den` DATETIME NOT NULL COMMENT 'Giờ đến dự kiến',
  `gia_ve` DECIMAL(12,2) NOT NULL COMMENT 'Giá vé (VNĐ)',
  `so_ghe_trong` INT NOT NULL DEFAULT 0 COMMENT 'Số ghế còn trống',
  `tong_so_ghe` INT NOT NULL COMMENT 'Tổng số ghế',
  `trang_thai` ENUM('Đang bán', 'Hết vé', 'Đã bay', 'Hủy chuyến') NOT NULL DEFAULT 'Đang bán',
  `ghi_chu` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_chuyen_bay`),
  UNIQUE KEY `ma_chuyen_bay` (`ma_chuyen_bay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dữ liệu mẫu cho bảng chuyến bay
INSERT INTO `chuyen_bay` 
  (`ma_chuyen_bay`, `hang_bay`, `id_san_bay_di`, `id_san_bay_den`, `gio_khoi_hanh`, `gio_den`, `gia_ve`, `so_ghe_trong`, `tong_so_ghe`, `trang_thai`, `ghi_chu`) 
VALUES
  ('VN123', 'Vietnam Airlines', 1, 3, '2026-01-15 08:00:00', '2026-01-15 10:15:00', 2500000.00, 45, 180, 'Đang bán', 'Hà Nội - TP.HCM'),
  ('VJ456', 'VietJet Air', 1, 2, '2026-01-15 09:30:00', '2026-01-15 10:45:00', 1200000.00, 80, 180, 'Đang bán', 'Hà Nội - Đà Nẵng'),
  ('BB789', 'Bamboo Airways', 3, 3, '2026-01-16 14:00:00', '2026-01-16 15:00:00', 1800000.00, 120, 150, 'Đang bán', 'TP.HCM - Phú Quốc'),
  ('VN234', 'Vietnam Airlines', 2, 1, '2026-01-16 16:30:00', '2026-01-16 17:45:00', 1500000.00, 25, 180, 'Đang bán', 'Đà Nẵng - Hà Nội'),
  ('VJ567', 'VietJet Air', 3, 1, '2026-01-17 19:00:00', '2026-01-17 21:15:00', 2200000.00, 0, 180, 'Hết vé', 'TP.HCM - Hà Nội'),
  ('BB890', 'Bamboo Airways', 1, 3, '2026-01-18 11:00:00', '2026-01-18 13:00:00', 2100000.00, 60, 150, 'Đang bán', NULL);

-- ============================================================
-- 2. Bảng Tour (tour)
-- ============================================================

CREATE TABLE IF NOT EXISTS `tour` (
  `id_tour` INT NOT NULL AUTO_INCREMENT,
  `ten_tour` VARCHAR(200) NOT NULL COMMENT 'Tên tour',
  `mo_ta` TEXT DEFAULT NULL COMMENT 'Mô tả tour',
  `gia_tour` DECIMAL(12,2) NOT NULL COMMENT 'Giá tour (VNĐ)',
  `so_ngay` INT NOT NULL COMMENT 'Số ngày',
  `so_dem` INT NOT NULL COMMENT 'Số đêm',
  `loai_tour` ENUM('Trong nước', 'Ngoài nước') NOT NULL DEFAULT 'Trong nước',
  `id_dia_diem` INT DEFAULT NULL COMMENT 'ID địa điểm',
  `so_cho_con_lai` INT DEFAULT 0 COMMENT 'Số chỗ còn lại',
  `ngay_khoi_hanh` DATE DEFAULT NULL COMMENT 'Ngày khởi hành',
  `trang_thai` ENUM('Còn chỗ', 'Hết chỗ', 'Đã khởi hành', 'Hủy') NOT NULL DEFAULT 'Còn chỗ',
  `hinh_anh` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tour`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dữ liệu mẫu cho bảng tour
INSERT INTO `tour` 
  (`ten_tour`, `mo_ta`, `gia_tour`, `so_ngay`, `so_dem`, `loai_tour`, `id_dia_diem`, `so_cho_con_lai`, `ngay_khoi_hanh`, `trang_thai`) 
VALUES
  ('Tour Hà Nội - Hạ Long 3N2Đ', 'Khám phá vịnh Hạ Long với du thuyền sang trọng, tham quan các địa danh nổi tiếng', 4500000.00, 3, 2, 'Trong nước', 1, 15, '2026-02-01', 'Còn chỗ'),
  ('Tour Đà Nẵng - Hội An 4N3Đ', 'Trải nghiệm phố cổ Hội An, Bà Nà Hills, bãi biển Mỹ Khê', 5200000.00, 4, 3, 'Trong nước', 2, 8, '2026-02-05', 'Còn chỗ'),
  ('Tour Sài Gòn - Phú Quốc 5N4Đ', 'Nghỉ dưỡng đảo ngọc, check-in các địa điểm hot', 7800000.00, 5, 4, 'Trong nước', 3, 20, '2026-02-10', 'Còn chỗ'),
  ('Tour Đà Lạt Lãng Mạn 3N2Đ', 'Khám phá thành phố ngàn hoa, thưởng thức đặc sản', 3900000.00, 3, 2, 'Trong nước', 1, 0, '2026-01-25', 'Hết chỗ'),
  ('Tour Nha Trang Biển Xanh 4N3Đ', 'Tắm biển, lặn ngắm san hô, tham quan đảo', 4800000.00, 4, 3, 'Trong nước', 2, 12, '2026-02-15', 'Còn chỗ');

-- ============================================================
-- 3. Bảng Đơn Hàng (don_hang)
-- ============================================================

CREATE TABLE IF NOT EXISTS `don_hang` (
  `id_don_hang` INT NOT NULL AUTO_INCREMENT,
  `id_khach_hang` INT NOT NULL COMMENT 'ID khách hàng',
  `loai_don_hang` ENUM('Khách sạn', 'Tour', 'Chuyến bay', 'Vận chuyển') NOT NULL,
  `id_san_pham` INT NOT NULL COMMENT 'ID của sản phẩm (hotel, tour, flight, transport)',
  `ngay_dat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_su_dung` DATE DEFAULT NULL COMMENT 'Ngày sử dụng dịch vụ',
  `so_luong` INT NOT NULL DEFAULT 1 COMMENT 'Số lượng (người, phòng, vé...)',
  `tong_tien` DECIMAL(12,2) NOT NULL,
  `trang_thai` ENUM('Chờ xác nhận', 'Đã xác nhận', 'Đã thanh toán', 'Hoàn thành', 'Đã hủy') NOT NULL DEFAULT 'Chờ xác nhận',
  `phuong_thuc_thanh_toan` VARCHAR(50) DEFAULT NULL,
  `ghi_chu` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_don_hang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dữ liệu mẫu cho bảng đơn hàng
INSERT INTO `don_hang` 
  (`id_khach_hang`, `loai_don_hang`, `id_san_pham`, `ngay_dat`, `ngay_su_dung`, `so_luong`, `tong_tien`, `trang_thai`, `phuong_thuc_thanh_toan`, `ghi_chu`) 
VALUES
  (1, 'Khách sạn', 1, '2026-01-10 10:30:00', '2026-01-20', 1, 2000000.00, 'Đã xác nhận', 'Chuyển khoản', 'Đặt phòng Standard 2 đêm'),
  (2, 'Chuyến bay', 1, '2026-01-11 14:20:00', '2026-01-15', 2, 5000000.00, 'Đã thanh toán', 'Thẻ tín dụng', 'Vé khứ hồi HAN-SGN'),
  (1, 'Tour', 1, '2026-01-09 09:15:00', '2026-02-01', 2, 9000000.00, 'Đã thanh toán', 'Tiền mặt', '2 người lớn'),
  (2, 'Chuyến bay', 2, '2026-01-11 16:45:00', '2026-01-15', 1, 1200000.00, 'Chờ xác nhận', NULL, NULL);

-- ============================================================
-- Kiểm tra dữ liệu
-- ============================================================

SELECT 'Bảng chuyến bay:' AS Info;
SELECT COUNT(*) AS total FROM chuyen_bay;

SELECT 'Bảng tour:' AS Info;
SELECT COUNT(*) AS total FROM tour;

SELECT 'Bảng đơn hàng:' AS Info;
SELECT COUNT(*) AS total FROM don_hang;
