-- ========================================================
-- DATABASE SCHEMA: db_quan_ly_ngoai_ngu
-- HỆ THỐNG QUẢN LÝ KHÓA HỌC TRỰC TUYẾN & CÁ NHÂN HÓA LỘ TRÌNH (E-LEARNING)
-- NỀN TẢNG ĐÀO TẠO 4 NGÔN NGỮ CHUẨN HÓA: ANH - TRUNG - HÀN - NHẬT
-- CHU TRÌNH RÈN LUYỆN 4 KỸ NĂNG TUẦN TỰ: NGHE -> NÓI -> ĐỌC -> VIẾT
-- ========================================================

DROP DATABASE IF EXISTS `db_quan_ly_ngoai_ngu`;
CREATE DATABASE `db_quan_ly_ngoai_ngu` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_quan_ly_ngoai_ngu`;

-- 1. Bảng Người dùng
CREATE TABLE `nguoi_dung` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ho_ten` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `mat_khau` VARCHAR(255) NOT NULL,
  `anh_dai_dien` VARCHAR(255) DEFAULT 'default_avatar.png',
  `vai_tro` ENUM('admin', 'giang_vien', 'hoc_vien') NOT NULL DEFAULT 'hoc_vien',
  `ngay_tao` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `trang_thai` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng Môn học (Chuẩn hóa thay cho ngon_ngu, hỗ trợ đa môn)
CREATE TABLE `mon_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ma_mon_hoc` VARCHAR(20) NOT NULL UNIQUE,
  `ten_mon_hoc` VARCHAR(100) NOT NULL,
  `bieu_tuong` VARCHAR(50) DEFAULT '📚',
  `mo_ta` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- View tương thích ngược cho ngon_ngu
CREATE OR REPLACE VIEW `ngon_ngu` AS 
SELECT `id`, `ma_mon_hoc` AS `ma_ngon_ngu`, `ten_mon_hoc` AS `ten_ngon_ngu`, `bieu_tuong` AS `co_quoc_gia`, `mo_ta` 
FROM `mon_hoc`;

-- 3. Bảng Cấp độ đào tạo (Theo từng Môn học)
CREATE TABLE `cap_do` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `mon_hoc_id` INT NOT NULL,
  `ten_cap_do` VARCHAR(50) NOT NULL,
  `thu_tu` INT NOT NULL DEFAULT 1,
  `mo_ta` TEXT DEFAULT NULL,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Học viên
CREATE TABLE `hoc_vien` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nguoi_dung_id` INT NOT NULL UNIQUE,
  `so_dien_thoai` VARCHAR(20) DEFAULT NULL,
  `ngay_sinh` DATE DEFAULT NULL,
  `mon_hoc_dang_hoc_id` INT DEFAULT NULL,
  FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mon_hoc_dang_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Giảng viên
CREATE TABLE `giang_vien` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nguoi_dung_id` INT NOT NULL UNIQUE,
  `mon_hoc_phu_trach_id` INT NOT NULL,
  `chuyen_mon` VARCHAR(200) DEFAULT NULL,
  `gioi_thieu` TEXT DEFAULT NULL,
  FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mon_hoc_phu_trach_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Lộ trình học (Roadmap)
CREATE TABLE `lo_trinh_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `mon_hoc_id` INT NOT NULL,
  `cap_do_id` INT NOT NULL,
  `ten_lo_trinh` VARCHAR(255) NOT NULL,
  `mo_ta` TEXT DEFAULT NULL,
  `hinh_anh` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cap_do_id`) REFERENCES `cap_do`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Bảng Bài học (Hỗ trợ 4 kỹ năng & lý thuyết, bài tập các môn)
CREATE TABLE `bai_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `lo_trinh_id` INT NOT NULL,
  `ten_bai_hoc` VARCHAR(255) NOT NULL,
  `ky_nang` ENUM('nghe', 'noi', 'doc', 'viet', 'ly_thuyet', 'bai_tap', 'thuc_hanh', 'tong_hop') NOT NULL,
  `thu_tu` INT NOT NULL DEFAULT 1,
  `noi_dung` LONGTEXT DEFAULT NULL,
  `file_audio` VARCHAR(255) DEFAULT NULL,
  `file_tai_lieu` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`lo_trinh_id`) REFERENCES `lo_trinh_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Bảng Bài kiểm tra (Placement test, kiểm tra bài học, thi cấp độ)
CREATE TABLE `bai_kiem_tra` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `mon_hoc_id` INT NOT NULL,
  `cap_do_id` INT DEFAULT NULL,
  `bai_hoc_id` INT DEFAULT NULL,
  `tieu_de` VARCHAR(255) NOT NULL,
  `loai_bai_test` ENUM('dau_vao', 'bai_hoc', 'cap_do') NOT NULL,
  `thoi_gian_phut` INT DEFAULT 15,
  `diem_dat` DECIMAL(5, 2) DEFAULT 50.00,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cap_do_id`) REFERENCES `cap_do`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`bai_hoc_id`) REFERENCES `bai_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Bảng Câu hỏi (Đa dạng tương tác: trắc nghiệm, phát âm, sắp xếp, dịch, điền khuyết)
CREATE TABLE `cau_hoi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bai_kiem_tra_id` INT NOT NULL,
  `ky_nang` ENUM('nghe', 'noi', 'doc', 'viet', 'ly_thuyet', 'bai_tap', 'thuc_hanh', 'tong_hop') NOT NULL,
  `loai_cau_hoi` ENUM('trac_nghiem', 'thu_am', 'sap_xep', 'dich_cau', 'dien_khuyet', 'dung_sai') NOT NULL,
  `noi_dung_cau_hoi` TEXT NOT NULL,
  `file_audio_cau_hoi` VARCHAR(255) DEFAULT NULL,
  `van_ban_mau_phat_am` VARCHAR(255) DEFAULT NULL,
  `cau_tieng_viet` TEXT DEFAULT NULL,
  `diem` DECIMAL(5, 2) DEFAULT 1.00,
  FOREIGN KEY (`bai_kiem_tra_id`) REFERENCES `bai_kiem_tra`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Bảng Đáp án
CREATE TABLE `dap_an` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cau_hoi_id` INT NOT NULL,
  `noi_dung_dap_an` TEXT NOT NULL,
  `la_dap_an_dung` TINYINT(1) DEFAULT 0,
  `thu_tu_tu` INT DEFAULT NULL,
  FOREIGN KEY (`cau_hoi_id`) REFERENCES `cau_hoi`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Bảng Kết quả bài kiểm tra
CREATE TABLE `ket_qua_bai_kiem_tra` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `bai_kiem_tra_id` INT NOT NULL,
  `tong_diem` DECIMAL(5, 2) NOT NULL,
  `diem_dat_duoc` DECIMAL(5, 2) NOT NULL,
  `trang_thai_dat` TINYINT(1) DEFAULT 0,
  `thoi_gian_lam_giay` INT DEFAULT NULL,
  `ngay_lam` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`bai_kiem_tra_id`) REFERENCES `bai_kiem_tra`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Bảng Chi tiết bài làm
CREATE TABLE `chi_tiet_bai_lam` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ket_qua_id` INT NOT NULL,
  `cau_hoi_id` INT NOT NULL,
  `cau_tra_loi_hoc_vien` TEXT DEFAULT NULL,
  `ket_qua_dung_sai` TINYINT(1) NOT NULL,
  `diem_dat_duoc` DECIMAL(5, 2) DEFAULT 0.00,
  FOREIGN KEY (`ket_qua_id`) REFERENCES `ket_qua_bai_kiem_tra`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cau_hoi_id`) REFERENCES `cau_hoi`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Bảng Tiến độ bài học
CREATE TABLE `tien_do_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `bai_hoc_id` INT NOT NULL,
  `trang_thai` ENUM('chua_hoc', 'dang_hoc', 'hoan_thanh') DEFAULT 'chua_hoc',
  `ngay_hoan_thanh` DATETIME DEFAULT NULL,
  UNIQUE KEY `uk_hv_bh` (`hoc_vien_id`, `bai_hoc_id`),
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`bai_hoc_id`) REFERENCES `bai_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Bảng Tiến độ Cấp độ
CREATE TABLE `tien_do_cap_do` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `cap_do_id` INT NOT NULL,
  `phan_tram_hoan_thanh` DECIMAL(5, 2) DEFAULT 0.00,
  `trang_thai_khoa` ENUM('khoa', 'mo_khoa', 'hoan_thanh') DEFAULT 'khoa',
  UNIQUE KEY `uk_hv_cd` (`hoc_vien_id`, `cap_do_id`),
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cap_do_id`) REFERENCES `cap_do`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Bảng Khảo sát học viên
CREATE TABLE `khao_sat_hoc_vien` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `mon_hoc_id` INT NOT NULL,
  `muc_tieu_hoc` VARCHAR(255) NOT NULL,
  `thoi_gian_moi_ngay` VARCHAR(50) NOT NULL,
  `ngay_khao_sat` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_hv_mh` (`hoc_vien_id`, `mon_hoc_id`),
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Bảng Đánh giá khóa học
CREATE TABLE `danh_gia_khoa_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `lo_trinh_id` INT NOT NULL,
  `so_sao` TINYINT DEFAULT 5,
  `noi_dung` TEXT DEFAULT NULL,
  `ngay_danh_gia` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lo_trinh_id`) REFERENCES `lo_trinh_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Bảng Đăng ký Môn học (Học viên có thể học nhiều môn song song)
