-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 29, 2025 lúc 06:36 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webshop_bitis`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `catalogs`
--

CREATE TABLE `catalogs` (
  `catalog_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `catalogs`
--

INSERT INTO `catalogs` (`catalog_id`, `name`, `description`, `parent_id`, `sort_order`, `created_at`) VALUES
(1, 'Thời trang', 'Danh mục chính', NULL, 0, '2025-10-09 23:30:14'),
(2, 'Giày nam', 'Sản phẩm giày nam', 1, 0, '2025-10-09 23:30:14'),
(3, 'Giày nữ', 'Sản phẩm giày nữ', 1, 0, '2025-10-09 23:30:14'),
(4, 'Khuyến mãi', 'Sản phẩm giảm giá', NULL, 0, '2025-10-09 23:30:14'),
(5, 'Giày trẻ em', 'Sản phẩm giày trẻ em', 1, 0, '2025-10-09 23:30:14'),
(6, 'Phụ kiện', 'Phụ kiện', 1, 0, '2025-10-09 23:30:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`order_id`, `transaction_id`, `product_id`, `quantity`, `price`) VALUES
(5, 4, 2, 1, 580000.00),
(8, 7, 1, 1, 350000.00),
(9, 8, 9, 2, 350000.00),
(10, 8, 20, 3, 420000.00),
(11, 9, 27, 1, 950000.00),
(12, 9, 4, 1, 950000.00),
(13, 9, 6, 1, 950000.00),
(14, 10, 4, 1, 950000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `catalog_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `discount` int(11) DEFAULT 0,
  `image_main` varchar(255) DEFAULT NULL,
  `image_list` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`image_list`)),
  `view_count` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`product_id`, `catalog_id`, `name`, `description`, `price`, `discount`, `image_main`, `image_list`, `view_count`, `created_at`) VALUES
(1, 2, 'Giày Thể Thao Bitis Helio Teen Nam Màu Xanh Lá Cây', 'Chất liệu cotton cao cấp', 350000.00, 350000, 'topten-product-1.jpg', NULL, 0, '2025-10-09 23:30:14'),
(2, 2, 'Giày Thể Thao Bitis Helio Teen Nữ Màu Xám BSB008100NAU', 'Áo đá banh đẹp', 580000.00, 400000, 'topten-product-3.jpg', NULL, 0, '2025-10-09 23:30:14'),
(3, 2, 'Giày Thể Thao Biti\'s Hunter X LiteDash Go For Love 2k25', 'Thiết kế trẻ trung, lịch sự', 420000.00, 50000, 'list-product-11.jpg', NULL, 0, '2025-10-09 23:30:14'),
(4, 2, 'Giày Thể Thao Biti\'s Hunter Phiên Bản Đặc Biệt 2/9', 'Áo đá banh mẫu 104 đẹp', 950000.00, 50000, 'list-product-12.jpg\r\n', NULL, 0, '2025-10-10 00:26:48'),
(5, 2, 'Giày Thể Thao Biti\'s Hunter Tennis Nam Màu Xanh Nhớt', 'Áo đá banh đẹp ', 580000.00, 50000, 'list-product-14.jpg', NULL, 0, '2025-10-10 00:47:37'),
(6, 2, 'Giày Thể Thao Biti\'s Hunter Running Nam Màu Xanh', 'Áo đá banh đẹp', 950000.00, 50000, 'list-product-4.jpg', NULL, 0, '2025-10-10 00:48:10'),
(7, 2, 'Giày Thể Thao Biti\'s Hunter Litebound Nam Màu Đen', 'Áo đá banh đẹp', 350000.00, 50000, 'list-product-5.jpg', NULL, 0, '2025-10-10 00:56:36'),
(8, 2, 'Giày Thể Thao Biti\'s Hunter Core Nam Màu Xanh Dương', 'Áo đá banh đẹp', 420000.00, 50000, 'list-product-6.jpg', NULL, 0, '2025-10-10 00:57:14'),
(9, 3, 'Giày Thể Thao Biti\'s Nữ Màu Đen', 'Áo cầu lông đẹp', 350000.00, 50000, 'topten-product-13.jpg', NULL, 0, '2025-10-10 01:09:48'),
(10, 3, 'Giày Thể Thao Biti\'s Hunter Nữ Màu Trắng', 'Giày Thể Thao Biti\'s Hunter Running Nữ Màu Trắng', 580000.00, 50000, 'topten-product-14.jpg', NULL, 0, '2025-10-10 01:10:47'),
(11, 3, 'Giày Thể Thao Biti\'s Hunter Xanh Dương', 'Giày Thể Thao Biti\'s Hunter Litebound Nữ Màu Xanh Dương', 420000.00, 50000, 'topten-product-9.jpg', NULL, 0, '2025-10-10 01:11:16'),
(12, 3, 'Sandal Biti\'s Nữ Màu Kem', 'Sandal Biti\'s Nữ Màu Kem', 420000.00, 50000, 'topten-product-10.jpg', NULL, 0, '2025-10-10 01:14:51'),
(13, 3, 'Giày Búp Bê Biti\'s Nữ Màu Hồng', 'Giày Búp Bê Biti\'s Nữ Màu Hồng', 350000.00, 50000, 'topten-product-11.jpg', NULL, 0, '2025-10-10 01:15:23'),
(14, 5, 'Giày Thể Thao Biti\'s Stitch Trẻ Em Màu Trắng', 'Giày Thể Thao Biti\'s Stitch Trẻ Em Màu Trắng', 580000.00, 50000, 'list-product-15.jpg', NULL, 0, '2025-10-10 01:15:54'),
(15, 5, 'Giày Biti\'s Spiderman Bé Trai Màu Đen', 'Giày Thể Thao Biti\'s Spiderman Bé Trai Màu Đen', 420000.00, 50000, 'list-product-16.jpg', NULL, 0, '2025-10-10 01:22:13'),
(16, 5, 'Giày Thể Thao Biti\'s Batman Bé Trai Màu Đen', 'Giày Thể Thao Biti\'s Batman Bé Trai Màu Đen', 950000.00, 50000, 'list-product-17.jpg', NULL, 0, '2025-10-10 01:22:53'),
(17, 5, 'Giày Tập Đi Biti\'s Trẻ Em Màu Kem', 'Giày Tập Đi Biti\'s Trẻ Em Màu Kem', 420000.00, 50000, 'list-product-7.jpg', NULL, 0, '2025-10-10 01:27:54'),
(18, 5, 'Sandal Biti\'s Sport Bé Trai Màu Đỏ', 'Sandal Biti\'s Sport Bé Trai Màu Đỏ', 420000.00, 50000, 'list-product-18.jpg', NULL, 0, '2025-10-10 01:27:54'),
(19, 5, 'Sandal Biti\'s Bé Trai Màu Đen\r\n', 'Sandal Biti\'s Bé Trai Màu Đen\r\n', 420000.00, 50000, 'list-product-19.jpg', NULL, 0, '2025-10-10 01:27:54'),
(20, 6, 'Balo Biti\'s Batman Bé Trai Màu Đen', 'Balo Biti\'s Batman Bé Trai Màu Đen', 420000.00, 50000, 'list-accessory-7.jpg', NULL, 0, '2025-10-10 01:27:54'),
(21, 6, 'Balo Biti\'s Trẻ Em Màu Đen', 'Balo Biti\'s Trẻ Em Màu Đen', 950000.00, 50000, 'list-accessory-8.jpg', NULL, 0, '2025-10-10 01:27:54'),
(22, 6, 'Vớ Cổ Cao Biti\'s Helio Teen Màu Đen', 'Vớ Cổ Cao Biti\'s Helio Teen Màu Đen', 950000.00, 50000, 'list-accessory-3.jpg', NULL, 0, '2025-10-10 01:27:54'),
(23, 6, 'Combo 2 Đôi Vớ Lười Biti\'s Màu Trắng', 'Combo 2 Đôi Vớ Lười Biti\'s Màu Trắng', 580000.00, 50000, 'list-accessory-4.jpg', NULL, 0, '2025-10-10 01:27:54'),
(24, 6, 'Combo 2 Đôi Vớ Lười Biti\'s Màu Đen', 'Combo 2 Đôi Vớ Lười Biti\'s Màu Đen', 950000.00, 50000, 'list-accessory-5.jpg', NULL, 0, '2025-10-10 01:27:54'),
(25, 6, 'Combo 2 Đôi Vớ Lười Biti\'s Màu Xám và Đen', 'Combo 2 Đôi Vớ Lười Biti\'s Màu Xám và Đen', 950000.00, 50000, 'list-accessory-6.jpg', NULL, 0, '2025-10-10 01:27:54'),
(26, 3, 'Giày Chạy Bộ Biti\'s Hunter Running Nữ Màu Hồng', 'Giày Chạy Bộ Biti\'s Hunter Running Nữ Màu Hồng', 950000.00, 50000, 'topten-product-12.jpg', NULL, 0, '2025-10-10 01:27:54'),
(27, 3, 'Giày Thể Thao Biti\'s Helio Teen Nữ Màu Đỏ', 'Giày Thể Thao Biti\'s Helio Teen Nữ Màu Đỏ', 950000.00, 50000, 'topten-product-15.jpg', NULL, 0, '2025-10-10 01:27:54'),
(28, 3, 'Giày Thể Thao Biti\'s Helio Teen Nam Nữ Màu Kem', 'Giày Thể Thao Biti\'s Helio Teen Nam Nữ Màu Kem', 950000.00, 50000, 'topten-product-16.jpg', NULL, 0, '2025-10-10 01:27:54'),
(29, 5, 'Giày Thể Thao Biti\'s Bé Gái Màu Xanh Dương Lợt', 'Giày Thể Thao Biti\'s Bé Gái Màu Xanh Dương Lợt', 420000.00, 50000, 'list-product-20.jpg', NULL, 0, '2025-10-10 01:27:54'),
(30, 5, 'Giày Thể Thao Biti\'s Bé Gái Màu Hồng', 'Giày Thể Thao Biti\'s Bé Gái Màu Hồng', 420000.00, 50000, 'list-product-21.jpg', NULL, 0, '2025-10-10 01:27:54'),
(31, 6, 'Túi Đeo Biti\'s Trẻ Em Màu Xanh Dương', 'Túi Đeo Biti\'s Trẻ Em Màu Xanh Dương', 950000.00, 50000, 'list-accessory-9.jpg', NULL, 0, '2025-10-10 01:27:54'),
(32, 6, 'Túi Đeo Biti\'s Trẻ Em Màu Đen', 'Túi Đeo Biti\'s Trẻ Em Màu Đen', 950000.00, 50000, 'list-accessory-10.jpg', NULL, 0, '2025-10-10 01:27:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`review_id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 3, 5, 'Áo rất đẹp, vải mịn, giao hàng nhanh!', '2025-10-09 23:30:14'),
(2, 2, 3, 4, 'Váy đẹp, form chuẩn nhưng hơi dài.', '2025-10-09 23:30:14'),
(3, 37, 3, 5, 'Balo rất đẹp, vải mịn, giao hàng nhanh!', '2025-10-09 23:30:14'),
(4, 3, 1, 5, 'đẹp quá', '2025-10-13 22:20:53'),
(5, 2, 1, 5, 'đẹp quá', '2025-10-14 22:37:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `payment_method` enum('cod','online') DEFAULT 'cod',
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `name`, `phone`, `address`, `note`, `total_amount`, `payment_method`, `status`, `created_at`) VALUES
(4, 1, 'thanh', '0222222', 'c', 'c', 580000.00, 'cod', 'paid', '2025-10-14 23:14:34'),
(7, 11, 'Trần Văn Thuật', '0389802966', '40/19/3A\r\nấp 7 tổ 4', '', 350000.00, 'cod', 'paid', '2025-10-29 23:25:29'),
(8, 11, 'Trần Văn Thuật', '0389802966', '40/19/3A\r\nấp 7 tổ 4', '', 1960000.00, 'cod', 'pending', '2025-10-29 23:26:27'),
(9, 12, 'Mỹ Thị Huỳnh Hoa', '0163484444', '032 Chung cư 199, Lạc Long Quân, Hòa Bình, TP.HCM', '', 2850000.00, 'cod', 'paid', '2025-10-29 23:36:50'),
(10, 11, 'Trần Văn Tester', '0163484444', '40/19/3A', '', 950000.00, 'cod', 'cancelled', '2025-10-30 00:34:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('admin','mod','customer') DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, 'admin', '2025-10-09 23:30:14'),
(3, 'Nguyễn Văn An', 'tester1@gmail.com', '$2y$12$9M1e2EPyypytXfmMDJu1.O6mO9EfreQbyFfqpYPNWoy1FZSVGrqta', NULL, NULL, 'customer', '2025-10-09 23:30:14'),
(11, 'Trần Văn Tester', 'tester2@gmail.com', '$2y$12$gghc3RERsqosWbic2FMIBuYCl7qTtWT0FArMRhlBpljfhaou01eaS', NULL, NULL, 'customer', '2025-10-29 23:15:27'),
(12, 'Mỹ Thị Huỳnh Hoa', 'tester3@gmail.com', '$2y$12$ygm4Va62aJf2hOZxIjDhBOj/RDqmmDibxEfSymrNo.0uAKw98H9tK', NULL, NULL, 'customer', '2025-10-29 23:35:46');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `catalogs`
--
ALTER TABLE `catalogs`
  ADD PRIMARY KEY (`catalog_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `catalog_id` (`catalog_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `catalogs`
--
ALTER TABLE `catalogs`
  MODIFY `catalog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `catalogs`
--
ALTER TABLE `catalogs`
  ADD CONSTRAINT `catalogs_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `catalogs` (`catalog_id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
