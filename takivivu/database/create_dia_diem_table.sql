-- ============================================================
-- Tạo bảng Địa Điểm (dia_diem) cho TAKIVIVU
-- ============================================================

USE `takivivu`;

CREATE TABLE IF NOT EXISTS `dia_diem` (
  `id_dia_diem` INT NOT NULL AUTO_INCREMENT,
  `ten_dia_diem` VARCHAR(200) NOT NULL COMMENT 'Tên địa điểm',
  `loai_dia_diem` ENUM('SAN_BAY', 'THANH_PHO', 'TINH', 'QUOC_GIA', 'DIA_DIEM_DU_LICH') NOT NULL DEFAULT 'THANH_PHO',
  `ma_san_bay` VARCHAR(10) DEFAULT NULL COMMENT 'Mã sân bay IATA (VD: HAN, SGN, DAD)',
  `quoc_gia` VARCHAR(100) DEFAULT 'Việt Nam',
  `khu_vuc` VARCHAR(100) DEFAULT NULL COMMENT 'Khu vực (Miền Bắc, Miền Trung, Miền Nam)',
  `kinh_do` DECIMAL(10, 7) DEFAULT NULL COMMENT 'Longitude',
  `vi_do` DECIMAL(10, 7) DEFAULT NULL COMMENT 'Latitude',
  `mo_ta` TEXT DEFAULT NULL,
  `hinh_anh` VARCHAR(255) DEFAULT NULL,
  `trang_thai` ENUM('Hoạt động', 'Tạm ngưng') DEFAULT 'Hoạt động',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dia_diem`),
  KEY `idx_loai` (`loai_dia_diem`),
  KEY `idx_ma_san_bay` (`ma_san_bay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dữ liệu mẫu cho bảng địa điểm (Sân bay Việt Nam)
INSERT INTO `dia_diem` 
  (`ten_dia_diem`, `loai_dia_diem`, `ma_san_bay`, `quoc_gia`, `khu_vuc`, `kinh_do`, `vi_do`, `mo_ta`) 
VALUES
  ('Hà Nội - Sân bay Nội Bài', 'SAN_BAY', 'HAN', 'Việt Nam', 'Miền Bắc', 105.8019, 21.2212, 'Sân bay quốc tế Nội Bài'),
  ('Đà Nẵng - Sân bay Đà Nẵng', 'SAN_BAY', 'DAD', 'Việt Nam', 'Miền Trung', 108.1991, 16.0544, 'Sân bay quốc tế Đà Nẵng'),
  ('TP.HCM - Sân bay Tân Sơn Nhất', 'SAN_BAY', 'SGN', 'Việt Nam', 'Miền Nam', 106.6519, 10.8188, 'Sân bay quốc tế Tân Sơn Nhất'),
  ('Phú Quốc - Sân bay Phú Quốc', 'SAN_BAY', 'PQC', 'Việt Nam', 'Miền Nam', 103.9980, 10.1698, 'Sân bay quốc tế Phú Quốc'),
  ('Nha Trang - Sân bay Cam Ranh', 'SAN_BAY', 'CXR', 'Việt Nam', 'Miền Trung', 109.2194, 12.2488, 'Sân bay quốc tế Cam Ranh'),
  ('Đà Lạt - Sân bay Liên Khương', 'SAN_BAY', 'DLI', 'Việt Nam', 'Miền Nam', 108.3669, 11.7500, 'Sân bay Liên Khương'),
  ('Cần Thơ - Sân bay Cần Thơ', 'SAN_BAY', 'VCA', 'Việt Nam', 'Miền Nam', 105.7119, 10.0851, 'Sân bay quốc tế Cần Thơ'),
  ('Huế - Sân bay Phú Bài', 'SAN_BAY', 'HUI', 'Việt Nam', 'Miền Trung', 107.7028, 16.4015, 'Sân bay quốc tế Phú Bài'),
  ('Hải Phòng - Sân bay Cát Bi', 'SAN_BAY', 'HPH', 'Việt Nam', 'Miền Bắc', 106.7250, 20.8194, 'Sân bay quốc tế Cát Bi'),
  ('Vinh - Sân bay Vinh', 'SAN_BAY', 'VII', 'Việt Nam', 'Miền Trung', 105.6708, 18.7378, 'Sân bay Vinh'),
  ('Quy Nhơn - Sân bay Phù Cát', 'SAN_BAY', 'UIH', 'Việt Nam', 'Miền Trung', 109.0422, 13.9550, 'Sân bay Phù Cát'),
  ('Pleiku - Sân bay Pleiku', 'SAN_BAY', 'PXU', 'Việt Nam', 'Miền Trung', 108.0172, 14.0045, 'Sân bay Pleiku'),
  ('Buôn Ma Thuột - Sân bay Buôn Ma Thuột', 'SAN_BAY', 'BMV', 'Việt Nam', 'Miền Trung', 108.1203, 12.6683, 'Sân bay Buôn Ma Thuột'),
  ('Côn Đảo - Sân bay Côn Đảo', 'SAN_BAY', 'VCS', 'Việt Nam', 'Miền Nam', 106.6328, 8.7318, 'Sân bay Côn Đảo'),
  ('Rạch Giá - Sân bay Rạch Giá', 'SAN_BAY', 'VKG', 'Việt Nam', 'Miền Nam', 105.1322, 9.9580, 'Sân bay Rạch Giá');

-- Thêm một số địa điểm du lịch
INSERT INTO `dia_diem` 
  (`ten_dia_diem`, `loai_dia_diem`, `quoc_gia`, `khu_vuc`, `kinh_do`, `vi_do`, `mo_ta`) 
VALUES
  ('Hà Nội', 'THANH_PHO', 'Việt Nam', 'Miền Bắc', 105.8342, 21.0278, 'Thủ đô Việt Nam'),
  ('Hồ Chí Minh', 'THANH_PHO', 'Việt Nam', 'Miền Nam', 106.6297, 10.8231, 'Thành phố lớn nhất Việt Nam'),
  ('Đà Nẵng', 'THANH_PHO', 'Việt Nam', 'Miền Trung', 108.2022, 16.0544, 'Thành phố trực thuộc trung ương'),
  ('Hội An', 'DIA_DIEM_DU_LICH', 'Việt Nam', 'Miền Trung', 108.3380, 15.8801, 'Phố cổ di sản thế giới'),
  ('Vịnh Hạ Long', 'DIA_DIEM_DU_LICH', 'Việt Nam', 'Miền Bắc', 107.0428, 20.9101, 'Di sản thiên nhiên thế giới'),
  ('Sapa', 'DIA_DIEM_DU_LICH', 'Việt Nam', 'Miền Bắc', 103.8440, 22.3364, 'Vùng núi phía Bắc'),
  ('Mũi Né', 'DIA_DIEM_DU_LICH', 'Việt Nam', 'Miền Nam', 108.2828, 10.9333, 'Bãi biển nổi tiếng'),
  ('Vũng Tàu', 'THANH_PHO', 'Việt Nam', 'Miền Nam', 107.0843, 10.3460, 'Thành phố biển'),
  ('Ninh Bình', 'DIA_DIEM_DU_LICH', 'Việt Nam', 'Miền Bắc', 105.9745, 20.2506, 'Vùng di sản Tràng An');

SELECT 'Bảng dia_diem đã được tạo thành công!' AS Message;
SELECT COUNT(*) AS total_dia_diem FROM dia_diem;
