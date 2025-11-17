-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 16, 2025 lúc 01:16 PM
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
-- Cơ sở dữ liệu: `shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `id` int(11) NOT NULL,
  `tendanhmuc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `tendanhmuc`) VALUES
(1, 'Sản phẩm điện tử'),
(2, 'Dụng cụ học sinh'),
(3, 'Dụng cụ văn phòng'),
(4, 'Sản phẩm giấy');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diachi`
--

CREATE TABLE `diachi` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi` varchar(255) NOT NULL,
  `macdinh` tinyint(4) NOT NULL DEFAULT 1,
  `sdt` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `diachi`
--

INSERT INTO `diachi` (`id`, `nguoidung_id`, `diachi`, `macdinh`, `sdt`) VALUES
(1, 4, '127', 1, NULL),
(2, 5, '127', 1, NULL),
(7, 6, '125 Thành Đô', 1, NULL),
(8, 7, '125 Thành Đô', 1, NULL),
(9, 8, '123 Văn Hiến', 1, NULL),
(10, 9, '123 Văn Hiến', 1, NULL),
(16, 11, '123 Nhân Hà', 1, NULL),
(17, 11, '123 Nhân Hà', 1, NULL),
(18, 11, '123 Nhân Hà', 1, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi_id` int(11) DEFAULT NULL,
  `ngay` datetime DEFAULT NULL,
  `tongtien` float NOT NULL DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `tinhtrang` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`id`, `nguoidung_id`, `diachi_id`, `ngay`, `tongtien`, `ghichu`, `tinhtrang`) VALUES
(1, 4, 1, '2025-11-16 16:36:55', 820000, NULL, 1),
(3, 6, 7, '2025-11-16 17:03:43', 1539000, NULL, 1),
(9, 11, 18, '2025-11-16 18:19:29', 259000, NULL, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhangct`
--

CREATE TABLE `donhangct` (
  `id` int(11) NOT NULL,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `dongia` float NOT NULL DEFAULT 0,
  `soluong` int(11) NOT NULL DEFAULT 1,
  `thanhtien` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhangct`
--

INSERT INTO `donhangct` (`id`, `donhang_id`, `mathang_id`, `dongia`, `soluong`, `thanhtien`) VALUES
(1, 1, 3, 820000, 1, 820000),
(2, 3, 2, 700000, 1, 700000),
(3, 3, 17, 19000, 1, 19000),
(4, 3, 3, 820000, 1, 820000),
(6, 9, 14, 240000, 1, 240000),
(7, 9, 17, 19000, 1, 19000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `sodienthoai` varchar(10) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`id`, `email`, `sodienthoai`, `matkhau`, `hoten`, `trangthai`) VALUES
(4, 'kh1@gmail.com', '0988994686', '900150983cd24fb0d6963f7d28e17f72', 'Nguyễn Thị Thu An', 1),
(5, 'kh2@gmail.com', '0988994687', '900150983cd24fb0d6963f7d28e17f72', 'Hồ Xuân Minh', 1),
(6, 'root@gmail.com', '34324234', '4b590c4011809dca5bdfd33833d53144', 'Anh An', 1),
(7, 'root@gmail.com', '34324234', '4b590c4011809dca5bdfd33833d53144', 'Anh An', 1),
(8, 'root@gmail.com', '123456789', '25f9e794323b453885f5181f1b624d0b', 'Nguyễn An B', 1),
(9, 'root@gmail.com', '123456789', '25f9e794323b453885f5181f1b624d0b', 'Nguyễn An B', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mathang`
--

CREATE TABLE `mathang` (
  `id` int(11) NOT NULL,
  `tenmathang` varchar(255) NOT NULL,
  `mota` text DEFAULT NULL,
  `giagoc` float NOT NULL DEFAULT 0,
  `giaban` float NOT NULL DEFAULT 0,
  `soluongton` int(11) NOT NULL DEFAULT 0,
  `hinhanh` varchar(255) DEFAULT NULL,
  `danhmuc_id` int(11) NOT NULL,
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `luotmua` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mathang`
--

INSERT INTO `mathang` (`id`, `tenmathang`, `mota`, `giagoc`, `giaban`, `soluongton`, `hinhanh`, `danhmuc_id`, `luotxem`, `luotmua`) VALUES
(1, 'Máy Tính Văn Phòng Casio SX 100 - W-DP', '<p>Kích thước (Dài&nbsp;× Rộng × Dày) : 110,5 × 91 × 9,4 mm</p><p>Màn hình lớn dễ dàng đọc dữ liệu</p><p>Có 2 nguồn năng lượng: mặt trời &amp; pin</p>', 200000, 190000, 9, 'images/products/m1.jpg', 1, 3, 0),
(2, 'Máy Tính Casio FX580VN X-PK (Màu Hồng)', '<p><strong>Máy Tính Casio FX580VN X-PK (Màu Hồng)</strong>&nbsp;thuộc dòng máy tính khoa học ClassWiz, được hãng máy tính Casio Nhật Bản sản xuất dành riêng cho nền giáo dục Việt. Sản phẩm tích hợp tới 521 tính năng, trong đó có rất nhiều tính năng mà các dòng máy tính khoa học trên thị trường hiện nay không có được.</p>', 757000, 700000, 19, 'images/products/m2.jpg', 1, 1, 0),
(3, 'Máy Tính CASIO FX-880BTG - Màu Xanh Biển', '<p>Máy tính Casio fx-880BTG thuộc dòng máy tính khoa học ClassWiz của hãng máy tính CASIO. Máy tính Casio fx-880BTG đã ra đời với nhiều cải tiến về: thiết kế - giao diện, tính năng nổi trội và độ chính xác cao… để đáp ứng thực tiễn dạy và học tại Việt Nam.</p>', 820000, 820000, 18, 'images/products/m3.jpg', 1, 0, 0),
(4, 'Máy Tính Khoa Học Thiên Long Flexio Fx680VN Plus - Màu Trắng', '<p>512 + 12 Tính Năng. Mày tính đạt chuẩn mang vào phòng thi: Không truyền tín hiệu, Không có chức năng soạn thảo văn bản và thẻ nhớ&nbsp;</p><p>Máy tính có thiết kế hiện đại, cá tính</p>', 635000, 635000, 30, 'images/products/m4.jpg', 1, 0, 0),
(5, 'Kệ Nhựa 3 Tầng - King Star - Màu Xanh Dương', '<p>Màu sắc trang nhã</p><p>Khay thiết kế 3 tầng&nbsp;tiện dụng</p>', 178000, 178000, 25, 'images/products/v1.jpg', 3, 1, 0),
(6, 'Bìa Trình Ký Đôi Toppoint A4 TOP-134A - Xanh Lá', '<p>Sản phẩm được làm từ chất liệu nhựa cứng PP cao cấp.</p><p>Thanh kẹp cũng được thiết kế bằng chất liệu có độ bền cao.</p>', 52000, 52000, 50, 'images/products/v2.jpg', 3, 0, 0),
(7, 'Khay Cắm Bút Flexoffice FO-PS01', '<p>Sản phẩm làm bằng nhựa cao cấp, thân thiện với môi trường, an toàn khi sử dụng.</p>', 60000, 60000, 30, 'images/products/v3.jpg', 3, 0, 0),
(8, 'Cắm Bút Moshi 016', '<p>Sản phẩm&nbsp;làm bằng nhựa cao cấp, màu sắc đẹp và bắt mắt.</p>', 60000, 60000, 20, 'images/products/v4.jpg', 3, 0, 0),
(9, 'Bìa Còng 5P F4 Kokuyo 285B - Màu Xanh', '<p>Có thiết kế khổ F4 đáp ứng tốt việc lưu trữ số lượng lớn tài liệu và giấy tờ quan trọng.</p>', 85000, 85000, 10, 'images/products/v5.jpg', 3, 0, 0),
(10, 'Hộp 24 Kẹp Bướm Màu 41mm - Hồng Hà 6642', '<p>Sản xuất từ chất liệu kim loại cao cấp, được phủ Niken chống gỉ giúp kẹp bướm luôn bền đẹp theo thời gian</p>', 83000, 83000, 15, 'images/products/v6.jpg', 3, 1, 0),
(11, 'Máy Bấm Giá Hand MX5500 - Màu Xanh', '<p>Sản phẩm&nbsp;là dụng cụ tiện lợi dùng để bấm giá đồng loạt các sản phẩm một cách nhanh chóng.</p>', 205000, 205000, 10, 'images/products/v7.jpg', 3, 0, 0),
(12, 'Bộ Compa 8 Món - Bút Chì Kim - Yalong 19020', '<p>Compass được làm từ kim loại cứng cáp, không gỉ sét, độ bền cao.</p>', 53000, 53000, 20, 'images/products/h1.jpg', 2, 0, 0),
(13, 'Bóp Viết Vải Polyester Stacom 2 Ngăn Hình Hoa Cúc PB-2011C - Màu Xanh Mint', '<p>Sản phẩm được làm bằng chất liệu&nbsp;vải Polyester chống thấm nước và dễ dàng tẩy rửa khi bị bẩn, bền đẹp dùng để sắp xếp các vật dụng.</p>', 70000, 70000, 20, 'images/products/h2.jpg', 2, 0, 0),
(14, 'Bộ 2 Hộp Thực Hành Toán Và Tiếng Việt Lớp 1', '<p>Chất liệu: Nhựa</p><p>Số Lượng/Bộ: 2</p>', 240000, 240000, 19, 'images/products/h3.jpg', 2, 0, 0),
(15, 'Bảng Bộ 2 Mặt A4 - Queen BS-02 - Viền Cam', '<p>Sản phẩm bao gồm 1 bảng 2 mặt (1 mặt viết phấn, 1 mặt viết lông bảng) và 01 bút lông bảng có sẵn đồ bôi chuyên dành cho học sinh.</p>', 54000, 54000, 20, 'images/products/h4.jpg', 2, 0, 0),
(16, 'Bộ Lắp Ghép Mô Hình Kỹ Thuật (Lớp 4, Lớp 5)', '<p>Bộ Lắp Ghép Mô Hình Kỹ Thuật<strong>&nbsp;</strong>là sản phẩm vô cùng tiện lợi, giúp các bé phát triển tư duy một cách tự nhiên nhất.</p>', 92000, 92000, 20, 'images/products/h5.jpg', 2, 0, 0),
(17, 'Thước Bộ Eke - Keyroad KR971430', '<p>Thước bộ eke là dụng cụ học tập phổ biến, được sử dụng ngay từ cấp tiểu học.</p>', 19000, 19000, 18, 'images/products/h6.jpg', 2, 0, 0),
(18, 'Giấy Photo A4 70gsm - IK Plus (500 Tờ)', '<p>Giấy in A4 của thương hiệu IK Plus được sản xuất từ những nguyên liệu sợi cây cao cấp với quy trình sản xuất theo công nghệ hiện đại và tiên tiến, không chứa chất gây độc hại và mùi khó chịu.</p>', 84000, 84000, 20, 'images/products/g1.jpg', 4, 2, 0),
(19, 'Giấy photo Double A A4/80 gsm', '<p><strong>Giấy photo Double A A4/80 gsm&nbsp;</strong>với kích thước A4, thân thiện với môi trường và thích hợp với hầu hết các loại máy in phun, máy in laser, máy fax laser, máy photocopy.</p>', 108000, 108000, 20, 'images/products/g2.jpg', 4, 0, 0),
(20, 'Tập Doraemon Fly - A5 5 Ô Ly 96 Trang ĐL 120g/m2 - Campus NB-ADFL96 (Màu Ngẫu Nhiên)', '<p><strong>Chất liệu:</strong></p><p>+ Giấy ngoại nhập chất lượng cao, bề mặt giấy trơn láng, viết đẹp, mượt mà.</p>', 27000, 27000, 200, 'images/products/g3.jpg', 4, 0, 0),
(21, 'Sổ Diary Icon The Sun', '<p>Sản phẩm sử dụng loại giấy láng, mịn, không lóa mắt, phù hợp để viết và vẽ rất dễ dàng.</p>', 39000, 30000, 50, 'images/products/g4.jpg', 4, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `sodienthoai` varchar(10) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `loai` tinyint(4) NOT NULL DEFAULT 2,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  `hinhanh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `email`, `sodienthoai`, `matkhau`, `hoten`, `loai`, `trangthai`, `hinhanh`) VALUES
(1, 'abc@abc.com', '0988994683', 'e10adc3949ba59abbe56e057f20f883e', 'Long Xuyên', 1, 1, 'doraemon.jpg'),
(2, 'def@abc.com', '11111111', 'e10adc3949ba59abbe56e057f20f883e', 'Mèo máy Doraemon', 2, 1, 'avatar.jpg'),
(3, 'ghi@abc.com', '0988994685', '900150983cd24fb0d6963f7d28e17f72', 'Nhân viên GHI', 2, 1, NULL),
(4, 'thaivika123@gmail.com', '1241241412', 'e33fbd7079d236d8b4c395a721b8aaf1', 'Trần Văn P', 3, 1, NULL),
(5, 'thaivika123@gmail.com', '1241241412', 'e33fbd7079d236d8b4c395a721b8aaf1', 'Trần Văn P', 3, 1, NULL),
(6, 'root@gmail.com', '3252343243', '7a584dc12887761ab5dbec27d2bff716', 'Nguyễn Thị Thu An', 3, 1, NULL),
(7, 'root@gmail.com', '3252343243', '7a584dc12887761ab5dbec27d2bff716', 'Trần Văn P', 3, 1, NULL),
(8, 'root@gmail.com', '3252343243', '7a584dc12887761ab5dbec27d2bff716', 'Trần Văn P', 3, 1, NULL),
(9, 'root@gmail.com', '34324234', '4b590c4011809dca5bdfd33833d53144', 'Anh An', 3, 1, NULL),
(10, 'root@gmail.com', '34324234', '4b590c4011809dca5bdfd33833d53144', 'Anh An', 3, 1, NULL),
(11, 'tranvanp@abc.com', '1234568956', 'e10adc3949ba59abbe56e057f20f883e', 'Trần Văn Phan', 3, 1, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `diachi`
--
ALTER TABLE `diachi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`),
  ADD KEY `diachi_id` (`diachi_id`);

--
-- Chỉ mục cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donhang_id` (`donhang_id`),
  ADD KEY `mathang_id` (`mathang_id`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `mathang`
--
ALTER TABLE `mathang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `danhmuc_id` (`danhmuc_id`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `diachi`
--
ALTER TABLE `diachi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `mathang`
--
ALTER TABLE `mathang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `diachi`
--
ALTER TABLE `diachi`
  ADD CONSTRAINT `diachi_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`diachi_id`) REFERENCES `diachi` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  ADD CONSTRAINT `donhangct_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `donhangct_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `mathang`
--
ALTER TABLE `mathang`
  ADD CONSTRAINT `mathang_ibfk_1` FOREIGN KEY (`danhmuc_id`) REFERENCES `danhmuc` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
