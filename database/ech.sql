-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Dec 16, 2026 at 07:16 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ech`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `meta`, `ip_address`, `created_at`) VALUES
(1, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:01:09'),
(2, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:01:21'),
(3, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:01:31'),
(4, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:01:45'),
(5, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:04:47'),
(6, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:07:57'),
(7, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:08:41'),
(8, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:12:48'),
(9, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:32:01'),
(10, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:33:15'),
(11, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:34:26'),
(12, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:38:13'),
(13, 1, 'admission.room_changed', 'App\\Models\\Admission', 6, '{\"from\":null,\"to\":\"T1\"}', '127.0.0.1', '2026-12-02 06:47:37'),
(14, 1, 'admission.room_changed', 'App\\Models\\Admission', 6, '{\"from\":\"T1\",\"to\":\"T4\"}', '127.0.0.1', '2026-12-02 06:49:10'),
(15, 1, 'admission.room_changed', 'App\\Models\\Admission', 6, '{\"from\":\"T4\",\"to\":\"T21\"}', '127.0.0.1', '2026-12-02 06:49:39'),
(16, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-02 06:50:26'),
(17, 2, 'auth.login', 'App\\Models\\User', 2, '{\"username\":\"frontdesk\"}', '127.0.0.1', '2026-12-02 06:51:24'),
(18, 2, 'auth.logout', 'App\\Models\\User', 2, '[]', '127.0.0.1', '2026-12-02 06:53:29'),
(19, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 06:54:18'),
(20, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 07:02:05'),
(21, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 07:03:15'),
(22, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 07:03:36'),
(23, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 07:10:49'),
(24, 1, 'admission.room_changed', 'App\\Models\\Admission', 69, '{\"from\":\"E10\",\"to\":\"EX 3\",\"source\":\"admission edit\"}', '127.0.0.1', '2026-12-02 07:13:04'),
(25, 1, 'admission.updated', 'App\\Models\\Admission', 69, '{\"ip_no\":\"IP01005413\",\"fields\":[\"bed_id\"]}', '127.0.0.1', '2026-12-02 07:13:04'),
(26, 1, 'admission.updated', 'App\\Models\\Admission', 68, '{\"ip_no\":\"IP01005412\",\"fields\":[\"remarks\"]}', '127.0.0.1', '2026-12-02 07:15:52'),
(27, 1, 'discharge.initiated', 'App\\Models\\Admission', 82, '{\"ip_no\":\"IP01005443\"}', '127.0.0.1', '2026-12-02 07:23:16'),
(28, 1, 'clearance.summary_committed', 'App\\Models\\Admission', 22, '{\"ip_no\":\"IP01005377\"}', '127.0.0.1', '2026-12-02 07:32:06'),
(29, 1, 'discharge.cancelled', 'App\\Models\\Admission', 12, '{\"ip_no\":\"IP01005305\"}', '127.0.0.1', '2026-12-02 07:33:12'),
(30, 1, 'discharge.cancelled', 'App\\Models\\Admission', 16, '{\"ip_no\":\"IP01005309\"}', '127.0.0.1', '2026-12-02 07:33:21'),
(31, 1, 'discharge.cancelled', 'App\\Models\\Admission', 10, '{\"ip_no\":\"IP01005303\"}', '127.0.0.1', '2026-12-02 07:33:24'),
(32, 1, 'discharge.cancelled', 'App\\Models\\Admission', 37, '{\"ip_no\":\"IP01005387\"}', '127.0.0.1', '2026-12-02 07:33:26'),
(33, 1, 'discharge.cancelled', 'App\\Models\\Admission', 22, '{\"ip_no\":\"IP01005377\"}', '127.0.0.1', '2026-12-02 07:33:29'),
(34, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-02 07:40:22'),
(35, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-02 07:40:34'),
(36, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-02 23:29:45'),
(37, 1, 'discharge.initiated', 'App\\Models\\Admission', 26, '{\"ip_no\":\"IP01005380\"}', '127.0.0.1', '2026-12-02 23:37:17'),
(38, 1, 'discharge.cancelled', 'App\\Models\\Admission', 25, '{\"ip_no\":\"IP01005379\"}', '127.0.0.1', '2026-12-03 00:06:30'),
(39, 1, 'clearance.pharmacy', 'App\\Models\\Admission', 29, '{\"ip_no\":\"IP01005384\"}', '127.0.0.1', '2026-12-03 00:13:02'),
(40, 1, 'admission.room_changed', 'App\\Models\\Admission', 29, '{\"from\":\"ICU 1 - 7\",\"to\":\"T4\"}', '127.0.0.1', '2026-12-03 00:15:46'),
(41, 1, 'admission.room_changed', 'App\\Models\\Admission', 29, '{\"from\":\"T4\",\"to\":\"T22\"}', '127.0.0.1', '2026-12-03 00:15:52'),
(42, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-05 06:58:37'),
(43, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 07:29:28'),
(44, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 07:35:04'),
(45, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 07:42:21'),
(46, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 13:13:02'),
(47, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 13:55:05'),
(48, 1, 'master.bed_updated', 'App\\Models\\Bed', 10, '{\"code\":\"ICU 2 - 1\"}', '127.0.0.1', '2026-12-05 13:59:46'),
(49, 1, 'master.bed_updated', 'App\\Models\\Bed', 10, '{\"code\":\"ICU 2 - 1\"}', '127.0.0.1', '2026-12-05 13:59:49'),
(50, 1, 'master.bed_updated', 'App\\Models\\Bed', 82, '{\"code\":\"CATH LAB\"}', '127.0.0.1', '2026-12-05 14:14:54'),
(51, 1, 'master.bed_updated', 'App\\Models\\Bed', 82, '{\"code\":\"CATH LAB\"}', '127.0.0.1', '2026-12-05 14:15:18'),
(52, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-05 14:22:40'),
(53, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-06 13:38:10'),
(54, 1, 'admission.updated', 'App\\Models\\Admission', 5, '{\"ip_no\":\"IP01005296\",\"fields\":[\"salutation\",\"patient_name\"]}', '127.0.0.1', '2026-12-06 13:38:56'),
(55, 1, 'admission.updated', 'App\\Models\\Admission', 5, '{\"ip_no\":\"IP01005296\",\"fields\":[]}', '127.0.0.1', '2026-12-06 13:39:17'),
(56, 1, 'master.consultant_updated', 'App\\Models\\Consultant', 4, '{\"name\":\"DR M VENKATRAM\",\"speciality\":\"Nephrology\"}', '127.0.0.1', '2026-12-06 13:42:24'),
(57, 1, 'master.consultant_updated', 'App\\Models\\Consultant', 1, '{\"name\":\"DR GOWTHAM\",\"speciality\":\"General Medicine\"}', '127.0.0.1', '2026-12-06 13:43:10'),
(58, 1, 'admission.created', 'App\\Models\\Admission', 88, '{\"ip_no\":\"IP0123\",\"bed\":null}', '127.0.0.1', '2026-12-06 13:43:42'),
(59, 1, 'admission.updated', 'App\\Models\\Admission', 88, '{\"ip_no\":\"IP0123\",\"fields\":[\"consultant_id\"]}', '127.0.0.1', '2026-12-06 13:44:19'),
(60, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:04:17'),
(61, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:06:07'),
(62, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:16:40'),
(63, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:17:44'),
(64, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:32:38'),
(65, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 14:52:14'),
(66, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 15:06:27'),
(67, 7, 'auth.login', 'App\\Models\\User', 7, '{\"username\":\"tv\"}', '::1', '2026-12-06 15:07:07'),
(68, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 15:23:04'),
(69, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 15:23:35'),
(70, 1, 'role.permissions_updated', NULL, NULL, '{\"roles\":{\"accounts\":4,\"front_desk\":7,\"pharmacy\":4,\"tv\":1,\"viewer\":3,\"ward\":5}}', '127.0.0.1', '2026-12-06 15:27:54'),
(71, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-06 15:28:56'),
(72, 2, 'auth.login', 'App\\Models\\User', 2, '{\"username\":\"frontdesk\"}', '127.0.0.1', '2026-12-06 15:29:19'),
(73, 2, 'auth.logout', 'App\\Models\\User', 2, '[]', '127.0.0.1', '2026-12-06 15:30:02'),
(74, 4, 'auth.login', 'App\\Models\\User', 4, '{\"username\":\"accounts\"}', '127.0.0.1', '2026-12-06 15:30:17'),
(75, 4, 'auth.logout', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-06 15:31:15'),
(76, 5, 'auth.login', 'App\\Models\\User', 5, '{\"username\":\"pharmacy\"}', '127.0.0.1', '2026-12-06 15:31:31'),
(77, 5, 'auth.logout', 'App\\Models\\User', 5, '[]', '127.0.0.1', '2026-12-06 15:32:06'),
(78, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-06 15:32:17'),
(79, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 15:59:07'),
(80, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:11:25'),
(81, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:19:38'),
(82, 1, 'clearance.summary_committed', 'App\\Models\\Admission', 29, '{\"ip_no\":\"IP01005384\"}', '127.0.0.1', '2026-12-06 16:22:28'),
(83, 1, 'clearance.summary_completed', 'App\\Models\\Admission', 29, '{\"ip_no\":\"IP01005384\"}', '127.0.0.1', '2026-12-06 16:22:29'),
(84, 1, 'clearance.accounts', 'App\\Models\\Admission', 29, '{\"ip_no\":\"IP01005384\"}', '127.0.0.1', '2026-12-06 16:22:31'),
(85, 1, 'discharge.completed', 'App\\Models\\Admission', 29, '{\"ip_no\":\"IP01005384\"}', '127.0.0.1', '2026-12-06 16:22:31'),
(86, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:30:47'),
(87, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:31:06'),
(88, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:51:01'),
(89, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:51:23'),
(90, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 16:55:56'),
(91, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 17:00:07'),
(92, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 17:02:50'),
(93, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 17:03:18'),
(94, 1, 'admission.room_changed', 'App\\Models\\Admission', 9, '{\"from\":null,\"to\":\"T1\"}', '127.0.0.1', '2026-12-06 17:04:25'),
(95, 1, 'admission.room_changed', 'App\\Models\\Admission', 10, '{\"from\":null,\"to\":\"T22\"}', '127.0.0.1', '2026-12-06 17:04:39'),
(96, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 17:11:01'),
(97, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-06 17:12:01'),
(98, 1, 'discharge.initiated', 'App\\Models\\Admission', 22, '{\"ip_no\":\"IP01005377\"}', '127.0.0.1', '2026-12-06 17:13:44'),
(99, 1, 'discharge.initiated', 'App\\Models\\Admission', 24, '{\"ip_no\":\"IP01005378\"}', '127.0.0.1', '2026-12-06 17:14:40'),
(100, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-06 17:16:15'),
(101, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:16:10'),
(102, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-07 08:18:35'),
(103, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:19:07'),
(104, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-07 08:19:54'),
(105, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:20:06'),
(106, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:22:52'),
(107, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-07 08:26:04'),
(108, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-07 08:26:50'),
(109, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:26:59'),
(110, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 08:28:02'),
(111, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 10:41:52'),
(112, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-07 10:42:00'),
(113, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 10:43:15'),
(114, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 10:44:11'),
(115, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-07 10:44:44'),
(116, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 10:46:21'),
(117, 1, 'clearance.summary_committed', 'App\\Models\\Admission', 26, '{\"ip_no\":\"IP01005380\"}', '127.0.0.1', '2026-12-07 10:48:20'),
(118, 1, 'clearance.pharmacy', 'App\\Models\\Admission', 26, '{\"ip_no\":\"IP01005380\"}', '127.0.0.1', '2026-12-07 10:48:24'),
(119, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 10:49:04'),
(124, 1, 'user.password_changed', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-07 10:52:43'),
(125, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-07 10:52:47'),
(126, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 10:52:53'),
(127, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:01:57'),
(128, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:05:02'),
(129, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:13:57'),
(130, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 11:14:27'),
(131, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:15:36'),
(132, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:17:15'),
(133, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:18:56'),
(134, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 11:23:22'),
(135, 1, 'admission.room_changed', 'App\\Models\\Admission', 33, '{\"from\":\"EX 1\",\"to\":\"ER1\"}', '127.0.0.1', '2026-12-07 11:31:15'),
(136, 1, 'master.bed_created', 'App\\Models\\Bed', 93, '{\"code\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-07 11:52:06'),
(137, 1, 'master.bed_updated', 'App\\Models\\Bed', 93, '{\"code\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-07 11:52:10'),
(138, 1, 'master.bed_updated', 'App\\Models\\Bed', 93, '{\"code\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-07 11:52:28'),
(139, 1, 'master.bed_updated', 'App\\Models\\Bed', 93, '{\"code\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-07 11:52:29'),
(140, 1, 'master.consultant_updated', 'App\\Models\\Consultant', 23, '{\"name\":\"Dr. VENKATRAM\",\"speciality\":\"Nephrology\"}', '127.0.0.1', '2026-12-07 11:53:54'),
(141, 1, 'master.consultant_updated', 'App\\Models\\Consultant', 18, '{\"name\":\"DR.VENKATRAM\",\"speciality\":null}', '127.0.0.1', '2026-12-07 11:54:12'),
(142, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:10:54'),
(143, 1, 'master.ward_created', 'App\\Models\\Ward', 12, '{\"name\":\"ZZTEST\"}', '::1', '2026-12-07 12:10:56'),
(144, 1, 'master.ward_updated', 'App\\Models\\Ward', 12, '{\"name\":\"ZZTEST\"}', '::1', '2026-12-07 12:10:58'),
(145, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:13:22'),
(146, 1, 'master.ward_created', 'App\\Models\\Ward', 13, '{\"name\":\"ZZTEST\"}', '::1', '2026-12-07 12:13:24'),
(147, 1, 'master.ward_hidden', 'App\\Models\\Ward', 13, '{\"name\":\"ZZTEST\"}', '::1', '2026-12-07 12:13:26'),
(148, 1, 'master.ward_restored', 'App\\Models\\Ward', 13, '{\"name\":\"ZZTEST\"}', '::1', '2026-12-07 12:13:29'),
(149, 1, 'master.bed_restored', 'App\\Models\\Bed', 93, '{\"name\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-07 12:16:26'),
(150, 1, 'master.ward_updated', 'App\\Models\\Ward', 11, '{\"name\":\"ER\"}', '127.0.0.1', '2026-12-07 12:17:05'),
(151, 1, 'master.ward_updated', 'App\\Models\\Ward', 9, '{\"name\":\"OT\"}', '127.0.0.1', '2026-12-07 12:17:28'),
(152, 1, 'master.ward_updated', 'App\\Models\\Ward', 5, '{\"name\":\"EX\"}', '127.0.0.1', '2026-12-07 12:18:09'),
(153, 1, 'master.ward_updated', 'App\\Models\\Ward', 8, '{\"name\":\"TETRA 1\"}', '127.0.0.1', '2026-12-07 12:18:46'),
(154, 1, 'master.ward_created', 'App\\Models\\Ward', 14, '{\"name\":\"TETRA 2\"}', '127.0.0.1', '2026-12-07 12:18:58'),
(155, 1, 'master.ward_created', 'App\\Models\\Ward', 15, '{\"name\":\"TETRA 3\"}', '127.0.0.1', '2026-12-07 12:19:06'),
(156, 1, 'master.ward_created', 'App\\Models\\Ward', 16, '{\"name\":\"TETRA 4\"}', '127.0.0.1', '2026-12-07 12:19:14'),
(157, 1, 'master.ward_updated', 'App\\Models\\Ward', 6, '{\"name\":\"SW\"}', '127.0.0.1', '2026-12-07 12:20:12'),
(158, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:25:07'),
(159, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:31:52'),
(160, 1, 'master.ward_updated', 'App\\Models\\Ward', 1, '{\"name\":\"ICU 1\"}', '127.0.0.1', '2026-12-07 12:36:02'),
(161, 1, 'master.ward_updated', 'App\\Models\\Ward', 3, '{\"name\":\"ICU 3\"}', '127.0.0.1', '2026-12-07 12:36:12'),
(162, 1, 'master.ward_updated', 'App\\Models\\Ward', 14, '{\"name\":\"TETRA 2\"}', '127.0.0.1', '2026-12-07 12:36:35'),
(163, 1, 'master.ward_updated', 'App\\Models\\Ward', 15, '{\"name\":\"TETRA 3\"}', '127.0.0.1', '2026-12-07 12:36:40'),
(164, 1, 'master.ward_updated', 'App\\Models\\Ward', 16, '{\"name\":\"TETRA 4\"}', '127.0.0.1', '2026-12-07 12:36:44'),
(165, 1, 'master.bed_updated', 'App\\Models\\Bed', 58, '{\"name\":\"T5\"}', '127.0.0.1', '2026-12-07 12:38:15'),
(166, 1, 'master.bed_updated', 'App\\Models\\Bed', 59, '{\"name\":\"T6\"}', '127.0.0.1', '2026-12-07 12:38:23'),
(167, 1, 'master.bed_updated', 'App\\Models\\Bed', 60, '{\"name\":\"T7\"}', '127.0.0.1', '2026-12-07 12:38:30'),
(168, 1, 'master.bed_updated', 'App\\Models\\Bed', 61, '{\"name\":\"T8\"}', '127.0.0.1', '2026-12-07 12:38:39'),
(169, 1, 'master.bed_updated', 'App\\Models\\Bed', 60, '{\"name\":\"T7\"}', '127.0.0.1', '2026-12-07 12:38:47'),
(170, 1, 'master.bed_updated', 'App\\Models\\Bed', 62, '{\"name\":\"T9\"}', '127.0.0.1', '2026-12-07 12:39:08'),
(171, 1, 'master.bed_updated', 'App\\Models\\Bed', 63, '{\"name\":\"T10\"}', '127.0.0.1', '2026-12-07 12:39:16'),
(172, 1, 'master.bed_updated', 'App\\Models\\Bed', 64, '{\"name\":\"T11\"}', '127.0.0.1', '2026-12-07 12:39:23'),
(173, 1, 'master.bed_updated', 'App\\Models\\Bed', 65, '{\"name\":\"T12\"}', '127.0.0.1', '2026-12-07 12:39:30'),
(174, 1, 'master.bed_updated', 'App\\Models\\Bed', 66, '{\"name\":\"T13\"}', '127.0.0.1', '2026-12-07 12:39:37'),
(175, 1, 'master.bed_updated', 'App\\Models\\Bed', 67, '{\"name\":\"T14\"}', '127.0.0.1', '2026-12-07 12:39:44'),
(176, 1, 'master.bed_updated', 'App\\Models\\Bed', 68, '{\"name\":\"T15\"}', '127.0.0.1', '2026-12-07 12:39:51'),
(177, 1, 'master.bed_updated', 'App\\Models\\Bed', 69, '{\"name\":\"T16\"}', '127.0.0.1', '2026-12-07 12:39:56'),
(178, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:57:13'),
(179, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 12:57:55'),
(180, 1, 'admission.room_changed', 'App\\Models\\Admission', 8, '{\"from\":null,\"to\":\"ICU 2 - 1\"}', '127.0.0.1', '2026-12-07 13:01:09'),
(181, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 13:03:54'),
(182, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 13:04:21'),
(183, 1, 'admission.room_changed', 'App\\Models\\Admission', 88, '{\"from\":null,\"to\":\"ICU 3 - 4\"}', '127.0.0.1', '2026-12-07 13:05:19'),
(184, 1, 'admission.room_changed', 'App\\Models\\Admission', 51, '{\"from\":\"ICU 1 - 9\",\"to\":\"DS 1\"}', '127.0.0.1', '2026-12-07 13:05:29'),
(185, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 13:10:44'),
(186, 1, 'master.department_created', 'App\\Models\\Department', 1, '{\"name\":\"ZZDEPT\"}', '::1', '2026-12-07 13:10:46'),
(187, 1, 'master.department_updated', 'App\\Models\\Department', 1, '{\"name\":\"ZZDEPT\"}', '::1', '2026-12-07 13:10:47'),
(188, 1, 'master.department_hidden', 'App\\Models\\Department', 1, '{\"name\":\"ZZDEPT\"}', '::1', '2026-12-07 13:10:49'),
(189, 1, 'master.department_restored', 'App\\Models\\Department', 1, '{\"name\":\"ZZDEPT\"}', '::1', '2026-12-07 13:10:51'),
(190, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-07 13:19:25'),
(191, 1, 'master.department_created', 'App\\Models\\Department', 2, '{\"name\":\"ER\"}', '127.0.0.1', '2026-12-07 14:00:15'),
(192, 1, 'master.department_created', 'App\\Models\\Department', 3, '{\"name\":\"OT\"}', '127.0.0.1', '2026-12-07 14:00:33'),
(193, 1, 'master.department_created', 'App\\Models\\Department', 4, '{\"name\":\"MRI_CT\"}', '127.0.0.1', '2026-12-07 14:00:49'),
(194, 1, 'master.department_created', 'App\\Models\\Department', 5, '{\"name\":\"OPD\"}', '127.0.0.1', '2026-12-07 14:00:59'),
(195, 1, 'master.department_created', 'App\\Models\\Department', 6, '{\"name\":\"DIALYSIS\"}', '127.0.0.1', '2026-12-07 14:01:16'),
(196, 1, 'master.department_created', 'App\\Models\\Department', 7, '{\"name\":\"CATHLAB\"}', '127.0.0.1', '2026-12-07 14:01:31'),
(197, 1, 'master.department_created', 'App\\Models\\Department', 8, '{\"name\":\"PHAR\"}', '127.0.0.1', '2026-12-07 14:01:47'),
(198, 1, 'master.department_updated', 'App\\Models\\Department', 8, '{\"name\":\"PHAR\"}', '127.0.0.1', '2026-12-07 14:01:52'),
(199, 1, 'master.department_created', 'App\\Models\\Department', 9, '{\"name\":\"ADMIN\"}', '127.0.0.1', '2026-12-07 14:02:09'),
(200, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-07 14:50:16'),
(201, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-08 13:27:57'),
(202, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 13:28:39'),
(203, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 13:29:26'),
(204, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 13:29:59'),
(205, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 13:32:13'),
(206, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 13:58:19'),
(207, 1, 'master.marketing_person_created', 'App\\Models\\MarketingPerson', 1, '{\"name\":\"ZZ Marketing Test\"}', '::1', '2026-12-08 13:58:22'),
(208, 1, 'master.marketing_person_hidden', 'App\\Models\\MarketingPerson', 1, '{\"name\":\"ZZ Marketing Test\"}', '::1', '2026-12-08 13:58:23'),
(209, 1, 'master.marketing_person_restored', 'App\\Models\\MarketingPerson', 1, '{\"name\":\"ZZ Marketing Test\"}', '::1', '2026-12-08 13:58:26'),
(210, 1, 'master.department_hidden', 'App\\Models\\Department', 2, '{\"name\":\"ER\"}', '127.0.0.1', '2026-12-08 14:00:48'),
(211, 1, 'master.department_restored', 'App\\Models\\Department', 2, '{\"name\":\"ER\"}', '127.0.0.1', '2026-12-08 14:00:55'),
(212, 1, 'master.marketing_person_created', 'App\\Models\\MarketingPerson', 2, '{\"name\":\"Murugan\"}', '127.0.0.1', '2026-12-08 14:01:52'),
(213, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 14:24:51'),
(214, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-08 14:25:20'),
(215, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-11 06:02:52'),
(216, 1, 'admission.created', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\",\"bed\":null}', '127.0.0.1', '2026-12-11 06:04:37'),
(217, 1, 'admission.updated', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\",\"fields\":[]}', '127.0.0.1', '2026-12-11 06:04:59'),
(218, 1, 'admission.updated', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\",\"fields\":[]}', '127.0.0.1', '2026-12-11 06:05:34'),
(219, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:12:15'),
(220, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:12:36'),
(221, 1, 'admission.room_changed', 'App\\Models\\Admission', 92, '{\"from\":null,\"to\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-11 06:15:34'),
(222, 1, 'discharge.initiated', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:15:43'),
(223, 1, 'clearance.summary_committed', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:15:51'),
(224, 1, 'clearance.pharmacy', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:19:34'),
(225, 1, 'clearance.summary_completed', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:20:14'),
(226, 1, 'clearance.accounts', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:20:46'),
(227, 1, 'discharge.completed', 'App\\Models\\Admission', 92, '{\"ip_no\":\"IP0123456\"}', '127.0.0.1', '2026-12-11 06:20:46'),
(228, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:21:15'),
(229, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:21:34'),
(230, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:31:58'),
(231, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:32:20'),
(232, 1, 'admission.room_changed', 'App\\Models\\Admission', 2, '{\"from\":null,\"to\":\"ICU 1 - 7\"}', '127.0.0.1', '2026-12-11 06:43:31'),
(233, 1, 'admission.room_changed', 'App\\Models\\Admission', 5, '{\"from\":null,\"to\":\"E1\"}', '127.0.0.1', '2026-12-11 06:43:39'),
(234, 1, 'admission.room_changed', 'App\\Models\\Admission', 73, '{\"from\":\"ICU 3 - 6\",\"to\":\"EX 1\"}', '127.0.0.1', '2026-12-11 06:43:57'),
(235, 1, 'discharge.initiated', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-11 06:44:05'),
(236, 1, 'discharge.cancelled', 'App\\Models\\Admission', 82, '{\"ip_no\":\"IP01005443\"}', '127.0.0.1', '2026-12-11 06:44:43'),
(237, 1, 'discharge.cancelled', 'App\\Models\\Admission', 22, '{\"ip_no\":\"IP01005377\"}', '127.0.0.1', '2026-12-11 06:44:46'),
(238, 1, 'discharge.cancelled', 'App\\Models\\Admission', 26, '{\"ip_no\":\"IP01005380\"}', '127.0.0.1', '2026-12-11 06:44:48'),
(239, 1, 'discharge.cancelled', 'App\\Models\\Admission', 24, '{\"ip_no\":\"IP01005378\"}', '127.0.0.1', '2026-12-11 06:44:52'),
(240, 1, 'discharge.initiated', 'App\\Models\\Admission', 8, '{\"ip_no\":\"IP01005301\"}', '127.0.0.1', '2026-12-11 06:45:44'),
(241, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:46:25'),
(242, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:49:26'),
(243, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 06:49:45'),
(244, 1, 'discharge.initiated', 'App\\Models\\Admission', 5, '{\"ip_no\":\"IP01005296\"}', '127.0.0.1', '2026-12-11 07:21:17'),
(245, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:21:26'),
(246, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:25:53'),
(247, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:26:21'),
(248, 1, 'clearance.accounts', 'App\\Models\\Admission', 5, '{\"ip_no\":\"IP01005296\"}', '127.0.0.1', '2026-12-11 07:27:30'),
(249, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:31:14'),
(250, 1, 'admission.room_changed', 'App\\Models\\Admission', 17, '{\"from\":null,\"to\":\"E10\"}', '127.0.0.1', '2026-12-11 07:33:28'),
(251, 1, 'role.permissions_updated', NULL, NULL, '{\"roles\":{\"accounts\":3,\"front_desk\":6,\"pharmacy\":3,\"tv\":1,\"viewer\":2,\"ward\":4}}', '127.0.0.1', '2026-12-11 07:38:12'),
(252, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:39:01'),
(253, 1, 'admission.room_changed', 'App\\Models\\Admission', 82, '{\"from\":null,\"to\":\"ICU 1 - 9\"}', '127.0.0.1', '2026-12-11 07:40:44'),
(254, 1, 'admission.room_changed', 'App\\Models\\Admission', 12, '{\"from\":null,\"to\":\"ICU 2 - 2\"}', '127.0.0.1', '2026-12-11 07:40:50'),
(255, 1, 'discharge.initiated', 'App\\Models\\Admission', 26, '{\"ip_no\":\"IP01005380\"}', '127.0.0.1', '2026-12-11 07:40:55'),
(256, 1, 'admission.room_changed', 'App\\Models\\Admission', 27, '{\"from\":\"ICU 1 - 6\",\"to\":\"ICU 3 - 6\"}', '127.0.0.1', '2026-12-11 07:41:02'),
(257, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:46:58'),
(258, 1, 'clearance.summary_completed', 'App\\Models\\Admission', 5, '{\"ip_no\":\"IP01005296\"}', '127.0.0.1', '2026-12-11 07:56:23'),
(259, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 07:58:49'),
(260, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 08:00:36'),
(261, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 08:01:13'),
(262, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 08:02:25'),
(263, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-11 08:02:50'),
(264, 3, 'auth.login', 'App\\Models\\User', 3, '{\"username\":\"ward\"}', '127.0.0.1', '2026-12-11 08:03:07'),
(265, 3, 'auth.logout', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-11 08:05:20'),
(266, 4, 'auth.login', 'App\\Models\\User', 4, '{\"username\":\"accounts\"}', '127.0.0.1', '2026-12-11 08:05:32'),
(267, 4, 'clearance.accounts', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-11 08:05:44'),
(268, 4, 'auth.logout', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-11 08:07:48'),
(269, 5, 'auth.login', 'App\\Models\\User', 5, '{\"username\":\"pharmacy\"}', '127.0.0.1', '2026-12-11 08:07:56'),
(270, 5, 'auth.logout', 'App\\Models\\User', 5, '[]', '127.0.0.1', '2026-12-11 08:09:08'),
(271, 7, 'auth.login', 'App\\Models\\User', 7, '{\"username\":\"tv\"}', '127.0.0.1', '2026-12-11 08:09:23'),
(272, 7, 'auth.logout', 'App\\Models\\User', 7, '[]', '127.0.0.1', '2026-12-11 08:09:33'),
(273, 6, 'auth.login', 'App\\Models\\User', 6, '{\"username\":\"viewer\"}', '127.0.0.1', '2026-12-11 08:09:43'),
(274, 6, 'auth.logout', 'App\\Models\\User', 6, '[]', '127.0.0.1', '2026-12-11 08:10:20'),
(275, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-11 08:10:27'),
(276, 1, 'role.permissions_updated', NULL, NULL, '{\"roles\":{\"accounts\":3,\"front_desk\":6,\"pharmacy\":2,\"tv\":1,\"viewer\":1,\"ward\":4}}', '127.0.0.1', '2026-12-11 08:11:27'),
(277, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 08:24:20'),
(278, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 08:25:48'),
(279, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 09:40:28'),
(280, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 09:44:24'),
(281, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 09:45:21'),
(282, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 09:45:52'),
(283, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 09:53:44'),
(284, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 10:20:31'),
(285, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 10:33:23'),
(286, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 10:35:12'),
(287, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '127.0.0.1', '2026-12-11 10:42:29'),
(288, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-11 12:21:51'),
(289, 1, 'master.bed_updated', 'App\\Models\\Bed', 93, '{\"name\":\"ICU 1 - 10\"}', '127.0.0.1', '2026-12-11 12:24:02'),
(290, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-11 12:26:58'),
(291, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '127.0.0.1', '2026-12-14 07:52:44'),
(292, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 07:58:33'),
(293, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 07:59:09'),
(294, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 08:08:44'),
(295, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 08:25:04'),
(296, 1, 'discharge.initiated', 'App\\Models\\Admission', 22, '{\"ip_no\":\"IP01005377\"}', '127.0.0.1', '2026-12-14 08:26:20'),
(297, 1, 'admission.created', 'App\\Models\\Admission', 93, '{\"ip_no\":\"IP01000123\",\"bed\":null}', '127.0.0.1', '2026-12-14 08:33:42'),
(298, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 10:12:29'),
(299, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 10:12:51'),
(300, 1, 'admission.room_changed', 'App\\Models\\Admission', 15, '{\"from\":null,\"to\":\"ICU 1 - 6\"}', '127.0.0.1', '2026-12-14 10:21:29'),
(301, 1, 'admission.room_changed', 'App\\Models\\Admission', 15, '{\"from\":\"ICU 1 - 6\",\"to\":\"T23\"}', '127.0.0.1', '2026-12-14 10:21:47'),
(302, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 10:33:34'),
(303, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 10:53:53'),
(304, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 11:08:24'),
(305, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 11:46:49'),
(306, 1, 'lookup.created', 'App\\Models\\ReferralSource', 7, '{\"type\":\"referral-sources\",\"code\":\"SECONDARY_DOCTOR\"}', '127.0.0.1', '2026-12-14 11:50:25'),
(307, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 11:56:03'),
(308, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:03:24'),
(309, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:04:59'),
(310, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:11:07'),
(311, 1, 'clearance.summary_committed', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-14 12:14:35'),
(312, 1, 'clearance.pharmacy', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-14 12:14:36'),
(313, 1, 'clearance.summary_completed', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-14 12:14:37'),
(314, 1, 'discharge.completed', 'App\\Models\\Admission', 66, '{\"ip_no\":\"IP01005410\"}', '127.0.0.1', '2026-12-14 12:14:37'),
(315, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:20:30'),
(316, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:20:54'),
(317, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:30:31'),
(318, 1, 'admission.room_changed', 'App\\Models\\Admission', 16, '{\"from\":null,\"to\":\"T4\"}', '::1', '2026-12-14 12:31:04'),
(319, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:33:49'),
(320, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:41:55'),
(321, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-14 12:52:45'),
(322, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-15 05:58:32'),
(323, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-15 05:59:06'),
(324, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-15 05:59:09'),
(325, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-15 06:07:26'),
(326, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-15 07:33:23'),
(327, 1, 'auth.logout', 'App\\Models\\User', 1, '[]', '::1', '2026-12-15 13:12:45'),
(328, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-15 14:15:23'),
(329, 1, 'auth.login', 'App\\Models\\User', 1, '{\"username\":\"admin\"}', '::1', '2026-12-15 14:18:24'),
(330, 1, 'discharge.initiated', 'App\\Models\\Admission', 23, '{\"ip_no\":\"IP01005354\"}', '::1', '2026-12-15 14:22:04');

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `patient_id` bigint(20) UNSIGNED DEFAULT NULL,
  `encounter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_no` varchar(20) NOT NULL,
  `consultant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `speciality_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_mode_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pharmacy_pay_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `bed_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `billable_bed_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admitted_at` datetime NOT NULL,
  `expected_discharge_date` date DEFAULT NULL,
  `admission_type` varchar(30) DEFAULT NULL,
  `day_care` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('in_admission','discharge_initiated','discharged') NOT NULL DEFAULT 'in_admission',
  `initiated_at` datetime DEFAULT NULL,
  `summary_committed_at` datetime DEFAULT NULL,
  `summary_completed_at` datetime DEFAULT NULL,
  `accounts_cleared_at` datetime DEFAULT NULL,
  `pharmacy_cleared_at` datetime DEFAULT NULL,
  `discharged_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `estimated_remarks` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `discharged_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `live_ip` varchar(20) GENERATED ALWAYS AS (if(`status` = 'discharged',NULL,`ip_no`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`id`, `hospital_id`, `patient_id`, `encounter_id`, `ip_no`, `consultant_id`, `speciality_id`, `payment_mode_id`, `pharmacy_pay_type_id`, `diagnosis`, `bed_type_id`, `billable_bed_type_id`, `admitted_at`, `expected_discharge_date`, `admission_type`, `day_care`, `status`, `initiated_at`, `summary_committed_at`, `summary_completed_at`, `accounts_cleared_at`, `pharmacy_cleared_at`, `discharged_at`, `remarks`, `estimated_remarks`, `created_by`, `discharged_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'IP01005290', 23, NULL, 1, NULL, 'Left pleural effusion', NULL, NULL, '2026-11-24 02:00:00', NULL, NULL, 0, 'discharged', '2026-11-27 14:24:00', '2026-11-28 09:52:50', '2026-11-28 09:52:51', '2026-11-28 09:52:53', '2026-11-28 09:52:52', '2026-11-28 09:52:53', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(2, 1, 2, 2, 'IP01005292', 21, NULL, 1, NULL, 'LOWER LIMB ANGIOPLASTY', NULL, NULL, '2026-11-24 07:40:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 06:43:31'),
(3, 1, 3, 3, 'IP01005293', 22, NULL, 1, NULL, 'CVA', NULL, NULL, '2026-11-24 08:00:00', NULL, NULL, 0, 'discharged', '2026-11-25 19:36:10', '2026-11-26 15:41:40', '2026-11-25 19:36:52', '2026-11-26 15:22:19', '2026-11-26 15:22:18', '2026-11-26 15:41:40', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(4, 1, 4, 4, 'IP01005291', 23, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-24 07:37:00', NULL, NULL, 0, 'discharged', '2026-11-25 19:12:54', '2026-11-25 19:37:02', '2026-11-25 19:37:06', '2026-11-25 19:36:51', '2026-11-25 19:13:57', '2026-11-25 19:37:06', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(5, 1, 5, 5, 'IP01005296', 26, NULL, 2, NULL, 'URCL', NULL, NULL, '2026-11-24 10:29:00', NULL, NULL, 0, 'discharge_initiated', '2026-12-11 12:51:17', NULL, '2026-12-11 13:26:23', '2026-12-11 12:57:30', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:56:23'),
(6, 1, 6, 6, 'IP01005298', 23, NULL, 3, NULL, 'PERMCATH', NULL, NULL, '2026-11-24 10:59:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 06:49:39'),
(7, 1, 7, 7, 'IP01005300', 23, NULL, 6, NULL, 'SESSIOR', NULL, NULL, '2026-11-24 11:50:00', NULL, NULL, 0, 'discharged', '2026-11-26 16:56:30', '2026-11-26 16:57:14', '2026-11-26 16:57:25', '2026-11-28 09:53:02', '2026-11-28 09:53:03', '2026-11-28 09:53:03', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(8, 1, 8, 8, 'IP01005301', 15, NULL, 2, NULL, 'PLAN ANGIO', NULL, NULL, '2026-11-24 00:43:00', NULL, NULL, 0, 'discharge_initiated', '2026-12-11 12:15:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 06:45:44'),
(9, 1, 9, 9, 'IP01005302', 23, NULL, 3, NULL, 'CKD', NULL, NULL, '2026-11-24 13:20:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-06 17:04:25'),
(10, 1, 10, 10, 'IP01005303', 23, NULL, 1, NULL, 'Breathing difficulty', NULL, NULL, '2026-11-24 13:46:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-06 17:04:39'),
(11, 1, 11, 11, 'IP01005304', 23, NULL, 4, NULL, 'DENGUE', NULL, NULL, '2026-11-24 13:51:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(12, 1, 12, 12, 'IP01005305', 23, NULL, 1, NULL, 'CKD', NULL, NULL, '2026-11-24 14:28:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:40:50'),
(13, 1, 13, 13, 'IP01005306', 23, NULL, 2, NULL, 'SEPSIS', NULL, NULL, '2026-11-24 14:35:00', NULL, NULL, 0, 'discharged', '2026-11-26 09:30:25', '2026-11-26 09:33:23', '2026-11-26 09:33:52', '2026-11-26 15:57:35', '2026-11-26 09:33:54', '2026-11-26 15:57:35', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(14, 1, 14, 14, 'IP01005307', 20, NULL, 6, NULL, 'DYSELETROLYTEMIA', NULL, NULL, '2026-11-24 17:13:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(15, 1, 15, 15, 'IP01005308', 19, NULL, 4, NULL, 'LES SKIN TAG', NULL, NULL, '2026-11-24 19:20:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:21:47'),
(16, 1, 16, 16, 'IP01005309', 23, NULL, 1, NULL, 'RTA', NULL, NULL, '2026-11-24 22:08:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 07:33:21'),
(17, 1, 17, 17, 'IP01005310', NULL, NULL, 1, NULL, 'Pancreatitis', NULL, NULL, '2026-11-24 23:07:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:33:28'),
(18, 1, 18, 18, 'IP01005350', NULL, NULL, 2, NULL, 'DENGU FEVER', NULL, NULL, '2026-11-26 13:56:00', NULL, NULL, 0, 'discharged', '2026-11-28 18:21:36', '2026-11-30 10:56:15', '2026-11-30 10:56:15', '2026-11-30 10:56:32', '2026-11-30 10:56:23', '2026-11-30 10:56:32', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(19, 1, 19, 19, 'IP01005290', NULL, NULL, 1, NULL, 'LEFT PLEURAL EFFUSION', NULL, NULL, '2026-11-24 02:07:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(20, 1, 20, 20, 'IP01005352', 23, NULL, 2, NULL, 'CKD', NULL, NULL, '2026-11-27 12:35:00', NULL, NULL, 0, 'discharged', '2026-11-28 10:07:10', '2026-11-28 19:53:40', '2026-11-28 19:53:55', '2026-11-28 20:07:28', '2026-11-28 19:49:49', '2026-11-28 20:07:28', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(21, 1, 21, 21, 'IP01005350', 18, NULL, 2, NULL, 'FEVER', NULL, NULL, '2026-11-26 23:43:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, 'room \'T2- 6\' is not in the bed master; imported unassigned', NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(22, 1, 22, 22, 'IP01005377', 7, NULL, 6, NULL, 'HERNIA', NULL, NULL, '2026-11-28 10:23:00', NULL, NULL, 0, 'discharge_initiated', '2026-12-14 13:56:20', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 08:26:20'),
(23, 1, 23, 23, 'IP01005354', 4, NULL, 1, NULL, 'AKI', NULL, NULL, '2026-11-27 07:53:00', NULL, NULL, 0, 'discharge_initiated', '2026-12-15 19:52:04', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-15 14:22:04'),
(24, 1, 24, 24, 'IP01005378', 4, NULL, 4, NULL, 'DENGUE', NULL, NULL, '2026-11-28 11:16:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 06:44:52'),
(25, 1, 25, 25, 'IP01005379', 3, NULL, 2, NULL, 'UMBILICAL HERNIA', NULL, NULL, '2026-11-28 11:53:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-03 00:06:30'),
(26, 1, 26, 26, 'IP01005380', 8, NULL, 3, NULL, 'AVF', NULL, NULL, '2026-11-28 12:03:00', NULL, NULL, 0, 'discharge_initiated', '2026-12-11 13:10:55', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:40:55'),
(27, 1, 27, 27, 'IP01005382', 4, NULL, 4, NULL, 'DENGUE', NULL, NULL, '2026-11-28 13:48:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:41:02'),
(28, 1, 28, 28, 'IP01005383', 5, NULL, 2, NULL, 'DENGUE', NULL, NULL, '2026-11-28 14:02:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(29, 1, 29, 29, 'IP01005384', 4, NULL, 5, NULL, 'ENDOVASCULAR', NULL, NULL, '2026-11-28 14:36:00', NULL, NULL, 0, 'discharged', '2026-12-01 10:20:58', '2026-12-06 21:52:28', '2026-12-06 21:52:29', '2026-12-06 21:52:31', '2026-12-03 05:43:02', '2026-12-06 21:52:31', NULL, NULL, NULL, 1, '2026-12-02 05:55:02', '2026-12-06 16:22:31'),
(30, 1, 30, 30, 'IP01005385', 18, NULL, 6, NULL, 'FEVER', NULL, NULL, '2026-11-28 15:10:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(31, 1, 31, 31, 'IP01005333', NULL, NULL, 6, NULL, 'CAG', NULL, NULL, '2026-11-26 11:30:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(32, 1, 32, 32, 'IP01005334', NULL, NULL, 6, NULL, 'Chest pain', NULL, NULL, '2026-11-26 11:45:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(33, 1, 33, 33, 'IP01005338', 17, NULL, 2, NULL, 'FEVER', NULL, NULL, '2026-11-26 14:08:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-07 11:31:15'),
(34, 1, 34, 34, 'IP01005348', 18, NULL, 1, NULL, 'GIDDINESS', NULL, NULL, '2026-11-26 22:52:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(35, 1, 35, 35, 'IP01005248', 18, NULL, 2, NULL, NULL, NULL, NULL, '2026-11-22 03:29:00', NULL, NULL, 0, 'discharged', '2026-11-28 18:23:59', '2026-11-30 10:55:54', '2026-11-30 10:55:55', '2026-11-30 10:55:42', '2026-11-30 10:55:55', '2026-11-30 10:55:55', NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(36, 1, 36, 36, 'IP01005386', NULL, NULL, 2, NULL, 'SEIZUR', NULL, NULL, '2026-11-28 15:33:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(37, 1, 37, 37, 'IP01005387', 18, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-28 15:45:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 07:33:26'),
(38, 1, 38, 38, 'IP01005388', 25, NULL, 2, NULL, 'GIDDINESS', NULL, NULL, '2026-11-28 17:01:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(39, 1, 39, 39, 'IP01005361', 24, NULL, 1, NULL, 'LSCS', NULL, NULL, '2026-11-27 18:32:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(40, 1, 40, 40, 'IP01005364', NULL, NULL, 2, NULL, 'DENGUE', NULL, NULL, '2026-11-27 15:57:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(41, 1, 41, 41, 'IP01005390', 18, NULL, 1, NULL, 'FEVER FOR EVALUATION', NULL, NULL, '2026-11-28 17:11:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(42, 1, 42, 42, 'IP01005283', 18, NULL, 4, NULL, 'CKD', NULL, NULL, '2026-11-23 18:20:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(43, 1, 43, 43, 'IP01005339', 11, NULL, 2, NULL, 'CAG', NULL, NULL, '2026-11-26 14:47:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(44, 1, 44, 44, 'IP01005373', 18, NULL, 1, NULL, 'RENAL CALCULI', NULL, NULL, '2026-11-28 14:10:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(45, 1, 45, 45, 'IP01004440', 18, NULL, 2, NULL, 'CAD', NULL, NULL, '2026-05-10 12:02:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(46, 1, 46, 46, 'IP01005294', 18, NULL, 4, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-24 21:12:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(47, 1, 47, 47, 'IP01005389', 18, NULL, 1, NULL, 'FEVER FOR EVALUATION', NULL, NULL, '2026-11-28 17:06:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(48, 1, 48, 48, 'IP01005321', 12, NULL, 1, NULL, 'WOUND DEBRIDEMENT', NULL, NULL, '2026-11-25 16:01:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(49, 1, 49, 49, 'IP01005381', 18, NULL, 1, NULL, 'CAG', NULL, NULL, '2026-11-28 12:16:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(50, 1, 50, 50, 'IP01005391', 18, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-28 18:43:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(51, 1, 51, 51, 'IP01005392', 18, NULL, 1, NULL, 'CKD', NULL, NULL, '2026-11-28 19:16:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-07 13:05:29'),
(52, 1, 52, 52, 'IP01005375', 18, NULL, 1, NULL, 'UNCONTROLLED DM', NULL, NULL, '2026-11-28 17:28:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(53, 1, 53, 53, 'IP01005366', 18, NULL, 2, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-27 17:58:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(54, 1, 54, 54, 'IP01005344', 18, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-26 14:09:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(55, 1, 55, 55, 'IP01005399', 18, NULL, 1, NULL, 'UNCONTROLLED DM', NULL, NULL, '2026-11-29 11:48:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, 'room \'ICU 2 - 1\' is not in the bed master; imported unassigned; bed ICU 2 - 1 already occupied by row 24', NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(56, 1, 56, 56, 'IP01005400', 13, NULL, 6, NULL, 'APPENDECTOMY', NULL, NULL, '2026-11-29 12:23:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(57, 1, 57, 57, 'IP01005401', 18, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-29 12:44:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(58, 1, 58, 58, 'IP01005402', 18, NULL, 1, NULL, 'DENGUE FEVER', NULL, NULL, '2026-11-29 12:45:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(59, 1, 59, 59, 'IP01005403', 12, NULL, 2, NULL, 'CELLULITIS', NULL, NULL, '2026-11-29 13:19:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(60, 1, 60, 60, 'IP01005404', 13, NULL, 2, NULL, 'APPENDECTOMY', NULL, NULL, '2026-11-29 13:45:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(61, 1, 61, 61, 'IP01005405', 10, NULL, 1, NULL, 'ABDOMEN PAIN', NULL, NULL, '2026-11-29 14:25:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(62, 1, 62, 62, 'IP01005406', 18, NULL, 4, NULL, '?CVA', NULL, NULL, '2026-11-29 14:56:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(63, 1, 63, 63, 'IP01005407', 18, NULL, 1, NULL, 'CKD', NULL, NULL, '2026-11-29 18:01:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(64, 1, 64, 64, 'IP01005408', 18, NULL, 1, NULL, 'CKD', NULL, NULL, '2026-11-29 18:41:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(65, 1, 65, 65, 'IP01005409', 14, NULL, 1, NULL, 'ABORTION', NULL, NULL, '2026-11-29 20:24:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(66, 1, 66, 66, 'IP01005410', 16, NULL, 6, NULL, 'CIRCUMCISION', NULL, NULL, '2026-11-29 20:45:00', NULL, NULL, 0, 'discharged', '2026-12-11 12:14:05', '2026-12-14 17:44:35', '2026-12-14 17:44:37', '2026-12-11 13:35:44', '2026-12-14 17:44:36', '2026-12-14 17:44:37', NULL, NULL, NULL, 1, '2026-12-02 05:55:02', '2026-12-14 12:14:37'),
(67, 1, 67, 67, 'IP01005411', 18, NULL, 1, NULL, 'DENGUE', NULL, NULL, '2026-11-30 13:31:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(68, 1, 68, 68, 'IP01005412', 23, NULL, 1, NULL, 'DENGUE', NULL, NULL, '2026-11-30 01:54:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, 'testing', NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 07:15:52'),
(69, 1, 69, 69, 'IP01005413', 4, NULL, 2, NULL, 'FEVER', NULL, NULL, '2026-11-30 10:13:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 07:13:04'),
(70, 1, 70, 70, 'IP01005415', 9, NULL, 1, NULL, 'URETHRAL STRICTURE', NULL, NULL, '2026-11-30 10:58:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(71, 1, 71, 71, 'IP01005423', 4, NULL, 1, NULL, 'PVR BLEEDING', NULL, NULL, '2026-11-30 16:06:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(72, 1, 72, 72, 'IP01005435', 23, NULL, 1, NULL, 'BREATHLESSNESS', NULL, NULL, '2026-01-12 02:15:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(73, 1, 73, 73, 'IP01005431', 23, NULL, 1, NULL, 'IGT', NULL, NULL, '2026-11-30 20:20:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 06:43:57'),
(74, 1, 74, 74, 'IP01005432', 23, NULL, 2, NULL, 'FEVER', NULL, NULL, '2026-11-30 21:57:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(75, 1, 75, 75, 'IP0100436', 23, NULL, 1, NULL, 'ABDOMENAL PAIN', NULL, NULL, '2026-01-12 04:06:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(76, 1, 76, 76, 'IP01005437', 2, NULL, 2, NULL, 'SCLEROTHERAPY', NULL, NULL, '2026-01-12 09:03:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(77, 1, 77, 77, 'IP01005438', 2, NULL, 2, NULL, 'AVF', NULL, NULL, '2026-01-12 09:34:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(78, 1, 78, 78, 'IP01005439', 4, NULL, 2, NULL, 'DENGUE', NULL, NULL, '2026-01-12 10:33:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(79, 1, 79, 79, 'IP01005440', 4, NULL, 2, NULL, 'FEVER', NULL, NULL, '2026-01-12 11:36:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(80, 1, 80, 80, 'IP01005441', 4, NULL, 2, NULL, 'DENGUE', NULL, NULL, '2026-01-12 11:42:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(81, 1, 81, 81, 'IP01005442', 4, NULL, 1, NULL, 'DENGUE', NULL, NULL, '2026-01-12 11:52:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(82, 1, 82, 82, 'IP01005443', 6, NULL, 1, NULL, 'LSCS', NULL, NULL, '2026-01-12 12:02:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, 'room \'EX 3\' is not in the bed master; imported unassigned; bed EX 3 already occupied by row 40', NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-11 07:40:44'),
(83, 1, 83, 83, 'IP01005444', 1, NULL, 5, NULL, 'ERCP STRENT REMOVAL', NULL, NULL, '2026-01-12 12:31:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(84, 1, 84, 84, 'IP01005445', 4, NULL, 2, NULL, 'DENGUE', NULL, NULL, '2026-01-12 13:31:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(85, 1, 85, 85, 'IP01005446', 4, NULL, 1, NULL, 'RTA', NULL, NULL, '2026-01-12 14:48:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(86, 1, 86, 86, 'IP01005454', 18, NULL, 1, NULL, 'PLATITUDE', NULL, NULL, '2026-01-12 20:37:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(87, 1, 87, 87, 'IP01005460', 2, NULL, 1, NULL, 'VERICOSE VENI', NULL, NULL, '2026-02-12 09:31:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(88, 1, 88, 88, 'IP0123', 1, 1, 1, NULL, NULL, NULL, NULL, '2026-12-06 17:00:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-12-06 13:43:42', '2026-12-07 13:05:19'),
(92, 1, 89, 89, 'IP0123456', 1, 1, 1, NULL, NULL, NULL, NULL, '2026-12-11 11:32:00', NULL, NULL, 0, 'discharged', '2026-12-11 11:45:43', '2026-12-11 11:45:51', '2026-12-11 11:50:14', '2026-12-11 11:50:46', '2026-12-11 11:49:34', '2026-12-11 11:50:46', NULL, NULL, 1, 1, '2026-12-11 06:04:37', '2026-12-11 06:20:46'),
(93, 1, 89, 90, 'IP01000123', NULL, 1, 1, NULL, NULL, NULL, NULL, '2026-12-14 14:03:00', NULL, NULL, 0, 'in_admission', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-12-14 08:33:42', '2026-12-14 08:33:42');

-- --------------------------------------------------------

--
-- Table structure for table `admission_sources`
--

CREATE TABLE `admission_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `beds`
--

CREATE TABLE `beds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ward_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beds`
--

INSERT INTO `beds` (`id`, `ward_id`, `code`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'ICU 1 - 1', 0, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(2, 1, 'ICU 1 - 2', 1, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(3, 1, 'ICU 1 - 3', 2, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(4, 1, 'ICU 1 - 4', 3, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(5, 1, 'ICU 1 - 5', 4, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(6, 1, 'ICU 1 - 6', 5, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(7, 1, 'ICU 1 - 7', 6, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(8, 1, 'ICU 1 - 8', 7, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(9, 1, 'ICU 1 - 9', 8, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(10, 2, 'ICU 2 - 1', 9, 1, '2026-12-02 05:55:01', '2026-12-05 13:59:49'),
(11, 2, 'ICU 2 - 2', 10, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(12, 2, 'ICU 2 - 3', 11, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(13, 2, 'ICU 2 - 4', 12, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(14, 2, 'ICU 2 - 5', 13, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(15, 2, 'ICU 2 - 6', 14, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(16, 2, 'ICU 2 - 7', 15, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(17, 2, 'ICU 2 - 8', 16, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(18, 2, 'ICU 2 - 9', 17, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(19, 2, 'ICU 2 - 10', 18, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(20, 3, 'ICU 3 - 1', 19, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(21, 3, 'ICU 3 - 2', 20, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(22, 3, 'ICU 3 - 3', 21, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(23, 3, 'ICU 3 - 4', 22, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(24, 3, 'ICU 3 - 5', 23, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(25, 3, 'ICU 3 - 6', 24, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(26, 3, 'ICU 3 - 7', 25, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(27, 3, 'ICU 3 - 8', 26, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(28, 3, 'ICU 3 - 9', 27, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(29, 3, 'ICU 3 - 10', 28, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(30, 4, 'VIP 1', 29, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(31, 5, 'EX 1', 30, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(32, 5, 'EX 2', 31, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(33, 5, 'EX 3', 32, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(34, 6, 'E1', 33, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(35, 6, 'E2', 34, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(36, 6, 'E3', 35, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(37, 6, 'E4', 36, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(38, 6, 'E5', 37, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(39, 6, 'E6', 38, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(40, 6, 'E7', 39, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(41, 6, 'E8', 40, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(42, 6, 'E9', 41, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(43, 6, 'E10', 42, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(44, 6, 'W1', 43, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(45, 6, 'W2', 44, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(46, 6, 'W3', 45, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(47, 6, 'W4', 46, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(48, 6, 'W5', 47, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(49, 6, 'W6', 48, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(50, 6, 'W7', 49, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(51, 7, 'DS 1', 50, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(52, 7, 'DS 2', 51, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(53, 7, 'DS 3', 52, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(54, 8, 'T1', 53, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(55, 8, 'T2', 54, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(56, 8, 'T3', 55, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(57, 8, 'T4', 56, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(58, 14, 'T5', 57, 1, '2026-12-02 05:55:01', '2026-12-07 12:38:15'),
(59, 14, 'T6', 58, 1, '2026-12-02 05:55:01', '2026-12-07 12:38:23'),
(60, 14, 'T7', 59, 1, '2026-12-02 05:55:01', '2026-12-07 12:38:47'),
(61, 14, 'T8', 60, 1, '2026-12-02 05:55:01', '2026-12-07 12:38:39'),
(62, 15, 'T9', 61, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:08'),
(63, 15, 'T10', 62, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:16'),
(64, 15, 'T11', 63, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:23'),
(65, 15, 'T12', 64, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:30'),
(66, 16, 'T13', 65, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:37'),
(67, 16, 'T14', 66, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:44'),
(68, 16, 'T15', 67, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:51'),
(69, 16, 'T16', 68, 1, '2026-12-02 05:55:02', '2026-12-07 12:39:56'),
(70, 8, 'T17', 69, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(71, 8, 'T18', 70, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(72, 8, 'T19', 71, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(73, 8, 'T20', 72, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(74, 8, 'T21', 73, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(75, 8, 'T22', 74, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(76, 8, 'T23', 75, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(77, 8, 'T24', 76, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(78, 8, 'T25', 77, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(79, 9, 'OT-1', 78, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(80, 9, 'OT-2', 79, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(81, 9, 'OT-3', 80, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(82, 10, 'CATH LAB', 81, 1, '2026-12-02 05:55:02', '2026-12-05 14:15:18'),
(83, 11, 'ER1', 82, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(84, 11, 'ER2', 83, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(85, 11, 'ER3', 84, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(86, 11, 'ER4', 85, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(87, 11, 'ER5', 86, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(88, 11, 'ER6', 87, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(89, 11, 'ER7', 88, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(90, 11, 'ER8', 89, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(91, 11, 'ER9', 90, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(92, 11, 'ER10', 91, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(93, 1, 'ICU 1 - 10', 10, 1, '2026-12-07 11:52:06', '2026-12-11 12:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `bed_types`
--

CREATE TABLE `bed_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bed_types`
--

INSERT INTO `bed_types` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'GENERAL', 'General', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(2, 'SEMI', 'Semi Private', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(3, 'PRIVATE', 'Private', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(4, 'ICU', 'ICU', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(5, 'DAYCARE', 'Day Care', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('east-coast-hospital-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:13:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:15:\"admissions.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:17:\"admissions.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:17:\"admissions.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:18:\"discharge.initiate\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"clearance.summary\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:18:\"clearance.accounts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:18:\"clearance.pharmacy\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:12:\"rooms.change\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:12:\"reports.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:14:\"masters.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"users.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:7:\"tv.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:7;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:10:\"audit.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:7:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"front_desk\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:4:\"ward\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:8:\"accounts\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:8:\"pharmacy\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:6:\"viewer\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:2:\"tv\";s:1:\"c\";s:3:\"web\";}}}', 1797426754);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `case_types`
--

CREATE TABLE `case_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `consultants`
--

CREATE TABLE `consultants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `speciality_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consultants`
--

INSERT INTO `consultants` (`id`, `name`, `speciality_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'DR GOWTHAM', 1, 1, '2026-12-02 05:55:02', '2026-12-06 13:43:10'),
(2, 'DR KAPIL BAGILA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(3, 'DR KUMARANGURBARAM', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(4, 'DR M VENKATRAM', 7, 1, '2026-12-02 05:55:02', '2026-12-06 13:42:24'),
(5, 'DR MANESHA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(6, 'DR NR INDU', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(7, 'DR RAY', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(8, 'DR USHAPRAVATHY', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(9, 'DR VASUDEVAN', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(10, 'DR. GOWTHAM', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(11, 'DR. MARK CHRISTOPHER', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(12, 'DR. MEGHANA BAGALKOTAR', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(13, 'DR. REHANA SULTHANA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(14, 'DR.LEENA JERENE', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(15, 'DR.MARK CHRISTOPHER', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(16, 'DR.REHENA SULTHANA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(17, 'DR.SATHGIYAVENI', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(18, 'DR.VENKATRAM', NULL, 0, '2026-12-02 05:55:02', '2026-12-07 11:54:12'),
(19, 'Dr REHANA SULTHANA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(20, 'Dr SANDOSH', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(21, 'Dr. KAPIL BAILGA', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(22, 'Dr. MURUGESAN', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(23, 'Dr. VENKATRAM', 7, 1, '2026-12-02 05:55:02', '2026-12-07 11:53:54'),
(24, 'Dr.INDU N R', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(25, 'Dr.SANDOSH. A', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(26, 'Dr.VASUDEVAN .T (UROLOGY)', NULL, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'ER', 'Emergency Room', 1, 1, '2026-12-07 14:00:15', '2026-12-08 14:00:55'),
(3, 'OT', 'Operation Theatre', 2, 1, '2026-12-07 14:00:33', '2026-12-07 14:00:33'),
(4, 'MRI_CT', 'MRI & CT', 3, 1, '2026-12-07 14:00:49', '2026-12-07 14:00:49'),
(5, 'OPD', 'OPD', 4, 1, '2026-12-07 14:00:59', '2026-12-07 14:00:59'),
(6, 'DIALYSIS', 'DIADIALYSISLYSIS', 5, 1, '2026-12-07 14:01:16', '2026-12-07 14:01:16'),
(7, 'CATHLAB', 'CATHLAB', 6, 1, '2026-12-07 14:01:31', '2026-12-07 14:01:31'),
(8, 'PHAR', 'Pharmacy', 7, 1, '2026-12-07 14:01:47', '2026-12-07 14:01:52'),
(9, 'ADMIN', 'Admin', 8, 1, '2026-12-07 14:02:09', '2026-12-07 14:02:09');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `timezone` varchar(60) NOT NULL DEFAULT 'Asia/Kolkata',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `code`, `name`, `timezone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ECH', 'East Coast Hospitals', 'Asia/Kolkata', 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `identifier_types`
--

CREATE TABLE `identifier_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(60) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `identifier_types`
--

INSERT INTO `identifier_types` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'AADHAAR', 'Aadhaar', 0, 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(2, 'ABHA', 'ABHA', 0, 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(3, 'NATIONAL_ID', 'National ID', 0, 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(4, 'PASSPORT', 'Passport', 0, 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(5, 'OTHER', 'Other government identity', 0, 1, '2026-12-14 10:02:22', '2026-12-14 10:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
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
-- Table structure for table `marketing_people`
--

CREATE TABLE `marketing_people` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `whatsapp` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marketing_people`
--

INSERT INTO `marketing_people` (`id`, `name`, `mobile`, `email`, `whatsapp`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Murugan', NULL, NULL, NULL, NULL, 1, '2026-12-08 14:01:52', '2026-12-08 14:01:52');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_02_112036_create_permission_tables', 1),
(5, '2026_12_02_120001_create_wards_table', 1),
(6, '2026_12_02_120002_create_beds_table', 1),
(7, '2026_12_02_120003_create_consultants_table', 1),
(8, '2026_12_02_120004_create_payment_modes_table', 1),
(9, '2026_12_02_120005_create_admissions_table', 1),
(10, '2026_12_02_120006_add_live_uniqueness_to_admissions_table', 1),
(11, '2026_12_02_120007_create_room_changes_table', 1),
(12, '2026_12_02_120008_create_activity_logs_table', 1),
(13, '2026_12_02_120009_add_profile_fields_to_users_table', 1),
(14, '2026_12_02_140000_make_to_bed_nullable_on_room_changes_table', 2),
(15, '2026_12_05_180000_add_patient_profile_to_admissions_table', 3),
(16, '2026_12_05_200000_create_specialities_and_link_consultants', 4),
(17, '2026_12_05_210000_replace_department_with_speciality_on_admissions', 5),
(18, '2026_12_06_190000_backfill_country_on_admissions', 6),
(19, '2026_12_07_183719_create_departments_table', 7),
(20, '2026_12_08_190000_split_patients_from_admissions', 8),
(21, '2026_12_08_192233_create_marketing_people_table', 9),
(22, '2026_12_08_193000_create_referrals_table', 10),
(23, '2026_12_11_130000_uppercase_patient_identifiers', 11),
(24, '2026_12_14_120000_create_hospitals_and_add_branch_columns', 12),
(25, '2026_12_14_120100_switch_patients_to_mrn_and_estimated_age', 12),
(26, '2026_12_14_120200_create_patient_identifiers_contacts_consents', 12),
(27, '2026_12_14_120300_create_patient_encounters_and_ip_fields', 12),
(28, '2026_12_14_120400_create_patient_bed_movements', 12),
(29, '2026_12_14_120500_link_referrals_to_encounters', 12),
(30, '2026_12_14_120600_backfill_missing_mrn', 13),
(31, '2026_12_14_120700_add_sort_order_to_identifier_types', 14),
(32, '2026_12_14_120800_add_hospital_id_to_users', 15),
(33, '2026_12_14_130000_retire_admissions_bed_id', 16),
(34, '2026_12_14_130100_retire_legacy_patient_columns', 17),
(35, '2026_12_14_130200_retire_referral_morph_columns', 17),
(36, '2026_12_14_130300_seed_referral_sources_and_backfill_encounters', 18),
(37, '2026_12_14_130400_add_secondary_doctor_referral_type', 19);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(6, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 8),
(7, 'App\\Models\\User', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `mrn` varchar(20) DEFAULT NULL,
  `op_no` varchar(20) DEFAULT NULL,
  `salutation` varchar(10) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `age_unit` enum('years','months','days') DEFAULT NULL,
  `age_recorded_on` date DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `dob_estimated` tinyint(1) NOT NULL DEFAULT 0,
  `marital_status` varchar(20) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `nationality` varchar(60) DEFAULT NULL,
  `religion` varchar(40) DEFAULT NULL,
  `occupation` varchar(60) DEFAULT NULL,
  `patient_tag` varchar(40) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `alternate_mobile` varchar(15) DEFAULT NULL,
  `whatsapp` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(60) DEFAULT NULL,
  `state` varchar(60) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `country` varchar(60) DEFAULT NULL,
  `is_vip` tinyint(1) NOT NULL DEFAULT 0,
  `is_mlc` tinyint(1) NOT NULL DEFAULT 0,
  `is_expats` tinyint(1) NOT NULL DEFAULT 0,
  `is_specially_abled` tinyint(1) NOT NULL DEFAULT 0,
  `is_newborn` tinyint(1) NOT NULL DEFAULT 0,
  `receive_sms` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `hospital_id`, `mrn`, `op_no`, `salutation`, `name`, `gender`, `age`, `age_unit`, `age_recorded_on`, `dob`, `dob_estimated`, `marital_status`, `blood_group`, `nationality`, `religion`, `occupation`, `patient_tag`, `mobile`, `alternate_mobile`, `whatsapp`, `email`, `address`, `city`, `state`, `pincode`, `country`, `is_vip`, `is_mlc`, `is_expats`, `is_specially_abled`, `is_newborn`, `receive_sms`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'MRN000001', NULL, NULL, 'MS. TANIA CRAMPE', 'female', 20, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(2, 1, 'MRN000002', NULL, NULL, 'MR MANIKANDAN', 'male', 60, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(3, 1, 'MRN000003', NULL, NULL, 'MRS AMUTHA', 'female', 75, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(4, 1, 'MRN000004', NULL, NULL, 'MR KARUNA. B', 'male', 24, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(5, 1, 'MRN000005', NULL, 'Mr.', 'JAYARAJ.R', 'male', 44, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(6, 1, 'MRN000006', NULL, NULL, 'MR.KUMAR', 'male', 54, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(7, 1, 'MRN000007', NULL, NULL, 'MR. SATHIYANARAYIN', 'male', 64, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(8, 1, 'MRN000008', NULL, NULL, 'MR. AZHAGARSAMY', 'male', 45, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(9, 1, 'MRN000009', NULL, NULL, 'MR. EZHUMALAI', 'male', 56, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(10, 1, 'MRN000010', NULL, NULL, 'MR RAMU', 'male', 65, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(11, 1, 'MRN000011', NULL, NULL, 'MR ARUL', 'male', 46, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(12, 1, 'MRN000012', NULL, NULL, 'MR MANI', 'male', 54, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(13, 1, 'MRN000013', NULL, NULL, 'MR ISAIVANAN', 'male', 27, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(14, 1, 'MRN000014', NULL, NULL, 'MRS KARPAGAM', 'female', 86, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(15, 1, 'MRN000015', NULL, NULL, 'MR SATHISH', 'male', 24, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(16, 1, 'MRN000016', NULL, NULL, 'MR. ELANGOVAN', 'male', 50, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(17, 1, 'MRN000017', NULL, NULL, 'MR. BALAJI', 'male', 36, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(18, 1, 'MRN000018', NULL, NULL, 'JAYANTH', 'male', 18, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(19, 1, 'MRN000019', NULL, NULL, 'MS.TANIA CRAMPE', 'female', 20, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(20, 1, 'MRN000020', NULL, NULL, '.', 'male', 66, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(21, 1, 'MRN000021', NULL, NULL, 'MR.JAYANTH', 'male', 18, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(22, 1, 'MRN000022', NULL, NULL, 'MR RAMESH BABU', 'male', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(23, 1, 'MRN000023', NULL, NULL, 'MR MURALIDHARAN', 'male', 55, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(24, 1, 'MRN000024', NULL, NULL, 'MR VIGNESH K', 'male', 29, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(25, 1, 'MRN000025', NULL, NULL, 'MR MARIMUTHU', 'male', 57, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(26, 1, 'MRN000026', NULL, NULL, 'MR IYYANAR', 'male', 44, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(27, 1, 'MRN000027', NULL, NULL, 'MR PRAVEENKUMAR', 'male', 26, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(28, 1, 'MRN000028', NULL, NULL, 'BABY DAAKSHYA', 'female', 7, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(29, 1, 'MRN000029', NULL, NULL, 'MR SEMMAL', 'male', 42, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(30, 1, 'MRN000030', NULL, NULL, 'MRS.YESTHAR MARRY', 'female', 66, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(31, 1, 'MRN000031', NULL, NULL, 'MR.KOLANDAIRAJ', 'male', 73, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(32, 1, 'MRN000032', NULL, NULL, 'MRS.ISABELLA', 'female', 73, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(33, 1, 'MRN000033', NULL, NULL, 'MS.DEEKSHA', 'female', 12, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(34, 1, 'MRN000034', NULL, NULL, 'MR.EDWARD', 'male', 58, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(35, 1, 'MRN000035', NULL, NULL, 'MRS.SREEDEVI', 'female', 42, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(36, 1, 'MRN000036', NULL, NULL, 'MR.RAJENDIRAN', 'male', 73, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(37, 1, 'MRN000037', NULL, NULL, 'MRS.MAHALAKSHMI', 'female', 44, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(38, 1, 'MRN000038', NULL, NULL, 'MR. JANARTHANAM', 'male', 38, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(39, 1, 'MRN000039', NULL, NULL, 'MRS.PAVITHRA', 'female', 28, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(40, 1, 'MRN000040', NULL, NULL, 'MR.VISHVAPRASATH', 'male', 26, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(41, 1, 'MRN000041', NULL, NULL, 'SUDHA', 'female', 40, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(42, 1, 'MRN000042', NULL, NULL, 'MRS. JAMUN BEEVI', 'female', 76, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(43, 1, 'MRN000043', NULL, NULL, 'MUBARAK BASHA', 'male', 40, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(44, 1, 'MRN000044', NULL, NULL, 'MR. ARULAPPAN', 'male', 61, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(45, 1, 'MRN000045', NULL, NULL, 'MR. RAGUNATHAN', 'male', 67, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(46, 1, 'MRN000046', NULL, NULL, 'MR.MANIMARAN', 'male', 48, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(47, 1, 'MRN000047', NULL, NULL, 'MR. SIVAKUMAR', 'male', 45, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(48, 1, 'MRN000048', NULL, NULL, 'MR. JAYASANKAR', 'male', 59, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(49, 1, 'MRN000049', NULL, NULL, 'MR.BASKARAN', 'male', 54, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(50, 1, 'MRN000050', NULL, NULL, 'MS. SHAJANASRI', 'female', 12, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(51, 1, 'MRN000051', NULL, NULL, 'MR. VENKATESAN', 'male', 53, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(52, 1, 'MRN000052', NULL, NULL, 'MRS. VIJAYALAKSHMI', 'female', 44, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(53, 1, 'MRN000053', NULL, NULL, 'MRS. JANANI', 'female', 35, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(54, 1, 'MRN000054', NULL, NULL, 'MR. PRASATH', 'male', 36, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(55, 1, 'MRN000055', NULL, NULL, 'MRS. DANALATCHOUMY', 'female', 85, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(56, 1, 'MRN000056', NULL, NULL, 'MRS. TAMILARASI', 'female', 56, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(57, 1, 'MRN000057', NULL, NULL, 'MRS. AMALA', 'female', 32, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(58, 1, 'MRN000058', NULL, NULL, 'MRS. LATHA', 'female', 31, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(59, 1, 'MRN000059', NULL, NULL, 'MR. THIRUGNAN SAMANDAM', 'male', 80, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(60, 1, 'MRN000060', NULL, NULL, 'MS. SWATHI SRI S', 'female', 14, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(61, 1, 'MRN000061', NULL, NULL, 'MRS. SARANYA', 'female', 36, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(62, 1, 'MRN000062', NULL, NULL, 'MR. SADAIVEL', 'male', 58, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(63, 1, 'MRN000063', NULL, NULL, 'MR.BALASUBRAMANIAN R', 'male', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(64, 1, 'MRN000064', NULL, NULL, 'MRS.JAMUN BEEVI', 'female', 76, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(65, 1, 'MRN000065', NULL, NULL, 'MRS.ANITHA', 'female', 41, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(66, 1, 'MRN000066', NULL, NULL, 'MR.VJAYAKUMAR', 'male', 60, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(67, 1, 'MRN000067', NULL, NULL, 'MRS.JASMINE', 'female', 35, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(68, 1, 'MRN000068', NULL, NULL, 'MRS.AMUTHA', 'female', 58, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(69, 1, 'MRN000069', NULL, NULL, 'MRS JAYANTHI', 'female', 58, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(70, 1, 'MRN000070', NULL, NULL, 'MR EGAAMBARAM', 'male', 68, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(71, 1, 'MRN000071', NULL, NULL, 'MRS DEVAKI', 'female', 62, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(72, 1, 'MRN000072', NULL, NULL, 'MRS. SANTHA', 'female', 54, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(73, 1, 'MRN000073', NULL, NULL, 'DR.SELVARAJ', 'male', 64, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(74, 1, 'MRN000074', NULL, NULL, 'MS. DHRISHYA', 'female', 12, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(75, 1, 'MRN000075', NULL, NULL, 'MRS.TAMLSELVI', 'female', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(76, 1, 'MRN000076', NULL, NULL, 'MRS SELVI', 'female', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(77, 1, 'MRN000077', NULL, NULL, 'MR ARUL, GNANA MANI', 'male', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(78, 1, 'MRN000078', NULL, NULL, 'MR VIKRAM', 'male', 34, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(79, 1, 'MRN000079', NULL, NULL, 'MR VINOTH KUMAR', 'male', 36, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(80, 1, 'MRN000080', NULL, NULL, 'MR SRILOHITAAKSH', 'male', 16, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(81, 1, 'MRN000081', NULL, NULL, 'MR DINESH', 'male', 21, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(82, 1, 'MRN000082', NULL, NULL, 'MRS PRIYA', 'female', 34, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(83, 1, 'MRN000083', NULL, NULL, 'MRS ARUNADEVVY', 'female', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(84, 1, 'MRN000084', NULL, NULL, 'MR VISHUPRIYAN', 'male', 20, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(85, 1, 'MRN000085', NULL, NULL, 'MR SURBRAMANI', 'male', 52, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(86, 1, 'MRN000086', NULL, NULL, 'MR.RAJU GANDHI', 'male', 39, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(87, 1, 'MRN000087', NULL, NULL, 'MR GOKUL', 'male', 28, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(88, 1, '1234567890', NULL, 'Mr.', 'JEEVA', 'male', 36, 'years', '2026-12-08', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, '8098028176', NULL, NULL, NULL, 'pondy', NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-08 13:15:51', '2026-12-08 13:15:51', NULL),
(89, 1, 'HUID123', NULL, 'Mrs.', 'SEERIN TAJ', 'female', 35, 'years', '2026-12-11', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, '7894561230', NULL, NULL, NULL, 'pondy', NULL, NULL, NULL, 'India', 0, 0, 0, 0, 0, 0, NULL, '2026-12-11 06:04:37', '2026-12-11 06:04:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_bed_movements`
--

CREATE TABLE `patient_bed_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admission_id` bigint(20) UNSIGNED NOT NULL,
  `ward_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bed_id` bigint(20) UNSIGNED NOT NULL,
  `bed_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `billable_bed_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `from_datetime` datetime NOT NULL,
  `to_datetime` datetime DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 1,
  `allocated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `current_admission` bigint(20) UNSIGNED GENERATED ALWAYS AS (if(`is_current` = 1,`admission_id`,NULL)) STORED,
  `current_bed` bigint(20) UNSIGNED GENERATED ALWAYS AS (if(`is_current` = 1,`bed_id`,NULL)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_bed_movements`
--

INSERT INTO `patient_bed_movements` (`id`, `admission_id`, `ward_id`, `room_id`, `bed_id`, `bed_type_id`, `billable_bed_type_id`, `from_datetime`, `to_datetime`, `is_current`, `allocated_by`, `created_at`, `updated_at`) VALUES
(1, 2, 1, NULL, 7, NULL, NULL, '2026-11-24 07:40:00', '2026-12-11 12:13:31', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(2, 2, 1, NULL, 7, NULL, NULL, '2026-12-11 12:13:31', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(3, 5, 6, NULL, 34, NULL, NULL, '2026-11-24 10:29:00', '2026-12-11 12:13:39', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(4, 5, 6, NULL, 34, NULL, NULL, '2026-12-11 12:13:39', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(5, 6, 8, NULL, 74, NULL, NULL, '2026-11-24 10:59:00', '2026-12-02 12:17:37', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(6, 6, 8, NULL, 54, NULL, NULL, '2026-12-02 12:17:37', '2026-12-02 12:19:10', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(7, 6, 8, NULL, 57, NULL, NULL, '2026-12-02 12:19:10', '2026-12-02 12:19:39', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(8, 6, 8, NULL, 74, NULL, NULL, '2026-12-02 12:19:39', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(9, 8, 2, NULL, 10, NULL, NULL, '2026-11-24 00:43:00', '2026-12-07 18:31:09', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(10, 8, 2, NULL, 10, NULL, NULL, '2026-12-07 18:31:09', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(11, 9, 8, NULL, 54, NULL, NULL, '2026-11-24 13:20:00', '2026-12-06 22:34:25', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(12, 9, 8, NULL, 54, NULL, NULL, '2026-12-06 22:34:25', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(13, 10, 8, NULL, 75, NULL, NULL, '2026-11-24 13:46:00', '2026-12-06 22:34:39', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(14, 10, 8, NULL, 75, NULL, NULL, '2026-12-06 22:34:39', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(15, 12, 2, NULL, 11, NULL, NULL, '2026-11-24 14:28:00', '2026-12-11 13:10:50', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(16, 12, 2, NULL, 11, NULL, NULL, '2026-12-11 13:10:50', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(17, 17, 6, NULL, 43, NULL, NULL, '2026-11-24 23:07:00', '2026-12-11 13:03:28', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(18, 17, 6, NULL, 43, NULL, NULL, '2026-12-11 13:03:28', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(19, 18, 6, NULL, 34, NULL, NULL, '2026-11-26 13:56:00', '2026-11-30 10:56:32', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(20, 19, 6, NULL, 38, NULL, NULL, '2026-11-24 02:07:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(21, 20, 2, NULL, 10, NULL, NULL, '2026-11-27 12:35:00', '2026-11-28 20:07:28', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(22, 22, 1, NULL, 1, NULL, NULL, '2026-11-28 10:23:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(23, 23, 1, NULL, 2, NULL, NULL, '2026-11-27 07:53:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(24, 24, 1, NULL, 3, NULL, NULL, '2026-11-28 11:16:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(25, 25, 1, NULL, 4, NULL, NULL, '2026-11-28 11:53:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(26, 26, 1, NULL, 5, NULL, NULL, '2026-11-28 12:03:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(27, 27, 3, NULL, 25, NULL, NULL, '2026-11-28 13:48:00', '2026-12-11 13:11:02', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(28, 27, 3, NULL, 25, NULL, NULL, '2026-12-11 13:11:02', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(29, 28, 6, NULL, 35, NULL, NULL, '2026-11-28 14:02:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(30, 29, 8, NULL, 75, NULL, NULL, '2026-11-28 14:36:00', '2026-12-03 05:45:46', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(31, 29, 8, NULL, 57, NULL, NULL, '2026-12-03 05:45:46', '2026-12-03 05:45:52', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(32, 29, 8, NULL, 75, NULL, NULL, '2026-12-03 05:45:52', '2026-12-06 21:52:31', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(33, 30, 1, NULL, 8, NULL, NULL, '2026-11-28 15:10:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(34, 31, 3, NULL, 20, NULL, NULL, '2026-11-26 11:30:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(35, 32, 3, NULL, 21, NULL, NULL, '2026-11-26 11:45:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(36, 33, 11, NULL, 83, NULL, NULL, '2026-11-26 14:08:00', '2026-12-07 17:01:15', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(37, 33, 11, NULL, 83, NULL, NULL, '2026-12-07 17:01:15', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(38, 34, 5, NULL, 32, NULL, NULL, '2026-11-26 22:52:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(39, 35, 5, NULL, 33, NULL, NULL, '2026-11-22 03:29:00', '2026-11-30 10:55:55', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(40, 36, 2, NULL, 12, NULL, NULL, '2026-11-28 15:33:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(41, 37, 6, NULL, 36, NULL, NULL, '2026-11-28 15:45:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(42, 39, 6, NULL, 37, NULL, NULL, '2026-11-27 18:32:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(43, 40, 6, NULL, 41, NULL, NULL, '2026-11-27 15:57:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(44, 41, 4, NULL, 30, NULL, NULL, '2026-11-28 17:11:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(45, 42, 14, NULL, 58, NULL, NULL, '2026-11-23 18:20:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(46, 43, 14, NULL, 60, NULL, NULL, '2026-11-26 14:47:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(47, 44, 8, NULL, 55, NULL, NULL, '2026-11-28 14:10:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(48, 45, 8, NULL, 56, NULL, NULL, '2026-05-10 12:02:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(49, 46, 14, NULL, 61, NULL, NULL, '2026-11-24 21:12:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(50, 47, 15, NULL, 62, NULL, NULL, '2026-11-28 17:06:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(51, 48, 15, NULL, 63, NULL, NULL, '2026-11-25 16:01:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(52, 49, 15, NULL, 64, NULL, NULL, '2026-11-28 12:16:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(53, 50, 6, NULL, 39, NULL, NULL, '2026-11-28 18:43:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(54, 51, 7, NULL, 51, NULL, NULL, '2026-11-28 19:16:00', '2026-12-07 18:35:29', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(55, 51, 7, NULL, 51, NULL, NULL, '2026-12-07 18:35:29', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(56, 52, 15, NULL, 65, NULL, NULL, '2026-11-28 17:28:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(57, 53, 16, NULL, 66, NULL, NULL, '2026-11-27 17:58:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(58, 54, 16, NULL, 67, NULL, NULL, '2026-11-26 14:09:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(59, 56, 2, NULL, 13, NULL, NULL, '2026-11-29 12:23:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(60, 57, 2, NULL, 14, NULL, NULL, '2026-11-29 12:44:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(61, 58, 2, NULL, 15, NULL, NULL, '2026-11-29 12:45:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(62, 59, 6, NULL, 40, NULL, NULL, '2026-11-29 13:19:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(63, 60, 6, NULL, 42, NULL, NULL, '2026-11-29 13:45:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(64, 61, 6, NULL, 45, NULL, NULL, '2026-11-29 14:25:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(65, 62, 2, NULL, 16, NULL, NULL, '2026-11-29 14:56:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(66, 63, 2, NULL, 17, NULL, NULL, '2026-11-29 18:01:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(67, 64, 3, NULL, 28, NULL, NULL, '2026-11-29 18:41:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(68, 65, 2, NULL, 18, NULL, NULL, '2026-11-29 20:24:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(69, 66, 3, NULL, 29, NULL, NULL, '2026-11-29 20:45:00', '2026-12-14 17:44:37', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 12:14:37'),
(70, 67, 2, NULL, 19, NULL, NULL, '2026-11-30 13:31:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(71, 68, 3, NULL, 22, NULL, NULL, '2026-11-30 01:54:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(72, 69, 5, NULL, 33, NULL, NULL, '2026-11-30 10:13:00', '2026-12-02 12:43:04', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(73, 69, 5, NULL, 33, NULL, NULL, '2026-12-02 12:43:04', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(74, 70, 16, NULL, 68, NULL, NULL, '2026-11-30 10:58:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(75, 71, 14, NULL, 59, NULL, NULL, '2026-11-30 16:06:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(76, 72, 3, NULL, 24, NULL, NULL, '2026-01-12 02:15:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(77, 73, 5, NULL, 31, NULL, NULL, '2026-11-30 20:20:00', '2026-12-11 12:13:57', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(78, 73, 5, NULL, 31, NULL, NULL, '2026-12-11 12:13:57', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(79, 74, 3, NULL, 26, NULL, NULL, '2026-11-30 21:57:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(80, 75, 3, NULL, 27, NULL, NULL, '2026-01-12 04:06:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(81, 76, 16, NULL, 69, NULL, NULL, '2026-01-12 09:03:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(82, 77, 6, NULL, 50, NULL, NULL, '2026-01-12 09:34:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(83, 78, 6, NULL, 44, NULL, NULL, '2026-01-12 10:33:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(84, 79, 6, NULL, 46, NULL, NULL, '2026-01-12 11:36:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(85, 80, 6, NULL, 47, NULL, NULL, '2026-01-12 11:42:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(86, 81, 6, NULL, 48, NULL, NULL, '2026-01-12 11:52:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(87, 82, 1, NULL, 9, NULL, NULL, '2026-01-12 12:02:00', '2026-12-11 13:10:44', 0, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(88, 82, 1, NULL, 9, NULL, NULL, '2026-12-11 13:10:44', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(89, 83, 8, NULL, 70, NULL, NULL, '2026-01-12 12:31:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(90, 84, 8, NULL, 71, NULL, NULL, '2026-01-12 13:31:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(91, 85, 8, NULL, 72, NULL, NULL, '2026-01-12 14:48:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(92, 86, 6, NULL, 49, NULL, NULL, '2026-01-12 20:37:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(93, 87, 8, NULL, 73, NULL, NULL, '2026-02-12 09:31:00', NULL, 1, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(94, 88, 3, NULL, 23, NULL, NULL, '2026-12-06 17:00:00', '2026-12-07 18:35:19', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(95, 88, 3, NULL, 23, NULL, NULL, '2026-12-07 18:35:19', NULL, 1, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(96, 92, 1, NULL, 93, NULL, NULL, '2026-12-11 11:32:00', '2026-12-11 11:45:34', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(97, 92, 1, NULL, 93, NULL, NULL, '2026-12-11 11:45:34', '2026-12-11 11:50:46', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(98, 15, 1, NULL, 6, NULL, NULL, '2026-12-14 15:51:29', '2026-12-14 15:51:47', 0, 1, '2026-12-14 10:21:29', '2026-12-14 10:21:47'),
(99, 15, 8, NULL, 76, NULL, NULL, '2026-12-14 15:51:47', NULL, 1, 1, '2026-12-14 10:21:47', '2026-12-14 10:21:47'),
(100, 16, 8, NULL, 57, NULL, NULL, '2026-12-14 18:01:04', NULL, 1, 1, '2026-12-14 12:31:04', '2026-12-14 12:31:04');

-- --------------------------------------------------------

--
-- Table structure for table `patient_consents`
--

CREATE TABLE `patient_consents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `consent_type` varchar(40) NOT NULL,
  `granted` tinyint(1) NOT NULL DEFAULT 0,
  `granted_at` datetime DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_consents`
--

INSERT INTO `patient_consents` (`id`, `patient_id`, `consent_type`, `granted`, `granted_at`, `recorded_by`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(2, 2, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(3, 3, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(4, 4, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(5, 5, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(6, 6, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(7, 7, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(8, 8, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(9, 9, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(10, 10, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(11, 11, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(12, 12, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(13, 13, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(14, 14, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(15, 15, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(16, 16, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(17, 17, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(18, 18, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(19, 19, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(20, 20, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(21, 21, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(22, 22, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(23, 23, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(24, 24, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(25, 25, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(26, 26, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(27, 27, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(28, 28, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(29, 29, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(30, 30, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(31, 31, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(32, 32, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(33, 33, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(34, 34, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(35, 35, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(36, 36, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(37, 37, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(38, 38, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(39, 39, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(40, 40, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(41, 41, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:22', '2026-12-14 10:02:22'),
(42, 42, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(43, 43, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(44, 44, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(45, 45, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(46, 46, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(47, 47, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(48, 48, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(49, 49, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(50, 50, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(51, 51, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(52, 52, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(53, 53, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(54, 54, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(55, 55, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(56, 56, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(57, 57, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(58, 58, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(59, 59, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(60, 60, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(61, 61, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(62, 62, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(63, 63, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(64, 64, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(65, 65, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(66, 66, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(67, 67, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(68, 68, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(69, 69, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(70, 70, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(71, 71, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(72, 72, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(73, 73, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(74, 74, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(75, 75, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(76, 76, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(77, 77, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(78, 78, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(79, 79, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(80, 80, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(81, 81, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(82, 82, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(83, 83, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(84, 84, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(85, 85, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(86, 86, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(87, 87, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(88, 88, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(89, 89, 'sms', 0, NULL, NULL, NULL, '2026-12-14 10:02:23', '2026-12-14 10:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `patient_contacts`
--

CREATE TABLE `patient_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `relation` varchar(30) DEFAULT NULL,
  `contact_name` varchar(120) NOT NULL,
  `mobile_no` varchar(15) NOT NULL,
  `alternate_mobile_no` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_emergency_contact` tinyint(1) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_encounters`
--

CREATE TABLE `patient_encounters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `encounter_no` varchar(30) NOT NULL,
  `encounter_type` enum('OP','IP','DAYCARE') NOT NULL,
  `encounter_date` datetime NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patient_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `price_list_id` bigint(20) UNSIGNED DEFAULT NULL,
  `case_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_mlc` tinyint(1) NOT NULL DEFAULT 0,
  `is_expats` tinyint(1) NOT NULL DEFAULT 0,
  `source_of_admission_id` bigint(20) UNSIGNED DEFAULT NULL,
  `referral_source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `referral_source_name` varchar(150) DEFAULT NULL,
  `referral_doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `secondary_doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patient_status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estimated_amount` decimal(14,2) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_encounters`
--

INSERT INTO `patient_encounters` (`id`, `hospital_id`, `patient_id`, `encounter_no`, `encounter_type`, `encounter_date`, `department_id`, `doctor_id`, `patient_type_id`, `price_list_id`, `case_type_id`, `is_mlc`, `is_expats`, `source_of_admission_id`, `referral_source_id`, `referral_source_name`, `referral_doctor_id`, `secondary_doctor_id`, `patient_status_id`, `estimated_amount`, `remarks`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ENC000001', 'IP', '2026-11-24 02:00:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(2, 1, 2, 'ENC000002', 'IP', '2026-11-24 07:40:00', NULL, 21, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(3, 1, 3, 'ENC000003', 'IP', '2026-11-24 08:00:00', NULL, 22, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(4, 1, 4, 'ENC000004', 'IP', '2026-11-24 07:37:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(5, 1, 5, 'ENC000005', 'IP', '2026-11-24 10:29:00', NULL, 26, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(6, 1, 6, 'ENC000006', 'IP', '2026-11-24 10:59:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(7, 1, 7, 'ENC000007', 'IP', '2026-11-24 11:50:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(8, 1, 8, 'ENC000008', 'IP', '2026-11-24 00:43:00', NULL, 15, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(9, 1, 9, 'ENC000009', 'IP', '2026-11-24 13:20:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(10, 1, 10, 'ENC000010', 'IP', '2026-11-24 13:46:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 6, 'Mr Murugan Marketing', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(11, 1, 11, 'ENC000011', 'IP', '2026-11-24 13:51:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(12, 1, 12, 'ENC000012', 'IP', '2026-11-24 14:28:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(13, 1, 13, 'ENC000013', 'IP', '2026-11-24 14:35:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR HARAN (ICU)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(14, 1, 14, 'ENC000014', 'IP', '2026-11-24 17:13:00', NULL, 20, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(15, 1, 15, 'ENC000015', 'IP', '2026-11-24 19:20:00', NULL, 19, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(16, 1, 16, 'ENC000016', 'IP', '2026-11-24 22:08:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR. WILLIAM (MKT)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(17, 1, 17, 'ENC000017', 'IP', '2026-11-24 23:07:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR. WILLIAM (MKT)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(18, 1, 18, 'ENC000018', 'IP', '2026-11-26 13:56:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(19, 1, 19, 'ENC000019', 'IP', '2026-11-24 02:07:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(20, 1, 20, 'ENC000020', 'IP', '2026-11-27 12:35:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(21, 1, 21, 'ENC000021', 'IP', '2026-11-26 23:43:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'room \'T2- 6\' is not in the bed master; imported unassigned', NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(22, 1, 22, 'ENC000022', 'IP', '2026-11-28 10:23:00', NULL, 7, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(23, 1, 23, 'ENC000023', 'IP', '2026-11-27 07:53:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, 6, 'DR DHANYA (ER)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(24, 1, 24, 'ENC000024', 'IP', '2026-11-28 11:16:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR MURUGAN (MARKETING )', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(25, 1, 25, 'ENC000025', 'IP', '2026-11-28 11:53:00', NULL, 3, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR MURUGAN (MARKETING )', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(26, 1, 26, 'ENC000026', 'IP', '2026-11-28 12:03:00', NULL, 8, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(27, 1, 27, 'ENC000027', 'IP', '2026-11-28 13:48:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR TAMILKUMARAN (INSURANCE)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(28, 1, 28, 'ENC000028', 'IP', '2026-11-28 14:02:00', NULL, 5, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(29, 1, 29, 'ENC000029', 'IP', '2026-11-28 14:36:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(30, 1, 30, 'ENC000030', 'IP', '2026-11-28 15:10:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(31, 1, 31, 'ENC000031', 'IP', '2026-11-26 11:30:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(32, 1, 32, 'ENC000032', 'IP', '2026-11-26 11:45:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(33, 1, 33, 'ENC000033', 'IP', '2026-11-26 14:08:00', NULL, 17, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(34, 1, 34, 'ENC000034', 'IP', '2026-11-26 22:52:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(35, 1, 35, 'ENC000035', 'IP', '2026-11-22 03:29:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(36, 1, 36, 'ENC000036', 'IP', '2026-11-28 15:33:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(37, 1, 37, 'ENC000037', 'IP', '2026-11-28 15:45:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(38, 1, 38, 'ENC000038', 'IP', '2026-11-28 17:01:00', NULL, 25, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(39, 1, 39, 'ENC000039', 'IP', '2026-11-27 18:32:00', NULL, 24, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(40, 1, 40, 'ENC000040', 'IP', '2026-11-27 15:57:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR.PARATHAMAN - INSURANCE', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(41, 1, 41, 'ENC000041', 'IP', '2026-11-28 17:11:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(42, 1, 42, 'ENC000042', 'IP', '2026-11-23 18:20:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(43, 1, 43, 'ENC000043', 'IP', '2026-11-26 14:47:00', NULL, 11, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(44, 1, 44, 'ENC000044', 'IP', '2026-11-28 14:10:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(45, 1, 45, 'ENC000045', 'IP', '2026-05-10 12:02:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(46, 1, 46, 'ENC000046', 'IP', '2026-11-24 21:12:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(47, 1, 47, 'ENC000047', 'IP', '2026-11-28 17:06:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(48, 1, 48, 'ENC000048', 'IP', '2026-11-25 16:01:00', NULL, 12, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(49, 1, 49, 'ENC000049', 'IP', '2026-11-28 12:16:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(50, 1, 50, 'ENC000050', 'IP', '2026-11-28 18:43:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(51, 1, 51, 'ENC000051', 'IP', '2026-11-28 19:16:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(52, 1, 52, 'ENC000052', 'IP', '2026-11-28 17:28:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(53, 1, 53, 'ENC000053', 'IP', '2026-11-27 17:58:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(54, 1, 54, 'ENC000054', 'IP', '2026-11-26 14:09:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(55, 1, 55, 'ENC000055', 'IP', '2026-11-29 11:48:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'room \'ICU 2 - 1\' is not in the bed master; imported unassigned; bed ICU 2 - 1 already occupied by row 24', NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(56, 1, 56, 'ENC000056', 'IP', '2026-11-29 12:23:00', NULL, 13, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(57, 1, 57, 'ENC000057', 'IP', '2026-11-29 12:44:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(58, 1, 58, 'ENC000058', 'IP', '2026-11-29 12:45:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(59, 1, 59, 'ENC000059', 'IP', '2026-11-29 13:19:00', NULL, 12, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(60, 1, 60, 'ENC000060', 'IP', '2026-11-29 13:45:00', NULL, 13, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(61, 1, 61, 'ENC000061', 'IP', '2026-11-29 14:25:00', NULL, 10, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(62, 1, 62, 'ENC000062', 'IP', '2026-11-29 14:56:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR. SIVA (CATH LAB)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(63, 1, 63, 'ENC000063', 'IP', '2026-11-29 18:01:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(64, 1, 64, 'ENC000064', 'IP', '2026-11-29 18:41:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(65, 1, 65, 'ENC000065', 'IP', '2026-11-29 20:24:00', NULL, 14, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(66, 1, 66, 'ENC000066', 'IP', '2026-11-29 20:45:00', NULL, 16, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(67, 1, 67, 'ENC000067', 'IP', '2026-11-30 13:31:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(68, 1, 68, 'ENC000068', 'IP', '2026-11-30 01:54:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'testing', NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(69, 1, 69, 'ENC000069', 'IP', '2026-11-30 10:13:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR RAMALINGAM GM S', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(70, 1, 70, 'ENC000070', 'IP', '2026-11-30 10:58:00', NULL, 9, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(71, 1, 71, 'ENC000071', 'IP', '2026-11-30 16:06:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(72, 1, 72, 'ENC000072', 'IP', '2026-01-12 02:15:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(73, 1, 73, 'ENC000073', 'IP', '2026-11-30 20:20:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR.MURUGAN(MKT)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(74, 1, 74, 'ENC000074', 'IP', '2026-11-30 21:57:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(75, 1, 75, 'ENC000075', 'IP', '2026-01-12 04:06:00', NULL, 23, NULL, NULL, NULL, 0, 0, NULL, 6, 'MR.MURUGAN(MKT)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 11:45:25'),
(76, 1, 76, 'ENC000076', 'IP', '2026-01-12 09:03:00', NULL, 2, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(77, 1, 77, 'ENC000077', 'IP', '2026-01-12 09:34:00', NULL, 2, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(78, 1, 78, 'ENC000078', 'IP', '2026-01-12 10:33:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(79, 1, 79, 'ENC000079', 'IP', '2026-01-12 11:36:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(80, 1, 80, 'ENC000080', 'IP', '2026-01-12 11:42:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(81, 1, 81, 'ENC000081', 'IP', '2026-01-12 11:52:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(82, 1, 82, 'ENC000082', 'IP', '2026-01-12 12:02:00', NULL, 6, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'room \'EX 3\' is not in the bed master; imported unassigned; bed EX 3 already occupied by row 40', NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(83, 1, 83, 'ENC000083', 'IP', '2026-01-12 12:31:00', NULL, 1, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(84, 1, 84, 'ENC000084', 'IP', '2026-01-12 13:31:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(85, 1, 85, 'ENC000085', 'IP', '2026-01-12 14:48:00', NULL, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(86, 1, 86, 'ENC000086', 'IP', '2026-01-12 20:37:00', NULL, 18, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(87, 1, 87, 'ENC000087', 'IP', '2026-02-12 09:31:00', NULL, 2, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 05:55:02', '2026-12-14 10:02:23'),
(88, 1, 88, 'ENC000088', 'IP', '2026-12-06 17:00:00', NULL, 1, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-06 13:43:42', '2026-12-14 10:02:23'),
(89, 1, 89, 'ENC000092', 'IP', '2026-12-11 11:32:00', NULL, 1, NULL, NULL, NULL, 0, 0, NULL, 1, NULL, 1, NULL, NULL, NULL, NULL, 1, '2026-12-11 06:04:37', '2026-12-14 11:45:25'),
(90, 1, 89, 'ENC000093', 'IP', '2026-12-14 14:03:00', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-14 08:33:42', '2026-12-14 10:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `patient_identifiers`
--

CREATE TABLE `patient_identifiers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `identifier_type_id` bigint(20) UNSIGNED NOT NULL,
  `identifier_number` text NOT NULL,
  `identifier_hash` varchar(64) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_statuses`
--

CREATE TABLE `patient_statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_types`
--

CREATE TABLE `patient_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_modes`
--

CREATE TABLE `payment_modes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(60) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_modes`
--

INSERT INTO `payment_modes` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CASH', 'Cash', 0, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(2, 'INS', 'Insurance', 1, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(3, 'CM', 'Chief Minister scheme', 2, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(4, 'PMJ', 'PMJAY scheme', 3, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(5, 'ESI', 'ESI', 4, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02'),
(6, 'ECHS', 'ECHS', 5, 1, '2026-12-02 05:55:02', '2026-12-02 05:55:02');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admissions.view', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(2, 'admissions.create', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(3, 'admissions.update', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(4, 'discharge.initiate', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(5, 'clearance.summary', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(6, 'clearance.accounts', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(7, 'clearance.pharmacy', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(8, 'rooms.change', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(9, 'reports.view', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(10, 'masters.manage', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(11, 'users.manage', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(12, 'tv.view', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(13, 'audit.view', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy_pay_types`
--

CREATE TABLE `pharmacy_pay_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pharmacy_pay_types`
--

INSERT INTO `pharmacy_pay_types` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CASH', 'Cash', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23'),
(2, 'CREDIT', 'Credit', 0, 1, '2026-12-14 10:02:23', '2026-12-14 10:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `price_lists`
--

CREATE TABLE `price_lists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `encounter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('self','doctor','secondary_doctor','marketing','staff','ambulance','outside_doctor') NOT NULL,
  `consultant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `marketing_person_id` bigint(20) UNSIGNED DEFAULT NULL,
  `staff_employee_code` varchar(40) DEFAULT NULL,
  `staff_name` varchar(120) DEFAULT NULL,
  `ambulance_name` varchar(120) DEFAULT NULL,
  `ambulance_mobile` varchar(15) DEFAULT NULL,
  `outside_doctor_name` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `referrals`
--

INSERT INTO `referrals` (`id`, `encounter_id`, `type`, `consultant_id`, `marketing_person_id`, `staff_employee_code`, `staff_name`, `ambulance_name`, `ambulance_mobile`, `outside_doctor_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(2, 2, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(3, 3, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(4, 4, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(5, 5, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(6, 6, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(7, 7, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(8, 8, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(9, 9, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(10, 10, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'Mr Murugan Marketing', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(11, 11, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(12, 12, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(13, 13, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR HARAN (ICU)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(14, 14, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(15, 15, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(16, 16, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR. WILLIAM (MKT)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(17, 17, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR. WILLIAM (MKT)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(18, 18, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(19, 18, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(20, 19, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(21, 19, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(22, 23, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'DR DHANYA (ER)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(23, 24, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR MURUGAN (MARKETING )', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(24, 25, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR MURUGAN (MARKETING )', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(25, 27, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR TAMILKUMARAN (INSURANCE)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(26, 40, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR.PARATHAMAN - INSURANCE', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(27, 62, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR. SIVA (CATH LAB)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(28, 69, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR RAMALINGAM GM S', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(29, 73, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR.MURUGAN(MKT)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(30, 75, 'outside_doctor', NULL, NULL, NULL, NULL, NULL, NULL, 'MR.MURUGAN(MKT)', '2026-12-08 14:06:27', '2026-12-08 14:06:27'),
(32, 89, 'self', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-11 06:05:34', '2026-12-11 06:05:34'),
(33, 89, 'doctor', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-11 06:05:34', '2026-12-11 06:05:34'),
(34, 89, 'ambulance', NULL, NULL, NULL, NULL, 'Coastal', NULL, NULL, '2026-12-11 06:05:34', '2026-12-11 06:05:34');

-- --------------------------------------------------------

--
-- Table structure for table `referral_sources`
--

CREATE TABLE `referral_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `referral_sources`
--

INSERT INTO `referral_sources` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SELF', 'Self', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(2, 'DOCTOR', 'Doctor', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(3, 'MARKETING', 'Marketing', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(4, 'STAFF', 'Staff', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(5, 'AMBULANCE', 'Ambulance', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(6, 'OUTSIDE_DOCTOR', 'Outside doctor', 0, 1, '2026-12-14 11:45:25', '2026-12-14 11:45:25'),
(7, 'SECONDARY_DOCTOR', 'Secondary doctor', 0, 1, '2026-12-14 11:50:25', '2026-12-14 11:50:25');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(2, 'front_desk', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(3, 'ward', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(4, 'accounts', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(5, 'pharmacy', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(6, 'viewer', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(7, 'tv', 'web', '2026-12-02 05:55:01', '2026-12-02 05:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 3),
(5, 1),
(5, 3),
(6, 1),
(6, 2),
(6, 4),
(7, 1),
(7, 5),
(8, 1),
(8, 2),
(8, 3),
(9, 1),
(9, 2),
(9, 4),
(10, 1),
(11, 1),
(12, 1),
(12, 7),
(13, 1);

-- --------------------------------------------------------

--
-- Table structure for table `room_changes`
--

CREATE TABLE `room_changes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admission_id` bigint(20) UNSIGNED NOT NULL,
  `from_bed_id` bigint(20) UNSIGNED DEFAULT NULL,
  `to_bed_id` bigint(20) UNSIGNED DEFAULT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_changes`
--

INSERT INTO `room_changes` (`id`, `admission_id`, `from_bed_id`, `to_bed_id`, `changed_by`, `created_at`, `updated_at`) VALUES
(1, 6, NULL, 54, 1, '2026-12-02 06:47:37', '2026-12-02 06:47:37'),
(2, 6, 54, 57, 1, '2026-12-02 06:49:10', '2026-12-02 06:49:10'),
(3, 6, 57, 74, 1, '2026-12-02 06:49:39', '2026-12-02 06:49:39'),
(4, 69, 43, 33, 1, '2026-12-02 07:13:04', '2026-12-02 07:13:04'),
(5, 29, 7, 57, 1, '2026-12-03 00:15:46', '2026-12-03 00:15:46'),
(6, 29, 57, 75, 1, '2026-12-03 00:15:52', '2026-12-03 00:15:52'),
(7, 9, NULL, 54, 1, '2026-12-06 17:04:25', '2026-12-06 17:04:25'),
(8, 10, NULL, 75, 1, '2026-12-06 17:04:39', '2026-12-06 17:04:39'),
(9, 33, 31, 83, 1, '2026-12-07 11:31:15', '2026-12-07 11:31:15'),
(10, 8, NULL, 10, 1, '2026-12-07 13:01:09', '2026-12-07 13:01:09'),
(11, 88, NULL, 23, 1, '2026-12-07 13:05:19', '2026-12-07 13:05:19'),
(12, 51, 9, 51, 1, '2026-12-07 13:05:29', '2026-12-07 13:05:29'),
(13, 92, NULL, 93, 1, '2026-12-11 06:15:34', '2026-12-11 06:15:34'),
(14, 2, NULL, 7, 1, '2026-12-11 06:43:31', '2026-12-11 06:43:31'),
(15, 5, NULL, 34, 1, '2026-12-11 06:43:39', '2026-12-11 06:43:39'),
(16, 73, 25, 31, 1, '2026-12-11 06:43:57', '2026-12-11 06:43:57'),
(17, 17, NULL, 43, 1, '2026-12-11 07:33:28', '2026-12-11 07:33:28'),
(18, 82, NULL, 9, 1, '2026-12-11 07:40:44', '2026-12-11 07:40:44'),
(19, 12, NULL, 11, 1, '2026-12-11 07:40:50', '2026-12-11 07:40:50'),
(20, 27, 6, 25, 1, '2026-12-11 07:41:02', '2026-12-11 07:41:02'),
(21, 15, NULL, 6, 1, '2026-12-14 10:21:29', '2026-12-14 10:21:29'),
(22, 15, 6, 76, 1, '2026-12-14 10:21:47', '2026-12-14 10:21:47'),
(23, 16, NULL, 57, 1, '2026-12-14 12:31:04', '2026-12-14 12:31:04');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2ALqZbiv6kwkZysVAhaInnBzpgux6majsLIDTRW0', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:153.0) Gecko/20100101 Firefox/153.0', 'eyJfdG9rZW4iOiJtMzJzZzdld2p4ZWZ6OWNQZFJHS1JrSTVaTlZvejB3TGFxaU02YjlpIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3ZhbmlzaC10cmFuc2Zvcm0tcGF0cm9sLm5ncm9rLWZyZWUuZGV2Iiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI4YzA2MDg5Mzc1MDI5NzA0YjA0OTRkNjNjZDE2NjVmM2ZjZDY0OThlZjljMzVhOTRiZjI4MWFlMjZlZTNlZjRlIn0=', 1797345676),
('8LzzfUgWguYQ0AiwOPF4Nxwe09OuwkGOSkCos0PR', NULL, '::1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJRUzFpam1ubVlpNlY3WEg5T1VlbjBqZnI0b0lnY0lqMjdrZENPQVBtIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797340365),
('qoYpIicCfduMHgKAn9V3P9Jt8Zm5DsfEZmL636Gk', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 OPR/142.0.0.0', 'eyJfdG9rZW4iOiJPNkw0NWxLRlFqYlFMZTh5UlJHam9aZ3MzM0hoYnFZbDUyZzlwZ0JMIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3ZhbmlzaC10cmFuc2Zvcm0tcGF0cm9sLm5ncm9rLWZyZWUuZGV2XC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI4YzA2MDg5Mzc1MDI5NzA0YjA0OTRkNjNjZDE2NjVmM2ZjZDY0OThlZjljMzVhOTRiZjI4MWFlMjZlZTNlZjRlIn0=', 1797346130);

-- --------------------------------------------------------

--
-- Table structure for table `specialities`
--

CREATE TABLE `specialities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialities`
--

INSERT INTO `specialities` (`id`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'General Medicine', 0, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(2, 'General Surgery', 1, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(3, 'Cardiology', 2, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(4, 'Orthopaedics', 3, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(5, 'Neurology', 4, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(6, 'Neurosurgery', 5, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(7, 'Nephrology', 6, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(8, 'Urology', 7, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(9, 'Pulmonology', 8, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(10, 'Gastroenterology', 9, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(11, 'Endocrinology', 10, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(12, 'Oncology', 11, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(13, 'Paediatrics', 12, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(14, 'Obstetrics & Gynaecology', 13, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(15, 'ENT', 14, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(16, 'Ophthalmology', 15, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(17, 'Dermatology', 16, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(18, 'Psychiatry', 17, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(19, 'Anaesthesiology', 18, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(20, 'Critical Care', 19, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(21, 'Radiology', 20, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(22, 'Dentistry', 21, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(23, 'Physiotherapy', 22, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40'),
(24, 'Emergency Medicine', 23, 1, '2026-12-05 14:19:40', '2026-12-05 14:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `username` varchar(60) NOT NULL,
  `employee_code` varchar(30) DEFAULT NULL,
  `designation` varchar(60) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `hospital_id`, `name`, `username`, `employee_code`, `designation`, `is_active`, `last_login_at`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'System Administrator', 'admin', NULL, 'Administrator', 1, '2026-12-15 14:18:24', 'admin@eastcoasthospital.local', NULL, '$2y$12$lgqWOVeVwzv5qwFUZxpykOInZbgYVA33ddWd0zgQEPAi8JoHtepve', 'XrvUUYrun5yJbShZJm9scTCxEmN7wSpdlkrJgH2o28xlzxsuJn9z3buM1T1Q', '2026-12-02 05:55:01', '2026-12-15 14:18:24'),
(2, 1, 'Front Desk', 'frontdesk', NULL, 'Admission desk', 1, '2026-12-06 15:29:19', 'frontdesk@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', 'KDdOl7wBGnbT5VVM9569axw3iYsqaSV1UXESCR0sCABJjl2xuud3wr1eSoyl', '2026-12-02 05:55:01', '2026-12-06 15:29:19'),
(3, 1, 'Ward Nurse', 'ward', NULL, 'Staff nurse', 1, '2026-12-11 08:03:07', 'ward@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', 'iBoglA54BO8AQZKnfI84pgkKPCgx65lDnmJN5DHlol7tbQl8hB2nSPXAW2DW', '2026-12-02 05:55:01', '2026-12-11 08:03:07'),
(4, 1, 'Accounts', 'accounts', NULL, 'Billing', 1, '2026-12-11 08:05:32', 'accounts@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', 'DAHbz0JNUIJs4OpfdyctKmmV52ycB4GUjB9anTCmeAYiqZh0Z78pJSOnwFZK', '2026-12-02 05:55:01', '2026-12-11 08:05:32'),
(5, 1, 'Pharmacy', 'pharmacy', NULL, 'Pharmacy', 1, '2026-12-11 08:07:56', 'pharmacy@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', 'wj8MzP1rJYoYPNspOCflxBwZPcsACOKSKoJs4JDx1jmCQpNdTrGUrEtN7jpS', '2026-12-02 05:55:01', '2026-12-11 08:07:56'),
(6, 1, 'Report Viewer', 'viewer', NULL, 'Management', 1, '2026-12-11 08:09:43', 'viewer@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', '86JzMXjMsyEPtO4faAxdOa8Hx6Br7vIADFDOinpDzTV2O1ybJEAQyxp0B7m3', '2026-12-02 05:55:01', '2026-12-11 08:09:43'),
(7, 1, 'Ward TV', 'tv', NULL, 'Kiosk display', 1, '2026-12-11 08:09:23', 'tv@eastcoasthospital.local', NULL, '$2y$12$N8lEcio5EjMA/Fa1t42v9OoynLbUFsoQhqMeFMkwYu9e5gWWOoO92', '7didVZ6WdjRgXzTHOmWF874ETUFSB55IZNhxvrTKot9Y3OmMKM3NKCXrN21W', '2026-12-02 05:55:01', '2026-12-11 08:09:23');

-- --------------------------------------------------------

--
-- Table structure for table `wards`
--

CREATE TABLE `wards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(60) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wards`
--

INSERT INTO `wards` (`id`, `code`, `name`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ICU 1', 'ICU 1', 1, 1, '2026-12-02 05:55:01', '2026-12-07 12:36:02'),
(2, 'ICU 2', 'ICU 2', 1, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(3, 'ICU 3', 'ICU 3', 1, 1, '2026-12-02 05:55:01', '2026-12-07 12:36:12'),
(4, 'VIP', 'VIP', 3, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(5, 'EX', 'Executive', 4, 1, '2026-12-02 05:55:01', '2026-12-07 12:18:09'),
(6, 'SW', 'Special Ward', 5, 1, '2026-12-02 05:55:01', '2026-12-07 12:20:12'),
(7, 'DS', 'DS', 6, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(8, 'TETRA 1', 'Tetra 1', 7, 1, '2026-12-02 05:55:01', '2026-12-07 12:57:35'),
(9, 'OT', 'Operation Theatre', 8, 1, '2026-12-02 05:55:01', '2026-12-07 12:17:28'),
(10, 'Cath Lab', 'Cath Lab', 9, 1, '2026-12-02 05:55:01', '2026-12-02 05:55:01'),
(11, 'ER', 'Emergency Room', 10, 1, '2026-12-02 05:55:01', '2026-12-07 12:17:05'),
(14, 'TETRA 2', 'Tetra 2', 7, 1, '2026-12-07 12:18:58', '2026-12-07 12:36:35'),
(15, 'TETRA 3', 'Tetra 3', 7, 1, '2026-12-07 12:19:06', '2026-12-07 12:36:40'),
(16, 'TETRA 4', 'Tetra 4', 7, 1, '2026-12-07 12:19:14', '2026-12-07 12:36:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admissions_live_ip_unique` (`live_ip`),
  ADD UNIQUE KEY `admissions_encounter_id_unique` (`encounter_id`),
  ADD KEY `admissions_consultant_id_foreign` (`consultant_id`),
  ADD KEY `admissions_payment_mode_id_foreign` (`payment_mode_id`),
  ADD KEY `admissions_created_by_foreign` (`created_by`),
  ADD KEY `admissions_discharged_by_foreign` (`discharged_by`),
  ADD KEY `admissions_ip_no_index` (`ip_no`),
  ADD KEY `admissions_status_index` (`status`),
  ADD KEY `admissions_admitted_at_index` (`admitted_at`),
  ADD KEY `admissions_discharged_at_index` (`discharged_at`),
  ADD KEY `admissions_speciality_id_foreign` (`speciality_id`),
  ADD KEY `admissions_patient_id_foreign` (`patient_id`),
  ADD KEY `admissions_hospital_id_admitted_at_index` (`hospital_id`,`admitted_at`),
  ADD KEY `admissions_bed_type_id_foreign` (`bed_type_id`),
  ADD KEY `admissions_billable_bed_type_id_foreign` (`billable_bed_type_id`),
  ADD KEY `admissions_pharmacy_pay_type_id_foreign` (`pharmacy_pay_type_id`);

--
-- Indexes for table `admission_sources`
--
ALTER TABLE `admission_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admission_sources_code_unique` (`code`);

--
-- Indexes for table `beds`
--
ALTER TABLE `beds`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `beds_code_unique` (`code`),
  ADD KEY `beds_ward_id_is_active_index` (`ward_id`,`is_active`);

--
-- Indexes for table `bed_types`
--
ALTER TABLE `bed_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bed_types_code_unique` (`code`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `case_types`
--
ALTER TABLE `case_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_types_code_unique` (`code`);

--
-- Indexes for table `consultants`
--
ALTER TABLE `consultants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `consultants_name_unique` (`name`),
  ADD KEY `consultants_speciality_id_is_active_index` (`speciality_id`,`is_active`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hospitals_code_unique` (`code`);

--
-- Indexes for table `identifier_types`
--
ALTER TABLE `identifier_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifier_types_code_unique` (`code`);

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
-- Indexes for table `marketing_people`
--
ALTER TABLE `marketing_people`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patients_hospital_id_mrn_unique` (`hospital_id`,`mrn`),
  ADD KEY `patients_op_no_index` (`op_no`),
  ADD KEY `patients_hospital_id_name_index` (`hospital_id`,`name`),
  ADD KEY `patients_created_by_foreign` (`created_by`);

--
-- Indexes for table `patient_bed_movements`
--
ALTER TABLE `patient_bed_movements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bed_movement_current_admission` (`current_admission`),
  ADD UNIQUE KEY `bed_movement_current_bed` (`current_bed`),
  ADD KEY `patient_bed_movements_ward_id_foreign` (`ward_id`),
  ADD KEY `patient_bed_movements_bed_type_id_foreign` (`bed_type_id`),
  ADD KEY `patient_bed_movements_billable_bed_type_id_foreign` (`billable_bed_type_id`),
  ADD KEY `patient_bed_movements_allocated_by_foreign` (`allocated_by`),
  ADD KEY `patient_bed_movements_admission_id_from_datetime_index` (`admission_id`,`from_datetime`),
  ADD KEY `patient_bed_movements_bed_id_is_current_index` (`bed_id`,`is_current`);

--
-- Indexes for table `patient_consents`
--
ALTER TABLE `patient_consents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_consents_recorded_by_foreign` (`recorded_by`),
  ADD KEY `patient_consents_patient_id_consent_type_index` (`patient_id`,`consent_type`);

--
-- Indexes for table `patient_contacts`
--
ALTER TABLE `patient_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_contacts_patient_id_foreign` (`patient_id`);

--
-- Indexes for table `patient_encounters`
--
ALTER TABLE `patient_encounters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_encounters_hospital_id_encounter_no_unique` (`hospital_id`,`encounter_no`),
  ADD KEY `patient_encounters_department_id_foreign` (`department_id`),
  ADD KEY `patient_encounters_patient_type_id_foreign` (`patient_type_id`),
  ADD KEY `patient_encounters_price_list_id_foreign` (`price_list_id`),
  ADD KEY `patient_encounters_case_type_id_foreign` (`case_type_id`),
  ADD KEY `patient_encounters_source_of_admission_id_foreign` (`source_of_admission_id`),
  ADD KEY `patient_encounters_referral_source_id_foreign` (`referral_source_id`),
  ADD KEY `patient_encounters_referral_doctor_id_foreign` (`referral_doctor_id`),
  ADD KEY `patient_encounters_secondary_doctor_id_foreign` (`secondary_doctor_id`),
  ADD KEY `patient_encounters_patient_status_id_foreign` (`patient_status_id`),
  ADD KEY `patient_encounters_created_by_foreign` (`created_by`),
  ADD KEY `patient_encounters_patient_id_encounter_date_index` (`patient_id`,`encounter_date`),
  ADD KEY `patient_encounters_doctor_id_encounter_date_index` (`doctor_id`,`encounter_date`);

--
-- Indexes for table `patient_identifiers`
--
ALTER TABLE `patient_identifiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_identifier_unique` (`hospital_id`,`identifier_type_id`,`identifier_hash`),
  ADD KEY `patient_identifiers_identifier_type_id_foreign` (`identifier_type_id`),
  ADD KEY `patient_identifiers_patient_id_identifier_type_id_index` (`patient_id`,`identifier_type_id`);

--
-- Indexes for table `patient_statuses`
--
ALTER TABLE `patient_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_statuses_code_unique` (`code`);

--
-- Indexes for table `patient_types`
--
ALTER TABLE `patient_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_types_code_unique` (`code`);

--
-- Indexes for table `payment_modes`
--
ALTER TABLE `payment_modes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_modes_code_unique` (`code`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `pharmacy_pay_types`
--
ALTER TABLE `pharmacy_pay_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pharmacy_pay_types_code_unique` (`code`);

--
-- Indexes for table `price_lists`
--
ALTER TABLE `price_lists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `price_lists_code_unique` (`code`);

--
-- Indexes for table `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `referrals_consultant_id_foreign` (`consultant_id`),
  ADD KEY `referrals_marketing_person_id_foreign` (`marketing_person_id`),
  ADD KEY `referrals_encounter_id_foreign` (`encounter_id`);

--
-- Indexes for table `referral_sources`
--
ALTER TABLE `referral_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `referral_sources_code_unique` (`code`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `room_changes`
--
ALTER TABLE `room_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_changes_from_bed_id_foreign` (`from_bed_id`),
  ADD KEY `room_changes_changed_by_foreign` (`changed_by`),
  ADD KEY `room_changes_admission_id_created_at_index` (`admission_id`,`created_at`),
  ADD KEY `room_changes_to_bed_id_foreign` (`to_bed_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `specialities`
--
ALTER TABLE `specialities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specialities_name_unique` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_employee_code_unique` (`employee_code`),
  ADD KEY `users_hospital_id_foreign` (`hospital_id`);

--
-- Indexes for table `wards`
--
ALTER TABLE `wards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wards_code_unique` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=331;

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `admission_sources`
--
ALTER TABLE `admission_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `beds`
--
ALTER TABLE `beds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `bed_types`
--
ALTER TABLE `bed_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `case_types`
--
ALTER TABLE `case_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `consultants`
--
ALTER TABLE `consultants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `identifier_types`
--
ALTER TABLE `identifier_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marketing_people`
--
ALTER TABLE `marketing_people`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `patient_bed_movements`
--
ALTER TABLE `patient_bed_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `patient_consents`
--
ALTER TABLE `patient_consents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `patient_contacts`
--
ALTER TABLE `patient_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_encounters`
--
ALTER TABLE `patient_encounters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `patient_identifiers`
--
ALTER TABLE `patient_identifiers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_statuses`
--
ALTER TABLE `patient_statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_types`
--
ALTER TABLE `patient_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_modes`
--
ALTER TABLE `payment_modes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pharmacy_pay_types`
--
ALTER TABLE `pharmacy_pay_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `price_lists`
--
ALTER TABLE `price_lists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `referral_sources`
--
ALTER TABLE `referral_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `room_changes`
--
ALTER TABLE `room_changes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `specialities`
--
ALTER TABLE `specialities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wards`
--
ALTER TABLE `wards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_bed_type_id_foreign` FOREIGN KEY (`bed_type_id`) REFERENCES `bed_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_billable_bed_type_id_foreign` FOREIGN KEY (`billable_bed_type_id`) REFERENCES `bed_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_consultant_id_foreign` FOREIGN KEY (`consultant_id`) REFERENCES `consultants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_discharged_by_foreign` FOREIGN KEY (`discharged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_encounter_id_foreign` FOREIGN KEY (`encounter_id`) REFERENCES `patient_encounters` (`id`),
  ADD CONSTRAINT `admissions_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  ADD CONSTRAINT `admissions_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `admissions_payment_mode_id_foreign` FOREIGN KEY (`payment_mode_id`) REFERENCES `payment_modes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_pharmacy_pay_type_id_foreign` FOREIGN KEY (`pharmacy_pay_type_id`) REFERENCES `pharmacy_pay_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `beds`
--
ALTER TABLE `beds`
  ADD CONSTRAINT `beds_ward_id_foreign` FOREIGN KEY (`ward_id`) REFERENCES `wards` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `consultants`
--
ALTER TABLE `consultants`
  ADD CONSTRAINT `consultants_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patients_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`);

--
-- Constraints for table `patient_bed_movements`
--
ALTER TABLE `patient_bed_movements`
  ADD CONSTRAINT `patient_bed_movements_admission_id_foreign` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_bed_movements_allocated_by_foreign` FOREIGN KEY (`allocated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_bed_movements_bed_id_foreign` FOREIGN KEY (`bed_id`) REFERENCES `beds` (`id`),
  ADD CONSTRAINT `patient_bed_movements_bed_type_id_foreign` FOREIGN KEY (`bed_type_id`) REFERENCES `bed_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_bed_movements_billable_bed_type_id_foreign` FOREIGN KEY (`billable_bed_type_id`) REFERENCES `bed_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_bed_movements_ward_id_foreign` FOREIGN KEY (`ward_id`) REFERENCES `wards` (`id`);

--
-- Constraints for table `patient_consents`
--
ALTER TABLE `patient_consents`
  ADD CONSTRAINT `patient_consents_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_consents_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_contacts`
--
ALTER TABLE `patient_contacts`
  ADD CONSTRAINT `patient_contacts_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_encounters`
--
ALTER TABLE `patient_encounters`
  ADD CONSTRAINT `patient_encounters_case_type_id_foreign` FOREIGN KEY (`case_type_id`) REFERENCES `case_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `consultants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  ADD CONSTRAINT `patient_encounters_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `patient_encounters_patient_status_id_foreign` FOREIGN KEY (`patient_status_id`) REFERENCES `patient_statuses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_patient_type_id_foreign` FOREIGN KEY (`patient_type_id`) REFERENCES `patient_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_price_list_id_foreign` FOREIGN KEY (`price_list_id`) REFERENCES `price_lists` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_referral_doctor_id_foreign` FOREIGN KEY (`referral_doctor_id`) REFERENCES `consultants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_referral_source_id_foreign` FOREIGN KEY (`referral_source_id`) REFERENCES `referral_sources` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_secondary_doctor_id_foreign` FOREIGN KEY (`secondary_doctor_id`) REFERENCES `consultants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patient_encounters_source_of_admission_id_foreign` FOREIGN KEY (`source_of_admission_id`) REFERENCES `admission_sources` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_identifiers`
--
ALTER TABLE `patient_identifiers`
  ADD CONSTRAINT `patient_identifiers_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`),
  ADD CONSTRAINT `patient_identifiers_identifier_type_id_foreign` FOREIGN KEY (`identifier_type_id`) REFERENCES `identifier_types` (`id`),
  ADD CONSTRAINT `patient_identifiers_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `referrals`
--
ALTER TABLE `referrals`
  ADD CONSTRAINT `referrals_consultant_id_foreign` FOREIGN KEY (`consultant_id`) REFERENCES `consultants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `referrals_encounter_id_foreign` FOREIGN KEY (`encounter_id`) REFERENCES `patient_encounters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `referrals_marketing_person_id_foreign` FOREIGN KEY (`marketing_person_id`) REFERENCES `marketing_people` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_changes`
--
ALTER TABLE `room_changes`
  ADD CONSTRAINT `room_changes_admission_id_foreign` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_changes_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `room_changes_from_bed_id_foreign` FOREIGN KEY (`from_bed_id`) REFERENCES `beds` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `room_changes_to_bed_id_foreign` FOREIGN KEY (`to_bed_id`) REFERENCES `beds` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