CREATE TABLE `dang_ky_mon_hoc` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoc_vien_id` INT NOT NULL,
  `mon_hoc_id` INT NOT NULL,
  `ngay_dang_ky` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `trang_thai` ENUM('dang_hoc', 'tam_dung', 'hoan_thanh') DEFAULT 'dang_hoc',
  UNIQUE KEY `uk_hv_mh_reg` (`hoc_vien_id`, `mon_hoc_id`),
  FOREIGN KEY (`hoc_vien_id`) REFERENCES `hoc_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Bảng Phân công Giảng dạy (Giảng viên có thể phụ trách nhiều môn học)
CREATE TABLE `phan_cong_giang_day` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `giang_vien_id` INT NOT NULL,
  `mon_hoc_id` INT NOT NULL,
  `ngay_phan_cong` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `vai_tro_giang_day` ENUM('chinh', 'tro_giang') DEFAULT 'chinh',
  `trang_thai` TINYINT(1) DEFAULT 1,
  UNIQUE KEY `uk_gv_mh_assign` (`giang_vien_id`, `mon_hoc_id`),
  FOREIGN KEY (`giang_vien_id`) REFERENCES `giang_vien`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- DỮ LIỆU SEED MẪU (SEED DATA)
-- ========================================================

-- 1. Danh mục 4 Ngôn ngữ chuẩn hóa
INSERT INTO `mon_hoc` (`id`, `ma_mon_hoc`, `ten_mon_hoc`, `bieu_tuong`, `mo_ta`) VALUES
(1, 'EN', 'Tiếng Anh', '🇬🇧', 'Tiếng Anh giao tiếp và học thuật toàn diện 4 kỹ năng.'),
(2, 'ZH', 'Tiếng Trung', '🇨🇳', 'Tiếng Trung chuẩn phổ thông HSK 1 đến HSK 4.'),
(3, 'KO', 'Tiếng Hàn', '🇰🇷', 'Tiếng Hàn giao tiếp sơ cấp & trung cấp TOPIK.'),
(4, 'JA', 'Tiếng Nhật', '🇯🇵', 'Tiếng Nhật từ N5 (cơ bản) đến N3 (nâng cao).');

-- 2. Cấp độ đào tạo chuẩn (A1-B2, HSK 1-4, TOPIK 1-4, N5-N2)
INSERT INTO `cap_do` (`id`, `mon_hoc_id`, `ten_cap_do`, `thu_tu`, `mo_ta`) VALUES
(1, 1, 'Cơ bản (A1)', 1, 'Ngữ âm cơ bản, từ vựng thông dụng và cấu trúc câu đơn giản.'),
(2, 1, 'Sơ cấp (A2)', 2, 'Giao tiếp chủ đề quen thuộc, đặt câu hỏi và nghe hiểu đoạn ngắn.'),
(3, 1, 'Trung cấp (B1)', 3, 'Thuyết trình chủ đề, phản xạ tự nhiên và viết đoạn văn.'),
(4, 1, 'Nâng cao (B2)', 4, 'Học thuật, từ vựng nâng cao và viết bài luận hoàn chỉnh.'),
(5, 2, 'Cơ bản (HSK 1)', 1, 'Nhận biết 150 chữ Hán, phát âm bính âm Pinyin chuẩn.'),
(6, 2, 'Sơ cấp (HSK 2)', 2, 'Giao tiếp đơn giản đời sống hàng ngày với 300 từ vựng.'),
(7, 2, 'Trung cấp (HSK 3)', 3, 'Giao tiếp công việc, du lịch và phản xạ tốt.'),
(8, 2, 'Nâng cao (HSK 4)', 4, 'Đọc hiểu báo chí, thảo luận chủ đề chuyên sâu.'),
(9, 3, 'Cơ bản (TOPIK 1)', 1, 'Bảng chữ cái Hangul, cách ghép âm và câu chào hỏi.'),
(10, 3, 'Sơ cấp (TOPIK 2)', 2, 'Mua sắm, chỉ đường, đặt lịch hẹn và sinh hoạt.'),
(11, 3, 'Trung cấp (TOPIK 3)', 3, 'Sinh hoạt công sở và diễn đạt cảm xúc tự nhiên.'),
(12, 3, 'Nâng cao (TOPIK 4)', 4, 'Xem phim, tin tức và viết bài cảm nhận xã hội.'),
(13, 4, 'Cơ bản (N5)', 1, 'Hiragana, Katakana và 100 chữ Kanji cơ bản.'),
(14, 4, 'Sơ cấp (N4)', 2, 'Ngữ pháp thường nhật, 300 Kanji và hội thoại cơ bản.'),
(15, 4, 'Trung cấp (N3)', 3, 'Hiểu các bài viết cụ thể và giao tiếp trôi chảy.'),
(16, 4, 'Nâng cao (N2)', 4, 'Giao tiếp công sở chuẩn phong cách văn hóa Nhật Bản.');

