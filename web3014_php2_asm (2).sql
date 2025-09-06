-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 06, 2025 lúc 09:23 AM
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
-- Cơ sở dữ liệu: `web3014_php2_asm`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `order_code` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `quantity` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `discount_code` varchar(50) DEFAULT NULL,
  `status` set('gio-hang','cho-xac-nhan','cho-giao-hang','giao-hang-thanh-cong','huy-don') NOT NULL DEFAULT 'gio-hang',
  `user_code` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`order_code`, `date`, `quantity`, `total`, `discount_code`, `status`, `user_code`) VALUES
(1, '2025-02-25 01:06:54', 5, 145000, NULL, 'cho-xac-nhan', 1),
(2, '0000-00-00 00:00:00', 2, 50000, 'FREESHIP', 'huy-don', 2),
(3, '0000-00-00 00:00:00', 1, 25000, NULL, 'giao-hang-thanh-cong', 2),
(4, '2025-02-24 11:15:21', 1, 25000, NULL, 'giao-hang-thanh-cong', 2),
(5, '2025-02-24 11:17:00', 1, 45000, NULL, 'giao-hang-thanh-cong', 2),
(6, '2025-02-24 02:03:54', 3, 85500, 'FREESHIP', 'huy-don', 2),
(7, '2025-02-25 12:49:42', 1, 40500, 'FREESHIP', 'huy-don', 2),
(8, '2025-02-25 01:07:43', 1, 45000, NULL, 'giao-hang-thanh-cong', 2),
(9, '2025-02-27 11:21:11', 4, 120000, NULL, 'huy-don', 2),
(10, '2025-02-27 11:35:30', 5, 145000, NULL, 'giao-hang-thanh-cong', 2),
(11, '2025-02-27 12:52:45', 5, 145000, NULL, 'huy-don', 2),
(12, '2025-09-06 09:18:54', 2, 63000, 'FREESHIP', 'huy-don', 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'Detective Conan', NULL),
(2, 'Doraemon', NULL),
(9, 'Tổng Hợp', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_product` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `discount`
--

CREATE TABLE `discount` (
  `discount_code` varchar(50) NOT NULL,
  `price_reduction` int(11) DEFAULT NULL,
  `down` int(11) DEFAULT NULL,
  `minimize` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `discount`
--

INSERT INTO `discount` (`discount_code`, `price_reduction`, `down`, `minimize`, `quantity`, `start_date`, `end_date`) VALUES
('FREESHIP', NULL, 10, 20000, 100, '2025-02-24 14:42:18', '2025-10-01 14:42:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_detail`
--

CREATE TABLE `order_detail` (
  `code_oder` int(11) NOT NULL,
  `code_product` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_detail`
--

INSERT INTO `order_detail` (`code_oder`, `code_product`, `quantity`, `price`) VALUES
(1, 2, 2, 25000),
(1, 4, 1, 25000),
(1, 5, 1, 25000),
(1, 7, 1, 25000),
(2, 3, 2, 25000),
(3, 3, 1, 25000),
(4, 4, 1, 25000),
(5, 7, 1, 25000),
(6, 3, 3, 25000),
(7, 5, 1, 25000),
(8, 4, 1, 25000),
(9, 3, 1, 25000),
(9, 4, 1, 25000),
(9, 5, 1, 25000),
(9, 6, 1, 25000),
(10, 3, 2, 25000),
(10, 4, 3, 25000),
(11, 4, 2, 25000),
(11, 5, 1, 25000),
(11, 7, 2, 25000),
(12, 3, 1, 25000),
(12, 8, 1, 25000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `price` int(50) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `quantity` int(50) NOT NULL DEFAULT 0,
  `description` varchar(255) NOT NULL,
  `categories_code` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `quantity`, `description`, `categories_code`) VALUES
(1, 'Thám Tử Lừng Danh Conan Tập 87 (Tải Bản 2023)', 250000, '1740328488_102_359d8e4410484914b3ccee5831926b14_master.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(2, 'Thám Tử Lừng Danh Conan Tập 67 (Tải Bản 2023)', 25000, '1740327517_103.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(3, 'Thám Tử Lừng Danh Conan Tập 06 (Tải Bản 2023)', 25000, 'detective-conan-ep-06.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(4, 'Thám Tử Lừng Danh Conan Tập 34 (Tải Bản 2023)', 25000, 'detective-conan-ep-34.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(5, 'Thám Tử Lừng Danh Conan Tập 66 (Tải Bản 2023)', 25000, 'detective-conan-ep-66.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(6, 'Thám Tử Lừng Danh Conan Tập 70 (Tải Bản 2023)', 25000, 'detective-conan-ep-70.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(7, 'Thám Tử Lừng Danh Conan Tập 71 (Tải Bản 2023)', 25000, 'detective-conan-ep-71.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(8, 'Thám Tử Lừng Danh Conan Tập 73 (Tải Bản 2023)', 25000, 'detective-conan-ep-73.jpg', 100, 'một ngày, khi Shinichi tình cờ chứng kiến một vụ giao dịch mờ ám, cậu bị tổ chức tội phạm Áo đen (Black Organization) phát hiện và cho uống một loại thuốc độc. Thay vì chết, Shinichi bị thu nhỏ lại thành một đứa trẻ 7 tuổi. Để che giấu thân phận, cậu phải', 1),
(12, 'Thám Tử Lừng Danh Conan Tập 06 (Tải Bản 2023)', 6454, 'agdfga', 35, 'agsdafg', 9),
(22, 'făgweg', 6456, NULL, 36346, 'sdfbsdf', 9),
(23, 'fasgawtgewdADWQ', 242322332, NULL, 2147483647, 'gảgag', 1),
(30, 'chanh4242', 223, '1740658590_2f48430e-5bdd-4a00-3621-001ba2059580.jpg', 2235, 'gsag', 9);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `rights` set('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('Active','Locked') NOT NULL DEFAULT 'Active',
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `name`, `phone`, `address`, `email`, `rights`, `status`, `password`) VALUES
(1, 'admin', '', '', 'chanh@gmail.com', 'admin', 'Active', '123456'),
(2, 'Chanh', '1007814812', '', 'chanh1@gmail.com', 'user', 'Active', '123456'),
(3, NULL, NULL, NULL, 'chanh12@gmail.com', 'user', 'Active', 'chanh'),
(4, NULL, NULL, NULL, 'chanh123@gmail.com', 'user', 'Active', '123456');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`order_code`),
  ADD KEY `user_code` (`user_code`),
  ADD KEY `discount_code` (`discount_code`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `discount`
--
ALTER TABLE `discount`
  ADD PRIMARY KEY (`discount_code`);

--
-- Chỉ mục cho bảng `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`code_oder`,`code_product`),
  ADD KEY `code_product` (`code_product`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_code` (`categories_code`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `order_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_code`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`discount_code`) REFERENCES `discount` (`discount_code`);

--
-- Các ràng buộc cho bảng `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`code_oder`) REFERENCES `cart` (`order_code`),
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`code_product`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`categories_code`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
