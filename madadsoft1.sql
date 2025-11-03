-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 14 سبتمبر 2025 الساعة 19:38
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `madadsoft1`
--

-- --------------------------------------------------------

--
-- بنية الجدول `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(191) DEFAULT 'account',
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `username` varchar(191) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `loginBy` varchar(191) DEFAULT 'email',
  `address` text DEFAULT NULL,
  `lang` varchar(10) DEFAULT NULL,
  `password` varchar(191) DEFAULT NULL,
  `otp_code` varchar(191) DEFAULT NULL,
  `otp_activated_at` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `agent` longtext DEFAULT NULL,
  `host` varchar(191) DEFAULT NULL,
  `is_login` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_notification_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `accounts`
--

INSERT INTO `accounts` (`id`, `type`, `parent_id`, `name`, `username`, `email`, `phone`, `loginBy`, `address`, `lang`, `password`, `otp_code`, `otp_activated_at`, `last_login`, `agent`, `host`, `is_login`, `is_active`, `is_notification_active`, `deleted_at`, `created_at`, `updated_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `entity_id`) VALUES
(1, 'admin', NULL, 'احمد عادل علي محسن الشرعبي', '777277125', 'ahmed@gmail.com', '777277125', 'email', NULL, NULL, '$2y$12$HRUpmm43pXlcC52ohr/1fexe3u0FbrOR9kDFQJ5zOWX2BdK8Hls8W', NULL, '2025-09-07 17:13:59', '2025-09-07 17:13:59', NULL, NULL, 1, 1, 1, NULL, '2025-09-07 14:13:06', '2025-09-13 19:11:34', 'GAhKEf9DAmg09Xh87DuNGzP7EMgvpDGkugzhrlqCtztkaoFOhsLfhQyUtET0', 3, NULL, NULL),
(2, 'admin', NULL, 'احمد عادل علي الشرعبي ', '777772777', NULL, '777772777', 'email', NULL, NULL, '$2y$12$1soQRk3jN0RystZUhyiDhO8dmv3jpybZk/Y1IOzeA4KU3i/Rs9YdO', NULL, '2025-09-07 19:22:54', '2025-09-07 19:22:54', NULL, NULL, 1, 1, 1, NULL, '2025-09-07 16:22:28', '2025-09-07 16:36:17', NULL, 7, NULL, NULL),
(3, 'admin', NULL, 'بدر الدين على الكوع', '777555049', NULL, '777555049', 'email', NULL, NULL, '$2y$12$2ldw6HKhPx3Xi5WeaAqo1Ov39Yw09azNLOWuc7y/bMXWsG1ajmiTy', NULL, '2025-09-07 22:54:45', '2025-09-07 22:54:45', NULL, NULL, 1, 1, 1, NULL, '2025-09-07 19:54:22', '2025-09-07 19:54:53', NULL, 8, NULL, NULL),
(6, 'admin', NULL, 'عاطف تاج الدين  ', '777277100', NULL, '777277100', 'email', NULL, NULL, '$2y$12$JOrSLO4V2sP/94iiBGrO/ukmw9sz3/6RxhmRFUX/TEDY8pdjCuNfa', NULL, '2025-09-08 12:22:05', '2025-09-08 12:22:05', NULL, NULL, 1, 1, 1, NULL, '2025-09-08 09:19:01', '2025-09-08 09:22:05', NULL, 11, NULL, NULL),
(10, 'account', NULL, 'احمد الشرعبي', '777775222', NULL, '777775222', 'email', NULL, NULL, '$2y$12$jl2fsg47FSpNAsdm/d3sLu6I2qQ7O33y93Ziw9lWSCwKvWry0/fUS', NULL, '2025-09-08 13:39:04', '2025-09-08 13:39:04', NULL, NULL, 1, 1, 1, NULL, '2025-09-08 10:36:03', '2025-09-08 10:48:23', NULL, 12, NULL, NULL),
(11, 'admin', NULL, 'الشرعبي الشرعبي الشرعبي ', '777776600', NULL, '777776600', 'email', NULL, NULL, '$2y$12$cfBgByFoMtaxpOdeiXBa7uPr6SkdDZ7lHa2m2nRmVD/d7OFjRugxq', NULL, '2025-09-08 20:05:48', '2025-09-08 20:05:48', NULL, NULL, 1, 1, 1, NULL, '2025-09-08 17:04:40', '2025-09-08 17:05:57', NULL, 13, NULL, NULL),
(12, 'admin', NULL, 'بدر الدين الحوثي ', '777720005', NULL, '777720005', 'email', NULL, NULL, '$2y$12$CMHu7I5/fAW9VOIpRpKaKerBUSfIrE2yKzOe7QI2JGdqbPZT7iuNS', NULL, '2025-09-09 01:27:24', '2025-09-09 01:27:24', NULL, NULL, 1, 1, 1, NULL, '2025-09-08 22:26:50', '2025-09-08 22:27:34', NULL, 14, NULL, NULL),
(13, 'admin', NULL, 'بدرالدين امين حسن عبدالله النعماني', '775550494', 'doraktarkashd@gmail.com', '775550494', 'email', NULL, NULL, '$2y$12$NEf2cPMvgiHoddL1mSUTfORWHalyZ.3TOvPl917Wxz7074gbHb7Wu', NULL, '2025-09-09 13:38:55', '2025-09-09 13:38:55', NULL, NULL, 1, 1, 1, NULL, '2025-09-09 10:38:06', '2025-09-10 12:26:37', NULL, 15, NULL, NULL),
(14, 'admin', NULL, 'حسان علي الشهاري ', '770718385', NULL, '770718385', 'email', NULL, NULL, '$2y$12$7UHRM1RQ4p0RCUePMJAXxeGml05e8QaSbfrtJ28BQo0C0w1XtCfEq', NULL, '2025-09-09 17:26:49', '2025-09-09 17:26:49', NULL, NULL, 1, 1, 1, NULL, '2025-09-09 14:26:00', '2025-09-11 21:11:25', NULL, 19, NULL, NULL),
(15, 'admin', NULL, 'نور الدين', '770169661', NULL, '770169661', 'email', NULL, NULL, '$2y$12$Z1d6Y3N9d8pSXPSLW9JRiu5JoVLIsZhO5B6PorufDbQNEXZTRsz3O', NULL, '2025-09-10 16:53:00', '2025-09-10 16:53:00', NULL, NULL, 1, 1, 1, NULL, '2025-09-10 13:52:26', '2025-09-13 12:12:36', NULL, 17, NULL, NULL),
(16, 'admin', NULL, 'عاطف تاج', '770906463', NULL, '770906463', 'email', NULL, NULL, '$2y$12$/U6jFYaJwtcfn2Ku5B4mtec.xSS9Ha08hzZPvcUKXKvvf0/L8JWjK', '274314', NULL, '2025-09-11 18:08:58', NULL, NULL, 1, 1, 1, NULL, '2025-09-11 15:08:37', '2025-09-11 18:38:02', NULL, 18, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `aden_net`
--

CREATE TABLE `aden_net` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `data_gb` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `aden_net`
--

INSERT INTO `aden_net` (`id`, `name`, `data_gb`, `price`, `created_at`, `updated_at`) VALUES
(1, 'باقة 20 جيجا بسعر', 20, 3000, NULL, NULL),
(2, 'باقة 40 جيجا بسعر', 40, 6000, NULL, NULL),
(3, 'باقة 60 جيجا بسعر', 60, 9000, NULL, NULL),
(4, 'باقة 80 جيجا بسعر', 80, 12000, NULL, NULL),
(5, 'باقة تجاري بسعر', 30000, 30000, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bookable_type` varchar(191) NOT NULL,
  `bookable_id` bigint(20) UNSIGNED NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `guests` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','refunded') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `booking_condation`
--

CREATE TABLE `booking_condation` (
  `id` int(10) UNSIGNED NOT NULL,
  `hall_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `uuid` int(11) NOT NULL,
  `condation` text NOT NULL,
  `insurance` int(10) UNSIGNED NOT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `booking_price`
--

CREATE TABLE `booking_price` (
  `id` int(10) UNSIGNED NOT NULL,
  `hall_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `Date` datetime NOT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  `rebate` decimal(8,2) DEFAULT NULL,
  `amountAfterRebate` decimal(8,2) DEFAULT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `currency` varchar(191) NOT NULL,
  `book_type` varchar(191) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `to_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `booking_user_tbl`
--

CREATE TABLE `booking_user_tbl` (
  `id` int(10) UNSIGNED NOT NULL,
  `pation_name` varchar(191) NOT NULL,
  `booktype` varchar(191) NOT NULL,
  `rotation` varchar(191) DEFAULT NULL,
  `time` time NOT NULL,
  `date` date NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_code` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `clinic_id` int(10) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('livewire-rate-limiter:1db5c82a9bde13b98015dc87be9e38144b6f3323', 'i:1;', 1757871520),
('livewire-rate-limiter:1db5c82a9bde13b98015dc87be9e38144b6f3323:timer', 'i:1757871520;', 1757871520),
('spatie.permission.cache', 'a:3:{s:5:\"alias\";a:3:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";}s:11:\"permissions\";a:289:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:9:\"view_role\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:13:\"view_any_role\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:11:\"create_role\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:11:\"update_role\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:11:\"delete_role\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"delete_any_role\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:12:\"view_account\";s:1:\"c\";s:3:\"web\";}i:7;a:3:{s:1:\"a\";i:8;s:1:\"b\";s:16:\"view_any_account\";s:1:\"c\";s:3:\"web\";}i:8;a:3:{s:1:\"a\";i:9;s:1:\"b\";s:14:\"create_account\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:10;s:1:\"b\";s:14:\"update_account\";s:1:\"c\";s:3:\"web\";}i:10;a:3:{s:1:\"a\";i:11;s:1:\"b\";s:15:\"restore_account\";s:1:\"c\";s:3:\"web\";}i:11;a:3:{s:1:\"a\";i:12;s:1:\"b\";s:19:\"restore_any_account\";s:1:\"c\";s:3:\"web\";}i:12;a:3:{s:1:\"a\";i:13;s:1:\"b\";s:17:\"replicate_account\";s:1:\"c\";s:3:\"web\";}i:13;a:3:{s:1:\"a\";i:14;s:1:\"b\";s:15:\"reorder_account\";s:1:\"c\";s:3:\"web\";}i:14;a:3:{s:1:\"a\";i:15;s:1:\"b\";s:14:\"delete_account\";s:1:\"c\";s:3:\"web\";}i:15;a:3:{s:1:\"a\";i:16;s:1:\"b\";s:18:\"delete_any_account\";s:1:\"c\";s:3:\"web\";}i:16;a:3:{s:1:\"a\";i:17;s:1:\"b\";s:20:\"force_delete_account\";s:1:\"c\";s:3:\"web\";}i:17;a:3:{s:1:\"a\";i:18;s:1:\"b\";s:24:\"force_delete_any_account\";s:1:\"c\";s:3:\"web\";}i:18;a:3:{s:1:\"a\";i:19;s:1:\"b\";s:23:\"view_any_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:19;a:3:{s:1:\"a\";i:20;s:1:\"b\";s:19:\"view_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:20;a:3:{s:1:\"a\";i:21;s:1:\"b\";s:25:\"show_other_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:21;a:3:{s:1:\"a\";i:22;s:1:\"b\";s:21:\"create_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:22;a:3:{s:1:\"a\";i:23;s:1:\"b\";s:21:\"update_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:23;a:3:{s:1:\"a\";i:24;s:1:\"b\";s:27:\"update_other_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:24;a:3:{s:1:\"a\";i:25;s:1:\"b\";s:21:\"delete_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:25;a:3:{s:1:\"a\";i:26;s:1:\"b\";s:27:\"delete_other_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:26;a:3:{s:1:\"a\";i:27;s:1:\"b\";s:19:\"post_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:27;a:3:{s:1:\"a\";i:28;s:1:\"b\";s:25:\"post_other_cash::purchase\";s:1:\"c\";s:3:\"web\";}i:28;a:3:{s:1:\"a\";i:29;s:1:\"b\";s:19:\"view_any_cash::sale\";s:1:\"c\";s:3:\"web\";}i:29;a:3:{s:1:\"a\";i:30;s:1:\"b\";s:15:\"view_cash::sale\";s:1:\"c\";s:3:\"web\";}i:30;a:3:{s:1:\"a\";i:31;s:1:\"b\";s:21:\"show_other_cash::sale\";s:1:\"c\";s:3:\"web\";}i:31;a:3:{s:1:\"a\";i:32;s:1:\"b\";s:17:\"create_cash::sale\";s:1:\"c\";s:3:\"web\";}i:32;a:3:{s:1:\"a\";i:33;s:1:\"b\";s:17:\"update_cash::sale\";s:1:\"c\";s:3:\"web\";}i:33;a:3:{s:1:\"a\";i:34;s:1:\"b\";s:23:\"update_other_cash::sale\";s:1:\"c\";s:3:\"web\";}i:34;a:3:{s:1:\"a\";i:35;s:1:\"b\";s:17:\"delete_cash::sale\";s:1:\"c\";s:3:\"web\";}i:35;a:3:{s:1:\"a\";i:36;s:1:\"b\";s:23:\"delete_other_cash::sale\";s:1:\"c\";s:3:\"web\";}i:36;a:3:{s:1:\"a\";i:37;s:1:\"b\";s:15:\"post_cash::sale\";s:1:\"c\";s:3:\"web\";}i:37;a:3:{s:1:\"a\";i:38;s:1:\"b\";s:21:\"post_other_cash::sale\";s:1:\"c\";s:3:\"web\";}i:38;a:3:{s:1:\"a\";i:39;s:1:\"b\";s:13:\"view_category\";s:1:\"c\";s:3:\"web\";}i:39;a:3:{s:1:\"a\";i:40;s:1:\"b\";s:17:\"view_any_category\";s:1:\"c\";s:3:\"web\";}i:40;a:3:{s:1:\"a\";i:41;s:1:\"b\";s:15:\"create_category\";s:1:\"c\";s:3:\"web\";}i:41;a:3:{s:1:\"a\";i:42;s:1:\"b\";s:15:\"update_category\";s:1:\"c\";s:3:\"web\";}i:42;a:3:{s:1:\"a\";i:43;s:1:\"b\";s:16:\"restore_category\";s:1:\"c\";s:3:\"web\";}i:43;a:3:{s:1:\"a\";i:44;s:1:\"b\";s:20:\"restore_any_category\";s:1:\"c\";s:3:\"web\";}i:44;a:3:{s:1:\"a\";i:45;s:1:\"b\";s:18:\"replicate_category\";s:1:\"c\";s:3:\"web\";}i:45;a:3:{s:1:\"a\";i:46;s:1:\"b\";s:16:\"reorder_category\";s:1:\"c\";s:3:\"web\";}i:46;a:3:{s:1:\"a\";i:47;s:1:\"b\";s:15:\"delete_category\";s:1:\"c\";s:3:\"web\";}i:47;a:3:{s:1:\"a\";i:48;s:1:\"b\";s:19:\"delete_any_category\";s:1:\"c\";s:3:\"web\";}i:48;a:3:{s:1:\"a\";i:49;s:1:\"b\";s:21:\"force_delete_category\";s:1:\"c\";s:3:\"web\";}i:49;a:3:{s:1:\"a\";i:50;s:1:\"b\";s:25:\"force_delete_any_category\";s:1:\"c\";s:3:\"web\";}i:50;a:3:{s:1:\"a\";i:51;s:1:\"b\";s:10:\"view_citys\";s:1:\"c\";s:3:\"web\";}i:51;a:3:{s:1:\"a\";i:52;s:1:\"b\";s:14:\"view_any_citys\";s:1:\"c\";s:3:\"web\";}i:52;a:3:{s:1:\"a\";i:53;s:1:\"b\";s:12:\"create_citys\";s:1:\"c\";s:3:\"web\";}i:53;a:3:{s:1:\"a\";i:54;s:1:\"b\";s:12:\"update_citys\";s:1:\"c\";s:3:\"web\";}i:54;a:3:{s:1:\"a\";i:55;s:1:\"b\";s:13:\"restore_citys\";s:1:\"c\";s:3:\"web\";}i:55;a:3:{s:1:\"a\";i:56;s:1:\"b\";s:17:\"restore_any_citys\";s:1:\"c\";s:3:\"web\";}i:56;a:3:{s:1:\"a\";i:57;s:1:\"b\";s:15:\"replicate_citys\";s:1:\"c\";s:3:\"web\";}i:57;a:3:{s:1:\"a\";i:58;s:1:\"b\";s:13:\"reorder_citys\";s:1:\"c\";s:3:\"web\";}i:58;a:3:{s:1:\"a\";i:59;s:1:\"b\";s:12:\"delete_citys\";s:1:\"c\";s:3:\"web\";}i:59;a:3:{s:1:\"a\";i:60;s:1:\"b\";s:16:\"delete_any_citys\";s:1:\"c\";s:3:\"web\";}i:60;a:3:{s:1:\"a\";i:61;s:1:\"b\";s:18:\"force_delete_citys\";s:1:\"c\";s:3:\"web\";}i:61;a:3:{s:1:\"a\";i:62;s:1:\"b\";s:22:\"force_delete_any_citys\";s:1:\"c\";s:3:\"web\";}i:62;a:3:{s:1:\"a\";i:63;s:1:\"b\";s:22:\"view_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:63;a:3:{s:1:\"a\";i:64;s:1:\"b\";s:26:\"view_any_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:64;a:3:{s:1:\"a\";i:65;s:1:\"b\";s:24:\"create_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:65;a:3:{s:1:\"a\";i:66;s:1:\"b\";s:24:\"update_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:66;a:3:{s:1:\"a\";i:67;s:1:\"b\";s:25:\"restore_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:67;a:3:{s:1:\"a\";i:68;s:1:\"b\";s:29:\"restore_any_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:68;a:3:{s:1:\"a\";i:69;s:1:\"b\";s:27:\"replicate_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:69;a:3:{s:1:\"a\";i:70;s:1:\"b\";s:25:\"reorder_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:70;a:3:{s:1:\"a\";i:71;s:1:\"b\";s:24:\"delete_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:71;a:3:{s:1:\"a\";i:72;s:1:\"b\";s:28:\"delete_any_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:72;a:3:{s:1:\"a\";i:73;s:1:\"b\";s:30:\"force_delete_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:73;a:3:{s:1:\"a\";i:74;s:1:\"b\";s:34:\"force_delete_any_commistionwallets\";s:1:\"c\";s:3:\"web\";}i:74;a:3:{s:1:\"a\";i:75;s:1:\"b\";s:15:\"view_credential\";s:1:\"c\";s:3:\"web\";}i:75;a:3:{s:1:\"a\";i:76;s:1:\"b\";s:19:\"view_any_credential\";s:1:\"c\";s:3:\"web\";}i:76;a:3:{s:1:\"a\";i:77;s:1:\"b\";s:17:\"create_credential\";s:1:\"c\";s:3:\"web\";}i:77;a:3:{s:1:\"a\";i:78;s:1:\"b\";s:17:\"update_credential\";s:1:\"c\";s:3:\"web\";}i:78;a:3:{s:1:\"a\";i:79;s:1:\"b\";s:18:\"restore_credential\";s:1:\"c\";s:3:\"web\";}i:79;a:3:{s:1:\"a\";i:80;s:1:\"b\";s:22:\"restore_any_credential\";s:1:\"c\";s:3:\"web\";}i:80;a:3:{s:1:\"a\";i:81;s:1:\"b\";s:20:\"replicate_credential\";s:1:\"c\";s:3:\"web\";}i:81;a:3:{s:1:\"a\";i:82;s:1:\"b\";s:18:\"reorder_credential\";s:1:\"c\";s:3:\"web\";}i:82;a:3:{s:1:\"a\";i:83;s:1:\"b\";s:17:\"delete_credential\";s:1:\"c\";s:3:\"web\";}i:83;a:3:{s:1:\"a\";i:84;s:1:\"b\";s:21:\"delete_any_credential\";s:1:\"c\";s:3:\"web\";}i:84;a:3:{s:1:\"a\";i:85;s:1:\"b\";s:23:\"force_delete_credential\";s:1:\"c\";s:3:\"web\";}i:85;a:3:{s:1:\"a\";i:86;s:1:\"b\";s:27:\"force_delete_any_credential\";s:1:\"c\";s:3:\"web\";}i:86;a:3:{s:1:\"a\";i:87;s:1:\"b\";s:13:\"view_currency\";s:1:\"c\";s:3:\"web\";}i:87;a:3:{s:1:\"a\";i:88;s:1:\"b\";s:17:\"view_any_currency\";s:1:\"c\";s:3:\"web\";}i:88;a:3:{s:1:\"a\";i:89;s:1:\"b\";s:15:\"create_currency\";s:1:\"c\";s:3:\"web\";}i:89;a:3:{s:1:\"a\";i:90;s:1:\"b\";s:15:\"update_currency\";s:1:\"c\";s:3:\"web\";}i:90;a:3:{s:1:\"a\";i:91;s:1:\"b\";s:16:\"restore_currency\";s:1:\"c\";s:3:\"web\";}i:91;a:3:{s:1:\"a\";i:92;s:1:\"b\";s:20:\"restore_any_currency\";s:1:\"c\";s:3:\"web\";}i:92;a:3:{s:1:\"a\";i:93;s:1:\"b\";s:18:\"replicate_currency\";s:1:\"c\";s:3:\"web\";}i:93;a:3:{s:1:\"a\";i:94;s:1:\"b\";s:16:\"reorder_currency\";s:1:\"c\";s:3:\"web\";}i:94;a:3:{s:1:\"a\";i:95;s:1:\"b\";s:15:\"delete_currency\";s:1:\"c\";s:3:\"web\";}i:95;a:3:{s:1:\"a\";i:96;s:1:\"b\";s:19:\"delete_any_currency\";s:1:\"c\";s:3:\"web\";}i:96;a:3:{s:1:\"a\";i:97;s:1:\"b\";s:21:\"force_delete_currency\";s:1:\"c\";s:3:\"web\";}i:97;a:3:{s:1:\"a\";i:98;s:1:\"b\";s:25:\"force_delete_any_currency\";s:1:\"c\";s:3:\"web\";}i:98;a:3:{s:1:\"a\";i:99;s:1:\"b\";s:21:\"view_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:99;a:3:{s:1:\"a\";i:100;s:1:\"b\";s:25:\"view_any_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:100;a:3:{s:1:\"a\";i:101;s:1:\"b\";s:23:\"create_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:101;a:3:{s:1:\"a\";i:102;s:1:\"b\";s:23:\"update_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:102;a:3:{s:1:\"a\";i:103;s:1:\"b\";s:24:\"restore_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:103;a:3:{s:1:\"a\";i:104;s:1:\"b\";s:28:\"restore_any_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:104;a:3:{s:1:\"a\";i:105;s:1:\"b\";s:26:\"replicate_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:105;a:3:{s:1:\"a\";i:106;s:1:\"b\";s:24:\"reorder_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:106;a:3:{s:1:\"a\";i:107;s:1:\"b\";s:23:\"delete_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:107;a:3:{s:1:\"a\";i:108;s:1:\"b\";s:27:\"delete_any_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:108;a:3:{s:1:\"a\";i:109;s:1:\"b\";s:29:\"force_delete_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:109;a:3:{s:1:\"a\";i:110;s:1:\"b\";s:33:\"force_delete_any_customer::wallet\";s:1:\"c\";s:3:\"web\";}i:110;a:3:{s:1:\"a\";i:111;s:1:\"b\";s:23:\"view_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:111;a:3:{s:1:\"a\";i:112;s:1:\"b\";s:27:\"view_any_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:112;a:3:{s:1:\"a\";i:113;s:1:\"b\";s:25:\"create_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:113;a:3:{s:1:\"a\";i:114;s:1:\"b\";s:25:\"update_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:114;a:3:{s:1:\"a\";i:115;s:1:\"b\";s:26:\"restore_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:115;a:3:{s:1:\"a\";i:116;s:1:\"b\";s:30:\"restore_any_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:116;a:3:{s:1:\"a\";i:117;s:1:\"b\";s:28:\"replicate_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:117;a:3:{s:1:\"a\";i:118;s:1:\"b\";s:26:\"reorder_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:118;a:3:{s:1:\"a\";i:119;s:1:\"b\";s:25:\"delete_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:119;a:3:{s:1:\"a\";i:120;s:1:\"b\";s:29:\"delete_any_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:120;a:3:{s:1:\"a\";i:121;s:1:\"b\";s:31:\"force_delete_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:121;a:3:{s:1:\"a\";i:122;s:1:\"b\";s:35:\"force_delete_any_customermltiwallet\";s:1:\"c\";s:3:\"web\";}i:122;a:3:{s:1:\"a\";i:123;s:1:\"b\";s:19:\"view_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:123;a:3:{s:1:\"a\";i:124;s:1:\"b\";s:23:\"view_any_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:124;a:3:{s:1:\"a\";i:125;s:1:\"b\";s:21:\"create_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:125;a:3:{s:1:\"a\";i:126;s:1:\"b\";s:21:\"update_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:126;a:3:{s:1:\"a\";i:127;s:1:\"b\";s:22:\"restore_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:127;a:3:{s:1:\"a\";i:128;s:1:\"b\";s:26:\"restore_any_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:128;a:3:{s:1:\"a\";i:129;s:1:\"b\";s:24:\"replicate_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:129;a:3:{s:1:\"a\";i:130;s:1:\"b\";s:22:\"reorder_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:130;a:3:{s:1:\"a\";i:131;s:1:\"b\";s:21:\"delete_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:131;a:3:{s:1:\"a\";i:132;s:1:\"b\";s:25:\"delete_any_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:132;a:3:{s:1:\"a\";i:133;s:1:\"b\";s:27:\"force_delete_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:133;a:3:{s:1:\"a\";i:134;s:1:\"b\";s:31:\"force_delete_any_exchange::rate\";s:1:\"c\";s:3:\"web\";}i:134;a:3:{s:1:\"a\";i:135;s:1:\"b\";s:23:\"view_any_journal::entry\";s:1:\"c\";s:3:\"web\";}i:135;a:3:{s:1:\"a\";i:136;s:1:\"b\";s:19:\"view_journal::entry\";s:1:\"c\";s:3:\"web\";}i:136;a:3:{s:1:\"a\";i:137;s:1:\"b\";s:25:\"show_other_journal::entry\";s:1:\"c\";s:3:\"web\";}i:137;a:3:{s:1:\"a\";i:138;s:1:\"b\";s:21:\"create_journal::entry\";s:1:\"c\";s:3:\"web\";}i:138;a:3:{s:1:\"a\";i:139;s:1:\"b\";s:21:\"update_journal::entry\";s:1:\"c\";s:3:\"web\";}i:139;a:3:{s:1:\"a\";i:140;s:1:\"b\";s:27:\"update_other_journal::entry\";s:1:\"c\";s:3:\"web\";}i:140;a:3:{s:1:\"a\";i:141;s:1:\"b\";s:21:\"delete_journal::entry\";s:1:\"c\";s:3:\"web\";}i:141;a:3:{s:1:\"a\";i:142;s:1:\"b\";s:27:\"delete_other_journal::entry\";s:1:\"c\";s:3:\"web\";}i:142;a:3:{s:1:\"a\";i:143;s:1:\"b\";s:19:\"post_journal::entry\";s:1:\"c\";s:3:\"web\";}i:143;a:3:{s:1:\"a\";i:144;s:1:\"b\";s:25:\"post_other_journal::entry\";s:1:\"c\";s:3:\"web\";}i:144;a:3:{s:1:\"a\";i:145;s:1:\"b\";s:14:\"view_new::trip\";s:1:\"c\";s:3:\"web\";}i:145;a:3:{s:1:\"a\";i:146;s:1:\"b\";s:18:\"view_any_new::trip\";s:1:\"c\";s:3:\"web\";}i:146;a:3:{s:1:\"a\";i:147;s:1:\"b\";s:16:\"create_new::trip\";s:1:\"c\";s:3:\"web\";}i:147;a:3:{s:1:\"a\";i:148;s:1:\"b\";s:16:\"update_new::trip\";s:1:\"c\";s:3:\"web\";}i:148;a:3:{s:1:\"a\";i:149;s:1:\"b\";s:17:\"restore_new::trip\";s:1:\"c\";s:3:\"web\";}i:149;a:3:{s:1:\"a\";i:150;s:1:\"b\";s:21:\"restore_any_new::trip\";s:1:\"c\";s:3:\"web\";}i:150;a:3:{s:1:\"a\";i:151;s:1:\"b\";s:19:\"replicate_new::trip\";s:1:\"c\";s:3:\"web\";}i:151;a:3:{s:1:\"a\";i:152;s:1:\"b\";s:17:\"reorder_new::trip\";s:1:\"c\";s:3:\"web\";}i:152;a:3:{s:1:\"a\";i:153;s:1:\"b\";s:16:\"delete_new::trip\";s:1:\"c\";s:3:\"web\";}i:153;a:3:{s:1:\"a\";i:154;s:1:\"b\";s:20:\"delete_any_new::trip\";s:1:\"c\";s:3:\"web\";}i:154;a:3:{s:1:\"a\";i:155;s:1:\"b\";s:22:\"force_delete_new::trip\";s:1:\"c\";s:3:\"web\";}i:155;a:3:{s:1:\"a\";i:156;s:1:\"b\";s:26:\"force_delete_any_new::trip\";s:1:\"c\";s:3:\"web\";}i:156;a:3:{s:1:\"a\";i:157;s:1:\"b\";s:24:\"view_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:157;a:3:{s:1:\"a\";i:158;s:1:\"b\";s:28:\"view_any_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:158;a:3:{s:1:\"a\";i:159;s:1:\"b\";s:26:\"create_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:159;a:3:{s:1:\"a\";i:160;s:1:\"b\";s:26:\"update_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:160;a:3:{s:1:\"a\";i:161;s:1:\"b\";s:27:\"restore_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:161;a:3:{s:1:\"a\";i:162;s:1:\"b\";s:31:\"restore_any_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:162;a:3:{s:1:\"a\";i:163;s:1:\"b\";s:29:\"replicate_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:163;a:3:{s:1:\"a\";i:164;s:1:\"b\";s:27:\"reorder_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:164;a:3:{s:1:\"a\";i:165;s:1:\"b\";s:26:\"delete_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:165;a:3:{s:1:\"a\";i:166;s:1:\"b\";s:30:\"delete_any_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:166;a:3:{s:1:\"a\";i:167;s:1:\"b\";s:32:\"force_delete_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:167;a:3:{s:1:\"a\";i:168;s:1:\"b\";s:36:\"force_delete_any_notifications::logs\";s:1:\"c\";s:3:\"web\";}i:168;a:3:{s:1:\"a\";i:169;s:1:\"b\";s:28:\"view_notifications::template\";s:1:\"c\";s:3:\"web\";}i:169;a:3:{s:1:\"a\";i:170;s:1:\"b\";s:32:\"view_any_notifications::template\";s:1:\"c\";s:3:\"web\";}i:170;a:3:{s:1:\"a\";i:171;s:1:\"b\";s:30:\"create_notifications::template\";s:1:\"c\";s:3:\"web\";}i:171;a:3:{s:1:\"a\";i:172;s:1:\"b\";s:30:\"update_notifications::template\";s:1:\"c\";s:3:\"web\";}i:172;a:3:{s:1:\"a\";i:173;s:1:\"b\";s:31:\"restore_notifications::template\";s:1:\"c\";s:3:\"web\";}i:173;a:3:{s:1:\"a\";i:174;s:1:\"b\";s:35:\"restore_any_notifications::template\";s:1:\"c\";s:3:\"web\";}i:174;a:3:{s:1:\"a\";i:175;s:1:\"b\";s:33:\"replicate_notifications::template\";s:1:\"c\";s:3:\"web\";}i:175;a:3:{s:1:\"a\";i:176;s:1:\"b\";s:31:\"reorder_notifications::template\";s:1:\"c\";s:3:\"web\";}i:176;a:3:{s:1:\"a\";i:177;s:1:\"b\";s:30:\"delete_notifications::template\";s:1:\"c\";s:3:\"web\";}i:177;a:3:{s:1:\"a\";i:178;s:1:\"b\";s:34:\"delete_any_notifications::template\";s:1:\"c\";s:3:\"web\";}i:178;a:3:{s:1:\"a\";i:179;s:1:\"b\";s:36:\"force_delete_notifications::template\";s:1:\"c\";s:3:\"web\";}i:179;a:3:{s:1:\"a\";i:180;s:1:\"b\";s:40:\"force_delete_any_notifications::template\";s:1:\"c\";s:3:\"web\";}i:180;a:3:{s:1:\"a\";i:181;s:1:\"b\";s:14:\"view_operation\";s:1:\"c\";s:3:\"web\";}i:181;a:3:{s:1:\"a\";i:182;s:1:\"b\";s:18:\"view_any_operation\";s:1:\"c\";s:3:\"web\";}i:182;a:3:{s:1:\"a\";i:183;s:1:\"b\";s:16:\"create_operation\";s:1:\"c\";s:3:\"web\";}i:183;a:3:{s:1:\"a\";i:184;s:1:\"b\";s:16:\"update_operation\";s:1:\"c\";s:3:\"web\";}i:184;a:3:{s:1:\"a\";i:185;s:1:\"b\";s:17:\"restore_operation\";s:1:\"c\";s:3:\"web\";}i:185;a:3:{s:1:\"a\";i:186;s:1:\"b\";s:21:\"restore_any_operation\";s:1:\"c\";s:3:\"web\";}i:186;a:3:{s:1:\"a\";i:187;s:1:\"b\";s:19:\"replicate_operation\";s:1:\"c\";s:3:\"web\";}i:187;a:3:{s:1:\"a\";i:188;s:1:\"b\";s:17:\"reorder_operation\";s:1:\"c\";s:3:\"web\";}i:188;a:3:{s:1:\"a\";i:189;s:1:\"b\";s:16:\"delete_operation\";s:1:\"c\";s:3:\"web\";}i:189;a:3:{s:1:\"a\";i:190;s:1:\"b\";s:20:\"delete_any_operation\";s:1:\"c\";s:3:\"web\";}i:190;a:3:{s:1:\"a\";i:191;s:1:\"b\";s:22:\"force_delete_operation\";s:1:\"c\";s:3:\"web\";}i:191;a:3:{s:1:\"a\";i:192;s:1:\"b\";s:26:\"force_delete_any_operation\";s:1:\"c\";s:3:\"web\";}i:192;a:3:{s:1:\"a\";i:193;s:1:\"b\";s:22:\"view_reporting::period\";s:1:\"c\";s:3:\"web\";}i:193;a:3:{s:1:\"a\";i:194;s:1:\"b\";s:26:\"view_any_reporting::period\";s:1:\"c\";s:3:\"web\";}i:194;a:3:{s:1:\"a\";i:195;s:1:\"b\";s:24:\"create_reporting::period\";s:1:\"c\";s:3:\"web\";}i:195;a:3:{s:1:\"a\";i:196;s:1:\"b\";s:24:\"update_reporting::period\";s:1:\"c\";s:3:\"web\";}i:196;a:3:{s:1:\"a\";i:197;s:1:\"b\";s:25:\"restore_reporting::period\";s:1:\"c\";s:3:\"web\";}i:197;a:3:{s:1:\"a\";i:198;s:1:\"b\";s:29:\"restore_any_reporting::period\";s:1:\"c\";s:3:\"web\";}i:198;a:3:{s:1:\"a\";i:199;s:1:\"b\";s:27:\"replicate_reporting::period\";s:1:\"c\";s:3:\"web\";}i:199;a:3:{s:1:\"a\";i:200;s:1:\"b\";s:25:\"reorder_reporting::period\";s:1:\"c\";s:3:\"web\";}i:200;a:3:{s:1:\"a\";i:201;s:1:\"b\";s:24:\"delete_reporting::period\";s:1:\"c\";s:3:\"web\";}i:201;a:3:{s:1:\"a\";i:202;s:1:\"b\";s:28:\"delete_any_reporting::period\";s:1:\"c\";s:3:\"web\";}i:202;a:3:{s:1:\"a\";i:203;s:1:\"b\";s:30:\"force_delete_reporting::period\";s:1:\"c\";s:3:\"web\";}i:203;a:3:{s:1:\"a\";i:204;s:1:\"b\";s:34:\"force_delete_any_reporting::period\";s:1:\"c\";s:3:\"web\";}i:204;a:3:{s:1:\"a\";i:205;s:1:\"b\";s:22:\"view_any_simple::entry\";s:1:\"c\";s:3:\"web\";}i:205;a:3:{s:1:\"a\";i:206;s:1:\"b\";s:18:\"view_simple::entry\";s:1:\"c\";s:3:\"web\";}i:206;a:3:{s:1:\"a\";i:207;s:1:\"b\";s:24:\"show_other_simple::entry\";s:1:\"c\";s:3:\"web\";}i:207;a:3:{s:1:\"a\";i:208;s:1:\"b\";s:20:\"create_simple::entry\";s:1:\"c\";s:3:\"web\";}i:208;a:3:{s:1:\"a\";i:209;s:1:\"b\";s:20:\"update_simple::entry\";s:1:\"c\";s:3:\"web\";}i:209;a:3:{s:1:\"a\";i:210;s:1:\"b\";s:26:\"update_other_simple::entry\";s:1:\"c\";s:3:\"web\";}i:210;a:3:{s:1:\"a\";i:211;s:1:\"b\";s:20:\"delete_simple::entry\";s:1:\"c\";s:3:\"web\";}i:211;a:3:{s:1:\"a\";i:212;s:1:\"b\";s:26:\"delete_other_simple::entry\";s:1:\"c\";s:3:\"web\";}i:212;a:3:{s:1:\"a\";i:213;s:1:\"b\";s:18:\"post_simple::entry\";s:1:\"c\";s:3:\"web\";}i:213;a:3:{s:1:\"a\";i:214;s:1:\"b\";s:24:\"post_other_simple::entry\";s:1:\"c\";s:3:\"web\";}i:214;a:3:{s:1:\"a\";i:215;s:1:\"b\";s:16:\"view_subaccounts\";s:1:\"c\";s:3:\"web\";}i:215;a:3:{s:1:\"a\";i:216;s:1:\"b\";s:20:\"view_any_subaccounts\";s:1:\"c\";s:3:\"web\";}i:216;a:3:{s:1:\"a\";i:217;s:1:\"b\";s:18:\"create_subaccounts\";s:1:\"c\";s:3:\"web\";}i:217;a:3:{s:1:\"a\";i:218;s:1:\"b\";s:18:\"update_subaccounts\";s:1:\"c\";s:3:\"web\";}i:218;a:3:{s:1:\"a\";i:219;s:1:\"b\";s:19:\"restore_subaccounts\";s:1:\"c\";s:3:\"web\";}i:219;a:3:{s:1:\"a\";i:220;s:1:\"b\";s:23:\"restore_any_subaccounts\";s:1:\"c\";s:3:\"web\";}i:220;a:3:{s:1:\"a\";i:221;s:1:\"b\";s:21:\"replicate_subaccounts\";s:1:\"c\";s:3:\"web\";}i:221;a:3:{s:1:\"a\";i:222;s:1:\"b\";s:19:\"reorder_subaccounts\";s:1:\"c\";s:3:\"web\";}i:222;a:3:{s:1:\"a\";i:223;s:1:\"b\";s:18:\"delete_subaccounts\";s:1:\"c\";s:3:\"web\";}i:223;a:3:{s:1:\"a\";i:224;s:1:\"b\";s:22:\"delete_any_subaccounts\";s:1:\"c\";s:3:\"web\";}i:224;a:3:{s:1:\"a\";i:225;s:1:\"b\";s:24:\"force_delete_subaccounts\";s:1:\"c\";s:3:\"web\";}i:225;a:3:{s:1:\"a\";i:226;s:1:\"b\";s:28:\"force_delete_any_subaccounts\";s:1:\"c\";s:3:\"web\";}i:226;a:3:{s:1:\"a\";i:227;s:1:\"b\";s:17:\"view_transactionn\";s:1:\"c\";s:3:\"web\";}i:227;a:3:{s:1:\"a\";i:228;s:1:\"b\";s:21:\"view_any_transactionn\";s:1:\"c\";s:3:\"web\";}i:228;a:3:{s:1:\"a\";i:229;s:1:\"b\";s:19:\"create_transactionn\";s:1:\"c\";s:3:\"web\";}i:229;a:3:{s:1:\"a\";i:230;s:1:\"b\";s:19:\"update_transactionn\";s:1:\"c\";s:3:\"web\";}i:230;a:3:{s:1:\"a\";i:231;s:1:\"b\";s:20:\"restore_transactionn\";s:1:\"c\";s:3:\"web\";}i:231;a:3:{s:1:\"a\";i:232;s:1:\"b\";s:24:\"restore_any_transactionn\";s:1:\"c\";s:3:\"web\";}i:232;a:3:{s:1:\"a\";i:233;s:1:\"b\";s:22:\"replicate_transactionn\";s:1:\"c\";s:3:\"web\";}i:233;a:3:{s:1:\"a\";i:234;s:1:\"b\";s:20:\"reorder_transactionn\";s:1:\"c\";s:3:\"web\";}i:234;a:3:{s:1:\"a\";i:235;s:1:\"b\";s:19:\"delete_transactionn\";s:1:\"c\";s:3:\"web\";}i:235;a:3:{s:1:\"a\";i:236;s:1:\"b\";s:23:\"delete_any_transactionn\";s:1:\"c\";s:3:\"web\";}i:236;a:3:{s:1:\"a\";i:237;s:1:\"b\";s:25:\"force_delete_transactionn\";s:1:\"c\";s:3:\"web\";}i:237;a:3:{s:1:\"a\";i:238;s:1:\"b\";s:29:\"force_delete_any_transactionn\";s:1:\"c\";s:3:\"web\";}i:238;a:3:{s:1:\"a\";i:239;s:1:\"b\";s:18:\"view_trip::booking\";s:1:\"c\";s:3:\"web\";}i:239;a:3:{s:1:\"a\";i:240;s:1:\"b\";s:22:\"view_any_trip::booking\";s:1:\"c\";s:3:\"web\";}i:240;a:3:{s:1:\"a\";i:241;s:1:\"b\";s:20:\"create_trip::booking\";s:1:\"c\";s:3:\"web\";}i:241;a:3:{s:1:\"a\";i:242;s:1:\"b\";s:20:\"update_trip::booking\";s:1:\"c\";s:3:\"web\";}i:242;a:3:{s:1:\"a\";i:243;s:1:\"b\";s:21:\"restore_trip::booking\";s:1:\"c\";s:3:\"web\";}i:243;a:3:{s:1:\"a\";i:244;s:1:\"b\";s:25:\"restore_any_trip::booking\";s:1:\"c\";s:3:\"web\";}i:244;a:3:{s:1:\"a\";i:245;s:1:\"b\";s:23:\"replicate_trip::booking\";s:1:\"c\";s:3:\"web\";}i:245;a:3:{s:1:\"a\";i:246;s:1:\"b\";s:21:\"reorder_trip::booking\";s:1:\"c\";s:3:\"web\";}i:246;a:3:{s:1:\"a\";i:247;s:1:\"b\";s:20:\"delete_trip::booking\";s:1:\"c\";s:3:\"web\";}i:247;a:3:{s:1:\"a\";i:248;s:1:\"b\";s:24:\"delete_any_trip::booking\";s:1:\"c\";s:3:\"web\";}i:248;a:3:{s:1:\"a\";i:249;s:1:\"b\";s:26:\"force_delete_trip::booking\";s:1:\"c\";s:3:\"web\";}i:249;a:3:{s:1:\"a\";i:250;s:1:\"b\";s:30:\"force_delete_any_trip::booking\";s:1:\"c\";s:3:\"web\";}i:250;a:3:{s:1:\"a\";i:251;s:1:\"b\";s:9:\"view_type\";s:1:\"c\";s:3:\"web\";}i:251;a:3:{s:1:\"a\";i:252;s:1:\"b\";s:13:\"view_any_type\";s:1:\"c\";s:3:\"web\";}i:252;a:3:{s:1:\"a\";i:253;s:1:\"b\";s:11:\"create_type\";s:1:\"c\";s:3:\"web\";}i:253;a:3:{s:1:\"a\";i:254;s:1:\"b\";s:11:\"update_type\";s:1:\"c\";s:3:\"web\";}i:254;a:3:{s:1:\"a\";i:255;s:1:\"b\";s:12:\"restore_type\";s:1:\"c\";s:3:\"web\";}i:255;a:3:{s:1:\"a\";i:256;s:1:\"b\";s:16:\"restore_any_type\";s:1:\"c\";s:3:\"web\";}i:256;a:3:{s:1:\"a\";i:257;s:1:\"b\";s:14:\"replicate_type\";s:1:\"c\";s:3:\"web\";}i:257;a:3:{s:1:\"a\";i:258;s:1:\"b\";s:12:\"reorder_type\";s:1:\"c\";s:3:\"web\";}i:258;a:3:{s:1:\"a\";i:259;s:1:\"b\";s:11:\"delete_type\";s:1:\"c\";s:3:\"web\";}i:259;a:3:{s:1:\"a\";i:260;s:1:\"b\";s:15:\"delete_any_type\";s:1:\"c\";s:3:\"web\";}i:260;a:3:{s:1:\"a\";i:261;s:1:\"b\";s:17:\"force_delete_type\";s:1:\"c\";s:3:\"web\";}i:261;a:3:{s:1:\"a\";i:262;s:1:\"b\";s:21:\"force_delete_any_type\";s:1:\"c\";s:3:\"web\";}i:262;a:3:{s:1:\"a\";i:263;s:1:\"b\";s:9:\"view_user\";s:1:\"c\";s:3:\"web\";}i:263;a:3:{s:1:\"a\";i:264;s:1:\"b\";s:13:\"view_any_user\";s:1:\"c\";s:3:\"web\";}i:264;a:3:{s:1:\"a\";i:265;s:1:\"b\";s:11:\"create_user\";s:1:\"c\";s:3:\"web\";}i:265;a:3:{s:1:\"a\";i:266;s:1:\"b\";s:11:\"update_user\";s:1:\"c\";s:3:\"web\";}i:266;a:3:{s:1:\"a\";i:267;s:1:\"b\";s:12:\"restore_user\";s:1:\"c\";s:3:\"web\";}i:267;a:3:{s:1:\"a\";i:268;s:1:\"b\";s:16:\"restore_any_user\";s:1:\"c\";s:3:\"web\";}i:268;a:3:{s:1:\"a\";i:269;s:1:\"b\";s:14:\"replicate_user\";s:1:\"c\";s:3:\"web\";}i:269;a:3:{s:1:\"a\";i:270;s:1:\"b\";s:12:\"reorder_user\";s:1:\"c\";s:3:\"web\";}i:270;a:3:{s:1:\"a\";i:271;s:1:\"b\";s:11:\"delete_user\";s:1:\"c\";s:3:\"web\";}i:271;a:3:{s:1:\"a\";i:272;s:1:\"b\";s:15:\"delete_any_user\";s:1:\"c\";s:3:\"web\";}i:272;a:3:{s:1:\"a\";i:273;s:1:\"b\";s:17:\"force_delete_user\";s:1:\"c\";s:3:\"web\";}i:273;a:3:{s:1:\"a\";i:274;s:1:\"b\";s:21:\"force_delete_any_user\";s:1:\"c\";s:3:\"web\";}i:274;a:3:{s:1:\"a\";i:275;s:1:\"b\";s:25:\"page_BallanceRechargeView\";s:1:\"c\";s:3:\"web\";}i:275;a:3:{s:1:\"a\";i:276;s:1:\"b\";s:18:\"page_ChooseAccount\";s:1:\"c\";s:3:\"web\";}i:276;a:3:{s:1:\"a\";i:277;s:1:\"b\";s:19:\"page_ManageRecharge\";s:1:\"c\";s:3:\"web\";}i:277;a:3:{s:1:\"a\";i:278;s:1:\"b\";s:19:\"page_WalletSettings\";s:1:\"c\";s:3:\"web\";}i:278;a:3:{s:1:\"a\";i:279;s:1:\"b\";s:14:\"page_Dashboard\";s:1:\"c\";s:3:\"web\";}i:279;a:3:{s:1:\"a\";i:280;s:1:\"b\";s:17:\"page_SiteSettings\";s:1:\"c\";s:3:\"web\";}i:280;a:3:{s:1:\"a\";i:281;s:1:\"b\";s:23:\"page_SocialMenuSettings\";s:1:\"c\";s:3:\"web\";}i:281;a:3:{s:1:\"a\";i:282;s:1:\"b\";s:16:\"page_SettingsHub\";s:1:\"c\";s:3:\"web\";}i:282;a:3:{s:1:\"a\";i:283;s:1:\"b\";s:22:\"page_EmailSettingsPage\";s:1:\"c\";s:3:\"web\";}i:283;a:3:{s:1:\"a\";i:284;s:1:\"b\";s:17:\"page_AccountTypes\";s:1:\"c\";s:3:\"web\";}i:284;a:3:{s:1:\"a\";i:285;s:1:\"b\";s:21:\"page_AccountStatement\";s:1:\"c\";s:8:\"accounts\";}i:285;a:3:{s:1:\"a\";i:286;s:1:\"b\";s:21:\"view_AccountStatement\";s:1:\"c\";s:8:\"accounts\";}i:286;a:3:{s:1:\"a\";i:287;s:1:\"b\";s:23:\"create_AccountStatement\";s:1:\"c\";s:8:\"accounts\";}i:287;a:3:{s:1:\"a\";i:288;s:1:\"b\";s:21:\"edit_AccountStatement\";s:1:\"c\";s:8:\"accounts\";}i:288;a:3:{s:1:\"a\";i:289;s:1:\"b\";s:23:\"delete_AccountStatement\";s:1:\"c\";s:8:\"accounts\";}}s:5:\"roles\";a:0:{}}', 1757957862);

-- --------------------------------------------------------

--
-- بنية الجدول `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `citiys`
--

CREATE TABLE `citiys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `country` varchar(191) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `image_url` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `citiys`
--

INSERT INTO `citiys` (`id`, `name`, `country`, `latitude`, `longitude`, `is_active`, `description`, `image_url`, `created_at`, `updated_at`, `entity_id`) VALUES
(1, 'رياض ', 'سعوديه', NULL, NULL, 1, '\nتاي', NULL, '2025-09-11 10:49:06', '2025-09-11 10:49:06', 3),
(2, 'صنعاء ', 'ارياض', NULL, NULL, 1, 'عليا', NULL, '2025-09-11 17:25:44', '2025-09-11 17:25:44', 18);

-- --------------------------------------------------------

--
-- بنية الجدول `clinic_tbl`
--

CREATE TABLE `clinic_tbl` (
  `id` int(10) UNSIGNED NOT NULL,
  `clinic_name` varchar(191) NOT NULL,
  `doctor_name` varchar(191) NOT NULL,
  `phone` varchar(191) NOT NULL,
  `Address` varchar(191) NOT NULL,
  `notes` mediumtext NOT NULL,
  `image` varchar(191) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `Specialization` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `cln_booking_tbl`
--

CREATE TABLE `cln_booking_tbl` (
  `id` int(10) UNSIGNED NOT NULL,
  `clinic_id` int(10) UNSIGNED NOT NULL,
  `BookNumber` varchar(191) NOT NULL,
  `rotation` varchar(191) DEFAULT NULL,
  `fromtime` time NOT NULL,
  `to_time` time NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `rebate_amount` decimal(8,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `shift2_frometime` time DEFAULT NULL,
  `shift2_totime` time DEFAULT NULL,
  `weekend_days` varchar(191) DEFAULT NULL,
  `has_shift_2` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(191) DEFAULT NULL,
  `address` varchar(191) DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name_teller_account` varchar(191) DEFAULT NULL,
  `transfer_type` tinyint(4) NOT NULL DEFAULT 1,
  `target` varchar(191) DEFAULT NULL,
  `currency` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `contacts`
--

INSERT INTO `contacts` (`id`, `entity_id`, `mobile`, `name`, `active`, `created_at`, `updated_at`, `account_id`, `name_teller_account`, `transfer_type`, `target`, `currency`) VALUES
(1, 3, '787121121256', 'سعودي', 1, '2025-09-09 20:03:25', '2025-09-09 20:03:25', 6, NULL, 1, 'النجم', 'ريال');

-- --------------------------------------------------------

--
-- بنية الجدول `credentials`
--

CREATE TABLE `credentials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `userid` varchar(191) NOT NULL,
  `username` varchar(191) NOT NULL,
  `password` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_type` enum('South','North') NOT NULL DEFAULT 'South'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `credentials`
--

INSERT INTO `credentials` (`id`, `userid`, `username`, `password`, `created_at`, `updated_at`, `entity_id`, `user_type`) VALUES
(3, 'الشرعبي', 'احمد الشرعبي', '777277125', '2025-09-09 22:31:01', '2025-09-09 22:31:01', NULL, 'South');

-- --------------------------------------------------------

--
-- بنية الجدول `customer_multi_wallet`
--

CREATE TABLE `customer_multi_wallet` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `wallet_id` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `customer_multi_wallet`
--

INSERT INTO `customer_multi_wallet` (`id`, `currency_id`, `user_id`, `balance`, `wallet_id`, `created_at`, `updated_at`, `entity_id`) VALUES
(1, 2, 1, 0.00, 'WAL-C4PbzgCKRT', '2025-09-07 21:56:26', '2025-09-07 21:56:26', NULL),
(2, 10, 7, 0.00, 'WAL-J77KMc4h6K', '2025-09-08 09:19:02', '2025-09-08 09:19:02', 11);

-- --------------------------------------------------------

--
-- بنية الجدول `customer_wallet`
--

CREATE TABLE `customer_wallet` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `mobile` varchar(191) NOT NULL,
  `password` varchar(191) NOT NULL,
  `address` varchar(191) DEFAULT NULL,
  `discription` varchar(191) DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nationality` varchar(191) DEFAULT NULL,
  `gender` varchar(191) DEFAULT NULL,
  `identical_no` varchar(191) DEFAULT NULL,
  `identical_date` datetime DEFAULT NULL,
  `identical_image` varchar(191) DEFAULT NULL,
  `photo_skip` tinyint(1) NOT NULL DEFAULT 0,
  `avatar` varchar(191) DEFAULT NULL,
  `identical_image_back` varchar(191) DEFAULT NULL,
  `identical_with_selfy` varchar(191) DEFAULT NULL,
  `user_area` enum('South','North') DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `customer_wallet`
--

INSERT INTO `customer_wallet` (`id`, `name`, `mobile`, `password`, `address`, `discription`, `account_id`, `active`, `created_at`, `updated_at`, `nationality`, `gender`, `identical_no`, `identical_date`, `identical_image`, `photo_skip`, `avatar`, `identical_image_back`, `identical_with_selfy`, `user_area`, `entity_id`) VALUES
(1, 'احمد عادل علي محسن الشرعبي', '777277125', '$2y$12$HtJSSaDvXDueeu0B.y0gT.MSDxi/EXps3my3Hjodo9u/sTRDCrV4W', NULL, NULL, NULL, 1, '2025-09-07 21:56:26', '2025-09-08 20:01:38', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 1),
(7, 'عاطف تاج الدين  ', '777277100', '$2y$12$YrYcT7RcxT.Z7iL2SrqzzuyUAVou7nfBwNOEGd1HLrf23/qa1MIQS', NULL, NULL, NULL, 1, '2025-09-08 09:19:02', '2025-09-08 09:19:02', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 11),
(8, 'عميل تجريبي', '770169661', '$2y$12$nrPT2s.csF8cmhcVEUspteHny7iG0hD9r8gsppiynQ6PhykeE6vpC', 'Sanaa', NULL, 1, 1, '2025-09-10 14:17:34', '2025-09-10 14:17:34', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 'South', 1);

-- --------------------------------------------------------

--
-- بنية الجدول `device_licenses`
--

CREATE TABLE `device_licenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `device_uid` varchar(128) NOT NULL,
  `device_name` varchar(191) DEFAULT NULL,
  `hardware_serial` varchar(191) DEFAULT NULL,
  `machine_id` varchar(191) DEFAULT NULL,
  `status` enum('active','inactive','revoked') NOT NULL DEFAULT 'inactive',
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `device_licenses`
--

INSERT INTO `device_licenses` (`id`, `account_id`, `device_uid`, `device_name`, `hardware_serial`, `machine_id`, `status`, `starts_at`, `ends_at`, `notes`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 16, 'CPU-ABCD-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'active', '2025-09-11 20:00:59', '2025-10-11 20:00:59', NULL, '::1', 'PostmanRuntime/7.46.0', '2025-09-11 16:10:59', '2025-09-11 17:00:59'),
(2, 1, 'CPU-ABCD-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'inactive', '2025-09-11 23:17:15', '2025-09-12 23:17:15', 'الشرعبي\n', '::1', 'PostmanRuntime/7.46.0', '2025-09-11 17:15:21', '2025-09-11 20:17:27'),
(3, 16, 'CPU-aaa-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'inactive', NULL, NULL, NULL, '::1', 'PostmanRuntime/7.46.0', '2025-09-12 21:09:13', '2025-09-12 21:09:13'),
(4, 1, 'FAF224078A75F9A5006993FD0AD5C8100F6C632ABD0DF4EFA522669BADAB4A8E', 'WINSVR', 'HP|HP Z4 G4 Workstation|P61 v02.97', '629eae8c-9025-4a13-9de4-4f985c78757e', 'active', '2025-09-13 00:21:47', '2025-09-14 00:21:47', 'الشرعبي\n', '::1', NULL, '2025-09-12 21:21:12', '2025-09-12 21:21:47');

-- --------------------------------------------------------

--
-- بنية الجدول `eventtype`
--

CREATE TABLE `eventtype` (
  `id` int(10) UNSIGNED NOT NULL,
  `hall_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `uuid` int(11) NOT NULL,
  `type` varchar(191) NOT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `halls_tbl`
--

CREATE TABLE `halls_tbl` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `address` varchar(191) NOT NULL,
  `city` varchar(191) NOT NULL,
  `mobile` varchar(191) NOT NULL,
  `contact_person` varchar(191) NOT NULL,
  `about_halls` varchar(191) DEFAULT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `condation` longtext DEFAULT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `gallery` varchar(191) DEFAULT NULL,
  `videos` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `hall_bookings`
--

CREATE TABLE `hall_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_number` varchar(191) NOT NULL,
  `hall_id` int(10) UNSIGNED NOT NULL,
  `booking_type` enum('normal','tables') NOT NULL,
  `event_type_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(191) NOT NULL,
  `advance_amount` decimal(10,2) NOT NULL,
  `remaining_amount` decimal(10,2) NOT NULL,
  `insurance_amount` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `customer_name` varchar(191) NOT NULL,
  `customer_phone` varchar(191) NOT NULL,
  `payment_reference` varchar(191) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `booking_date` datetime NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `insurance_type` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_accounts`
--

CREATE TABLE `ifrs_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `code` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `account_type` enum('NON_CURRENT_ASSET','CONTRA_ASSET','INVENTORY','BANK','CURRENT_ASSET','RECEIVABLE','NON_CURRENT_LIABILITY','CONTROL','CURRENT_LIABILITY','PAYABLE','RECONCILIATION','EQUITY','OPERATING_REVENUE','OPERATING_EXPENSE','NON_OPERATING_REVENUE','DIRECT_EXPENSE','OVERHEAD_EXPENSE','OTHER_EXPENSE') NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `debit_limit` decimal(8,2) NOT NULL DEFAULT 0.00,
  `security_level` tinyint(4) NOT NULL DEFAULT 1,
  `mobile` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




INSERT INTO `ifrs_accounts` (`id`, `entity_id`, `category_id`, `currency_id`, `code`, `name`, `description`, `account_type`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `debit_limit`, `security_level`, `mobile`) VALUES
(1, 2, 1, 1, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 1, NULL),
(2, 2, 5, 1, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 1, NULL),
(3, 2, 7, 1, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 1, NULL),
(4, 2, 8, 1, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 14:14:10', '2025-09-07 14:14:10', 0.00, 1, NULL),
(5, 3, 9, 2, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 1, NULL),
(6, 3, 13, 2, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 1, NULL),
(7, 3, 15, 2, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 1, NULL),
(8, 3, 16, 2, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 1, NULL),
(9, 4, 17, 3, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 1, NULL),
(10, 4, 21, 3, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 1, NULL),
(11, 4, 23, 3, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 1, NULL),
(12, 4, 24, 3, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 1, NULL),
(13, 5, 25, 4, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 1, NULL),
(14, 5, 29, 4, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 1, NULL),
(15, 5, 31, 4, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 1, NULL),
(16, 5, 32, 4, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 1, NULL),
(17, 6, 33, 5, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 1, NULL),
(18, 6, 37, 5, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 1, NULL),
(19, 6, 39, 5, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 1, NULL),
(20, 6, 40, 5, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 1, NULL),
(21, 7, 41, 6, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 1, NULL),
(22, 7, 45, 6, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 1, NULL),
(23, 7, 47, 6, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 1, NULL),
(24, 7, 48, 6, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 1, NULL),
(25, 8, 49, 7, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 1, NULL),
(26, 8, 53, 7, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 1, NULL),
(27, 8, 55, 7, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 1, NULL),
(28, 8, 56, 7, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 1, NULL),
(37, 11, 73, 10, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 1, NULL),
(38, 11, 77, 10, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 1, NULL),
(39, 11, 79, 10, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 1, NULL),
(40, 11, 80, 10, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 1, NULL),
(41, 12, 81, 11, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 1, NULL),
(42, 12, 85, 11, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 1, NULL),
(43, 12, 87, 11, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 1, NULL),
(44, 12, 88, 11, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 1, NULL),
(45, 13, 89, 12, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 1, NULL),
(46, 13, 93, 12, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 1, NULL),
(47, 13, 95, 12, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 1, NULL),
(48, 13, 96, 12, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 1, NULL),
(49, 14, 97, 13, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 1, NULL),
(50, 14, 101, 13, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 1, NULL),
(51, 14, 103, 13, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 1, NULL),
(52, 14, 104, 13, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 1, NULL),
(53, 15, 105, 14, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 1, NULL),
(54, 15, 109, 14, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 1, NULL),
(55, 15, 111, 14, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 1, NULL),
(56, 15, 112, 14, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 1, NULL),
(57, 16, 113, 15, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 1, NULL),
(58, 16, 117, 15, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 1, NULL),
(59, 16, 119, 15, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 1, NULL),
(60, 16, 120, 15, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 1, NULL),
(61, 17, 121, 16, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 1, NULL),
(62, 17, 125, 16, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 1, NULL),
(63, 17, 127, 16, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 1, NULL),
(64, 17, 128, 16, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 1, NULL),
(65, 18, 129, 17, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 1, NULL),
(66, 18, 133, 17, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-11 15:09:07', '2025-09-11 15:09:07', 0.00, 1, NULL),
(67, 18, 135, 17, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-11 15:09:07', '2025-09-11 15:09:07', 0.00, 1, NULL),
(68, 18, 136, 17, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-11 15:09:07', '2025-09-11 15:09:07', 0.00, 1, NULL),
(69, 19, 137, 18, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 1, NULL),
(70, 19, 141, 18, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 1, NULL),
(71, 19, 143, 18, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 1, NULL),
(72, 19, 144, 18, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 1, NULL),
(73, 20, 145, 19, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 1, NULL),
(74, 20, 149, 19, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 1, NULL),
(75, 20, 151, 19, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 1, NULL),
(76, 20, 152, 19, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 1, NULL),
(77, 21, 153, 20, 301, 'حساب الصندوق الرئيسي', NULL, 'BANK', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 1, NULL),
(78, 21, 157, 20, 4001, 'حساب المبيعات', NULL, 'OPERATING_REVENUE', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 1, NULL),
(79, 21, 159, 20, 5001, 'حساب  المشتريات', NULL, 'OPERATING_EXPENSE', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 1, NULL),
(80, 21, 160, 20, 201, 'حساب  المخزون', NULL, 'INVENTORY', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 1, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_applied_vats`
--

CREATE TABLE `ifrs_applied_vats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vat_id` bigint(20) UNSIGNED NOT NULL,
  `line_item_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(13,4) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_assignments`
--

CREATE TABLE `ifrs_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `forex_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assignment_date` datetime NOT NULL,
  `cleared_id` bigint(20) UNSIGNED NOT NULL,
  `cleared_type` varchar(300) NOT NULL,
  `amount` decimal(13,4) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_balances`
--

CREATE TABLE `ifrs_balances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `exchange_rate_id` bigint(20) UNSIGNED NOT NULL,
  `reporting_period_id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `transaction_date` datetime NOT NULL,
  `transaction_no` varchar(255) NOT NULL,
  `transaction_type` enum('IN','BL','JN') NOT NULL DEFAULT 'JN',
  `balance_type` enum('D','C') NOT NULL DEFAULT 'D',
  `balance` decimal(13,4) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_categories`
--

CREATE TABLE `ifrs_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `category_type` enum('NON_CURRENT_ASSET','CONTRA_ASSET','INVENTORY','BANK','CURRENT_ASSET','RECEIVABLE','NON_CURRENT_LIABILITY','CONTROL','CURRENT_LIABILITY','PAYABLE','RECONCILIATION','EQUITY','OPERATING_REVENUE','OPERATING_EXPENSE','NON_OPERATING_REVENUE','DIRECT_EXPENSE','OVERHEAD_EXPENSE','OTHER_EXPENSE') NOT NULL,
  `name` varchar(300) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `debit_limit` decimal(8,2) NOT NULL DEFAULT 0.00,
  `is_debit_limited` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_categories`
--

INSERT INTO `ifrs_categories` (`id`, `entity_id`, `category_type`, `name`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `debit_limit`, `is_debit_limited`) VALUES
(1, 2, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(2, 2, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(3, 2, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(4, 2, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(5, 2, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(6, 2, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(7, 2, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(8, 2, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 0.00, 0),
(9, 3, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(10, 3, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(11, 3, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(12, 3, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(13, 3, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(14, 3, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(15, 3, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(16, 3, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 0.00, 0),
(17, 4, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(18, 4, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(19, 4, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(20, 4, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(21, 4, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(22, 4, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(23, 4, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(24, 4, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', 0.00, 0),
(25, 5, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(26, 5, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(27, 5, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(28, 5, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(29, 5, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(30, 5, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(31, 5, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(32, 5, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 0.00, 0),
(33, 6, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(34, 6, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(35, 6, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(36, 6, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(37, 6, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(38, 6, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(39, 6, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(40, 6, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 0.00, 0),
(41, 7, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(42, 7, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(43, 7, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(44, 7, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(45, 7, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(46, 7, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(47, 7, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(48, 7, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', 0.00, 0),
(49, 8, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(50, 8, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(51, 8, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(52, 8, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(53, 8, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(54, 8, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(55, 8, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(56, 8, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 0.00, 0),
(73, 11, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(74, 11, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(75, 11, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(76, 11, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(77, 11, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(78, 11, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(79, 11, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(80, 11, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', 0.00, 0),
(81, 12, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(82, 12, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(83, 12, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(84, 12, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(85, 12, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(86, 12, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(87, 12, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(88, 12, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 0.00, 0),
(89, 13, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(90, 13, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(91, 13, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(92, 13, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(93, 13, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(94, 13, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(95, 13, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(96, 13, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57', 0.00, 0),
(97, 14, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(98, 14, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(99, 14, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(100, 14, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(101, 14, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(102, 14, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(103, 14, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(104, 14, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 0.00, 0),
(105, 15, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(106, 15, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(107, 15, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(108, 15, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(109, 15, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(110, 15, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(111, 15, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(112, 15, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 0.00, 0),
(113, 16, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(114, 16, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(115, 16, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(116, 16, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(117, 16, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(118, 16, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(119, 16, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(120, 16, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', 0.00, 0),
(121, 17, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(122, 17, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(123, 17, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(124, 17, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(125, 17, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(126, 17, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(127, 17, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(128, 17, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 0.00, 0),
(129, 18, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(130, 18, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(131, 18, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(132, 18, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(133, 18, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(134, 18, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(135, 18, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(136, 18, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', 0.00, 0),
(137, 19, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(138, 19, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(139, 19, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(140, 19, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(141, 19, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(142, 19, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(143, 19, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(144, 19, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 0.00, 0),
(145, 20, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(146, 20, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(147, 20, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(148, 20, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(149, 20, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(150, 20, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(151, 20, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(152, 20, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 0.00, 0),
(153, 21, 'BANK', 'حسابات الصناديق ', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(154, 21, 'BANK', 'حسابات البنوك', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(155, 21, 'RECEIVABLE', 'الحسابات المدينة- العملاء ', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(156, 21, 'CONTROL', 'الحسابات الوسيطة', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(157, 21, 'OPERATING_REVENUE', 'الإيرادات العامة', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(158, 21, 'PAYABLE', 'الحسابات الدائنة-موردون  ', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(159, 21, 'OPERATING_EXPENSE', 'المصروفات العامة', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0),
(160, 21, 'INVENTORY', ' حسابات المخزون', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 0.00, 0);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_closing_rates`
--

CREATE TABLE `ifrs_closing_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `reporting_period_id` bigint(20) UNSIGNED NOT NULL,
  `exchange_rate_id` bigint(20) UNSIGNED NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_closing_transactions`
--

CREATE TABLE `ifrs_closing_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `reporting_period_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_currencies`
--

CREATE TABLE `ifrs_currencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(300) NOT NULL,
  `currency_code` varchar(3) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_currencies`
--

INSERT INTO `ifrs_currencies` (`id`, `entity_id`, `name`, `currency_code`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09'),
(2, 3, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09'),
(3, 4, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 16:23:07', '2025-09-07 16:23:07'),
(4, 5, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17'),
(5, 6, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53'),
(6, 7, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17'),
(7, 8, 'ريال يمني', 'YER', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53'),
(10, 11, 'ريال يمني', 'YER', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01'),
(11, 12, 'ريال يمني', 'YER', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23'),
(12, 13, 'ريال يمني', 'YER', NULL, NULL, '2025-09-08 17:05:56', '2025-09-08 17:05:56'),
(13, 14, 'ريال يمني', 'YER', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34'),
(14, 15, 'ريال يمني', 'YER', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24'),
(15, 16, 'ريال يمني', 'YER', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13'),
(16, 17, 'ريال يمني', 'YER', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13'),
(17, 18, 'ريال يمني', 'YER', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06'),
(18, 19, 'ريال يمني', 'YER', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25'),
(19, 20, 'ريال يمني', 'YER', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47'),
(20, 21, 'ريال يمني', 'YER', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07');

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_entities`
--

CREATE TABLE `ifrs_entities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(300) NOT NULL,
  `multi_currency` tinyint(1) NOT NULL DEFAULT 0,
  `mid_year_balances` tinyint(1) NOT NULL DEFAULT 0,
  `year_start` int(11) NOT NULL DEFAULT 1,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `locale` varchar(20) NOT NULL DEFAULT 'en_GB',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `blocked_until` datetime DEFAULT NULL,
  `blocked_reason` varchar(191) DEFAULT NULL,
  `license_status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `license_expires_at` datetime DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_logo` varchar(191) DEFAULT NULL,
  `address` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_entities`
--

INSERT INTO `ifrs_entities` (`id`, `currency_id`, `parent_id`, `name`, `multi_currency`, `mid_year_balances`, `year_start`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `locale`, `is_active`, `blocked_until`, `blocked_reason`, `license_status`, `license_expires_at`, `account_id`, `company_logo`, `address`, `phone`) VALUES
(1, 1, 1, 'أرجاء العالم', 1, 0, 2025, NULL, NULL, NULL, NULL, 'ar_BH', 1, NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL),
(2, 1, NULL, 'احمد عادل علي محسن الشرعبي\'s Team', 0, 0, 1, NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', 'en_GB', 1, NULL, NULL, 'active', NULL, 1, NULL, NULL, NULL),
(3, 2, NULL, 'احمد عادل علي محسن الشرعبي\'s Team', 0, 0, 1, NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', 'en_GB', 1, NULL, NULL, 'active', NULL, 1, NULL, NULL, NULL),
(4, 3, NULL, 'احمد عادل علي الشرعبي \'s Team', 0, 0, 1, NULL, NULL, '2025-09-07 16:23:07', '2025-09-07 16:23:07', 'en_GB', 1, NULL, NULL, 'active', NULL, 2, NULL, NULL, NULL),
(5, 4, NULL, 'محمد صالح على القباطي ', 0, 0, 1, NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', 'en_GB', 1, NULL, NULL, 'active', NULL, 2, NULL, NULL, NULL),
(6, 5, NULL, 'احمد عادل علي الشرعبي44', 0, 0, 1, NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', 'en_GB', 1, NULL, NULL, 'active', NULL, 2, NULL, NULL, NULL),
(7, 6, NULL, 'عاطف تاج الدين', 0, 0, 1, NULL, '2025-09-11 18:31:32', '2025-09-07 16:36:17', '2025-09-11 18:31:32', 'en_GB', 1, NULL, NULL, 'active', NULL, 2, NULL, NULL, NULL),
(8, 7, NULL, 'بدر الدين على الكوع\'s Team', 0, 0, 1, NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', 'en_GB', 1, NULL, NULL, 'active', NULL, 3, NULL, NULL, NULL),
(11, 10, NULL, 'عاطف تاج الدين  ', 1, 0, 2025, NULL, '2025-09-11 18:33:25', '2025-09-08 09:19:01', '2025-09-11 18:33:25', 'ar_BH', 1, NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL),
(12, 11, NULL, 'احمد الشرعبي\'s Team', 0, 0, 1, NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', 'en_GB', 1, NULL, NULL, 'active', NULL, 10, NULL, NULL, NULL),
(13, 12, NULL, 'الشرعبي الشرعبي الشرعبي \'s Team', 0, 0, 1, NULL, NULL, '2025-09-08 17:05:56', '2025-09-08 17:05:56', 'en_GB', 1, NULL, NULL, 'active', NULL, 11, NULL, NULL, NULL),
(14, 13, NULL, 'بدر الدين الحوثي \'s Team', 0, 0, 1, NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', 'en_GB', 1, NULL, NULL, 'active', NULL, 12, NULL, NULL, NULL),
(15, 14, NULL, 'بدرالدين امين حسن عبدالله النعماني\'s Team', 0, 0, 1, NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', 'en_GB', 1, NULL, NULL, 'active', NULL, 13, NULL, NULL, NULL),
(16, 15, NULL, 'حسان علي الشهاري \'s Team', 0, 0, 1, NULL, '2025-09-11 21:10:37', '2025-09-09 14:27:13', '2025-09-11 21:10:37', 'en_GB', 1, NULL, NULL, 'active', NULL, 14, NULL, NULL, NULL),
(17, 16, NULL, 'نور الدين\'s Team', 0, 0, 1, NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', 'en_GB', 1, NULL, NULL, 'active', NULL, 15, NULL, NULL, NULL),
(18, 17, NULL, 'عاطف تاج\'s Team', 0, 0, 1, NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 21:06:06', 'en_GB', 1, '2025-09-12 21:55:07', 'لم يسدد رسوم', 'active', NULL, 16, NULL, NULL, NULL),
(19, 18, NULL, 'حسان علي الشهاري ', 0, 0, 1, NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', 'en_GB', 1, NULL, NULL, 'active', NULL, 14, NULL, NULL, NULL),
(20, 19, NULL, 'نور علي', 0, 0, 1, NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', 'en_GB', 1, NULL, NULL, 'active', NULL, 1, NULL, NULL, NULL),
(21, 20, NULL, 'نور الدين 777', 0, 0, 1, NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', 'en_GB', 1, NULL, NULL, 'active', NULL, 15, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_exchange_rates`
--

CREATE TABLE `ifrs_exchange_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `valid_from` datetime NOT NULL,
  `valid_to` datetime DEFAULT NULL,
  `rate` decimal(13,4) NOT NULL DEFAULT 1.0000,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_exchange_rates`
--

INSERT INTO `ifrs_exchange_rates` (`id`, `entity_id`, `currency_id`, `valid_from`, `valid_to`, `rate`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2025-09-07 17:14:09', NULL, 1.0000, NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09'),
(2, 3, 2, '2025-09-07 17:15:09', NULL, 1.0000, NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09'),
(3, 4, 3, '2025-09-07 19:23:08', NULL, 1.0000, NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08'),
(4, 5, 4, '2025-09-07 19:31:17', NULL, 1.0000, NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17'),
(5, 6, 5, '2025-09-07 19:33:53', NULL, 1.0000, NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53'),
(6, 7, 6, '2025-09-07 19:36:17', NULL, 1.0000, NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17'),
(7, 8, 7, '2025-09-07 22:54:53', NULL, 1.0000, NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53'),
(10, 11, 10, '2025-09-08 12:19:01', NULL, 1.0000, NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01'),
(11, 12, 11, '2025-09-08 13:48:23', NULL, 1.0000, NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23'),
(12, 13, 12, '2025-09-08 20:05:56', NULL, 1.0000, NULL, NULL, '2025-09-08 17:05:56', '2025-09-08 17:05:56'),
(13, 14, 13, '2025-09-09 01:27:34', NULL, 1.0000, NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34'),
(14, 15, 14, '2025-09-09 13:39:24', NULL, 1.0000, NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24'),
(15, 16, 15, '2025-09-09 17:27:13', NULL, 1.0000, NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13'),
(16, 17, 16, '2025-09-10 16:53:13', NULL, 1.0000, NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13'),
(17, 18, 17, '2025-09-11 18:09:06', NULL, 1.0000, NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06'),
(18, 19, 18, '2025-09-12 00:11:25', NULL, 1.0000, NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25'),
(19, 20, 19, '2025-09-13 14:57:47', NULL, 1.0000, NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47'),
(20, 21, 20, '2025-09-13 15:10:07', NULL, 1.0000, NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07');

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_ledgers`
--

CREATE TABLE `ifrs_ledgers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `vat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `post_account` bigint(20) UNSIGNED NOT NULL,
  `folio_account` bigint(20) UNSIGNED NOT NULL,
  `line_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `posting_date` datetime NOT NULL,
  `entry_type` enum('D','C') NOT NULL,
  `amount` decimal(13,4) NOT NULL,
  `hash` varchar(500) DEFAULT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rate` decimal(13,4) NOT NULL DEFAULT 1.0000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_ledgers`
--

INSERT INTO `ifrs_ledgers` (`id`, `entity_id`, `transaction_id`, `vat_id`, `post_account`, `folio_account`, `line_item_id`, `currency_id`, `posting_date`, `entry_type`, `amount`, `hash`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `rate`) VALUES
(1, 3, 1, NULL, 7, 5, 1, 2, '2025-09-07 00:00:00', 'C', 80000.0000, '426b49d3f15d7199ee51b7cb7721c2ae547ac5ba26acb2333631f9e34ffd305b', NULL, NULL, '2025-09-07 17:46:36', '2025-09-07 17:46:36', 1.0000),
(2, 3, 1, NULL, 5, 7, 1, 2, '2025-09-07 00:00:00', 'D', 80000.0000, '248fc7d7915f48a87b7d24da9528e45d8172306487cc19fe2110ddb820678866', NULL, NULL, '2025-09-07 17:46:36', '2025-09-07 17:46:36', 1.0000),
(3, 3, 2, NULL, 5, 7, 2, 2, '2025-09-07 00:00:00', 'C', 80000.0000, '3df6d7075ece981835207ce77ba1b5be31212692458f08ce18801fb00cfd1555', NULL, NULL, '2025-09-07 19:26:04', '2025-09-07 19:26:04', 1.0000),
(4, 3, 2, NULL, 7, 5, 2, 2, '2025-09-07 00:00:00', 'D', 80000.0000, 'd95cf13045cdc625aee20196fb7e2105112fc077146a5a148cb653816e90c0b2', NULL, NULL, '2025-09-07 19:26:04', '2025-09-07 19:26:04', 1.0000);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_line_items`
--

CREATE TABLE `ifrs_line_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `narration` varchar(500) DEFAULT NULL,
  `amount` decimal(13,4) NOT NULL,
  `quantity` decimal(13,4) NOT NULL DEFAULT 1.0000,
  `vat_inclusive` tinyint(1) NOT NULL DEFAULT 0,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `credited` tinyint(1) NOT NULL DEFAULT 0,
  `compound_vat` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_line_items`
--

INSERT INTO `ifrs_line_items` (`id`, `entity_id`, `account_id`, `transaction_id`, `narration`, `amount`, `quantity`, `vat_inclusive`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `credited`, `compound_vat`) VALUES
(1, 3, 5, 1, 'اللبف\\', 80000.0000, 1.0000, 0, NULL, NULL, '2025-09-07 17:46:28', '2025-09-07 17:46:28', 0, 0),
(2, 3, 7, 2, 'الشرعوبي', 80000.0000, 1.0000, 0, NULL, NULL, '2025-09-07 18:25:20', '2025-09-07 18:25:20', 0, 0);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_recycled_objects`
--

CREATE TABLE `ifrs_recycled_objects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `recyclable_id` bigint(20) NOT NULL,
  `recyclable_type` varchar(300) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_reporting_periods`
--

CREATE TABLE `ifrs_reporting_periods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `period_count` int(11) NOT NULL,
  `status` enum('OPEN','CLOSED','ADJUSTING') NOT NULL DEFAULT 'OPEN',
  `calendar_year` year(4) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `closing_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_reporting_periods`
--

INSERT INTO `ifrs_reporting_periods` (`id`, `entity_id`, `period_count`, `status`, `calendar_year`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `closing_date`) VALUES
(1, 2, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 14:14:09', '2025-09-07 14:14:09', NULL),
(2, 3, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09', NULL),
(3, 4, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08', NULL),
(4, 5, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17', NULL),
(5, 6, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53', NULL),
(6, 7, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17', NULL),
(7, 8, 1, 'OPEN', '2025', NULL, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53', NULL),
(10, 11, 1, 'OPEN', '2025', NULL, NULL, '2025-09-08 09:19:01', '2025-09-08 09:19:01', NULL),
(11, 12, 1, 'OPEN', '2025', NULL, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23', NULL),
(12, 13, 1, 'OPEN', '2025', NULL, NULL, '2025-09-08 17:05:56', '2025-09-08 17:05:56', NULL),
(13, 14, 1, 'OPEN', '2025', NULL, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34', NULL),
(14, 15, 1, 'OPEN', '2025', NULL, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24', NULL),
(15, 16, 1, 'OPEN', '2025', NULL, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13', NULL),
(16, 17, 1, 'OPEN', '2025', NULL, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13', NULL),
(17, 18, 1, 'OPEN', '2025', NULL, NULL, '2025-09-11 15:09:06', '2025-09-11 15:09:06', NULL),
(18, 19, 1, 'OPEN', '2025', NULL, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25', NULL),
(19, 20, 1, 'OPEN', '2025', NULL, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47', NULL),
(20, 21, 1, 'OPEN', '2025', NULL, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_transactions`
--

CREATE TABLE `ifrs_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `exchange_rate_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_date` datetime NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `transaction_no` varchar(255) NOT NULL,
  `transaction_type` enum('CS','IN','CN','RC','CP','BL','DN','PY','CE','JN') NOT NULL,
  `narration` varchar(1000) NOT NULL,
  `credited` tinyint(1) NOT NULL DEFAULT 1,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `main_account_amount` decimal(13,4) NOT NULL DEFAULT 0.0000,
  `compound` tinyint(1) NOT NULL DEFAULT 0,
  `doc_type` tinyint(4) DEFAULT NULL,
  `doc_id` int(10) UNSIGNED DEFAULT 0,
  `attachment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attachment_type` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ifrs_transactions`
--

INSERT INTO `ifrs_transactions` (`id`, `entity_id`, `account_id`, `currency_id`, `exchange_rate_id`, `transaction_date`, `reference`, `transaction_no`, `transaction_type`, `narration`, `credited`, `destroyed_at`, `deleted_at`, `created_at`, `updated_at`, `main_account_amount`, `compound`, `doc_type`, `doc_id`, `attachment_id`, `attachment_type`) VALUES
(1, 3, 7, 2, 2, '2025-09-07 00:00:00', 'الشرعبي', 'JN01/0001', 'JN', 'اللبف\\', 1, NULL, NULL, '2025-09-07 17:46:28', '2025-09-07 17:46:36', 0.0000, 0, 9, 1, NULL, NULL),
(2, 3, 5, 2, 2, '2025-09-07 00:00:00', 'الشرعبي', 'CP01/0001', 'CP', 'الشرعوبي', 1, NULL, NULL, '2025-09-07 18:25:20', '2025-09-07 19:26:04', 0.0000, 0, 8, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `ifrs_vats`
--

CREATE TABLE `ifrs_vats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(1) NOT NULL,
  `name` varchar(300) NOT NULL,
  `rate` decimal(13,4) NOT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `insurance`
--

CREATE TABLE `insurance` (
  `id` int(10) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `type` varchar(191) NOT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `hall_id` int(10) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_type` tinyint(4) NOT NULL DEFAULT 1,
  `payment_type` tinyint(4) NOT NULL DEFAULT 1,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `party_id` bigint(20) UNSIGNED NOT NULL,
  `currency_id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stock_doc_id` bigint(20) UNSIGNED DEFAULT NULL,
  `note` varchar(191) DEFAULT NULL,
  `invoice_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `invoice_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `stock_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `free_qty` int(10) UNSIGNED DEFAULT 0,
  `unit_price` decimal(6,2) NOT NULL,
  `unit_discount` decimal(6,2) DEFAULT 0.00,
  `unit_tax_amount` decimal(6,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `metric_id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `item_type` tinyint(4) NOT NULL DEFAULT 1,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `cost` decimal(8,2) DEFAULT 0.00,
  `price` decimal(8,2) DEFAULT 0.00,
  `tax_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `items`
--

INSERT INTO `items` (`id`, `created_at`, `updated_at`, `deleted_at`, `category_id`, `user_id`, `metric_id`, `entity_id`, `item_type`, `name`, `description`, `cost`, `price`, `tax_id`) VALUES
(1, '2025-09-11 20:52:08', '2025-09-11 20:52:08', NULL, 1, 1, 1, 3, 1, 'سعودي', 'يوجد', 5000.00, 5000.00, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `item_categories`
--

CREATE TABLE `item_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `code` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `item_categories`
--

INSERT INTO `item_categories` (`id`, `created_at`, `updated_at`, `entity_id`, `name`, `code`) VALUES
(1, '2025-09-11 20:50:35', '2025-09-11 20:50:35', 3, 'سعودي', '530');

-- --------------------------------------------------------

--
-- بنية الجدول `item_skus`
--

CREATE TABLE `item_skus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `license_requests`
--

CREATE TABLE `license_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `device_uid` varchar(128) NOT NULL,
  `device_name` varchar(191) DEFAULT NULL,
  `hardware_serial` varchar(191) DEFAULT NULL,
  `machine_id` varchar(191) DEFAULT NULL,
  `status` enum('pending','approved','denied') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `license_requests`
--

INSERT INTO `license_requests` (`id`, `account_id`, `device_uid`, `device_name`, `hardware_serial`, `machine_id`, `status`, `admin_note`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 16, 'CPU-ABCD-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'approved', 'لارلارلار', '::1', 'PostmanRuntime/7.46.0', '2025-09-11 16:07:25', '2025-09-11 17:00:59'),
(2, 1, 'CPU-ABCD-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'approved', 'الشرعبي\n', '::1', 'PostmanRuntime/7.46.0', '2025-09-11 17:15:21', '2025-09-11 17:17:03'),
(3, 16, 'CPU-aaa-MAC-1234', 'PC-Front', 'WD-XYZ-999', 'MB-123456', 'pending', NULL, '::1', 'PostmanRuntime/7.46.0', '2025-09-12 21:09:13', '2025-09-12 21:09:13'),
(4, 1, 'FAF224078A75F9A5006993FD0AD5C8100F6C632ABD0DF4EFA522669BADAB4A8E', 'WINSVR', 'HP|HP Z4 G4 Workstation|P61 v02.97', '629eae8c-9025-4a13-9de4-4f985c78757e', 'approved', 'الشرعبي\n', '::1', NULL, '2025-09-12 21:21:12', '2025-09-12 21:21:47');

-- --------------------------------------------------------

--
-- بنية الجدول `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `file_name` varchar(191) NOT NULL,
  `mime_type` varchar(191) DEFAULT NULL,
  `disk` varchar(191) NOT NULL,
  `conversions_disk` varchar(191) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(191) NOT NULL,
  `location` varchar(191) NOT NULL DEFAULT 'header',
  `title` varchar(191) NOT NULL,
  `items` longtext DEFAULT NULL,
  `activated` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `icon` varchar(191) DEFAULT 'primary',
  `badge_color` varchar(191) DEFAULT NULL,
  `has_badge` tinyint(1) DEFAULT 1,
  `has_badge_query` tinyint(1) DEFAULT 1,
  `badge_table` varchar(191) DEFAULT NULL,
  `badge_condation` varchar(191) DEFAULT NULL,
  `badge` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`badge`)),
  `is_route` tinyint(1) DEFAULT 1,
  `route` varchar(191) DEFAULT NULL,
  `url` varchar(191) DEFAULT NULL,
  `new_tab` tinyint(1) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `metrics`
--

CREATE TABLE `metrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `symbol` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `metrics`
--

INSERT INTO `metrics` (`id`, `created_at`, `updated_at`, `user_id`, `entity_id`, `name`, `symbol`) VALUES
(1, '2025-09-11 20:50:48', '2025-09-11 20:50:48', 1, 3, 'سعودي', '3002');

-- --------------------------------------------------------

--
-- بنية الجدول `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2010_12_14_083707_create_settings_table', 1),
(5, '2014_10_12_000000_ifrs_create_or_update_users_table', 1),
(6, '2020_01_09_200440_create_ifrs_entities_table', 1),
(7, '2020_01_09_212616_create_ifrs_currencies_table', 1),
(8, '2020_01_10_182721_create_ifrs_exchange_rates_table', 1),
(9, '2020_01_10_204541_create_ifrs_reporting_periods_table', 1),
(10, '2020_01_10_213405_create_ifrs_recycled_objects_table', 1),
(11, '2020_01_16_152746_create_ifrs_categories_table', 1),
(12, '2020_01_16_215416_create_ifrs_accounts_table', 1),
(13, '2020_01_17_113024_create_ifrs_vats_table', 1),
(14, '2020_01_21_202744_create_ifrs_balances_table', 1),
(15, '2020_01_22_115407_create_ifrs_transactions_table', 1),
(16, '2020_01_22_201904_create_ifrs_assignments_table', 1),
(17, '2020_02_09_131007_create_ifrs_line_items_table', 1),
(18, '2020_02_09_131135_create_ifrs_ledgers_table', 1),
(19, '2021_03_04_194118_add_entity_locale', 1),
(20, '2021_04_30_183324_rename_amount_column', 1),
(21, '2021_04_30_200319_add_rate_column', 1),
(22, '2021_06_04_155845_create_closing_rates_table', 1),
(23, '2021_06_11_202626_add_closing_rate_column', 1),
(24, '2021_06_12_211003_create_closing_transactions_table', 1),
(25, '2021_08_25_191550_add_compound_transaction_columns', 1),
(26, '2021_08_25_192141_add_line_item_entry_column', 1),
(27, '2021_09_04_062254_create_applied_vats_table', 1),
(28, '2021_09_04_064310_remove_vat_id_column', 1),
(29, '2021_09_10_120836_add_compound_vat_column', 1),
(30, '2022_04_02_192724_create_menus_table', 1),
(31, '2022_05_29_031430_create_notifications_templates_table', 1),
(32, '2022_05_29_031439_create_user_notifications_table', 1),
(33, '2022_05_29_032309_create_user_has_notifications_table', 1),
(34, '2022_05_29_032652_create_user_read_notifications_table', 1),
(35, '2022_06_26_135634_create_template_has_roles_table', 1),
(36, '2022_06_26_155848_create_notifications_logs_table', 1),
(37, '2022_09_11_223298_create_types_table', 1),
(38, '2023_02_13_134607_create_types_metas_table', 1),
(39, '2023_02_13_134629_create_accounts_table', 1),
(40, '2023_02_13_143941_create_typables_table', 1),
(41, '2023_06_13_143941_drop_unique_key_from_types_table', 1),
(42, '2023_12_55_234403_email_settings', 1),
(43, '2024_03_27_create_bookings_table', 1),
(44, '2024_03_27_create_companies_table', 1),
(45, '2024_03_27_create_trips_table', 1),
(46, '2024_05_13_192724_create_menu_items_table', 1),
(47, '2024_07_13_210310_create_permission_tables', 1),
(48, '2024_07_15_150609_create_personal_access_tokens_table', 1),
(49, '2024_07_31_123201_create_metrics_table', 1),
(50, '2024_07_31_123204_create_item_categories_table', 1),
(51, '2024_07_31_123204_create_locations_table', 1),
(52, '2024_07_31_123213_create_inventory_tables', 1),
(53, '2024_08_02_143457_create_item_sku_table', 1),
(54, '2024_08_13_171702_create_offers_table', 1),
(55, '2024_08_14_183047_create_yemen_net_offers_table', 1),
(56, '2024_08_20_232900_alter__y_m_bill_ballanc_table', 1),
(57, '2024_08_21_122601_create__operation_bill_ballanc_table', 1),
(58, '2024_08_23_143924_create_you_offers_table', 1),
(59, '2024_08_23_212725_create_why_offers_table', 1),
(60, '2024_08_23_233010_create_sabaphone_models_table', 1),
(61, '2024_08_28_133856_alter_oeration_bill_table', 1),
(62, '2024_08_29_214635_create_general_settings', 1),
(63, '2024_08_31_144935_create_y_m_catograys_table', 1),
(64, '2024_09_07_125742_add_debit_amout_col_to_accounts_tables', 1),
(65, '2024_09_07_130727_add_debit_limit_col_to_category_table', 1),
(66, '2024_09_07_172144_add_security_level_col_to_users_table', 1),
(67, '2024_09_08_164344_alter_sabphone_table', 1),
(68, '2024_09_11_143941_update_types_table', 1),
(69, '2024_09_19_180721_create_taxes_table', 1),
(70, '2024_09_20_150103_create_parties_table', 1),
(71, '2024_09_21_195149_add_doctype_to_transactions_table', 1),
(72, '2024_09_24_130349_create_stock_transactions_table', 1),
(73, '2024_09_24_131228_create_stock_transaction_items_table', 1),
(74, '2024_09_24_150755_create_invoices_table', 1),
(75, '2024_09_24_201154_create_invoice_items_table', 1),
(76, '2024_09_25_203032_add_user_type_column_to_users_table', 1),
(77, '2024_10_10_201849_recharge_setting', 1),
(78, '2024_10_12_125656_add_unique_account_name_column_to_accounts_table', 1),
(79, '2024_10_24_144013_create__customer_wallet_table', 1),
(80, '2024_10_28_143941_add_media_if_not_exists_table', 1),
(81, '2024_10_28_144756_alter__customer_wallet_table', 1),
(82, '2024_11_02_163253_add_teams_fields', 1),
(83, '2024_11_03_201341_alter__customer_wallet_table', 1),
(84, '2024_11_04_130523_add_avator__customer_wallet_table', 1),
(85, '2024_11_04_142830_add_doc_id_to_tables', 1),
(86, '2024_11_05_130941_create_notifications_table', 1),
(87, '2024_11_06_152428_create_wallets__commition__setting_table', 1),
(88, '2024_11_11_125804_alter_offers_table', 1),
(89, '2024_11_16_031430_update_notifications_templates_table', 1),
(90, '2024_11_18_031430_add_media_if_not_exists_table', 1),
(91, '2024_12_17_210251_create_team_invitations_table', 1),
(92, '2024_12_17_210252_create_team_user_table', 1),
(93, '2024_12_18_184339_create_plans_table', 1),
(94, '2024_12_18_184340_create_plan_features_table', 1),
(95, '2024_12_18_184341_create_plan_subscriptions_table', 1),
(96, '2024_12_18_184342_create_plan_subscription_usage_table', 1),
(97, '2024_12_18_184343_remove_unique_slug_on_subscriptions_table', 1),
(98, '2024_12_18_184344_update_unique_keys_on_features_table', 1),
(99, '2024_12_21_081813_sites_settings', 1),
(100, '2024_12_23_134432_add_account_id_to_ifrs_entities_tables', 1),
(101, '2024_12_30_142913_create_EventType_table', 1),
(102, '2024_12_30_142913_create_booking_condation_table', 1),
(103, '2024_12_30_142913_create_booking_price_table', 1),
(104, '2024_12_30_142913_create_halls_tbl_table', 1),
(105, '2024_12_31_122004_add__city_to_halls_tbl', 1),
(106, '2024_12_31_133040_add_media_to_halls_tbl', 1),
(107, '2024_12_31_142504_alter_booktype_in_booking_tbl', 1),
(108, '2024_12_31_144422_add_halls__in_booking_tbl', 1),
(109, '2024_12_31_144441_add_halls__event_type_tbl', 1),
(110, '2024_12_31_144456_add_halls_book_condation_tbl', 1),
(111, '2024_13_02_180135_add_transaction_attachments_columns', 1),
(112, '2025_01_01_132607_create_insurance_table', 1),
(113, '2025_01_01_142928_add_insurans_fk_to_bkcondation_tbl', 1),
(114, '2025_01_02_144158_alter_notes_in_all_tbl', 1),
(115, '2025_01_02_163524_alter__booking_brice_in_all_tbl', 1),
(116, '2025_01_05_082237_create_hall_booking_tbl', 1),
(117, '2025_01_05_130213_alter__bookinghall_tbl', 1),
(118, '2025_01_05_131937_alter__bookinghalls_tbl', 1),
(119, '2025_01_06_195053_create_clinic_tbl_table', 1),
(120, '2025_01_06_195054_create_Booking_tbl_table', 1),
(121, '2025_01_07_135350_alter__booking__clinic_tbl', 1),
(122, '2025_01_07_162023_add_shift__booking__clinic_tbl', 1),
(123, '2025_01_08_125253_add_nullable__cln__booking_tbl', 1),
(124, '2025_01_08_144801_create__booking_user_tbl', 1),
(125, '2025_01_11_161030_add_nullrotation__cln__booking_tbl', 1),
(126, '2025_01_16_201748_create_credinitial_user_table', 1),
(127, '2025_01_18_141418_drop_column_from_offers_table', 1),
(128, '2025_01_19_125207_add__specialization_to_clinic_table', 1),
(129, '2025_01_22_134050_alter_booking_user_tble', 1),
(130, '2025_01_22_141654_add__approve_to_booking_user_tble', 1),
(131, '2025_01_25_122541_add_nullable_to_booking_price_tble', 1),
(132, '2025_01_27_174743_add_nullable_to_user_booking_tble', 1),
(133, '2025_02_02_182304_create_contacts_table', 1),
(134, '2025_02_02_182739_create_whats_transfers_table', 1),
(135, '2025_02_04_132531_create_cities_table', 1),
(136, '2025_02_11_134014_create_trips_price_table', 1),
(137, '2025_02_11_145530_drop_company_id_from_table_name', 1),
(138, '2025_02_11_151229_create_ntrips_table', 1),
(139, '2025_02_11_191625_add_mobile_number_to_accounts_tables', 1),
(140, '2025_02_22_174450_modify_user_id_all_tables', 1),
(141, '2025_02_24_190937_alter_ntrip_table', 1),
(142, '2025_02_25_121604_add_photo_to__entity_table', 1),
(143, '2025_03_01_121626_modify_discription_null_stoklocation', 1),
(144, '2025_03_01_152136_modify_item_id_in_stock_doc_items copy', 1),
(145, '2025_03_11_200624_add_address_to_intity_table', 1),
(146, '2025_03_13_162922_modify_location_in_stock_docs', 1),
(147, '2025_03_13_165034_modify_stock_doc_id_in_stock_doc_items', 1),
(148, '2025_03_13_170420_modify_location_in_stocks', 1),
(149, '2025_03_15_131141_add_status_to_whats_transfers_table', 1),
(150, '2025_03_16_131117_remove_unique_from_stock_doc_items', 1),
(151, '2025_03_18_190215_create_customer_multi_wallet_table', 1),
(152, '2025_03_18_202618_create_wallet_transaction_table', 1),
(153, '2025_04_08_151334_acount_id_in_contacts_table', 1),
(154, '2025_04_09_160911_add_teller_account_to_contacts_table', 1),
(155, '2025_04_10_125508_make_name_nullable_in_contacts_table', 1),
(156, '2025_04_13_141722_add_customer_area_type_table', 1),
(157, '2025_04_16_070243_add_defaults_to_whatsapp_contact_table', 1),
(158, '2025_04_16_163203_create__aden__net_table', 1),
(159, '2025_04_26_143709_add_entity_to_creadtials_table', 1),
(160, '2025_04_26_144105_add_entity_to_oper_ballance_table', 1),
(161, '2025_04_26_154908_add_entity_to_all_recharge_table', 1),
(162, '2025_04_27_124047_add_account_id_to_opertaion_table', 1),
(163, '2025_04_27_130308_drop_entiti_id_from_opertaion_table', 1),
(164, '2025_04_27_203101_add_entitie_id_to_trips_table', 1),
(165, '2025_04_27_203722_add_entitie_id_to_wallets_table', 1),
(166, '2025_04_28_131817_create_trip_booking_table', 1),
(167, '2025_04_28_141201_add_entitie_id_to_trips_citys_table', 1),
(168, '2025_05_03_201302_create_trip_passengers_table', 1),
(169, '2025_05_04_144526_drop_entity_id_from_recharge_table', 1),
(170, '2025_05_10_134401_add_account_id_to_opeation_ballance_table', 1),
(171, '2025_05_17_134916_add_user_type_to_credital_table', 1),
(172, '2025_05_18_145808_alter_user_area_in_customer_wallet_table', 1),
(176, '2025_09_10_151338_add_mobile_norm_to_customer_wallet_table', 2),
(177, '2025_09_11_152134_create_device_licenses_table', 2),
(178, '2025_09_11_152135_create_license_requests_table', 2),
(179, '2025_09_11_160000_add_capacity_status_to_ntrips_table', 3),
(180, '2025_09_11_161000_add_admin_control_to_ifrs_entities_table', 4),
(181, '2025_09_13_233548_create_whatsapp_accounts_table', 5),
(182, '2025_09_13_234756_create_processed_messages_table', 5);

-- --------------------------------------------------------

--
-- بنية الجدول `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(191) NOT NULL,
  `notifiable_type` varchar(191) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `notifications_logs`
--

CREATE TABLE `notifications_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` text NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(191) NOT NULL DEFAULT 'info',
  `provider` varchar(191) NOT NULL DEFAULT 'fcm-api',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `notifications_templates`
--

CREATE TABLE `notifications_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `key` varchar(191) NOT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `body` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`body`)),
  `url` varchar(191) DEFAULT NULL,
  `icon` varchar(191) DEFAULT 'heroicon-o-check-circle',
  `type` varchar(191) DEFAULT 'success',
  `providers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`providers`)),
  `action` varchar(191) DEFAULT 'manual',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `ntrips`
--

CREATE TABLE `ntrips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `departure_time` datetime DEFAULT NULL,
  `arrival_time` datetime DEFAULT NULL,
  `waiting_time` int(11) NOT NULL DEFAULT 60,
  `check_in_time` time DEFAULT NULL,
  `transportation_type` enum('bus','car','vip') DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT 0,
  `booked_seats` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','full','inactive') NOT NULL DEFAULT 'active',
  `currency` varchar(3) DEFAULT NULL,
  `available_seats` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `departure_city_id` bigint(20) UNSIGNED NOT NULL,
  `destination_city_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ntrips`
--

INSERT INTO `ntrips` (`id`, `departure_time`, `arrival_time`, `waiting_time`, `check_in_time`, `transportation_type`, `price`, `capacity`, `booked_seats`, `status`, `currency`, `available_seats`, `is_active`, `departure_city_id`, `destination_city_id`, `created_at`, `updated_at`, `entity_id`) VALUES
(1, '2025-09-11 16:50:00', '2025-09-11 16:50:00', 60, NULL, 'bus', 5220.00, 0, 0, 'active', 'YER', NULL, 1, 1, 1, '2025-09-11 10:50:38', '2025-09-11 10:50:38', 3),
(2, '2025-09-11 23:26:00', '2025-09-11 23:26:00', 60, NULL, 'vip', 50000.00, 0, 0, 'active', 'USD', NULL, 1, 2, 2, '2025-09-11 17:26:45', '2025-09-11 17:26:45', 18);

-- --------------------------------------------------------

--
-- بنية الجدول `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `offerId` varchar(191) NOT NULL,
  `offer_price` varchar(191) NOT NULL,
  `offer_typ` varchar(191) NOT NULL,
  `offer_line` varchar(191) NOT NULL,
  `offer_nameAr` varchar(191) NOT NULL,
  `offer_nameEn` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `offer_dept` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `offers`
--

INSERT INTO `offers` (`id`, `offerId`, `offer_price`, `offer_typ`, `offer_line`, `offer_nameAr`, `offer_nameEn`, `created_at`, `updated_at`, `offer_dept`) VALUES
(1, 'A64329', '479', '0', '0', 'مزايا الأسبوعية', 'مزايا الأسبوعيه', NULL, NULL, '3G'),
(2, 'A38394', '1300', 'دفع مسبق', 'شريحة+برمجة', 'مزايا الشهريه-دفع مسبق', ' Mazaya_Prepaid', NULL, NULL, '3G'),
(3, 'A75328', '2500', 'دفع مسبق', 'شريحة+برمجة', 'مزايا ماكس الشرية', 'Mazaya_Max', NULL, NULL, '3G'),
(4, 'A69329', '500', 'دفع مسبق', 'شريحة', 'باقة 150 ميجا دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, '3G'),
(5, 'A69330', '900', 'دفع مسبق', 'شريحة', 'باقه 300 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(6, 'A69331', '1300', 'دفع مسبق', 'شريحة', 'باقه 450 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(7, 'A69337', '1300', 'دفع مسبق', 'برمجة', 'باقه 450 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(8, 'A69338', '1800', 'دفع مسبق', 'شريحة', 'باقه 700 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(9, 'A69344', '1800', 'دفع مسبق', 'برمجة', 'باقه 700 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(10, 'A69339', '3300', 'دفع مسبق', 'شريجة', 'باقه 1500 ميجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(11, 'A69345', '3300', 'دفع مسبق', 'برمجة', 'باقه 1500 ميجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(12, 'A69340', '4500', 'دفع مسبق', 'شريحة', 'باقه 3 جيجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(13, 'A69346', '4500', 'دفع مسبق', 'برمجة', 'باقه 3 جيجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(14, 'A69341', '7000', 'دفع مسبق', 'شريحة', 'باقه 5 جيجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(15, 'A69347', '7000', 'دفع مسبق', 'برمجة', 'باقه 5 جيجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(16, 'A69342', '9000', 'دفع مسبق', 'شريحة', 'باقه 7 جيجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(17, 'A69348', '9000', 'دفع مسبق', 'برمجة', 'باقه 7 جيجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(18, 'A69343', '15000', 'دفع مسبق', 'شريحة', 'باقه 15 جيجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(19, 'A69349', '15000', 'دفع مسبق', 'برمجة', 'باقه 15 جيجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(20, 'A69343', '15000', 'دفع مسبق', 'شريحة', 'باقه 15 جيجابايت دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(21, 'A69349', '15000', 'دفع مسبق', 'برمجة', 'باقه 15 جيجابايت دفع مسبق برمجة', 'Perpaid Evdo', NULL, NULL, 'Net3G'),
(22, 'A88337', '400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 1 جيجا اليومية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(23, 'A88336', '1400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 2 جيجا الاسبوعية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(24, 'A88335', '2400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 4 جيجا الشهرية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(25, 'A88332', '2400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 6 جيجا الشهرية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(26, 'A88333', '4400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 12 جيجا الشهرية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(27, 'A88334', '9000', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي 25 جيجا الشهرية دفع مسبق', 'Perpaid Evdo', NULL, NULL, '4G'),
(28, 'A5533822', '2000', 'دفع مسبق', 'شريحة', 'باقه سوير فورجي الشهرية دفع مسبق شريحة', 'Perpaid Evdo', NULL, NULL, '4G'),
(29, 'A4990004', '400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي فولتي اليومية دفع مسبق 1جيجانت 40 رسالة 40 دقيقة', 'Perpaid Evdo', NULL, NULL, '4G'),
(30, 'A4990005', '1400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي فولتي الاسبوعية دفع مسبق 2جيجانت 200 رسالة 200 دقيقة', 'Perpaid Evdo', NULL, NULL, '4G'),
(31, 'A4990006', '2400', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي فولتي الشهرية دفع مسبق 4جيجانت 300 رسالة 300 دقيقة', 'Perpaid Evdo', NULL, NULL, '4G'),
(32, 'A88441', '3500', 'دفع مسبق', 'شريحة', 'باقه مزايا فورجي  الشهرية دفع مسبق 4جيجانت 500 رسالة 1000 دقيقة', 'Perpaid Evdo', NULL, NULL, '4G'),
(33, 'A68329', '1500', 'فوترة', 'شريحة + برمجة', 'هدایا-الشهریة', 'Hadaya_postpaid', NULL, NULL, '3G'),
(34, 'A44330', '600', 'فوترة', 'شريحة + برمجة', 'هدایا فتره الاسبوعية', 'Hadaya_postpaid', NULL, NULL, '3G'),
(35, 'A66328', '250', 'فوترة', 'شريحة + برمجة', 'هدایا فوترة 250', 'Hadaya_postpaid', NULL, NULL, '3G');

-- --------------------------------------------------------

--
-- بنية الجدول `parties`
--

CREATE TABLE `parties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `contact_name` varchar(191) DEFAULT NULL,
  `contact_phone` varchar(191) NOT NULL,
  `address` varchar(191) DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `taxNo` varchar(191) NOT NULL,
  `crn` varchar(191) DEFAULT NULL,
  `party_type` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `parties`
--

INSERT INTO `parties` (`id`, `entity_id`, `name`, `contact_name`, `contact_phone`, `address`, `account_id`, `taxNo`, `crn`, `party_type`, `created_at`, `updated_at`) VALUES
(1, 3, '‪Dorak Tarkash‬‏', '‪Dorak Tarkash‬‏', '0777277125', 'صنعاء', 7, '12', '5757', 2, '2025-09-11 20:30:58', '2025-09-11 20:30:58'),
(3, 3, 'ahmed shrabi', 'ahmed shrabi', '0777277125', 'صنعاء', 8, '60', '5757', 1, '2025-09-11 21:00:42', '2025-09-11 21:00:42');

-- --------------------------------------------------------

--
-- بنية الجدول `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(2, 'view_any_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(3, 'create_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(4, 'update_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(5, 'delete_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(6, 'delete_any_role', 'web', '2025-09-07 15:01:53', '2025-09-07 15:01:53'),
(7, 'view_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(8, 'view_any_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(9, 'create_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(10, 'update_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(11, 'restore_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(12, 'restore_any_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(13, 'replicate_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(14, 'reorder_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(15, 'delete_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(16, 'delete_any_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(17, 'force_delete_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(18, 'force_delete_any_account', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(19, 'view_any_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(20, 'view_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(21, 'show_other_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(22, 'create_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(23, 'update_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(24, 'update_other_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(25, 'delete_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(26, 'delete_other_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(27, 'post_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(28, 'post_other_cash::purchase', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(29, 'view_any_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(30, 'view_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(31, 'show_other_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(32, 'create_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(33, 'update_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(34, 'update_other_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(35, 'delete_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(36, 'delete_other_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(37, 'post_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(38, 'post_other_cash::sale', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(39, 'view_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(40, 'view_any_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(41, 'create_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(42, 'update_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(43, 'restore_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(44, 'restore_any_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(45, 'replicate_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(46, 'reorder_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(47, 'delete_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(48, 'delete_any_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(49, 'force_delete_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(50, 'force_delete_any_category', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(51, 'view_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(52, 'view_any_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(53, 'create_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(54, 'update_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(55, 'restore_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(56, 'restore_any_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(57, 'replicate_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(58, 'reorder_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(59, 'delete_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(60, 'delete_any_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(61, 'force_delete_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(62, 'force_delete_any_citys', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(63, 'view_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(64, 'view_any_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(65, 'create_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(66, 'update_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(67, 'restore_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(68, 'restore_any_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(69, 'replicate_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(70, 'reorder_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(71, 'delete_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(72, 'delete_any_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(73, 'force_delete_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(74, 'force_delete_any_commistionwallets', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(75, 'view_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(76, 'view_any_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(77, 'create_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(78, 'update_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(79, 'restore_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(80, 'restore_any_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(81, 'replicate_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(82, 'reorder_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(83, 'delete_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(84, 'delete_any_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(85, 'force_delete_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(86, 'force_delete_any_credential', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(87, 'view_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(88, 'view_any_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(89, 'create_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(90, 'update_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(91, 'restore_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(92, 'restore_any_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(93, 'replicate_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(94, 'reorder_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(95, 'delete_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(96, 'delete_any_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(97, 'force_delete_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(98, 'force_delete_any_currency', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(99, 'view_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(100, 'view_any_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(101, 'create_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(102, 'update_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(103, 'restore_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(104, 'restore_any_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(105, 'replicate_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(106, 'reorder_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(107, 'delete_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(108, 'delete_any_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(109, 'force_delete_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(110, 'force_delete_any_customer::wallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(111, 'view_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(112, 'view_any_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(113, 'create_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(114, 'update_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(115, 'restore_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(116, 'restore_any_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(117, 'replicate_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(118, 'reorder_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(119, 'delete_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(120, 'delete_any_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(121, 'force_delete_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(122, 'force_delete_any_customermltiwallet', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(123, 'view_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(124, 'view_any_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(125, 'create_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(126, 'update_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(127, 'restore_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(128, 'restore_any_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(129, 'replicate_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(130, 'reorder_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(131, 'delete_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(132, 'delete_any_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(133, 'force_delete_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(134, 'force_delete_any_exchange::rate', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(135, 'view_any_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(136, 'view_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(137, 'show_other_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(138, 'create_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(139, 'update_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(140, 'update_other_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(141, 'delete_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(142, 'delete_other_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(143, 'post_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(144, 'post_other_journal::entry', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(145, 'view_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(146, 'view_any_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(147, 'create_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(148, 'update_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(149, 'restore_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(150, 'restore_any_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(151, 'replicate_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(152, 'reorder_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(153, 'delete_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(154, 'delete_any_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(155, 'force_delete_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(156, 'force_delete_any_new::trip', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(157, 'view_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(158, 'view_any_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(159, 'create_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(160, 'update_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(161, 'restore_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(162, 'restore_any_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(163, 'replicate_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(164, 'reorder_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(165, 'delete_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(166, 'delete_any_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(167, 'force_delete_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(168, 'force_delete_any_notifications::logs', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(169, 'view_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(170, 'view_any_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(171, 'create_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(172, 'update_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(173, 'restore_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(174, 'restore_any_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(175, 'replicate_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(176, 'reorder_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(177, 'delete_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(178, 'delete_any_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(179, 'force_delete_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(180, 'force_delete_any_notifications::template', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(181, 'view_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(182, 'view_any_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(183, 'create_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(184, 'update_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(185, 'restore_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(186, 'restore_any_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(187, 'replicate_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(188, 'reorder_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(189, 'delete_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(190, 'delete_any_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(191, 'force_delete_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(192, 'force_delete_any_operation', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(193, 'view_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(194, 'view_any_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(195, 'create_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(196, 'update_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(197, 'restore_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(198, 'restore_any_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(199, 'replicate_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(200, 'reorder_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(201, 'delete_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(202, 'delete_any_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(203, 'force_delete_reporting::period', 'web', '2025-09-07 15:02:45', '2025-09-07 15:02:45'),
(204, 'force_delete_any_reporting::period', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(205, 'view_any_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(206, 'view_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(207, 'show_other_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(208, 'create_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(209, 'update_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(210, 'update_other_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(211, 'delete_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(212, 'delete_other_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(213, 'post_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(214, 'post_other_simple::entry', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(215, 'view_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(216, 'view_any_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(217, 'create_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(218, 'update_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(219, 'restore_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(220, 'restore_any_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(221, 'replicate_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(222, 'reorder_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(223, 'delete_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(224, 'delete_any_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(225, 'force_delete_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(226, 'force_delete_any_subaccounts', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(227, 'view_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(228, 'view_any_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(229, 'create_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(230, 'update_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(231, 'restore_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(232, 'restore_any_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(233, 'replicate_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(234, 'reorder_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(235, 'delete_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(236, 'delete_any_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(237, 'force_delete_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(238, 'force_delete_any_transactionn', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(239, 'view_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(240, 'view_any_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(241, 'create_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(242, 'update_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(243, 'restore_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(244, 'restore_any_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(245, 'replicate_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(246, 'reorder_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(247, 'delete_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(248, 'delete_any_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(249, 'force_delete_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(250, 'force_delete_any_trip::booking', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(251, 'view_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(252, 'view_any_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(253, 'create_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(254, 'update_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(255, 'restore_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(256, 'restore_any_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(257, 'replicate_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(258, 'reorder_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(259, 'delete_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(260, 'delete_any_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(261, 'force_delete_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(262, 'force_delete_any_type', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(263, 'view_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(264, 'view_any_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(265, 'create_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(266, 'update_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(267, 'restore_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(268, 'restore_any_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(269, 'replicate_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(270, 'reorder_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(271, 'delete_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(272, 'delete_any_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(273, 'force_delete_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(274, 'force_delete_any_user', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(275, 'page_BallanceRechargeView', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(276, 'page_ChooseAccount', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(277, 'page_ManageRecharge', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(278, 'page_WalletSettings', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(279, 'page_Dashboard', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(280, 'page_SiteSettings', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(281, 'page_SocialMenuSettings', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(282, 'page_SettingsHub', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(283, 'page_EmailSettingsPage', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(284, 'page_AccountTypes', 'web', '2025-09-07 15:02:46', '2025-09-07 15:02:46'),
(285, 'page_AccountStatement', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52'),
(286, 'view_AccountStatement', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52'),
(287, 'create_AccountStatement', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52'),
(288, 'edit_AccountStatement', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52'),
(289, 'delete_AccountStatement', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52');

-- --------------------------------------------------------

--
-- بنية الجدول `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Account', 14, 'auth_token', 'c88f94ebe95e28a171c3da74daf600f0395b7b69f953f9d6217e6670dc3c3690', '[\"*\"]', NULL, NULL, '2025-09-10 15:40:18', '2025-09-10 15:40:18'),
(2, 'App\\Models\\Account', 1, 'auth_token', '9dc82841a911a41b411ecffdd5cc15cf6189c3d3d5699176f496bc1e810e714f', '[\"*\"]', NULL, NULL, '2025-09-10 15:40:32', '2025-09-10 15:40:32'),
(3, 'App\\Models\\Account', 1, 'auth_token', 'c47fd40b19b9c0507de5431f05b8d3fa1b6ac59279429be3beec577e07d95123', '[\"*\"]', NULL, NULL, '2025-09-10 15:42:15', '2025-09-10 15:42:15'),
(4, 'App\\Models\\Account', 1, 'auth_token', 'a1320d23c5516693b94f34289e2989bc2f7e57fc3c404b862e06898dfa4f96aa', '[\"*\"]', '2025-09-10 15:51:50', NULL, '2025-09-10 15:42:31', '2025-09-10 15:51:50'),
(5, 'App\\Models\\Account', 1, 'auth_token', 'cf6f1aba56356c6a459b1f86d76440c7f048c2efb855434e73fae06164ef2843', '[\"*\"]', '2025-09-10 17:13:29', NULL, '2025-09-10 15:54:37', '2025-09-10 17:13:29'),
(6, 'App\\Models\\Account', 1, 'auth_token', '3fc53497b74539d9654aac078feede4eb1fadc690502e3c045006dbe9ca81872', '[\"*\"]', NULL, NULL, '2025-09-10 16:29:22', '2025-09-10 16:29:22'),
(7, 'App\\Models\\Account', 1, 'auth_token', 'a039277c7b7c82d313227a637ebde79db16f39d465bbfc727623d724fe481472', '[\"*\"]', '2025-09-10 17:33:04', NULL, '2025-09-10 16:38:02', '2025-09-10 17:33:04'),
(8, 'App\\Models\\Account', 1, 'auth_token', 'ade04dd9ed3bf0c1846f3754d8475bc5b1dde624626c0fb782fc3b44e3d5414a', '[\"*\"]', '2025-09-10 17:39:45', NULL, '2025-09-10 17:33:10', '2025-09-10 17:39:45'),
(9, 'App\\Models\\Account', 1, 'الشرعبي', '95d4e81327319edc972a7cc27975c51895b1ec3bbd31aaf95004e04f21e820a5', '[\"create\"]', NULL, NULL, '2025-09-10 23:27:12', '2025-09-10 23:27:12'),
(10, 'App\\Models\\Account', 1, 'auth_token', 'f101c709db07a32c38765115c8553fdd5a1af12521d4d81e95971f1a86c54cbd', '[\"*\"]', NULL, NULL, '2025-09-11 13:29:04', '2025-09-11 13:29:04'),
(11, 'App\\Models\\Account', 16, 'auth_token', '09a30359943d2b940b43811521f6626a03ade2b0220c85dc9fc8863647d8ab51', '[\"*\"]', NULL, NULL, '2025-09-11 15:41:07', '2025-09-11 15:41:07'),
(12, 'App\\Models\\Account', 16, 'auth_token', 'c4d78bf69ed3834638fec14574bdaceccae9455cd0906dbf22d695acf85f28af', '[\"*\"]', NULL, NULL, '2025-09-11 15:46:04', '2025-09-11 15:46:04'),
(13, 'App\\Models\\Account', 16, 'auth_token', '6cf27bd2b204e754f673d5eade1dc78d3fcf72b9dedcbceb622ed4c80903e46f', '[\"*\"]', NULL, NULL, '2025-09-11 17:01:16', '2025-09-11 17:01:16'),
(14, 'App\\Models\\Account', 16, 'auth_token', '001b0acff74b964f85bcb64ed954d29cda4f273b5cc4a8906ce664bb78f3df9c', '[\"*\"]', NULL, NULL, '2025-09-11 17:04:49', '2025-09-11 17:04:49'),
(15, 'App\\Models\\Account', 1, 'auth_token', 'b4b2054f9f44b4dbce64e46dad6c9afd6640e1da9e8fc4b3d8f2c9952d0a8f4b', '[\"*\"]', '2025-09-11 20:41:47', NULL, '2025-09-11 17:17:08', '2025-09-11 20:41:47'),
(16, 'App\\Models\\Account', 16, 'auth_token', '5297afb8654881f16a6f2f287118d91b6a56bcd632e045ca46c51756253f2bea', '[\"*\"]', '2025-09-13 11:48:33', NULL, '2025-09-11 17:18:49', '2025-09-13 11:48:33'),
(17, 'App\\Models\\Account', 16, 'auth_token', '1887c5dffaf312808050607528f6c9433a928cb113192b8bb87e21b9a641f0b7', '[\"*\"]', NULL, NULL, '2025-09-11 19:00:03', '2025-09-11 19:00:03'),
(18, 'App\\Models\\Account', 16, 'auth_token', '3d478000e2498872d4403b3e91bcc53c45e957b7a520d6af9e4a5eb59b6e7e11', '[\"*\"]', NULL, NULL, '2025-09-11 19:01:36', '2025-09-11 19:01:36'),
(19, 'App\\Models\\Account', 16, 'auth_token', 'f604d97acce3f4636290f7e782104ecd832cf5fe547812cd715b2909a4e3bb62', '[\"*\"]', '2025-09-11 21:05:05', NULL, '2025-09-11 20:42:04', '2025-09-11 21:05:05'),
(20, 'App\\Models\\Account', 16, 'auth_token', 'ac27dcbd0b42daee38fe1054c2b643aa312ab66c3ae74d5428130f0dc80694c0', '[\"*\"]', '2025-09-11 21:06:14', NULL, '2025-09-11 21:05:21', '2025-09-11 21:06:14'),
(21, 'App\\Models\\Account', 1, 'auth_token', '6f1935c15dcf509cb7e163d7c4b66c33aba7853889b5f2a1337cc7e9eec9b311', '[\"*\"]', '2025-09-11 21:06:52', NULL, '2025-09-11 21:06:35', '2025-09-11 21:06:52'),
(22, 'App\\Models\\Account', 14, 'auth_token', '98b332df751ad2c1bbe5315f755b3d1175cf49654ef081630393646fa9d2fca9', '[\"*\"]', '2025-09-11 21:25:29', NULL, '2025-09-11 21:11:42', '2025-09-11 21:25:29'),
(23, 'App\\Models\\Account', 14, 'auth_token', 'c4534de25c8f704894e3320917cd0e5438e7bb5c0207d77f201c61afc316c5fe', '[\"*\"]', '2025-09-11 21:28:00', NULL, '2025-09-11 21:27:40', '2025-09-11 21:28:00'),
(24, 'App\\Models\\Account', 1, 'auth_token', 'c96532a4ecc95d9cacffe7f858a4cbd37fb4d13aa603a76bd721ddd932dd70de', '[\"*\"]', NULL, NULL, '2025-09-12 21:21:52', '2025-09-12 21:21:52'),
(25, 'App\\Models\\Account', 1, 'auth_token', '3e6e6e7a0e23e9a718b7740278b8b07b6af013415d859dff6871ff28fe7db879', '[\"*\"]', '2025-09-13 12:08:52', NULL, '2025-09-13 12:02:14', '2025-09-13 12:08:52'),
(26, 'App\\Models\\Account', 15, 'auth_token', 'b00591a4d453af4bae0aee2fd099f2789f0f42d2baf1947f5f097b6086af1677', '[\"*\"]', '2025-09-13 12:45:18', NULL, '2025-09-13 12:07:03', '2025-09-13 12:45:18'),
(27, 'App\\Models\\Account', 15, 'auth_token', '27e8fcd582ea9b5ec443437942d70fd991e94b5c6fd9ced0407dcf8e0d15df1e', '[\"*\"]', NULL, NULL, '2025-09-13 21:53:03', '2025-09-13 21:53:03'),
(28, 'App\\Models\\Account', 15, 'auth_token', '10cad7f608bc5573ac044bd55c34a71b723a8085e1f011e1f4aee0e3755f2ea9', '[\"*\"]', NULL, NULL, '2025-09-13 21:58:41', '2025-09-13 21:58:41'),
(29, 'App\\Models\\Account', 15, 'auth_token', 'e3447f44f8fed7df74dc87d009be11f90c3f7c5f514e2edffa8a83a9c1dcc060', '[\"*\"]', NULL, NULL, '2025-09-13 22:29:27', '2025-09-13 22:29:27'),
(30, 'App\\Models\\Account', 15, 'auth_token', '6b0706a37e8261f1aa86b361caf53d607da830df7d9761a32aa84177be871e92', '[\"*\"]', NULL, NULL, '2025-09-13 22:30:56', '2025-09-13 22:30:56');

-- --------------------------------------------------------

--
-- بنية الجدول `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `slug` varchar(191) NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `signup_fee` decimal(8,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(3) NOT NULL,
  `trial_period` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `invoice_period` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `grace_period` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `prorate_day` tinyint(3) UNSIGNED DEFAULT NULL,
  `prorate_period` tinyint(3) UNSIGNED DEFAULT NULL,
  `prorate_extend_due` tinyint(3) UNSIGNED DEFAULT NULL,
  `active_subscribers_limit` smallint(5) UNSIGNED DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `processed_messages`
--

CREATE TABLE `processed_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `source` enum('webhook','poller') NOT NULL,
  `external_id` varchar(191) NOT NULL,
  `first_seen_at` timestamp NULL DEFAULT NULL,
  `last_seen_at` timestamp NULL DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `roles`
--

INSERT INTO `roles` (`id`, `entity_id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, NULL, 'super-admin', 'web', '2025-09-07 13:58:27', '2025-09-07 13:58:27'),
(2, NULL, 'Admin', 'accounts', '2025-09-07 16:34:52', '2025-09-07 16:34:52');

-- --------------------------------------------------------

--
-- بنية الجدول `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(285, 2),
(286, 2),
(287, 2),
(288, 2),
(289, 2);

-- --------------------------------------------------------

--
-- بنية الجدول `sabaphone_models`
--

CREATE TABLE `sabaphone_models` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` int(11) NOT NULL,
  `code` varchar(191) NOT NULL,
  `unified_code` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `area` enum('South','North') NOT NULL DEFAULT 'South'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `sabaphone_models`
--

INSERT INTO `sabaphone_models` (`id`, `name`, `price`, `code`, `unified_code`, `created_at`, `updated_at`, `area`) VALUES
(1, '    باقة امان فورجي الشهرية 35 جيجا صلاحية 30 يوم', 16000, 'AM35', 'AM35', NULL, NULL, 'North'),
(2, ' تحصل على 15 جيجاقة فوري اليومية 01', 8000, 'AM15', 'AM15', NULL, NULL, 'North'),
(3, 'باقه فورجي الشهرية', 52648, 'AM45', 'AM45', NULL, NULL, 'North'),
(4, 'نت لا محدود لمدة 7 ايام اباقه تواصل نت 2', 2640, 'SABA224', 'SABA224', NULL, NULL, 'North'),
(5, 'باقة سوبر تواصل الشهرية 1500 دقيقة+ 1500 رسالة+نت لامحدود لمدة 30 يوم ', 2640, 'SABA224', 'SABA224', NULL, NULL, 'North'),
(6, '  نت لا محدود لمدة 2 يوم باقه تواصل نت 1', 960, 'SABA124', 'SABA124', NULL, NULL, 'North'),
(7, ' 800 دقيقه 1000 رساله لمدة 7 ايام باقه أمان الأسبوعية', 960, 'SABA114', 'SABA114', NULL, NULL, 'North'),
(8, ' 3000 دقيقة اتصال 3000 رسالة 30 يوم باقه أمان الشهرية', 2640, 'SABA214', 'SABA214', NULL, NULL, 'North'),
(9, 'باقه أمان لامحدود 60 يوم', 8000, 'SABA314', 'SABA314', NULL, NULL, 'North'),
(10, 'انتر ليالي - فوترة', 944, 'POS185', 'POS185', NULL, NULL, 'South'),
(11, 'انتر ليالي دفع مسبق', 944, 'PRE290', 'PRE290', NULL, NULL, 'South'),
(12, 'انتر 4 جيجا فورجي - فوترة', 1940, 'POS181', 'POS181', NULL, NULL, 'South'),
(13, 'سفري 8 ساعات فورجي - فوترة', 290, 'POS187', 'POS187', NULL, NULL, 'South'),
(14, 'سفري 4 ساعات فورجي - فوترة', 193, 'POS186', 'POS186', NULL, NULL, 'South'),
(15, 'هايبرد فورجي الشهرية- فوترة', 3350, 'POS188', 'POS188', NULL, NULL, 'South'),
(16, 'أنتر فورجي اليومية 1.5 جيجا- فوترة', 500, 'POS179', 'POS179', NULL, NULL, 'South'),
(17, 'أنتر فورجي الأسبوعية 2 جيجا- فوترة', 990, 'POS180', 'POS180', NULL, NULL, 'South'),
(18, 'انتر 6 جيجا فورجي فوتره', 2260, 'POS182', 'POS182', NULL, NULL, 'South'),
(19, 'انتر 7 جيجا فورجي فوتره', 3420, 'POS183', 'POS183', NULL, NULL, 'South'),
(20, 'انتر 12 جيجا فورجي فوتره', 5522, 'POS184', 'POS184', NULL, NULL, 'South'),
(21, 'انتر 4 جيجا فورجي- دفع مسبق', 1940, 'PRE286', 'PRE286', NULL, NULL, 'South'),
(22, 'سفري 8 ساعات فورجي - دفع مسبق', 290, 'PRE292', 'PRE292', NULL, NULL, 'South'),
(23, 'سفري 4 ساعات فورجي - دفع مسبق', 193, 'PRE291', 'PRE291', NULL, NULL, 'South'),
(24, 'هايبرد فورجي الاسبوعيه - دفع مسبق', 1400, 'PRE293', 'PRE293', NULL, NULL, 'South'),
(25, 'هايبرد فورجي الشهرية -دفع مسبق', 3350, 'PRE294', 'PRE294', NULL, NULL, 'South'),
(26, 'أنتر فورجي اليومية 1.5 جيجا- دفع مسبق', 500, 'PRE274', 'PRE284', NULL, NULL, 'South'),
(27, 'أنتر فورجي الأسبوعية 2 جيجا- دفع مسبق', 990, 'PRE285', 'PRE285', NULL, NULL, 'South'),
(28, 'انتر 6 جيجا فورجي دفع مسبق', 2260, 'PRE287', 'PRE287', NULL, NULL, 'South'),
(29, 'انتر 7 جيجا فورجي دفع مسبق', 3420, 'PRE288', 'PRE288', NULL, NULL, 'South'),
(30, 'انتر 12 جيجا فورجي دفع مسبق', 4520, 'PRE289', 'PRE289', NULL, NULL, 'South'),
(31, 'فوترة جي اس ام الشهرية', 1936, 'POS176', 'POS176', NULL, NULL, 'South'),
(32, 'فوترة واتساب بلاس الشهرية', 1573, 'POS175', 'POS175', NULL, NULL, 'South'),
(33, 'باقة جي اس ام الشهرية لجميع شبكات الجي اس ام', 1936, 'POS178', 'POS178', NULL, NULL, 'South'),
(34, 'دفع مسبق جي اس ام الشهرية', 1936, 'PRE283', 'PRE283', NULL, NULL, 'South'),
(35, 'دفع مسبق واتساب بلاس الشهرية', 1573, 'PRE282', 'PRE282', NULL, NULL, 'South'),
(36, 'دفع مسبق يابلاش 10 ايام', 847, 'PRE280', 'PRE280', NULL, NULL, 'South'),
(37, 'باقة واحد الاسبوعية- دفع مسبق لكل الشبكات', 811, 'PRE253', 'PRE253', NULL, NULL, 'South'),
(38, 'فوترة باقة واحد الشهرية لكل الشبكات', 1513, 'POS149', 'POS149', NULL, NULL, 'South'),
(39, 'دفع مسبق باقة واحد اليومية لكل الشبكات', 508, 'PRE251', 'PRE251', NULL, NULL, 'South'),
(40, 'دفع مسبق باقة واحد الشهرية لكل الشبكات', 1513, 'PRE252', 'PRE252', NULL, NULL, 'South'),
(41, 'فوترة 600 رسالة', 726, 'POS142', 'POS142', NULL, NULL, 'South'),
(42, 'فوترة 200 رسالة', 484, 'POS141', 'POS141', NULL, NULL, 'South'),
(43, 'فوترة سوبرنت 4', 4840, 'POS116', 'POS116', NULL, NULL, 'South'),
(44, 'فوترة سوبرنت3', 3025, 'POS114', 'POS114', NULL, NULL, 'South'),
(45, 'فوترة سوبرنت 2', 1815, 'POS113', 'POS113', NULL, NULL, 'South'),
(46, 'فوترة سوبرنت 1', 1210, 'POS112', 'POS112', NULL, NULL, 'South'),
(47, 'فوترة سوبرنت اليومية', 484, 'POS111', 'POS111', NULL, NULL, 'South'),
(48, 'فوترة تواصل الشهرية', 1997, 'POS126', 'POS126', NULL, NULL, 'South'),
(49, 'فوترة تواصل اكسترا', 1029, 'POS125', 'POS125', NULL, NULL, 'South'),
(50, 'فوترة فيسبوك بلاس الشهرية', 1210, 'POS124', 'POS124', NULL, NULL, 'South'),
(51, 'فوترة فيسبوك +تويتر الاسبوعية', 484, 'POS123', 'POS123', NULL, NULL, 'South'),
(52, 'باقة واتساب بلاس فوترة', 1210, 'POS177', 'POS177', NULL, NULL, 'South'),
(53, 'فوترة واتساب الأسبوعية', 484, 'POS121', 'POS121', NULL, NULL, 'South'),
(54, 'فوترة يابلاش سوبر بلاس الشهرية', 3025, 'POS134', 'POS134', NULL, NULL, 'South'),
(55, 'فوترة يابلاش كلام', 1210, 'POS132', 'POS132', NULL, NULL, 'South'),
(56, 'فوترة يابلاش الشهرية', 1210, 'POS131', 'POS131', NULL, NULL, 'South'),
(57, 'دفع مسبق جي إس إم الاسبوعية', 1004, 'PRE243', 'PRE243', NULL, NULL, 'South'),
(58, 'دفع مسبق 600 رسالة', 726, 'PRE242', 'PRE242', NULL, NULL, 'South'),
(59, 'دفع مسبق 200 رسالة', 484, 'PRE241', 'PRE241', NULL, NULL, 'South'),
(60, 'دفع مسبق سوبرنت 4- 4000 ميجا 30يوم', 4840, 'PRE216', 'PRE216', NULL, NULL, 'South'),
(61, 'دفع مسبق سوبرنت 3- 1024 ميجا 30 يوم', 3025, 'PRE214', 'PRE214', NULL, NULL, 'South'),
(62, 'دفع مسبق سوبرنت 2 - 500 ميجابايت 30 يوم', 1815, 'PRE213', 'PRE213', NULL, NULL, 'South'),
(63, 'دفع مسبق سوبرنت 1-250 ميجابايت 30 يوم', 1210, 'PRE212', 'PRE212', NULL, NULL, 'South'),
(64, 'دفع مسبق سوبرنت اليومية', 484, 'PRE211', 'PRE211', NULL, NULL, 'South'),
(65, 'دفع مسبق تواصل الشهرية- فيسبوك', 1997, 'PRE226', 'PRE226', NULL, NULL, 'South'),
(66, 'دفع مسبق تواصل اكسترا الشهرية', 1029, 'PRE225', 'PRE225', NULL, NULL, 'South'),
(67, 'دفع مسبق فيسبوك الشهرية', 1210, 'PRE224', 'PRE224', NULL, NULL, 'South'),
(68, 'دفع مسبق فيسبوك+تويتر', 484, 'PRE223', 'PRE223', NULL, NULL, 'South'),
(69, 'دفع مسبق واتساب الأسبوعية', 484, 'PRE221', 'PRE221', NULL, NULL, 'South'),
(70, 'دفع مسبق يابلاش كلام- 400 دقيقة- 30يوم', 1210, 'PRE236', 'PRE236', NULL, NULL, 'South'),
(71, 'دفع مسبق يابلاش سوبر بلاس', 3025, 'PRE235', 'PRE235', NULL, NULL, 'South'),
(72, 'دفع مسبق يابلاش الشهرية', 1210, 'PRE233', 'PRE233', NULL, NULL, 'South'),
(73, 'دفع مسبق يابلاش الاسبوعية', 484, 'PRE232', 'PRE232', NULL, NULL, 'South'),
(74, 'دفع مسبق يابلاش اليومية', 575, 'PRE281', 'PRE281', NULL, NULL, 'South');

-- --------------------------------------------------------

--
-- بنية الجدول `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('nUxRsHNwDusLhFTLL6R2kfVq7TwnmqDPZ0Zimm4T', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmRLVFJLS3VNQXFsUHZ6aGhuaUg2dWNnTWV1Y1RUcFZCWk84OURCSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMzoiaHR0cDovL2xvY2FsaG9zdDo4MS9hcHAiO319', 1757871440),
('UMNVfLKiBGLv4VnhX0a4dZdwGH1bIKGg7JbRC2LH', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZ1R4WE5nTTZWVFZWWkVPWHFyTEdYaENPWGJmVXhtSEpoa04yaGk1RCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODEvYXBwL29yZy8zL2FjY291bnRpbmcvY2FzaC1zYWxlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjA6e31zOjU1OiJsb2dpbl9hY2NvdW50c18zZGM3YTkxM2VmNWZkNGI4OTBlY2FiZTM0ODcwODU1NzNlMTZjZjgyIjtpOjE7czoyMjoicGFzc3dvcmRfaGFzaF9hY2NvdW50cyI7czo2MDoiJDJ5JDEyJEhSVXBtbTQzcFhsY0M1Mm9oci8xZmV4ZTN1MEZick9SOWtERlFKNXpPV1gyQmRLOEhsczhXIjt9', 1757871500);

-- --------------------------------------------------------

--
-- بنية الجدول `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `settings`
--

INSERT INTO `settings` (`id`, `group`, `name`, `locked`, `payload`, `created_at`, `updated_at`) VALUES
(1, 'email', 'mail_mailer', 0, '\"smtp\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(2, 'email', 'mail_host', 0, '\"0.0.0.0\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(3, 'email', 'mail_port', 0, '\"1025\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(4, 'email', 'mail_username', 0, '\"\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(5, 'email', 'mail_password', 0, '\"\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(6, 'email', 'mail_encryption', 0, '\"\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(7, 'email', 'mail_from_address', 0, '\"hello@example.com\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(8, 'email', 'mail_from_name', 0, '\"3x1\"', '2025-09-07 13:52:59', '2025-09-07 13:52:59'),
(9, 'account', 'transfer', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(10, 'account', 'sell_buy', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(11, 'account', 'comm_account', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(12, 'account', 'cashAcc_category', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(13, 'account', 'targetAcc_category', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(14, 'account', 'customerAcc_category', 0, '1', '2025-09-07 13:53:01', '2025-09-07 13:53:01'),
(15, 'recharge', 'Account_South', 0, '1', '2025-09-07 13:53:01', '2025-09-09 22:30:25'),
(16, 'recharge', 'Account_North', 0, '2', '2025-09-07 13:53:01', '2025-09-09 22:30:25'),
(17, 'recharge', 'rech_curreny', 0, '1', '2025-09-07 13:53:01', '2025-09-09 22:30:25'),
(18, 'recharge', 'cash_account', 0, '1', '2025-09-07 13:53:01', '2025-09-09 22:30:25'),
(19, 'sites', 'site_name', 0, '\"3x1\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(20, 'sites', 'site_description', 0, '\"Creative Solutions\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(21, 'sites', 'site_keywords', 0, '\"Graphics, Marketing, Programming\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(22, 'sites', 'site_profile', 0, '\"\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(23, 'sites', 'site_logo', 0, '\"\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(24, 'sites', 'site_author', 0, '\"Fady Mondy\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(25, 'sites', 'site_email', 0, '\"info@3x1.io\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(26, 'sites', 'site_phone', 0, '\"+201207860084\"', '2025-09-07 13:53:02', '2025-09-07 13:53:02'),
(27, 'sites', 'site_social', 0, '[]', '2025-09-07 13:53:02', '2025-09-07 13:53:02');

-- --------------------------------------------------------

--
-- بنية الجدول `stocks`
--

CREATE TABLE `stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `stock_docs`
--

CREATE TABLE `stock_docs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(191) DEFAULT NULL,
  `ref_id` varchar(191) DEFAULT NULL,
  `party_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `operation_type` tinyint(4) NOT NULL DEFAULT 1,
  `transaction_date` date NOT NULL,
  `transaction_type` varchar(191) DEFAULT NULL,
  `doc_status` tinyint(4) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `stock_docs`
--

INSERT INTO `stock_docs` (`id`, `location_id`, `description`, `ref_id`, `party_id`, `entity_id`, `user_id`, `operation_type`, `transaction_date`, `transaction_type`, `doc_status`, `created_at`, `updated_at`) VALUES
(1, 1, '500', NULL, NULL, 3, NULL, 1, '2025-09-11', NULL, 0, '2025-09-11 20:52:48', '2025-09-11 20:52:48'),
(2, 1, '500', NULL, NULL, 3, NULL, 1, '2025-09-12', NULL, 0, '2025-09-11 21:02:00', '2025-09-11 21:02:00');

-- --------------------------------------------------------

--
-- بنية الجدول `stock_doc_items`
--

CREATE TABLE `stock_doc_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stock_doc_id` bigint(20) UNSIGNED NOT NULL,
  `stock_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(8,2) NOT NULL DEFAULT 0.00,
  `cost` decimal(6,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) DEFAULT 0,
  `item_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `stock_locations`
--

CREATE TABLE `stock_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `discription` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `stock_locations`
--

INSERT INTO `stock_locations` (`id`, `created_at`, `updated_at`, `entity_id`, `account_id`, `name`, `discription`) VALUES
(1, '2025-09-11 20:50:20', '2025-09-11 20:50:20', 3, 7, 'زبادي', 'الشرعبي ');

-- --------------------------------------------------------

--
-- بنية الجدول `taxes`
--

CREATE TABLE `taxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rate` decimal(8,3) NOT NULL DEFAULT 0.000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `taxes`
--

INSERT INTO `taxes` (`id`, `name`, `entity_id`, `rate`, `created_at`, `updated_at`) VALUES
(1, 'احمد عادل على محسن الشرعبي', 3, 54000.000, '2025-09-11 20:53:18', '2025-09-11 20:53:18');

-- --------------------------------------------------------

--
-- بنية الجدول `team_invitations`
--

CREATE TABLE `team_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `role` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `team_user`
--

CREATE TABLE `team_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `team_user`
--

INSERT INTO `team_user` (`id`, `entity_id`, `account_id`, `role`, `created_at`, `updated_at`) VALUES
(1, 2, 1, NULL, '2025-09-07 14:14:10', '2025-09-07 14:14:10'),
(2, 3, 1, NULL, '2025-09-07 14:15:09', '2025-09-07 14:15:09'),
(3, 4, 2, NULL, '2025-09-07 16:23:08', '2025-09-07 16:23:08'),
(4, 5, 2, NULL, '2025-09-07 16:31:17', '2025-09-07 16:31:17'),
(5, 6, 2, NULL, '2025-09-07 16:33:53', '2025-09-07 16:33:53'),
(6, 7, 2, NULL, '2025-09-07 16:36:17', '2025-09-07 16:36:17'),
(7, 8, 3, NULL, '2025-09-07 19:54:53', '2025-09-07 19:54:53'),
(8, 12, 10, NULL, '2025-09-08 10:48:23', '2025-09-08 10:48:23'),
(9, 13, 11, NULL, '2025-09-08 17:05:57', '2025-09-08 17:05:57'),
(10, 14, 12, NULL, '2025-09-08 22:27:34', '2025-09-08 22:27:34'),
(11, 15, 13, NULL, '2025-09-09 10:39:24', '2025-09-09 10:39:24'),
(12, 16, 14, NULL, '2025-09-09 14:27:13', '2025-09-09 14:27:13'),
(13, 17, 15, NULL, '2025-09-10 13:53:13', '2025-09-10 13:53:13'),
(14, 18, 16, NULL, '2025-09-11 15:09:07', '2025-09-11 15:09:07'),
(15, 19, 14, NULL, '2025-09-11 21:11:25', '2025-09-11 21:11:25'),
(16, 20, 1, NULL, '2025-09-13 11:57:47', '2025-09-13 11:57:47'),
(17, 21, 15, NULL, '2025-09-13 12:10:07', '2025-09-13 12:10:07');

-- --------------------------------------------------------

--
-- بنية الجدول `template_has_roles`
--

CREATE TABLE `template_has_roles` (
  `template_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `trips_price`
--

CREATE TABLE `trips_price` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transportation_type` enum('plane','bus','car') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(191) NOT NULL DEFAULT 'USD',
  `duration_hours` decimal(5,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `departure_city_id` bigint(20) UNSIGNED NOT NULL,
  `destination_city_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `trip_booking`
--

CREATE TABLE `trip_booking` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_number` varchar(191) NOT NULL,
  `passenger_name` varchar(191) NOT NULL,
  `passport_number` varchar(191) NOT NULL,
  `phone_number` varchar(191) NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `total_price` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL,
  `pass_photo` varchar(191) DEFAULT NULL,
  `birth_date` datetime DEFAULT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `transfer_photo` varchar(191) DEFAULT NULL,
  `transfer_date` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `trip_passengers`
--

CREATE TABLE `trip_passengers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_booking_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `passport_number` varchar(191) NOT NULL,
  `phone_number` varchar(191) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `typables`
--

CREATE TABLE `typables` (
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `typables_id` bigint(20) UNSIGNED NOT NULL,
  `typables_type` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `types`
--

CREATE TABLE `types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `model_type` varchar(191) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `for` varchar(191) DEFAULT 'posts',
  `type` varchar(191) DEFAULT 'category',
  `name` varchar(191) NOT NULL,
  `key` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(191) DEFAULT NULL,
  `icon` varchar(191) DEFAULT NULL,
  `is_activated` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `types`
--

INSERT INTO `types` (`id`, `order`, `parent_id`, `model_type`, `model_id`, `for`, `type`, `name`, `key`, `description`, `color`, `icon`, `is_activated`, `created_at`, `updated_at`) VALUES
(1, 0, NULL, NULL, NULL, 'accounts', 'type', '{\"ar\":\"عميل\",\"en\":\"Customer\"}', 'customer', '{\"ar\":null}', '#1a4fd9', 'heroicon-c-user-group', 0, '2025-09-07 16:45:37', '2025-09-07 17:48:44'),
(2, 0, NULL, NULL, NULL, 'accounts', 'type', '{\"ar\":\"حساب\",\"en\":\"Account\"}', 'account', NULL, '#0a56d9', 'heroicon-c-user-circle', 1, '2025-09-07 16:45:37', '2025-09-07 16:45:37');

-- --------------------------------------------------------

--
-- بنية الجدول `types_metas`
--

CREATE TABLE `types_metas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `model_type` varchar(191) DEFAULT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(191) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `destroyed_at` datetime DEFAULT NULL,
  `security_level` tinyint(4) NOT NULL DEFAULT 1,
  `user_type` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `entity_id`, `destroyed_at`, `security_level`, `user_type`) VALUES
(1, 'system', 'admin@travelsystem.com', NULL, '$2y$12$9C1FArB49cBiC/mBwcGkOOUZgq/8wUGUBjOP5ZSmM2b1U5KHZFtmW', NULL, '2025-09-07 14:00:49', '2025-09-07 14:00:49', 1, NULL, 1, 3),
(2, 'Admin', 'admin@madadsoft.com', NULL, '$2y$12$6CkxkQN6C3dUpa3yoDvVn.rmwZnyJ6DnOfAzGrGSfD2F6/yrUrACm', 'rqfJP2Lkyn2PEQspHTN1gf3KIly8Xape8GFxd0KC50lakwsgWyz95q5UBdx1', '2025-09-07 16:43:31', '2025-09-07 16:43:31', NULL, NULL, 1, 0),
(3, 'Admin MadadSoft', 'madadsoft@soft.com', NULL, '$2y$12$Uj2M3pGtVYB0wl0YDYHgzum2NRg2LYuldE4M/u4aKfJ/0okpsIl3W', 'OUSVuX2AZVugOtsFthB1H8ZMCbDN7Gwv1zsoihyZvh7i8R7Xdtze6ysZAL9p', '2025-09-09 21:50:52', '2025-09-09 21:50:52', NULL, NULL, 1, 0);

-- --------------------------------------------------------

--
-- بنية الجدول `user_has_notifications`
--

CREATE TABLE `user_has_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(191) DEFAULT 'pusher',
  `provider_token` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `template_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` text NOT NULL,
  `description` text DEFAULT NULL,
  `url` varchar(191) DEFAULT NULL,
  `icon` varchar(191) DEFAULT 'heroicon-o-check-circle',
  `type` varchar(191) DEFAULT 'success',
  `privacy` varchar(191) DEFAULT 'public',
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `user_read_notifications`
--

CREATE TABLE `user_read_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `notification_id` bigint(20) UNSIGNED NOT NULL,
  `read` tinyint(1) NOT NULL DEFAULT 0,
  `open` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `wallets_commition_setting`
--

CREATE TABLE `wallets_commition_setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `min_amount` double DEFAULT 0,
  `max_amount` double DEFAULT 0,
  `com_amount` double DEFAULT 0,
  `notes` longtext DEFAULT NULL,
  `comm_wallet_ballance` double DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `wallet_transaction`
--

CREATE TABLE `wallet_transaction` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `payable_type` varchar(191) NOT NULL,
  `payable_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('deposit','withdraw') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `confirmed` tinyint(1) NOT NULL DEFAULT 1,
  `wallet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_wallet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `recipient_wallet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency_code` varchar(3) NOT NULL,
  `purpose` varchar(191) DEFAULT NULL,
  `status` enum('pending','completed','failed') NOT NULL DEFAULT 'pending',
  `transaction_type` enum('transfer','deposit','withdrawal','recharge') NOT NULL DEFAULT 'transfer',
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `reference_number` varchar(191) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `whatsapp_accounts`
--

CREATE TABLE `whatsapp_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `session_name` varchar(191) NOT NULL,
  `phone_number` varchar(191) DEFAULT NULL,
  `status` enum('pending','qr_issued','authenticated','ready','logged_out','error') NOT NULL DEFAULT 'pending',
  `device_meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`device_meta`)),
  `last_qr_issued_at` timestamp NULL DEFAULT NULL,
  `last_status_change_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `whatsapp_accounts`
--

INSERT INTO `whatsapp_accounts` (`id`, `entity_id`, `session_name`, `phone_number`, `status`, `device_meta`, `last_qr_issued_at`, `last_status_change_at`, `created_at`, `updated_at`) VALUES
(1, 21, 'e_15__wa_1', NULL, 'pending', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `whats_transfers`
--

CREATE TABLE `whats_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `from_contact` varchar(191) DEFAULT NULL,
  `whats_account` varchar(191) DEFAULT NULL,
  `amount` decimal(10,3) NOT NULL DEFAULT 0.000,
  `rec_name` varchar(191) DEFAULT NULL,
  `rec_mobile` varchar(191) DEFAULT NULL,
  `sender_name` varchar(191) DEFAULT NULL,
  `target` varchar(191) DEFAULT NULL,
  `currency` varchar(191) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `note` varchar(191) DEFAULT NULL,
  `org_msg` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `whats_transfers`
--

INSERT INTO `whats_transfers` (`id`, `entity_id`, `from_contact`, `whats_account`, `amount`, `rec_name`, `rec_mobile`, `sender_name`, `target`, `currency`, `city`, `note`, `org_msg`, `created_at`, `updated_at`, `status`) VALUES
(1, 3, 'احمد عادل علي محسن الشرعبي', NULL, 28000.000, 'احمد الشرعبي الشرعبي احمد', '777277125', '777277125', 'النجم', 'ريال', 'صنعاء', 'عليا', NULL, '2025-09-08 16:50:31', '2025-09-09 18:49:35', 1),
(2, 16, 'الشرعبي', NULL, 75000.000, 'احمد عادل الشرعبي الشرعبي ', '777277125', 'احمد عادل الشرعبي الشرعبي ', 'نجم', 'ريال', 'ار=ي', NULL, NULL, '2025-09-09 14:30:18', '2025-09-09 14:30:18', 1),
(3, 3, 'الشرغبي ', NULL, 15000.000, 'احمد الشرعبي الشرعبي احمد', '777277125', 'الشرعي صالح على بوريان ', 'النجم', 'ريال', 'صنعاء', 'عليا', NULL, '2025-09-09 18:52:16', '2025-09-09 18:52:16', 1),
(4, 3, 'احمد عادل علي محسن الشرعبي', NULL, 8000.000, 'احمد الشرعبي الشرعبي احمد', '777277125', 'الشرعي صالح على بوريان ', 'النجم', 'ريال', 'صنعاء', 'عليا', NULL, '2025-09-09 18:52:37', '2025-09-09 18:52:37', 0),
(5, 16, 'حسان الشهاري', NULL, 77000.000, 'حسان الشهاري', '77000', '77000', 'النجم', 'ريال', 'صنعاء', 'عليا', NULL, '2025-09-09 18:54:28', '2025-09-09 18:54:28', 1),
(7, 3, '775550494', 'acc-1', 1500.500, 'أحمد', '770000000', 'سالم', 'صنعاء', 'YER', 'صنعاء', 'اختبار', 'رسالة أصلية', '2025-09-11 17:18:23', '2025-09-11 17:18:23', 1),
(8, 18, '775550494', 'acc-1', 8000.000, 'أحمد', '770000000', 'سالم', 'صنعاء', 'YER', 'صنعاء', 'تعديل فقط', 'رسالة أصلية', '2025-09-11 17:19:01', '2025-09-11 17:22:11', 1),
(9, 18, 'عاطف ', NULL, 90000.000, 'عاطف علي علي علي علي ', '777125771', 'علي علي علي علي علي', 'نجم', 'ريل', 'يمن', 'انا لي', NULL, '2025-09-11 21:04:59', '2025-09-11 21:04:59', 1),
(10, 19, 'الشرعبي ', NULL, 8000.000, 'الشرعبي صاحلي عصي  تيت', '777277125', 'الشرعبي صلحي علي علي', 'نجم', 'العمله', 'عليا', 'تعديل فقط', NULL, '2025-09-11 21:13:01', '2025-09-11 21:28:00', 0),
(11, 19, 'حسان الشهري بضبط ', NULL, 5000.000, 'حسان الشهري بضبط ', '777277125', 'حسان الشهري بضبط ', 'النجم', 'سعودي', 'صنعاء', 'علسا', NULL, '2025-09-11 21:25:22', '2025-09-11 21:25:22', 0),
(12, 18, '775550494', 'acc-1', 1500.500, 'أحمد', '770000000', 'سالم', 'صنعاء', 'YER', 'صنعاء', 'اختبار', 'رسالة أصلية', '2025-09-13 11:45:31', '2025-09-13 11:45:31', 1),
(13, 18, '775550494', 'acc-1', 1500.500, 'أحمد', '770000000', 'سالم', 'صنعاء', NULL, 'صنعاء', 'اختبار', 'رسالة أصلية', '2025-09-13 11:45:54', '2025-09-13 11:45:54', 1),
(14, 18, '775550494', 'acc-1', 1500.500, 'أحمد', '770000000', 'سالم', 'صنعاء', 'YER', 'صنعاء', 'اختبار', 'رسالة أصلية', '2025-09-13 11:48:33', '2025-09-13 11:48:33', 1),
(15, 17, 'احمد عادل علي محسن الشرعبي', NULL, 250000.000, 'نور الدين نور الدين', '777277125', 'نورد الدين نورد الديم', 'النجم', 'ريال', 'ص', 'عل', NULL, '2025-09-13 12:06:17', '2025-09-13 12:06:17', 1),
(16, 21, 'بدر الدين على النعماني ', NULL, 80000.000, 'بدر الدين على النعماني ', '777277125', 'بدر الدين على النعماني ', 'النجم', 'ريال', 'عليا', 'عليا', NULL, '2025-09-13 12:11:26', '2025-09-13 12:11:26', 0),
(17, 17, 'الشرعبي علي علي الشرعبي', '777077055', 15005.000, 'الشرعبي علي علي', '770000000', 'الشرعبي علي علي', 'صنعاء', 'YER', 'صنعاء', 'اختبار', 'رسالة أصلية', '2025-09-13 12:45:18', '2025-09-13 12:45:18', 1);

-- --------------------------------------------------------

--
-- بنية الجدول `why_offers`
--

CREATE TABLE `why_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `internet` varchar(191) DEFAULT NULL,
  `messages` int(11) DEFAULT NULL,
  `calls` int(11) DEFAULT NULL,
  `unit_price` decimal(5,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unified_code` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `why_offers`
--

INSERT INTO `why_offers` (`id`, `name`, `price`, `internet`, `messages`, `calls`, `unit_price`, `quantity`, `unified_code`, `created_at`, `updated_at`) VALUES
(1, 'فئة 6000 ريال', 7260.00, NULL, NULL, NULL, 1.21, 6000, 95, NULL, NULL),
(2, 'باقة كرم 60 يوم', 2420.00, NULL, 250, 1000, 1.21, 2000, 94, NULL, NULL),
(3, 'باقة كرم 45 يوم', 1089.00, NULL, 109, 500, 1.21, 900, 93, NULL, NULL),
(4, 'باقة كرم 30 يوم', 605.00, NULL, 50, 250, 1.21, 500, 92, NULL, NULL),
(5, 'باقة كرم 7 ايام', 303.00, NULL, 20, 100, 1.21, 250, 91, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `yemen_net_offers`
--

CREATE TABLE `yemen_net_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `offer_line_type` varchar(191) NOT NULL,
  `offer_much_GB` varchar(191) NOT NULL,
  `offer_price` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `yemen_net_offers`
--

INSERT INTO `yemen_net_offers` (`id`, `offer_line_type`, `offer_much_GB`, `offer_price`, `created_at`, `updated_at`) VALUES
(1, '1M', '10GB', '1575', NULL, NULL),
(2, '1M', '24GB', '3150', NULL, NULL),
(3, '1M', '100GB', '10500', NULL, NULL),
(4, '2M', '24GB', '2520', NULL, NULL),
(5, '2M', '50GB', '4750', NULL, NULL),
(6, '2M', '188GB', '15570', NULL, NULL),
(7, '4M', '66GB', '6930', NULL, NULL),
(8, '4M', '280GB', '26250', NULL, NULL),
(9, '4M', '480GB', '39900', NULL, NULL),
(10, '8M', '120GB', '12600', NULL, NULL),
(11, '8M', '420GB', '39375', NULL, NULL),
(12, '8M', '720GB', '59850', NULL, NULL),
(13, '4G', '15GB', '2400', NULL, NULL),
(14, '4G', '25GB', '4000', NULL, NULL),
(15, '4G', '60GB', '8000', NULL, NULL),
(16, '4G', '130GB', '16000', NULL, NULL),
(17, '4G', '250GB', '26000', NULL, NULL),
(18, '4G', '500GB', '46000', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `you_offers`
--

CREATE TABLE `you_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` int(11) NOT NULL,
  `unified_code` varchar(191) DEFAULT NULL,
  `fueture` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `you_offers`
--

INSERT INTO `you_offers` (`id`, `name`, `price`, `unified_code`, `fueture`, `created_at`, `updated_at`) VALUES
(1, 'باقه السعر الموحد سمارت فورجي الاسبوعيه', 2251, 'Smart4Giga_4G_PRE', '4 جيجا', NULL, NULL),
(2, 'باقه السعر الموحد سمارت فورجي اليةمية', 1827, 'Smart3Giga_4G_PRE', '3 جيجا', NULL, NULL),
(3, 'وفر 9 جيجا فورجي', 3485, 'Waffer_9G_4G_PRE', '9 جيجا', NULL, NULL),
(4, ' مكس 30 جيجا فورجي ', 14714, 'Mix30Giga4G_PRE', '30جيجا 350 اتصال  350رسالة   ', NULL, NULL),
(5, 'باقة سوا 300 السعر الموحد', 2904, 'Sawa_300_PRE', '500 net- 300  sms- 300 call', NULL, NULL),
(6, 'باقات هلال 3جيجا فورجي', 700, 'Helal3Giga4G_PRE', '3 جيجا', NULL, NULL),
(7, 'باقة هلال 2جيجا فورجي', 500, 'Helal2Giga4G_PRE', '2 جيجا', NULL, NULL),
(8, 'باقة هلال 1جيجا فورجي', 300, 'Helal1Giga4G_PRE', '1 جيجا', NULL, NULL),
(9, 'باقه السعر الموحد 4 جيجا فورجي', 2904, 'Mix_4GB_4G_PRE', ' 2 جيجا +2جيجا من 2 حتي 12\n                  +200_sms\n                 +300_call ', NULL, NULL),
(10, 'باقة السعر الموحد مكس 5000', 4901, 'Mix_5000_PRE', '+800 sma +1000شبكة +200 يو 700ميجا', NULL, NULL),
(11, 'باقة السعر الموحد مكس 10000', 9862, 'Mix_10000_PRE', ' +1000 sms+2000شبكة +450يو 1000 ميجا', NULL, NULL),
(12, 'باقة السعر الموحد فورجي ماكس 5جيجا', 5445, 'Mix_5Giga_4G_PRE', ' net +100 Sms +500شبكة +100يو 5 جيجا', NULL, NULL),
(13, 'باقة السعر الموحد فورجي ماكس 12جيجا', 9874, 'Mix_12Giga_4G_PRE', ' +200sms + 500شبكله +100يو 12 جيجا', NULL, NULL),
(14, 'مكس 6 جيجا فورجي (30 يوم)', 3412, 'Mix_6GB_4G_PRE', '6 جيجا\n                +sms 120 رسالة\n                call 120 دقيقة', NULL, NULL),
(15, 'مكس 1.5 جيجا فورجي( 72 ساعة )', 962, 'Mix_1.5GB_4G_PRE', '1.5 جيجا\n                sms 90 رسالة\n                call 90 دقيقة', NULL, NULL),
(16, 'سمارت 8 جيجا فورجي( 30 يوم)', 3485, 'Smart_8GB_4G_PRE', '8 جيجا', NULL, NULL),
(17, 'سمارت 5 جيجا فورجي (14 يوم)', 2420, 'Smart_5GB_4G_PRE', '5 جيجا', NULL, NULL),
(18, 'سمارت  1 جيجا فورجي (48 ساعة)', 484, 'Smart_1GB_4G_PRE', '1 جيجا', NULL, NULL),
(19, 'سمارت 0.5 جيجا فورجي (24 ساعة )', 266, 'Smart_0.5GB_4G_PRE', '0.5 جيجا', NULL, NULL),
(20, 'مكس الاسبوعية', 496, 'PREWeeklyMix', '100 ميجا\n                sms 50 رسالة\n                call 75 دقيقة', NULL, NULL),
(21, 'واتساب بلاحدود', 484, 'PREWhatsApp', 'واتساب بلاحدود', NULL, NULL),
(22, 'دفع مسبق - 188 ميجابايت', 1210, 'PRESN188MB', '188 ميجابايت', NULL, NULL),
(23, 'مكس (600 دقيقة - 700 رسالة - 300 ميجا ) دفع مسبق', 2420, 'PREMIX600', '300 ميجا+300\n                sms 600 رسالة\n                call 600 دقيقة', NULL, NULL),
(24, 'مكس (300دقيقة 400 رسالة 100 ميجا ) دفع مسبق', 1250, 'PREMIX300', '100 ميجا+200\n                sms 300 رسالة\n                call 300دقيقة', NULL, NULL),
(25, 'سوا250 دقيقة300 رسالة الشهرية', 1815, 'Sawa_250_PRE', ' sms 300 رسالة\n                call 250', NULL, NULL),
(26, 'فوترة 500 ميجا', 1210, 'POSSN250MB', '500 ميجا', NULL, NULL),
(27, 'باقة 2 جيجاالأسبوعية', 1210, 'WeeklyPRE2GB', '2 جيجا', NULL, NULL),
(28, 'مكالمات 600 دقيقة الأسبوعية', 1004, 'WeeklyPRE600Min', '600 دقيقه', NULL, NULL),
(29, 'باقة رسايل 750 رسالة', 1210, 'PRE_750_SMS', '750 رسالة', NULL, NULL),
(30, 'توفير اليومية', 12, 'PRETawfeer', '50 ميجا\n                 sms20 رسالة\n                 call 150 دقيقة', NULL, NULL),
(31, 'مكالمات 400 دقيقة', 1210, 'PRE400Min', '400 دقيقة', NULL, NULL),
(32, 'مكس بلس', 1513, 'PREMIXPLUS', '200ميجا\n                sms-200\n                call 200 دقيقه', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `y_m_catograys`
--

CREATE TABLE `y_m_catograys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Cat_num` varchar(191) NOT NULL,
  `Cat_price` varchar(191) NOT NULL,
  `Cat_Validity_period` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `y_m_catograys`
--

INSERT INTO `y_m_catograys` (`id`, `Cat_num`, `Cat_price`, `Cat_Validity_period`, `created_at`, `updated_at`) VALUES
(1, '200', '242', '8 أيام', NULL, NULL),
(2, '400', '484', '16 أيام', NULL, NULL),
(3, '600', '726', '24 أيام', NULL, NULL),
(4, '800', '968', '32 أيام', NULL, NULL),
(5, '1000', '1210', '40 أيام', NULL, NULL),
(6, '1200', '1452', '48 أيام', NULL, NULL),
(7, '2200', '2662', '88 أيام', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `_operation_bill_ballanc`
--

CREATE TABLE `_operation_bill_ballanc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Op_type` varchar(191) NOT NULL,
  `Op_resultCode` varchar(191) NOT NULL,
  `Op_resultDesc` varchar(191) NOT NULL,
  `mobile` varchar(191) NOT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  `remainAmount` decimal(8,2) DEFAULT NULL,
  `mobileType` int(11) DEFAULT NULL,
  `Op_sequenceId` varchar(191) DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `Op_transid` varchar(191) DEFAULT NULL,
  `Op_ref_id` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `Account_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_username_unique` (`username`),
  ADD KEY `accounts_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `aden_net`
--
ALTER TABLE `aden_net`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_bookable_type_bookable_id_index` (`bookable_type`,`bookable_id`),
  ADD KEY `bookings_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `booking_condation`
--
ALTER TABLE `booking_condation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_condation_entity_id_foreign` (`entity_id`),
  ADD KEY `booking_condation_hall_id_foreign` (`hall_id`),
  ADD KEY `booking_condation_insurance_foreign` (`insurance`);

--
-- Indexes for table `booking_price`
--
ALTER TABLE `booking_price`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_price_entity_id_foreign` (`entity_id`),
  ADD KEY `booking_price_hall_id_foreign` (`hall_id`);

--
-- Indexes for table `booking_user_tbl`
--
ALTER TABLE `booking_user_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_user_tbl_clinic_id_foreign` (`clinic_id`),
  ADD KEY `booking_user_tbl_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `citiys`
--
ALTER TABLE `citiys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `citiys_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `clinic_tbl`
--
ALTER TABLE `clinic_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clinic_tbl_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `cln_booking_tbl`
--
ALTER TABLE `cln_booking_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cln_booking_tbl_entity_id_foreign` (`entity_id`),
  ADD KEY `cln_booking_tbl_clinic_id_foreign` (`clinic_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `companies_user_id_foreign` (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `entity_mobile_contact_unique` (`entity_id`,`mobile`),
  ADD KEY `contacts_account_id_foreign` (`account_id`);

--
-- Indexes for table `credentials`
--
ALTER TABLE `credentials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credentials_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `customer_multi_wallet`
--
ALTER TABLE `customer_multi_wallet`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_multi_wallet_user_id_currency_id_unique` (`user_id`,`currency_id`),
  ADD UNIQUE KEY `customer_multi_wallet_wallet_id_unique` (`wallet_id`),
  ADD KEY `customer_multi_wallet_currency_id_foreign` (`currency_id`),
  ADD KEY `customer_multi_wallet_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `customer_wallet`
--
ALTER TABLE `customer_wallet`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_wallet_mobile_unique` (`mobile`),
  ADD KEY `customer_wallet_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `device_licenses`
--
ALTER TABLE `device_licenses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `device_licenses_account_id_device_uid_unique` (`account_id`,`device_uid`),
  ADD KEY `device_licenses_status_index` (`status`);

--
-- Indexes for table `eventtype`
--
ALTER TABLE `eventtype`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eventtype_entity_id_foreign` (`entity_id`),
  ADD KEY `eventtype_hall_id_foreign` (`hall_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `halls_tbl`
--
ALTER TABLE `halls_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `halls_tbl_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `hall_bookings`
--
ALTER TABLE `hall_bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hall_bookings_booking_number_unique` (`booking_number`),
  ADD KEY `hall_bookings_hall_id_foreign` (`hall_id`),
  ADD KEY `hall_bookings_event_type_id_foreign` (`event_type_id`),
  ADD KEY `hall_bookings_entity_id_foreign` (`entity_id`),
  ADD KEY `hall_bookings_insurance_type_foreign` (`insurance_type`);

--
-- Indexes for table `ifrs_accounts`
--
ALTER TABLE `ifrs_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_name_entity_unique` (`entity_id`,`name`),
  ADD KEY `ifrs_accounts_category_id_foreign` (`category_id`),
  ADD KEY `ifrs_accounts_currency_id_foreign` (`currency_id`);

--
-- Indexes for table `ifrs_applied_vats`
--
ALTER TABLE `ifrs_applied_vats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_applied_vats_vat_id_foreign` (`vat_id`),
  ADD KEY `ifrs_applied_vats_line_item_id_foreign` (`line_item_id`);

--
-- Indexes for table `ifrs_assignments`
--
ALTER TABLE `ifrs_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_assignments_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_assignments_transaction_id_foreign` (`transaction_id`),
  ADD KEY `ifrs_assignments_forex_account_id_foreign` (`forex_account_id`);

--
-- Indexes for table `ifrs_balances`
--
ALTER TABLE `ifrs_balances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_balances_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_balances_currency_id_foreign` (`currency_id`),
  ADD KEY `ifrs_balances_exchange_rate_id_foreign` (`exchange_rate_id`),
  ADD KEY `ifrs_balances_account_id_foreign` (`account_id`),
  ADD KEY `ifrs_balances_reporting_period_id_foreign` (`reporting_period_id`);

--
-- Indexes for table `ifrs_categories`
--
ALTER TABLE `ifrs_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_categories_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `ifrs_closing_rates`
--
ALTER TABLE `ifrs_closing_rates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_closing_rates_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_closing_rates_reporting_period_id_foreign` (`reporting_period_id`),
  ADD KEY `ifrs_closing_rates_exchange_rate_id_foreign` (`exchange_rate_id`);

--
-- Indexes for table `ifrs_closing_transactions`
--
ALTER TABLE `ifrs_closing_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_closing_transactions_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_closing_transactions_reporting_period_id_foreign` (`reporting_period_id`),
  ADD KEY `ifrs_closing_transactions_transaction_id_foreign` (`transaction_id`),
  ADD KEY `ifrs_closing_transactions_currency_id_foreign` (`currency_id`);

--
-- Indexes for table `ifrs_currencies`
--
ALTER TABLE `ifrs_currencies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_currencies_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `ifrs_entities`
--
ALTER TABLE `ifrs_entities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_entities_parent_id_foreign` (`parent_id`),
  ADD KEY `ifrs_entities_account_id_foreign` (`account_id`);

--
-- Indexes for table `ifrs_exchange_rates`
--
ALTER TABLE `ifrs_exchange_rates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_exchange_rates_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_exchange_rates_currency_id_foreign` (`currency_id`);

--
-- Indexes for table `ifrs_ledgers`
--
ALTER TABLE `ifrs_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_ledgers_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_ledgers_currency_id_foreign` (`currency_id`),
  ADD KEY `ifrs_ledgers_vat_id_foreign` (`vat_id`),
  ADD KEY `ifrs_ledgers_transaction_id_foreign` (`transaction_id`),
  ADD KEY `ifrs_ledgers_post_account_foreign` (`post_account`),
  ADD KEY `ifrs_ledgers_folio_account_foreign` (`folio_account`),
  ADD KEY `ifrs_ledgers_line_item_id_foreign` (`line_item_id`);

--
-- Indexes for table `ifrs_line_items`
--
ALTER TABLE `ifrs_line_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_line_items_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_line_items_account_id_foreign` (`account_id`),
  ADD KEY `ifrs_line_items_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `ifrs_recycled_objects`
--
ALTER TABLE `ifrs_recycled_objects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_recycled_objects_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_recycled_objects_user_id_foreign` (`user_id`);

--
-- Indexes for table `ifrs_reporting_periods`
--
ALTER TABLE `ifrs_reporting_periods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_reporting_periods_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `ifrs_transactions`
--
ALTER TABLE `ifrs_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_transactions_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_transactions_currency_id_foreign` (`currency_id`),
  ADD KEY `ifrs_transactions_exchange_rate_id_foreign` (`exchange_rate_id`),
  ADD KEY `ifrs_transactions_account_id_foreign` (`account_id`);

--
-- Indexes for table `ifrs_vats`
--
ALTER TABLE `ifrs_vats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ifrs_vats_entity_id_foreign` (`entity_id`),
  ADD KEY `ifrs_vats_account_id_foreign` (`account_id`);

--
-- Indexes for table `insurance`
--
ALTER TABLE `insurance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `insurance_hall_id_foreign` (`hall_id`),
  ADD KEY `insurance_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoices_party_id_foreign` (`party_id`),
  ADD KEY `invoices_stock_doc_id_foreign` (`stock_doc_id`),
  ADD KEY `invoices_transaction_id_foreign` (`transaction_id`),
  ADD KEY `invoices_currency_id_foreign` (`currency_id`),
  ADD KEY `invoices_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_id` (`invoice_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_category_id_foreign` (`category_id`),
  ADD KEY `items_metric_id_foreign` (`metric_id`),
  ADD KEY `items_entity_id_foreign` (`entity_id`),
  ADD KEY `items_user_id_foreign` (`user_id`);

--
-- Indexes for table `item_categories`
--
ALTER TABLE `item_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_categories_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `item_skus`
--
ALTER TABLE `item_skus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item_skus_code_unique` (`code`),
  ADD KEY `item_skus_item_id_foreign` (`item_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `license_requests`
--
ALTER TABLE `license_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `license_requests_account_id_device_uid_index` (`account_id`,`device_uid`),
  ADD KEY `license_requests_status_index` (`status`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_order_column_index` (`order_column`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menus_key_unique` (`key`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `metrics`
--
ALTER TABLE `metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `metrics_entity_id_foreign` (`entity_id`),
  ADD KEY `metrics_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`entity_id`,`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  ADD KEY `model_has_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `model_has_permissions_team_foreign_key_index` (`entity_id`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`entity_id`,`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  ADD KEY `model_has_roles_role_id_foreign` (`role_id`),
  ADD KEY `model_has_roles_team_foreign_key_index` (`entity_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `notifications_logs`
--
ALTER TABLE `notifications_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications_templates`
--
ALTER TABLE `notifications_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notifications_templates_key_unique` (`key`);

--
-- Indexes for table `ntrips`
--
ALTER TABLE `ntrips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ntrips_departure_city_id_foreign` (`departure_city_id`),
  ADD KEY `ntrips_destination_city_id_foreign` (`destination_city_id`),
  ADD KEY `ntrips_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parties`
--
ALTER TABLE `parties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parties_taxno_unique` (`taxNo`),
  ADD KEY `parties_account_id_foreign` (`account_id`),
  ADD KEY `parties_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plans_slug_unique` (`slug`);

--
-- Indexes for table `processed_messages`
--
ALTER TABLE `processed_messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `processed_messages_external_id_unique` (`external_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_entity_id_name_guard_name_unique` (`entity_id`,`name`,`guard_name`),
  ADD KEY `roles_team_foreign_key_index` (`entity_id`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sabaphone_models`
--
ALTER TABLE `sabaphone_models`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_group_name_unique` (`group`,`name`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stocks_item_id_location_id_unique` (`item_id`,`location_id`),
  ADD KEY `stocks_entity_id_foreign` (`entity_id`),
  ADD KEY `stocks_user_id_foreign` (`user_id`),
  ADD KEY `stocks_location_id_foreign` (`location_id`);

--
-- Indexes for table `stock_docs`
--
ALTER TABLE `stock_docs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_docs_party_id_foreign` (`party_id`),
  ADD KEY `stock_docs_entity_id_foreign` (`entity_id`),
  ADD KEY `stock_docs_user_id_foreign` (`user_id`);

--
-- Indexes for table `stock_doc_items`
--
ALTER TABLE `stock_doc_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_id` (`stock_doc_id`),
  ADD KEY `stock_doc_items_item_id_foreign` (`item_id`),
  ADD KEY `stock_doc_items_stock_id_foreign` (`stock_id`);

--
-- Indexes for table `stock_locations`
--
ALTER TABLE `stock_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_locations_account_id_foreign` (`account_id`),
  ADD KEY `stock_locations_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `taxes_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `team_invitations`
--
ALTER TABLE `team_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_invitations_entity_id_email_unique` (`entity_id`,`email`);

--
-- Indexes for table `team_user`
--
ALTER TABLE `team_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_user_entity_id_account_id_unique` (`entity_id`,`account_id`),
  ADD KEY `team_user_account_id_foreign` (`account_id`);

--
-- Indexes for table `trips_price`
--
ALTER TABLE `trips_price`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trips_price_departure_city_id_foreign` (`departure_city_id`),
  ADD KEY `trips_price_destination_city_id_foreign` (`destination_city_id`),
  ADD KEY `trips_price_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `trip_booking`
--
ALTER TABLE `trip_booking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trip_booking_booking_number_unique` (`booking_number`),
  ADD KEY `trip_booking_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_booking_user_id_foreign` (`user_id`),
  ADD KEY `trip_booking_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `trip_passengers`
--
ALTER TABLE `trip_passengers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_passengers_trip_booking_id_foreign` (`trip_booking_id`);

--
-- Indexes for table `typables`
--
ALTER TABLE `typables`
  ADD KEY `typables_type_id_foreign` (`type_id`);

--
-- Indexes for table `types`
--
ALTER TABLE `types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `types_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `types_metas`
--
ALTER TABLE `types_metas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `types_metas_type_id_foreign` (`type_id`),
  ADD KEY `types_metas_key_index` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_has_notifications`
--
ALTER TABLE `user_has_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_template_id_foreign` (`template_id`);

--
-- Indexes for table `user_read_notifications`
--
ALTER TABLE `user_read_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_read_notifications_notification_id_foreign` (`notification_id`);

--
-- Indexes for table `wallets_commition_setting`
--
ALTER TABLE `wallets_commition_setting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wallets_commition_setting_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallet_transaction_uuid_unique` (`uuid`),
  ADD KEY `wallet_transaction_payable_type_payable_id_index` (`payable_type`,`payable_id`),
  ADD KEY `wallet_transaction_wallet_id_foreign` (`wallet_id`),
  ADD KEY `wallet_transaction_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `whatsapp_accounts`
--
ALTER TABLE `whatsapp_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `whatsapp_accounts_session_name_unique` (`session_name`),
  ADD UNIQUE KEY `whatsapp_accounts_phone_number_unique` (`phone_number`),
  ADD KEY `whatsapp_accounts_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `whats_transfers`
--
ALTER TABLE `whats_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `whats_transfers_entity_id_foreign` (`entity_id`);

--
-- Indexes for table `why_offers`
--
ALTER TABLE `why_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yemen_net_offers`
--
ALTER TABLE `yemen_net_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `you_offers`
--
ALTER TABLE `you_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `y_m_catograys`
--
ALTER TABLE `y_m_catograys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `_operation_bill_ballanc`
--
ALTER TABLE `_operation_bill_ballanc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `_operation_bill_ballanc_entity_id_foreign` (`entity_id`),
  ADD KEY `_operation_bill_ballanc_account_id_foreign` (`Account_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `aden_net`
--
ALTER TABLE `aden_net`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_condation`
--
ALTER TABLE `booking_condation`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_price`
--
ALTER TABLE `booking_price`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_user_tbl`
--
ALTER TABLE `booking_user_tbl`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `citiys`
--
ALTER TABLE `citiys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `clinic_tbl`
--
ALTER TABLE `clinic_tbl`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cln_booking_tbl`
--
ALTER TABLE `cln_booking_tbl`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `credentials`
--
ALTER TABLE `credentials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_multi_wallet`
--
ALTER TABLE `customer_multi_wallet`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_wallet`
--
ALTER TABLE `customer_wallet`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `device_licenses`
--
ALTER TABLE `device_licenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `eventtype`
--
ALTER TABLE `eventtype`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `halls_tbl`
--
ALTER TABLE `halls_tbl`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hall_bookings`
--
ALTER TABLE `hall_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_accounts`
--
ALTER TABLE `ifrs_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `ifrs_applied_vats`
--
ALTER TABLE `ifrs_applied_vats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_assignments`
--
ALTER TABLE `ifrs_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_balances`
--
ALTER TABLE `ifrs_balances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_categories`
--
ALTER TABLE `ifrs_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `ifrs_closing_rates`
--
ALTER TABLE `ifrs_closing_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_closing_transactions`
--
ALTER TABLE `ifrs_closing_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_currencies`
--
ALTER TABLE `ifrs_currencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ifrs_entities`
--
ALTER TABLE `ifrs_entities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `ifrs_exchange_rates`
--
ALTER TABLE `ifrs_exchange_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ifrs_ledgers`
--
ALTER TABLE `ifrs_ledgers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ifrs_line_items`
--
ALTER TABLE `ifrs_line_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ifrs_recycled_objects`
--
ALTER TABLE `ifrs_recycled_objects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ifrs_reporting_periods`
--
ALTER TABLE `ifrs_reporting_periods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ifrs_transactions`
--
ALTER TABLE `ifrs_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ifrs_vats`
--
ALTER TABLE `ifrs_vats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `insurance`
--
ALTER TABLE `insurance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_categories`
--
ALTER TABLE `item_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_skus`
--
ALTER TABLE `item_skus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `license_requests`
--
ALTER TABLE `license_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `metrics`
--
ALTER TABLE `metrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT for table `notifications_logs`
--
ALTER TABLE `notifications_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications_templates`
--
ALTER TABLE `notifications_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ntrips`
--
ALTER TABLE `ntrips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `parties`
--
ALTER TABLE `parties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=290;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `processed_messages`
--
ALTER TABLE `processed_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sabaphone_models`
--
ALTER TABLE `sabaphone_models`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_docs`
--
ALTER TABLE `stock_docs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock_doc_items`
--
ALTER TABLE `stock_doc_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_locations`
--
ALTER TABLE `stock_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `team_invitations`
--
ALTER TABLE `team_invitations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team_user`
--
ALTER TABLE `team_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `trips_price`
--
ALTER TABLE `trips_price`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_booking`
--
ALTER TABLE `trip_booking`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_passengers`
--
ALTER TABLE `trip_passengers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `types`
--
ALTER TABLE `types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `types_metas`
--
ALTER TABLE `types_metas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_has_notifications`
--
ALTER TABLE `user_has_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_read_notifications`
--
ALTER TABLE `user_read_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallets_commition_setting`
--
ALTER TABLE `wallets_commition_setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `whatsapp_accounts`
--
ALTER TABLE `whatsapp_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `whats_transfers`
--
ALTER TABLE `whats_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `why_offers`
--
ALTER TABLE `why_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `yemen_net_offers`
--
ALTER TABLE `yemen_net_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `you_offers`
--
ALTER TABLE `you_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `y_m_catograys`
--
ALTER TABLE `y_m_catograys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `_operation_bill_ballanc`
--
ALTER TABLE `_operation_bill_ballanc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `booking_condation`
--
ALTER TABLE `booking_condation`
  ADD CONSTRAINT `booking_condation_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `booking_condation_hall_id_foreign` FOREIGN KEY (`hall_id`) REFERENCES `halls_tbl` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_condation_insurance_foreign` FOREIGN KEY (`insurance`) REFERENCES `insurance` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `booking_price`
--
ALTER TABLE `booking_price`
  ADD CONSTRAINT `booking_price_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `booking_price_hall_id_foreign` FOREIGN KEY (`hall_id`) REFERENCES `halls_tbl` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `booking_user_tbl`
--
ALTER TABLE `booking_user_tbl`
  ADD CONSTRAINT `booking_user_tbl_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinic_tbl` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_user_tbl_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `citiys`
--
ALTER TABLE `citiys`
  ADD CONSTRAINT `citiys_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `clinic_tbl`
--
ALTER TABLE `clinic_tbl`
  ADD CONSTRAINT `clinic_tbl_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `cln_booking_tbl`
--
ALTER TABLE `cln_booking_tbl`
  ADD CONSTRAINT `cln_booking_tbl_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinic_tbl` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `cln_booking_tbl_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `contacts_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `credentials`
--
ALTER TABLE `credentials`
  ADD CONSTRAINT `credentials_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `customer_multi_wallet`
--
ALTER TABLE `customer_multi_wallet`
  ADD CONSTRAINT `customer_multi_wallet_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `customer_multi_wallet_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `customer_multi_wallet_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `customer_wallet` (`id`);

--
-- قيود الجداول `customer_wallet`
--
ALTER TABLE `customer_wallet`
  ADD CONSTRAINT `customer_wallet_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `device_licenses`
--
ALTER TABLE `device_licenses`
  ADD CONSTRAINT `device_licenses_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `eventtype`
--
ALTER TABLE `eventtype`
  ADD CONSTRAINT `eventtype_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `eventtype_hall_id_foreign` FOREIGN KEY (`hall_id`) REFERENCES `halls_tbl` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `halls_tbl`
--
ALTER TABLE `halls_tbl`
  ADD CONSTRAINT `halls_tbl_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `hall_bookings`
--
ALTER TABLE `hall_bookings`
  ADD CONSTRAINT `hall_bookings_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `hall_bookings_event_type_id_foreign` FOREIGN KEY (`event_type_id`) REFERENCES `eventtype` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `hall_bookings_hall_id_foreign` FOREIGN KEY (`hall_id`) REFERENCES `halls_tbl` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `hall_bookings_insurance_type_foreign` FOREIGN KEY (`insurance_type`) REFERENCES `insurance` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `ifrs_accounts`
--
ALTER TABLE `ifrs_accounts`
  ADD CONSTRAINT `ifrs_accounts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `ifrs_categories` (`id`),
  ADD CONSTRAINT `ifrs_accounts_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_accounts_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_applied_vats`
--
ALTER TABLE `ifrs_applied_vats`
  ADD CONSTRAINT `ifrs_applied_vats_line_item_id_foreign` FOREIGN KEY (`line_item_id`) REFERENCES `ifrs_line_items` (`id`),
  ADD CONSTRAINT `ifrs_applied_vats_vat_id_foreign` FOREIGN KEY (`vat_id`) REFERENCES `ifrs_vats` (`id`);

--
-- قيود الجداول `ifrs_assignments`
--
ALTER TABLE `ifrs_assignments`
  ADD CONSTRAINT `ifrs_assignments_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_assignments_forex_account_id_foreign` FOREIGN KEY (`forex_account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_assignments_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `ifrs_transactions` (`id`);

--
-- قيود الجداول `ifrs_balances`
--
ALTER TABLE `ifrs_balances`
  ADD CONSTRAINT `ifrs_balances_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_balances_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_balances_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_balances_exchange_rate_id_foreign` FOREIGN KEY (`exchange_rate_id`) REFERENCES `ifrs_exchange_rates` (`id`),
  ADD CONSTRAINT `ifrs_balances_reporting_period_id_foreign` FOREIGN KEY (`reporting_period_id`) REFERENCES `ifrs_reporting_periods` (`id`);

--
-- قيود الجداول `ifrs_categories`
--
ALTER TABLE `ifrs_categories`
  ADD CONSTRAINT `ifrs_categories_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_closing_rates`
--
ALTER TABLE `ifrs_closing_rates`
  ADD CONSTRAINT `ifrs_closing_rates_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_closing_rates_exchange_rate_id_foreign` FOREIGN KEY (`exchange_rate_id`) REFERENCES `ifrs_exchange_rates` (`id`),
  ADD CONSTRAINT `ifrs_closing_rates_reporting_period_id_foreign` FOREIGN KEY (`reporting_period_id`) REFERENCES `ifrs_reporting_periods` (`id`);

--
-- قيود الجداول `ifrs_closing_transactions`
--
ALTER TABLE `ifrs_closing_transactions`
  ADD CONSTRAINT `ifrs_closing_transactions_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_closing_transactions_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_closing_transactions_reporting_period_id_foreign` FOREIGN KEY (`reporting_period_id`) REFERENCES `ifrs_reporting_periods` (`id`),
  ADD CONSTRAINT `ifrs_closing_transactions_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `ifrs_transactions` (`id`);

--
-- قيود الجداول `ifrs_currencies`
--
ALTER TABLE `ifrs_currencies`
  ADD CONSTRAINT `ifrs_currencies_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_entities`
--
ALTER TABLE `ifrs_entities`
  ADD CONSTRAINT `ifrs_entities_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `ifrs_entities_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_exchange_rates`
--
ALTER TABLE `ifrs_exchange_rates`
  ADD CONSTRAINT `ifrs_exchange_rates_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_exchange_rates_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_ledgers`
--
ALTER TABLE `ifrs_ledgers`
  ADD CONSTRAINT `ifrs_ledgers_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_folio_account_foreign` FOREIGN KEY (`folio_account`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_line_item_id_foreign` FOREIGN KEY (`line_item_id`) REFERENCES `ifrs_line_items` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_post_account_foreign` FOREIGN KEY (`post_account`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `ifrs_transactions` (`id`),
  ADD CONSTRAINT `ifrs_ledgers_vat_id_foreign` FOREIGN KEY (`vat_id`) REFERENCES `ifrs_vats` (`id`);

--
-- قيود الجداول `ifrs_line_items`
--
ALTER TABLE `ifrs_line_items`
  ADD CONSTRAINT `ifrs_line_items_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_line_items_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_line_items_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `ifrs_transactions` (`id`);

--
-- قيود الجداول `ifrs_recycled_objects`
--
ALTER TABLE `ifrs_recycled_objects`
  ADD CONSTRAINT `ifrs_recycled_objects_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_recycled_objects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `ifrs_reporting_periods`
--
ALTER TABLE `ifrs_reporting_periods`
  ADD CONSTRAINT `ifrs_reporting_periods_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `ifrs_transactions`
--
ALTER TABLE `ifrs_transactions`
  ADD CONSTRAINT `ifrs_transactions_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_transactions_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `ifrs_transactions_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `ifrs_transactions_exchange_rate_id_foreign` FOREIGN KEY (`exchange_rate_id`) REFERENCES `ifrs_exchange_rates` (`id`);

--
-- قيود الجداول `ifrs_vats`
--
ALTER TABLE `ifrs_vats`
  ADD CONSTRAINT `ifrs_vats_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `ifrs_vats_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `insurance`
--
ALTER TABLE `insurance`
  ADD CONSTRAINT `insurance_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `insurance_hall_id_foreign` FOREIGN KEY (`hall_id`) REFERENCES `halls_tbl` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `ifrs_currencies` (`id`),
  ADD CONSTRAINT `invoices_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `invoices_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_stock_doc_id_foreign` FOREIGN KEY (`stock_doc_id`) REFERENCES `stock_docs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `ifrs_transactions` (`id`);

--
-- قيود الجداول `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `item_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `items_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `items_metric_id_foreign` FOREIGN KEY (`metric_id`) REFERENCES `metrics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`);

--
-- قيود الجداول `item_categories`
--
ALTER TABLE `item_categories`
  ADD CONSTRAINT `item_categories_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `item_skus`
--
ALTER TABLE `item_skus`
  ADD CONSTRAINT `item_skus_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `license_requests`
--
ALTER TABLE `license_requests`
  ADD CONSTRAINT `license_requests_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `metrics`
--
ALTER TABLE `metrics`
  ADD CONSTRAINT `metrics_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `metrics_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`);

--
-- قيود الجداول `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `ntrips`
--
ALTER TABLE `ntrips`
  ADD CONSTRAINT `ntrips_departure_city_id_foreign` FOREIGN KEY (`departure_city_id`) REFERENCES `citiys` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `ntrips_destination_city_id_foreign` FOREIGN KEY (`destination_city_id`) REFERENCES `citiys` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `ntrips_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `parties`
--
ALTER TABLE `parties`
  ADD CONSTRAINT `parties_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `parties_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `stocks_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `stocks_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stocks_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `stock_locations` (`id`),
  ADD CONSTRAINT `stocks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`);

--
-- قيود الجداول `stock_docs`
--
ALTER TABLE `stock_docs`
  ADD CONSTRAINT `stock_docs_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`),
  ADD CONSTRAINT `stock_docs_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_docs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`);

--
-- قيود الجداول `stock_doc_items`
--
ALTER TABLE `stock_doc_items`
  ADD CONSTRAINT `stock_doc_items_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `stock_doc_items_stock_doc_id_foreign` FOREIGN KEY (`stock_doc_id`) REFERENCES `stock_docs` (`id`),
  ADD CONSTRAINT `stock_doc_items_stock_id_foreign` FOREIGN KEY (`stock_id`) REFERENCES `stocks` (`id`);

--
-- قيود الجداول `stock_locations`
--
ALTER TABLE `stock_locations`
  ADD CONSTRAINT `stock_locations_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `stock_locations_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `taxes`
--
ALTER TABLE `taxes`
  ADD CONSTRAINT `taxes_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `team_invitations`
--
ALTER TABLE `team_invitations`
  ADD CONSTRAINT `team_invitations_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `team_user`
--
ALTER TABLE `team_user`
  ADD CONSTRAINT `team_user_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `trips_price`
--
ALTER TABLE `trips_price`
  ADD CONSTRAINT `trips_price_departure_city_id_foreign` FOREIGN KEY (`departure_city_id`) REFERENCES `citiys` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `trips_price_destination_city_id_foreign` FOREIGN KEY (`destination_city_id`) REFERENCES `citiys` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `trips_price_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `trip_booking`
--
ALTER TABLE `trip_booking`
  ADD CONSTRAINT `trip_booking_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `trip_booking_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `ntrips` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `trip_booking_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `customer_wallet` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `trip_passengers`
--
ALTER TABLE `trip_passengers`
  ADD CONSTRAINT `trip_passengers_trip_booking_id_foreign` FOREIGN KEY (`trip_booking_id`) REFERENCES `trip_booking` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `typables`
--
ALTER TABLE `typables`
  ADD CONSTRAINT `typables_type_id_foreign` FOREIGN KEY (`type_id`) REFERENCES `types` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `types`
--
ALTER TABLE `types`
  ADD CONSTRAINT `types_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `types` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `types_metas`
--
ALTER TABLE `types_metas`
  ADD CONSTRAINT `types_metas_type_id_foreign` FOREIGN KEY (`type_id`) REFERENCES `types` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `notifications_templates` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `user_read_notifications`
--
ALTER TABLE `user_read_notifications`
  ADD CONSTRAINT `user_read_notifications_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `user_notifications` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `wallets_commition_setting`
--
ALTER TABLE `wallets_commition_setting`
  ADD CONSTRAINT `wallets_commition_setting_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  ADD CONSTRAINT `wallet_transaction_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `wallet_transaction_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `customer_multi_wallet` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `whatsapp_accounts`
--
ALTER TABLE `whatsapp_accounts`
  ADD CONSTRAINT `whatsapp_accounts_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `whats_transfers`
--
ALTER TABLE `whats_transfers`
  ADD CONSTRAINT `whats_transfers_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`);

--
-- قيود الجداول `_operation_bill_ballanc`
--
ALTER TABLE `_operation_bill_ballanc`
  ADD CONSTRAINT `_operation_bill_ballanc_account_id_foreign` FOREIGN KEY (`Account_id`) REFERENCES `ifrs_accounts` (`id`),
  ADD CONSTRAINT `_operation_bill_ballanc_entity_id_foreign` FOREIGN KEY (`entity_id`) REFERENCES `ifrs_entities` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