-- 3. Tài khoản Người dùng (Admin, Giảng viên 4 thứ tiếng, Học viên)
INSERT INTO `nguoi_dung` (`id`, `ho_ten`, `email`, `mat_khau`, `anh_dai_dien`, `vai_tro`, `ngay_tao`, `trang_thai`) VALUES
(1, 'Quản Trị Hệ Thống', 'admin@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'admin', '2026-11-05 11:51:40', 1),
(2, 'David Wilson', 'teacher_en@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'giang_vien', '2026-11-05 11:51:40', 1),
(3, 'Lý Lệ Hoa', 'teacher_zh@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'giang_vien', '2026-11-05 11:51:40', 1),
(4, 'Park Min-soo', 'teacher_ko@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'giang_vien', '2026-11-05 11:51:40', 1),
(5, 'Tanaka Yoko', 'teacher_ja@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'giang_vien', '2026-11-05 11:51:40', 1),
(6, 'Nguyễn Văn An', 'student1@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(7, 'Trần Thị Mai', 'student2@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(8, 'Lê Hoàng Nam', 'student_en@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(9, 'Phạm Minh Tuấn', 'student_zh1@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(10, 'Võ Ngọc Hân', 'student_zh2@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(11, 'Đặng Thu Hà', 'student_ko1@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(12, 'Bùi Quốc Bảo', 'student_ko2@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(13, 'Ngô Khánh Linh', 'student_ja1@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(14, 'Trương Gia Huy', 'student_ja2@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(15, 'Hoàng Thảo Vy', 'student_en2@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1),
(16, 'Đỗ Minh Khôi', 'student_en3@elearning.vn', '$2y$10$wE99w9Vp5tM8K6sQ4d4L0e3fXwG5y7J2H1K0P9O8I7U6Y5T4R3E2W', 'default_avatar.png', 'hoc_vien', '2026-11-05 11:51:40', 1);

-- 4. Thông tin Giảng viên chuyên trách
INSERT INTO `giang_vien` (`id`, `nguoi_dung_id`, `mon_hoc_phu_trach_id`, `chuyen_mon`, `gioi_thieu`) VALUES
(1, 2, 1, 'Thạc sĩ Ngôn ngữ học Anh (TESOL)', 'Kinh nghiệm 8 năm giảng dạy phản xạ 4 kỹ năng.'),
(2, 3, 2, 'HSK Cấp 6, Cử nhân ĐH Bắc Kinh', 'Phương pháp học Pinyin và nhớ chữ Hán sinh động.'),
(3, 4, 3, 'TOPIK Cấp 6, 6 năm định cư Seoul', 'Chuyên ngữ pháp phản xạ giao tiếp đời sống Hàn Quốc.'),
(4, 5, 4, 'JLPT N1, Giảng viên Nhật ngữ', 'Đam mê truyền cảm hứng phát âm chuẩn Tokyo.');

-- 5. Thông tin Học viên
INSERT INTO `hoc_vien` (`id`, `nguoi_dung_id`, `so_dien_thoai`, `ngay_sinh`, `mon_hoc_dang_hoc_id`) VALUES
(1, 6, '0901234567', '2002-05-15', 1),
(2, 7, '0912345678', '2001-09-20', 1),
(3, 8, '0911111111', '2002-01-10', 1),
(4, 9, '0923456781', '2002-03-12', 2),
(5, 10, '0923456782', '2003-07-24', 2),
(6, 11, '0934567891', '2001-11-08', 3),
(7, 12, '0934567892', '2002-08-19', 3),
(8, 13, '0945678901', '2003-01-30', 4),
(9, 14, '0945678902', '2001-06-14', 4),
(10, 15, '0915678903', '2002-12-05', 1),
(11, 16, '0915678904', '2000-10-22', 1);

-- 6. Lộ trình học 4 Kỹ năng theo từng Ngôn ngữ
INSERT INTO `lo_trinh_hoc` (`id`, `mon_hoc_id`, `cap_do_id`, `ten_lo_trinh`, `mo_ta`, `hinh_anh`) VALUES
(1, 1, 1, 'Tiếng Anh A1 - Khởi động 4 Kỹ năng', 'Xây dựng nền tảng vững chắc với 4 kỹ năng chuẩn quốc tế.', 'course_en_a1.jpg'),
(2, 1, 2, 'Tiếng Anh A2 - Giao tiếp Tự tin', 'Tăng tốc phản xạ, nghe nói hội thoại thực tế.', 'course_en_a2.jpg'),
(3, 2, 5, 'Tiếng Trung HSK 1 - Làm quen Chữ Hán & Pinyin', 'Khóa nhập môn Pinyin, nét viết cơ bản và 150 từ vựng cốt lõi.', 'course_zh_1.jpg'),
(4, 3, 9, 'Tiếng Hàn TOPIK 1 - Bảng chữ Hangul & Giao tiếp nền tảng', 'Làm quen bảng chữ cái Hangul, cách ghép âm và câu chào hàng ngày.', 'course_ko_1.jpg'),
(5, 4, 13, 'Tiếng Nhật N5 - Khởi đầu Hiragana & Katakana', 'Bảng chữ mềm Hiragana, chữ cứng Katakana và mẫu câu sơ cấp.', 'course_ja_1.jpg'),
(6, 2, 6, 'Tiếng Trung HSK 2 - Giao tiếp Đời sống Thường nhật', 'Tự tin giao tiếp mua sắm, gọi món, hỏi đường và 300 từ vựng HSK 2.', 'course_zh_2.jpg'),
(7, 3, 10, 'Tiếng Hàn TOPIK 2 - Hội thoại Sinh hoạt & Mua sắm', 'Giao tiếp tình huống hàng ngày, đặt lịch hẹn và phương tiện công cộng.', 'course_ko_2.jpg'),
(8, 4, 14, 'Tiếng Nhật N4 - Ngữ pháp & Giao tiếp Thường nhật', '300 chữ Hán Kanji thường gặp, mẫu câu hội thoại đời sống tại Nhật Bản.', 'course_ja_2.jpg');

-- 7. Bài học chuẩn hóa 4 Kỹ năng (Nghe -> Nói -> Đọc -> Viết)
INSERT INTO `bai_hoc` (`id`, `lo_trinh_id`, `ten_bai_hoc`, `ky_nang`, `thu_tu`, `noi_dung`, `file_audio`, `file_tai_lieu`) VALUES
(1, 1, 'Bài 1 (Nghe): Luyện nghe Chào hỏi & Tự giới thiệu', 'nghe', 1, 'Trong bài học này, bạn sẽ làm quen với các mẫu câu chào hỏi chuẩn bản xứ: Hello, Good morning, How are you doing? Hãy chú ý ngữ điệu lên xuống và nối âm.', 'en_greeting.mp3', NULL),
(2, 1, 'Bài 2 (Nói): Thực hành phát âm Chào hỏi & Tên tuổi', 'noi', 2, 'Hãy sử dụng micro để luyện nói câu: "Hello, my name is John and I am happy to meet you." Chú ý âm đuôi /s/ và /d/.', NULL, NULL),
(3, 1, 'Bài 3 (Đọc): Đọc hiểu Đoạn văn Giới thiệu Bản thân', 'doc', 3, 'Đoạn văn: "Hi, my name is Anna. I am twenty years old and I live in Hanoi. I love learning foreign languages because it opens new opportunities for my future career." Đọc kỹ và trả lời các câu hỏi bên dưới.', NULL, NULL),
(4, 1, 'Bài 4 (Viết): Rèn kỹ năng Viết & Sắp xếp câu', 'viet', 4, 'Học cách ghép từ thành câu hoàn chỉnh và dịch câu từ Tiếng Việt sang Tiếng Anh. Chú ý cấu trúc Subject + Verb + Object.', NULL, NULL),
(5, 2, 'Bài 1 (Nghe): Nghe hội thoại Đi mua sắm', 'nghe', 1, 'Nghe hội thoại tại cửa hàng quần áo: How much does this jacket cost? Can I try it on?', 'en_shopping.mp3', NULL),
(6, 2, 'Bài 2 (Nói): Luyện nói hỏi đường & địa điểm', 'noi', 2, 'Thực hành phát âm: "Excuse me, where is the nearest bus station?"', NULL, NULL),
(7, 2, 'Bài 3 (Đọc): Đọc lá thư mời sinh nhật', 'doc', 3, 'Đọc hiểu lời mời dự tiệc và xác định thời gian, địa điểm tổ chức.', NULL, NULL),
(8, 2, 'Bài 4 (Viết): Viết email cảm ơn ngắn', 'viet', 4, 'Luyện viết email cảm ơn bạn bè đã tặng quà sinh nhật.', NULL, NULL),
(9, 3, 'Bài 1 (Nghe): Nhập môn Pinyin & Chào hỏi cơ bản', 'nghe', 1, 'Làm quen với 4 thanh điệu tiếng Trung, bảng thanh mẫu, vận mẫu và các lời chào cơ bản: 你好 (Nǐ hǎo), 早上好 (Zǎoshang hǎo). Hãy lắng nghe độ cao và sự biến đổi thanh điệu.', 'zh_greeting.mp3', NULL),
(10, 3, 'Bài 2 (Nói): Thực hành phát âm Chào hỏi & Cảm ơn', 'noi', 2, 'Sử dụng micro trên trình duyệt để luyện phát âm chuẩn Bắc Kinh các câu: "你好" (Nǐ hǎo) và "谢谢" (Xièxiè). Chú ý thanh 3 và thanh nhẹ.', NULL, NULL),
(11, 3, 'Bài 3 (Đọc): Nhận diện Chữ Hán sơ cấp & Số đếm', 'doc', 3, 'Đọc hiểu các chữ Hán căn bản và quy tắc viết từ trái sang phải, trên xuống dưới: 一 (yī), 二 (èr), 三 (sān), 四 (sì), 五 (wǔ), 老师 (lǎoshī - giáo viên), 学生 (xuésheng - học sinh).', NULL, NULL),
(12, 3, 'Bài 4 (Viết): Quy tắc ghép câu tiếng Trung (S + V + O)', 'viet', 4, 'Học cách ghép trật tự từ trong câu khẳng định và câu hỏi với trợ từ "吗" (ma). Thực hành sắp xếp chữ Hán và dịch câu từ tiếng Việt sang chữ Hán.', NULL, NULL),
(13, 6, 'Bài 1 (Nghe): Nghe hội thoại Đi chợ & Hỏi giá tiền', 'nghe', 1, 'Luyện nghe đoạn hội thoại mua bán hoa quả: "这个苹果多少钱一斤？" (Quả táo này bao nhiêu tiền một cân?). Nhận biết các đơn vị tiền tệ: 块 (kuài), 毛 (máo).', 'zh_shopping.mp3', NULL),
(14, 6, 'Bài 2 (Nói): Luyện nói Đặt món ăn tại Nhà hàng', 'noi', 2, 'Thực hành phát âm câu gọi món: "服务员，我想吃米饭" (Fúwùyuán, wǒ xiǎng chī mǐfàn - Phục vụ ơi, tôi muốn ăn cơm).', NULL, NULL),
(15, 6, 'Bài 3 (Đọc): Đọc hiểu Lịch trình làm việc một ngày', 'doc', 3, 'Đọc đoạn văn ngắn về thời gian biểu của bạn Vương: thức dậy lúc 7 giờ sáng, đi làm bằng tàu điện ngầm và học tiếng Trung vào buổi tối.', NULL, NULL),
(16, 6, 'Bài 4 (Viết): Viết tin nhắn hẹn giờ và địa điểm', 'viet', 4, 'Thực hành viết các câu hẹn bạn bè đi uống trà sữa bằng chữ Hán chuẩn ngữ pháp.', NULL, NULL),
(17, 4, 'Bài 1 (Nghe): Bảng chữ cái Hangul & Lời chào thân mật', 'nghe', 1, 'Làm quen với các nguyên âm cơ bản (ㅏ, ㅓ, ㅗ, ㅜ, ㅣ) và phụ âm (ㄱ, ㄴ, ㄷ, ㄹ, ㅁ, ㅂ, ㅅ, ㅇ). Luyện nghe phát âm lời chào: 안녕하세요 (Annyeonghaseyo).', 'ko_greeting.mp3', NULL),
(18, 4, 'Bài 2 (Nói): Thực hành phát âm Chào hỏi & Tự giới thiệu', 'noi', 2, 'Sử dụng micro để nói câu: "안녕하세요 저는 학생입니다" (Xin chào, tôi là học sinh). Chú ý đuôi câu kính ngữ trang trọng 입니다 (imnida).', NULL, NULL),
(19, 4, 'Bài 3 (Đọc): Đọc hiểu Từ vựng Đồ vật xung quanh & Trường học', 'doc', 3, 'Đọc hiểu các từ vựng thân quen: 책 (sách), 공책 (vở), 가방 (cặp sách), 학교 (trường học), 사과 (quả táo). Nhận diện các tiểu từ chủ ngữ 은/는 và 이/가.', NULL, NULL),
(20, 4, 'Bài 4 (Viết): Cấu trúc câu SOV (Chủ ngữ + Tân ngữ + Động từ)', 'viet', 4, 'Tiếng Hàn có trật tự câu khác tiếng Việt: Tân ngữ đứng trước Động từ (Ví dụ: Tôi cơm ăn - 저는 밥을 먹습니다). Thực hành sắp xếp và dịch câu.', NULL, NULL),
(21, 7, 'Bài 1 (Nghe): Nghe hội thoại Gọi đồ uống tại Quán Cà phê', 'nghe', 1, 'Nghe nhân viên quán cà phê hỏi: "주문하시겠어요?" (Quý khách muốn gọi món gì?) và câu trả lời: "아메리카노 한 잔 주세요" (Cho tôi một ly Americano).', 'ko_cafe.mp3', NULL),
(22, 7, 'Bài 2 (Nói): Luyện nói Hỏi đường & Ga tàu điện ngầm', 'noi', 2, 'Thực hành phát âm: "지하철역이 어디예요?" (Ga tàu điện ngầm ở đâu ạ?). Luyện ngữ điệu hỏi nhẹ nhàng của người Hàn.', NULL, NULL),
(23, 7, 'Bài 3 (Đọc): Đọc hiểu Đoạn văn Kế hoạch Cuối tuần', 'doc', 3, 'Đọc đoạn văn kể về chuyến dã ngoại cuối tuần tại công viên sông Hàn (Hangang) cùng bạn bè và trả lời câu hỏi đọc hiểu.', NULL, NULL),
(24, 7, 'Bài 4 (Viết): Viết nhật ký ngắn sinh hoạt hàng ngày', 'viet', 4, 'Luyện viết đoạn văn 3-4 câu miêu tả những việc đã làm trong ngày sử dụng thì quá khứ 았/었어요.', NULL, NULL),
(25, 5, 'Bài 1 (Nghe): Bảng chữ cái Hiragana & Lời chào thường ngày', 'nghe', 1, 'Làm quen với hệ thống 46 chữ cái Hiragana cơ bản (A, I, U, E, O). Lắng nghe ngữ điệu chuẩn Tokyo qua các câu chào: おはようございます (Chào buổi sáng), こんにちは (Chào buổi trưa).', 'ja_greeting.mp3', NULL),
(26, 5, 'Bài 2 (Nói): Thực hành phát âm Chào hỏi & Tự giới thiệu', 'noi', 2, 'Bật micro để luyện phát âm: "はじめまして、わたしはがくせいです" (Hân hạnh được làm quen, tôi là học sinh). Chú ý phát âm chữ つ (tsu) và す (su).', NULL, NULL),
(27, 5, 'Bài 3 (Đọc): Đọc hiểu Chữ cái Katakana & Kanji sơ cấp', 'doc', 3, 'Đọc hiểu các từ mượn Katakana phổ biến (コーヒー: cà phê, パン: bánh mì) và các chữ Kanji căn bản: 日 (ngày/mặt trời), 本 (sách/nguồn gốc), 人 (người).', NULL, NULL),
(28, 5, 'Bài 4 (Viết): Trợ từ tiếng Nhật căn bản (は, を, に, で)', 'viet', 4, 'Học cách sử dụng trợ từ は (wa - đánh dấu chủ ngữ), を (wo - đánh dấu tân ngữ) và cấu trúc câu: わたしは日本語を勉強します (Tôi học tiếng Nhật).', NULL, NULL),
(29, 8, 'Bài 1 (Nghe): Nghe hội thoại Đi siêu thị & Hỏi tính tiền', 'nghe', 1, 'Luyện nghe đoạn hội thoại tại quầy thu ngân: "袋はご利用ですか？" (Quý khách có cần túi không?) và câu trả lời lịch sự của khách hàng.', 'ja_shopping.mp3', NULL),
(30, 8, 'Bài 2 (Nói): Luyện nói Rủ rê & Hẹn gặp bạn bè', 'noi', 2, 'Thực hành mẫu câu mời mọc: "いっしょに映画を見ませんか" (Bạn có muốn cùng đi xem phim không?). Luyện phản xạ đồng ý hoặc từ chối khéo léo.', NULL, NULL),
(31, 8, 'Bài 3 (Đọc): Đọc hiểu Email thông báo Lễ hội truyền thống', 'doc', 3, 'Đọc hiểu thông báo về lễ hội hoa anh đào (Hanami) tại công viên Ueno, xác định thời gian bắt đầu và những đồ cần chuẩn bị.', NULL, NULL),
(32, 8, 'Bài 4 (Viết): Viết thiệp chúc mừng và lời nhắn ngắn', 'viet', 4, 'Viết đoạn văn ngắn chúc mừng sinh nhật bạn bè và bày tỏ sự cảm ơn bằng tiếng Nhật tự nhiên.', NULL, NULL);

-- 8. Bài kiểm tra (Placement test đầu vào, test bài học, test cấp độ)
INSERT INTO `bai_kiem_tra` (`id`, `mon_hoc_id`, `cap_do_id`, `bai_hoc_id`, `tieu_de`, `loai_bai_test`, `thoi_gian_phut`, `diem_dat`) VALUES
(1, 1, NULL, NULL, 'Bài kiểm tra Đánh giá Năng lực Đầu vào môn Tiếng Anh (Placement Test - EN)', 'dau_vao', 15, 60.00),
(2, 1, 1, 1, 'Kiểm tra Kỹ năng Nghe - Bài 1', 'bai_hoc', 10, 50.00),
(3, 1, 1, 2, 'Kiểm tra Kỹ năng Nói - Bài 2', 'bai_hoc', 10, 50.00),
(4, 1, 1, 3, 'Kiểm tra Kỹ năng Đọc - Bài 3', 'bai_hoc', 10, 50.00),
(5, 1, 1, 4, 'Kiểm tra Kỹ năng Viết - Bài 4', 'bai_hoc', 10, 50.00),
(6, 1, 1, NULL, 'Bài kiểm tra Tổng kết Cấp độ A1 (Để mở khóa A2)', 'cap_do', 20, 70.00),
(7, 2, NULL, NULL, 'Bài kiểm tra Đầu vào môn Tiếng Trung (ZH Placement Test)', 'dau_vao', 15, 60.00),
(8, 3, NULL, NULL, 'Bài kiểm tra Đầu vào môn Tiếng Hàn (KO Placement Test)', 'dau_vao', 15, 60.00),
(9, 4, NULL, NULL, 'Bài kiểm tra Đầu vào môn Tiếng Nhật (JA Placement Test)', 'dau_vao', 15, 60.00),
(10, 2, 5, 9, 'Kiểm tra Kỹ năng Nghe - Tiếng Trung Bài 1', 'bai_hoc', 10, 50.00),
(11, 2, 5, 10, 'Kiểm tra Kỹ năng Nói - Tiếng Trung Bài 2', 'bai_hoc', 10, 50.00),
(12, 2, 5, 11, 'Kiểm tra Kỹ năng Đọc - Tiếng Trung Bài 3', 'bai_hoc', 10, 50.00),
(13, 2, 5, 12, 'Kiểm tra Kỹ năng Viết - Tiếng Trung Bài 4', 'bai_hoc', 10, 50.00),
(14, 2, 5, NULL, 'Bài kiểm tra Tổng kết Cấp độ HSK 1 (Để mở khóa HSK 2)', 'cap_do', 20, 70.00),
(15, 3, 9, 17, 'Kiểm tra Kỹ năng Nghe - Tiếng Hàn Bài 1', 'bai_hoc', 10, 50.00),
(16, 3, 9, 18, 'Kiểm tra Kỹ năng Nói - Tiếng Hàn Bài 2', 'bai_hoc', 10, 50.00),
(17, 3, 9, 19, 'Kiểm tra Kỹ năng Đọc - Tiếng Hàn Bài 3', 'bai_hoc', 10, 50.00),
(18, 3, 9, 20, 'Kiểm tra Kỹ năng Viết - Tiếng Hàn Bài 4', 'bai_hoc', 10, 50.00),
(19, 3, 9, NULL, 'Bài kiểm tra Tổng kết Cấp độ TOPIK 1 (Để mở khóa TOPIK 2)', 'cap_do', 20, 70.00),
(20, 4, 13, 25, 'Kiểm tra Kỹ năng Nghe - Tiếng Nhật Bài 1', 'bai_hoc', 10, 50.00),
(21, 4, 13, 26, 'Kiểm tra Kỹ năng Nói - Tiếng Nhật Bài 2', 'bai_hoc', 10, 50.00),
(22, 4, 13, 27, 'Kiểm tra Kỹ năng Đọc - Tiếng Nhật Bài 3', 'bai_hoc', 10, 50.00),
(23, 4, 13, 28, 'Kiểm tra Kỹ năng Viết - Tiếng Nhật Bài 4', 'bai_hoc', 10, 50.00),
(24, 4, 13, NULL, 'Bài kiểm tra Tổng kết Cấp độ N5 (Để mở khóa N4)', 'cap_do', 20, 70.00);

-- 9. Ngân hàng Câu hỏi 4 Kỹ năng tương tác cao
INSERT INTO `cau_hoi` (`id`, `bai_kiem_tra_id`, `ky_nang`, `loai_cau_hoi`, `noi_dung_cau_hoi`, `file_audio_cau_hoi`, `van_ban_mau_phat_am`, `cau_tieng_viet`, `diem`) VALUES
(1, 1, 'nghe', 'trac_nghiem', 'What is the speaker mainly talking about? "Good morning everyone. Today we will discuss our new project."', NULL, NULL, NULL, 2.00),
(2, 1, 'noi', 'thu_am', 'Hãy đọc to câu sau vào micro bằng tiếng Anh: "I enjoy learning foreign languages every day."', NULL, 'I enjoy learning foreign languages every day', NULL, 2.00),
(3, 1, 'doc', 'trac_nghiem', 'Read the sentence: "Anna goes to school by bus every morning." How does Anna go to school?', NULL, NULL, NULL, 2.00),
(4, 1, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu hoàn chỉnh:', NULL, NULL, NULL, 2.00),
(5, 1, 'viet', 'dich_cau', 'Hãy dịch câu tiếng Việt sau sang tiếng Anh:', NULL, NULL, 'Tôi là sinh viên đại học.', 2.00),
(6, 2, 'nghe', 'trac_nghiem', 'Chọn câu chào hỏi trang trọng nhất khi gặp đối tác vào buổi sáng:', NULL, NULL, NULL, 2.50),
(7, 2, 'nghe', 'trac_nghiem', 'Khi ai đó nói "Thank you very much!", câu đáp lại lịch sự là gì?', NULL, NULL, NULL, 2.50),
(8, 3, 'noi', 'thu_am', 'Phát âm to và rõ ràng câu chào sau:', NULL, 'Hello, nice to meet you', NULL, 5.00),
(9, 3, 'noi', 'thu_am', 'Luyện nói câu giới thiệu nghề nghiệp:', NULL, 'I am an English teacher', NULL, 5.00),
(10, 4, 'doc', 'trac_nghiem', 'Từ đồng nghĩa với "happy" trong câu "She is very happy" là:', NULL, NULL, NULL, 2.50),
(11, 4, 'doc', 'trac_nghiem', 'Chọn từ thích hợp điền vào chỗ trống: "He ___ English very well."', NULL, NULL, NULL, 2.50),
(12, 5, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu hoàn chỉnh:', NULL, NULL, NULL, 2.50),
(13, 5, 'viet', 'dich_cau', 'Dịch sang tiếng Anh câu sau:', NULL, NULL, 'Hôm nay trời rất đẹp.', 2.50),
(14, 7, 'nghe', 'trac_nghiem', 'Trong tiếng Trung chuẩn phổ thông, câu chào hỏi thông dụng nhất là gì?', NULL, NULL, NULL, 2.00),
(15, 7, 'noi', 'thu_am', 'Hãy đọc to câu chào sau vào micro bằng tiếng Trung:', NULL, '你好很高兴认识你', NULL, 2.00),
(16, 7, 'doc', 'trac_nghiem', 'Đọc câu: "他是我的老师。" Từ "老师" (lǎoshī) có nghĩa là gì?', NULL, NULL, NULL, 2.00),
(17, 7, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu tiếng Trung hoàn chỉnh (Tôi thích học tiếng Trung):', NULL, NULL, NULL, 2.00),
(18, 7, 'viet', 'dich_cau', 'Dịch câu sau sang tiếng Trung (chữ Hán):', NULL, NULL, 'Tôi là sinh viên đại học.', 2.00),
(19, 8, 'nghe', 'trac_nghiem', 'Khi gặp nhau lần đầu tiên, người Hàn Quốc thường dùng câu chào lịch sự nào?', NULL, NULL, NULL, 2.00),
(20, 8, 'noi', 'thu_am', 'Hãy đọc to câu tự giới thiệu sau vào micro bằng tiếng Hàn:', NULL, '안녕하세요 저는 학생입니다', NULL, 2.00),
(21, 8, 'doc', 'trac_nghiem', 'Đọc câu: "이것은 사과입니다." Từ "사과" (sagwa) có nghĩa là gì?', NULL, NULL, NULL, 2.00),
(22, 8, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu tiếng Hàn hoàn chỉnh (Tôi học tiếng Hàn):', NULL, NULL, NULL, 2.00),
(23, 8, 'viet', 'dich_cau', 'Dịch câu sau sang tiếng Hàn:', NULL, NULL, 'Tôi là người Việt Nam.', 2.00),
(24, 9, 'nghe', 'trac_nghiem', 'Lời chào hỏi lịch sự vào buổi sáng của người Nhật là gì?', NULL, NULL, NULL, 2.00),
(25, 9, 'noi', 'thu_am', 'Hãy đọc to lời chào buổi sáng sau vào micro bằng tiếng Nhật:', NULL, 'おはようございます', NULL, 2.00),
(26, 9, 'doc', 'trac_nghiem', 'Từ "ありがとう" (arigatou) trong tiếng Nhật có nghĩa là gì?', NULL, NULL, NULL, 2.00),
(27, 9, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu tiếng Nhật hoàn chỉnh (Tôi là học sinh):', NULL, NULL, NULL, 2.00),
(28, 9, 'viet', 'dich_cau', 'Dịch câu sau sang tiếng Nhật:', NULL, NULL, 'Tôi là người Việt Nam.', 2.00),
(29, 10, 'nghe', 'trac_nghiem', 'Trong câu chào "早上好" (Zǎoshang hǎo), người nói muốn chào vào thời điểm nào?', NULL, NULL, NULL, 5.00),
(30, 10, 'nghe', 'trac_nghiem', 'Khi đối phương nói "谢谢你" (Xièxiè nǐ), câu đáp lại lịch sự của bạn là gì?', NULL, NULL, NULL, 5.00),
(31, 11, 'noi', 'thu_am', 'Bật micro và phát âm to rõ ràng câu chào sau bằng tiếng Trung:', NULL, '你好', NULL, 5.00),
(32, 11, 'noi', 'thu_am', 'Thực hành phát âm lời cảm ơn bằng tiếng Trung:', NULL, '谢谢', NULL, 5.00),
(33, 12, 'doc', 'trac_nghiem', 'Số "三" (sān) trong tiếng Trung tương ứng với số mấy trong tiếng Việt?', NULL, NULL, NULL, 5.00),
(34, 12, 'doc', 'trac_nghiem', 'Từ "学生" (xuésheng) trong câu "我是学生" có nghĩa là gì?', NULL, NULL, NULL, 5.00),
(35, 13, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu hoàn chỉnh (Tôi là người Trung Quốc):', NULL, NULL, NULL, 5.00),
(36, 13, 'viet', 'dich_cau', 'Dịch sang chữ Hán câu sau:', NULL, NULL, 'Tôi học tiếng Trung.', 5.00),
(37, 14, 'nghe', 'trac_nghiem', 'Từ "再见" (Zàijiàn) được sử dụng trong ngữ cảnh nào?', NULL, NULL, NULL, 2.50),
(38, 14, 'noi', 'thu_am', 'Đọc to câu tự giới thiệu sau vào micro:', NULL, '我是老师', NULL, 2.50),
(39, 14, 'doc', 'trac_nghiem', 'Từ "朋友" (péngyou) có ý nghĩa là gì?', NULL, NULL, NULL, 2.50),
(40, 14, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu tiếng Trung (Tôi thích uống trà):', NULL, NULL, NULL, 2.50),
(41, 15, 'nghe', 'trac_nghiem', 'Đâu là câu chào chuẩn mực và tôn kính nhất khi gặp người lớn tuổi ở Hàn Quốc?', NULL, NULL, NULL, 5.00),
(42, 15, 'nghe', 'trac_nghiem', 'Khi được người khác giúp đỡ, câu nói cảm ơn phù hợp nhất là gì?', NULL, NULL, NULL, 5.00),
(43, 16, 'noi', 'thu_am', 'Bật micro và đọc to câu chào sau bằng tiếng Hàn:', NULL, '안녕하세요', NULL, 5.00),
(44, 16, 'noi', 'thu_am', 'Luyện phát âm câu nói cảm ơn chuẩn Seoul:', NULL, '감사합니다', NULL, 5.00),
(45, 17, 'doc', 'trac_nghiem', 'Từ "학교" (hakgyo) trong tiếng Hàn có nghĩa là gì?', NULL, NULL, NULL, 5.00),
(46, 17, 'doc', 'trac_nghiem', 'Từ "책" (chaek) trong câu "이것은 책입니다" có nghĩa là gì?', NULL, NULL, NULL, 5.00),
(47, 18, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu tiếng Hàn hoàn chỉnh (Tôi ăn táo):', NULL, NULL, NULL, 5.00),
(48, 18, 'viet', 'dich_cau', 'Dịch câu sau sang tiếng Hàn:', NULL, NULL, 'Xin chào.', 5.00),
(49, 19, 'nghe', 'trac_nghiem', 'Từ "안녕히 가세요" (Annyeonghi gaseyo) dùng khi nào?', NULL, NULL, NULL, 2.50),
(50, 19, 'noi', 'thu_am', 'Đọc to lời chào hân hạnh làm quen vào micro:', NULL, '반갑습니다', NULL, 2.50),
(51, 19, 'doc', 'trac_nghiem', 'Từ "물" (mul) trong tiếng Hàn có nghĩa là gì?', NULL, NULL, NULL, 2.50),
(52, 19, 'viet', 'sap_xep', 'Sắp xếp các từ thành câu tiếng Hàn (Tôi là học sinh):', NULL, NULL, NULL, 2.50),
(53, 20, 'nghe', 'trac_nghiem', 'Lời chào hỏi buổi trưa thông dụng trong tiếng Nhật là gì?', NULL, NULL, NULL, 5.00),
(54, 20, 'nghe', 'trac_nghiem', 'Khi người Nhật nói "どうもありがとうございます", họ đang muốn bày tỏ điều gì?', NULL, NULL, NULL, 5.00),
(55, 21, 'noi', 'thu_am', 'Bật micro và phát âm to câu chào buổi trưa bằng tiếng Nhật:', NULL, 'こんにちは', NULL, 5.00),
(56, 21, 'noi', 'thu_am', 'Luyện phát âm lời cảm ơn lịch sự bằng tiếng Nhật:', NULL, 'ありがとうございます', NULL, 5.00),
(57, 22, 'doc', 'trac_nghiem', 'Chữ Hiragana "わたし" (watashi) có nghĩa là gì?', NULL, NULL, NULL, 5.00),
(58, 22, 'doc', 'trac_nghiem', 'Từ "せんせい" (sensei) trong tiếng Nhật tương đương với từ nào?', NULL, NULL, NULL, 5.00),
(59, 23, 'viet', 'sap_xep', 'Sắp xếp các từ sau thành câu hoàn chỉnh (Tôi học tiếng Nhật):', NULL, NULL, NULL, 5.00),
(60, 23, 'viet', 'dich_cau', 'Dịch sang tiếng Nhật câu sau:', NULL, NULL, 'Tôi là người Việt Nam.', 5.00),
(61, 24, 'nghe', 'trac_nghiem', 'Lời chào tạm biệt phổ biến nhất trong tiếng Nhật là gì?', NULL, NULL, NULL, 2.50),
(62, 24, 'noi', 'thu_am', 'Đọc to câu chào lần đầu gặp mặt vào micro:', NULL, 'はじめまして', NULL, 2.50),
(63, 24, 'doc', 'trac_nghiem', 'Chữ Kanji "日本" được đọc là gì và có nghĩa là gì?', NULL, NULL, NULL, 2.50),
(64, 24, 'viet', 'sap_xep', 'Sắp xếp câu tiếng Nhật (Đây là cuốn sách):', NULL, NULL, NULL, 2.50);

-- 10. Đáp án chi tiết cho các câu hỏi
INSERT INTO `dap_an` (`id`, `cau_hoi_id`, `noi_dung_dap_an`, `la_dap_an_dung`, `thu_tu_tu`) VALUES
(1, 1, 'A new project', 1, NULL),
(2, 1, 'A holiday trip', 0, NULL),
(3, 1, 'A sports match', 0, NULL),
(4, 1, 'Cooking recipe', 0, NULL),
(5, 2, 'I enjoy learning foreign languages every day', 1, NULL),
(6, 3, 'By bus', 1, NULL),
(7, 3, 'On foot', 0, NULL),
(8, 3, 'By bicycle', 0, NULL),
(9, 3, 'By car', 0, NULL),
(10, 4, 'She', 1, 1),
(11, 4, 'is', 1, 2),
(12, 4, 'a', 1, 3),
(13, 4, 'good', 1, 4),
(14, 4, 'doctor', 1, 5),
(15, 5, 'I am a university student', 1, NULL),
(16, 5, 'I am a college student', 1, NULL),
(17, 5, 'I am a student at university', 1, NULL),
(18, 6, 'Good morning, sir. It is an honor to meet you.', 1, NULL),
(19, 6, 'Hey man, what is up?', 0, NULL),
(20, 6, 'Yo, see ya later!', 0, NULL),
(21, 6, 'Bye for now.', 0, NULL),
(22, 7, 'You are welcome!', 1, NULL),
(23, 7, 'Never mind!', 0, NULL),
(24, 7, 'Yes, I do.', 0, NULL),
(25, 7, 'Same to you.', 0, NULL),
(26, 8, 'Hello, nice to meet you', 1, NULL),
(27, 9, 'I am an English teacher', 1, NULL),
(28, 10, 'Joyful', 1, NULL),
(29, 10, 'Angry', 0, NULL),
(30, 10, 'Sad', 0, NULL),
(31, 10, 'Tired', 0, NULL),
(32, 11, 'speaks', 1, NULL),
(33, 11, 'speak', 0, NULL),
(34, 11, 'speaking', 0, NULL),
(35, 11, 'spoke', 0, NULL),
(36, 12, 'They', 1, 1),
(37, 12, 'play', 1, 2),
(38, 12, 'football', 1, 3),
(39, 12, 'in', 1, 4),
(40, 12, 'the', 1, 5),
(41, 12, 'park', 1, 6),
(42, 13, 'The weather is very nice today', 1, NULL),
(43, 13, 'Today the weather is very beautiful', 1, NULL),
(44, 13, 'The weather is very beautiful today', 1, NULL),
(45, 14, '你好 (Nǐ hǎo)', 1, NULL),
(46, 14, '再见 (Zàijiàn)', 0, NULL),
(47, 14, '谢谢 (Xièxiè)', 0, NULL),
(48, 14, '对不起 (Duìbuqǐ)', 0, NULL),
(49, 15, '你好很高兴认识你', 1, NULL),
(50, 16, 'Thầy giáo / Cô giáo', 1, NULL),
(51, 16, 'Bác sĩ', 0, NULL),
(52, 16, 'Học sinh', 0, NULL),
(53, 16, 'Kỹ sư', 0, NULL),
(54, 17, '我', 1, 1),
(55, 17, '喜欢', 1, 2),
(56, 17, '学', 1, 3),
(57, 17, '中文', 1, 4),
(58, 18, '我是大学生', 1, NULL),
(59, 18, '我是大学的学生', 1, NULL),
(60, 19, '안녕하세요 (Annyeonghaseyo)', 1, NULL),
(61, 19, '감사합니다 (Gamsahamnida)', 0, NULL),
(62, 19, '안녕히 계세요 (Annyeonghi gyeseyo)', 0, NULL),
(63, 19, '죄송합니다 (Joesonghamnida)', 0, NULL),
(64, 20, '안녕하세요 저는 학생입니다', 1, NULL),
(65, 21, 'Quả táo', 1, NULL),
(66, 21, 'Quả chuối', 0, NULL),
(67, 21, 'Cái bàn', 0, NULL),
(68, 21, 'Trường học', 0, NULL),
(69, 22, '저는', 1, 1),
(70, 22, '한국어를', 1, 2),
(71, 22, '공부합니다', 1, 3),
(72, 23, '저는 베트남 사람입니다', 1, NULL),
(73, 23, '저는 베트남인입니다', 1, NULL),
(74, 24, 'おはようございます (Ohayou gozaimasu)', 1, NULL),
(75, 24, 'こんばんは (Konbanwa)', 0, NULL),
(76, 24, 'さようなら (Sayounara)', 0, NULL),
(77, 24, 'いただきます (Itadakimasu)', 0, NULL),
(78, 25, 'おはようございます', 1, NULL),
(79, 26, 'Cảm ơn', 1, NULL),
(80, 26, 'Xin lỗi', 0, NULL),
(81, 26, 'Tạm biệt', 0, NULL),
(82, 26, 'Làm phiền bạn', 0, NULL),
(83, 27, 'わたし', 1, 1),
(84, 27, 'は', 1, 2),
(85, 27, 'がくせい', 1, 3),
(86, 27, 'です', 1, 4),
(87, 28, 'わたしはベトナムじんです', 1, NULL),
(88, 28, '私はベトナム人です', 1, NULL),
(89, 28, 'わたしはベトナム人です', 1, NULL),
(90, 29, 'Buổi sáng (Chào buổi sáng)', 1, NULL),
(91, 29, 'Buổi tối', 0, NULL),
(92, 29, 'Buổi trưa', 0, NULL),
(93, 29, 'Lúc đi ngủ', 0, NULL),
(94, 30, '不客气 (Bú kèqi - Đừng khách sáo)', 1, NULL),
(95, 30, '对不起 (Duìbuqǐ)', 0, NULL),
(96, 30, '没关系 (Méiguānxi)', 0, NULL),
(97, 30, '再见 (Zàijiàn)', 0, NULL),
(98, 31, '你好', 1, NULL),
(99, 32, '谢谢', 1, NULL),
(100, 33, 'Số 3', 1, NULL),
(101, 33, 'Số 1', 0, NULL),
(102, 33, 'Số 2', 0, NULL),
(103, 33, 'Số 4', 0, NULL),
(104, 34, 'Học sinh / Sinh viên', 1, NULL),
(105, 34, 'Bác sĩ', 0, NULL),
(106, 34, 'Giáo viên', 0, NULL),
(107, 34, 'Kỹ sư', 0, NULL),
(108, 35, '我', 1, 1),
(109, 35, '是', 1, 2),
(110, 35, '中国人', 1, 3),
(111, 36, '我学中文', 1, NULL),
(112, 36, '我学汉语', 1, NULL),
(113, 36, '我学习中文', 1, NULL),
(114, 36, '我学习汉语', 1, NULL),
(115, 37, 'Khi chia tay, tạm biệt nhau', 1, NULL),
(116, 37, 'Khi mới gặp mặt', 0, NULL),
(117, 37, 'Khi muốn xin lỗi', 0, NULL),
(118, 37, 'Khi mời cơm', 0, NULL),
(119, 38, '我是老师', 1, NULL),
(120, 39, 'Bạn bè', 1, NULL),
(121, 39, 'Gia đình', 0, NULL),
(122, 39, 'Đồng nghiệp', 0, NULL),
(123, 39, 'Hàng xóm', 0, NULL),
(124, 40, '我', 1, 1),
(125, 40, '喜欢', 1, 2),
(126, 40, '喝茶', 1, 3),
(127, 41, '안녕하세요 (Annyeonghaseyo)', 1, NULL),
(128, 41, '안녕 (Annyeong)', 0, NULL),
(129, 41, '잘 가 (Jal ga)', 0, NULL),
(130, 41, '밥 먹었어? (Bap meogeosseo?)', 0, NULL),
(131, 42, '감사합니다 (Gamsahamnida)', 1, NULL),
(132, 42, '죄송합니다 (Joesonghamnida)', 0, NULL),
(133, 42, '실례합니다 (Sillyehamnida)', 0, NULL),
(134, 42, '안녕히 계세요 (Annyeonghi gyeseyo)', 0, NULL),
(135, 43, '안녕하세요', 1, NULL),
(136, 44, '감사합니다', 1, NULL),
(137, 45, 'Trường học', 1, NULL),
(138, 45, 'Bệnh viện', 0, NULL),
(139, 45, 'Công viên', 0, NULL),
(140, 45, 'Nhà ga', 0, NULL),
(141, 46, 'Cuốn sách', 1, NULL),
(142, 46, 'Cây bút', 0, NULL),
(143, 46, 'Cái bàn', 0, NULL),
(144, 46, 'Điện thoại', 0, NULL),
(145, 47, '저는', 1, 1),
(146, 47, '사과를', 1, 2),
(147, 47, '먹습니다', 1, 3),
(148, 48, '안녕하세요', 1, NULL),
(149, 48, '안녕하십니까', 1, NULL),
(150, 49, 'Chào người ra về (Chúc đi bình an)', 1, NULL),
(151, 49, 'Chào người ở lại', 0, NULL),
(152, 49, 'Chào buổi sáng', 0, NULL),
(153, 49, 'Hỏi thăm sức khỏe', 0, NULL),
(154, 50, '반갑습니다', 1, NULL),
(155, 51, 'Nước uống', 1, NULL),
(156, 51, 'Cơm', 0, NULL),
(157, 51, 'Bánh mì', 0, NULL),
(158, 51, 'Thịt', 0, NULL),
(159, 52, '저는', 1, 1),
(160, 52, '학생', 1, 2),
(161, 52, '입니다', 1, 3),
(162, 53, 'こんにちは (Konnichiwa)', 1, NULL),
(163, 53, 'おはようございます (Ohayou gozaimasu)', 0, NULL),
(164, 53, 'こんばんは (Konbanwa)', 0, NULL),
(165, 53, 'おやすみなさい (Oyasuminasai)', 0, NULL),
(166, 54, 'Cảm ơn rất nhiều', 1, NULL),
(167, 54, 'Xin lỗi vì đã làm phiền', 0, NULL),
(168, 54, 'Chúc mừng sinh nhật', 0, NULL),
(169, 54, 'Hẹn gặp lại ngày mai', 0, NULL),
(170, 55, 'こんにちは', 1, NULL),
(171, 56, 'ありがとうございます', 1, NULL),
(172, 57, 'Tôi (ngôi thứ nhất)', 1, NULL),
(173, 57, 'Bạn', 0, NULL),
(174, 57, 'Anh ấy', 0, NULL),
(175, 57, 'Cô ấy', 0, NULL),
(176, 58, 'Thầy giáo / Cô giáo', 1, NULL),
(177, 58, 'Bác sĩ', 0, NULL),
(178, 58, 'Học sinh', 0, NULL),
(179, 58, 'Kỹ sư', 0, NULL),
(180, 59, 'わたし', 1, 1),
(181, 59, 'は', 1, 2),
(182, 59, '日本語を', 1, 3),
(183, 59, '勉強します', 1, 4),
(184, 60, 'わたしはベトナム人です', 1, NULL),
(185, 60, '私はベトナム人です', 1, NULL),
(186, 60, 'わたしはベトナムじんです', 1, NULL),
(187, 61, 'さようなら (Sayounara)', 1, NULL),
(188, 61, 'こんにちは (Konnichiwa)', 0, NULL),
(189, 61, 'いただきます (Itadakimasu)', 0, NULL),
(190, 61, 'ごちそうさまでした (Gochisousamadeshita)', 0, NULL),
(191, 62, 'はじめまして', 1, NULL),
(192, 63, 'Nihon / Nippon - Nước Nhật', 1, NULL),
(193, 63, 'Chugoku - Nước Trung', 0, NULL),
(194, 63, 'Kankoku - Nước Hàn', 0, NULL),
(195, 63, 'Betonamu - Nước Việt', 0, NULL),
(196, 64, 'これ', 1, 1),
(197, 64, 'は', 1, 2),
(198, 64, '本', 1, 3),
(199, 64, 'です', 1, 4);

-- 11. Đánh giá chất lượng khóa học từ học viên
INSERT INTO `danh_gia_khoa_hoc` (`id`, `hoc_vien_id`, `lo_trinh_id`, `so_sao`, `noi_dung`, `ngay_danh_gia`) VALUES
(1, 1, 1, 5, 'Khóa Tiếng Anh A1 rất hay, chu trình 4 kỹ năng Nghe Nói Đọc Viết rất khoa học và dễ nhớ!', '2026-11-05 14:34:23'),
(2, 2, 1, 5, 'Phần thu âm phát âm kiểm tra trực tiếp qua micro rất trực quan, giúp mình tự tin hơn hẳn.', '2026-11-05 14:34:23'),
(3, 4, 3, 5, 'Tiếng Trung HSK 1 giảng dạy cực kỳ dễ hiểu, Pinyin rõ ràng và nét chữ minh họa sinh động.', '2026-11-05 14:34:23'),
(4, 5, 3, 5, 'Rất thích phần sắp xếp câu chữ Hán, nhớ mặt chữ nhanh hơn phương pháp truyền thống.', '2026-11-05 14:34:23'),
(5, 6, 4, 5, 'Khóa Tiếng Hàn TOPIK 1 tuyệt vời! Thầy Park Min-soo giảng phát âm Hangul chuẩn và chi tiết.', '2026-11-05 14:34:23'),
(6, 7, 4, 5, 'Học xong khóa này mình đã tự tin chào hỏi và đọc được bảng chữ Hangul trôi chảy.', '2026-11-05 14:34:23'),
(7, 8, 5, 5, 'Khóa Tiếng Nhật N5 quá chất lượng, nhớ chữ Hiragana nhanh nhờ các bài tập tương tác ghép từ.', '2026-11-05 14:34:23'),
(8, 9, 5, 5, 'Cô Tanaka Yoko dạy phát âm rất chuẩn phong cách Tokyo. Lộ trình 4 kỹ năng giúp mình tiến bộ rõ rệt từng ngày!', '2026-11-05 14:34:23');

-- 12. Lịch sử làm bài kiểm tra mẫu
INSERT INTO `ket_qua_bai_kiem_tra` (`id`, `hoc_vien_id`, `bai_kiem_tra_id`, `tong_diem`, `diem_dat_duoc`, `trang_thai_dat`, `thoi_gian_lam_giay`, `ngay_lam`) VALUES
(1, 1, 1, 10.00, 6.00, 1, 420, '2026-11-01 09:30:00'),
(2, 2, 1, 10.00, 4.00, 0, 510, '2026-11-02 14:15:00');

-- 13. Chi tiết bài làm mẫu
INSERT INTO `chi_tiet_bai_lam` (`id`, `ket_qua_id`, `cau_hoi_id`, `cau_tra_loi_hoc_vien`, `ket_qua_dung_sai`, `diem_dat_duoc`) VALUES
(1, 1, 1, 'A new project', 1, 2.00),
(2, 1, 2, 'I enjoy learning language every day', 0, 0.00),
(3, 1, 3, 'By bus', 1, 2.00),
(4, 1, 4, 'She is good a doctor', 0, 0.00),
(5, 1, 5, 'I am student university', 0, 0.00),
(6, 2, 1, 'A holiday trip', 0, 0.00),
(7, 2, 2, 'I enjoy learning', 0, 0.00),
(8, 2, 3, 'By bus', 1, 2.00),
(9, 2, 4, 'She is a good doctor', 1, 2.00),
(10, 2, 5, 'I am student', 0, 0.00);

-- 14. Tiến độ học bài mẫu
INSERT INTO `tien_do_hoc` (`id`, `hoc_vien_id`, `bai_hoc_id`, `trang_thai`, `ngay_hoan_thanh`) VALUES
(1, 1, 1, 'hoan_thanh', '2026-11-02 10:00:00'),
(2, 1, 2, 'dang_hoc', NULL),
(3, 1, 3, 'chua_hoc', NULL),
(4, 1, 4, 'chua_hoc', NULL);

-- 15. Tiến độ cấp độ mở khóa
INSERT INTO `tien_do_cap_do` (`id`, `hoc_vien_id`, `cap_do_id`, `phan_tram_hoan_thanh`, `trang_thai_khoa`) VALUES
(1, 1, 1, 35.00, 'mo_khoa'),
(2, 1, 2, 0.00, 'khoa'),
(3, 1, 3, 0.00, 'khoa'),
(4, 1, 4, 0.00, 'khoa'),
(5, 2, 1, 10.00, 'mo_khoa'),
(6, 2, 2, 0.00, 'khoa'),
(7, 1, 5, 0.00, 'mo_khoa'),
(8, 1, 9, 0.00, 'mo_khoa'),
(12, 1, 13, 25.00, 'mo_khoa');

-- 16. Khảo sát học viên mẫu
INSERT INTO `khao_sat_hoc_vien` (`id`, `hoc_vien_id`, `mon_hoc_id`, `muc_tieu_hoc`, `thoi_gian_moi_ngay`, `ngay_khao_sat`) VALUES
(1, 1, 1, 'Giao tiếp hàng ngày và phục vụ công việc', '30 phút/ngày', '2026-11-05 11:51:40'),
(2, 2, 1, 'Luyện thi chứng chỉ quốc tế', '1 giờ/ngày', '2026-11-05 11:51:40'),
(3, 1, 3, 'Học tập & Rèn luyện kỹ năng', '30 phút/ngày', '2026-11-05 14:26:19');

-- 17. Đăng ký học các ngôn ngữ
INSERT INTO `dang_ky_mon_hoc` (`id`, `hoc_vien_id`, `mon_hoc_id`, `ngay_dang_ky`, `trang_thai`) VALUES
(1, 1, 1, '2026-11-05 11:51:40', 'dang_hoc'),
(2, 1, 3, '2026-11-05 11:51:40', 'dang_hoc'),
(4, 2, 1, '2026-11-05 11:51:40', 'dang_hoc'),
(5, 2, 2, '2026-11-05 11:51:40', 'dang_hoc'),
(9, 1, 2, '2026-11-05 14:34:23', 'dang_hoc'),
(12, 3, 1, '2026-11-05 14:34:23', 'dang_hoc'),
(13, 4, 2, '2026-11-05 14:34:23', 'dang_hoc'),
(14, 5, 2, '2026-11-05 14:34:23', 'dang_hoc'),
(15, 6, 3, '2026-11-05 14:34:23', 'dang_hoc'),
(16, 7, 3, '2026-11-05 14:34:23', 'dang_hoc'),
(17, 8, 4, '2026-11-05 14:34:23', 'dang_hoc'),
(18, 9, 4, '2026-11-05 14:34:23', 'dang_hoc'),
(19, 10, 1, '2026-11-05 14:34:23', 'dang_hoc'),
(20, 11, 1, '2026-11-05 14:34:23', 'dang_hoc');

-- 18. Phân công giảng dạy cho giảng viên
INSERT INTO `phan_cong_giang_day` (`id`, `giang_vien_id`, `mon_hoc_id`, `ngay_phan_cong`, `vai_tro_giang_day`, `trang_thai`) VALUES
(1, 1, 1, '2026-11-05 11:51:40', 'chinh', 1),
(2, 1, 3, '2026-11-05 11:51:40', 'tro_giang', 1),
(3, 2, 2, '2026-11-05 11:51:40', 'chinh', 1),
(4, 3, 3, '2026-11-05 11:51:40', 'chinh', 1),
(5, 4, 4, '2026-11-05 11:51:40', 'chinh', 1);

