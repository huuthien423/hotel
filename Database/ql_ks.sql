-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 31, 2025 lúc 05:55 AM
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
-- Cơ sở dữ liệu: `ql_ks`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin_cred`
--

CREATE TABLE `admin_cred` (
  `sr_no` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `admin_cred`
--

INSERT INTO `admin_cred` (`sr_no`, `admin_name`, `admin_pass`) VALUES
(2, 'admin', '1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `booking_details`
--

CREATE TABLE `booking_details` (
  `sr_no` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `total_pay` int(11) NOT NULL,
  `room_no` varchar(100) DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `address` varchar(150) NOT NULL,
  `room_quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `booking_details`
--

INSERT INTO `booking_details` (`sr_no`, `booking_id`, `room_name`, `price`, `total_pay`, `room_no`, `user_name`, `phonenum`, `address`, `room_quantity`) VALUES
(118, 119, 'Phòng Tiêu Chuẩn', 300000, 300000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(119, 120, 'Phòng Tiêu Chuẩn', 300000, 300000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(120, 121, 'Phòng Thanh Tịnh', 500000, 500000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(121, 122, 'Phòng Thanh Tịnh', 500000, 1000000, NULL, 'ty', '0386546234', 'A2 Vnua', 1),
(122, 123, 'Phòng Cao Cấp', 1000000, 2000000, NULL, 'Quách Phong Thạnh', '0123458489', 'Bình Thạnh, Hồ Chí Minh', 1),
(123, 124, 'Phòng Thanh Tịnh', 500000, 1500000, NULL, 'Quách Phong Thạnh', '0123458489', 'Bình Thạnh, Hồ Chí Minh', 1),
(124, 125, 'Phòng Tiêu Chuẩn', 300000, 300000, NULL, 'Nguyễn Lê Anh Chiến', '0123458489', 'Hồ Chí Minh', 1),
(125, 126, 'Phòng Đơn Tiêu chuẩn', 200000, 600000, NULL, 'Nguyễn Lê Anh Chiến', '0123458489', 'Hồ Chí Minh', 1),
(126, 127, 'Phòng Cao Cấp', 1000000, 1000000, NULL, 'ty', '0386546234', 'A2 Vnua', 1),
(127, 128, 'Phòng Cao Cấp', 1000000, 3000000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(128, 129, 'Phòng Thanh Tịnh', 500000, 1500000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(129, 130, 'Phòng Đơn Cao Cấp', 500000, 500000, NULL, 'TRUYỆN MÀU', '0343798325', 'KTX A2', 1),
(130, 131, 'Phòng Tình Yêu', 1200000, 7200000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(131, 132, 'Phòng Đơn Cao Cấp', 500000, 1000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(132, 133, 'Phòng Đơn Cao Cấp', 500000, 500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(133, 134, 'Phòng Đơn Tiêu chuẩn', 200000, 200000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(134, 135, 'Phòng Đơn Tiêu chuẩn', 200000, 400000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(135, 136, 'Phòng Đơn Tiêu chuẩn', 200000, 400000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(136, 137, 'Phòng Tình Yêu', 1200000, 52800000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(137, 138, 'Phòng Cao Cấp', 1000000, 2000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(138, 139, 'Phòng Cao Cấp', 1000000, 2000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(139, 140, 'Phòng Cao Cấp', 1000000, 3000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 3),
(140, 141, 'Phòng Cao Cấp', 1000000, 48000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(141, 142, 'Phòng Tình Yêu', 1200000, 4800000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(142, 143, 'Phòng Tình Yêu', 1200000, 74400000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(143, 144, 'Phòng Thanh Tịnh', 500000, 500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(144, 145, 'Phòng Thanh Tịnh', 500000, 500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(145, 146, 'Phòng Đơn Cao Cấp', 500000, 9000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(146, 148, 'Phòng Tình Yêu', 1200000, 3600000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(147, 149, 'Phòng Tình Yêu', 1200000, 1200000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(148, 150, 'Phòng Tình Yêu', 1200000, 2400000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(149, 151, 'Phòng Thanh Tịnh', 500000, 1000000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(150, 152, 'Phòng Thanh Tịnh', 500000, 1500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(151, 153, 'Phòng Thanh Tịnh', 500000, 500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(152, 154, 'Phòng Thanh Tịnh', 500000, 2500000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(153, 155, 'Phòng Gia Đình', 1300000, 2600000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1),
(154, 156, 'Phòng Gia Đình', 1300000, 5200000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 2),
(155, 157, 'Phòng Gia Đình', 1300000, 1300000, NULL, 'Nguyễn Nhật Duy Quang', '0793994771', 'Cần thơ\r\nAbc', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `booking_order`
--

CREATE TABLE `booking_order` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `arrival` int(11) NOT NULL DEFAULT 0,
  `refund` int(11) DEFAULT NULL,
  `booking_status` varchar(100) NOT NULL DEFAULT 'Đã Đặt',
  `order_id` varchar(150) NOT NULL,
  `room_quantity` int(11) NOT NULL DEFAULT 1,
  `trans_id` varchar(200) DEFAULT NULL,
  `trans_amt` int(11) NOT NULL,
  `trans_status` varchar(100) NOT NULL DEFAULT 'Đã Đặt',
  `trans_resp_msg` varchar(200) DEFAULT NULL,
  `rate_review` int(11) DEFAULT NULL,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `booking_order`
--

INSERT INTO `booking_order` (`booking_id`, `user_id`, `room_id`, `check_in`, `check_out`, `arrival`, `refund`, `booking_status`, `order_id`, `room_quantity`, `trans_id`, `trans_amt`, `trans_status`, `trans_resp_msg`, `rate_review`, `datentime`) VALUES
(119, 29, 18, '2025-05-19', '2025-05-20', 0, 0, 'Đã Huỷ', 'ORD_293351429', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-19 14:45:33'),
(120, 29, 18, '2025-05-19', '2025-05-20', 0, 0, 'Đã Huỷ', 'ORD_294197960', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-19 14:46:21'),
(121, 29, 22, '2025-05-19', '2025-05-20', 1, NULL, 'Đã Thanh Toán', 'ORD_299835716', 1, NULL, 500000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 14:47:20'),
(122, 30, 22, '2025-05-22', '2025-05-24', 1, NULL, 'Đã Thanh Toán', 'ORD_309051995', 1, NULL, 1000000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 14:49:10'),
(123, 12, 21, '2025-05-19', '2025-05-21', 1, NULL, 'Đã Thanh Toán', 'ORD_123722384', 1, NULL, 2000000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 15:06:43'),
(124, 12, 22, '2025-05-19', '2025-05-22', 1, NULL, 'Đã Thanh Toán', 'ORD_122041163', 1, NULL, 1500000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 15:09:54'),
(125, 13, 18, '2025-05-20', '2025-05-21', 1, NULL, 'Đã Thanh Toán', 'ORD_139806795', 1, NULL, 300000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 15:22:32'),
(126, 13, 19, '2025-05-22', '2025-05-25', 1, NULL, 'Đã Thanh Toán', 'ORD_139228249', 1, NULL, 600000, 'TXN_SUCCESS', NULL, 1, '2025-05-19 15:23:43'),
(127, 30, 21, '2025-05-19', '2025-05-20', 0, 0, 'Đã Huỷ', 'ORD_30425927', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-19 15:36:13'),
(128, 29, 21, '2025-05-19', '2025-05-22', 1, NULL, 'Đã Thanh Toán', 'ORD_295615054', 1, NULL, 3000000, 'TXN_SUCCESS', NULL, NULL, '2025-05-19 15:36:35'),
(129, 29, 22, '2025-05-19', '2025-05-22', 0, 0, 'Đã Huỷ', 'ORD_296608961', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-19 15:49:56'),
(130, 29, 20, '2025-05-19', '2025-05-20', 0, NULL, 'Đã Xác Nhận Đặt Phòng', 'ORD_299491141', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-19 15:52:47'),
(131, 32, 24, '2025-06-20', '2025-06-26', 0, 0, 'Đã Huỷ', 'ORD_322797988', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 09:49:29'),
(132, 32, 20, '2025-07-07', '2025-07-08', 0, NULL, 'Đã Xác Nhận Đặt Phòng', 'ORD_325445872', 2, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 10:31:42'),
(133, 32, 20, '2025-07-07', '2025-07-08', 0, NULL, 'Đã Xác Nhận Đặt Phòng', 'ORD_325993998', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 10:35:02'),
(134, 32, 19, '2025-08-06', '2025-08-07', 0, NULL, 'Chờ Thanh Toán', 'ORD_32762757', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 10:44:22'),
(135, 32, 19, '2025-09-01', '2025-09-02', 0, NULL, 'Chờ Thanh Toán', 'ORD_321978352', 2, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 10:46:08'),
(136, 32, 19, '2025-09-02', '2025-09-03', 0, NULL, 'Đã Thanh Toán', 'ORD_327985887', 2, '4500459321', 400000, 'Success', 'Thanh toán thành công qua MOMO', NULL, '2025-05-29 10:46:39'),
(137, 32, 24, '2025-10-07', '2025-10-29', 0, NULL, 'Chờ Thanh Toán', 'ORD_323800406', 2, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 10:57:37'),
(138, 32, 21, '2025-06-04', '2025-06-05', 0, NULL, 'Chờ Thanh Toán', 'ORD_32562854', 2, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 14:33:14'),
(139, 32, 21, '2025-06-04', '2025-06-05', 0, 0, 'Đã Huỷ', 'ORD_329159958', 2, '14987568', 2000000, 'Success', 'Thanh toán thành công qua VNPAY', NULL, '2025-05-29 14:33:14'),
(140, 32, 21, '2025-06-04', '2025-06-05', 0, NULL, 'Đã Thanh Toán', 'ORD_32720344', 3, '4500480765', 3000000, 'Success', 'Thanh toán thành công qua MOMO', NULL, '2025-05-29 14:37:48'),
(141, 32, 21, '2025-06-06', '2025-07-24', 0, NULL, 'Đã Thanh Toán', 'ORD_326389389', 1, '14987596', 48000000, 'Success', 'Thanh toán thành công qua VNPAY', NULL, '2025-05-29 14:40:01'),
(142, 32, 24, '2025-05-31', '2025-06-02', 0, NULL, 'Đã Thanh Toán', 'ORD_321034873', 2, '14987641', 4800000, 'Success', 'Thanh toán thành công qua VNPAY', NULL, '2025-05-29 14:54:08'),
(143, 32, 24, '2025-05-31', '2025-07-01', 0, NULL, 'Đã Thanh Toán', 'ORD_324494934', 2, '14987695', 74400000, 'Success', 'Thanh toán thành công qua VNPAY', NULL, '2025-05-29 15:09:48'),
(144, 32, 22, '2025-06-28', '2025-06-29', 0, NULL, 'Đã Thanh Toán', 'ORD_329424678', 1, '14987798', 500000, 'Success', 'Thanh toán thành công qua VNPAY', NULL, '2025-05-29 15:41:06'),
(145, 32, 22, '2025-06-28', '2025-06-29', 0, NULL, 'Chờ Thanh Toán', 'ORD_329625254', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-29 15:49:24'),
(146, 32, 20, '2025-05-30', '2025-06-08', 1, NULL, 'Đã Thanh Toán', 'ORD_3279356', 1, '4500601152', 9000000, 'TXN_SUCCESS', NULL, NULL, '2025-05-29 23:40:55'),
(147, 32, 24, '2025-06-01', '2025-06-03', 0, NULL, 'Chờ Thanh Toán', 'ORD_3255385', 1, NULL, 2400000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-29 23:50:12'),
(148, 32, 24, '2025-06-01', '2025-06-04', 0, NULL, 'Chờ Thanh Toán', 'ORD_3232831', 1, NULL, 3600000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-29 23:51:05'),
(149, 32, 24, '2025-06-03', '2025-06-04', 0, NULL, 'Chờ Thanh Toán', 'ORD_3259362', 1, NULL, 1200000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-29 23:51:33'),
(150, 32, 24, '2025-06-03', '2025-06-05', 0, NULL, 'Chờ Thanh Toán', 'ORD_3217261', 1, NULL, 2400000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-29 23:53:25'),
(151, 32, 22, '2025-05-31', '2025-06-02', 0, NULL, 'Chờ Thanh Toán', 'ORD_3212706', 1, NULL, 1000000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-30 13:27:41'),
(152, 32, 22, '2025-05-31', '2025-06-03', 0, NULL, 'Chờ Thanh Toán', 'ORD_3251143', 1, NULL, 1500000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-30 13:27:53'),
(153, 32, 22, '2025-06-01', '2025-06-02', 0, NULL, 'Chờ Thanh Toán', 'ORD_3255561', 1, NULL, 500000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-30 13:36:57'),
(154, 32, 22, '2025-06-01', '2025-06-02', 0, NULL, 'Chờ Thanh Toán', 'ORD_3295892', 1, NULL, 2500000, 'Chờ Thanh Toán', NULL, NULL, '2025-05-30 13:43:35'),
(155, 32, 23, '2025-05-31', '2025-06-02', 1, NULL, 'Đã Thanh Toán', 'ORD_32_76920', 1, '4501095499', 2600000, 'TXN_SUCCESS', NULL, NULL, '2025-05-30 22:07:42'),
(156, 32, 23, '2025-05-31', '2025-06-02', 0, NULL, 'Chờ Xác Nhận', 'ORD_32_45629', 2, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-30 22:37:08'),
(157, 32, 23, '2025-06-03', '2025-06-04', 0, NULL, 'Chờ Xác Nhận', 'ORD_32_92271', 1, NULL, 0, 'Đã Đặt', NULL, NULL, '2025-05-31 10:53:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carousel`
--

CREATE TABLE `carousel` (
  `sr_no` int(11) NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `carousel`
--

INSERT INTO `carousel` (`sr_no`, `image`) VALUES
(26, 'IMG_36425.png'),
(27, 'IMG_61062.png'),
(28, 'IMG_45166.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_details`
--

CREATE TABLE `contact_details` (
  `sr_no` int(11) NOT NULL,
  `address` varchar(50) NOT NULL,
  `gmap` varchar(100) NOT NULL,
  `pn1` bigint(20) NOT NULL,
  `pn2` bigint(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fb` varchar(100) NOT NULL,
  `insta` varchar(100) NOT NULL,
  `tw` varchar(100) NOT NULL,
  `iframe` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `contact_details`
--

INSERT INTO `contact_details` (`sr_no`, `address`, `gmap`, `pn1`, `pn2`, `email`, `fb`, `insta`, `tw`, `iframe`) VALUES
(1, 'A2 HVNN VN', 'https://maps.app.goo.gl/DvJs8aLykToATBsy5', 386546234, 84963488207, 'huuthien423@gmail.com', 'https://www.facebook.com/', 'https://www.instagram.com/', 'https://x.com/', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.690169444583!2d105.9291893753113!3d21.00505328063831!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135a94c1f882977:0x6d016e6656923f46!2zSOG7jWMgdmnhu4duIE7DtG5nIE5naGnhu4dwIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1746928461986!5m2!1svi!2s');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `facilities`
--

INSERT INTO `facilities` (`id`, `icon`, `name`, `description`) VALUES
(23, 'IMG_22490.svg', 'Wi-Fi Tốc Độ Cao Miễn Phí', 'Luôn kết nối với Wi-Fi tốc độ cao miễn phí! Lướt web siêu nhanh, xem phim mượt mà, và dễ dàng liên lạc với mọi người. Internet ổn định, phủ sóng khắp khách sạn, cho trải nghiệm trực tuyến tuyệt vời.'),
(25, 'IMG_37162.svg', 'Dịch Vụ 24/7', 'Đội ngũ nhân viên tận tâm của chúng tôi luôn sẵn sàng hỗ trợ quý khách mọi lúc, mọi nơi. Bất kể yêu cầu gì, chúng tôi cam kết mang đến dịch vụ nhanh chóng và chu đáo 24 giờ mỗi ngày.'),
(26, 'IMG_25168.svg', 'Phòng Chống Cháy Nổ', 'An toàn của quý khách là ưu tiên hàng đầu. Khách sạn trang bị hệ thống phòng cháy chữa cháy hiện đại, đảm bảo môi trường lưu trú an toàn và yên tâm tuyệt đối cho mọi khách hàng.'),
(27, 'IMG_14067.svg', 'Nhà Hàng', 'Thưởng thức ẩm thực đặc sắc tại nhà hàng sang trọng của khách sạn. Thực đơn đa dạng từ các món địa phương tinh tế đến hương vị quốc tế hấp dẫn, cùng không gian ấm cúng và phục vụ tận tâm.'),
(28, 'IMG_91812.svg', 'Hồ Bơi', 'Tận hưởng làn nước trong xanh và thư giãn tuyệt đối tại hồ bơi ngoài trời thoáng đãng. Đây là nơi lý tưởng để bạn giải nhiệt, bơi lội và tận hưởng những khoảnh khắc yên bình dưới ánh nắng.'),
(29, 'IMG_47157.svg', 'Spa', 'Đánh thức các giác quan và tái tạo năng lượng tại spa chuyên nghiệp của khách sạn. Với các liệu pháp thư giãn và chăm sóc toàn diện, bạn sẽ cảm thấy thư thái và khỏe khoắn hơn bao giờ hết.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `features`
--

INSERT INTO `features` (`id`, `name`) VALUES
(22, 'Giường Đôi'),
(23, 'Giường Đơn'),
(24, 'Ban Công'),
(25, 'Phòng Tắm Hiện Đại'),
(26, 'Điều Hòa Không Khí'),
(27, 'TV'),
(29, 'Tủ lạnh'),
(30, 'Máy Giặt'),
(31, 'Tầm Nhìn Hướng Biển'),
(32, 'Tầm Nhìn Hướng Thành Phố');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `rating_review`
--

CREATE TABLE `rating_review` (
  `sr_no` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` varchar(200) NOT NULL,
  `seen` int(11) NOT NULL DEFAULT 0,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `rating_review`
--

INSERT INTO `rating_review` (`sr_no`, `booking_id`, `room_id`, `user_id`, `rating`, `review`, `seen`, `datentime`) VALUES
(21, 121, 22, 29, 5, 'Không gian phòng rộng rãi, thoáng đãng với đầy đủ tiện nghi cao cấp. Tôi đặc biệt ấn tượng với hệ thống điều khiển thông minh và phòng tắm được trang bị hiện đại. Mọi thứ đều vượt xa mong đợi.', 0, '2025-05-19 14:55:05'),
(22, 123, 21, 12, 5, 'Căn phòng thực sự đẳng cấp! Thiết kế sang trọng, trang thiết bị hiện đại đến từng chi tiết nhỏ nhất. Giường nệm êm ái như đang nằm trên mây, tầm nhìn từ cửa sổ tuyệt đẹp.', 0, '2025-05-19 15:25:27'),
(23, 124, 22, 12, 5, 'Phòng ở thoải mái và tiện nghi. Thiết kế tuy không quá cầu kỳ nhưng vẫn rất trang nhã và hiện đại. Một lựa chọn tuyệt vời cho kỳ nghỉ.&quot;', 0, '2025-05-19 15:26:01'),
(24, 126, 19, 13, 4, 'Phòng có thiết kế hiện đại và thoải mái. Tuy nhiên, âm thanh từ hành lang có thể nghe rõ. Tổng thể vẫn là một trải nghiệm tốt.', 0, '2025-05-19 15:27:30'),
(25, 125, 18, 13, 5, 'Căn phòng rất đẹp và sạch sẽ, nhưng tôi mong muốn có thêm một số đồ dùng miễn phí.', 0, '2025-05-19 15:28:11'),
(26, 122, 22, 30, 5, 'Phòng được trang bị đầy đủ tiện nghi hiện đại. Tôi rất thích thiết kế và không gian thư giãn. Rất đáng giá!', 0, '2025-05-19 15:33:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `area` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `adult` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `description` varchar(350) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `removed` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `area`, `price`, `quantity`, `adult`, `children`, `description`, `status`, `removed`) VALUES
(18, 'Phòng Tiêu Chuẩn', 30, 300000, 5, 2, 1, 'Phòng 25 m² , đây là loại phòng cơ bản nhất, thường có diện tích nhỏ gọn, đầy đủ tiện nghi cần thiết. Phù hợp cho khách du lịch cá nhân hoặc cặp đôi muốn tiết kiệm chi phí.', 1, 0),
(19, 'Phòng Đơn Tiêu chuẩn', 25, 200000, 5, 1, 1, 'Diện tích: 25 m².\r\nGiường: 1 giường đơn.\r\nTiện nghi: điều hòa, TV LED 40” có truyền hình cáp, bàn làm việc nhỏ, tủ quần áo, tủ lạnh mini, ấm đun nước siêu tốc.\r\nPhòng tắm: vòi sen, bộ khăn tắm cao cấp, đồ dùng vệ sinh cá nhân miễn phí.\r\nTiện nghi cơ bản, thoải mái, phù hợp cho khách du lịch một mình.', 1, 0),
(20, 'Phòng Đơn Cao Cấp', 25, 500000, 5, 2, 1, 'Diện tích: 30 m².\r\nGiường: king-size .\r\nTiện nghi: minibar, két sắt điện tử, ghế thư giãn, bàn làm việc rộng, cổng HDMI kết nối laptop, điện thoại bàn, Wi‑Fi tốc độ cao, máy pha café capsule miễn phí.\r\nPhòng tắm: vòi sen hoa sen, bồn rửa đôi, đồ vệ sinh Bath &amp;amp;amp; Body Works.\r\nPhòng cao cấp được trang trí thanh lịch và sang trọng.', 1, 0),
(21, 'Phòng Cao Cấp', 30, 1000000, 5, 2, 2, 'Diện tích: 35 m².\r\nGiường: king-size.\r\nTiện nghi: sofa đôi, bàn trà, điện thoại quốc tế, dịch vụ phòng 24/7, minibar đầy đủ, máy sấy tóc công suất cao, áo choàng tắm &amp;amp;amp;amp;amp; dép đi trong phòng cao cấp.\r\nPhòng tắm: bồn tắm nằm,, vòi sen , cửa kính cường lực, bộ dụng cụ chăm sóc da cao cấp.\r\nThiết kế trang nhã, nội thất cao cấp.', 1, 0),
(22, 'Phòng Thanh Tịnh', 30, 500000, 5, 1, 1, 'Căn phòng được thiết kế để mang lại cảm giác bình yên và thư thái. Màu sắc nhẹ nhàng, không gian thoáng đãng, có thể có cây xanh trang trí. Tập trung vào sự yên tĩnh và riêng tư. Cách âm tốt, tạo không gian nghỉ ngơi lý tưởng.', 1, 0),
(23, 'Phòng Gia Đình', 30, 1300000, 3, 2, 2, 'Hai giường lớn, không gian rộng rãi, màu sắc ấm, phù hợp gia đình nhỏ nghỉ dưỡng cuối tuần. Căn phòng rộng rãi phù hợp cho gia đình hoặc nhóm bạn. Có khu vực sinh hoạt chung.', 1, 0),
(24, 'Phòng Tình Yêu', 30, 1200000, 2, 2, 1, 'Không gian lãng mạn, giường đôi lớn, ánh đèn dịu, trang trí nhẹ nhàng, lý tưởng cho các cặp đôi. Trang trí tinh tế, tạo không gian riêng tư và ngọt ngào cho các cặp đôi.', 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room_availability`
--

CREATE TABLE `room_availability` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `booked_quantity` int(11) NOT NULL DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room_availability`
--

INSERT INTO `room_availability` (`id`, `room_id`, `date`, `booked_quantity`, `last_updated`) VALUES
(1, 23, '2025-05-31', 2, '2025-05-30 15:37:08'),
(2, 23, '2025-06-01', 2, '2025-05-30 15:37:08'),
(3, 23, '2025-06-03', 1, '2025-05-31 03:53:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room_facilities`
--

CREATE TABLE `room_facilities` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `facilities_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room_facilities`
--

INSERT INTO `room_facilities` (`sr_no`, `room_id`, `facilities_id`) VALUES
(178, 20, 23),
(179, 20, 25),
(180, 20, 26),
(181, 20, 27),
(182, 20, 29),
(203, 21, 23),
(204, 21, 25),
(205, 21, 26),
(206, 21, 28),
(207, 21, 29),
(208, 18, 23),
(209, 18, 25),
(210, 18, 26),
(211, 18, 29),
(212, 19, 23),
(213, 19, 25),
(214, 19, 26),
(229, 24, 23),
(230, 24, 25),
(231, 24, 26),
(232, 24, 28),
(233, 24, 29),
(238, 23, 23),
(239, 23, 25),
(240, 23, 26),
(241, 23, 28),
(242, 22, 23),
(243, 22, 25),
(244, 22, 26),
(245, 22, 27),
(246, 22, 28);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room_features`
--

CREATE TABLE `room_features` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `features_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room_features`
--

INSERT INTO `room_features` (`sr_no`, `room_id`, `features_id`) VALUES
(184, 20, 23),
(185, 20, 24),
(186, 20, 25),
(187, 20, 26),
(188, 20, 27),
(189, 20, 29),
(190, 20, 30),
(216, 21, 24),
(217, 21, 25),
(218, 21, 26),
(219, 21, 31),
(220, 18, 23),
(221, 18, 26),
(222, 18, 27),
(223, 18, 29),
(224, 18, 32),
(225, 19, 23),
(226, 19, 24),
(227, 19, 26),
(228, 19, 27),
(229, 19, 31),
(242, 24, 22),
(243, 24, 24),
(244, 24, 26),
(245, 24, 31),
(250, 23, 22),
(251, 23, 24),
(252, 23, 25),
(253, 23, 26),
(254, 22, 23),
(255, 22, 25),
(256, 22, 26),
(257, 22, 31);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room_images`
--

CREATE TABLE `room_images` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `image` varchar(150) NOT NULL,
  `thumb` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room_images`
--

INSERT INTO `room_images` (`sr_no`, `room_id`, `image`, `thumb`) VALUES
(47, 18, 'IMG_88861.jpg', 1),
(48, 18, 'IMG_17918.jpg', 0),
(49, 18, 'IMG_49236.jpg', 0),
(50, 19, 'IMG_37239.jpg', 0),
(51, 19, 'IMG_37075.jpg', 1),
(52, 20, 'IMG_78650.jpg', 1),
(53, 20, 'IMG_85800.jpg', 0),
(54, 20, 'IMG_48989.jpg', 0),
(55, 21, 'IMG_23238.jpg', 1),
(56, 21, 'IMG_47688.png', 0),
(57, 22, 'IMG_64866.jpg', 1),
(58, 23, 'IMG_42171.jpg', 1),
(59, 24, 'IMG_92452.png', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `settings`
--

CREATE TABLE `settings` (
  `sr_no` int(11) NOT NULL,
  `site_title` varchar(50) NOT NULL,
  `site_about` varchar(250) NOT NULL,
  `shutdown` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `settings`
--

INSERT INTO `settings` (`sr_no`, `site_title`, `site_about`, `shutdown`) VALUES
(1, 'TH Hotel', 'Chào mừng đến với TH Hotel ! Nơi bạn có thể tận hưởng không gian nghỉ ngơi thư giãn và thoải mái như ở nhà. Với các phòng nghỉ được trang bị hiện đại, thiết kế ấm cúng cùng đội ngũ nhân viên tận tâm.', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `team_details`
--

CREATE TABLE `team_details` (
  `sr_no` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `picture` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `team_details`
--

INSERT INTO `team_details` (`sr_no`, `name`, `picture`) VALUES
(14, 'Huỳnh Ân', 'IMG_33971.jpg'),
(15, 'Phong Thạnh', 'IMG_38231.jpg'),
(17, 'Tuấn Ninh', 'IMG_30196.jpg'),
(27, 'Xuân Hạ', 'IMG_57351.png'),
(29, 'Thu Đông', 'IMG_20229.png');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_cred`
--

CREATE TABLE `user_cred` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(120) NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `pincode` int(11) NOT NULL,
  `dob` date NOT NULL,
  `profile` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `is_verified` int(11) NOT NULL DEFAULT 0,
  `token` varchar(200) DEFAULT NULL,
  `t_expire` date DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_cred`
--

INSERT INTO `user_cred` (`id`, `name`, `email`, `address`, `phonenum`, `pincode`, `dob`, `profile`, `password`, `is_verified`, `token`, `t_expire`, `status`, `datentime`) VALUES
(12, 'Quách Phong Thạnh', 'phongthanh1902@gmail.com', 'Bình Thạnh, Hồ Chí Minh', '0123458489', 10, '2003-02-19', 'IMG_54662.jpg', '$2y$10$MrBdZTgFFwwIWR9q7al8SeMkGhu3/PF7hOWvgTiXP1VXOvLXcTB7S', 1, NULL, NULL, 1, '2025-03-04 14:03:29'),
(13, 'Nguyễn Lê Anh Chiến', 'chiennguyen@gmail.com', 'Hồ Chí Minh', '0123458489', 10, '2005-01-13', 'IMG_92526.jpg', '$2y$10$nsmZHkeyYqjYrbMHnqrCAOIcmNxMOiY2IOGVz7ZIUbK7vAXO1ZFWm', 1, NULL, NULL, 1, '2025-03-06 20:44:32'),
(29, 'TRUYỆN MÀU', 'huuthien423@gmail.com', 'KTX A2', '0343798325', 123, '2025-05-17', 'IMG_50035.jpg', '$2y$10$2rSuKSWGTOrTxUx4C/anx.XKlZ8YqN4/30.3xcuQlxZRn12BkQZDW', 1, 'c4099347bdafe202fdc1672b81e2dc8a', '2025-05-19', 1, '2025-05-17 17:01:29'),
(30, 'ty', 'zinbaos234@gmail.com', 'A2 Vnua', '0386546234', 34, '2003-04-23', 'IMG_65015.jpg', '$2y$10$gRcGTMvQ04X8mmRU1giXoOZ1leIxJqOa6JYqp6C6T4iLIhU0JrVja', 1, '5c146ab1af922231c2d9fec02c1a9b9a', NULL, 1, '2025-05-19 10:32:48'),
(32, 'Nguyễn Nhật Duy Quang', 'duyquang2709pp@gmail.com', 'Cần thơ\r\nAbc', '0793994771', 65, '2000-10-24', 'IMG_80197.jpg', '$2y$10$95m9TS.NKkQSarHLj32nDuKePYd4kmLsXbQjMN4Pem.vzp9wSaiPi', 1, '0d87b220feb5c80d2065c14873ad7900', NULL, 1, '2025-05-29 09:47:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_queries`
--

CREATE TABLE `user_queries` (
  `sr_no` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` varchar(500) NOT NULL,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_queries`
--

INSERT INTO `user_queries` (`sr_no`, `name`, `email`, `subject`, `message`, `datentime`, `seen`) VALUES
(18, 'TRUYỆN MÀU', 'huuthien423@gmail.com', 'Đánh giá về chất lượng', 'Tôi đặc biệt ấn tượng với sự sạch sẽ của phòng và các khu vực chung. Mọi thứ dường như được bảo trì tốt và tạo cảm giác thoải mái', '2025-05-19 14:34:25', 0),
(19, 'Nguyễn Hữu Thiện', 'zinbaos234@gmail.com', 'Nhận xét về chất lượng giấc ngủ', 'Giường nệm thoải mái, êm ái giúp tôi có giấc ngủ ngon.', '2025-05-19 14:39:13', 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admin_cred`
--
ALTER TABLE `admin_cred`
  ADD PRIMARY KEY (`sr_no`);

--
-- Chỉ mục cho bảng `booking_details`
--
ALTER TABLE `booking_details`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Chỉ mục cho bảng `booking_order`
--
ALTER TABLE `booking_order`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Chỉ mục cho bảng `carousel`
--
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`sr_no`);

--
-- Chỉ mục cho bảng `contact_details`
--
ALTER TABLE `contact_details`
  ADD PRIMARY KEY (`sr_no`);

--
-- Chỉ mục cho bảng `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `rating_review`
--
ALTER TABLE `rating_review`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `room_availability`
--
ALTER TABLE `room_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_date` (`room_id`,`date`);

--
-- Chỉ mục cho bảng `room_facilities`
--
ALTER TABLE `room_facilities`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `facilities id` (`facilities_id`),
  ADD KEY `room id` (`room_id`);

--
-- Chỉ mục cho bảng `room_features`
--
ALTER TABLE `room_features`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `features id` (`features_id`),
  ADD KEY `rm id` (`room_id`);

--
-- Chỉ mục cho bảng `room_images`
--
ALTER TABLE `room_images`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `room_id` (`room_id`);

--
-- Chỉ mục cho bảng `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`sr_no`);

--
-- Chỉ mục cho bảng `team_details`
--
ALTER TABLE `team_details`
  ADD PRIMARY KEY (`sr_no`);

--
-- Chỉ mục cho bảng `user_cred`
--
ALTER TABLE `user_cred`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `user_queries`
--
ALTER TABLE `user_queries`
  ADD PRIMARY KEY (`sr_no`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `admin_cred`
--
ALTER TABLE `admin_cred`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `booking_details`
--
ALTER TABLE `booking_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT cho bảng `booking_order`
--
ALTER TABLE `booking_order`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT cho bảng `carousel`
--
ALTER TABLE `carousel`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT cho bảng `contact_details`
--
ALTER TABLE `contact_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `rating_review`
--
ALTER TABLE `rating_review`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `room_availability`
--
ALTER TABLE `room_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `room_facilities`
--
ALTER TABLE `room_facilities`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247;

--
-- AUTO_INCREMENT cho bảng `room_features`
--
ALTER TABLE `room_features`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=258;

--
-- AUTO_INCREMENT cho bảng `room_images`
--
ALTER TABLE `room_images`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT cho bảng `settings`
--
ALTER TABLE `settings`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `team_details`
--
ALTER TABLE `team_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `user_cred`
--
ALTER TABLE `user_cred`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `user_queries`
--
ALTER TABLE `user_queries`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `booking_details`
--
ALTER TABLE `booking_details`
  ADD CONSTRAINT `booking_details_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_order` (`booking_id`);

--
-- Các ràng buộc cho bảng `booking_order`
--
ALTER TABLE `booking_order`
  ADD CONSTRAINT `booking_order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_cred` (`id`),
  ADD CONSTRAINT `booking_order_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Các ràng buộc cho bảng `rating_review`
--
ALTER TABLE `rating_review`
  ADD CONSTRAINT `rating_review_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_order` (`booking_id`),
  ADD CONSTRAINT `rating_review_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `rating_review_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `user_cred` (`id`);

--
-- Các ràng buộc cho bảng `room_facilities`
--
ALTER TABLE `room_facilities`
  ADD CONSTRAINT `facilities id` FOREIGN KEY (`facilities_id`) REFERENCES `facilities` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `room id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION;

--
-- Các ràng buộc cho bảng `room_features`
--
ALTER TABLE `room_features`
  ADD CONSTRAINT `features id` FOREIGN KEY (`features_id`) REFERENCES `features` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `rm id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION;

--
-- Các ràng buộc cho bảng `room_images`
--
ALTER TABLE `room_images`
  ADD CONSTRAINT `room_images_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
