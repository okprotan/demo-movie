-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th8 18, 2025 lúc 11:54 AM
-- Phiên bản máy phục vụ: 5.7.33
-- Phiên bản PHP: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `animehay`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL COMMENT 'ID phim',
  `user_id` int(11) NOT NULL COMMENT 'ID người dùng',
  `parent_id` int(11) DEFAULT NULL COMMENT 'ID bình luận cha (nếu là trả lời)',
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nội dung bình luận',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian bình luận',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  `status` enum('active','deleted','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active' COMMENT 'Trạng thái bình luận'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bình luận phim và trả lời';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `follow_movies`
--

CREATE TABLE `follow_movies` (
  `id` int(11) NOT NULL COMMENT 'ID tự động tăng',
  `user_id` int(11) NOT NULL COMMENT 'ID của người dùng đang theo dõi',
  `movie_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Slug của phim được theo dõi',
  `movie_name` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên phim (để hiển thị nhanh)',
  `movie_poster` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL poster phim (để hiển thị nhanh)',
  `last_episode` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tập cuối cùng đã xem (VD: "Tập 5")',
  `total_episodes` int(11) DEFAULT NULL COMMENT 'Tổng số tập của phim',
  `status` enum('watching','completed','plan_to_watch') COLLATE utf8mb4_unicode_ci DEFAULT 'watching' COMMENT 'Trạng thái theo dõi: đang xem/đã xem xong/dự định xem',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian bắt đầu theo dõi phim',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật cuối cùng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng theo dõi phim của người dùng - lưu trạng thái xem phim';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_xem`
--

CREATE TABLE `lich_su_xem` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID người dùng',
  `movie_id` int(11) NOT NULL COMMENT 'ID phim',
  `episode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên hoặc số tập đã xem',
  `position` int(11) DEFAULT '0' COMMENT 'Vị trí dừng (giây)',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian xem gần nhất'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lịch sử xem phim của người dùng';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL COMMENT 'ID tự động tăng',
  `movie_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Slug duy nhất của phim (dùng để truy cập)',
  `movie_name` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên phim bằng tiếng Việt',
  `origin_name` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tên gốc của phim (tiếng Nhật/Anh)',
  `movie_poster` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL poster/ảnh bìa phim',
  `total_episodes` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tổng số tập (VD: "12 Tập", "?? Tập")',
  `status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Trạng thái phim (VD: "Đang tiến hành", "Hoàn thành")',
  `year` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Năm phát hành (VD: "2025")',
  `content` text COLLATE utf8mb4_unicode_ci COMMENT 'Mô tả nội dung phim',
  `vote_average` decimal(3,1) DEFAULT NULL COMMENT 'Điểm đánh giá trung bình (VD: 8.5)',
  `vote_count` int(11) DEFAULT NULL COMMENT 'Số lượt đánh giá',
  `category` text COLLATE utf8mb4_unicode_ci COMMENT 'Thể loại phim (lưu dạng JSON)',
  `last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật cuối cùng',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo bản ghi đầu tiên'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lưu trữ thông tin chi tiết của các bộ phim';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nap_xu`
--

CREATE TABLE `nap_xu` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID người dùng nạp xu',
  `amount` int(11) NOT NULL COMMENT 'Số xu nạp',
  `method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Phương thức nạp (momo, bank, card, vnpay, ...)',
  `transaction_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mã giao dịch hoặc mã thẻ',
  `status` enum('pending','success','failed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái giao dịch',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ghi chú thêm',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo giao dịch',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lịch sử nạp xu người dùng';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nickname` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Biệt danh người dùng',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Email đăng ký',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mật khẩu đã hash',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Đường dẫn avatar',
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user' COMMENT 'Vai trò: admin hoặc user',
  `coins` int(11) DEFAULT '0' COMMENT 'Số xu/token',
  `exp` int(11) DEFAULT '0' COMMENT 'Điểm kinh nghiệm',
  `vip_expired` timestamp NULL DEFAULT NULL COMMENT 'Thời gian hết hạn VIP',
  `is_vip` tinyint(1) DEFAULT '0' COMMENT 'Có phải VIP không',
  `is_active` tinyint(1) DEFAULT '1' COMMENT 'Tài khoản có hoạt động không',
  `banned` tinyint(1) DEFAULT '0' COMMENT 'Tài khoản có bị cấm không',
  `email_verified` tinyint(1) DEFAULT '0' COMMENT 'Email đã xác thực chưa',
  `email_verify_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Token xác thực email',
  `reset_password_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Token reset mật khẩu',
  `reset_password_expires` timestamp NULL DEFAULT NULL COMMENT 'Thời gian hết hạn token reset',
  `last_login` timestamp NULL DEFAULT NULL COMMENT 'Lần đăng nhập cuối',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng người dùng';

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Chỉ mục cho bảng `follow_movies`
--
ALTER TABLE `follow_movies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_movie_unique` (`user_id`,`movie_slug`) COMMENT 'Mỗi user chỉ theo dõi 1 phim 1 lần',
  ADD UNIQUE KEY `uniq_user_movie` (`user_id`,`movie_slug`),
  ADD KEY `user_id` (`user_id`) COMMENT 'Index để tìm nhanh phim theo dõi của user',
  ADD KEY `movie_slug` (`movie_slug`) COMMENT 'Index để tìm nhanh user theo dõi phim',
  ADD KEY `status` (`status`) COMMENT 'Index để lọc theo trạng thái',
  ADD KEY `created_at` (`created_at`) COMMENT 'Index để sắp xếp theo thời gian theo dõi';

--
-- Chỉ mục cho bảng `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `updated_at` (`updated_at`);

--
-- Chỉ mục cho bảng `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `movie_slug_unique` (`movie_slug`),
  ADD KEY `movie_slug` (`movie_slug`),
  ADD KEY `last_updated` (`last_updated`);

--
-- Chỉ mục cho bảng `nap_xu`
--
ALTER TABLE `nap_xu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`),
  ADD KEY `created_at` (`created_at`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nickname` (`nickname`),
  ADD KEY `role` (`role`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `created_at` (`created_at`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `follow_movies`
--
ALTER TABLE `follow_movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID tự động tăng';

--
-- AUTO_INCREMENT cho bảng `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID tự động tăng';

--
-- AUTO_INCREMENT cho bảng `nap_xu`
--
ALTER TABLE `nap_xu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
