-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 02, 2026 lúc 09:07 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `he_thong_quan_ly_clb`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `clb`
--

CREATE TABLE `clb` (
  `clb_id` int(11) NOT NULL,
  `ten_clb` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `ngay_thanh_lap` date DEFAULT NULL,
  `chu_nhiem_id` int(11) DEFAULT NULL,
  `trang_thai` enum('dang_hoat_dong','tam_ngung','cho_duyet') DEFAULT 'tam_ngung',
  `linh_vuc` varchar(50) DEFAULT 'Khac',
  `hinh_dai_dien` varchar(255) DEFAULT NULL,
  `muc_tieu` text DEFAULT NULL,
  `noi_quy` text DEFAULT NULL,
  `dieu_kien_tuyen` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dang_ky_su_kien`
--

CREATE TABLE `dang_ky_su_kien` (
  `dang_ky_id` int(11) NOT NULL,
  `su_kien_id` int(11) NOT NULL,
  `tv_id` int(11) NOT NULL,
  `thoi_gian_dang_ky` datetime DEFAULT current_timestamp(),
  `trang_thai` enum('da_dang_ky','huy') DEFAULT 'da_dang_ky',
  `diem_ren_luyen` int(11) DEFAULT 0,
  `da_diem_danh` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diem_danh`
--

CREATE TABLE `diem_danh` (
  `diem_danh_id` int(11) NOT NULL,
  `su_kien_id` int(11) NOT NULL,
  `tv_id` int(11) NOT NULL,
  `thoi_gian_vao` datetime DEFAULT NULL,
  `thoi_gian_ra` datetime DEFAULT NULL,
  `diem_tich_luy` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diem_thanh_vien`
--

CREATE TABLE `diem_thanh_vien` (
  `diem_id` int(11) NOT NULL,
  `tv_id` int(11) NOT NULL,
  `tong_diem` int(11) DEFAULT 0,
  `xep_loai` enum('A','B','C','D') DEFAULT 'D'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `user_id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ho_ten` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `vai_tro` enum('admin','chu_nhiem','thanh_vien','sinh_vien') DEFAULT 'sinh_vien',
  `trang_thai` enum('hoat_dong','khoa') DEFAULT 'hoat_dong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `su_kien`
--

CREATE TABLE `su_kien` (
  `su_kien_id` int(11) NOT NULL,
  `clb_id` int(11) NOT NULL,
  `ten_su_kien` varchar(150) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `thoi_gian_bat_dau` datetime NOT NULL,
  `thoi_gian_ket_thuc` datetime DEFAULT NULL,
  `nguoi_tao` int(11) NOT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','tu_choi','hoan_thanh') DEFAULT 'cho_duyet',
  `hoc_ky` varchar(20) DEFAULT 'HK1_2025_2026',
  `lich_chi_tiet` text DEFAULT NULL,
  `mo_dang_ky` tinyint(1) DEFAULT 0,
  `gioi_han_nguoi` int(11) DEFAULT 0,
  `cong_khai` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_chinh`
--

CREATE TABLE `tai_chinh` (
  `tai_chinh_id` int(11) NOT NULL,
  `clb_id` int(11) NOT NULL,
  `so_tien` decimal(15,2) NOT NULL,
  `loai` enum('thu','chi') NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `nguoi_tao` int(11) NOT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp(),
  `tep_hoa_don` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanh_vien_clb`
--

CREATE TABLE `thanh_vien_clb` (
  `tv_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `clb_id` int(11) NOT NULL,
  `vai_tro` enum('chu_nhiem','pho_chu_nhiem','thanh_vien') DEFAULT 'thanh_vien',
  `ngay_tham_gia` date DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','bi_xoa') DEFAULT 'cho_duyet'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `theo_doi_su_kien`
--

CREATE TABLE `theo_doi_su_kien` (
  `theo_doi_id` int(11) NOT NULL,
  `su_kien_id` int(11) NOT NULL,
  `sinh_vien_id` int(11) NOT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `thong_bao_id` int(11) NOT NULL,
  `gui_cho` int(11) DEFAULT NULL,
  `clb_id` int(11) DEFAULT NULL,
  `tieu_de` varchar(150) DEFAULT NULL,
  `noi_dung` text DEFAULT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp(),
  `nguoi_gui` int(11) DEFAULT NULL,
  `gui_nhom` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao_nguoi_dung`
--

CREATE TABLE `thong_bao_nguoi_dung` (
  `id` int(11) NOT NULL,
  `thong_bao_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `da_doc` tinyint(1) DEFAULT 0,
  `thoi_gian_doc` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_cau_tao_clb`
--

CREATE TABLE `yeu_cau_tao_clb` (
  `yeu_cau_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ten_clb` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp(),
  `trang_thai` enum('cho_duyet','da_duyet','tu_choi') DEFAULT 'cho_duyet'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_cau_tham_gia`
--

CREATE TABLE `yeu_cau_tham_gia` (
  `yc_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `clb_id` int(11) NOT NULL,
  `thoi_gian` datetime DEFAULT current_timestamp(),
  `trang_thai` enum('cho_duyet','da_duyet','tu_choi') DEFAULT 'cho_duyet'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `clb`
--
ALTER TABLE `clb`
  ADD PRIMARY KEY (`clb_id`),
  ADD KEY `chu_nhiem_id` (`chu_nhiem_id`);

--
-- Chỉ mục cho bảng `dang_ky_su_kien`
--
ALTER TABLE `dang_ky_su_kien`
  ADD PRIMARY KEY (`dang_ky_id`),
  ADD KEY `su_kien_id` (`su_kien_id`),
  ADD KEY `tv_id` (`tv_id`);

--
-- Chỉ mục cho bảng `diem_danh`
--
ALTER TABLE `diem_danh`
  ADD PRIMARY KEY (`diem_danh_id`),
  ADD KEY `su_kien_id` (`su_kien_id`),
  ADD KEY `tv_id` (`tv_id`);

--
-- Chỉ mục cho bảng `diem_thanh_vien`
--
ALTER TABLE `diem_thanh_vien`
  ADD PRIMARY KEY (`diem_id`),
  ADD KEY `tv_id` (`tv_id`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `su_kien`
--
ALTER TABLE `su_kien`
  ADD PRIMARY KEY (`su_kien_id`),
  ADD KEY `clb_id` (`clb_id`),
  ADD KEY `nguoi_tao` (`nguoi_tao`);

--
-- Chỉ mục cho bảng `tai_chinh`
--
ALTER TABLE `tai_chinh`
  ADD PRIMARY KEY (`tai_chinh_id`),
  ADD KEY `clb_id` (`clb_id`),
  ADD KEY `nguoi_tao` (`nguoi_tao`);

--
-- Chỉ mục cho bảng `thanh_vien_clb`
--
ALTER TABLE `thanh_vien_clb`
  ADD PRIMARY KEY (`tv_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `clb_id` (`clb_id`);

--
-- Chỉ mục cho bảng `theo_doi_su_kien`
--
ALTER TABLE `theo_doi_su_kien`
  ADD PRIMARY KEY (`theo_doi_id`),
  ADD UNIQUE KEY `su_kien_id` (`su_kien_id`,`sinh_vien_id`),
  ADD KEY `sinh_vien_id` (`sinh_vien_id`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`thong_bao_id`),
  ADD KEY `gui_cho` (`gui_cho`),
  ADD KEY `clb_id` (`clb_id`),
  ADD KEY `nguoi_gui` (`nguoi_gui`);

--
-- Chỉ mục cho bảng `thong_bao_nguoi_dung`
--
ALTER TABLE `thong_bao_nguoi_dung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `thong_bao_id` (`thong_bao_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `yeu_cau_tao_clb`
--
ALTER TABLE `yeu_cau_tao_clb`
  ADD PRIMARY KEY (`yeu_cau_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `yeu_cau_tham_gia`
--
ALTER TABLE `yeu_cau_tham_gia`
  ADD PRIMARY KEY (`yc_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `clb_id` (`clb_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `clb`
--
ALTER TABLE `clb`
  MODIFY `clb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `dang_ky_su_kien`
--
ALTER TABLE `dang_ky_su_kien`
  MODIFY `dang_ky_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `diem_danh`
--
ALTER TABLE `diem_danh`
  MODIFY `diem_danh_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `diem_thanh_vien`
--
ALTER TABLE `diem_thanh_vien`
  MODIFY `diem_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `su_kien`
--
ALTER TABLE `su_kien`
  MODIFY `su_kien_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tai_chinh`
--
ALTER TABLE `tai_chinh`
  MODIFY `tai_chinh_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thanh_vien_clb`
--
ALTER TABLE `thanh_vien_clb`
  MODIFY `tv_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `theo_doi_su_kien`
--
ALTER TABLE `theo_doi_su_kien`
  MODIFY `theo_doi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `thong_bao_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thong_bao_nguoi_dung`
--
ALTER TABLE `thong_bao_nguoi_dung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `yeu_cau_tao_clb`
--
ALTER TABLE `yeu_cau_tao_clb`
  MODIFY `yeu_cau_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `yeu_cau_tham_gia`
--
ALTER TABLE `yeu_cau_tham_gia`
  MODIFY `yc_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `clb`
--
ALTER TABLE `clb`
  ADD CONSTRAINT `clb_ibfk_1` FOREIGN KEY (`chu_nhiem_id`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `dang_ky_su_kien`
--
ALTER TABLE `dang_ky_su_kien`
  ADD CONSTRAINT `dang_ky_su_kien_ibfk_1` FOREIGN KEY (`su_kien_id`) REFERENCES `su_kien` (`su_kien_id`),
  ADD CONSTRAINT `dang_ky_su_kien_ibfk_2` FOREIGN KEY (`tv_id`) REFERENCES `thanh_vien_clb` (`tv_id`);

--
-- Các ràng buộc cho bảng `diem_danh`
--
ALTER TABLE `diem_danh`
  ADD CONSTRAINT `diem_danh_ibfk_1` FOREIGN KEY (`su_kien_id`) REFERENCES `su_kien` (`su_kien_id`),
  ADD CONSTRAINT `diem_danh_ibfk_2` FOREIGN KEY (`tv_id`) REFERENCES `thanh_vien_clb` (`tv_id`);

--
-- Các ràng buộc cho bảng `diem_thanh_vien`
--
ALTER TABLE `diem_thanh_vien`
  ADD CONSTRAINT `diem_thanh_vien_ibfk_1` FOREIGN KEY (`tv_id`) REFERENCES `thanh_vien_clb` (`tv_id`);

--
-- Các ràng buộc cho bảng `su_kien`
--
ALTER TABLE `su_kien`
  ADD CONSTRAINT `su_kien_ibfk_1` FOREIGN KEY (`clb_id`) REFERENCES `clb` (`clb_id`),
  ADD CONSTRAINT `su_kien_ibfk_2` FOREIGN KEY (`nguoi_tao`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `tai_chinh`
--
ALTER TABLE `tai_chinh`
  ADD CONSTRAINT `tai_chinh_ibfk_1` FOREIGN KEY (`clb_id`) REFERENCES `clb` (`clb_id`),
  ADD CONSTRAINT `tai_chinh_ibfk_2` FOREIGN KEY (`nguoi_tao`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `thanh_vien_clb`
--
ALTER TABLE `thanh_vien_clb`
  ADD CONSTRAINT `thanh_vien_clb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `nguoi_dung` (`user_id`),
  ADD CONSTRAINT `thanh_vien_clb_ibfk_2` FOREIGN KEY (`clb_id`) REFERENCES `clb` (`clb_id`);

--
-- Các ràng buộc cho bảng `theo_doi_su_kien`
--
ALTER TABLE `theo_doi_su_kien`
  ADD CONSTRAINT `theo_doi_su_kien_ibfk_1` FOREIGN KEY (`su_kien_id`) REFERENCES `su_kien` (`su_kien_id`),
  ADD CONSTRAINT `theo_doi_su_kien_ibfk_2` FOREIGN KEY (`sinh_vien_id`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`gui_cho`) REFERENCES `nguoi_dung` (`user_id`),
  ADD CONSTRAINT `thong_bao_ibfk_2` FOREIGN KEY (`clb_id`) REFERENCES `clb` (`clb_id`),
  ADD CONSTRAINT `thong_bao_ibfk_3` FOREIGN KEY (`nguoi_gui`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `thong_bao_nguoi_dung`
--
ALTER TABLE `thong_bao_nguoi_dung`
  ADD CONSTRAINT `thong_bao_nguoi_dung_ibfk_1` FOREIGN KEY (`thong_bao_id`) REFERENCES `thong_bao` (`thong_bao_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `thong_bao_nguoi_dung_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `nguoi_dung` (`user_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `yeu_cau_tao_clb`
--
ALTER TABLE `yeu_cau_tao_clb`
  ADD CONSTRAINT `yeu_cau_tao_clb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `nguoi_dung` (`user_id`);

--
-- Các ràng buộc cho bảng `yeu_cau_tham_gia`
--
ALTER TABLE `yeu_cau_tham_gia`
  ADD CONSTRAINT `yeu_cau_tham_gia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `nguoi_dung` (`user_id`),
  ADD CONSTRAINT `yeu_cau_tham_gia_ibfk_2` FOREIGN KEY (`clb_id`) REFERENCES `clb` (`clb_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
