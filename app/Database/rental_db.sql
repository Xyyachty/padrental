-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2026 at 04:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_db`
--

--
-- Table structure for table `access_logs`
--

CREATE TABLE `access_logs` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` VARCHAR(20) DEFAULT NULL,
  `customer_id` INT(11) UNSIGNED DEFAULT NULL,
  `tenant_name` VARCHAR(255) DEFAULT NULL,
  `pad_id` VARCHAR(20) DEFAULT NULL,
  `fingerprint_record_id` INT(11) DEFAULT NULL,
  `pin` VARCHAR(10) DEFAULT NULL,
  `status` ENUM('granted','denied') NOT NULL DEFAULT 'granted',
  `access_type` ENUM('keypad','card','app','fingerprint') NOT NULL DEFAULT 'keypad',
  `access_date` DATE NOT NULL,
  `access_time` TIME NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `access_logs`
--

INSERT INTO `access_logs` (`id`, `tenant_id`, `customer_id`, `tenant_name`, `pad_id`, `fingerprint_record_id`, `pin`, `status`, `access_type`, `access_date`, `access_time`, `created_at`) VALUES
(1, '1', 3, 'Juan Dela Cruz', 'A101', NULL, '123456', 'granted', 'keypad', '2026-02-17', '14:30:00', '2026-02-17 14:59:41'),
(2, '1', 3, 'Test Tenant', 'A2', NULL, '123456', 'granted', 'keypad', '2026-02-17', '16:30:00', '2026-02-17 17:00:45'),
(3, '1', 3, 'Xyron Sandigan', 'A2', NULL, '123456', 'granted', 'keypad', '2026-02-17', '23:19:35', '2026-02-17 23:19:35'),
(4, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '00:10:09', '2026-02-18 00:10:09'),
(7, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '01:32:33', '2026-02-18 01:32:33'),
(8, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '01:45:22', '2026-02-18 01:45:22'),
(9, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '02:24:20', '2026-02-18 02:24:20'),
(10, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '02:30:04', '2026-02-18 02:30:04'),
(11, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '03:05:09', '2026-02-18 03:05:09'),
(12, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '03:28:39', '2026-02-18 03:28:39'),
(13, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '04:00:27', '2026-02-18 04:00:27'),
(14, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '04:02:44', '2026-02-18 04:02:44'),
(15, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '09:01:48', '2026-02-18 09:01:48'),
(16, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '09:05:48', '2026-02-18 09:05:48'),
(17, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '09:07:34', '2026-02-18 09:07:34'),
(18, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '09:08:35', '2026-02-18 09:08:35'),
(19, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '09:54:20', '2026-02-18 09:54:20'),
(20, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '10:06:18', '2026-02-18 10:06:18'),
(21, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '11:24:50', '2026-02-18 11:24:50'),
(22, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '12:45:47', '2026-02-18 12:45:47'),
(23, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '13:28:23', '2026-02-18 13:28:23'),
(24, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-02-18', '13:59:50', '2026-02-18 13:59:51'),
(25, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-02-18', '14:01:17', '2026-02-18 14:01:17'),
(26, '5', 8, 'Kim Deceirdo', 'B2', NULL, '000000', 'granted', 'keypad', '2026-02-18', '15:03:30', '2026-02-18 15:03:30'),
(27, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-03-04', '01:31:36', '2026-03-04 01:31:36'),
(28, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-03-04', '01:49:00', '2026-03-04 01:49:00'),
(29, 'fingerprint', NULL, 'Unknown', '1', NULL, '', 'granted', '', '2026-03-06', '17:41:00', '2026-03-06 17:41:00'),
(30, 'fingerprint', NULL, 'Unknown', '1', NULL, '', 'granted', '', '2026-03-06', '17:53:43', '2026-03-06 17:53:43'),
(31, 'fingerprint', NULL, 'Unknown', '1', NULL, '', 'granted', '', '2026-03-06', '17:56:00', '2026-03-06 17:56:00'),
(32, 'fingerprint', NULL, 'Unknown', '1', NULL, '', 'granted', '', '2026-03-06', '18:30:50', '2026-03-06 18:30:50'),
(33, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-06', '18:34:33', '2026-03-06 18:34:33'),
(34, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-06', '18:42:35', '2026-03-06 18:42:35'),
(35, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-06', '18:48:18', '2026-03-06 18:48:18'),
(36, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-06', '18:52:21', '2026-03-06 18:52:21'),
(37, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-06', '19:06:34', '2026-03-06 19:06:34'),
(38, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-03-06', '19:07:25', '2026-03-06 19:07:25'),
(39, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-09', '14:28:23', '2026-03-09 14:28:23'),
(40, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-09', '14:28:45', '2026-03-09 14:28:45'),
(41, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-03-09', '14:29:49', '2026-03-09 14:29:49'),
(42, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '22:42:43', '2026-03-10 22:42:43'),
(43, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-03-10', '22:44:21', '2026-03-10 22:44:21'),
(44, '1', 3, 'Xyron Sandigan', 'A2', NULL, '111111', 'granted', 'keypad', '2026-03-10', '22:45:21', '2026-03-10 22:45:21'),
(45, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '22:52:02', '2026-03-10 22:52:02'),
(46, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:00:55', '2026-03-10 23:00:55'),
(47, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:08:31', '2026-03-10 23:08:31'),
(48, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:09:13', '2026-03-10 23:09:13'),
(49, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:28:53', '2026-03-10 23:28:53'),
(50, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:29:06', '2026-03-10 23:29:06'),
(51, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-10', '23:37:38', '2026-03-10 23:37:38'),
(52, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-11', '00:02:56', '2026-03-11 00:02:56'),
(53, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:03:30', '2026-03-11 00:03:30'),
(54, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:03:43', '2026-03-11 00:03:43'),
(55, '1', 3, 'Xyron Sandigan', 'A2', NULL, '555555', 'granted', 'keypad', '2026-03-11', '00:05:06', '2026-03-11 00:05:06'),
(56, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-11', '00:11:40', '2026-03-11 00:11:40'),
(57, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:12:27', '2026-03-11 00:12:27'),
(58, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-11', '00:13:05', '2026-03-11 00:13:05'),
(59, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:13:27', '2026-03-11 00:13:27'),
(60, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:15:19', '2026-03-11 00:15:19'),
(61, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:17:29', '2026-03-11 00:17:29'),
(62, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:26:54', '2026-03-11 00:26:54'),
(63, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-11', '00:27:08', '2026-03-11 00:27:08'),
(64, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-13', '14:20:28', '2026-03-13 14:20:28'),
(65, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-13', '14:31:00', '2026-03-13 14:31:00'),
(66, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-13', '14:32:54', '2026-03-13 14:32:54'),
(67, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-13', '14:56:23', '2026-03-13 14:56:23'),
(68, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-13', '14:56:52', '2026-03-13 14:56:52'),
(69, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-13', '14:56:59', '2026-03-13 14:56:59'),
(70, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-13', '14:57:12', '2026-03-13 14:57:12'),
(71, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-13', '15:08:26', '2026-03-13 15:08:26'),
(72, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-13', '15:32:41', '2026-03-13 15:32:41'),
(73, 'fingerprint', NULL, 'Unknown', '2', NULL, '', 'granted', 'fingerprint', '2026-03-13', '15:36:16', '2026-03-13 15:36:16'),
(74, 'fingerprint', NULL, 'Unknown', '2', NULL, '', 'granted', 'fingerprint', '2026-03-13', '15:37:36', '2026-03-13 15:37:36'),
(75, 'fingerprint', NULL, 'Unknown', '2', NULL, '', 'granted', 'fingerprint', '2026-03-13', '15:37:47', '2026-03-13 15:37:47'),
(76, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-13', '15:38:52', '2026-03-13 15:38:52'),
(77, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-13', '15:39:04', '2026-03-13 15:39:04'),
(78, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-13', '15:39:15', '2026-03-13 15:39:15'),
(79, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-13', '15:39:33', '2026-03-13 15:39:33'),
(81, '13', 15, 'Vincent Micutuan', 'D2', 15, '', 'granted', 'fingerprint', '2026-03-13', '15:44:31', '2026-03-13 15:44:31'),
(82, '13', 15, 'Vincent Micutuan', 'D2', 15, '', 'granted', 'fingerprint', '2026-03-13', '15:44:41', '2026-03-13 15:44:41'),
(83, 'fingerprint', NULL, 'Unknown', '5', NULL, '', 'granted', 'fingerprint', '2026-03-13', '16:10:08', '2026-03-13 16:10:08'),
(84, '13', 15, 'Vincent Micutuan', 'D2', 15, '', 'granted', 'fingerprint', '2026-03-13', '16:10:50', '2026-03-13 16:10:50'),
(85, '13', 15, 'Vincent Micutuan', 'D2', 15, '', 'granted', 'fingerprint', '2026-03-13', '16:10:57', '2026-03-13 16:10:57'),
(86, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-03-13', '16:25:42', '2026-03-13 16:25:42'),
(87, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-03-13', '16:25:58', '2026-03-13 16:25:58'),
(88, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-03-13', '16:26:04', '2026-03-13 16:26:04'),
(89, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-03-13', '16:26:12', '2026-03-13 16:26:12'),
(90, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-03-13', '16:26:50', '2026-03-13 16:26:50'),
(91, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-03-13', '16:30:54', '2026-03-13 16:30:54'),
(92, '3', 5, 'Metch Simene', 'B1', NULL, '888888', 'granted', 'keypad', '2026-03-13', '16:33:20', '2026-03-13 16:33:20'),
(93, 'fingerprint', NULL, 'Unknown', '3', NULL, '', 'granted', 'fingerprint', '2026-03-16', '15:02:26', '2026-03-16 15:02:26'),
(94, 'fingerprint', NULL, 'Unknown', '3', NULL, '', 'granted', 'fingerprint', '2026-03-16', '15:03:38', '2026-03-16 15:03:38'),
(95, 'fingerprint', NULL, 'Unknown', '3', NULL, '', 'granted', 'fingerprint', '2026-03-16', '15:04:20', '2026-03-16 15:04:20'),
(96, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:06:05', '2026-03-16 15:06:05'),
(97, 'fingerprint', NULL, 'Unknown', '3', NULL, '', 'granted', 'fingerprint', '2026-03-16', '15:10:05', '2026-03-16 15:10:05'),
(98, 'fingerprint', NULL, 'Unknown', '3', NULL, '', 'granted', 'fingerprint', '2026-03-16', '15:10:32', '2026-03-16 15:10:32'),
(99, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:17:30', '2026-03-16 15:17:30'),
(100, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:20:14', '2026-03-16 15:20:14'),
(101, '13', 15, 'Vincent Micutuan', 'D2', 15, '', 'granted', 'fingerprint', '2026-03-16', '15:21:22', '2026-03-16 15:21:22'),
(102, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:22:09', '2026-03-16 15:22:09'),
(103, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:28:52', '2026-03-16 15:28:52'),
(104, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:31:03', '2026-03-16 15:31:03'),
(105, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:31:43', '2026-03-16 15:31:43'),
(106, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:35:17', '2026-03-16 15:35:17'),
(107, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:35:57', '2026-03-16 15:35:57'),
(108, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:36:13', '2026-03-16 15:36:13'),
(109, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:36:36', '2026-03-16 15:36:36'),
(110, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:46:34', '2026-03-16 15:46:34'),
(111, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-16', '15:47:11', '2026-03-16 15:47:11'),
(112, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-16', '15:47:48', '2026-03-16 15:47:48'),
(113, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-17', '00:40:19', '2026-03-17 00:40:19'),
(114, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-17', '00:53:55', '2026-03-17 00:53:55'),
(115, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '00:56:07', '2026-03-17 00:56:07'),
(116, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '01:26:26', '2026-03-17 01:26:26'),
(117, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '01:26:38', '2026-03-17 01:26:38'),
(118, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '02:42:14', '2026-03-17 02:42:14'),
(119, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-03-17', '02:42:47', '2026-03-17 02:42:47'),
(120, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '02:44:30', '2026-03-17 02:44:30'),
(121, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '02:58:22', '2026-03-17 02:58:22'),
(122, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '13:40:13', '2026-03-17 13:40:13'),
(123, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-17', '13:41:06', '2026-03-17 13:41:06'),
(124, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '13:55:35', '2026-03-17 13:55:35'),
(125, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-17', '13:55:56', '2026-03-17 13:55:56'),
(131, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '14:04:20', '2026-03-17 14:04:20'),
(132, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '14:04:44', '2026-03-17 14:04:44'),
(133, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '14:05:12', '2026-03-17 14:05:12'),
(134, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-03-17', '14:05:32', '2026-03-17 14:05:32'),
(135, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-03-17', '14:08:37', '2026-03-17 14:08:37'),
(136, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-17', '14:09:23', '2026-03-17 14:09:23'),
(137, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-17', '14:10:03', '2026-03-17 14:10:03'),
(138, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-17', '14:10:22', '2026-03-17 14:10:22'),
(139, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-03-17', '14:10:36', '2026-03-17 14:10:36'),
(140, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-03-17', '14:11:19', '2026-03-17 14:11:19'),
(141, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-03-18', '12:23:48', '2026-03-18 12:23:48'),
(142, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-18', '12:52:58', '2026-03-18 12:52:58'),
(143, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-18', '12:53:06', '2026-03-18 12:53:06'),
(144, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-18', '12:53:36', '2026-03-18 12:53:36'),
(145, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-03-18', '12:59:03', '2026-03-18 12:59:03'),
(146, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-18', '13:11:04', '2026-03-18 13:11:04'),
(147, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-03-18', '13:17:22', '2026-03-18 13:17:22'),
(148, '16', 18, 'Auron Paderr', 'E1', 20, '', 'granted', 'fingerprint', '2026-03-25', '14:07:33', '2026-03-25 14:07:33'),
(149, '16', 18, 'Auron Paderr', 'E1', NULL, '123456', 'granted', 'keypad', '2026-03-25', '14:08:53', '2026-03-25 14:08:53'),
(150, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:13', '2026-03-19 16:54:13'),
(151, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:13', '2026-03-19 16:54:13'),
(152, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:15', '2026-03-19 16:54:15'),
(153, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:31', '2026-03-19 16:54:31'),
(154, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:38', '2026-03-19 16:54:38'),
(155, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:44', '2026-03-19 16:54:44'),
(156, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:54:53', '2026-03-19 16:54:53'),
(157, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-03-19', '16:55:12', '2026-03-19 16:55:12'),
(158, '16', 18, 'Auron Paderr', 'E1', 20, '', 'granted', 'fingerprint', '2026-03-19', '17:00:42', '2026-03-19 17:00:42'),
(159, '17', 19, 'Edmar Ubatay', 'D1', NULL, '1234', 'granted', 'keypad', '2026-03-19', '17:01:45', '2026-03-19 17:01:45'),
(160, '20', 23, 'Soydelz Delz', '5', NULL, '968074', 'granted', 'keypad', '2026-04-04', '00:14:01', '2026-04-04 00:14:01'),
(161, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-04', '00:19:40', '2026-04-04 00:19:40'),
(162, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-04', '00:21:54', '2026-04-04 00:21:54'),
(163, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-04', '04:24:13', '2026-04-04 04:24:13'),
(164, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-04', '04:24:19', '2026-04-04 04:24:19'),
(165, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-04', '04:24:25', '2026-04-04 04:24:25'),
(166, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-04', '04:24:51', '2026-04-04 04:24:51'),
(167, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-05', '01:50:29', '2026-04-05 01:50:29'),
(168, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-05', '01:51:58', '2026-04-05 01:51:58'),
(169, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-05', '02:25:24', '2026-04-05 02:25:24'),
(170, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-05', '02:25:30', '2026-04-05 02:25:30'),
(171, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-05', '02:49:13', '2026-04-05 02:49:13'),
(172, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-05', '02:49:39', '2026-04-05 02:49:39'),
(173, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-05', '02:50:23', '2026-04-05 02:50:23'),
(174, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-05', '20:58:57', '2026-04-05 20:58:57'),
(175, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-05', '21:01:04', '2026-04-05 21:01:04'),
(176, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-05', '21:23:05', '2026-04-05 21:23:05'),
(177, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-05', '21:23:20', '2026-04-05 21:23:20'),
(178, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-04-05', '21:24:02', '2026-04-05 21:24:02'),
(179, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-05', '21:24:17', '2026-04-05 21:24:17'),
(180, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '21:42:03', '2026-04-05 21:42:03'),
(181, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '22:14:12', '2026-04-05 22:14:12'),
(182, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '22:18:24', '2026-04-05 22:18:24'),
(183, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-05', '22:19:25', '2026-04-05 22:19:25'),
(184, '19', 22, 'Allan Medez', '4', NULL, '245976', 'granted', 'keypad', '2026-04-05', '22:35:15', '2026-04-05 22:35:15'),
(185, '19', 22, 'Allan Medez', '4', NULL, '092614', 'granted', 'keypad', '2026-04-05', '22:36:41', '2026-04-05 22:36:41'),
(186, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-05', '22:37:07', '2026-04-05 22:37:07'),
(187, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-05', '22:40:26', '2026-04-05 22:40:26'),
(188, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '22:40:39', '2026-04-05 22:40:39'),
(189, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '22:40:47', '2026-04-05 22:40:47'),
(190, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-05', '22:41:14', '2026-04-05 22:41:14'),
(191, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-05', '22:41:21', '2026-04-05 22:41:21'),
(192, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-05', '22:41:31', '2026-04-05 22:41:31'),
(193, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-04-05', '22:52:53', '2026-04-05 22:52:53'),
(194, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-05', '22:53:02', '2026-04-05 22:53:02'),
(195, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-05', '22:53:10', '2026-04-05 22:53:10'),
(196, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-05', '22:53:18', '2026-04-05 22:53:18'),
(197, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-05', '22:53:24', '2026-04-05 22:53:24'),
(198, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-05', '22:53:59', '2026-04-05 22:53:59'),
(199, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-05', '22:54:06', '2026-04-05 22:54:06'),
(200, '21', 24, 'Justine  Suazo', 'L1', 27, '', 'granted', 'fingerprint', '2026-04-05', '23:02:12', '2026-04-05 23:02:12'),
(201, '21', 24, 'Justine  Suazo', 'L1', NULL, '600613', 'granted', 'keypad', '2026-04-05', '23:03:17', '2026-04-05 23:03:17'),
(202, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-05', '23:39:53', '2026-04-05 23:39:53'),
(203, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-05', '23:40:00', '2026-04-05 23:40:00'),
(204, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-06', '09:21:35', '2026-04-06 09:21:35'),
(205, '1', 3, 'Xyron Sandigan', 'A2', 28, '', 'granted', 'fingerprint', '2026-04-06', '09:40:57', '2026-04-06 09:40:57'),
(206, '1', 3, 'Xyron Sandigan', 'A2', 28, '', 'granted', 'fingerprint', '2026-04-06', '09:41:04', '2026-04-06 09:41:04'),
(207, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-06', '12:18:35', '2026-04-06 12:18:35'),
(208, '23', 25, 'Ameril Sarip', 'G2', 30, '', 'granted', 'fingerprint', '2026-04-06', '12:21:23', '2026-04-06 12:21:23'),
(209, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '12:22:49', '2026-04-06 12:22:49'),
(210, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '13:22:20', '2026-04-06 13:22:21'),
(211, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-06', '13:32:09', '2026-04-06 13:32:09'),
(218, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-06', '13:38:46', '2026-04-06 13:38:46'),
(219, '20', 23, 'Soydelz Delz', '5', NULL, '092619', 'granted', 'keypad', '2026-04-06', '13:51:28', '2026-04-06 13:51:28'),
(220, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-04-06', '14:28:48', '2026-04-06 14:28:48'),
(221, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-06', '14:29:15', '2026-04-06 14:29:15'),
(222, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-06', '14:29:23', '2026-04-06 14:29:23'),
(223, '15', 17, 'Xykie Sandigan', 'E2', 18, '', 'granted', 'fingerprint', '2026-04-06', '14:30:11', '2026-04-06 14:30:11'),
(224, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '14:30:20', '2026-04-06 14:30:20'),
(225, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '14:30:46', '2026-04-06 14:30:46'),
(226, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-06', '14:31:13', '2026-04-06 14:31:13'),
(227, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-06', '14:31:21', '2026-04-06 14:31:21'),
(228, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-06', '14:31:47', '2026-04-06 14:31:47'),
(229, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-04-06', '14:53:45', '2026-04-06 14:53:45'),
(230, '20', 23, 'Soydelz Delz', '5', NULL, '092610', 'granted', 'keypad', '2026-04-06', '15:16:50', '2026-04-06 15:16:50'),
(231, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '15:18:23', '2026-04-06 15:18:23'),
(232, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-06', '15:19:34', '2026-04-06 15:19:34'),
(233, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-06', '15:20:15', '2026-04-06 15:20:15'),
(234, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-06', '23:49:46', '2026-04-06 23:49:46'),
(235, 'unknown', NULL, 'Unknown', 'unknown', NULL, '1', 'denied', 'keypad', '2026-04-07', '00:30:27', '2026-04-07 00:30:27'),
(236, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-07', '00:33:26', '2026-04-07 00:33:26'),
(237, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-07', '00:33:52', '2026-04-07 00:33:52'),
(238, 'unknown', NULL, 'Unknown', 'unknown', NULL, '54', 'denied', 'keypad', '2026-04-07', '00:35:58', '2026-04-07 00:35:58'),
(239, 'unknown', NULL, 'Unknown', 'unknown', NULL, '28', 'denied', 'keypad', '2026-04-07', '00:36:12', '2026-04-07 00:36:12'),
(240, 'unknown', NULL, 'Unknown', 'unknown', NULL, '3', 'denied', 'keypad', '2026-04-07', '00:41:21', '2026-04-07 00:41:21'),
(241, 'unknown', NULL, 'Unknown', 'unknown', NULL, '8', 'denied', 'keypad', '2026-04-07', '00:41:26', '2026-04-07 00:41:26'),
(242, 'unknown', NULL, 'Unknown', 'unknown', NULL, '55', 'denied', 'keypad', '2026-04-07', '00:41:32', '2026-04-07 00:41:32'),
(243, '23', 25, 'Ameril Sarip', 'G2', NULL, '393404', 'granted', 'keypad', '2026-04-07', '00:47:03', '2026-04-07 00:47:03'),
(244, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '01:06:19', '2026-04-07 01:06:19'),
(245, 'debug', NULL, 'Unknown', 'A1', NULL, '0000', 'denied', 'keypad', '2026-04-07', '10:55:06', '2026-04-07 10:55:06'),
(246, 'unknown', NULL, 'Unknown', 'unknown', NULL, '12', 'denied', 'keypad', '2026-04-07', '11:16:07', '2026-04-07 11:16:07'),
(247, 'unknown', NULL, 'Unknown', 'unknown', NULL, '1', 'denied', 'keypad', '2026-04-07', '11:16:18', '2026-04-07 11:16:18'),
(248, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '15:02:57', '2026-04-07 15:02:57'),
(249, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '15:03:07', '2026-04-07 15:03:07'),
(250, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-07', '15:04:03', '2026-04-07 15:04:03'),
(251, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-07', '15:04:32', '2026-04-07 15:04:32'),
(252, 'unknown', NULL, 'Unknown', 'unknown', NULL, '12', 'denied', 'keypad', '2026-04-07', '15:07:52', '2026-04-07 15:07:52'),
(253, 'unknown', NULL, 'Unknown', 'unknown', NULL, '15', 'denied', 'keypad', '2026-04-07', '15:08:07', '2026-04-07 15:08:07'),
(254, '20', 23, 'Soydelz Delz', '5', NULL, '092630', 'granted', 'keypad', '2026-04-07', '15:08:38', '2026-04-07 15:08:38'),
(255, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '15:09:04', '2026-04-07 15:09:04'),
(256, 'unknown', NULL, 'Unknown', 'unknown', NULL, '630', 'denied', 'keypad', '2026-04-07', '15:10:03', '2026-04-07 15:10:03'),
(257, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '15:11:04', '2026-04-07 15:11:04'),
(258, 'unknown', NULL, 'Unknown', 'unknown', NULL, '08', 'denied', 'keypad', '2026-04-07', '15:11:26', '2026-04-07 15:11:26'),
(259, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-07', '15:17:29', '2026-04-07 15:17:29'),
(260, 'unknown', NULL, 'Unknown', 'unknown', NULL, '45', 'denied', 'keypad', '2026-04-07', '15:18:08', '2026-04-07 15:18:08'),
(261, '20', 23, 'Soydelz Delz', '5', NULL, '092630', 'granted', 'keypad', '2026-04-07', '15:18:30', '2026-04-07 15:18:30'),
(262, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-07', '15:36:24', '2026-04-07 15:36:24'),
(263, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-07', '15:49:00', '2026-04-07 15:49:00'),
(264, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-07', '15:49:11', '2026-04-07 15:49:11'),
(265, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-07', '15:49:34', '2026-04-07 15:49:34'),
(266, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'granted', 'fingerprint', '2026-04-07', '16:09:13', '2026-04-07 16:09:14'),
(267, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-07', '16:30:49', '2026-04-07 16:30:49'),
(268, 'unknown', NULL, 'Unknown', 'unknown', NULL, '12', 'denied', 'keypad', '2026-04-08', '00:04:56', '2026-04-08 00:04:56'),
(269, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-08', '00:05:37', '2026-04-08 00:05:37'),
(270, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-08', '00:07:39', '2026-04-08 00:07:39'),
(271, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-08', '00:07:57', '2026-04-08 00:07:57'),
(272, '24', 26, 'Laira Tagarao', 'G1', NULL, '284518', 'granted', 'keypad', '2026-04-08', '00:37:42', '2026-04-08 00:37:42'),
(273, 'unknown', NULL, 'Unknown', 'unknown', NULL, '222', 'denied', 'keypad', '2026-04-08', '00:51:39', '2026-04-08 00:51:39'),
(274, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-08', '02:29:09', '2026-04-08 02:29:09'),
(275, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-08', '04:16:02', '2026-04-08 04:16:02'),
(276, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-08', '04:16:31', '2026-04-08 04:16:31'),
(277, 'unknown', NULL, 'Unknown', 'unknown', NULL, '33', 'denied', 'keypad', '2026-04-10', '03:17:44', '2026-04-10 03:17:44'),
(278, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '03:17:55', '2026-04-10 03:17:55'),
(279, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-10', '03:19:06', '2026-04-10 03:19:06'),
(280, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-10', '03:31:45', '2026-04-10 03:31:45'),
(281, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-10', '03:32:04', '2026-04-10 03:32:04'),
(282, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-10', '03:32:09', '2026-04-10 03:32:09'),
(283, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '03:32:27', '2026-04-10 03:32:27'),
(284, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-10', '03:33:06', '2026-04-10 03:33:06'),
(285, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '03:33:17', '2026-04-10 03:33:18'),
(286, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '03:33:40', '2026-04-10 03:33:40'),
(287, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-10', '03:33:47', '2026-04-10 03:33:47'),
(288, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-10', '04:30:08', '2026-04-10 04:30:08'),
(289, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-07-19', '04:31:40', '2026-07-19 04:31:40'),
(290, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-10', '04:44:39', '2026-04-10 04:44:39'),
(291, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-10', '04:45:20', '2026-04-10 04:45:20'),
(292, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-10', '04:45:33', '2026-04-10 04:45:33'),
(293, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-10', '04:45:45', '2026-04-10 04:45:45'),
(294, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '04:45:53', '2026-04-10 04:45:53'),
(295, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '04:46:13', '2026-04-10 04:46:13'),
(296, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-10', '04:46:35', '2026-04-10 04:46:35'),
(297, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-10', '04:47:31', '2026-04-10 04:47:31'),
(298, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-10', '04:47:47', '2026-04-10 04:47:47'),
(299, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-10', '04:48:00', '2026-04-10 04:48:00'),
(300, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '05:00:34', '2026-04-10 05:00:34'),
(301, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-10', '05:02:23', '2026-04-10 05:02:23'),
(302, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-10', '05:02:33', '2026-04-10 05:02:33'),
(303, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-10', '05:02:42', '2026-04-10 05:02:42'),
(304, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '05:02:51', '2026-04-10 05:02:51'),
(305, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-07-17', '05:05:31', '2026-07-17 05:05:31'),
(306, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '05:12:13', '2026-04-10 05:12:13'),
(307, '27', 28, 'Ronald Duck', 'F7', NULL, '907911', 'granted', 'keypad', '2026-04-10', '05:14:45', '2026-04-10 05:14:45'),
(308, 'unknown', NULL, 'Unknown', 'unknown', NULL, '90791', 'denied', 'keypad', '2026-04-10', '05:16:00', '2026-04-10 05:16:00'),
(309, '27', 28, 'Ronald Duck', 'F7', NULL, '907911', 'granted', 'keypad', '2026-04-10', '05:16:25', '2026-04-10 05:16:25'),
(310, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-07-18', '05:18:31', '2026-07-18 05:18:31'),
(311, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-07-18', '05:18:32', '2026-07-18 05:18:32'),
(312, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-07-18', '05:18:32', '2026-07-18 05:18:32'),
(313, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-07-18', '05:18:34', '2026-07-18 05:18:34'),
(314, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-18', '05:22:38', '2026-04-18 05:22:38'),
(315, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-18', '05:22:39', '2026-04-18 05:22:39'),
(316, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-18', '05:22:39', '2026-04-18 05:22:39'),
(317, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-18', '05:22:41', '2026-04-18 05:22:41'),
(318, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '05:23:00', '2026-04-10 05:23:00'),
(319, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-07-18', '05:23:36', '2026-07-18 05:23:36'),
(320, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '13:20:31', '2026-04-10 13:20:31'),
(321, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-10', '13:20:31', '2026-04-10 13:20:31'),
(322, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '13:58:11', '2026-04-10 13:58:11'),
(323, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-10', '13:58:18', '2026-04-10 13:58:18'),
(324, 'unknown', NULL, 'Unknown', 'unknown', NULL, '21868', 'denied', 'keypad', '2026-04-10', '14:07:00', '2026-04-10 14:07:00'),
(325, 'unknown', NULL, 'Unknown', 'unknown', NULL, '1186', 'denied', 'keypad', '2026-04-10', '14:08:03', '2026-04-10 14:08:03'),
(326, 'unknown', NULL, 'Unknown', 'unknown', NULL, '21188', 'denied', 'keypad', '2026-04-10', '14:08:23', '2026-04-10 14:08:23'),
(327, 'unknown', NULL, 'Unknown', 'unknown', NULL, '211866', 'denied', 'keypad', '2026-04-10', '14:12:44', '2026-04-10 14:12:44'),
(328, 'unknown', NULL, 'Unknown', 'unknown', NULL, '211888', 'denied', 'keypad', '2026-04-10', '14:13:06', '2026-04-10 14:13:06'),
(329, '28', 29, 'Poloy Orao', 'C1', NULL, '211868', 'granted', 'keypad', '2026-04-10', '14:13:29', '2026-04-10 14:13:29'),
(330, '28', 29, 'Poloy Orao', 'C1', NULL, '', 'granted', 'fingerprint', '2026-04-10', '14:28:34', '2026-04-10 14:28:34'),
(331, '28', 29, 'Poloy Orao', 'C1', NULL, '', 'granted', 'fingerprint', '2026-04-10', '14:28:43', '2026-04-10 14:28:43'),
(332, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '14:31:21', '2026-04-10 14:31:21'),
(333, 'unknown', NULL, 'Unknown', 'unknown', NULL, '21868', 'denied', 'keypad', '2026-04-10', '14:32:15', '2026-04-10 14:32:15'),
(334, 'unknown', NULL, 'Unknown', 'unknown', NULL, '2868', 'denied', 'keypad', '2026-04-10', '14:32:29', '2026-04-10 14:32:29'),
(335, '28', 29, 'Poloy Orao', 'C1', NULL, '211868', 'granted', 'keypad', '2026-04-10', '14:32:50', '2026-04-10 14:32:50'),
(336, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-10', '14:33:57', '2026-04-10 14:33:57'),
(337, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:34:22', '2026-04-10 14:34:22'),
(338, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:34:29', '2026-04-10 14:34:29'),
(339, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:34:56', '2026-04-10 14:34:56'),
(340, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:35:04', '2026-04-10 14:35:04'),
(341, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:35:13', '2026-04-10 14:35:13'),
(342, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:37:38', '2026-04-10 14:37:38'),
(343, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '14:37:54', '2026-04-10 14:37:54'),
(344, '28', 29, 'Poloy Orao', 'C1', NULL, '', 'granted', 'fingerprint', '2026-04-10', '15:00:19', '2026-04-10 15:00:19'),
(345, '28', 29, 'Poloy Orao', 'C1', NULL, '', 'granted', 'fingerprint', '2026-04-10', '15:00:32', '2026-04-10 15:00:32'),
(346, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-10', '15:20:22', '2026-04-10 15:20:22'),
(347, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:20:56', '2026-04-10 15:20:56'),
(348, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:21:03', '2026-04-10 15:21:03'),
(349, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:21:31', '2026-04-10 15:21:31'),
(350, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:21:41', '2026-04-10 15:21:41'),
(351, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:21:50', '2026-04-10 15:21:50'),
(352, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:21:56', '2026-04-10 15:21:56'),
(353, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:22:04', '2026-04-10 15:22:04'),
(354, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:22:16', '2026-04-10 15:22:16'),
(355, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '15:22:54', '2026-04-10 15:22:54'),
(356, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:23:14', '2026-07-18 15:23:14'),
(357, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:23:15', '2026-07-18 15:23:15'),
(358, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:23:16', '2026-07-18 15:23:16'),
(359, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:23:17', '2026-07-18 15:23:17'),
(360, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:23:58', '2026-07-18 15:23:58'),
(361, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:04', '2026-07-18 15:24:04'),
(362, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:09', '2026-07-18 15:24:09'),
(363, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:14', '2026-07-18 15:24:14'),
(364, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:19', '2026-07-18 15:24:19'),
(365, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:24', '2026-07-18 15:24:24'),
(366, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:30', '2026-07-18 15:24:30'),
(367, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-07-18', '15:24:35', '2026-07-18 15:24:35'),
(368, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-07', '15:24:14', '2026-04-07 15:24:14'),
(369, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-07', '15:24:16', '2026-04-07 15:24:16'),
(370, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-07', '15:24:17', '2026-04-07 15:24:17'),
(371, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-07', '15:24:18', '2026-04-07 15:24:18'),
(372, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-07', '15:24:24', '2026-04-07 15:24:24'),
(373, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-07', '15:24:31', '2026-04-07 15:24:31'),
(374, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-07', '15:24:42', '2026-04-07 15:24:42'),
(375, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-07', '15:25:15', '2026-04-07 15:25:15'),
(376, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '12:41:33', '2026-04-10 12:41:33'),
(377, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '12:41:55', '2026-04-10 12:41:55'),
(378, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-10', '12:42:08', '2026-04-10 12:42:08'),
(379, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '12:42:16', '2026-04-10 12:42:16'),
(380, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-10', '12:42:37', '2026-04-10 12:42:37'),
(381, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-10', '12:42:47', '2026-04-10 12:42:47'),
(382, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '16:32:55', '2026-04-10 16:32:55'),
(383, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-10', '16:51:28', '2026-04-10 16:51:28'),
(384, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '17:11:54', '2026-04-10 17:11:54'),
(385, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-10', '17:12:03', '2026-04-10 17:12:03'),
(386, '28', 29, 'Poloy Orao', 'C1', 42, '', 'denied', 'fingerprint', '2026-04-10', '17:12:25', '2026-04-10 17:12:25'),
(387, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '11:31:27', '2026-04-13 11:31:27'),
(388, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:44', '2026-10-04 11:33:45'),
(389, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:50', '2026-10-04 11:33:50'),
(390, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:55', '2026-10-04 11:33:55'),
(391, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:57', '2026-10-04 11:33:57'),
(392, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:57', '2026-10-04 11:33:57'),
(393, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:57', '2026-10-04 11:33:57'),
(394, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:58', '2026-10-04 11:33:58'),
(395, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-04', '11:33:59', '2026-10-04 11:33:59'),
(396, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-13', '11:44:26', '2026-04-13 11:44:26'),
(397, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-13', '11:44:41', '2026-04-13 11:44:41'),
(398, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-13', '11:44:51', '2026-04-13 11:44:51'),
(399, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-13', '11:45:04', '2026-04-13 11:45:04'),
(400, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:01', '2026-11-13 11:47:01'),
(401, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:01', '2026-11-13 11:47:01'),
(402, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:50', '2026-11-13 11:47:50'),
(403, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:53', '2026-11-13 11:47:53'),
(404, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:53', '2026-11-13 11:47:53'),
(405, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:53', '2026-11-13 11:47:53'),
(406, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:53', '2026-11-13 11:47:53'),
(407, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:54', '2026-11-13 11:47:54'),
(408, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:54', '2026-11-13 11:47:54'),
(409, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-11-13', '11:47:55', '2026-11-13 11:47:55'),
(410, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-04-13', '11:48:59', '2026-04-13 11:48:59'),
(411, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-04-13', '11:48:59', '2026-04-13 11:48:59'),
(412, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-13', '11:49:14', '2026-04-13 11:49:14'),
(413, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '13:28:16', '2026-04-13 13:28:16'),
(414, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-13', '13:28:23', '2026-04-13 13:28:23'),
(415, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-13', '13:28:46', '2026-04-13 13:28:46'),
(416, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '13:29:28', '2026-04-13 13:29:28'),
(417, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '13:29:57', '2026-04-13 13:29:57'),
(418, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '13:30:00', '2026-04-13 13:30:00'),
(419, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '13:30:36', '2026-04-13 13:30:36'),
(420, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '13:37:25', '2026-04-13 13:37:25'),
(421, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '13:40:51', '2026-04-13 13:40:51'),
(422, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '14:20:57', '2026-04-13 14:20:57'),
(423, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '14:21:45', '2026-04-13 14:21:45'),
(424, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '14:31:18', '2026-04-13 14:31:18'),
(425, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '14:32:21', '2026-04-13 14:32:21'),
(426, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-04-13', '14:32:44', '2026-04-13 14:32:44'),
(427, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '14:40:32', '2026-04-13 14:40:32'),
(428, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '14:40:44', '2026-04-13 14:40:44'),
(429, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:41:03', '2026-04-13 14:41:03'),
(430, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:41:19', '2026-04-13 14:41:19');
INSERT INTO `access_logs` (`id`, `tenant_id`, `customer_id`, `tenant_name`, `pad_id`, `fingerprint_record_id`, `pin`, `status`, `access_type`, `access_date`, `access_time`, `created_at`) VALUES
(431, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:41:30', '2026-04-13 14:41:30'),
(432, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:41:42', '2026-04-13 14:41:43'),
(433, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:42:01', '2026-04-13 14:42:01'),
(434, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:42:33', '2026-04-13 14:42:33'),
(435, '23', 25, 'Ameril Sarip', 'G2', 29, '', 'granted', 'fingerprint', '2026-04-13', '14:42:41', '2026-04-13 14:42:41'),
(436, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:43:06', '2026-04-13 14:43:06'),
(437, '23', 25, 'Ameril Sarip', 'G2', 31, '', 'granted', 'fingerprint', '2026-04-13', '14:43:23', '2026-04-13 14:43:23'),
(438, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-13', '14:44:05', '2026-04-13 14:44:05'),
(439, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-13', '15:45:08', '2026-04-13 15:45:08'),
(440, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-13', '15:45:15', '2026-04-13 15:45:15'),
(441, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-13', '15:45:22', '2026-04-13 15:45:22'),
(442, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-13', '15:45:28', '2026-04-13 15:45:29'),
(443, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-13', '15:45:35', '2026-04-13 15:45:35'),
(444, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-13', '15:45:41', '2026-04-13 15:45:41'),
(445, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-13', '15:45:47', '2026-04-13 15:45:47'),
(446, '29', 30, 'Rusell Westbrook', 'A1', 43, '', 'granted', 'fingerprint', '2026-04-13', '15:50:31', '2026-04-13 15:50:31'),
(447, '29', 30, 'Rusell Westbrook', 'A1', 43, '', 'denied', 'fingerprint', '2026-04-13', '15:50:48', '2026-04-13 15:50:48'),
(448, '29', 30, 'Rusell Westbrook', 'A1', 43, '', 'denied', 'fingerprint', '2026-04-13', '15:51:33', '2026-04-13 15:51:33'),
(449, '29', 30, 'Rusell Westbrook', 'A1', 43, '', 'denied', 'fingerprint', '2026-04-13', '15:51:35', '2026-04-13 15:51:35'),
(450, '30', 31, 'Lebron James', 'B1', NULL, '485676', 'granted', 'keypad', '2026-04-14', '03:35:25', '2026-04-14 03:35:25'),
(451, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-14', '03:35:40', '2026-04-14 03:35:40'),
(452, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-14', '03:35:53', '2026-04-14 03:35:53'),
(453, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-14', '03:36:00', '2026-04-14 03:36:00'),
(454, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-14', '03:36:08', '2026-04-14 03:36:08'),
(455, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-14', '03:36:16', '2026-04-14 03:36:16'),
(456, '29', 30, 'Rusell Westbrook', 'A1', 43, '', 'denied', 'fingerprint', '2026-04-14', '16:26:03', '2026-04-14 16:26:03'),
(457, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-14', '16:26:14', '2026-04-14 16:26:14'),
(458, '40', 33, 'James Reid', 'A10', 45, '', 'granted', 'fingerprint', '2026-04-14', '16:59:24', '2026-04-14 16:59:24'),
(459, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-15', '00:45:21', '2026-04-15 00:45:21'),
(460, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-15', '00:45:40', '2026-04-15 00:45:40'),
(461, '27', 28, 'Ronald Duck', 'F7', 37, '', 'granted', 'fingerprint', '2026-04-15', '00:46:05', '2026-04-15 00:46:05'),
(462, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-15', '00:46:40', '2026-04-15 00:46:40'),
(463, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-15', '00:46:58', '2026-04-15 00:46:58'),
(464, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-15', '00:47:18', '2026-04-15 00:47:18'),
(465, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-15', '00:47:41', '2026-04-15 00:47:41'),
(466, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '00:47:58', '2026-04-15 00:47:58'),
(467, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '00:48:49', '2027-04-15 00:48:49'),
(468, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '00:48:49', '2027-04-15 00:48:49'),
(469, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '00:50:23', '2027-04-15 00:50:23'),
(470, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '00:51:14', '2026-04-15 00:51:14'),
(471, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '00:51:14', '2026-04-15 00:51:14'),
(472, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '00:51:14', '2026-04-15 00:51:14'),
(473, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '00:51:15', '2026-04-15 00:51:15'),
(474, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '00:51:22', '2026-04-15 00:51:22'),
(475, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '00:57:01', '2026-04-15 00:57:01'),
(476, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '00:57:23', '2026-04-15 00:57:23'),
(477, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-11-15', '00:59:49', '2026-11-15 00:59:49'),
(478, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-11-15', '00:59:49', '2026-11-15 00:59:49'),
(479, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-11-15', '01:00:11', '2026-11-15 01:00:11'),
(480, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-11-15', '01:00:11', '2026-11-15 01:00:11'),
(481, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '02:59:01', '2026-04-15 02:59:01'),
(482, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '02:59:23', '2026-04-15 02:59:23'),
(483, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-22', '09:19:20', '2026-10-22 09:19:20'),
(484, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-22', '09:19:20', '2026-10-22 09:19:20'),
(485, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-22', '09:19:20', '2026-10-22 09:19:20'),
(486, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-22', '09:19:22', '2026-10-22 09:19:22'),
(487, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '09:22:18', '2026-04-15 09:22:18'),
(488, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '09:23:55', '2026-04-15 09:23:55'),
(489, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '09:23:56', '2026-04-15 09:23:56'),
(490, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:25:34', '2026-04-15 09:25:34'),
(491, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:25:49', '2026-04-15 09:25:49'),
(492, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:25:49', '2026-04-15 09:25:49'),
(493, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:25:50', '2026-04-15 09:25:50'),
(494, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:26:09', '2026-04-15 09:26:09'),
(495, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:26:21', '2026-04-15 09:26:21'),
(496, '28', 29, 'Poloy Orao', 'C1', NULL, '211868', 'granted', 'keypad', '2026-04-15', '09:27:25', '2026-04-15 09:27:25'),
(497, '28', 29, 'Poloy Orao', 'C1', 42, '', 'granted', 'fingerprint', '2026-04-15', '09:27:59', '2026-04-15 09:27:59'),
(498, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-15', '09:28:49', '2026-04-15 09:28:49'),
(499, '27', 28, 'jebjeb', 'F7', 40, '', 'granted', 'fingerprint', '2026-04-15', '09:28:55', '2026-04-15 09:28:55'),
(500, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:06:18', '2026-04-15 10:06:18'),
(501, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:07:13', '2026-04-15 10:07:13'),
(502, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:09:05', '2026-04-15 10:09:05'),
(503, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:09:36', '2026-04-15 10:09:36'),
(504, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:11:46', '2026-04-15 10:11:46'),
(505, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:12:53', '2026-04-15 10:12:53'),
(506, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:14:46', '2026-04-15 10:14:46'),
(507, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:15:35', '2026-04-15 10:15:35'),
(508, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-24', '10:16:48', '2026-10-24 10:16:48'),
(509, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-24', '10:16:51', '2026-10-24 10:16:51'),
(510, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-10-24', '10:16:51', '2026-10-24 10:16:51'),
(511, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-24', '10:17:09', '2026-10-24 10:17:09'),
(512, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-24', '10:18:36', '2026-10-24 10:18:36'),
(513, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-24', '10:20:05', '2026-11-24 10:20:05'),
(514, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-24', '10:20:18', '2026-11-24 10:20:18'),
(515, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '10:24:07', '2026-04-15 10:24:07'),
(516, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-23', '10:25:16', '2026-10-23 10:25:16'),
(517, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:30:50', '2026-04-15 10:30:50'),
(518, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '10:31:58', '2026-11-15 10:31:58'),
(519, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '10:32:11', '2026-11-15 10:32:11'),
(520, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-23', '10:40:13', '2026-10-23 10:40:13'),
(521, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-23', '10:40:13', '2026-10-23 10:40:13'),
(522, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-23', '10:40:39', '2026-10-23 10:40:39'),
(523, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-10-23', '10:40:39', '2026-10-23 10:40:39'),
(524, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2026-10-23', '10:40:39', '2026-10-23 10:40:39'),
(525, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2026-10-23', '10:40:41', '2026-10-23 10:40:41'),
(526, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-10-23', '10:41:04', '2026-10-23 10:41:04'),
(527, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '10:52:25', '2026-04-15 10:52:25'),
(528, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '10:56:13', '2026-11-15 10:56:13'),
(529, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '10:58:12', '2026-11-15 10:58:12'),
(530, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '10:58:59', '2027-04-15 10:58:59'),
(531, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '10:59:04', '2027-04-15 10:59:04'),
(532, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '10:59:06', '2027-04-15 10:59:06'),
(533, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '10:59:09', '2027-04-15 10:59:09'),
(534, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '10:59:08', '2026-04-15 10:59:08'),
(535, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '10:59:09', '2026-04-15 10:59:09'),
(536, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '11:06:29', '2026-04-15 11:06:29'),
(537, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:07:17', '2026-11-15 11:07:17'),
(538, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:08:00', '2026-11-15 11:08:00'),
(539, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:19:53', '2026-11-15 11:19:53'),
(540, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:20:21', '2026-11-15 11:20:21'),
(541, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '11:24:37', '2026-04-15 11:24:37'),
(542, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '11:24:37', '2026-04-15 11:24:37'),
(543, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '11:25:01', '2026-04-15 11:25:01'),
(544, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:25:46', '2027-04-15 11:25:46'),
(545, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:25:46', '2027-04-15 11:25:46'),
(546, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:24', '2027-04-15 11:26:24'),
(547, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:29', '2027-04-15 11:26:29'),
(548, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:34', '2027-04-15 11:26:34'),
(549, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:35', '2027-04-15 11:26:35'),
(550, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '11:26:41', '2027-04-15 11:26:41'),
(551, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:44', '2027-04-15 11:26:44'),
(552, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:45', '2027-04-15 11:26:45'),
(553, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:47', '2027-04-15 11:26:47'),
(554, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:49', '2027-04-15 11:26:49'),
(555, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:49', '2027-04-15 11:26:49'),
(556, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:26:52', '2027-04-15 11:26:52'),
(557, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:44:07', '2026-11-15 11:44:07'),
(558, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:44:32', '2026-11-15 11:44:32'),
(559, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-11-15', '11:45:12', '2026-11-15 11:45:12'),
(560, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2026-11-15', '11:45:13', '2026-11-15 11:45:13'),
(561, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2026-11-15', '11:45:15', '2026-11-15 11:45:15'),
(562, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2026-04-15', '11:45:09', '2026-04-15 11:45:09'),
(563, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '11:53:21', '2026-11-15 11:53:21'),
(564, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:34', '2027-04-15 11:54:34'),
(565, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:36', '2027-04-15 11:54:36'),
(566, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:37', '2027-04-15 11:54:37'),
(567, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:38', '2027-04-15 11:54:38'),
(568, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:38', '2027-04-15 11:54:38'),
(569, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '11:54:42', '2027-04-15 11:54:42'),
(570, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-04-15', '11:55:03', '2026-04-15 11:55:03'),
(571, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '11:55:04', '2026-04-15 11:55:04'),
(572, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2026-04-15', '11:55:04', '2026-04-15 11:55:04'),
(573, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2026-04-15', '11:55:05', '2026-04-15 11:55:05'),
(574, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '12:11:09', '2026-11-15 12:11:09'),
(575, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-11-15', '12:11:35', '2026-11-15 12:11:35'),
(576, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-11-15', '12:11:35', '2026-11-15 12:11:35'),
(577, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-11-15', '12:11:51', '2026-11-15 12:11:51'),
(578, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-11-15', '12:11:59', '2026-11-15 12:11:59'),
(579, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:17', '2027-04-15 12:13:17'),
(580, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:17', '2027-04-15 12:13:17'),
(581, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:18', '2027-04-15 12:13:18'),
(582, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:18', '2027-04-15 12:13:18'),
(583, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '12:13:42', '2027-04-15 12:13:42'),
(584, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:50', '2027-04-15 12:13:50'),
(585, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:51', '2027-04-15 12:13:51'),
(586, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:52', '2027-04-15 12:13:52'),
(587, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '12:13:54', '2027-04-15 12:13:54'),
(588, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '12:13:56', '2027-04-15 12:13:56'),
(589, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '12:57:20', '2026-04-15 12:57:20'),
(590, '40', 33, 'James Reid', 'A10', 46, '', 'granted', 'fingerprint', '2026-04-15', '12:57:20', '2026-04-15 12:57:20'),
(591, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '12:57:28', '2026-04-15 12:57:28'),
(592, '3', 5, 'Metch Simene', 'B1', 12, '', 'granted', 'fingerprint', '2026-04-15', '12:59:27', '2026-04-15 12:59:27'),
(593, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '13:03:37', '2026-04-15 13:03:37'),
(594, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-11-15', '13:26:54', '2026-11-15 13:26:54'),
(595, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:27:54', '2027-04-15 13:27:54'),
(596, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:27:54', '2027-04-15 13:27:54'),
(597, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2027-04-15', '13:28:25', '2027-04-15 13:28:25'),
(598, '40', 33, 'James Reid', 'A10', 46, '', 'denied', 'fingerprint', '2027-04-15', '13:28:28', '2027-04-15 13:28:28'),
(599, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:28:29', '2027-04-15 13:28:29'),
(600, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:28:30', '2027-04-15 13:28:30'),
(601, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:28:34', '2027-04-15 13:28:34'),
(602, '20', 23, 'Soydelz Delz', '5', 22, '', 'denied', 'fingerprint', '2027-04-15', '13:29:23', '2027-04-15 13:29:23'),
(603, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2027-04-15', '13:29:23', '2027-04-15 13:29:23'),
(604, '20', 23, 'Soydelz Delz', '5', 22, '', 'denied', 'fingerprint', '2027-04-15', '13:29:25', '2027-04-15 13:29:25'),
(605, '20', 23, 'Soydelz Delz', '5', 22, '', 'denied', 'fingerprint', '2027-04-15', '13:29:26', '2027-04-15 13:29:26'),
(606, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2027-04-15', '13:29:26', '2027-04-15 13:29:26'),
(607, '20', 23, 'Soydelz Delz', '5', 22, '', 'denied', 'fingerprint', '2027-04-15', '13:29:28', '2027-04-15 13:29:28'),
(608, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:29:33', '2027-04-15 13:29:33'),
(609, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:23', '2027-04-15 13:30:23'),
(610, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:25', '2027-04-15 13:30:25'),
(611, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:30:27', '2027-04-15 13:30:27'),
(612, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:30', '2027-04-15 13:30:30'),
(613, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:30:32', '2027-04-15 13:30:32'),
(614, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:35', '2027-04-15 13:30:35'),
(615, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:46', '2027-04-15 13:30:46'),
(616, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:47', '2027-04-15 13:30:47'),
(617, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:52', '2027-04-15 13:30:52'),
(618, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:57', '2027-04-15 13:30:57'),
(619, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:59', '2027-04-15 13:30:59'),
(620, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:30:59', '2027-04-15 13:30:59'),
(621, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:31:07', '2027-04-15 13:31:08'),
(622, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:31:14', '2027-04-15 13:31:14'),
(623, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:31:22', '2027-04-15 13:31:22'),
(624, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:05', '2027-04-15 13:32:05'),
(625, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:07', '2027-04-15 13:32:07'),
(626, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:07', '2027-04-15 13:32:07'),
(627, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:08', '2027-04-15 13:32:08'),
(628, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:08', '2027-04-15 13:32:08'),
(629, '20', 23, 'Soydelz Delz', '5', 23, '', 'denied', 'fingerprint', '2027-04-15', '13:32:09', '2027-04-15 13:32:09'),
(630, '11', 14, 'Sam Daniel Hintapan', 'A1', 16, '', 'denied', 'fingerprint', '2027-04-15', '13:32:21', '2027-04-15 13:32:21'),
(631, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:32:35', '2027-04-15 13:32:35'),
(632, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:32:40', '2027-04-15 13:32:40'),
(633, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:32:43', '2027-04-15 13:32:43'),
(634, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:32:52', '2027-04-15 13:32:52'),
(635, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:32:54', '2027-04-15 13:32:54'),
(636, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:32:57', '2027-04-15 13:32:57'),
(637, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:32:58', '2027-04-15 13:32:58'),
(638, '19', 22, 'Allan Medez', '4', 25, '', 'denied', 'fingerprint', '2027-04-15', '13:32:59', '2027-04-15 13:32:59'),
(639, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:33:14', '2027-04-15 13:33:14'),
(640, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '13:34:50', '2026-04-15 13:34:50'),
(641, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-15', '13:35:01', '2026-04-15 13:35:01'),
(642, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:35:36', '2027-04-15 13:35:36'),
(643, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2027-04-15', '13:36:41', '2027-04-15 13:36:41'),
(644, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:36:42', '2027-04-15 13:36:43'),
(645, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:36:48', '2027-04-15 13:36:48'),
(646, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:36:48', '2027-04-15 13:36:48'),
(647, '19', 22, 'Allan Medez', '4', 26, '', 'denied', 'fingerprint', '2027-04-15', '13:36:49', '2027-04-15 13:36:49'),
(648, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-15', '13:42:32', '2026-04-15 13:42:32'),
(649, 'unknown', NULL, 'Unknown', 'unknown', NULL, '30596', 'denied', 'keypad', '2026-04-15', '13:47:39', '2026-04-15 13:47:39'),
(650, '41', 34, 'Auron Paderr', 'D1', NULL, '305966', 'granted', 'keypad', '2026-04-15', '13:48:29', '2026-04-15 13:48:29'),
(651, '41', 34, 'Auron Paderr', 'D1', NULL, '305966', 'denied', 'keypad', '2026-11-15', '13:51:10', '2026-11-15 13:51:10'),
(652, '41', 34, 'Auron Paderr', 'D1', NULL, '305966', 'denied', 'keypad', '2026-11-15', '13:51:14', '2026-11-15 13:51:14'),
(653, '41', 34, 'Auron Paderr', 'D1', 47, '', 'granted', 'fingerprint', '2026-04-15', '13:53:48', '2026-04-15 13:53:48'),
(654, '41', 34, 'Auron Paderr', 'D1', 47, '', 'granted', 'fingerprint', '2026-04-15', '13:53:48', '2026-04-15 13:53:48'),
(655, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-12-15', '13:55:30', '2026-12-15 13:55:30'),
(656, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:09', '2026-12-15 13:57:09'),
(657, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:14', '2026-12-15 13:57:14'),
(658, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:18', '2026-12-15 13:57:18'),
(659, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:19', '2026-12-15 13:57:19'),
(660, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:24', '2026-12-15 13:57:24'),
(661, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:32', '2026-12-15 13:57:32'),
(662, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:35', '2026-12-15 13:57:35'),
(663, '41', 34, 'Auron Paderr', 'D1', 47, '', 'denied', 'fingerprint', '2026-12-15', '13:57:36', '2026-12-15 13:57:36'),
(664, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-30', '13:25:49', '2026-04-30 13:25:49'),
(665, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:28:03', '2026-04-30 13:28:03'),
(666, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:28:03', '2026-04-30 13:28:03'),
(667, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:28:07', '2026-04-30 13:28:07'),
(668, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-30', '13:28:55', '2026-04-30 13:28:55'),
(669, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-30', '13:28:55', '2026-04-30 13:28:55'),
(670, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-30', '13:29:20', '2026-04-30 13:29:20'),
(671, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:29:27', '2026-04-30 13:29:27'),
(672, '20', 23, 'Soydelz Delz', '5', 22, '', 'granted', 'fingerprint', '2026-04-30', '13:29:33', '2026-04-30 13:29:33'),
(673, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-30', '13:29:42', '2026-04-30 13:29:42'),
(674, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-30', '13:29:49', '2026-04-30 13:29:49'),
(675, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-30', '13:29:55', '2026-04-30 13:29:55'),
(676, '5', 8, 'Kim Deceirdo', 'B2', 3, '', 'granted', 'fingerprint', '2026-04-30', '13:30:01', '2026-04-30 13:30:01'),
(677, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:30:27', '2026-04-30 13:30:27'),
(678, '19', 22, 'Allan Medez', '4', 25, '', 'granted', 'fingerprint', '2026-04-30', '13:30:54', '2026-04-30 13:30:54'),
(679, '19', 22, 'Allan Medez', '4', 26, '', 'granted', 'fingerprint', '2026-04-30', '13:31:15', '2026-04-30 13:31:15'),
(680, '20', 23, 'Soydelz Delz', '5', 24, '', 'granted', 'fingerprint', '2026-04-30', '13:31:37', '2026-04-30 13:31:37'),
(681, '20', 23, 'Soydelz Delz', '5', 24, '', 'denied', 'fingerprint', '2026-04-30', '13:32:04', '2026-04-30 13:32:04'),
(682, 'fingerprint', NULL, 'Unknown', '30', NULL, '', 'granted', 'fingerprint', '2026-04-30', '13:34:36', '2026-04-30 13:34:36'),
(683, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-30', '13:37:43', '2026-04-30 13:37:43'),
(684, '31', 31, 'Lebron James', 'A2', 49, '', 'granted', 'fingerprint', '2026-04-30', '13:38:29', '2026-04-30 13:38:29'),
(685, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-30', '13:39:20', '2026-04-30 13:39:20'),
(686, '20', 23, 'Soydelz Delz', '5', 22, '', 'denied', 'fingerprint', '2026-04-30', '13:39:37', '2026-04-30 13:39:37'),
(687, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-30', '13:39:42', '2026-04-30 13:39:42'),
(688, '31', 31, 'Lebron James', 'A2', 48, '', 'granted', 'fingerprint', '2026-04-30', '13:40:13', '2026-04-30 13:40:13'),
(689, '20', 23, 'Soydelz Delz', '5', 23, '', 'granted', 'fingerprint', '2026-04-30', '13:41:10', '2026-04-30 13:41:10'),
(690, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-30', '13:41:18', '2026-04-30 13:41:18'),
(691, '14', 16, 'John Dave Congreso', 'C2', 17, '', 'granted', 'fingerprint', '2026-04-30', '13:41:27', '2026-04-30 13:41:27'),
(692, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-30', '13:44:00', '2026-04-30 13:44:00'),
(693, '30', 31, 'kesey', 'B1', 50, '', 'granted', 'fingerprint', '2026-04-30', '13:44:09', '2026-04-30 13:44:09'),
(694, '30', 31, 'kesey', 'B1', 50, '', 'granted', 'fingerprint', '2026-04-30', '13:44:18', '2026-04-30 13:44:18'),
(695, '1', 3, 'Xyron Sandigan', 'A2', 19, '', 'granted', 'fingerprint', '2026-04-30', '13:51:53', '2026-04-30 13:51:53'),
(696, '27', 28, 'Ronald Duck', 'F7', 37, '', 'denied', 'fingerprint', '2026-04-30', '14:39:14', '2026-04-30 14:39:14'),
(697, '26', 27, 'auron pader', 'A6', 36, '', 'granted', 'fingerprint', '2026-04-30', '14:43:31', '2026-04-30 14:43:31'),
(698, '30', 31, 'Lebron James', 'B1', NULL, '462206', 'granted', 'keypad', '2026-04-30', '14:44:24', '2026-04-30 14:44:25'),
(699, '30', 31, 'Plaza', 'B1', 51, '', 'granted', 'fingerprint', '2026-04-30', '14:45:28', '2026-04-30 14:45:28'),
(700, '30', 31, 'Plaza', 'B1', 51, '', 'granted', 'fingerprint', '2026-04-30', '14:45:39', '2026-04-30 14:45:39');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) UNSIGNED NOT NULL,
  `pad_id` varchar(50) NOT NULL,
  `apartment_name` varchar(100) DEFAULT NULL,
  `tenant_name` varchar(255) NOT NULL,
  `tenant_email` varchar(255) NOT NULL,
  `tenant_phone` varchar(50) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL COMMENT 'Link to users table',
  `rent_start_date` date DEFAULT NULL,
  `rent_end_date` date DEFAULT NULL,
  `move_in_date` date DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `monthly_rent` decimal(10,2) DEFAULT 0.00,
  `deposit_amount` decimal(10,2) DEFAULT 0.00,
  `deposit_returned` tinyint(1) NOT NULL DEFAULT 0,
  `deposit_returned_at` datetime DEFAULT NULL,
  `deposit_returned_by` int(11) UNSIGNED DEFAULT NULL,
  `deposit_return_notes` text DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_receipt` varchar(255) DEFAULT NULL,
  `payment_account_name` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `last_payment_date` date DEFAULT NULL,
  `status` enum('pending','approved','rejected','payment_verification','confirmed') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `pad_id`, `apartment_name`, `tenant_name`, `tenant_email`, `tenant_phone`, `user_id`, `rent_start_date`, `rent_end_date`, `move_in_date`, `duration_months`, `monthly_rent`, `deposit_amount`, `deposit_returned`, `deposit_returned_at`, `deposit_returned_by`, `deposit_return_notes`, `amount_paid`, `payment_method`, `payment_receipt`, `payment_account_name`, `payment_reference`, `last_payment_date`, `status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(18, '4', NULL, 'John James', 'john@gmail.com', '9547845621', 21, '2026-04-01', '2026-09-30', '2026-04-01', 7, 5000.00, 5000.00, 0, NULL, NULL, NULL, 10000.00, 'gcash', 'writable/uploads/receipts/1774468692_65f513a7709f1d2b70cb.jpg', 'John James', '466565678', NULL, 'rejected', NULL, '2026-03-26 03:58:12', '2026-03-27 03:35:40'),
(19, '4', NULL, 'Allan Medez', 'allan@gmail.com', '9261914345', 22, '2026-04-03', '2026-10-03', '2026-04-03', 7, 5500.00, 5500.00, 1, '2026-10-13 16:51:27', 1, 'NO DAMAGES PROPERTY', 5500.00, 'gcash', 'writable/uploads/receipts/1774552020_42c0bd5addebebe04e26.jpg', 'Allan Medez', '124112fa', '2026-04-08', 'approved', NULL, '2026-03-27 03:07:00', '2026-10-13 16:51:27'),
(20, '5', NULL, 'Soydelz Delz', 'soydelz@gmail.com', '9261914345', 23, '2026-04-08', '2027-04-08', '2026-04-08', 13, 5500.00, 5000.00, 0, NULL, NULL, NULL, 5500.00, 'gcash', 'writable/uploads/receipts/1775037057_e2c4f42b49e095ea6d47.jpg', 'Soydelz Delz', '1454665', '2026-11-14', 'approved', NULL, '2026-04-01 17:50:57', '2026-11-14 16:15:26'),
(21, 'L1', NULL, 'Justine  Suazo', 'jaja@gmail.com', '9261914345', 24, '2026-04-12', '2026-04-13', '2026-04-12', 7, 6000.00, 6000.00, 0, NULL, NULL, NULL, 6000.00, 'gcash', 'writable/uploads/receipts/1775400618_492f40f6ce195ba6ea31.png', 'Justine  Suazo', '221234123412', '2026-04-13', 'rejected', '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:18', '2026-04-13 15:42:55'),
(22, '5', NULL, 'Soydelz Delz', 'soydelz@gmail.com', '9261914345', 23, '2026-10-09', '2027-04-08', NULL, 6, 5000.00, 5000.00, 0, NULL, NULL, NULL, 0.00, 'renewal', NULL, NULL, NULL, NULL, 'approved', NULL, '2026-04-06 03:32:53', '2026-04-08 23:41:49'),
(23, 'G2', NULL, 'Ameril Sarip', 'sarip@gmail.com', '9261914358', 25, '2026-04-13', '2026-10-13', '2026-04-13', 7, 7000.00, 7000.00, 0, NULL, NULL, NULL, 14000.00, 'gcash', 'writable/uploads/receipts/1775448293_9612e6c980c0f8c0eff1.png', 'Ameril Sarip', '2638126', '2026-04-06', 'approved', NULL, '2026-04-06 12:04:53', '2026-04-06 12:05:48'),
(24, 'G1', NULL, 'Laira Tagarao', 'laira@gmail.com', '9214587982', 26, '2026-04-13', '2026-11-13', '2026-04-13', 8, 6000.00, 6000.00, 0, NULL, NULL, NULL, 12000.00, 'paymaya', 'writable/uploads/receipts/1775459494_9c09c237033006bf09c0.png', 'Laira Tagarao', '281723', '2026-04-06', 'approved', NULL, '2026-04-06 15:11:34', '2026-04-06 15:11:58'),
(25, 'A6', NULL, 'auron pader', 'auron7@gmail.com', '0926191434', 27, '2026-04-14', '2026-10-14', '2026-04-14', 7, 5000.00, 5000.00, 0, NULL, NULL, NULL, 10000.00, 'gcash', 'writable/uploads/receipts/1775548846_58e04b9b679dbadfdda1.jpg', 'auron pader', '546246', NULL, 'rejected', 'Kulang og 9000', '2026-04-07 15:55:27', '2026-04-07 16:01:37'),
(26, 'A6', NULL, 'auron pader', 'auron7@gmail.com', '0926191434', 27, '2026-04-14', '2026-10-14', '2026-04-14', 7, 5500.00, 5000.00, 0, NULL, NULL, NULL, 10000.00, 'gcash', 'writable/uploads/receipts/1775548966_48aa4ae48422c65b2615.png', 'auron pader', '278593', '2026-04-07', 'approved', NULL, '2026-04-07 16:02:46', '2026-04-14 13:33:20'),
(27, 'F7', NULL, 'Ronald Duck', 'ronald@gmail.com', '9261143455', 28, '2026-04-15', '2026-10-15', '2026-04-15', 7, 8000.00, 8000.00, 0, NULL, NULL, NULL, 8000.00, 'pay-arrival', NULL, NULL, NULL, '2026-04-13', 'approved', NULL, '2026-04-08 02:35:44', '2026-04-13 15:07:35'),
(28, 'C1', NULL, 'Poloy Orao', 'poloy@gmail.com', '9261914345', 29, '2026-04-17', '2026-10-17', '2026-04-17', 7, 1200.00, 1200.00, 0, NULL, NULL, NULL, 2400.00, 'pay-arrival', NULL, NULL, NULL, '2026-04-10', 'approved', NULL, '2026-04-10 14:04:04', '2026-04-10 14:05:46'),
(29, 'A1', NULL, 'Rusell Westbrook', 'rusell@gmail.com', '9215477415', 30, '2026-04-20', '2026-04-13', '2026-04-20', 7, 4590.00, 4590.00, 0, NULL, NULL, NULL, 9180.00, 'pay-arrival', NULL, NULL, NULL, '2026-04-13', 'rejected', '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 14:37:47', '2026-04-13 15:51:15'),
(30, 'B1', NULL, 'Lebron James', 'lebron@gmail.com', '9254557126', 31, '2026-04-21', '2026-10-21', '2026-04-21', 7, 4200.00, 4200.00, 0, NULL, NULL, NULL, 4200.00, 'pay-arrival', NULL, NULL, NULL, '2026-04-14', 'approved', NULL, '2026-04-14 00:48:25', '2026-04-14 09:50:06'),
(31, 'A2', NULL, 'Lebron James', 'lebron@gmail.com', '9254557126', 31, '2026-04-21', '2026-10-21', '2026-04-21', 7, 2499.00, 1800.00, 0, NULL, NULL, NULL, 3600.00, 'gcash', 'writable/uploads/receipts/1776102966_58dd826ce3b6bdf16e9f.jpg', 'Lebron James', '7361612', '2026-04-14', 'approved', NULL, '2026-04-14 01:56:06', '2026-04-14 13:26:43'),
(39, 'A10', NULL, 'Kenn mark Melecio', 'kenn@gmail.com', '9251452555', 32, '2026-04-21', '2026-10-21', '2026-04-21', 7, 2500.00, 2500.00, 0, NULL, NULL, NULL, 0.00, 'pay-arrival', NULL, NULL, NULL, NULL, 'rejected', '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(40, 'A10', NULL, 'James Reid', 'reid@gmail.com', '0926154545', 33, '2026-04-21', '2026-10-21', '2026-04-21', 7, 2500.00, 2500.00, 1, '2026-11-15 11:20:01', 1, 'wdhiasdjklas', 15000.00, 'gcash', 'writable/uploads/receipts/1776156499_562503c917b28e3f7754.jpg', 'James Reid', '76687687', '2026-04-15', 'approved', NULL, '2026-04-14 16:48:19', '2026-11-15 11:20:01'),
(41, 'D1', NULL, 'Auron Paderr', 'pader15@gmail.com', '0926191434', 34, '2026-04-22', '2026-10-22', '2026-04-22', 7, 3800.00, 3800.00, 0, NULL, NULL, NULL, 3800.00, 'gcash', 'writable/uploads/receipts/1776231901_036e502d3395c00f3268.jpg', 'Auron Paderr', '23123', '2026-04-15', 'approved', NULL, '2026-04-15 13:45:01', '2026-04-15 13:50:11');

-- --------------------------------------------------------

--
-- Table structure for table `bookings_backup_duplicate_cleanup_20260410`
--

CREATE TABLE `bookings_backup_duplicate_cleanup_20260410` (
  `id` int(11) UNSIGNED NOT NULL,
  `pad_id` varchar(50) NOT NULL,
  `apartment_name` varchar(100) DEFAULT NULL,
  `tenant_name` varchar(255) NOT NULL,
  `tenant_email` varchar(255) NOT NULL,
  `tenant_phone` varchar(50) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL COMMENT 'Link to users table',
  `rent_start_date` date DEFAULT NULL,
  `rent_end_date` date DEFAULT NULL,
  `move_in_date` date DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `monthly_rent` decimal(10,2) DEFAULT 0.00,
  `deposit_amount` decimal(10,2) DEFAULT 0.00,
  `deposit_returned` tinyint(1) NOT NULL DEFAULT 0,
  `deposit_returned_at` datetime DEFAULT NULL,
  `deposit_returned_by` int(11) UNSIGNED DEFAULT NULL,
  `deposit_return_notes` text DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_receipt` varchar(255) DEFAULT NULL,
  `payment_account_name` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `last_payment_date` date DEFAULT NULL,
  `status` enum('pending','approved','rejected','payment_verification','confirmed') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings_backup_duplicate_cleanup_20260410`
--

INSERT INTO `bookings_backup_duplicate_cleanup_20260410` (`id`, `pad_id`, `apartment_name`, `tenant_name`, `tenant_email`, `tenant_phone`, `user_id`, `rent_start_date`, `rent_end_date`, `move_in_date`, `duration_months`, `monthly_rent`, `deposit_amount`, `deposit_returned`, `deposit_returned_at`, `deposit_returned_by`, `deposit_return_notes`, `amount_paid`, `payment_method`, `payment_receipt`, `payment_account_name`, `payment_reference`, `last_payment_date`, `status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(22, '5', NULL, 'Soydelz Delz', 'soydelz@gmail.com', '9261914345', 23, '2026-10-09', '2027-04-08', NULL, 6, 5000.00, 5000.00, 0, NULL, NULL, NULL, 0.00, 'renewal', NULL, NULL, NULL, NULL, 'approved', NULL, '2026-04-06 03:32:53', '2026-04-08 23:41:49');

-- --------------------------------------------------------

--
-- Table structure for table `caretakers`
--

CREATE TABLE `caretakers` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `caretakers`
--

INSERT INTO `caretakers` (`id`, `user_id`, `email`, `username`, `password`, `first_name`, `last_name`, `contact_number`, `status`, `created_at`, `updated_at`) VALUES
(1, 28, 'jun@vistaliving.com', 'jun@vistaliving.com', '$2y$10$OjnKm39e0NgQdhoUlfjUuuk5NcgXZDa4b.qJ4aRuefKRwK7RRJNie', 'Jun Alexes', 'Orao', '09261914345', 'active', '2026-02-28 16:28:16', '2026-04-01 17:12:38'),
(2, 29, 'xyron@vistaliving.com', 'xyron@vistaliving.com', '$2y$10$vl4ech7RaleHW/5pM12KsOjP8F4vpv/nBWk7Oz0npEv1H5YOF/vKe', 'Xyron', 'Galenzoga', '09261914345', 'active', '2026-02-28 16:49:47', '2026-04-08 04:00:21'),
(3, 6, 'necasubasos@gmail.com', 'neca', '$2y$10$ccTG3/cmVnFOBScB81iizuPrNwilQxr6Lep5PKV2W56s/.pMwRIM.', 'Neca', 'Subasos ', '09123456789', 'active', '2026-03-17 14:20:55', '2026-04-01 17:12:38'),
(4, 18, 'edmar@gmail.com', 'edmar', '$2y$10$FZdhGy/sg2xT8O2yS3pXQu9vg/AtQFODa66/DfCJTCCRdE/hHmcMu', 'Edmar', 'Ubatay', '09123456787', 'active', '2026-03-18 13:32:58', '2026-04-01 17:12:38'),
(5, 33, 'chong@vistaliving.com', 'chong@vistaliving.com', '$2y$10$ukeB4tAyaFOxRUuIdaeCAe1ZTxOwQwmLppfaE.BhKQfJ2UBDUHUhq', 'Chong', 'Oclaman', '0926191245', 'active', '2026-04-06 11:43:30', '2026-04-06 11:43:30'),
(6, 37, 'widalyn@vistaliving.com', 'widalyn@vistaliving.com', '$2y$10$uFeC1qyapNN9c8r/kP8fUuWxduroyUSWF7bM0IjhQJtZdzrdBuN8i', 'Widalyn', 'Oclaman', '09261914345', 'active', '2026-04-07 15:22:03', '2026-04-07 15:22:03'),
(7, 42, 'reach@vistaliving.com', 'reach', '$2y$10$UnVLOZqEWpLdBmF3C/SKNuDngnLjorrd6FCjvQKaciGs6TmIcOwFa', 'Santizo', 'Reach', '09261914345', 'active', '2026-04-14 10:13:29', '2026-04-14 10:13:29');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `signup_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `email`, `password`, `first_name`, `last_name`, `contact_number`, `is_verified`, `signup_completed`, `status`, `created_at`, `updated_at`) VALUES
(3, 3, 'xyron.sandigan15@gmail.com', '$2y$10$onYCF98OVPiR7ONhVc7.kOJGLzlyOS0mjisa6PfOyTP1hkbNBeoHe', 'Xyron ', 'Sandigan', '9391243219', 0, 1, 'active', '2026-02-10 15:26:04', '2026-04-01 17:12:37'),
(5, 5, 'metch@gmail.com', '$2y$10$Rweek7zLjGFgrcMSSBjSe.bQZkK7c1.unvcMmnOoj88EGEdKBVDiC', 'Metch', 'Simine', '9261914345', 0, 1, 'active', '2026-02-18 02:26:07', '2026-04-01 17:12:37'),
(6, 6, 'necasubasos@gmail.com', '$2y$10$CdqRPCC/Lj3dk6.eB/nGpO0NCmfmcLnwVren9uWayCc7UW9bw1FkO', 'Neca', 'Subasos', '9216523176', 0, 1, 'active', '2026-02-18 11:49:46', '2026-04-01 17:12:37'),
(7, 7, 'kese@gmail.com', '$2y$10$pjAIqqnOllJbdmREDUx2iOjHdf1IpBRazY9mO.wXv/3xLfyibn78q', 'Kesey', 'Deceirdo', '9261914345', 0, 1, 'active', '2026-02-18 13:02:01', '2026-04-01 17:12:37'),
(8, 8, 'kim@gmail.com', '$2y$10$misE8WKG8TCVaT5w4IkfOefeeU8sSkoLpgCu6DlCHoKYIpSqwwlxK', 'Kim', 'Deceirdo', '9261914345', 0, 1, 'active', '2026-02-18 13:09:44', '2026-04-01 17:12:37'),
(11, 11, 'derek@gmail.com', '$2y$10$Q5.DjZdBVTCG4MAYTGUIwuf5okjlPyJBS3mmaz4aHV4KA2gMCBwTK', 'Derek John ', 'Saliga', '9261914345', 0, 1, 'active', '2026-02-25 03:19:32', '2026-04-01 17:12:37'),
(12, 12, 'guian@gmail.com', '$2y$10$Zp1Rg9UMtVFuyX4CI6oyreODoAKtq9YsjC.KlIpX1/qRfDP.W3U5y', 'Guian Carlos', 'Buhawe', '9261914345', 0, 1, 'active', '2026-02-25 13:38:49', '2026-04-01 17:12:37'),
(14, 13, 'sam@gmail.com', '$2y$10$3w0yf6D.2P8stzgZBur2c.BS3AgykWAfynvOxX2KJ01EYQxxAlNwK', 'Sam Daniel', 'Hintapan', '9123654785', 0, 1, 'active', '2026-03-06 02:32:08', '2026-04-01 17:12:38'),
(15, 14, 'vincent@gmail.com', '$2y$10$ZJM.pR5EnEyxm3oQvqoaUOx7gCHdoRSWG0RshcfcaSKGR3cLptPyC', 'Vincent', 'Micutuan', '9261614345', 0, 1, 'active', '2026-03-10 14:09:02', '2026-04-01 17:12:38'),
(16, 15, 'jd@gmail.com', '$2y$10$OPqg4.2mWwqVlxzIBACGyuemWPOr2Ih.s4Mod2U3mNiM4dDRVIfzO', 'John Dave', 'Congreso', '9874512104', 0, 1, 'active', '2026-03-16 15:49:43', '2026-04-01 17:12:38'),
(17, 16, 'xykie@gmail.com', '$2y$10$A0gs5gSBJPVrv.yNlxH5..pXHns3asPs92MAytJ5C54PjUeOF5dDG', 'Xykie', 'Sandigan', '9213654789', 0, 1, 'active', '2026-03-17 01:23:39', '2026-04-01 17:12:38'),
(18, 17, 'auron18@gmail.com', '$2y$10$ZPH7gHRcLYUAyY3PS/xlD.LZoGy9cPMr7uLRJVYwVPhkHcuyC0ADi', 'Auron', 'Paderr', '9587456874', 0, 1, 'active', '2026-03-18 13:19:40', '2026-04-01 17:12:38'),
(19, 18, 'edmar@gmail.com', '$2y$10$DajFcB9fHn919lAJp3mivOs0tYcki4yfpxaAHnM8Hun8anSlOtnxS', 'Edmar', 'Ubatay', '9254126587', 0, 1, 'active', '2026-03-19 16:58:17', '2026-04-01 17:12:38'),
(20, 19, 'jacky@gmail.com', '$2y$10$KlSHzQxmZc13QLliWxd74uTznvcj.XoNc7eiQcPLyYm5A7BJ5UvNS', 'Jack', 'Colero', '9547863210', 0, 1, 'active', '2026-03-25 22:21:42', '2026-04-01 17:12:38'),
(21, 20, 'john@gmail.com', '$2y$10$B.kr.tk6ZcFh1iukWdme5eUfhYuyH3IWh8cM5X9SN2X7CyqKsXffq', 'John', 'James', '9547845621', 0, 1, 'active', '2026-03-26 03:44:57', '2026-04-01 17:12:38'),
(22, 21, 'allan@gmail.com', '$2y$10$/F4TKFjXhqXvXG0EdBMiNu.syaM..rfhM2q6QSrDB9rBnwX27otPu', 'Allan', 'Medez', '9261914345', 0, 1, 'active', '2026-03-26 23:59:32', '2026-04-01 17:12:38'),
(23, 31, 'soydelz@gmail.com', '$2y$10$L29TH61CqpwYjjDKUX.1VOV8r9EMchBcMsziAm68GpR/uAgs1e1My', 'Soydelz', 'Delz', '9261914345', 0, 1, 'active', '2026-04-01 17:41:39', '2026-04-01 17:41:39'),
(24, 32, 'jaja@gmail.com', '$2y$10$vqRFby8s24vAGLQskNNtJOCD2eLGo6jRbcTWzxGYHT9H.ZegXnrgi', 'Justine ', 'Suazo', '9261914345', 0, 1, 'active', '2026-04-05 22:47:57', '2026-04-05 22:47:57'),
(25, 34, 'sarip@gmail.com', '$2y$10$80iSBi7Ni6lYYApF80kzH.Xfa4aQ6SJN03wyif5GqVUU5IS/uRKfq', 'Ameril', 'Sarip', '9261914358', 0, 1, 'active', '2026-04-06 12:01:27', '2026-04-06 12:01:27'),
(26, 35, 'laira@gmail.com', '$2y$10$fPW87qg82FIkYhi7fPXnkOxLhaQCw1ow3D346.urztb8fVbjbxnHO', 'Laira', 'Tagarao', '9214587982', 0, 1, 'active', '2026-04-06 15:09:17', '2026-04-06 15:09:17'),
(27, 36, 'auron7@gmail.com', '$2y$10$ziAKNePFcxy5ciZ.Xq0cEeEKGRVf2oX0IxfQSkEU2wc/mtuGbgDMq', 'auron', 'pader', '0926191434', 0, 1, 'active', '2026-04-07 15:21:09', '2026-04-07 15:21:09'),
(28, 38, 'ronald@gmail.com', '$2y$10$9Ne5sBVLWmExH5bdv1.Jc.nFRT6YRSF3RQLJJoyQOMdAPbe86Wwrq', 'Ronald', 'Duck', '9261143455', 0, 1, 'active', '2026-04-08 02:34:57', '2026-04-08 02:34:57'),
(29, 39, 'poloy@gmail.com', '$2y$10$NMGbe81xeMledFUT.9dID.kIZMfITBU/ls5gvu8dv4pD/1HGBe9Ti', 'Poloy', 'Orao', '9261914345', 0, 1, 'active', '2026-04-10 14:02:32', '2026-04-10 14:02:32'),
(30, 40, 'rusell@gmail.com', '$2y$10$7o0zB96COb32uhNgajT9Ru9wGxj5QIaTQmuW9MlQwsaDUcPZlCrgm', 'Rusell', 'Westbrook', '9215477415', 0, 1, 'active', '2026-04-13 14:35:58', '2026-04-13 14:35:58'),
(31, 41, 'lebron@gmail.com', '$2y$10$7cBeVjDxUWUdUX9yxnKOyOMsU5kdizcISDPDSqxhthXcU5gzZ3Mg2', 'Lebron', 'James', '9254557126', 0, 1, 'active', '2026-04-14 00:47:27', '2026-04-14 00:47:27'),
(32, 43, 'kenn@gmail.com', '$2y$10$gDAKRKVPzlXZprviNuf3xOnUUD4i6jrh.UaIXGP0dTrtxOL.pMyXa', 'Kenn mark', 'Melecio', '9251452555', 0, 1, 'active', '2026-04-14 13:37:19', '2026-04-14 13:37:19'),
(33, 44, 'reid@gmail.com', '$2y$10$3J1/SVJ08WVjiCcWV.8oH.4vOHjhjQRVTud.mhbjYTblr8vWSOGYu', 'James', 'Reid', '0926154545', 0, 1, 'active', '2026-04-14 16:46:57', '2026-04-14 16:46:57'),
(34, 45, 'pader15@gmail.com', '$2y$10$Du9apwpjukNQgHaheZ4WAeCQ4sWYFx5EGZWPkU5OYU5nsqStS5Rjm', 'Auron', 'Paderr', '0926191434', 0, 1, 'active', '2026-04-15 13:44:31', '2026-04-15 13:44:31');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_id` int(11) UNSIGNED NOT NULL,
  `tenant_name` varchar(100) NOT NULL,
  `tenant_email` varchar(100) NOT NULL,
  `pad_id` varchar(10) NOT NULL,
  `month_number` int(11) NOT NULL COMMENT 'Month number (1, 2, 3...)',
  `due_date` date NOT NULL COMMENT 'Monthly payment due date',
  `amount` decimal(10,2) NOT NULL COMMENT 'Monthly rent amount',
  `status` enum('pending','paid','overdue','cancelled') NOT NULL DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fingerprints`
--

CREATE TABLE `fingerprints` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT 'Reference to booking ID',
  `customer_id` int(11) UNSIGNED DEFAULT NULL,
  `tenant_name` varchar(255) NOT NULL,
  `pad_id` varchar(50) NOT NULL,
  `fingerprint_id` int(3) NOT NULL COMMENT 'Fingerprint sensor ID (1-127)',
  `finger_label` varchar(20) DEFAULT NULL,
  `status` enum('active','deleted') NOT NULL DEFAULT 'active',
  `enrolled_by` varchar(100) DEFAULT 'staff' COMMENT 'Who enrolled the fingerprint',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores biometric fingerprint enrollments';

--
-- Dumping data for table `fingerprints`
--

INSERT INTO `fingerprints` (`id`, `tenant_id`, `customer_id`, `tenant_name`, `pad_id`, `fingerprint_id`, `finger_label`, `status`, `enrolled_by`, `created_at`, `updated_at`) VALUES
(3, 5, 8, 'Kim Deceirdo', 'B2', 1, NULL, 'active', 'staff', '2026-03-06 17:05:47', '2026-04-01 17:24:58'),
(12, 3, 5, 'Metch Simene', 'B1', 8, NULL, 'active', 'staff', '2026-03-13 15:38:39', '2026-04-01 17:24:58'),
(15, 13, 15, 'Vincent Micutuan', 'D2', 5, NULL, 'active', 'staff', '2026-03-13 16:10:36', '2026-04-01 17:24:58'),
(16, 11, 14, 'Sam Daniel Hintapan', 'A1', 6, NULL, 'active', 'staff', '2026-03-13 16:25:40', '2026-04-01 17:24:58'),
(17, 14, 16, 'John Dave Congreso', 'C2', 3, NULL, 'active', 'staff', '2026-03-17 00:54:28', '2026-04-01 17:24:58'),
(18, 15, 17, 'Xykie Sandigan', 'E2', 7, NULL, 'deleted', 'staff', '2026-03-17 01:26:25', '2026-04-05 21:21:05'),
(19, 1, 3, 'Xyron Sandigan', 'A2', 4, NULL, 'active', 'staff', '2026-03-17 14:09:22', '2026-04-01 17:24:58'),
(20, 16, 18, 'Auron Paderr', 'E1', 2, NULL, 'deleted', 'staff', '2026-03-25 14:06:28', '2026-04-01 17:24:58'),
(21, 17, 19, 'Edmar Ubatay', 'D1', 2, NULL, 'active', 'staff', '2026-03-19 17:00:42', '2026-04-01 17:24:58'),
(22, 20, 23, 'Soydelz Delz', '5', 9, NULL, 'active', 'staff', '2026-04-04 04:24:48', '2026-04-04 04:24:48'),
(23, 20, 23, 'Soydelz Delz', '5', 10, NULL, 'active', 'staff', '2026-04-05 02:49:39', '2026-04-05 02:49:39'),
(24, 20, 23, 'Soydelz Delz', '5', 11, NULL, 'active', 'staff', '2026-04-05 02:52:16', '2026-04-05 02:52:16'),
(25, 19, 22, 'Allan Medez', '4', 12, NULL, 'active', 'staff', '2026-04-05 21:42:01', '2026-04-05 21:42:01'),
(26, 19, 22, 'Allan Medez', '4', 13, NULL, 'active', 'staff', '2026-04-05 22:37:06', '2026-04-05 22:37:06'),
(27, 21, 24, 'Justine  Suazo', 'L1', 14, NULL, 'active', 'staff', '2026-04-05 23:02:04', '2026-04-05 23:02:04'),
(28, 1, 3, 'Xyron Sandigan', 'A2', 15, NULL, 'active', 'staff', '2026-04-06 09:40:37', '2026-04-06 09:40:37'),
(29, 23, 25, 'Ameril Sarip', 'G2', 16, NULL, 'active', 'staff', '2026-04-06 12:20:38', '2026-04-06 12:20:38'),
(30, 23, 25, 'Ameril Sarip', 'G2', 17, NULL, 'deleted', 'staff', '2026-04-06 12:21:21', '2026-04-06 14:24:43'),
(31, 23, 25, 'Ameril Sarip', 'G2', 7, NULL, 'active', 'staff', '2026-04-06 14:30:11', '2026-04-06 14:30:11'),
(32, 23, 25, 'Metch Simene', 'G2', 17, NULL, 'active', 'staff', '2026-04-06 14:54:40', '2026-04-06 14:54:40'),
(33, 24, 26, 'Laira Tagarao', 'G1', 18, NULL, 'active', 'staff', '2026-04-06 15:12:57', '2026-04-06 15:12:57'),
(34, 24, 26, 'Xyron Sandigan', 'G1', 19, NULL, 'active', 'staff', '2026-04-06 15:14:53', '2026-04-06 15:14:53'),
(35, 26, 27, 'auron pader', 'A6', 20, NULL, 'active', 'staff', '2026-04-08 02:19:49', '2026-04-08 02:19:49'),
(36, 26, 27, 'auron pader', 'A6', 21, NULL, 'active', 'staff', '2026-04-08 02:29:09', '2026-04-08 02:29:09'),
(37, 27, 28, 'Ronald Duck', 'F7', 22, NULL, 'active', 'staff', '2026-04-08 03:50:56', '2026-04-08 03:50:56'),
(38, 28, 29, 'Poloy Orao', 'C1', 23, NULL, 'deleted', 'staff', '2026-04-10 14:27:17', '2026-04-10 14:27:36'),
(40, 27, 28, 'jebjeb', 'F7', 24, NULL, 'active', 'staff', '2026-04-10 14:34:21', '2026-04-10 14:34:21'),
(42, 28, 29, 'Poloy Orao', 'C1', 23, 'thumb', 'active', 'staff', '2026-04-10 15:20:54', '2026-04-10 15:20:54'),
(43, 29, 30, 'Rusell Westbrook', 'A1', 25, 'pinky', 'active', 'staff', '2026-04-13 15:50:22', '2026-04-13 15:50:22'),
(44, 30, 31, 'Lebron James', 'B1', 26, 'index', 'active', 'admin', '2026-04-14 03:37:24', '2026-04-14 03:37:24'),
(45, 40, 33, 'James Reid', 'A10', 27, 'index', 'active', 'admin', '2026-04-14 16:59:17', '2026-04-14 16:59:17'),
(46, 40, 33, 'James Reid', 'A10', 28, 'pinky', 'active', 'staff', '2026-04-15 00:56:53', '2026-04-15 00:56:53'),
(47, 41, 34, 'Auron Paderr', 'D1', 29, 'index', 'active', 'staff', '2026-04-15 13:53:20', '2026-04-15 13:53:20'),
(48, 31, 31, 'Lebron James', 'A2', 30, 'pinky', 'active', 'staff', '2026-04-30 13:34:36', '2026-04-30 13:34:36'),
(49, 31, 31, 'Lebron James', 'A2', 31, 'ring', 'active', 'staff', '2026-04-30 13:38:28', '2026-04-30 13:38:28'),
(50, 30, 31, 'kesey', 'B1', 32, 'pinky', 'active', 'staff', '2026-04-30 13:43:51', '2026-04-30 13:43:51'),
(51, 30, 31, 'Plaza', 'B1', 33, 'pinky', 'active', 'staff', '2026-04-30 14:45:17', '2026-04-30 14:45:17');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-02-10-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1770747010, 1),
(2, '2026-02-11-000001', 'App\\Database\\Migrations\\CreateBookingsTable', 'default', 'App', 1770747052, 2),
(3, '2026-02-11-000002', 'App\\Database\\Migrations\\CreateVisitsTable', 'default', 'App', 1770747052, 2),
(4, '2026-02-11-000003', 'App\\Database\\Migrations\\CreatePadsTable', 'default', 'App', 1770752186, 3),
(5, '2026-03-13-000004', 'App\\Database\\Migrations\\AddMissingIndexes', 'default', 'App', 1773341721, 4),
(6, '2026-03-23-000005', 'App\\Database\\Migrations\\AddCaretakerRelationToPads', 'default', 'App', 1775035415, 5),
(7, '2026-04-01-000006', 'App\\Database\\Migrations\\LinkCustomerAndCaretakerToUsers', 'default', 'App', 1775035415, 5),
(8, '2026-04-01-000007', 'App\\Database\\Migrations\\LinkFingerprintsAccessLogsToCustomers', 'default', 'App', 1775035415, 5),
(9, '2026-04-06-000008', 'App\\Database\\Migrations\\AddDepositReturnFieldsToBookings', 'default', 'App', 1775414798, 6);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(191) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `recipient_role` varchar(50) DEFAULT NULL,
  `recipient_email` varchar(191) DEFAULT NULL,
  `recipient_user_id` int(11) DEFAULT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `pad_id` varchar(50) DEFAULT NULL,
  `event_key` varchar(191) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `recipient_role`, `recipient_email`, `recipient_user_id`, `booking_id`, `schedule_id`, `pad_id`, `event_key`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Booking submitted', 'Your booking for Pad 4 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'john@gmail.com', NULL, 18, NULL, '4', 'booking:18:submitted:tenant', 1, '2026-03-26 03:58:12', '2026-03-27 12:55:04'),
(2, 'New booking request', 'John James submitted a booking for Pad 4. Waiting for approval.', 'warning', 'admin', NULL, NULL, 18, NULL, '4', 'booking:18:submitted:admin', 1, '2026-03-26 03:58:12', '2026-04-05 03:16:32'),
(3, 'Pending booking in your pad', 'John James submitted a booking for Pad 4. Waiting for admin approval.', 'warning', 'caretaker', NULL, 4, 18, NULL, '4', 'booking:18:submitted:caretaker:4', 0, '2026-03-26 03:58:12', '2026-03-26 03:58:12'),
(4, 'Visit is in progress', 'The caretaker marked your visit for Pad 4 as in progress.', 'info', 'tenant', 'allan@gmail.com', 22, NULL, NULL, '4', 'visit:3:status:in_progress', 1, '2026-03-27 01:43:13', '2026-03-29 01:01:32'),
(5, 'Visit completed', 'Your visit for Pad 4 has been marked as completed. You can now proceed with booking.', 'success', 'tenant', 'allan@gmail.com', 22, NULL, NULL, '4', 'visit:3:status:completed', 1, '2026-03-27 01:48:21', '2026-04-08 22:56:49'),
(6, 'Booking submitted', 'Your booking for Pad 4 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'allan@gmail.com', NULL, 19, NULL, '4', 'booking:19:submitted:tenant', 1, '2026-03-27 03:07:00', '2026-04-08 22:56:49'),
(7, 'New booking request', 'Allan Medez submitted a booking for Pad 4. Waiting for approval.', 'warning', 'admin', NULL, NULL, 19, NULL, '4', 'booking:19:submitted:admin', 1, '2026-03-27 03:07:00', '2026-04-05 03:16:32'),
(8, 'Pending booking in your pad', 'Allan Medez submitted a booking for Pad 4. Waiting for admin approval.', 'warning', 'caretaker', NULL, 4, 19, NULL, '4', 'booking:19:submitted:caretaker:4', 0, '2026-03-27 03:07:00', '2026-03-27 03:07:00'),
(9, 'Booking rejected', 'Your booking for Pad 4 was rejected by admin. Reason: asdasd', 'danger', 'tenant', 'john@gmail.com', NULL, 18, NULL, '4', 'booking:18:decision:tenant:rejected', 1, '2026-03-27 03:35:40', '2026-03-27 12:55:04'),
(10, 'Booking rejected by admin', 'Admin rejected the booking of John James for Pad 4.', 'warning', 'caretaker', NULL, 4, 18, NULL, '4', 'booking:18:decision:caretaker:4:rejected', 0, '2026-03-27 03:35:40', '2026-03-27 03:35:40'),
(11, 'Booking approved', 'Your booking for Pad 4 has been approved by admin.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'booking:19:decision:tenant:approved', 1, '2026-03-27 14:21:30', '2026-03-28 00:41:39'),
(12, 'Booking approved by admin', 'Admin approved the booking of Allan Medez for Pad 4.', 'success', 'caretaker', NULL, 4, 19, NULL, '4', 'booking:19:decision:caretaker:1:approved', 1, '2026-03-27 14:21:30', '2026-03-30 02:38:46'),
(13, 'Rent due soon', 'Reminder: Payment for Pad D1 is due in 5 days (Apr 26, 2026) (P1,900.00).', 'info', 'tenant', 'edmar@gmail.com', NULL, NULL, 71, 'D1', 'due-reminder:schedule:71:7d:20260426', 0, '2026-04-21 16:27:22', '2026-04-21 16:27:22'),
(16, 'New payment request', 'Allan Medez submitted a PayMaya payment request for Pad 4 covering month 1 (total ₱5,500.00). Ref#: 3852352. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 19, 78, '4', 'schedule-payment:ADV-20260328234858-4778:admin', 1, '2026-03-28 23:48:58', '2026-04-05 03:16:32'),
(17, 'Payment request submitted', 'Allan Medez submitted a PayMaya payment request for Pad 4 covering month 1 (total ₱5,500.00). Ref#: 3852352. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 19, 78, '4', 'schedule-payment:ADV-20260328234858-4778:caretaker:4', 1, '2026-03-28 23:48:58', '2026-04-01 17:06:01'),
(18, 'Payment submitted', 'Your payment request for month 1 was submitted successfully and is now pending verification.', 'info', 'tenant', 'allan@gmail.com', NULL, 19, 78, '4', 'schedule-payment:ADV-20260328234858-4778:tenant:932540d1c3a35c554b58930adff4111e', 1, '2026-03-28 23:48:58', '2026-03-29 00:21:55'),
(19, 'Payment approved', 'Your payment request for Pad 4 (May 2026) has been approved by staff.', 'success', 'tenant', 'allan@gmail.com', 22, 19, 78, '4', 'schedule-payment:19:approved:staff:96241316ce03215478501dfdb520a61f4d0cad45', 1, '2026-03-29 00:59:14', '2026-03-29 00:59:18'),
(20, 'Payment approved', 'Your payment for Pad 4 has been approved by staff. Amount recorded: ₱5,500.00. Method: Cash.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'manual-payment:19:approved:staff:20260401:cash', 1, '2026-04-01 16:56:55', '2026-04-08 22:56:49'),
(21, 'Assigned pad', 'Admin assigned Pad 5 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 4, NULL, NULL, '5', 'pad-assignment:4:pad:5:69cce9019e0184.77042790', 0, '2026-04-01 17:44:33', '2026-04-01 17:44:33'),
(22, 'Visit request approved', 'Your visit request for Pad 5 on 2026-04-02 09:00:00 has been approved by caretaker.', 'success', 'tenant', 'soydelz@gmail.com', 23, NULL, NULL, '5', 'visit:4:status:approved', 1, '2026-04-01 17:46:17', '2026-04-05 21:16:40'),
(23, 'Visit is in progress', 'The caretaker marked your visit for Pad 5 as in progress.', 'info', 'tenant', 'soydelz@gmail.com', 23, NULL, NULL, '5', 'visit:4:status:in_progress', 1, '2026-04-01 17:46:38', '2026-04-05 21:16:40'),
(24, 'Visit completed', 'Your visit for Pad 5 has been marked as completed. You can now proceed with booking.', 'success', 'tenant', 'soydelz@gmail.com', 23, NULL, NULL, '5', 'visit:4:status:completed', 1, '2026-04-01 17:46:51', '2026-04-05 21:16:40'),
(25, 'Booking submitted', 'Your booking for Pad 5 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'soydelz@gmail.com', NULL, 20, NULL, '5', 'booking:20:submitted:tenant', 1, '2026-04-01 17:50:57', '2026-04-05 21:16:40'),
(26, 'New booking request', 'Soydelz Delz submitted a booking for Pad 5. Waiting for approval.', 'warning', 'admin', NULL, NULL, 20, NULL, '5', 'booking:20:submitted:admin', 1, '2026-04-01 17:50:57', '2026-04-05 03:16:32'),
(27, 'Pending booking in your pad', 'Soydelz Delz submitted a booking for Pad 5. Waiting for admin approval.', 'warning', 'caretaker', NULL, 4, 20, NULL, '5', 'booking:20:submitted:caretaker:4', 0, '2026-04-01 17:50:57', '2026-04-01 17:50:57'),
(28, 'Booking approved', 'Your booking for Pad 5 has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'booking:20:decision:tenant:approved', 1, '2026-04-01 17:51:24', '2026-04-05 21:16:40'),
(29, 'Booking approved by admin', 'Admin approved the booking of Soydelz Delz for Pad 5.', 'success', 'caretaker', NULL, 4, 20, NULL, '5', 'booking:20:decision:caretaker:4:approved', 0, '2026-04-01 17:51:24', '2026-04-01 17:51:24'),
(30, 'New payment request', 'Soydelz Delz submitted a GCash payment request for Pad 5 covering month 1 (total ₱5,000.00). Ref#: 3432344. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 20, 86, '5', 'schedule-payment:ADV-20260403165329-4478:admin', 1, '2026-04-03 16:53:29', '2026-04-05 03:16:32'),
(31, 'Payment request submitted', 'Soydelz Delz submitted a GCash payment request for Pad 5 covering month 1 (total ₱5,000.00). Ref#: 3432344. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 20, 86, '5', 'schedule-payment:ADV-20260403165329-4478:caretaker:4', 1, '2026-04-03 16:53:29', '2026-04-03 16:55:10'),
(32, 'Payment submitted', 'Your payment request for month 1 was submitted successfully and is now pending verification.', 'info', 'tenant', 'soydelz@gmail.com', NULL, 20, 86, '5', 'schedule-payment:ADV-20260403165329-4478:tenant:df4ba2cee36988a37e8f95a2766c4cd0', 1, '2026-04-03 16:53:29', '2026-04-03 20:17:06'),
(33, 'Cash remittance pending approval', 'Edmar Ubatay recorded cash received for Allan Medez (Pad 4) amounting to ₱5,500.00 covering 1 month. Reference: REMIT-CASH-20260403173010-7707. Date received: April 03, 2026. Please verify remittance and approve.', '', 'admin', NULL, NULL, 19, NULL, '4', 'cash-remittance:19:remit-cash-20260403173010-7707', 1, '2026-04-03 17:30:10', '2026-04-05 03:16:32'),
(35, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad 5: 996829. Keep this PIN private, Soydelz Delz.', 'info', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'door-pin:20:20260403201417:996829', 1, '2026-04-03 20:14:17', '2026-04-03 20:17:25'),
(36, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad 5: 330463. Keep this PIN private, Soydelz Delz.', 'info', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'door-pin:20:20260404000415:330463', 1, '2026-04-04 00:04:15', '2026-04-05 21:16:40'),
(37, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad 5: 968074. Keep this PIN private, Soydelz Delz.', 'info', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'door-pin:20:20260404001233:968074', 1, '2026-04-04 00:12:33', '2026-04-05 02:42:36'),
(38, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad 5. Please Allow or Deny this request in your notifications.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-request:20:1775328190', 1, '2026-04-05 02:43:10', '2026-04-05 02:43:29'),
(39, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad 5. Please Allow or Deny this request in your notifications.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-request:20:1775328220', 1, '2026-04-05 02:43:40', '2026-04-05 02:43:51'),
(40, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad 5. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-request:20:1775328512', 1, '2026-04-05 02:48:32', '2026-04-05 02:48:47'),
(41, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad 5.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-grant:20:1775328527', 1, '2026-04-05 02:48:47', '2026-04-05 02:49:39'),
(42, 'Household Fingerprint Approved', 'Soydelz Delz approved household fingerprint registration for Pad 5. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 20, NULL, '5', 'household-fingerprint-decision:20:approved:1775328527:staff', 0, '2026-04-05 02:48:47', '2026-04-05 02:48:47'),
(43, 'Household Fingerprint Approved', 'Soydelz Delz approved household fingerprint registration for Pad 5. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 20, NULL, '5', 'household-fingerprint-decision:20:approved:1775328527:admin', 1, '2026-04-05 02:48:47', '2026-04-05 03:16:32'),
(44, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad 5. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-request:20:1775328699', 1, '2026-04-05 02:51:39', '2026-04-05 02:51:51'),
(45, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad 5.', 'info', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'household-fingerprint-grant-used:20:1775328711', 1, '2026-04-05 02:51:51', '2026-04-05 02:52:16'),
(46, 'Household Fingerprint Approved', 'Soydelz Delz approved household fingerprint registration for Pad 5. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 20, NULL, '5', 'household-fingerprint-decision:20:approved:1775328711:staff', 0, '2026-04-05 02:51:51', '2026-04-05 02:51:51'),
(47, 'Household Fingerprint Approved', 'Soydelz Delz approved household fingerprint registration for Pad 5. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 20, NULL, '5', 'household-fingerprint-decision:20:approved:1775328711:admin', 1, '2026-04-05 02:51:51', '2026-04-05 03:16:32'),
(48, 'Payment approved', 'Your payment request for Pad B1 (February 2026) has been approved by admin.', 'success', 'tenant', 'metch@gmail.com', 5, 3, 1, 'B1', 'schedule-payment:3:approved:admin:61532ea643ea57c838708ecfb59b9d03ae84b415', 1, '2026-04-05 03:10:56', '2026-04-05 03:14:21'),
(49, 'Advance payment approved', 'Your payment request for Pad B1 covering March 2026 to December 2026 has been approved by admin.', 'success', 'tenant', 'metch@gmail.com', 5, 3, 18, 'B1', 'schedule-payment:3:approved:admin:953fd0938a061dedb87c7d0a7993b713dd4830c6', 1, '2026-04-05 03:10:56', '2026-04-05 03:14:21'),
(51, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad 4. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'household-fingerprint-request:19:1775396743', 1, '2026-04-05 21:45:43', '2026-04-05 21:46:00'),
(52, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad 4.', 'info', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'household-fingerprint-grant-used:19:1775396760', 1, '2026-04-05 21:46:00', '2026-04-05 22:37:06'),
(53, 'Household Fingerprint Approved', 'Allan Medez approved household fingerprint registration for Pad 4. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 19, NULL, '4', 'household-fingerprint-decision:19:approved:1775396760:staff', 0, '2026-04-05 21:46:00', '2026-04-05 21:46:00'),
(54, 'Household Fingerprint Approved', 'Allan Medez approved household fingerprint registration for Pad 4. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 19, NULL, '4', 'household-fingerprint-decision:19:approved:1775396760:admin', 1, '2026-04-05 21:46:00', '2026-04-07 15:50:40'),
(55, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad 4: 865547. Keep this PIN private, Allan Medez.', 'info', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'door-pin:19:20260405223146:865547', 1, '2026-04-05 22:31:46', '2026-04-08 22:56:49'),
(56, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad 4: 245976. Keep this PIN private, Allan Medez.', 'info', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'door-pin:19:20260405223436:245976', 1, '2026-04-05 22:34:36', '2026-04-08 22:56:49'),
(57, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad D2. Please Allow or Deny this request in your notifications.', 'warning', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'household-fingerprint-request:13:1775400242', 0, '2026-04-05 22:44:02', '2026-04-05 22:44:02'),
(58, 'Assigned pad', 'Admin assigned Pad L1 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 2, NULL, NULL, 'L1', 'pad-assignment:2:pad:L1:69d27646615c21.75693253', 0, '2026-04-05 22:48:38', '2026-04-05 22:48:38'),
(59, 'Booking submitted', 'Your booking for Pad L1 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'jaja@gmail.com', NULL, 21, NULL, 'L1', 'booking:21:submitted:tenant', 1, '2026-04-05 22:50:18', '2026-04-06 02:26:15'),
(60, 'New booking request', 'Justine  Suazo submitted a booking for Pad L1. Waiting for approval.', 'warning', 'admin', NULL, NULL, 21, NULL, 'L1', 'booking:21:submitted:admin', 1, '2026-04-05 22:50:18', '2026-04-07 15:50:40'),
(61, 'Pending booking in your pad', 'Justine  Suazo submitted a booking for Pad L1. Waiting for admin approval.', 'warning', 'caretaker', NULL, 2, 21, NULL, 'L1', 'booking:21:submitted:caretaker:2', 0, '2026-04-05 22:50:18', '2026-04-05 22:50:18'),
(62, 'Booking approved', 'Your booking for Pad L1 has been approved by admin.', 'success', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'booking:21:decision:tenant:approved', 1, '2026-04-05 22:50:36', '2026-04-05 22:50:42'),
(63, 'Booking approved by admin', 'Admin approved the booking of Justine  Suazo for Pad L1.', 'success', 'caretaker', NULL, 2, 21, NULL, 'L1', 'booking:21:decision:caretaker:2:approved', 0, '2026-04-05 22:50:36', '2026-04-05 22:50:36'),
(64, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad L1: 600613. Keep this PIN private, Justine  Suazo.', 'info', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'door-pin:21:20260405230222:600613', 1, '2026-04-05 23:02:22', '2026-04-05 23:02:46'),
(65, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad L1. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'household-fingerprint-request:21:1775402827', 1, '2026-04-05 23:27:07', '2026-04-05 23:27:27'),
(66, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad L1.', 'success', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'household-fingerprint-grant:21:1775402847', 1, '2026-04-05 23:27:27', '2026-04-06 02:26:15'),
(67, 'Household Fingerprint Approved', 'Justine  Suazo approved household fingerprint registration for Pad L1. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 21, NULL, 'L1', 'household-fingerprint-decision:21:approved:1775402847:staff', 0, '2026-04-05 23:27:27', '2026-04-05 23:27:27'),
(68, 'Household Fingerprint Approved', 'Justine  Suazo approved household fingerprint registration for Pad L1. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 21, NULL, 'L1', 'household-fingerprint-decision:21:approved:1775402847:admin', 1, '2026-04-05 23:27:27', '2026-04-07 15:50:40'),
(69, 'Payment approved', 'Your payment request for Pad 5 (May 2026) has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, 86, '5', 'schedule-payment:20:approved:admin:bd840c172158ba88d12212f227d066609cc711be', 1, '2026-04-06 01:39:01', '2026-04-06 02:26:06'),
(70, 'New payment request', 'Soydelz Delz submitted a PayMaya payment request for Pad 5 covering months 2-3 (total ₱10,000.00). Ref#: 3441232. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 20, 87, '5', 'schedule-payment:ADV-20260406013952-4556:admin', 1, '2026-04-06 01:39:52', '2026-04-07 15:50:40'),
(71, 'Payment request submitted', 'Soydelz Delz submitted a PayMaya payment request for Pad 5 covering months 2-3 (total ₱10,000.00). Ref#: 3441232. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 20, 87, '5', 'schedule-payment:ADV-20260406013952-4556:caretaker:4', 0, '2026-04-06 01:39:52', '2026-04-06 01:39:52'),
(72, 'Payment submitted', 'Your payment request for months 2-3 was submitted successfully and is now pending verification.', 'info', 'tenant', 'soydelz@gmail.com', NULL, 20, 87, '5', 'schedule-payment:ADV-20260406013952-4556:tenant:df4ba2cee36988a37e8f95a2766c4cd0', 1, '2026-04-06 01:39:52', '2026-04-06 02:26:06'),
(73, 'Advance payment approved', 'Your payment request for Pad 5 covering June 2026 to July 2026 has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, 88, '5', 'schedule-payment:20:approved:admin:ae73a94622eed1c7a12d6fb817b5db59a980fb20', 1, '2026-04-06 01:40:04', '2026-04-06 02:26:06'),
(74, 'New payment request', 'Soydelz Delz submitted a PayMaya payment request for Pad 5 covering month 4 (total ₱5,000.00). Ref#: 362841. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 20, 89, '5', 'schedule-payment:ADV-20260406014815-1461:admin', 1, '2026-04-06 01:48:15', '2026-04-07 15:50:40'),
(75, 'Payment request submitted', 'Soydelz Delz submitted a PayMaya payment request for Pad 5 covering month 4 (total ₱5,000.00). Ref#: 362841. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 20, 89, '5', 'schedule-payment:ADV-20260406014815-1461:caretaker:4', 0, '2026-04-06 01:48:15', '2026-04-06 01:48:15'),
(76, 'Payment submitted', 'Your payment request for month 4 was submitted successfully and is now pending verification.', 'info', 'tenant', 'soydelz@gmail.com', NULL, 20, 89, '5', 'schedule-payment:ADV-20260406014815-1461:tenant:df4ba2cee36988a37e8f95a2766c4cd0', 1, '2026-04-06 01:48:15', '2026-04-06 02:26:06'),
(77, 'Payment approved', 'Your payment request for Pad 5 (August 2026) has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, 89, '5', 'schedule-payment:20:approved:admin:69e0e57af35e46a7b6c476695e80ab7027719359', 1, '2026-04-06 01:51:45', '2026-04-06 02:26:06'),
(78, 'New payment request', 'Soydelz Delz submitted a GCash payment request for Pad 5 covering months 5-6 (total ₱10,000.00). Ref#: 27542. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 20, 90, '5', 'schedule-payment:ADV-20260406024902-1236:admin', 1, '2026-04-06 02:49:02', '2026-04-07 15:50:40'),
(79, 'Payment request submitted', 'Soydelz Delz submitted a GCash payment request for Pad 5 covering months 5-6 (total ₱10,000.00). Ref#: 27542. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 20, 90, '5', 'schedule-payment:ADV-20260406024902-1236:caretaker:4', 0, '2026-04-06 02:49:02', '2026-04-06 02:49:02'),
(80, 'Payment submitted', 'Your payment request for months 5-6 was submitted successfully and is now pending verification.', 'info', 'tenant', 'soydelz@gmail.com', NULL, 20, 90, '5', 'schedule-payment:ADV-20260406024902-1236:tenant:df4ba2cee36988a37e8f95a2766c4cd0', 1, '2026-04-06 02:49:02', '2026-04-06 13:23:12'),
(81, 'Advance payment approved', 'Your payment request for Pad 5 covering September 2026 to October 2026 has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, 91, '5', 'schedule-payment:20:approved:admin:70470f9f45fbd1fbf15c0a212c40bcfd4e0a52b4', 1, '2026-04-06 02:49:22', '2026-04-06 13:20:50'),
(82, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad A2. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'household-fingerprint-request:1:1775439070', 1, '2026-04-06 09:31:10', '2026-04-06 09:31:32'),
(83, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad A2.', 'info', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'household-fingerprint-grant-used:1:1775439092', 1, '2026-04-06 09:31:32', '2026-04-06 09:40:37'),
(84, 'Household Fingerprint Approved', 'Xyron Sandigan approved household fingerprint registration for Pad A2. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 1, NULL, 'A2', 'household-fingerprint-decision:1:approved:1775439092:staff', 0, '2026-04-06 09:31:32', '2026-04-06 09:31:32'),
(85, 'Household Fingerprint Approved', 'Xyron Sandigan approved household fingerprint registration for Pad A2. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 1, NULL, 'A2', 'household-fingerprint-decision:1:approved:1775439092:admin', 1, '2026-04-06 09:31:32', '2026-04-07 15:50:40'),
(86, 'Assigned pad', 'Admin assigned Pad G1 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 5, NULL, NULL, 'G1', 'pad-assignment:5:pad:G1:69d32fc1a48ae3.94577658', 0, '2026-04-06 12:00:01', '2026-04-06 12:00:01'),
(87, 'Assigned pad', 'Admin assigned Pad G2 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 5, NULL, NULL, 'G2', 'pad-assignment:5:pad:G2:69d32fc3c9d767.22395870', 0, '2026-04-06 12:00:03', '2026-04-06 12:00:03'),
(88, 'Booking submitted', 'Your booking for Pad G2 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'sarip@gmail.com', NULL, 23, NULL, 'G2', 'booking:23:submitted:tenant', 1, '2026-04-06 12:04:53', '2026-04-06 15:02:35'),
(89, 'New booking request', 'Ameril Sarip submitted a booking for Pad G2. Waiting for approval.', 'warning', 'admin', NULL, NULL, 23, NULL, 'G2', 'booking:23:submitted:admin', 1, '2026-04-06 12:04:53', '2026-04-07 15:50:40'),
(90, 'Pending booking in your pad', 'Ameril Sarip submitted a booking for Pad G2. Waiting for admin approval.', 'warning', 'caretaker', NULL, 5, 23, NULL, 'G2', 'booking:23:submitted:caretaker:5', 0, '2026-04-06 12:04:53', '2026-04-06 12:04:53'),
(91, 'Booking approved', 'Your booking for Pad G2 has been approved by admin.', 'success', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'booking:23:decision:tenant:approved', 1, '2026-04-06 12:05:48', '2026-04-06 12:06:31'),
(92, 'Booking approved by admin', 'Admin approved the booking of Ameril Sarip for Pad G2.', 'success', 'caretaker', NULL, 5, 23, NULL, 'G2', 'booking:23:decision:caretaker:5:approved', 1, '2026-04-06 12:05:48', '2026-04-06 12:07:55'),
(93, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 681742. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260406120846:681742', 1, '2026-04-06 12:08:46', '2026-04-06 15:02:35'),
(94, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 508646. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260406121037:508646', 1, '2026-04-06 12:10:37', '2026-04-06 15:02:35'),
(95, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 104266. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260406121251:104266', 1, '2026-04-06 12:12:51', '2026-04-06 15:02:35'),
(96, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 206658. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260406121508:206658', 1, '2026-04-06 12:15:08', '2026-04-06 15:02:35'),
(97, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 309023. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260406121614:309023', 1, '2026-04-06 12:16:14', '2026-04-06 15:02:35'),
(98, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad G2. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'household-fingerprint-request:23:1775449250', 1, '2026-04-06 12:20:50', '2026-04-06 12:21:03'),
(99, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad G2.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'household-fingerprint-grant-used:23:1775449263', 1, '2026-04-06 12:21:03', '2026-04-06 12:21:21'),
(100, 'Household Fingerprint Approved', 'Ameril Sarip approved household fingerprint registration for Pad G2. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 23, NULL, 'G2', 'household-fingerprint-decision:23:approved:1775449263:staff', 0, '2026-04-06 12:21:03', '2026-04-06 12:21:03'),
(101, 'Household Fingerprint Approved', 'Ameril Sarip approved household fingerprint registration for Pad G2. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 23, NULL, 'G2', 'household-fingerprint-decision:23:approved:1775449263:admin', 1, '2026-04-06 12:21:03', '2026-04-07 15:50:40'),
(104, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad G2. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'household-fingerprint-request:23:1775455479', 1, '2026-04-06 14:04:39', '2026-04-06 14:05:32'),
(105, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad G2.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'household-fingerprint-grant-used:23:1775455532', 1, '2026-04-06 14:05:32', '2026-04-06 14:54:40'),
(106, 'Household Fingerprint Approved', 'Ameril Sarip approved household fingerprint registration for Pad G2. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 23, NULL, 'G2', 'household-fingerprint-decision:23:approved:1775455532:staff', 0, '2026-04-06 14:05:32', '2026-04-06 14:05:32'),
(107, 'Household Fingerprint Approved', 'Ameril Sarip approved household fingerprint registration for Pad G2. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 23, NULL, 'G2', 'household-fingerprint-decision:23:approved:1775455532:admin', 1, '2026-04-06 14:05:32', '2026-04-07 15:50:40'),
(108, 'Booking submitted', 'Your booking for Pad G1 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'laira@gmail.com', NULL, 24, NULL, 'G1', 'booking:24:submitted:tenant', 0, '2026-04-06 15:11:34', '2026-04-06 15:11:34'),
(109, 'New booking request', 'Laira Tagarao submitted a booking for Pad G1. Waiting for approval.', 'warning', 'admin', NULL, NULL, 24, NULL, 'G1', 'booking:24:submitted:admin', 1, '2026-04-06 15:11:34', '2026-04-07 15:50:40'),
(110, 'Pending booking in your pad', 'Laira Tagarao submitted a booking for Pad G1. Waiting for admin approval.', 'warning', 'caretaker', NULL, 5, 24, NULL, 'G1', 'booking:24:submitted:caretaker:5', 0, '2026-04-06 15:11:34', '2026-04-06 15:11:34'),
(111, 'Booking approved', 'Your booking for Pad G1 has been approved by admin.', 'success', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'booking:24:decision:tenant:approved', 0, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(112, 'Booking approved by admin', 'Admin approved the booking of Laira Tagarao for Pad G1.', 'success', 'caretaker', NULL, 5, 24, NULL, 'G1', 'booking:24:decision:caretaker:5:approved', 0, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(113, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad G1. Name to register: Xyron Sandigan. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'household-fingerprint-request:24:1775459630', 1, '2026-04-06 15:13:50', '2026-04-06 15:14:01'),
(114, 'Household Fingerprint Request Approved', 'You approved household fingerprint registration for \"Xyron Sandigan\" on Pad G1.', 'info', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'household-fingerprint-grant-used:24:1775459641', 1, '2026-04-06 15:14:01', '2026-04-06 15:14:53'),
(115, 'Household Fingerprint Approved', 'Laira Tagarao approved household fingerprint registration for \"Xyron Sandigan\" on Pad G1. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 24, NULL, 'G1', 'household-fingerprint-decision:24:approved:1775459641:staff', 0, '2026-04-06 15:14:01', '2026-04-06 15:14:01'),
(116, 'Household Fingerprint Approved', 'Laira Tagarao approved household fingerprint registration for \"Xyron Sandigan\" on Pad G1. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 24, NULL, 'G1', 'household-fingerprint-decision:24:approved:1775459641:admin', 1, '2026-04-06 15:14:01', '2026-04-07 15:50:40'),
(117, 'Household Fingerprint Registered', 'Household member \"Xyron Sandigan\" is now registered for fingerprint access on Pad G1.', 'success', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'household-fingerprint-registered:24:19:17754596931945', 1, '2026-04-06 15:14:53', '2026-04-06 15:15:02'),
(118, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G1: 368874. Keep this PIN private, Laira Tagarao.', 'info', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'door-pin:24:20260406160036:368874', 0, '2026-04-06 16:00:36', '2026-04-06 16:00:36'),
(119, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3dfa336911479463770:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(120, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3dfa336911479463770:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(121, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3dfa336911479463770:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(123, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3dfa336911479463770:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(124, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3dfa336911479463770:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(125, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3dfa336911479463770:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(126, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3dfa336911479463770:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(127, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3dfa336911479463770:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(128, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3dfa336911479463770:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(129, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3dfa336911479463770:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 00:30:27', '2026-04-08 22:56:49'),
(130, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3dfa336911479463770:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 00:30:27', '2026-04-07 00:30:39'),
(131, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3dfa336911479463770:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(132, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3dfa336911479463770:9f2ed8a4c967d213e77e64b3ecb0726e', 1, '2026-04-07 00:30:27', '2026-04-07 11:00:07'),
(133, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'warning', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3dfa336911479463770:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 00:30:27', '2026-04-07 00:30:27'),
(134, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3e0ee907dd723121786:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(135, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3e0ee907dd723121786:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(136, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3e0ee907dd723121786:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(138, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3e0ee907dd723121786:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(139, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3e0ee907dd723121786:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(140, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3e0ee907dd723121786:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(141, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3e0ee907dd723121786:ff4235695e773708bb21bda44456a688', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(142, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3e0ee907dd723121786:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(143, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3e0ee907dd723121786:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(144, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3e0ee907dd723121786:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-07 00:35:58', '2026-04-08 22:56:49'),
(145, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3e0ee907dd723121786:9e3cf1b841869e14d3688635dfb93a54', 1, '2026-04-07 00:35:58', '2026-04-07 00:37:32'),
(146, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3e0ee907dd723121786:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(147, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3e0ee907dd723121786:2a9b2ceed1a53ffc05c6a145b705a8eb', 1, '2026-04-07 00:35:58', '2026-04-07 11:00:07'),
(148, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3e0ee907dd723121786:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-07 00:35:58', '2026-04-07 00:35:58'),
(149, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3e0fc83eb4020236413:9b008526cb4dabe55a697940dd79bdee', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(150, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3e0fc83eb4020236413:5a7318082b1188989fd1ad09344ac275', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(151, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3e0fc83eb4020236413:b147dc47b673dd250dedae0911cdb338', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(153, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3e0fc83eb4020236413:73f410da4da78d4d555aaf2b9854fa99', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(154, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3e0fc83eb4020236413:fc737cfb6e2c9588f7856e3c75f422ce', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(155, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad C2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3e0fc83eb4020236413:aa2607622712af47f1976145d231aebf', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(156, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3e0fc83eb4020236413:93d5153a3eb8200506eca71a44f3f818', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(157, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3e0fc83eb4020236413:ce997b3818b1a803a694bd3609a55354', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(158, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3e0fc83eb4020236413:044bd07d2ac9324ec8218d0bd6d13018', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(159, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 4. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3e0fc83eb4020236413:26048aaefad4bb5108822d85ee1dced4', 1, '2026-04-07 00:36:12', '2026-04-08 22:56:49'),
(160, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 5. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3e0fc83eb4020236413:719f9b81a93333da48ca7d1c968a4a41', 1, '2026-04-07 00:36:12', '2026-04-07 00:37:32'),
(161, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad L1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3e0fc83eb4020236413:4927e9c5ff22f5be500293e9a8c57bff', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(162, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3e0fc83eb4020236413:f8f19ba176c20e8252a3de5bc1e7564f', 1, '2026-04-07 00:36:12', '2026-04-07 11:00:07'),
(163, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3e0fc83eb4020236413:3f3395f66eb79ef4f06fb7c89d2bc5ac', 0, '2026-04-07 00:36:12', '2026-04-07 00:36:12'),
(164, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3e23185fab644518608:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(165, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3e23185fab644518608:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(166, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3e23185fab644518608:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(168, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3e23185fab644518608:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(169, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3e23185fab644518608:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(170, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3e23185fab644518608:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(171, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3e23185fab644518608:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(172, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3e23185fab644518608:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(173, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3e23185fab644518608:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(174, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3e23185fab644518608:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 00:41:21', '2026-04-08 22:56:49'),
(175, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3e23185fab644518608:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 00:41:21', '2026-04-07 00:41:42'),
(176, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3e23185fab644518608:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(177, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3e23185fab644518608:9f2ed8a4c967d213e77e64b3ecb0726e', 1, '2026-04-07 00:41:21', '2026-04-07 11:00:07');
INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `recipient_role`, `recipient_email`, `recipient_user_id`, `booking_id`, `schedule_id`, `pad_id`, `event_key`, `is_read`, `created_at`, `updated_at`) VALUES
(178, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3e23185fab644518608:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 00:41:21', '2026-04-07 00:41:21'),
(179, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3e236f0bd8800127424:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-07 00:41:26', '2026-04-07 00:41:26'),
(180, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3e236f0bd8800127424:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-07 00:41:26', '2026-04-07 00:41:26'),
(181, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3e236f0bd8800127424:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-07 00:41:26', '2026-04-07 00:41:26'),
(183, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3e236f0bd8800127424:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-07 00:41:26', '2026-04-07 00:41:26'),
(184, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3e236f0bd8800127424:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-07 00:41:26', '2026-04-07 00:41:26'),
(185, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3e236f0bd8800127424:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(186, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3e236f0bd8800127424:ff4235695e773708bb21bda44456a688', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(187, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3e236f0bd8800127424:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(188, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3e236f0bd8800127424:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(189, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3e236f0bd8800127424:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-07 00:41:27', '2026-04-08 22:56:49'),
(190, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3e236f0bd8800127424:9e3cf1b841869e14d3688635dfb93a54', 1, '2026-04-07 00:41:27', '2026-04-07 00:41:42'),
(191, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3e236f0bd8800127424:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(192, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3e236f0bd8800127424:2a9b2ceed1a53ffc05c6a145b705a8eb', 1, '2026-04-07 00:41:27', '2026-04-07 11:00:07'),
(193, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3e236f0bd8800127424:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-07 00:41:27', '2026-04-07 00:41:27'),
(194, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d3e23c26d2f311448070:9b008526cb4dabe55a697940dd79bdee', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(195, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d3e23c26d2f311448070:5a7318082b1188989fd1ad09344ac275', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(196, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d3e23c26d2f311448070:b147dc47b673dd250dedae0911cdb338', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(198, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d3e23c26d2f311448070:73f410da4da78d4d555aaf2b9854fa99', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(199, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d3e23c26d2f311448070:fc737cfb6e2c9588f7856e3c75f422ce', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(200, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad C2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d3e23c26d2f311448070:aa2607622712af47f1976145d231aebf', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(201, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d3e23c26d2f311448070:93d5153a3eb8200506eca71a44f3f818', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(202, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d3e23c26d2f311448070:ce997b3818b1a803a694bd3609a55354', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(203, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d3e23c26d2f311448070:044bd07d2ac9324ec8218d0bd6d13018', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(204, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 4. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d3e23c26d2f311448070:26048aaefad4bb5108822d85ee1dced4', 1, '2026-04-07 00:41:32', '2026-04-08 22:56:49'),
(205, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 5. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d3e23c26d2f311448070:719f9b81a93333da48ca7d1c968a4a41', 1, '2026-04-07 00:41:32', '2026-04-07 00:41:42'),
(206, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad L1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d3e23c26d2f311448070:4927e9c5ff22f5be500293e9a8c57bff', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(207, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d3e23c26d2f311448070:f8f19ba176c20e8252a3de5bc1e7564f', 1, '2026-04-07 00:41:32', '2026-04-07 11:00:07'),
(208, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d3e23c26d2f311448070:3f3395f66eb79ef4f06fb7c89d2bc5ac', 0, '2026-04-07 00:41:32', '2026-04-07 00:41:32'),
(209, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G2: 393404. Keep this PIN private, Ameril Sarip.', 'info', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'door-pin:23:20260407004623:393404', 1, '2026-04-07 00:46:23', '2026-04-07 11:00:07'),
(210, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(211, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(212, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(214, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(215, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(216, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(217, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(218, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(219, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(220, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 10:55:06', '2026-04-08 22:56:49'),
(221, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 10:55:06', '2026-04-07 10:58:53'),
(222, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(223, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:9f2ed8a4c967d213e77e64b3ecb0726e', 1, '2026-04-07 10:55:06', '2026-04-07 11:00:07'),
(224, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'A1', 'keypad-denied:69d4720a9eb03529336047:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 10:55:06', '2026-04-07 10:55:06'),
(225, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d476f76cbb5704416083:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(226, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d476f76cbb5704416083:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(227, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d476f76cbb5704416083:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(229, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d476f76cbb5704416083:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(230, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d476f76cbb5704416083:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(231, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d476f76cbb5704416083:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(232, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d476f76cbb5704416083:ff4235695e773708bb21bda44456a688', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(233, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d476f76cbb5704416083:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(234, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d476f76cbb5704416083:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(235, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d476f76cbb5704416083:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-07 11:16:07', '2026-04-08 22:56:49'),
(236, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d476f76cbb5704416083:9e3cf1b841869e14d3688635dfb93a54', 1, '2026-04-07 11:16:07', '2026-04-07 13:43:51'),
(237, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d476f76cbb5704416083:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(238, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d476f76cbb5704416083:2a9b2ceed1a53ffc05c6a145b705a8eb', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(239, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d476f76cbb5704416083:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-07 11:16:07', '2026-04-07 11:16:07'),
(240, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4770227588638499252:9b008526cb4dabe55a697940dd79bdee', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(241, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4770227588638499252:5a7318082b1188989fd1ad09344ac275', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(242, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4770227588638499252:b147dc47b673dd250dedae0911cdb338', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(244, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4770227588638499252:73f410da4da78d4d555aaf2b9854fa99', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(245, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4770227588638499252:fc737cfb6e2c9588f7856e3c75f422ce', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(246, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad C2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4770227588638499252:aa2607622712af47f1976145d231aebf', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(247, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4770227588638499252:93d5153a3eb8200506eca71a44f3f818', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(248, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4770227588638499252:ce997b3818b1a803a694bd3609a55354', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(249, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4770227588638499252:044bd07d2ac9324ec8218d0bd6d13018', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(250, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 4. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4770227588638499252:26048aaefad4bb5108822d85ee1dced4', 1, '2026-04-07 11:16:18', '2026-04-08 22:56:49'),
(251, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 5. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4770227588638499252:719f9b81a93333da48ca7d1c968a4a41', 1, '2026-04-07 11:16:18', '2026-04-07 11:16:24'),
(252, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad L1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4770227588638499252:4927e9c5ff22f5be500293e9a8c57bff', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(253, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4770227588638499252:f8f19ba176c20e8252a3de5bc1e7564f', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(254, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4770227588638499252:3f3395f66eb79ef4f06fb7c89d2bc5ac', 0, '2026-04-07 11:16:18', '2026-04-07 11:16:18'),
(255, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4ad489d295815995904:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(256, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4ad489d295815995904:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(257, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4ad489d295815995904:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(259, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4ad489d295815995904:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(260, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4ad489d295815995904:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(261, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4ad489d295815995904:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(262, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4ad489d295815995904:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(263, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4ad489d295815995904:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(264, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4ad489d295815995904:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(265, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4ad489d295815995904:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 15:07:52', '2026-04-08 22:56:49'),
(266, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4ad489d295815995904:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 15:07:52', '2026-04-07 15:11:37'),
(267, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4ad489d295815995904:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(268, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4ad489d295815995904:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(269, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4ad489d295815995904:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 15:07:52', '2026-04-07 15:07:52'),
(270, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4ad57f2cb6011304852:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-07 15:08:07', '2026-04-07 15:08:07'),
(271, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4ad57f2cb6011304852:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-07 15:08:07', '2026-04-07 15:08:07'),
(272, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4ad57f2cb6011304852:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(274, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4ad57f2cb6011304852:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(275, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4ad57f2cb6011304852:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(276, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4ad57f2cb6011304852:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(277, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4ad57f2cb6011304852:ff4235695e773708bb21bda44456a688', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(278, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4ad57f2cb6011304852:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(279, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4ad57f2cb6011304852:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(280, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4ad57f2cb6011304852:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-07 15:08:08', '2026-04-08 22:56:49'),
(281, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4ad57f2cb6011304852:9e3cf1b841869e14d3688635dfb93a54', 1, '2026-04-07 15:08:08', '2026-04-07 15:11:37'),
(282, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4ad57f2cb6011304852:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(283, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4ad57f2cb6011304852:2a9b2ceed1a53ffc05c6a145b705a8eb', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(284, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4ad57f2cb6011304852:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-07 15:08:08', '2026-04-07 15:08:08'),
(285, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4adcb7c098655277209:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(286, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4adcb7c098655277209:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(287, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4adcb7c098655277209:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(289, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4adcb7c098655277209:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(290, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4adcb7c098655277209:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(291, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4adcb7c098655277209:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(292, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4adcb7c098655277209:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(293, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4adcb7c098655277209:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(294, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4adcb7c098655277209:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(295, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4adcb7c098655277209:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 15:10:03', '2026-04-08 22:56:49'),
(296, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4adcb7c098655277209:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 15:10:03', '2026-04-07 15:10:14'),
(297, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4adcb7c098655277209:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(298, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4adcb7c098655277209:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(299, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4adcb7c098655277209:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 15:10:03', '2026-04-07 15:10:03'),
(300, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4ae1e2344f151194433:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(301, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4ae1e2344f151194433:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(302, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4ae1e2344f151194433:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(304, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4ae1e2344f151194433:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(305, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4ae1e2344f151194433:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(306, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4ae1e2344f151194433:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(307, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4ae1e2344f151194433:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(308, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4ae1e2344f151194433:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(309, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4ae1e2344f151194433:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(310, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4ae1e2344f151194433:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 15:11:26', '2026-04-08 22:56:49'),
(311, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4ae1e2344f151194433:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 15:11:26', '2026-04-07 15:11:32'),
(312, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4ae1e2344f151194433:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(313, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4ae1e2344f151194433:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(314, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4ae1e2344f151194433:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 15:11:26', '2026-04-07 15:11:26'),
(315, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d4afb0ed3d7003960019:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(316, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d4afb0ed3d7003960019:44b847def690d6e294c605f98caa4687', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(317, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d4afb0ed3d7003960019:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(319, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d4afb0ed3d7003960019:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(320, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d4afb0ed3d7003960019:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(321, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d4afb0ed3d7003960019:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(322, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d4afb0ed3d7003960019:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(323, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d4afb0ed3d7003960019:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(324, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d4afb0ed3d7003960019:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-07 15:18:08', '2026-04-07 15:18:08'),
(325, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d4afb0ed3d7003960019:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-07 15:18:08', '2026-04-08 22:56:49'),
(326, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d4afb0ed3d7003960019:c99320b1f7431440387386e2250cfe42', 1, '2026-04-07 15:18:09', '2026-04-08 00:04:49'),
(327, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d4afb0ed3d7003960019:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-07 15:18:09', '2026-04-07 15:18:09'),
(328, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d4afb0ed3d7003960019:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-07 15:18:09', '2026-04-07 15:18:09'),
(329, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d4afb0ed3d7003960019:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-07 15:18:09', '2026-04-07 15:18:09'),
(330, 'Assigned pad', 'Admin assigned Pad A6 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 6, NULL, NULL, 'A6', 'pad-assignment:6:pad:A6:69d4b53de8d635.66480098', 0, '2026-04-07 15:41:49', '2026-04-07 15:41:49'),
(331, 'Assigned pad', 'Admin assigned Pad A6 to your account. Click to view your pad details.', 'info', 'caretaker', NULL, 6, NULL, NULL, 'A6', 'pad-assignment:6:pad:A6:69d4b765317938.99231267', 0, '2026-04-07 15:51:01', '2026-04-07 15:51:01'),
(332, 'Booking submitted', 'Your booking for Pad A6 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'auron7@gmail.com', NULL, 25, NULL, 'A6', 'booking:25:submitted:tenant', 1, '2026-04-07 15:55:27', '2026-04-07 16:01:56'),
(333, 'New booking request', 'auron pader submitted a booking for Pad A6. Waiting for approval.', 'warning', 'admin', NULL, NULL, 25, NULL, 'A6', 'booking:25:submitted:admin', 1, '2026-04-07 15:55:27', '2026-04-07 16:23:10'),
(334, 'Pending booking in your pad', 'auron pader submitted a booking for Pad A6. Waiting for admin approval.', 'warning', 'caretaker', NULL, 6, 25, NULL, 'A6', 'booking:25:submitted:caretaker:6', 0, '2026-04-07 15:55:27', '2026-04-07 15:55:27'),
(335, 'Booking rejected', 'Your booking for Pad A6 was rejected by admin. Reason: Kulang og 9000', 'danger', 'tenant', 'auron7@gmail.com', 27, 25, NULL, 'A6', 'booking:25:decision:tenant:rejected', 1, '2026-04-07 16:01:37', '2026-04-07 16:01:46'),
(336, 'Booking rejected by admin', 'Admin rejected the booking of auron pader for Pad A6.', 'warning', 'caretaker', NULL, 6, 25, NULL, 'A6', 'booking:25:decision:caretaker:6:rejected', 0, '2026-04-07 16:01:37', '2026-04-07 16:01:37'),
(337, 'Booking submitted', 'Your booking for Pad A6 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'auron7@gmail.com', NULL, 26, NULL, 'A6', 'booking:26:submitted:tenant', 1, '2026-04-07 16:02:46', '2026-04-07 16:23:58'),
(338, 'New booking request', 'auron pader submitted a booking for Pad A6. Waiting for approval.', 'warning', 'admin', NULL, NULL, 26, NULL, 'A6', 'booking:26:submitted:admin', 1, '2026-04-07 16:02:46', '2026-04-07 16:23:10'),
(339, 'Pending booking in your pad', 'auron pader submitted a booking for Pad A6. Waiting for admin approval.', 'warning', 'caretaker', NULL, 6, 26, NULL, 'A6', 'booking:26:submitted:caretaker:6', 0, '2026-04-07 16:02:46', '2026-04-07 16:02:46');
INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `recipient_role`, `recipient_email`, `recipient_user_id`, `booking_id`, `schedule_id`, `pad_id`, `event_key`, `is_read`, `created_at`, `updated_at`) VALUES
(340, 'Booking approved', 'Your booking for Pad A6 has been approved by admin.', 'success', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'booking:26:decision:tenant:approved', 1, '2026-04-07 16:05:36', '2026-04-07 16:23:58'),
(341, 'Booking approved by admin', 'Admin approved the booking of auron pader for Pad A6.', 'success', 'caretaker', NULL, 6, 26, NULL, 'A6', 'booking:26:decision:caretaker:6:approved', 1, '2026-04-07 16:05:36', '2026-04-07 16:06:22'),
(342, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad A6: 699838. Keep this PIN private, auron pader.', 'info', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'door-pin:26:20260407161219:699838', 1, '2026-04-07 16:12:19', '2026-04-07 16:15:28'),
(343, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d52b28e31a1200660110:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(344, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d52b28e31a1200660110:44b847def690d6e294c605f98caa4687', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(345, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d52b28e31a1200660110:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(347, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d52b28e31a1200660110:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(348, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d52b28e31a1200660110:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(349, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d52b28e31a1200660110:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(350, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d52b28e31a1200660110:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(351, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d52b28e31a1200660110:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(352, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d52b28e31a1200660110:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(353, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d52b28e31a1200660110:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-08 00:04:56', '2026-04-08 22:56:49'),
(354, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d52b28e31a1200660110:c99320b1f7431440387386e2250cfe42', 1, '2026-04-08 00:04:56', '2026-04-08 00:51:20'),
(355, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d52b28e31a1200660110:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(356, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d52b28e31a1200660110:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(357, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d52b28e31a1200660110:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(358, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d52b28e31a1200660110:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-08 00:04:56', '2026-04-08 00:04:56'),
(359, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad G1: 284518. Keep this PIN private, Laira Tagarao.', 'info', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'door-pin:24:20260408003702:284518', 0, '2026-04-08 00:37:02', '2026-04-08 00:37:02'),
(360, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d5361bbc74e032818784:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(361, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d5361bbc74e032818784:44b847def690d6e294c605f98caa4687', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(362, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d5361bbc74e032818784:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(364, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d5361bbc74e032818784:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(365, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d5361bbc74e032818784:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(366, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d5361bbc74e032818784:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(367, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d5361bbc74e032818784:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(368, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d5361bbc74e032818784:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(369, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d5361bbc74e032818784:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(370, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d5361bbc74e032818784:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-08 00:51:39', '2026-04-08 22:56:49'),
(371, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d5361bbc74e032818784:c99320b1f7431440387386e2250cfe42', 1, '2026-04-08 00:51:39', '2026-04-09 00:28:24'),
(372, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d5361bbc74e032818784:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(373, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d5361bbc74e032818784:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(374, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d5361bbc74e032818784:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(375, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d5361bbc74e032818784:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-08 00:51:39', '2026-04-08 00:51:39'),
(376, 'Booking submitted', 'Your booking for Pad F7 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'ronald@gmail.com', NULL, 27, NULL, 'F7', 'booking:27:submitted:tenant', 1, '2026-04-08 02:35:44', '2026-07-14 05:04:03'),
(377, 'New booking request', 'Ronald Duck submitted a booking for Pad F7. Waiting for approval.', 'warning', 'admin', NULL, NULL, 27, NULL, 'F7', 'booking:27:submitted:admin', 1, '2026-04-08 02:35:44', '2026-04-08 13:50:56'),
(378, 'Pending booking in your pad', 'Ronald Duck submitted a booking for Pad F7. Waiting for admin approval.', 'warning', 'caretaker', NULL, 1, 27, NULL, 'F7', 'booking:27:submitted:caretaker:1', 0, '2026-04-08 02:35:44', '2026-04-08 02:35:44'),
(379, 'Booking approved', 'Your booking for Pad F7 has been approved by caretaker.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'booking:27:decision:tenant:approved:staff', 1, '2026-04-08 02:55:10', '2026-04-08 03:38:08'),
(380, 'Payment approved', 'Your payment for Pad F7 has been approved by caretaker. Amount recorded: ₱8,000.00. Method: Cash.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'manual-payment:27:approved:caretaker:20260408:cash', 1, '2026-04-08 02:55:10', '2026-07-14 05:04:03'),
(381, 'Cash remittance pending approval', 'Edmar Ubatay submitted cash remittance for Allan Medez (Pad 4) amounting to ₱5,500.00 covering 1 month. Reference: REMIT-CASH-20260408153001-7899. Date remitted: April 08, 2026. Please verify remittance and approve.', '', 'admin', NULL, NULL, 19, NULL, '4', 'cash-remittance:19:remit-cash-20260408153001-7899', 1, '2026-04-08 15:30:01', '2026-04-10 00:23:08'),
(382, 'Booking approved', 'Your booking for Pad 5 has been approved by admin.', 'success', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'booking:22:decision:tenant:approved', 1, '2026-04-08 23:41:49', '2026-04-08 23:43:26'),
(383, 'Booking approved by admin', 'Admin approved the booking of Soydelz Delz for Pad 5.', 'success', 'caretaker', NULL, 4, 22, NULL, '5', 'booking:22:decision:caretaker:4:approved', 1, '2026-04-08 23:41:49', '2026-04-13 11:50:35'),
(384, 'New payment request', 'Allan Medez submitted a PayMaya payment request for Pad 4 covering month 4 (total ₱5,500.00). Ref#: 727129. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 19, 81, '4', 'schedule-payment:ADV-20260409004912-8147:admin', 1, '2026-04-09 00:49:12', '2026-04-10 00:23:08'),
(385, 'Payment request submitted', 'Allan Medez submitted a PayMaya payment request for Pad 4 covering month 4 (total ₱5,500.00). Ref#: 727129. Awaiting verification.', 'warning', 'caretaker', NULL, 4, 19, 81, '4', 'schedule-payment:ADV-20260409004912-8147:caretaker:4', 1, '2026-04-09 00:49:12', '2026-04-13 14:14:41'),
(386, 'Payment submitted', 'Your payment request for month 4 was submitted successfully and is now pending verification.', 'info', 'tenant', 'allan@gmail.com', NULL, 19, 81, '4', 'schedule-payment:ADV-20260409004912-8147:tenant:932540d1c3a35c554b58930adff4111e', 1, '2026-04-09 00:49:12', '2026-04-10 00:42:28'),
(387, 'Payment approved', 'Your payment request for Pad 4 (August 2026) has been approved by admin.', 'success', 'tenant', 'allan@gmail.com', 22, 19, 81, '4', 'schedule-payment:19:approved:admin:b74c6b73d91379415412634fed0a026f658260a6', 1, '2026-04-09 00:49:36', '2026-04-10 00:42:28'),
(388, 'Payment approved', 'Your payment for Pad 4 has been approved by caretaker. Amount recorded: ₱5,500.00. Method: Cash.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'manual-payment:19:approved:caretaker:20260408:cash', 1, '2026-04-09 00:52:56', '2026-04-10 00:42:28'),
(389, 'Cash remittance received', 'Edmar Ubatay submitted cash remittance for Allan Medez (Pad 4) amounting to ₱5,500.00 covering 1 month. Reference: REMIT-CASH-20260409011148-6520. Date remitted: April 08, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 19, NULL, '4', 'cash-remittance:19:remit-cash-20260409011148-6520', 1, '2026-04-09 01:11:48', '2026-04-10 00:23:08'),
(390, 'Cash remittance received', 'Edmar Ubatay submitted cash remittance for Allan Medez (Pad 4) amounting to ₱5,500.00 covering 1 month. Reference: REMIT-CASH-20260409014926-1925. Date remitted: April 08, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 19, NULL, '4', 'cash-remittance:19:remit-cash-20260409014926-1925', 1, '2026-04-09 01:49:26', '2026-04-10 00:23:08'),
(391, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d7fb58b3f31969207573:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(392, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d7fb58b3f31969207573:44b847def690d6e294c605f98caa4687', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(393, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d7fb58b3f31969207573:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(394, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d7fb58b3f31969207573:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(395, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d7fb58b3f31969207573:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(396, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d7fb58b3f31969207573:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(397, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d7fb58b3f31969207573:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(398, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d7fb58b3f31969207573:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(399, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d7fb58b3f31969207573:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(400, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d7fb58b3f31969207573:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-10 03:17:44', '2026-04-13 11:35:42'),
(401, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d7fb58b3f31969207573:c99320b1f7431440387386e2250cfe42', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(402, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d7fb58b3f31969207573:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(403, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d7fb58b3f31969207573:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(404, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d7fb58b3f31969207573:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(405, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d7fb58b3f31969207573:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-10 03:17:44', '2026-04-10 03:17:44'),
(406, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d7fb58b3f31969207573:efd41d76d6267042e9dde593d783c6c6', 1, '2026-04-10 03:17:44', '2026-07-14 05:04:03'),
(407, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Ronald Duck (Pad F7) amounting to ₱16,000.00 covering 1 month. Reference: REMIT-CASH-20260410033835-6733. Date remitted: April 09, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'cash-remittance:27:remit-cash-20260410033835-6733', 0, '2026-04-10 03:38:35', '2026-04-10 03:38:35'),
(408, 'Payment approved', 'Your payment for Pad F7 has been approved by caretaker. Amount recorded: ₱8,000.00. Method: Cash.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'manual-payment:27:approved:caretaker:20260409:cash', 1, '2026-04-10 03:39:37', '2026-07-14 05:04:03'),
(409, 'Household Fingerprint Approval Needed', 'Admin requested to register a household fingerprint for Pad F7. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-request:27:1775763643', 1, '2026-04-10 03:40:43', '2026-04-10 03:41:11'),
(410, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad F7.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-grant:27:1775763671', 1, '2026-04-10 03:41:11', '2026-07-14 05:04:03'),
(411, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for Pad F7. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1775763671:staff', 0, '2026-04-10 03:41:11', '2026-04-10 03:41:11'),
(412, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for Pad F7. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1775763671:admin', 0, '2026-04-10 03:41:11', '2026-04-10 03:41:11'),
(413, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Ronald Duck (Pad F7) amounting to ₱8,000.00 covering 1 month. Reference: REMIT-CASH-20260410035805-4650. Date remitted: April 09, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'cash-remittance:27:remit-cash-20260410035805-4650', 0, '2026-04-10 03:58:05', '2026-04-10 03:58:05'),
(414, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Ronald Duck (Pad F7) amounting to ₱8,000.00 covering 1 month. Reference: REMIT-CASH-20260410040357-3106. Date remitted: April 09, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'cash-remittance:27:remit-cash-20260410040357-3106', 0, '2026-04-10 04:03:57', '2026-04-10 04:03:57'),
(415, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A1 was disabled because your rent is overdue by at least 3 days (due date Apr 06, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'overdue-access:11:disabled:20260410044348', 0, '2026-04-10 04:43:49', '2026-04-10 04:43:49'),
(416, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad F7: 907911. Keep this PIN private, Ronald Duck.', 'info', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'door-pin:27:20260410051425:907911', 1, '2026-04-10 05:14:25', '2026-04-10 05:15:43'),
(417, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d81710b76d7193190604:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(418, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d81710b76d7193190604:44b847def690d6e294c605f98caa4687', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(419, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d81710b76d7193190604:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(420, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d81710b76d7193190604:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(421, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d81710b76d7193190604:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(422, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d81710b76d7193190604:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(423, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d81710b76d7193190604:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(424, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d81710b76d7193190604:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(425, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d81710b76d7193190604:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(426, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d81710b76d7193190604:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-10 05:16:00', '2026-04-13 11:35:42'),
(427, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d81710b76d7193190604:c99320b1f7431440387386e2250cfe42', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(428, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d81710b76d7193190604:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(429, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d81710b76d7193190604:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(430, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d81710b76d7193190604:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(431, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d81710b76d7193190604:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-10 05:16:00', '2026-04-10 05:16:00'),
(432, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d81710b76d7193190604:efd41d76d6267042e9dde593d783c6c6', 1, '2026-04-10 05:16:00', '2026-04-10 13:55:16'),
(433, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad F7 was disabled because your rent is overdue by at least 3 days (due date Jul 15, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'overdue-access:27:disabled:20260718051800', 1, '2026-07-18 05:18:00', '2026-04-10 13:55:16'),
(434, 'New payment request', 'Ronald Duck submitted a GCash payment request for Pad F7 covering month 3 (total ₱8,000.00). Ref#: 27534. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 27, 126, 'F7', 'schedule-payment:ADV-20260718052215-8536:admin', 0, '2026-07-18 05:22:16', '2026-07-18 05:22:16'),
(435, 'Payment request submitted', 'Ronald Duck submitted a GCash payment request for Pad F7 covering month 3 (total ₱8,000.00). Ref#: 27534. Awaiting verification.', 'warning', 'caretaker', NULL, 1, 27, 126, 'F7', 'schedule-payment:ADV-20260718052215-8536:caretaker:1', 1, '2026-07-18 05:22:16', '2026-04-10 14:04:21'),
(436, 'Payment submitted', 'Your payment request for month 3 was submitted successfully and is now pending verification.', 'info', 'tenant', 'ronald@gmail.com', NULL, 27, 126, 'F7', 'schedule-payment:ADV-20260718052215-8536:tenant:cea52ced8e52c0c20b6ec6b213f27dd1', 1, '2026-07-18 05:22:16', '2026-04-10 13:50:40'),
(437, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad F7 is enabled again after payment confirmation.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'overdue-access:27:enabled:20260718051800', 1, '2026-04-18 05:22:38', '2026-04-10 13:55:16'),
(438, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad F7. Name to register: Stephen Plaze. Please Allow or Deny this request in your notifications.', 'warning', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-request:27:1775800197', 1, '2026-04-10 13:49:57', '2026-04-10 13:55:16'),
(439, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad F7. Name to register: Jebjeb. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-request:27:1775800576', 1, '2026-04-10 13:56:16', '2026-04-10 13:56:50'),
(440, 'Household Fingerprint Request Approved', 'You approved household fingerprint registration for \"Jebjeb\" on Pad F7.', 'info', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-grant-used:27:1775800610', 1, '2026-04-10 13:56:50', '2026-04-10 14:34:21'),
(441, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for \"Jebjeb\" on Pad F7. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1775800610:staff', 0, '2026-04-10 13:56:50', '2026-04-10 13:56:50'),
(442, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for \"Jebjeb\" on Pad F7. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1775800610:admin', 0, '2026-04-10 13:56:50', '2026-04-10 13:56:50'),
(443, 'Booking submitted', 'Your booking for Pad C1 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'poloy@gmail.com', NULL, 28, NULL, 'C1', 'booking:28:submitted:tenant', 1, '2026-04-10 14:04:04', '2026-04-10 14:29:58'),
(444, 'Cash booking pending your decision', 'Poloy Orao selected Pay in Cash for Pad C1. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 1, 28, NULL, 'C1', 'booking:28:submitted:caretaker:1', 0, '2026-04-10 14:04:04', '2026-04-10 14:04:04'),
(445, 'Booking approved', 'Your booking for Pad C1 has been approved by caretaker.', 'success', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'booking:28:decision:tenant:approved:staff', 1, '2026-04-10 14:05:27', '2026-04-10 14:29:58'),
(446, 'Payment approved', 'Your payment for Pad C1 has been approved by caretaker. Amount recorded: ₱1,200.00. Method: Cash.', 'success', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'manual-payment:28:approved:caretaker:20260410:cash', 1, '2026-04-10 14:05:27', '2026-04-10 14:29:58'),
(447, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Poloy Orao (Pad C1) amounting to ₱2,400.00 covering 1 month. Reference: REMIT-CASH-20260410140546-9887. Date remitted: April 10, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 28, NULL, 'C1', 'cash-remittance:28:remit-cash-20260410140546-9887', 0, '2026-04-10 14:05:46', '2026-04-10 14:05:46'),
(448, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad C1: 211868. Keep this PIN private, Poloy Orao.', 'info', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'door-pin:28:20260410140646:211868', 1, '2026-04-10 14:06:46', '2026-04-10 14:29:58'),
(449, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d893845a3b7002304410:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(450, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d893845a3b7002304410:44b847def690d6e294c605f98caa4687', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(451, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d893845a3b7002304410:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(452, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d893845a3b7002304410:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(453, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d893845a3b7002304410:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(454, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d893845a3b7002304410:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(455, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d893845a3b7002304410:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(456, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d893845a3b7002304410:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(457, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d893845a3b7002304410:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(458, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d893845a3b7002304410:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-10 14:07:00', '2026-04-13 11:35:42'),
(459, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d893845a3b7002304410:c99320b1f7431440387386e2250cfe42', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(460, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d893845a3b7002304410:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(461, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d893845a3b7002304410:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(462, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d893845a3b7002304410:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(463, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d893845a3b7002304410:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-10 14:07:00', '2026-04-10 14:07:00'),
(464, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d893845a3b7002304410:efd41d76d6267042e9dde593d783c6c6', 1, '2026-04-10 14:07:00', '2026-04-13 15:06:46'),
(465, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d893845a3b7002304410:d6e0a59f44442a626ce22f584bb0e029', 1, '2026-04-10 14:07:00', '2026-04-10 14:29:58'),
(466, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d893c338d99140666114:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(467, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d893c338d99140666114:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(468, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d893c338d99140666114:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(469, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d893c338d99140666114:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(470, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d893c338d99140666114:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(471, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d893c338d99140666114:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(472, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d893c338d99140666114:ff4235695e773708bb21bda44456a688', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(473, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d893c338d99140666114:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(474, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d893c338d99140666114:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(475, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d893c338d99140666114:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-10 14:08:03', '2026-04-13 11:35:42'),
(476, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d893c338d99140666114:9e3cf1b841869e14d3688635dfb93a54', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(477, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d893c338d99140666114:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(478, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d893c338d99140666114:2a9b2ceed1a53ffc05c6a145b705a8eb', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(479, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d893c338d99140666114:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(480, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A6. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d893c338d99140666114:ae4826188454ad5f15c259eb46798726', 0, '2026-04-10 14:08:03', '2026-04-10 14:08:03'),
(481, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad F7. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d893c338d99140666114:f83fe8946ca5286667906bedfe70dab6', 1, '2026-04-10 14:08:03', '2026-04-13 15:06:46'),
(482, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d893c338d99140666114:1282abf668338fc8cd645159ced76899', 1, '2026-04-10 14:08:03', '2026-04-10 14:29:58'),
(483, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d893d76d45d710596746:9b008526cb4dabe55a697940dd79bdee', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(484, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d893d76d45d710596746:5a7318082b1188989fd1ad09344ac275', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(485, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad B2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d893d76d45d710596746:b147dc47b673dd250dedae0911cdb338', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(486, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d893d76d45d710596746:73f410da4da78d4d555aaf2b9854fa99', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(487, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d893d76d45d710596746:fc737cfb6e2c9588f7856e3c75f422ce', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(488, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad C2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d893d76d45d710596746:aa2607622712af47f1976145d231aebf', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(489, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d893d76d45d710596746:93d5153a3eb8200506eca71a44f3f818', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(490, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad E1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d893d76d45d710596746:ce997b3818b1a803a694bd3609a55354', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(491, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad D1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d893d76d45d710596746:044bd07d2ac9324ec8218d0bd6d13018', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(492, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 4. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d893d76d45d710596746:26048aaefad4bb5108822d85ee1dced4', 1, '2026-04-10 14:08:23', '2026-04-13 11:35:42'),
(493, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad 5. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d893d76d45d710596746:719f9b81a93333da48ca7d1c968a4a41', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23');
INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `recipient_role`, `recipient_email`, `recipient_user_id`, `booking_id`, `schedule_id`, `pad_id`, `event_key`, `is_read`, `created_at`, `updated_at`) VALUES
(494, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad L1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d893d76d45d710596746:4927e9c5ff22f5be500293e9a8c57bff', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(495, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G2. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d893d76d45d710596746:f8f19ba176c20e8252a3de5bc1e7564f', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(496, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad G1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d893d76d45d710596746:3f3395f66eb79ef4f06fb7c89d2bc5ac', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(497, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad A6. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d893d76d45d710596746:49cf9c3cf1bd4009b8314d3f23d7932d', 0, '2026-04-10 14:08:23', '2026-04-10 14:08:23'),
(498, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad F7. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d893d76d45d710596746:e5d4cec08e51446f044ca7143a5db380', 1, '2026-04-10 14:08:23', '2026-04-13 15:06:46'),
(499, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #3 was detected on Pad C1. PIN input is now temporarily restricted for 3 minute(s).', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d893d76d45d710596746:33e5c041425913042661822e20fae12f', 1, '2026-04-10 14:08:23', '2026-04-10 14:12:14'),
(500, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d894dc5094e229694011:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(501, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d894dc5094e229694011:44b847def690d6e294c605f98caa4687', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(502, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d894dc5094e229694011:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(503, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d894dc5094e229694011:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(504, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d894dc5094e229694011:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(505, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d894dc5094e229694011:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(506, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d894dc5094e229694011:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(507, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d894dc5094e229694011:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(508, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d894dc5094e229694011:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(509, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d894dc5094e229694011:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-10 14:12:44', '2026-04-13 11:35:42'),
(510, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d894dc5094e229694011:c99320b1f7431440387386e2250cfe42', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(511, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d894dc5094e229694011:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(512, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d894dc5094e229694011:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(513, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d894dc5094e229694011:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(514, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d894dc5094e229694011:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-10 14:12:44', '2026-04-10 14:12:44'),
(515, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d894dc5094e229694011:efd41d76d6267042e9dde593d783c6c6', 1, '2026-04-10 14:12:44', '2026-04-13 15:06:46'),
(516, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d894dc5094e229694011:d6e0a59f44442a626ce22f584bb0e029', 1, '2026-04-10 14:12:44', '2026-04-10 14:29:58'),
(517, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d894f2a2caf291237625:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(518, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d894f2a2caf291237625:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(519, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d894f2a2caf291237625:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(520, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d894f2a2caf291237625:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(521, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d894f2a2caf291237625:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(522, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d894f2a2caf291237625:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(523, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d894f2a2caf291237625:ff4235695e773708bb21bda44456a688', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(524, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d894f2a2caf291237625:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(525, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d894f2a2caf291237625:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(526, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d894f2a2caf291237625:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-10 14:13:06', '2026-04-13 11:35:42'),
(527, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d894f2a2caf291237625:9e3cf1b841869e14d3688635dfb93a54', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(528, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d894f2a2caf291237625:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(529, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d894f2a2caf291237625:2a9b2ceed1a53ffc05c6a145b705a8eb', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(530, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d894f2a2caf291237625:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(531, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A6. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d894f2a2caf291237625:ae4826188454ad5f15c259eb46798726', 0, '2026-04-10 14:13:06', '2026-04-10 14:13:06'),
(532, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad F7. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d894f2a2caf291237625:f83fe8946ca5286667906bedfe70dab6', 1, '2026-04-10 14:13:06', '2026-04-13 15:06:46'),
(533, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d894f2a2caf291237625:1282abf668338fc8cd645159ced76899', 1, '2026-04-10 14:13:06', '2026-04-10 14:29:58'),
(534, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d8996fe76f1746326009:058cb63ff388350209c1dae00e40c7a5', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(535, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d8996fe76f1746326009:44b847def690d6e294c605f98caa4687', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(536, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d8996fe76f1746326009:7b10795052def460b82ebbe2dd376e00', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(537, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d8996fe76f1746326009:470ccdc54cf8f426b187f7262d7928a3', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(538, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d8996fe76f1746326009:0a6e2fa088888c2963844a9d81a44f23', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(539, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d8996fe76f1746326009:7a534f9fdf01aab2e0aa7e770f623bba', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(540, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d8996fe76f1746326009:4bd2fe31cbc2b28264fb60550a70d910', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(541, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad E1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d8996fe76f1746326009:5af8a59f8d6847a7857c6151181f71a7', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(542, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d8996fe76f1746326009:ba1688eb30830bf8a682b201c2e9e2f9', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(543, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d8996fe76f1746326009:2049efae0187b2467772c9c7a2c91e1d', 1, '2026-04-10 14:32:15', '2026-04-13 11:35:42'),
(544, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d8996fe76f1746326009:c99320b1f7431440387386e2250cfe42', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(545, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad L1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d8996fe76f1746326009:f0b3e6d921f88e9cc2d0cfe9aacd8588', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(546, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d8996fe76f1746326009:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(547, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d8996fe76f1746326009:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(548, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d8996fe76f1746326009:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(549, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d8996fe76f1746326009:efd41d76d6267042e9dde593d783c6c6', 1, '2026-04-10 14:32:15', '2026-04-13 15:06:46'),
(550, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d8996fe76f1746326009:d6e0a59f44442a626ce22f584bb0e029', 0, '2026-04-10 14:32:15', '2026-04-10 14:32:15'),
(551, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xyron.sandigan15@gmail.com', 3, 1, NULL, 'A2', 'keypad-denied:69d8997d45822546509934:abcbce585deff8a4c0ba61b1bb91184b', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(552, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'metch@gmail.com', 5, 3, NULL, 'B1', 'keypad-denied:69d8997d45822546509934:4f9cae325c385dc0c73ca22b4136cc31', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(553, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad B2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'kim@gmail.com', 8, 5, NULL, 'B2', 'keypad-denied:69d8997d45822546509934:d7c4a13a81b5376629aaaf4aa423edf8', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(554, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sam@gmail.com', 14, 11, NULL, 'A1', 'keypad-denied:69d8997d45822546509934:289ea3f6a1630bef09505d8ad47991a7', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(555, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'vincent@gmail.com', 15, 13, NULL, 'D2', 'keypad-denied:69d8997d45822546509934:c3f85c80ef0b0c36036b7285995168b7', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(556, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jd@gmail.com', 16, 14, NULL, 'C2', 'keypad-denied:69d8997d45822546509934:11ce7946b55d5f5fac78c8c31d308920', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(557, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'xykie@gmail.com', 17, 15, NULL, 'E2', 'keypad-denied:69d8997d45822546509934:ff4235695e773708bb21bda44456a688', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(558, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad E1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron18@gmail.com', 18, 16, NULL, 'E1', 'keypad-denied:69d8997d45822546509934:9b20981902d8ef3d594d16d72b5c8b96', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(559, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad D1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'edmar@gmail.com', 19, 17, NULL, 'D1', 'keypad-denied:69d8997d45822546509934:36e4fba0ef5f214c3cd16470e3d67cc8', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(560, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 4. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69d8997d45822546509934:a23c478ff8bb1c0091dfdfa31b6b7f05', 1, '2026-04-10 14:32:29', '2026-04-13 11:35:42'),
(561, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad 5. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69d8997d45822546509934:9e3cf1b841869e14d3688635dfb93a54', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(562, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad L1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'keypad-denied:69d8997d45822546509934:adf05f6739469ff665a3e93e44b4f330', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(563, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G2. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69d8997d45822546509934:2a9b2ceed1a53ffc05c6a145b705a8eb', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(564, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad G1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69d8997d45822546509934:c549c53ed784b87bb7297b277480e5cc', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(565, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad A6. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69d8997d45822546509934:ae4826188454ad5f15c259eb46798726', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(566, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad F7. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69d8997d45822546509934:f83fe8946ca5286667906bedfe70dab6', 1, '2026-04-10 14:32:29', '2026-04-13 15:06:46'),
(567, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #2 was detected on Pad C1. 1 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69d8997d45822546509934:1282abf668338fc8cd645159ced76899', 0, '2026-04-10 14:32:29', '2026-04-10 14:32:29'),
(568, 'Household Fingerprint Registered', 'Household member \"jebjeb\" is now registered for fingerprint access on Pad F7.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-registered:27:24:17758028617688', 1, '2026-04-10 14:34:21', '2026-04-13 15:06:46'),
(569, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad C1 was disabled because your rent is overdue by at least 3 days (due date May 17, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:disabled:20260718152254', 0, '2026-07-18 15:23:14', '2026-07-18 15:23:14'),
(570, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad C1 was disabled because your rent is overdue by at least 3 days (due date May 17, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:disabled:20260718152304', 0, '2026-07-18 15:23:15', '2026-07-18 15:23:15'),
(571, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad C1 was disabled because your rent is overdue by at least 3 days (due date May 17, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:disabled:20260718152259', 0, '2026-07-18 15:23:16', '2026-07-18 15:23:16'),
(572, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad C1 was disabled because your rent is overdue by at least 3 days (due date May 17, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:disabled:20260718152256', 0, '2026-07-18 15:23:16', '2026-07-18 15:23:16'),
(573, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad C1 was disabled because your rent is overdue by at least 3 days (due date May 17, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:disabled:20260718152309', 1, '2026-07-18 15:23:17', '2026-07-18 15:23:47'),
(574, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad C1 is enabled again after payment confirmation.', 'success', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'overdue-access:28:enabled:20260718152309', 0, '2026-04-07 15:24:18', '2026-04-07 15:24:18'),
(575, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261004113259', 1, '2026-10-04 11:33:00', '2026-04-13 11:35:42'),
(576, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 4 is enabled again because your rental period is active.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:enabled:20261004113259', 1, '2026-04-13 11:35:23', '2026-04-13 11:35:42'),
(577, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rent is overdue by at least 3 days (due date Nov 08, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'overdue-access:20:disabled:20261113114649', 0, '2026-11-13 11:47:01', '2026-11-13 11:47:01'),
(578, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rent is overdue by at least 3 days (due date Nov 08, 2026). Pay your overdue balance to automatically restore access.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'overdue-access:20:disabled:20261113114654', 0, '2026-11-13 11:47:01', '2026-11-13 11:47:01'),
(579, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again after payment confirmation.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'overdue-access:20:enabled:20261113114654', 0, '2026-04-13 11:48:59', '2026-04-13 11:48:59'),
(580, 'Booking submitted', 'Your booking for Pad A1 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'rusell@gmail.com', NULL, 29, NULL, 'A1', 'booking:29:submitted:tenant', 0, '2026-04-13 14:37:47', '2026-04-13 14:37:47'),
(581, 'Cash booking pending your decision', 'Rusell Westbrook selected Pay in Cash for Pad A1. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 2, 29, NULL, 'A1', 'booking:29:submitted:caretaker:2', 1, '2026-04-13 14:37:47', '2026-04-13 14:51:54'),
(582, 'Booking approved', 'Your booking for Pad A1 has been approved by caretaker.', 'success', 'tenant', 'rusell@gmail.com', 30, 29, NULL, 'A1', 'booking:29:decision:tenant:approved:staff', 0, '2026-04-13 15:03:43', '2026-04-13 15:03:43'),
(583, 'Payment approved', 'Your payment for Pad A1 has been approved by caretaker. Amount recorded: ₱4,590.00. Method: Cash.', 'success', 'tenant', 'rusell@gmail.com', 30, 29, NULL, 'A1', 'manual-payment:29:approved:caretaker:20260413:cash', 0, '2026-04-13 15:03:43', '2026-04-13 15:03:43'),
(584, 'Payment approved', 'Your payment request for Pad F7 (July 2026) has been approved by admin.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, 126, 'F7', 'schedule-payment:27:approved:admin:f3d03a35228acae667edd4800e3bc4c0af5320bc', 1, '2026-04-13 15:07:35', '2026-04-13 17:00:04'),
(585, 'Payment approved', 'Your payment for Pad L1 has been approved by caretaker. Amount recorded: ₱6,000.00. Method: Cash.', 'success', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'manual-payment:21:approved:caretaker:20260413:cash', 0, '2026-04-13 15:42:21', '2026-04-13 15:42:21'),
(586, 'Cash remittance received', 'Xyron Galenzoga submitted cash remittance for Justine  Suazo (Pad L1) amounting to ₱6,000.00 covering 1 month. Reference: REMIT-CASH-20260413154227-3757. Date remitted: April 13, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 21, NULL, 'L1', 'cash-remittance:21:remit-cash-20260413154227-3757', 0, '2026-04-13 15:42:27', '2026-04-13 15:42:27'),
(587, 'Contract Ended', 'Your contract for Pad L1 has been ended by staff. Reason: sadsa', 'warning', 'tenant', 'jaja@gmail.com', 24, 21, NULL, 'L1', 'booking:21:contract-ended:staff', 0, '2026-04-13 15:43:15', '2026-04-13 15:43:15'),
(588, 'Contract Ended', 'Your contract for Pad A1 has been ended by staff. Reason: DILI NA NIYA TIWASON', 'warning', 'tenant', 'rusell@gmail.com', 30, 29, NULL, 'A1', 'booking:29:contract-ended:staff', 0, '2026-04-13 15:51:15', '2026-04-13 15:51:15'),
(589, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261013162850', 1, '2026-10-13 16:29:20', '2026-10-13 16:50:30'),
(590, 'Security Deposit Returned', 'Your security deposit of P5,500.00 for Pad 4 has been marked as returned by admin.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'booking:19:deposit:return', 1, '2026-10-13 16:51:27', '2026-04-13 23:48:24'),
(591, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 4 is enabled again because your rental period is active.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:enabled:20261013162850', 0, '2026-04-13 16:56:09', '2026-04-13 16:56:09'),
(592, 'Household Fingerprint Approval Needed', 'Admin requested to register a household fingerprint for Pad F7. Please Allow or Deny this request in your notifications.', 'warning', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-request:27:1776070794', 1, '2026-04-13 16:59:54', '2026-04-13 17:00:04'),
(593, 'Household Fingerprint Approval Needed', 'Admin requested to register a household fingerprint for Pad F7. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-request:27:1776070863', 1, '2026-04-13 17:01:03', '2026-04-13 17:01:20'),
(594, 'Household Fingerprint Request Approved', 'You approved one household fingerprint registration for Pad F7.', 'success', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'household-fingerprint-grant:27:1776070880', 0, '2026-04-13 17:01:20', '2026-04-13 17:01:20'),
(595, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for Pad F7. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1776070880:staff', 0, '2026-04-13 17:01:20', '2026-04-13 17:01:20'),
(596, 'Household Fingerprint Approved', 'Ronald Duck approved household fingerprint registration for Pad F7. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 27, NULL, 'F7', 'household-fingerprint-decision:27:approved:1776070880:admin', 0, '2026-04-13 17:01:20', '2026-04-13 17:01:20'),
(597, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261014000337', 0, '2026-10-14 00:04:07', '2026-10-14 00:04:07'),
(598, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 4 is enabled again because your rental period is active.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:enabled:20261014000337', 0, '2026-05-14 00:10:33', '2026-05-14 00:10:33'),
(599, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261014002011', 0, '2026-10-14 00:20:41', '2026-10-14 00:20:41'),
(600, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 4 is enabled again because your rental period is active.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:enabled:20261014002011', 0, '2026-04-14 00:38:13', '2026-04-14 00:38:13'),
(601, 'Booking submitted', 'Your booking for Pad B1 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'lebron@gmail.com', NULL, 30, NULL, 'B1', 'booking:30:submitted:tenant', 1, '2026-04-14 00:48:25', '2026-04-14 09:46:39'),
(602, 'Cash booking pending your decision', 'Lebron James selected Pay on Arrival (Cash) for Pad B1. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 2, 30, NULL, 'B1', 'booking:30:submitted:caretaker:2:cash', 1, '2026-04-14 00:48:25', '2026-04-14 00:53:56'),
(603, 'Booking approved', 'Your booking for Pad B1 has been approved by caretaker.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'booking:30:decision:tenant:approved:staff', 1, '2026-04-14 00:56:56', '2026-04-14 09:46:39'),
(604, 'Payment approved', 'Your payment for Pad B1 has been approved by caretaker. Amount recorded: ₱4,200.00. Method: Cash.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'manual-payment:30:approved:caretaker:20260414:cash', 1, '2026-04-14 00:56:56', '2026-04-14 09:46:39'),
(605, 'Cash remittance received', 'Xyron Galenzoga submitted cash remittance for Lebron James (Pad B1) amounting to ₱8,400.00 covering 1 month. Reference: REMIT-CASH-20260414005733-1600. Date remitted: April 13, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 30, NULL, 'B1', 'cash-remittance:30:remit-cash-20260414005733-1600', 0, '2026-04-14 00:57:33', '2026-04-14 00:57:33'),
(606, 'Booking submitted', 'Your booking for Pad A2 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'lebron@gmail.com', NULL, 31, NULL, 'A2', 'booking:31:submitted:tenant', 1, '2026-04-14 01:56:06', '2026-04-14 09:46:39'),
(607, 'New booking request', 'Lebron James submitted a booking for Pad A2. Waiting for approval.', 'warning', 'admin', NULL, NULL, 31, NULL, 'A2', 'booking:31:submitted:admin', 0, '2026-04-14 01:56:06', '2026-04-14 01:56:06'),
(608, 'Pending booking in your pad', 'Lebron James submitted a booking for Pad A2. Waiting for admin approval.', 'warning', 'caretaker', NULL, 2, 31, NULL, 'A2', 'booking:31:submitted:caretaker:2:online', 0, '2026-04-14 01:56:06', '2026-04-14 01:56:06'),
(609, 'Booking approved', 'Your booking for Pad A2 has been approved by admin.', 'success', 'tenant', 'lebron@gmail.com', 31, 31, NULL, 'A2', 'booking:31:decision:tenant:approved', 1, '2026-04-14 01:57:23', '2026-04-14 09:46:39'),
(610, 'Booking approved by admin', 'Admin approved the booking of Lebron James for Pad A2.', 'success', 'caretaker', NULL, 2, 31, NULL, 'A2', 'booking:31:decision:caretaker:2:approved', 0, '2026-04-14 01:57:23', '2026-04-14 01:57:23'),
(611, 'Default door PIN sent', 'Admin sent your default door PIN for Pad B1: 485676. Keep this PIN private, Lebron James.', 'info', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'door-pin:30:20260414033450:485676', 1, '2026-04-14 03:34:50', '2026-04-14 09:46:39'),
(612, 'Cash remittance received', 'Xyron Galenzoga submitted cash remittance for Lebron James (Pad B1) amounting to ₱4,200.00 covering 1 month. Reference: REMIT-CASH-20260414095006-2029. Date remitted: April 14, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 30, NULL, 'B1', 'cash-remittance:30:remit-cash-20260414095006-2029', 0, '2026-04-14 09:50:06', '2026-04-14 09:50:06'),
(613, 'Pad rate updated', 'Admin updated Pad A2 monthly rate from ₱1,800.00 to ₱2,000.00.', 'info', 'caretaker', NULL, 2, NULL, NULL, 'A2', 'pad-rate-update:2:pad:A2:69ddca38b87181.81892171', 1, '2026-04-14 13:01:44', '2026-04-14 13:04:52'),
(614, 'Pad monthly rate update notice', 'Notice: Monthly rate for Pad A2 will be updated from ₱1,800.00 to ₱2,000.00 starting next month (May 2026). Your upcoming payment schedule has been adjusted.', 'info', 'tenant', 'lebron@gmail.com', 31, 31, NULL, 'A2', 'pad-rate-update:tenant:31:202605:5cc829afef81f29ea7a9680684c82e31', 1, '2026-04-14 13:10:36', '2026-04-14 13:10:39'),
(616, 'Pad rate updated', 'Admin updated Pad 5 monthly rate from ₱5,000.00 to ₱5,500.00.', 'info', 'caretaker', NULL, 4, NULL, NULL, '5', 'pad-rate-update:4:pad:5:69ddcf825f28b5.06231426', 0, '2026-04-14 13:24:18', '2026-04-14 13:24:18'),
(617, 'Pad monthly rate update notice', 'Notice: Monthly rate for Pad 5 will be updated from ₱5,000.00 to ₱5,500.00 starting next month (May 2026). Your upcoming payment schedule has been adjusted.', 'info', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'pad-rate-update:tenant:20:202605:a618ad76c8d2d2492883239760005710', 0, '2026-04-14 13:24:18', '2026-04-14 13:24:18'),
(618, 'Pad rate updated', 'Admin updated Pad A2 monthly rate from ₱2,000.00 to ₱2,499.00.', 'info', 'caretaker', NULL, 2, NULL, NULL, 'A2', 'pad-rate-update:2:pad:A2:69ddd006586705.39037051', 0, '2026-04-14 13:26:30', '2026-04-14 13:26:30'),
(619, 'Pad monthly rate update notice', 'Notice: Monthly rate for Pad A2 will be updated from ₱2,000.00 to ₱2,499.00 starting next month (May 2026). Your upcoming payment schedule has been adjusted.', 'info', 'tenant', 'lebron@gmail.com', 31, 31, NULL, 'A2', 'pad-rate-update:tenant:31:202605:ecfebc4633825843fec5493330d5863e', 1, '2026-04-14 13:26:40', '2026-04-14 13:26:43'),
(620, 'Pad rate updated', 'Admin updated Pad A6 monthly rate from ₱5,000.00 to ₱5,500.00.', 'info', 'caretaker', NULL, 6, NULL, NULL, 'A6', 'pad-rate-update:6:pad:A6:69ddd1a081c764.93099398', 0, '2026-04-14 13:33:20', '2026-04-14 13:33:20'),
(621, 'Pad monthly rate update notice', 'Notice: Monthly rate for Pad A6 will be updated from ₱5,000.00 to ₱5,500.00 starting next month (May 2026). Your upcoming payment schedule has been adjusted.', 'info', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'pad-rate-update:tenant:26:202605:a618ad76c8d2d2492883239760005710', 0, '2026-04-14 13:33:20', '2026-04-14 13:33:20'),
(622, 'Booking submitted', 'Your booking for Pad A10 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'kenn@gmail.com', NULL, 32, NULL, 'A10', 'booking:32:submitted:tenant', 0, '2026-04-14 13:39:30', '2026-04-14 13:39:30'),
(623, 'New booking request', 'Kenn mark Melecio submitted a cash booking for Pad A10. Assigned staff is notified and will approve or reject this request.', 'warning', 'admin', NULL, NULL, 32, NULL, 'A10', 'booking:32:submitted:admin:cash', 0, '2026-04-14 13:39:30', '2026-04-14 13:39:30'),
(624, 'Cash booking pending your decision', 'Kenn mark Melecio selected Pay on Arrival (Cash) for Pad A10. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 7, 32, NULL, 'A10', 'booking:32:submitted:caretaker:7:cash', 0, '2026-04-14 13:39:30', '2026-04-14 13:39:30'),
(625, 'Booking approved', 'Your booking for Pad A10 has been approved by caretaker.', 'success', 'tenant', 'kenn@gmail.com', 32, 32, NULL, 'A10', 'booking:32:decision:tenant:approved:staff', 0, '2026-04-14 13:46:32', '2026-04-14 13:46:32'),
(626, 'Payment approved', 'Your payment for Pad A10 has been approved by caretaker. Amount recorded: ₱2,500.00. Method: Cash.', 'success', 'tenant', 'kenn@gmail.com', 32, 32, NULL, 'A10', 'manual-payment:32:approved:caretaker:20260414:cash', 0, '2026-04-14 13:46:32', '2026-04-14 13:46:32'),
(627, 'Booking submitted', 'Your booking for Pad B2 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'kenn@gmail.com', NULL, 33, NULL, 'B2', 'booking:33:submitted:tenant', 0, '2026-04-14 13:50:41', '2026-04-14 13:50:41'),
(628, 'New booking request', 'Kenn mark Melecio submitted a cash booking for Pad B2. Assigned staff is notified and will approve or reject this request.', 'warning', 'admin', NULL, NULL, 33, NULL, 'B2', 'booking:33:submitted:admin:cash', 0, '2026-04-14 13:50:41', '2026-04-14 13:50:41'),
(629, 'Cash booking pending your decision', 'Kenn mark Melecio selected Pay on Arrival (Cash) for Pad B2. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 1, 33, NULL, 'B2', 'booking:33:submitted:caretaker:1:cash', 0, '2026-04-14 13:50:41', '2026-04-14 13:50:41'),
(630, 'Booking submitted', 'Your booking for Pad A10 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'kenn@gmail.com', NULL, 34, NULL, 'A10', 'booking:34:submitted:tenant', 0, '2026-04-14 14:04:22', '2026-04-14 14:04:22'),
(631, 'New booking request', 'Kenn mark Melecio submitted a cash booking for Pad A10. Assigned staff is notified and will approve or reject this request.', 'warning', 'admin', NULL, NULL, 34, NULL, 'A10', 'booking:34:submitted:admin:cash', 0, '2026-04-14 14:04:22', '2026-04-14 14:04:22'),
(632, 'Cash booking pending your decision', 'Kenn mark Melecio selected Pay on Arrival (Cash) for Pad A10. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 7, 34, NULL, 'A10', 'booking:34:submitted:caretaker:7:cash', 0, '2026-04-14 14:04:22', '2026-04-14 14:04:22'),
(633, 'Booking submitted', 'Your booking for Pad A10 was submitted and is waiting for assigned caretaker approval.', 'warning', 'tenant', 'kenn@gmail.com', NULL, 35, NULL, 'A10', 'booking:35:submitted:tenant', 0, '2026-04-14 14:24:55', '2026-04-14 14:24:55'),
(634, 'New booking request', 'Kenn mark Melecio submitted a cash booking for Pad A10. Assigned staff is notified and will approve or reject this request.', 'warning', 'admin', NULL, NULL, 35, NULL, 'A10', 'booking:35:submitted:admin:cash', 0, '2026-04-14 14:24:55', '2026-04-14 14:24:55'),
(635, 'Cash booking pending your decision', 'Kenn mark Melecio selected Pay on Arrival (Cash) for Pad A10. Please approve or reject this booking.', 'warning', 'caretaker', NULL, 7, 35, NULL, 'A10', 'booking:35:submitted:caretaker:7:cash', 0, '2026-04-14 14:24:55', '2026-04-14 14:24:55'),
(636, 'Booking approved', 'Your booking for Pad A10 has been approved by caretaker. No payment has been received yet. Please pay on your exact move-in date (Apr 21, 2026). If you do not arrive/pay on that date, your booking will be automatically rejected.', 'success', 'tenant', 'kenn@gmail.com', 32, 35, NULL, 'A10', 'booking:35:decision:tenant:approved:staff', 0, '2026-04-14 14:25:13', '2026-04-14 14:25:13'),
(637, 'Booking approved', 'Your booking for Pad A10 was automatically approved under Pay on Arrival. Please pay in cash on your move-in date (Apr 21, 2026). If no payment is recorded by that date, your booking will be automatically rejected.', 'success', 'tenant', 'kenn@gmail.com', NULL, 36, NULL, 'A10', 'booking:36:auto-approved:tenant:cash', 0, '2026-04-14 14:54:30', '2026-04-14 14:54:30'),
(638, 'Pay on Arrival booking auto-approved', 'Kenn mark Melecio submitted a Pay on Arrival booking for Pad A10 and it was automatically approved. Assigned staff will collect and record payment on move-in date.', 'warning', 'admin', NULL, NULL, 36, NULL, 'A10', 'booking:36:auto-approved:admin:cash', 0, '2026-04-14 14:54:30', '2026-04-14 14:54:30'),
(639, 'Pay on Arrival booking approved', 'Kenn mark Melecio selected Pay on Arrival for Pad A10. The booking was automatically approved. Collect cash payment on move-in date (Apr 21, 2026) and record it in Rentals.', 'info', 'caretaker', NULL, 7, 36, NULL, 'A10', 'booking:36:auto-approved:caretaker:7:auto-approved-cash', 0, '2026-04-14 14:54:30', '2026-04-14 14:54:30'),
(640, 'Booking rejected', 'Your booking for Pad A10 was rejected by caretaker. Reason: No-show on move-in date. Booking was automatically rejected.', 'warning', 'tenant', 'kenn@gmail.com', 32, 36, NULL, 'A10', 'booking:36:decision:tenant:rejected:staff', 1, '2026-04-22 15:21:39', '2026-04-22 15:22:15'),
(641, 'Booking approved', 'Your booking for Pad A10 was automatically approved under Pay on Arrival. Please pay in cash on your move-in date (Apr 21, 2026). If no payment is recorded by that date, your booking will be automatically rejected.', 'success', 'tenant', 'kenn@gmail.com', NULL, 37, NULL, 'A10', 'booking:37:auto-approved:tenant:cash', 0, '2026-04-14 15:24:31', '2026-04-14 15:24:31'),
(642, 'Pay on Arrival booking auto-approved', 'Kenn mark Melecio submitted a Pay on Arrival booking for Pad A10 and it was automatically approved. Assigned staff will collect and record payment on move-in date.', 'warning', 'admin', NULL, NULL, 37, NULL, 'A10', 'booking:37:auto-approved:admin:cash', 0, '2026-04-14 15:24:31', '2026-04-14 15:24:31'),
(643, 'Pay on Arrival booking approved', 'Kenn mark Melecio selected Pay on Arrival for Pad A10. The booking was automatically approved. Collect cash payment on move-in date (Apr 21, 2026) and record it in Rentals.', 'info', 'caretaker', NULL, 7, 37, NULL, 'A10', 'booking:37:auto-approved:caretaker:7:auto-approved-cash', 0, '2026-04-14 15:24:31', '2026-04-14 15:24:31'),
(644, 'Payment approved', 'Your payment for Pad A10 has been approved by caretaker. Amount recorded: ₱2,500.00. Method: Cash.', 'success', 'tenant', 'kenn@gmail.com', 32, 37, NULL, 'A10', 'manual-payment:37:approved:caretaker:20260414:cash', 1, '2026-04-14 15:24:59', '2026-04-14 15:32:47'),
(645, 'Booking approved', 'Your booking for Pad A10 was automatically approved under Pay on Arrival. Please pay in cash on your move-in date (Apr 21, 2026). If no payment is recorded by that date, your booking will be automatically rejected.', 'success', 'tenant', 'kenn@gmail.com', NULL, 38, NULL, 'A10', 'booking:38:auto-approved:tenant:cash', 0, '2026-04-14 15:34:41', '2026-04-14 15:34:41'),
(646, 'Pay on Arrival booking auto-approved', 'Kenn mark Melecio submitted a Pay on Arrival booking for Pad A10 and it was automatically approved. Assigned staff will collect and record payment on move-in date.', 'warning', 'admin', NULL, NULL, 38, NULL, 'A10', 'booking:38:auto-approved:admin:cash', 0, '2026-04-14 15:34:41', '2026-04-14 15:34:41'),
(647, 'Pay on Arrival booking approved', 'Kenn mark Melecio selected Pay on Arrival for Pad A10. The booking was automatically approved. Collect cash payment on move-in date (Apr 21, 2026) and record it in Rentals.', 'info', 'caretaker', NULL, 7, 38, NULL, 'A10', 'booking:38:auto-approved:caretaker:7:auto-approved-cash', 0, '2026-04-14 15:34:41', '2026-04-14 15:34:41'),
(648, 'Booking approved', 'Your booking for Pad A10 was automatically approved under Pay on Arrival. Please pay in cash on your move-in date (Apr 21, 2026). If no payment is recorded by that date, your booking will be automatically rejected.', 'success', 'tenant', 'kenn@gmail.com', NULL, 39, NULL, 'A10', 'booking:39:auto-approved:tenant:cash', 0, '2026-04-14 16:08:46', '2026-04-14 16:08:46');
INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `recipient_role`, `recipient_email`, `recipient_user_id`, `booking_id`, `schedule_id`, `pad_id`, `event_key`, `is_read`, `created_at`, `updated_at`) VALUES
(649, 'Pay on Arrival booking auto-approved', 'Kenn mark Melecio submitted a Pay on Arrival booking for Pad A10 and it was automatically approved. Assigned staff will collect and record payment on move-in date.', 'warning', 'admin', NULL, NULL, 39, NULL, 'A10', 'booking:39:auto-approved:admin:cash', 0, '2026-04-14 16:08:46', '2026-04-14 16:08:46'),
(650, 'Pay on Arrival booking approved', 'Kenn mark Melecio selected Pay on Arrival for Pad A10. The booking was automatically approved. Collect cash payment on move-in date (Apr 21, 2026) and record it in Rentals.', 'info', 'caretaker', NULL, 7, 39, NULL, 'A10', 'booking:39:auto-approved:caretaker:7:auto-approved-cash', 0, '2026-04-14 16:08:46', '2026-04-14 16:08:46'),
(651, 'Booking Automatically Rejected', 'Your Pay on Arrival booking for Pad A10 was automatically rejected because no payment was recorded on your move-in date (Apr 21, 2026).', 'warning', 'tenant', 'kenn@gmail.com', 32, 39, NULL, 'A10', 'booking:39:auto-no-show-rejected:tenant:20260421', 1, '2026-04-22 16:09:28', '2026-04-22 16:09:42'),
(652, 'Payment approved', 'Your payment for Pad 5 has been approved by caretaker. Amount recorded: ₱5,500.00. Method: Cash.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'manual-payment:20:approved:caretaker:20261114:cash', 0, '2026-11-14 16:14:55', '2026-11-14 16:14:55'),
(653, 'Cash remittance received', 'Edmar Ubatay submitted cash remittance for Soydelz Delz (Pad 5) amounting to ₱27,500.00 covering 5 months. Reference: REMIT-CASH-20261114161503-5140. Date remitted: November 14, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 20, NULL, '5', 'cash-remittance:20:remit-cash-20261114161503-5140', 0, '2026-11-14 16:15:03', '2026-11-14 16:15:03'),
(654, 'Cash remittance received', 'Edmar Ubatay submitted cash remittance for Soydelz Delz (Pad 5) amounting to ₱5,500.00 covering 1 month. Reference: REMIT-CASH-20261114161526-4510. Date remitted: November 14, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 20, NULL, '5', 'cash-remittance:20:remit-cash-20261114161526-4510', 0, '2026-11-14 16:15:26', '2026-11-14 16:15:26'),
(655, 'Booking submitted', 'Your booking for Pad A10 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'reid@gmail.com', NULL, 40, NULL, 'A10', 'booking:40:submitted:tenant', 1, '2026-04-14 16:48:19', '2026-04-15 09:16:11'),
(656, 'New booking request', 'James Reid submitted a booking for Pad A10. Waiting for approval.', 'warning', 'admin', NULL, NULL, 40, NULL, 'A10', 'booking:40:submitted:admin', 0, '2026-04-14 16:48:19', '2026-04-14 16:48:19'),
(657, 'Pending booking in your pad', 'James Reid submitted a booking for Pad A10. Waiting for admin approval.', 'warning', 'caretaker', NULL, 7, 40, NULL, 'A10', 'booking:40:submitted:caretaker:7:online', 0, '2026-04-14 16:48:19', '2026-04-14 16:48:19'),
(658, 'Booking approved', 'Your booking for Pad A10 has been approved by admin.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'booking:40:decision:tenant:approved', 1, '2026-04-14 16:49:01', '2026-04-15 09:16:11'),
(659, 'Booking approved by admin', 'Admin approved the booking of James Reid for Pad A10.', 'success', 'caretaker', NULL, 7, 40, NULL, 'A10', 'booking:40:decision:caretaker:7:approved', 0, '2026-04-14 16:49:01', '2026-04-14 16:49:01'),
(660, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415004837', 0, '2027-04-15 00:48:49', '2027-04-15 00:48:49'),
(661, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415004842', 0, '2027-04-15 00:48:49', '2027-04-15 00:48:49'),
(662, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415004849', 0, '2027-04-15 00:48:49', '2027-04-15 00:48:49'),
(663, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:enabled:20270415004842', 0, '2026-04-15 00:51:14', '2026-04-15 00:51:14'),
(664, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:enabled:20270415004849', 0, '2026-04-15 00:51:14', '2026-04-15 00:51:14'),
(665, 'New payment request', 'James Reid submitted a PayMaya payment request for Pad A10 covering months 1-6 (total ₱15,000.00). Ref#: 76248913. Please verify the receipt.', 'warning', 'admin', NULL, NULL, 40, 213, 'A10', 'schedule-payment:ADV-20260415005829-9115:admin', 0, '2026-04-15 00:58:29', '2026-04-15 00:58:29'),
(666, 'Payment request submitted', 'James Reid submitted a PayMaya payment request for Pad A10 covering months 1-6 (total ₱15,000.00). Ref#: 76248913. Awaiting verification.', 'warning', 'caretaker', NULL, 7, 40, 213, 'A10', 'schedule-payment:ADV-20260415005829-9115:caretaker:7', 0, '2026-04-15 00:58:29', '2026-04-15 00:58:29'),
(667, 'Payment submitted', 'Your payment request for months 1-6 was submitted successfully and is now pending verification.', 'info', 'tenant', 'reid@gmail.com', NULL, 40, 213, 'A10', 'schedule-payment:ADV-20260415005829-9115:tenant:36f6ae0e92e70ec5d3956c479b22407f', 1, '2026-04-15 00:58:29', '2026-04-15 09:16:11'),
(668, 'Advance payment approved', 'Your payment request for Pad A10 covering May 2026 to October 2026 has been approved by admin.', 'success', 'tenant', 'reid@gmail.com', 33, 40, 218, 'A10', 'schedule-payment:40:approved:admin:7d3a559a501e6254add39bc70ec8312ec5875467', 1, '2026-04-15 00:58:46', '2026-04-15 09:16:11'),
(669, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261115005938', 1, '2026-11-15 00:59:49', '2026-04-15 09:16:11'),
(670, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261115005943', 1, '2026-11-15 00:59:49', '2026-04-15 09:16:11'),
(672, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261115005943', 1, '2026-04-15 02:59:01', '2026-04-15 09:16:11'),
(673, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261022091821', 0, '2026-10-22 09:18:22', '2026-10-22 09:18:22'),
(674, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261022091821', 0, '2026-04-15 09:23:55', '2026-04-15 09:23:55'),
(675, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261024101637', 0, '2026-10-24 10:16:51', '2026-10-24 10:16:51'),
(676, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261024101642', 0, '2026-10-24 10:16:51', '2026-10-24 10:16:51'),
(677, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261024101642', 0, '2026-04-15 10:23:16', '2026-04-15 10:23:16'),
(678, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261023102457', 0, '2026-10-23 10:24:58', '2026-10-23 10:24:58'),
(679, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261023104023', 0, '2026-10-23 10:40:39', '2026-10-23 10:40:39'),
(680, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261023104018', 0, '2026-10-23 10:40:39', '2026-10-23 10:40:39'),
(681, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261023104028', 0, '2026-10-23 10:40:39', '2026-10-23 10:40:39'),
(682, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 4 was disabled because your rental period ended on Oct 03, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:disabled:20261023104033', 0, '2026-10-23 10:40:41', '2026-10-23 10:40:41'),
(683, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261023102457', 0, '2026-04-15 10:52:30', '2026-04-15 10:52:30'),
(684, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261115105605', 0, '2026-11-15 10:56:09', '2026-11-15 10:56:09'),
(685, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415105856', 0, '2027-04-15 10:59:10', '2027-04-15 10:59:10'),
(686, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415105901', 0, '2027-04-15 10:59:11', '2027-04-15 10:59:11'),
(687, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415105910', 0, '2026-04-15 10:59:08', '2026-04-15 10:59:08'),
(688, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415105911', 0, '2026-04-15 10:59:09', '2026-04-15 10:59:09'),
(689, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261115105605', 0, '2026-04-15 11:06:10', '2026-04-15 11:06:10'),
(690, 'Security Deposit Returned', 'Your security deposit of P2,500.00 for Pad A10 has been marked as returned by admin.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'booking:40:deposit:return', 0, '2026-11-15 11:20:01', '2026-11-15 11:20:01'),
(691, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:enabled:20270415105901', 0, '2026-04-15 11:24:37', '2026-04-15 11:24:37'),
(692, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:enabled:20270415105911', 0, '2026-04-15 11:24:37', '2026-04-15 11:24:37'),
(693, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415112534', 0, '2027-04-15 11:25:43', '2027-04-15 11:25:43'),
(694, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415112528', 0, '2027-04-15 11:25:43', '2027-04-15 11:25:43'),
(696, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415112543', 0, '2027-04-15 11:25:46', '2027-04-15 11:25:46'),
(697, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20261115115152', 0, '2026-11-15 11:52:10', '2026-11-15 11:52:10'),
(698, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:enabled:20270415112543', 0, '2026-04-15 11:55:04', '2026-04-15 11:55:04'),
(699, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:enabled:20270415112534', 0, '2026-11-15 12:11:35', '2026-11-15 12:11:35'),
(700, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415121259', 0, '2027-04-15 12:13:13', '2027-04-15 12:13:13'),
(701, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415121304', 0, '2027-04-15 12:13:14', '2027-04-15 12:13:14'),
(702, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415121253', 0, '2027-04-15 12:13:15', '2027-04-15 12:13:15'),
(703, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:disabled:20270415121248', 0, '2027-04-15 12:13:15', '2027-04-15 12:13:15'),
(704, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415121313', 0, '2027-04-15 12:13:17', '2027-04-15 12:13:17'),
(705, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415121314', 0, '2027-04-15 12:13:17', '2027-04-15 12:13:17'),
(706, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad 5 was disabled because your rental period ended on Apr 08, 2027. Contact management if your contract has been renewed.', 'warning', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:disabled:20270415121315', 0, '2027-04-15 12:13:18', '2027-04-15 12:13:18'),
(707, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad A10 is enabled again because your rental period is active.', 'success', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:enabled:20261115115152', 0, '2026-04-15 12:57:20', '2026-04-15 12:57:20'),
(708, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20270415132815', 0, '2027-04-15 13:28:25', '2027-04-15 13:28:25'),
(709, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad A10 was disabled because your rental period ended on Oct 21, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'contract-access:40:disabled:20270415132810', 0, '2027-04-15 13:28:28', '2027-04-15 13:28:28'),
(710, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad F7 was disabled because your rental period ended on Oct 15, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'contract-access:27:disabled:20270415132913', 0, '2027-04-15 13:29:23', '2027-04-15 13:29:23'),
(711, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad F7 was disabled because your rental period ended on Oct 15, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'contract-access:27:disabled:20270415132908', 0, '2027-04-15 13:29:26', '2027-04-15 13:29:26'),
(712, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad A10: 453868. Keep this PIN private, James Reid.', 'info', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'door-pin:40:20260415133434:453868', 0, '2026-04-15 13:34:34', '2026-04-15 13:34:34'),
(713, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'contract-access:20:enabled:20270415121248', 0, '2026-04-15 13:42:08', '2026-04-15 13:42:08'),
(714, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 5 is enabled again because your rental period is active.', 'success', 'tenant', 'soydelz@gmail.com', 23, 22, NULL, '5', 'contract-access:22:enabled:20270415121315', 0, '2026-04-15 13:42:08', '2026-04-15 13:42:08'),
(715, 'Booking submitted', 'Your booking for Pad D1 was submitted and is waiting for admin approval.', 'warning', 'tenant', 'pader15@gmail.com', NULL, 41, NULL, 'D1', 'booking:41:submitted:tenant', 0, '2026-04-15 13:45:01', '2026-04-15 13:45:01'),
(716, 'New booking request', 'Auron Paderr submitted a booking for Pad D1. Waiting for approval.', 'warning', 'admin', NULL, NULL, 41, NULL, 'D1', 'booking:41:submitted:admin', 0, '2026-04-15 13:45:01', '2026-04-15 13:45:01'),
(717, 'Pending booking in your pad', 'Auron Paderr submitted a booking for Pad D1. Waiting for admin approval.', 'warning', 'caretaker', NULL, 1, 41, NULL, 'D1', 'booking:41:submitted:caretaker:1:online', 0, '2026-04-15 13:45:01', '2026-04-15 13:45:01'),
(718, 'Booking approved', 'Your booking for Pad D1 has been approved by admin.', 'success', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'booking:41:decision:tenant:approved', 0, '2026-04-15 13:45:23', '2026-04-15 13:45:23'),
(719, 'Booking approved by admin', 'Admin approved the booking of Auron Paderr for Pad D1.', 'success', 'caretaker', NULL, 1, 41, NULL, 'D1', 'booking:41:decision:caretaker:1:approved', 0, '2026-04-15 13:45:23', '2026-04-15 13:45:23'),
(720, 'Payment approved', 'Your payment for Pad D1 has been approved by caretaker. Amount recorded: ₱3,800.00. Method: Cash.', 'success', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'manual-payment:41:approved:caretaker:20260415:cash', 0, '2026-04-15 13:47:08', '2026-04-15 13:47:08'),
(721, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Auron Paderr (Pad D1) amounting to ₱19,000.00 covering 5 months. Reference: REMIT-CASH-20260415134713-1061. Date remitted: April 15, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 41, NULL, 'D1', 'cash-remittance:41:remit-cash-20260415134713-1061', 0, '2026-04-15 13:47:13', '2026-04-15 13:47:13'),
(722, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad D1: 305966. Keep this PIN private, Auron Paderr.', 'info', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'door-pin:41:20260415134723:305966', 0, '2026-04-15 13:47:23', '2026-04-15 13:47:23'),
(723, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 4. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'keypad-denied:69df267b46810096754349:2049efae0187b2467772c9c7a2c91e1d', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(724, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad 5. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'soydelz@gmail.com', 23, 20, NULL, '5', 'keypad-denied:69df267b46810096754349:c99320b1f7431440387386e2250cfe42', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(725, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G2. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'sarip@gmail.com', 25, 23, NULL, 'G2', 'keypad-denied:69df267b46810096754349:9f2ed8a4c967d213e77e64b3ecb0726e', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(726, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad G1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'laira@gmail.com', 26, 24, NULL, 'G1', 'keypad-denied:69df267b46810096754349:0396b2b2f5ba2743c1adc27e0760d9de', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(727, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A6. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'auron7@gmail.com', 27, 26, NULL, 'A6', 'keypad-denied:69df267b46810096754349:38d303fc12bfbbd966913a5654bb3e03', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(728, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad F7. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'ronald@gmail.com', 28, 27, NULL, 'F7', 'keypad-denied:69df267b46810096754349:efd41d76d6267042e9dde593d783c6c6', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(729, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad C1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'poloy@gmail.com', 29, 28, NULL, 'C1', 'keypad-denied:69df267b46810096754349:d6e0a59f44442a626ce22f584bb0e029', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(730, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad B1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'keypad-denied:69df267b46810096754349:e33237059233b5cabc4f2c8e23c6fe59', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(731, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad A10. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'reid@gmail.com', 33, 40, NULL, 'A10', 'keypad-denied:69df267b46810096754349:88e77629a8091587281a95b0c60275be', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(732, 'Keypad PIN Access Denied', 'A keypad PIN access denied attempt #1 was detected on Pad D1. 2 attempt(s) remaining before temporary restriction.', 'danger', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'keypad-denied:69df267b46810096754349:e85e3e1f1ebca4962db0977d00fe5ae2', 0, '2026-04-15 13:47:39', '2026-04-15 13:47:39'),
(733, 'Cash remittance received', 'Jun Alexes Orao submitted cash remittance for Auron Paderr (Pad D1) amounting to ₱3,800.00 covering 1 month. Reference: REMIT-CASH-20260415135011-8143. Date remitted: April 15, 2026. This remittance was auto-posted as paid in Admin view.', 'success', 'admin', NULL, NULL, 41, NULL, 'D1', 'cash-remittance:41:remit-cash-20260415135011-8143', 0, '2026-04-15 13:50:11', '2026-04-15 13:50:11'),
(734, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261115135101', 0, '2026-11-15 13:51:10', '2026-11-15 13:51:10'),
(735, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261115135106', 0, '2026-11-15 13:51:14', '2026-11-15 13:51:14'),
(736, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad D1 is enabled again because your rental period is active.', 'success', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:enabled:20261115135106', 0, '2026-04-15 13:53:48', '2026-04-15 13:53:48'),
(737, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261215135651', 0, '2026-12-15 13:57:09', '2026-12-15 13:57:09'),
(738, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261215135656', 0, '2026-12-15 13:57:14', '2026-12-15 13:57:14'),
(739, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261215135706', 0, '2026-12-15 13:57:18', '2026-12-15 13:57:18'),
(740, 'Fingerprint and PIN Access Disabled', 'Door fingerprint and PIN access for Pad D1 was disabled because your rental period ended on Oct 22, 2026. Contact management if your contract has been renewed.', 'warning', 'tenant', 'pader15@gmail.com', 34, 41, NULL, 'D1', 'contract-access:41:disabled:20261215135701', 0, '2026-12-15 13:57:19', '2026-12-15 13:57:19'),
(741, 'Fingerprint and PIN Access Restored', 'Door fingerprint and PIN access for Pad 4 is enabled again because your rental period is active.', 'success', 'tenant', 'allan@gmail.com', 22, 19, NULL, '4', 'contract-access:19:enabled:20261023104033', 0, '2026-04-30 13:28:03', '2026-04-30 13:28:03'),
(742, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad B1. Name to register: Kesey. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-request:30:1777527764', 1, '2026-04-30 13:42:44', '2026-04-30 13:43:12'),
(743, 'Household Fingerprint Request Approved', 'You approved household fingerprint registration for \"Kesey\" on Pad B1.', 'info', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-grant-used:30:1777527792', 1, '2026-04-30 13:43:12', '2026-04-30 13:43:51'),
(744, 'Household Fingerprint Approved', 'Lebron James approved household fingerprint registration for \"Kesey\" on Pad B1. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 30, NULL, 'B1', 'household-fingerprint-decision:30:approved:1777527792:staff', 0, '2026-04-30 13:43:12', '2026-04-30 13:43:12'),
(745, 'Household Fingerprint Approved', 'Lebron James approved household fingerprint registration for \"Kesey\" on Pad B1. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 30, NULL, 'B1', 'household-fingerprint-decision:30:approved:1777527792:admin', 0, '2026-04-30 13:43:12', '2026-04-30 13:43:12'),
(746, 'Household Fingerprint Registered', 'Household member \"kesey\" is now registered for fingerprint access on Pad B1.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-registered:30:32:17775278310662', 0, '2026-04-30 13:43:51', '2026-04-30 13:43:51'),
(747, 'Default door PIN sent', 'Caretaker sent your default door PIN for Pad B1: 462206. Keep this PIN private, Lebron James.', 'info', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'door-pin:30:20260430144357:462206', 0, '2026-04-30 14:43:57', '2026-04-30 14:43:57'),
(748, 'Household Fingerprint Approval Needed', 'Staff requested to register a household fingerprint for Pad B1. Name to register: Plaza. Please Allow or Deny this request in your notifications.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-request:30:1777531485', 1, '2026-04-30 14:44:45', '2026-04-30 14:44:55'),
(749, 'Household Fingerprint Request Approved', 'You approved household fingerprint registration for \"Plaza\" on Pad B1.', 'info', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-grant-used:30:1777531495', 1, '2026-04-30 14:44:55', '2026-04-30 14:45:17'),
(750, 'Household Fingerprint Approved', 'Lebron James approved household fingerprint registration for \"Plaza\" on Pad B1. You can now proceed with registration.', 'success', 'staff', NULL, NULL, 30, NULL, 'B1', 'household-fingerprint-decision:30:approved:1777531495:staff', 0, '2026-04-30 14:44:55', '2026-04-30 14:44:55'),
(751, 'Household Fingerprint Approved', 'Lebron James approved household fingerprint registration for \"Plaza\" on Pad B1. You can now proceed with registration.', 'success', 'admin', NULL, NULL, 30, NULL, 'B1', 'household-fingerprint-decision:30:approved:1777531495:admin', 0, '2026-04-30 14:44:55', '2026-04-30 14:44:55'),
(752, 'Household Fingerprint Registered', 'Household member \"Plaza\" is now registered for fingerprint access on Pad B1.', 'success', 'tenant', 'lebron@gmail.com', 31, 30, NULL, 'B1', 'household-fingerprint-registered:30:33:1777531517345', 0, '2026-04-30 14:45:17', '2026-04-30 14:45:17');

-- --------------------------------------------------------

--
-- Table structure for table `pads`
--

CREATE TABLE `pads` (
  `id` int(11) UNSIGNED NOT NULL,
  `pad_code` varchar(10) NOT NULL COMMENT 'Unique pad identifier (A1, A2, B1, etc.)',
  `pad_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `monthly_rent` decimal(10,2) NOT NULL COMMENT 'Monthly rent amount in pesos',
  `capacity` varchar(50) NOT NULL COMMENT 'Good for X people',
  `pad_size` varchar(50) DEFAULT NULL COMMENT 'Size of the pad in square meters',
  `bathroom_size` varchar(50) DEFAULT NULL COMMENT 'Size of the bathroom in square meters',
  `bedroom_count` int(11) DEFAULT 1 COMMENT 'Number of bedrooms',
  `pad_image` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'available' COMMENT 'Current pad status: available, occupied, maintenance',
  `caretaker_id` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `location` varchar(255) DEFAULT 'Vista Living Residences' COMMENT 'Physical location/address',
  `floor_number` int(11) DEFAULT NULL COMMENT 'Floor number in the building',
  `suitable_for` varchar(100) DEFAULT NULL COMMENT 'Target occupants',
  `furnishing` varchar(50) DEFAULT 'Semi-Furnished' COMMENT 'Furnishing type',
  `has_balcony` tinyint(1) DEFAULT 0 COMMENT '1 = Has balcony, 0 = No balcony',
  `has_kitchen` tinyint(1) DEFAULT 1 COMMENT '1 = Has kitchen, 0 = No kitchen',
  `amenities` text DEFAULT NULL COMMENT 'Additional amenities',
  `image_url` text DEFAULT NULL COMMENT 'URL or path to pad image'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pads`
--

INSERT INTO `pads` (`id`, `pad_code`, `pad_name`, `description`, `monthly_rent`, `capacity`, `pad_size`, `bathroom_size`, `bedroom_count`, `pad_image`, `status`, `caretaker_id`, `created_at`, `updated_at`, `location`, `floor_number`, `suitable_for`, `furnishing`, `has_balcony`, `has_kitchen`, `amenities`, `image_url`) VALUES
(1, 'A1', 'F1', 'Relaxing and Cozy with a Balcony ', 4590.00, '2', '15', '7', 1, '1772730069_979b0a80de94f369bfaa.jpg', 'available', 2, '2026-02-10 19:36:26', '2026-04-13 15:51:15', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(2, 'A2', 'A2 - Cozy Retreat', 'Cozy 25 sqm studio pad with 4 sqm bathroom and full kitchen. Semi-furnished offering a peaceful retreat with easy access to city amenities. Located on the 3rd floor.', 2499.00, 'Single, 1-2 Persons', '25', '4', 0, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop', 'available', 2, '2026-02-10 19:36:26', '2026-04-14 13:26:30', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(3, 'B1', 'B1 - Family Haven', 'Spacious 60 sqm pad ideal for larger families up to 6 persons. Features 3 bedrooms, 10 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 8th floor.', 4200.00, 'Family, 5-6 Persons', '60', '10', 3, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop', 'available', 2, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(4, 'B2', 'B2 - Creative Hub', 'Live in the creative hub. This 40 sqm pad with 1 bedroom and 7 sqm bathroom is surrounded by galleries, cafes, and unique boutiques. Includes full kitchen and balcony. Located on the 6th floor.', 2200.00, 'Couple, 2-3 Persons', '40', '7', 1, 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop', 'available', 1, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(5, 'C1', 'C1 - Urban Studio', 'Efficient and stylish 20 sqm studio pad with 3 sqm bathroom, ideal for students or singles looking for a vibrant urban lifestyle. Basic furnishing. Located on the 2nd floor.', 1200.00, 'Single, 1 Person', '20', '3', 0, 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop', 'available', 1, '2026-02-10 19:36:26', '2026-04-10 13:32:48', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(6, 'C2', 'C2 - Scenic View', 'Wake up to beautiful views every morning. This spacious 55 sqm pad with 2 bedrooms and 9 sqm bathroom offers a serene environment with modern amenities. Includes full kitchen and balcony. Located on the 10th floor.', 4500.00, 'Family, 3-4 Persons', '55', '9', 2, 'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=800&h=600&fit=crop', 'available', 1, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(7, 'D1', 'D1 - Smart Pad', 'Spacious 40 sqm pad ideal for larger families up to 5 persons. Features 2 bedrooms, an 8 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 9th floor.', 3800.00, 'Family, 4-5 Persons', '40', '8', 2, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop', 'available', 1, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(8, 'D2', 'D2 - Suburban Suite', 'Enjoy the best of both worlds with 50 sqm of space. Features 2 bedrooms, 8 sqm bathroom, full kitchen and balcony. Fully furnished. Great for families seeking more space. Located on the 7th floor.', 2800.00, 'Family, 4 Persons', '50', '8', 2, 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800&h=600&fit=crop', 'available', 3, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(9, 'E1', 'E1 - Executive Loft', 'A sophisticated 45 sqm pad for executives with 1 bedroom and 7 sqm bathroom, located just steps away from the city\'s main financial center. Includes full kitchen and balcony. Premium 11th floor location.', 3200.00, 'Professional, 3 Persons', '45', '7', 1, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&h=600&fit=crop', 'available', 3, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(10, 'E2', 'E2 - Trendy Pad', 'A trendy 38 sqm pad with 1 bedroom and 6 sqm bathroom in a rapidly developing neighborhood, known for its cool bars, restaurants, and nightlife. Includes full kitchen and balcony. Located on the 4th floor.', 2600.00, 'Couple, 2-3 Persons', '38', '6', 1, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop', 'available', 3, '2026-02-10 19:36:26', '2026-04-13 14:12:01', 'Vista Living Residences', NULL, NULL, 'Semi-Furnished', 0, 1, NULL, NULL),
(24, '4', 'F1', 'Relaxing and Cozy with a Balcony ', 5500.00, '2', '15', '7', 1, '1773817857_2c73b0cd32fa0d5c2417.png', 'occupied', 4, '2026-03-18 15:10:57', '2026-03-26 14:52:29', 'Vista Living Residences', 0, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(25, '5', 'B5', 'SADSD', 5500.00, '3', '21', '3', 2, '1775036639_44651d589d47716d747f.jpg', 'occupied', 4, '2026-04-01 17:43:59', '2026-04-14 13:24:18', 'Vista Living Residences', 0, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(26, 'L1', 'L1', 'SADSA', 6000.00, '2', '23', '21', 2, '1775400435_8bbc283f3c561b86a244.jpg', 'available', 2, '2026-04-05 22:47:15', '2026-04-13 15:43:15', 'Vista Living Residences', 0, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(27, 'G1', 'G1 - Duo', 'Couples ', 6000.00, '2', '2', '6', 2, NULL, 'available', 5, '2026-04-06 11:55:32', '2026-04-06 12:00:01', 'Vista Living Residences', 2, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(28, 'G2', 'G2 - sd', 'sdas', 7000.00, '3', '20', '6', 2, '1775447973_ec32f8cf78ecfe2647eb.png', 'available', 5, '2026-04-06 11:59:33', '2026-04-06 12:00:03', 'Vista Living Residences', 2, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(29, 'A6', 'A6 - asdsa', 'hjsadkhas', 5500.00, '3', '5', '2', 2, '1775547638_fc3f7093c64e7f2192c5.png', 'available', 6, '2026-04-07 15:40:38', '2026-04-14 13:33:20', 'Vista Living Residences', 3, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(30, 'F7', 'King Kong', 'Okay lang magutom basta wag mabagsak', 8000.00, '3', '9', '2', 3, '1775551903_3cbafd89d46e8ff928bd.png', 'available', 1, '2026-04-07 16:51:43', '2026-04-08 00:39:48', 'Vista Living Residences', 7, NULL, 'Semi-Furnished', 0, 0, NULL, NULL),
(31, 'A10', 'A10', 'ayhasdlhauisdhjkxcb', 2500.00, '4', '6', '33', 4, '1776144966_dfeb3154697ebf6b4d49.jpg', 'available', 7, '2026-04-14 13:36:06', '2026-04-22 15:21:39', 'Vista Living Residences', 2, NULL, 'Semi-Furnished', 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pad_price_history`
--

CREATE TABLE `pad_price_history` (
  `id` int(11) NOT NULL,
  `pad_id` int(11) UNSIGNED NOT NULL,
  `pad_code` varchar(50) DEFAULT NULL,
  `old_price` decimal(10,2) NOT NULL,
  `new_price` decimal(10,2) NOT NULL,
  `changed_by_user_id` int(11) DEFAULT NULL,
  `changed_by_name` varchar(150) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pad_price_history`
--

INSERT INTO `pad_price_history` (`id`, `pad_id`, `pad_code`, `old_price`, `new_price`, `changed_by_user_id`, `changed_by_name`, `created_at`) VALUES
(1, 24, '4', 4590.00, 5000.00, 1, 'Admin User', '2026-03-20 23:26:30'),
(2, 24, '4', 5000.00, 5500.00, 1, 'Admin User', '2026-03-26 14:52:29'),
(3, 29, 'A6', 1000.00, 5000.00, 1, 'Admin User', '2026-04-07 15:51:59'),
(4, 30, 'F7', 7000.00, 8000.00, 1, 'Admin User', '2026-04-08 00:39:48'),
(5, 2, 'A2', 1800.00, 2000.00, 1, 'Admin User', '2026-04-14 13:01:44'),
(6, 25, '5', 5000.00, 5500.00, 1, 'Admin User', '2026-04-14 13:24:18'),
(7, 2, 'A2', 2000.00, 2499.00, 1, 'Admin User', '2026-04-14 13:26:30'),
(8, 29, 'A6', 5000.00, 5500.00, 1, 'Admin User', '2026-04-14 13:33:20');

-- --------------------------------------------------------

--
-- Table structure for table `rental_schedules`
--

CREATE TABLE `rental_schedules` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_id` int(11) UNSIGNED NOT NULL,
  `tenant_name` varchar(100) NOT NULL,
  `tenant_email` varchar(100) NOT NULL,
  `pad_id` varchar(10) NOT NULL,
  `month_number` int(11) NOT NULL COMMENT 'Month number (1, 2, 3...)',
  `due_date` date NOT NULL COMMENT 'Monthly payment due date',
  `amount` decimal(10,2) NOT NULL COMMENT 'Monthly rent amount',
  `status` enum('pending','paid','overdue','pending_verification','cancelled') NOT NULL DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `payment_receipt` varchar(255) DEFAULT NULL COMMENT 'Payment receipt filename',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_schedules`
--

INSERT INTO `rental_schedules` (`id`, `booking_id`, `tenant_name`, `tenant_email`, `pad_id`, `month_number`, `due_date`, `amount`, `status`, `payment_date`, `payment_method`, `payment_reference`, `payment_receipt`, `notes`, `created_at`, `updated_at`) VALUES
(77, 19, 'Allan Medez', 'allan@gmail.com', '4', 0, '2026-04-03', 11000.00, 'paid', '2026-03-27', 'gcash', '124112fa', 'writable/uploads/receipts/1774552020_42c0bd5addebebe04e26.jpg', 'Marked paid from booking approval (upfront move-in payment).', '2026-03-27 14:21:30', '2026-03-27 14:21:30'),
(78, 19, 'Allan Medez', 'allan@gmail.com', '4', 1, '2026-05-03', 5500.00, 'paid', '2026-03-28', 'paymaya', '3852352', '1774712938_78_1774712938_0ed327135c2989badd29.png', 'Payment approved by staff on 2026-03-28 23:49:38', '2026-03-27 14:21:30', '2026-03-28 23:49:38'),
(79, 19, 'Allan Medez', 'allan@gmail.com', '4', 2, '2026-06-03', 5500.00, 'paid', '2026-04-01', 'cash', 'REMIT-CASH-20260408153001-7899', NULL, 'Manual cash payment recorded by staff on 2026-04-01 16:56:55. Batch: CASH-20260401165655-4365. sadsad Submitted for admin remittance verification by Edmar Ubatay on 2026-04-08 15:30:01. ALLAN IS PAYING CASH', '2026-03-27 14:21:30', '2026-04-08 15:30:01'),
(80, 19, 'Allan Medez', 'allan@gmail.com', '4', 3, '2026-07-03', 5500.00, 'paid', '2026-04-03', 'cash', 'REMIT-CASH-20260403173010-7707', NULL, 'Cash received by caretaker/staff on 2026-04-03 17:30:10. Batch: REMIT-CASH-20260403173010-7707. Submitted for admin remittance verification by Edmar Ubatay. zxcxzcxzsad', '2026-03-27 14:21:30', '2026-04-08 23:03:23'),
(81, 19, 'Allan Medez', 'allan@gmail.com', '4', 4, '2026-08-03', 5500.00, 'paid', '2026-04-09', 'paymaya', '727129', '1775666952_81_1775666952_be8ec67a1ffebe6aa54f.png', 'Payment approved by admin on 2026-04-09 00:49:36', '2026-03-27 14:21:30', '2026-04-09 00:49:36'),
(82, 19, 'Allan Medez', 'allan@gmail.com', '4', 5, '2026-09-03', 5500.00, 'paid', '2026-04-08', 'cash', 'REMIT-CASH-20260409011148-6520', NULL, 'Cash received by caretaker/staff on 2026-04-09 01:11:20. Batch: CASH-RECV-20260409011120-8271. Marked as paid by Edmar Ubatay. Submitted for admin remittance verification by Edmar Ubatay on 2026-04-09 01:11:48.', '2026-03-27 14:21:30', '2026-04-09 01:11:48'),
(83, 19, 'Allan Medez', 'allan@gmail.com', '4', 6, '2026-10-03', 5500.00, 'paid', '2026-04-08', 'cash', 'REMIT-CASH-20260409014926-1925', NULL, 'Cash received by caretaker/staff on 2026-04-09 01:48:02. Batch: CASH-RECV-20260409014802-4720. Marked as paid by Edmar Ubatay. Submitted for admin remittance verification by Edmar Ubatay on 2026-04-09 01:49:26.', '2026-03-27 14:21:30', '2026-04-09 01:49:26'),
(85, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 0, '2026-04-08', 10000.00, 'paid', '2026-04-01', 'gcash', '1454665', 'writable/uploads/receipts/1775037057_e2c4f42b49e095ea6d47.jpg', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-01 17:51:24', '2026-04-01 17:51:24'),
(86, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 1, '2026-05-08', 5000.00, 'paid', '2026-04-03', 'gcash', '3432344', '1775206409_86_1775206409_b2a5b1794794c9290c9f.png', 'Payment approved by admin on 2026-04-06 01:39:01', '2026-04-01 17:51:24', '2026-04-06 01:39:01'),
(87, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 2, '2026-06-08', 5000.00, 'paid', '2026-04-06', 'paymaya', '3441232', '1775410792_87_1775410792_b9af78817ae149a4f6f6.png', 'Payment approved by admin on 2026-04-06 01:40:04', '2026-04-01 17:51:24', '2026-04-06 01:40:04'),
(88, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 3, '2026-07-08', 5000.00, 'paid', '2026-04-06', 'paymaya', '3441232', '1775410792_87_1775410792_b9af78817ae149a4f6f6.png', 'Payment approved by admin on 2026-04-06 01:40:04', '2026-04-01 17:51:24', '2026-04-06 01:40:04'),
(89, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 4, '2026-08-08', 5000.00, 'paid', '2026-04-06', 'paymaya', '362841', '1775411295_89_1775411295_12cca10afabbd32b110c.jpg', 'Payment approved by admin on 2026-04-06 01:51:45', '2026-04-01 17:51:24', '2026-04-06 01:51:45'),
(90, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 5, '2026-09-08', 5000.00, 'paid', '2026-04-06', 'gcash', '27542', '1775414942_90_1775414942_279c0602877dab51ba7c.png', 'Payment approved by admin on 2026-04-06 02:49:22', '2026-04-01 17:51:24', '2026-04-06 02:49:22'),
(91, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 6, '2026-10-08', 5000.00, 'paid', '2026-04-06', 'gcash', '27542', '1775414942_90_1775414942_279c0602877dab51ba7c.png', 'Payment approved by admin on 2026-04-06 02:49:22', '2026-04-01 17:51:24', '2026-04-06 02:49:22'),
(94, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 0, '2026-04-12', 12000.00, 'paid', '2026-04-05', 'gcash', '221234123412', 'writable/uploads/receipts/1775400618_492f40f6ce195ba6ea31.png', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-05 22:50:36', '2026-04-05 22:50:36'),
(95, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 1, '2026-05-12', 6000.00, 'paid', '2026-04-13', 'cash', 'REMIT-CASH-20260413154227-3757', NULL, 'Cash received by caretaker/staff on 2026-04-13 15:42:21. Batch: CASH-RECV-20260413154221-8504. Marked as paid by Xyron Galenzoga. Submitted for admin remittance verification by Xyron Galenzoga on 2026-04-13 15:42:27.', '2026-04-05 22:50:36', '2026-04-13 15:42:27'),
(96, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 2, '2026-06-12', 6000.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:36', '2026-04-13 15:42:55'),
(97, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 3, '2026-07-12', 6000.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:36', '2026-04-13 15:42:55'),
(98, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 4, '2026-08-12', 6000.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:36', '2026-04-13 15:42:55'),
(99, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 5, '2026-09-12', 6000.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:36', '2026-04-13 15:42:55'),
(100, 21, 'Justine  Suazo', 'jaja@gmail.com', 'L1', 6, '2026-10-12', 6000.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:42:55. Reason: sadsa', '2026-04-05 22:50:36', '2026-04-13 15:42:55'),
(101, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 0, '2026-04-13', 14000.00, 'paid', '2026-04-06', 'gcash', '2638126', 'writable/uploads/receipts/1775448293_9612e6c980c0f8c0eff1.png', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(102, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 1, '2026-05-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(103, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 2, '2026-06-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(104, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 3, '2026-07-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(105, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 4, '2026-08-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(106, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 5, '2026-09-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(107, 23, 'Ameril Sarip', 'sarip@gmail.com', 'G2', 6, '2026-10-13', 7000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 12:05:48', '2026-04-06 12:05:48'),
(108, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 0, '2026-04-13', 12000.00, 'paid', '2026-04-06', 'paymaya', '281723', 'writable/uploads/receipts/1775459494_9c09c237033006bf09c0.png', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(109, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 1, '2026-05-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(110, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 2, '2026-06-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(111, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 3, '2026-07-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(112, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 4, '2026-08-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(113, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 5, '2026-09-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(114, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 6, '2026-10-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(115, 24, 'Laira Tagarao', 'laira@gmail.com', 'G1', 7, '2026-11-13', 6000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-06 15:11:58', '2026-04-06 15:11:58'),
(116, 26, 'auron pader', 'auron7@gmail.com', 'A6', 0, '2026-04-14', 10000.00, 'paid', '2026-04-07', 'gcash', '278593', 'writable/uploads/receipts/1775548966_48aa4ae48422c65b2615.png', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-07 16:05:36', '2026-04-07 16:05:36'),
(117, 26, 'auron pader', 'auron7@gmail.com', 'A6', 1, '2026-05-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(118, 26, 'auron pader', 'auron7@gmail.com', 'A6', 2, '2026-06-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(119, 26, 'auron pader', 'auron7@gmail.com', 'A6', 3, '2026-07-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(120, 26, 'auron pader', 'auron7@gmail.com', 'A6', 4, '2026-08-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(121, 26, 'auron pader', 'auron7@gmail.com', 'A6', 5, '2026-09-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(122, 26, 'auron pader', 'auron7@gmail.com', 'A6', 6, '2026-10-14', 5500.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-07 16:05:36', '2026-04-14 13:33:20'),
(123, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 0, '2026-04-15', 16000.00, 'paid', '2026-04-08', 'cash', 'REMIT-CASH-20260410033835-6733', NULL, 'Marked paid from caretaker cash booking approval. Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-10 03:38:35.', '2026-04-08 02:55:10', '2026-04-10 03:38:35'),
(124, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 1, '2026-05-15', 8000.00, 'paid', '2026-04-09', 'cash', 'REMIT-CASH-20260410035805-4650', NULL, 'Cash received by caretaker/staff on 2026-04-10 03:39:37. Batch: CASH-RECV-20260410033937-4824. Marked as paid by Jun Alexes Orao. sadasdas Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-10 03:58:05.', '2026-04-08 02:55:10', '2026-04-10 03:58:05'),
(125, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 2, '2026-06-15', 8000.00, 'paid', '2026-04-09', 'cash', 'REMIT-CASH-20260410040357-3106', NULL, 'Cash received by caretaker/staff on 2026-04-10 03:58:33. Batch: CASH-RECV-20260410035833-2164. Marked as paid by Jun Alexes Orao. Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-10 04:03:57.', '2026-04-08 02:55:10', '2026-04-10 04:03:57'),
(126, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 3, '2026-07-15', 8000.00, 'paid', '2026-07-18', 'gcash', '27534', '1784323335_126_1784323335_51c04cdf40df2dd18a41.jpg', 'Payment approved by admin on 2026-04-13 15:07:35', '2026-04-08 02:55:10', '2026-04-13 15:07:35'),
(127, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 4, '2026-08-15', 8000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-08 02:55:10', '2026-04-08 02:55:10'),
(128, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 5, '2026-09-15', 8000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-08 02:55:10', '2026-04-08 02:55:10'),
(129, 27, 'Ronald Duck', 'ronald@gmail.com', 'F7', 6, '2026-10-15', 8000.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-08 02:55:10', '2026-04-08 02:55:10'),
(130, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 7, '2026-11-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161503-5140', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:14:55. Batch: CASH-RECV-20261114161455-5204. Marked as paid by Edmar Ubatay. a Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:03.', '2026-04-08 23:41:49', '2026-11-14 16:15:03'),
(131, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 8, '2026-12-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161503-5140', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:14:55. Batch: CASH-RECV-20261114161455-5204. Marked as paid by Edmar Ubatay. a Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:03.', '2026-04-08 23:41:49', '2026-11-14 16:15:03'),
(132, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 9, '2027-01-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161503-5140', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:14:55. Batch: CASH-RECV-20261114161455-5204. Marked as paid by Edmar Ubatay. a Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:03.', '2026-04-08 23:41:49', '2026-11-14 16:15:03'),
(133, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 10, '2027-02-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161503-5140', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:14:55. Batch: CASH-RECV-20261114161455-5204. Marked as paid by Edmar Ubatay. a Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:03.', '2026-04-08 23:41:49', '2026-11-14 16:15:03'),
(134, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 11, '2027-03-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161503-5140', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:14:55. Batch: CASH-RECV-20261114161455-5204. Marked as paid by Edmar Ubatay. a Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:03.', '2026-04-08 23:41:49', '2026-11-14 16:15:03'),
(135, 20, 'Soydelz Delz', 'soydelz@gmail.com', '5', 12, '2027-04-08', 5500.00, 'paid', '2026-11-14', 'cash', 'REMIT-CASH-20261114161526-4510', NULL, 'Cash received by caretaker/staff on 2026-11-14 16:15:23. Batch: CASH-RECV-20261114161523-6072. Marked as paid by Edmar Ubatay. Submitted for admin remittance verification by Edmar Ubatay on 2026-11-14 16:15:26.', '2026-04-08 23:41:49', '2026-11-14 16:15:26'),
(142, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 0, '2026-04-17', 2400.00, 'paid', '2026-04-10', 'cash', 'REMIT-CASH-20260410140546-9887', NULL, 'Marked paid from caretaker cash booking approval. Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-10 14:05:46.', '2026-04-10 14:05:27', '2026-04-10 14:05:46'),
(143, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 1, '2026-05-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(144, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 2, '2026-06-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(145, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 3, '2026-07-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(146, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 4, '2026-08-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(147, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 5, '2026-09-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(148, 28, 'Poloy Orao', 'poloy@gmail.com', 'C1', 6, '2026-10-17', 1200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-10 14:05:27', '2026-04-10 14:05:27'),
(149, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 0, '2026-04-20', 9180.00, 'paid', '2026-04-13', 'cash', 'CASH-BOOKING-29', NULL, 'Marked paid from caretaker cash booking approval.', '2026-04-13 15:03:43', '2026-04-13 15:03:43'),
(150, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 1, '2026-05-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(151, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 2, '2026-06-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(152, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 3, '2026-07-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(153, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 4, '2026-08-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(154, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 5, '2026-09-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(155, 29, 'Rusell Westbrook', 'rusell@gmail.com', 'A1', 6, '2026-10-20', 4590.00, 'cancelled', NULL, NULL, NULL, NULL, '[EARLY_CONTRACT_END] Contract ended early by Xyron Galenzoga on 2026-04-13 15:51:15. Reason: DILI NA NIYA TIWASON', '2026-04-13 15:03:43', '2026-04-13 15:51:15'),
(156, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 0, '2026-04-21', 8400.00, 'paid', '2026-04-14', 'cash', 'REMIT-CASH-20260414005733-1600', NULL, 'Marked paid from caretaker cash booking approval. Submitted for admin remittance verification by Xyron Galenzoga on 2026-04-14 00:57:33. NEW RENTER PAY ON ARRIVAL', '2026-04-14 00:56:56', '2026-04-14 00:57:33'),
(157, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 1, '2026-05-21', 4200.00, 'paid', '2026-04-14', 'cash', 'REMIT-CASH-20260414095006-2029', NULL, 'Cash received by caretaker/staff on 2026-04-14 09:49:38. Batch: CASH-RECV-20260414094938-3549. Marked as paid by Xyron Galenzoga. Submitted for admin remittance verification by Xyron Galenzoga on 2026-04-14 09:50:06.', '2026-04-14 00:56:56', '2026-04-14 09:50:06'),
(158, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 2, '2026-06-21', 4200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 00:56:56', '2026-04-14 00:56:56'),
(159, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 3, '2026-07-21', 4200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 00:56:56', '2026-04-14 00:56:56'),
(160, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 4, '2026-08-21', 4200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 00:56:56', '2026-04-14 00:56:56'),
(161, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 5, '2026-09-21', 4200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 00:56:56', '2026-04-14 00:56:56'),
(162, 30, 'Lebron James', 'lebron@gmail.com', 'B1', 6, '2026-10-21', 4200.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 00:56:56', '2026-04-14 00:56:56'),
(163, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 0, '2026-04-21', 3600.00, 'paid', '2026-04-14', 'gcash', '7361612', 'writable/uploads/receipts/1776102966_58dd826ce3b6bdf16e9f.jpg', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-14 01:57:23', '2026-04-14 01:57:23'),
(164, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 1, '2026-05-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(165, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 2, '2026-06-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(166, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 3, '2026-07-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(167, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 4, '2026-08-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(168, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 5, '2026-09-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(169, 31, 'Lebron James', 'lebron@gmail.com', 'A2', 6, '2026-10-21', 2499.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-14 01:57:23', '2026-04-14 13:26:43'),
(205, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 0, '2026-04-21', 5000.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(206, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 1, '2026-05-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(207, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 2, '2026-06-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(208, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 3, '2026-07-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(209, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 4, '2026-08-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(210, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 5, '2026-09-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(211, 39, 'Kenn mark Melecio', 'kenn@gmail.com', 'A10', 6, '2026-10-21', 2500.00, 'cancelled', NULL, NULL, NULL, NULL, '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (2026-04-21).', '2026-04-14 16:08:46', '2026-04-22 16:09:28'),
(212, 40, 'James Reid', 'reid@gmail.com', 'A10', 0, '2026-04-21', 5000.00, 'paid', '2026-04-14', 'gcash', '76687687', 'writable/uploads/receipts/1776156499_562503c917b28e3f7754.jpg', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-14 16:49:01', '2026-04-14 16:49:01'),
(213, 40, 'James Reid', 'reid@gmail.com', 'A10', 1, '2026-05-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(214, 40, 'James Reid', 'reid@gmail.com', 'A10', 2, '2026-06-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(215, 40, 'James Reid', 'reid@gmail.com', 'A10', 3, '2026-07-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(216, 40, 'James Reid', 'reid@gmail.com', 'A10', 4, '2026-08-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(217, 40, 'James Reid', 'reid@gmail.com', 'A10', 5, '2026-09-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(218, 40, 'James Reid', 'reid@gmail.com', 'A10', 6, '2026-10-21', 2500.00, 'paid', '2026-04-15', 'paymaya', '76248913', '1776185909_213_1776185909_fed17365f879fdc041ce.jpg', 'Payment approved by admin on 2026-04-15 00:58:46', '2026-04-14 16:49:01', '2026-04-15 00:58:46'),
(219, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 0, '2026-04-22', 7600.00, 'paid', '2026-04-15', 'gcash', '23123', 'writable/uploads/receipts/1776231901_036e502d3395c00f3268.jpg', 'Marked paid from booking approval (upfront move-in payment).', '2026-04-15 13:45:23', '2026-04-15 13:45:23'),
(220, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 1, '2026-05-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415134713-1061', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:47:08. Batch: CASH-RECV-20260415134708-5225. Marked as paid by Jun Alexes Orao. uiuihuwq Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:47:13.', '2026-04-15 13:45:23', '2026-04-15 13:47:13'),
(221, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 2, '2026-06-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415134713-1061', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:47:08. Batch: CASH-RECV-20260415134708-5225. Marked as paid by Jun Alexes Orao. uiuihuwq Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:47:13.', '2026-04-15 13:45:23', '2026-04-15 13:47:13'),
(222, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 3, '2026-07-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415134713-1061', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:47:08. Batch: CASH-RECV-20260415134708-5225. Marked as paid by Jun Alexes Orao. uiuihuwq Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:47:13.', '2026-04-15 13:45:23', '2026-04-15 13:47:13'),
(223, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 4, '2026-08-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415134713-1061', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:47:08. Batch: CASH-RECV-20260415134708-5225. Marked as paid by Jun Alexes Orao. uiuihuwq Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:47:13.', '2026-04-15 13:45:23', '2026-04-15 13:47:13'),
(224, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 5, '2026-09-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415134713-1061', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:47:08. Batch: CASH-RECV-20260415134708-5225. Marked as paid by Jun Alexes Orao. uiuihuwq Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:47:13.', '2026-04-15 13:45:23', '2026-04-15 13:47:13'),
(225, 41, 'Auron Paderr', 'pader15@gmail.com', 'D1', 6, '2026-10-22', 3800.00, 'paid', '2026-04-15', 'cash', 'REMIT-CASH-20260415135011-8143', NULL, 'Cash received by caretaker/staff on 2026-04-15 13:50:06. Batch: CASH-RECV-20260415135006-9668. Marked as paid by Jun Alexes Orao. 231232 Submitted for admin remittance verification by Jun Alexes Orao on 2026-04-15 13:50:11.', '2026-04-15 13:45:23', '2026-04-15 13:50:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `signup_completed` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'For customer - must complete signup/booking before full access',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password`, `first_name`, `last_name`, `contact_number`, `role`, `status`, `is_verified`, `signup_completed`, `created_at`, `updated_at`) VALUES
(1, 'admin@vistaliving.com', NULL, '$2y$10$eMMYVWkAn2BRKLbsCjLPuOrNghwghatFMCmlElHYxtgV1.PLc79aS', 'Admin', 'User', '9123456789', 'admin', 'active', 1, 1, '2026-02-10 23:24:58', '2026-02-10 23:24:58'),
(2, 'staff@vistaliving.com', NULL, '$2y$10$xVbnCFwd/P2EPP7tu87p3.00RbGUU6Pdpc2eSSy6j7J0Wz7j8iX5W', 'Staff', 'User', '9123456780', 'staff', 'active', 1, 1, '2026-02-10 23:24:58', '2026-02-10 23:24:58'),
(3, 'xyron.sandigan15@gmail.com', NULL, '$2y$10$onYCF98OVPiR7ONhVc7.kOJGLzlyOS0mjisa6PfOyTP1hkbNBeoHe', 'Xyron ', 'Sandigan', '9391243219', 'customer', 'active', 0, 1, '2026-02-10 15:26:04', '2026-02-10 19:42:04'),
(5, 'metch@gmail.com', NULL, '$2y$10$Rweek7zLjGFgrcMSSBjSe.bQZkK7c1.unvcMmnOoj88EGEdKBVDiC', 'Metch', 'Simine', '9261914345', 'customer', 'active', 0, 1, '2026-02-18 02:26:07', '2026-02-18 02:26:07'),
(6, 'necasubasos@gmail.com', 'neca', '$2y$10$ccTG3/cmVnFOBScB81iizuPrNwilQxr6Lep5PKV2W56s/.pMwRIM.', 'Neca', 'Subasos ', '09123456789', 'staff', 'active', 1, 1, '2026-02-18 11:49:46', '2026-02-18 11:49:46'),
(7, 'kese@gmail.com', NULL, '$2y$10$pjAIqqnOllJbdmREDUx2iOjHdf1IpBRazY9mO.wXv/3xLfyibn78q', 'Kesey', 'Deceirdo', '9261914345', 'customer', 'active', 0, 1, '2026-02-18 13:02:01', '2026-02-18 13:02:01'),
(8, 'kim@gmail.com', NULL, '$2y$10$misE8WKG8TCVaT5w4IkfOefeeU8sSkoLpgCu6DlCHoKYIpSqwwlxK', 'Kim', 'Deceirdo', '9261914345', 'customer', 'active', 0, 1, '2026-02-18 13:09:44', '2026-02-18 13:09:44'),
(11, 'derek@gmail.com', NULL, '$2y$10$Q5.DjZdBVTCG4MAYTGUIwuf5okjlPyJBS3mmaz4aHV4KA2gMCBwTK', 'Derek John ', 'Saliga', '9261914345', 'customer', 'active', 0, 1, '2026-02-25 03:19:32', '2026-02-25 03:19:32'),
(12, 'guian@gmail.com', NULL, '$2y$10$Zp1Rg9UMtVFuyX4CI6oyreODoAKtq9YsjC.KlIpX1/qRfDP.W3U5y', 'Guian Carlos', 'Buhawe', '9261914345', 'customer', 'active', 0, 1, '2026-02-25 13:38:49', '2026-02-25 13:38:49'),
(13, 'sam@gmail.com', NULL, '$2y$10$3w0yf6D.2P8stzgZBur2c.BS3AgykWAfynvOxX2KJ01EYQxxAlNwK', 'Sam Daniel', 'Hintapan', '9123654785', 'customer', 'active', 0, 1, '2026-03-06 02:32:08', '2026-03-06 02:32:08'),
(14, 'vincent@gmail.com', NULL, '$2y$10$ZJM.pR5EnEyxm3oQvqoaUOx7gCHdoRSWG0RshcfcaSKGR3cLptPyC', 'Vincent', 'Micutuan', '9261614345', 'customer', 'active', 0, 1, '2026-03-10 14:09:02', '2026-03-10 14:09:02'),
(15, 'jd@gmail.com', NULL, '$2y$10$OPqg4.2mWwqVlxzIBACGyuemWPOr2Ih.s4Mod2U3mNiM4dDRVIfzO', 'John Dave', 'Congreso', '9874512104', 'customer', 'active', 0, 1, '2026-03-16 15:49:43', '2026-03-16 15:49:43'),
(16, 'xykie@gmail.com', NULL, '$2y$10$A0gs5gSBJPVrv.yNlxH5..pXHns3asPs92MAytJ5C54PjUeOF5dDG', 'Xykie', 'Sandigan', '9213654789', 'customer', 'active', 0, 1, '2026-03-17 01:23:39', '2026-03-17 01:23:40'),
(17, 'auron18@gmail.com', NULL, '$2y$10$ZPH7gHRcLYUAyY3PS/xlD.LZoGy9cPMr7uLRJVYwVPhkHcuyC0ADi', 'Auron', 'Paderr', '9587456874', 'customer', 'active', 0, 1, '2026-03-18 13:19:40', '2026-03-18 13:19:40'),
(18, 'edmar@gmail.com', 'edmar', '$2y$10$FZdhGy/sg2xT8O2yS3pXQu9vg/AtQFODa66/DfCJTCCRdE/hHmcMu', 'Edmar', 'Ubatay', '09123456787', 'staff', 'active', 1, 1, '2026-03-19 16:58:17', '2026-03-19 16:58:17'),
(19, 'jacky@gmail.com', NULL, '$2y$10$KlSHzQxmZc13QLliWxd74uTznvcj.XoNc7eiQcPLyYm5A7BJ5UvNS', 'Jack', 'Colero', '9547863210', 'customer', 'active', 0, 1, '2026-03-25 22:21:42', '2026-03-25 22:21:42'),
(20, 'john@gmail.com', NULL, '$2y$10$B.kr.tk6ZcFh1iukWdme5eUfhYuyH3IWh8cM5X9SN2X7CyqKsXffq', 'John', 'James', '9547845621', 'customer', 'active', 0, 1, '2026-03-26 03:44:57', '2026-03-26 03:44:57'),
(21, 'allan@gmail.com', NULL, '$2y$10$/F4TKFjXhqXvXG0EdBMiNu.syaM..rfhM2q6QSrDB9rBnwX27otPu', 'Allan', 'Medez', '9261914345', 'customer', 'active', 0, 1, '2026-03-26 23:59:32', '2026-03-26 23:59:32'),
(28, 'jun@vistaliving.com', 'jun@vistaliving.com', '$2y$10$OjnKm39e0NgQdhoUlfjUuuk5NcgXZDa4b.qJ4aRuefKRwK7RRJNie', 'Jun Alexes', 'Orao', '09261914345', 'staff', 'active', 1, 1, '2026-02-28 16:28:16', '2026-02-28 16:48:18'),
(29, 'xyron@vistaliving.com', 'xyron@vistaliving.com', '$2y$10$vl4ech7RaleHW/5pM12KsOjP8F4vpv/nBWk7Oz0npEv1H5YOF/vKe', 'Xyron', 'Galenzoga', '09261914345', 'staff', 'active', 1, 1, '2026-02-28 16:49:47', '2026-02-28 16:49:47'),
(31, 'soydelz@gmail.com', NULL, '$2y$10$L29TH61CqpwYjjDKUX.1VOV8r9EMchBcMsziAm68GpR/uAgs1e1My', 'Soydelz', 'Delz', '9261914345', 'customer', 'active', 0, 0, NULL, NULL),
(32, 'jaja@gmail.com', NULL, '$2y$10$vqRFby8s24vAGLQskNNtJOCD2eLGo6jRbcTWzxGYHT9H.ZegXnrgi', 'Justine ', 'Suazo', '9261914345', 'customer', 'active', 0, 0, NULL, NULL),
(33, 'chong@vistaliving.com', 'chong@vistaliving.com', '$2y$10$ukeB4tAyaFOxRUuIdaeCAe1ZTxOwQwmLppfaE.BhKQfJ2UBDUHUhq', 'Chong', 'Oclaman', '0926191245', 'staff', 'active', 1, 1, NULL, NULL),
(34, 'sarip@gmail.com', NULL, '$2y$10$80iSBi7Ni6lYYApF80kzH.Xfa4aQ6SJN03wyif5GqVUU5IS/uRKfq', 'Ameril', 'Sarip', '9261914358', 'customer', 'active', 0, 0, NULL, NULL),
(35, 'laira@gmail.com', NULL, '$2y$10$fPW87qg82FIkYhi7fPXnkOxLhaQCw1ow3D346.urztb8fVbjbxnHO', 'Laira', 'Tagarao', '9214587982', 'customer', 'active', 0, 0, NULL, NULL),
(36, 'auron7@gmail.com', NULL, '$2y$10$ziAKNePFcxy5ciZ.Xq0cEeEKGRVf2oX0IxfQSkEU2wc/mtuGbgDMq', 'auron', 'pader', '0926191434', 'customer', 'active', 0, 0, NULL, NULL),
(37, 'widalyn@vistaliving.com', 'widalyn@vistaliving.com', '$2y$10$uFeC1qyapNN9c8r/kP8fUuWxduroyUSWF7bM0IjhQJtZdzrdBuN8i', 'Widalyn', 'Oclaman', '09261914345', 'staff', 'active', 1, 1, NULL, NULL),
(38, 'ronald@gmail.com', NULL, '$2y$10$9Ne5sBVLWmExH5bdv1.Jc.nFRT6YRSF3RQLJJoyQOMdAPbe86Wwrq', 'Ronald', 'Duck', '9261143455', 'customer', 'active', 0, 0, NULL, NULL),
(39, 'poloy@gmail.com', NULL, '$2y$10$NMGbe81xeMledFUT.9dID.kIZMfITBU/ls5gvu8dv4pD/1HGBe9Ti', 'Poloy', 'Orao', '9261914345', 'customer', 'active', 0, 0, NULL, NULL),
(40, 'rusell@gmail.com', NULL, '$2y$10$7o0zB96COb32uhNgajT9Ru9wGxj5QIaTQmuW9MlQwsaDUcPZlCrgm', 'Rusell', 'Westbrook', '9215477415', 'customer', 'active', 0, 0, NULL, NULL),
(41, 'lebron@gmail.com', NULL, '$2y$10$7cBeVjDxUWUdUX9yxnKOyOMsU5kdizcISDPDSqxhthXcU5gzZ3Mg2', 'Lebron', 'James', '9254557126', 'customer', 'active', 0, 0, NULL, NULL),
(42, 'reach@vistaliving.com', 'reach', '$2y$10$UnVLOZqEWpLdBmF3C/SKNuDngnLjorrd6FCjvQKaciGs6TmIcOwFa', 'Santizo', 'Reach', '09261914345', 'staff', 'active', 1, 1, NULL, NULL),
(43, 'kenn@gmail.com', NULL, '$2y$10$gDAKRKVPzlXZprviNuf3xOnUUD4i6jrh.UaIXGP0dTrtxOL.pMyXa', 'Kenn mark', 'Melecio', '9251452555', 'customer', 'active', 0, 0, NULL, NULL),
(44, 'reid@gmail.com', NULL, '$2y$10$3J1/SVJ08WVjiCcWV.8oH.4vOHjhjQRVTud.mhbjYTblr8vWSOGYu', 'James', 'Reid', '0926154545', 'customer', 'active', 0, 0, NULL, NULL),
(45, 'pader15@gmail.com', NULL, '$2y$10$Du9apwpjukNQgHaheZ4WAeCQ4sWYFx5EGZWPkU5OYU5nsqStS5Rjm', 'Auron', 'Paderr', '0926191434', 'customer', 'active', 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` int(11) UNSIGNED NOT NULL,
  `pad_id` varchar(50) NOT NULL,
  `tenant_name` varchar(255) NOT NULL,
  `tenant_email` varchar(255) NOT NULL,
  `tenant_phone` varchar(50) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL COMMENT 'Link to users table',
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','in_progress','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL COMMENT 'Staff notes',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `pad_id`, `tenant_name`, `tenant_email`, `tenant_phone`, `user_id`, `visit_date`, `visit_time`, `message`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'D1', 'Metch Simine', 'metch@gmail.com', '9261914345', 5, '2026-03-18', '09:00:00', '', 'pending', NULL, '2026-03-17 14:36:08', '2026-03-17 14:36:08'),
(2, 'E1', 'Auron Paderr', 'auron18@gmail.com', '9587456874', 18, '2026-03-18', '05:00:00', '', 'completed', NULL, '2026-03-18 13:40:34', '2026-03-22 23:12:00'),
(3, '4', 'Allan Medez', 'allan@gmail.com', '9261914345', 22, '2026-03-28', '09:00:00', '2838192', 'completed', NULL, '2026-03-27 00:00:45', '2026-03-27 01:48:21'),
(4, '5', 'Soydelz Delz', 'soydelz@gmail.com', '9261914345', 23, '2026-04-02', '09:00:00', 'DASDASDsad', 'completed', NULL, '2026-04-01 17:45:51', '2026-04-01 17:46:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_logs`
--
ALTER TABLE `access_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_id` (`tenant_id`),
  ADD KEY `pad_id` (`pad_id`),
  ADD KEY `access_date` (`access_date`),
  ADD KEY `status` (`status`),
  ADD KEY `idx_access_logs_customer_id` (`customer_id`),
  ADD KEY `idx_access_logs_fingerprint_record_id` (`fingerprint_record_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_email` (`tenant_email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`),
  ADD KEY `idx_pad_id` (`pad_id`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_status_created` (`status`,`created_at`);

--
-- Indexes for table `bookings_backup_duplicate_cleanup_20260410`
--
ALTER TABLE `bookings_backup_duplicate_cleanup_20260410`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_email` (`tenant_email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`),
  ADD KEY `idx_pad_id` (`pad_id`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_status_created` (`status`,`created_at`);

--
-- Indexes for table `caretakers`
--
ALTER TABLE `caretakers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `uq_caretakers_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `uq_customers_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `status` (`status`),
  ADD KEY `due_date` (`due_date`);

--
-- Indexes for table `fingerprints`
--
ALTER TABLE `fingerprints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fingerprint_id` (`fingerprint_id`,`status`),
  ADD KEY `idx_tenant_id` (`tenant_id`),
  ADD KEY `idx_pad_id` (`pad_id`),
  ADD KEY `idx_fingerprint_id` (`fingerprint_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_fingerprints_customer_id` (`customer_id`),
  ADD KEY `idx_tenant_status` (`tenant_id`,`status`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_notifications_event_key` (`event_key`),
  ADD KEY `idx_notifications_role_created` (`recipient_role`,`created_at`),
  ADD KEY `idx_notifications_email_created` (`recipient_email`,`created_at`),
  ADD KEY `idx_notifications_user_created` (`recipient_user_id`,`created_at`),
  ADD KEY `idx_notifications_booking` (`booking_id`),
  ADD KEY `idx_notifications_schedule` (`schedule_id`),
  ADD KEY `idx_notifications_pad` (`pad_id`);

--
-- Indexes for table `pads`
--
ALTER TABLE `pads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pad_code` (`pad_code`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_monthly_rent` (`monthly_rent`),
  ADD KEY `idx_bedroom_count` (`bedroom_count`),
  ADD KEY `idx_caretaker_id` (`caretaker_id`),
  ADD KEY `idx_floor_number` (`floor_number`);

--
-- Indexes for table `pad_price_history`
--
ALTER TABLE `pad_price_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pad_price_history_pad_id` (`pad_id`),
  ADD KEY `idx_pad_price_history_created_at` (`created_at`);

--
-- Indexes for table `rental_schedules`
--
ALTER TABLE `rental_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `status` (`status`),
  ADD KEY `due_date` (`due_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `email_idx` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_email` (`tenant_email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_logs`
--
ALTER TABLE `access_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=701;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `bookings_backup_duplicate_cleanup_20260410`
--
ALTER TABLE `bookings_backup_duplicate_cleanup_20260410`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `caretakers`
--
ALTER TABLE `caretakers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fingerprints`
--
ALTER TABLE `fingerprints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=753;

--
-- AUTO_INCREMENT for table `pads`
--
ALTER TABLE `pads`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `pad_price_history`
--
ALTER TABLE `pad_price_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rental_schedules`
--
ALTER TABLE `rental_schedules`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_logs`
--
ALTER TABLE `access_logs`
  ADD CONSTRAINT `fk_access_logs_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_access_logs_fingerprint_record` FOREIGN KEY (`fingerprint_record_id`) REFERENCES `fingerprints` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_customer` FOREIGN KEY (`user_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `caretakers`
--
ALTER TABLE `caretakers`
  ADD CONSTRAINT `fk_caretakers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `fk_customers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `fingerprints`
--
ALTER TABLE `fingerprints`
  ADD CONSTRAINT `fk_fingerprints_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pads`
--
ALTER TABLE `pads`
  ADD CONSTRAINT `fk_pads_caretaker` FOREIGN KEY (`caretaker_id`) REFERENCES `caretakers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pad_price_history`
--
ALTER TABLE `pad_price_history`
  ADD CONSTRAINT `fk_pad_price_history_pad` FOREIGN KEY (`pad_id`) REFERENCES `pads` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rental_schedules`
--
ALTER TABLE `rental_schedules`
  ADD CONSTRAINT `rental_schedules_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `visits`
--
ALTER TABLE `visits`
  ADD CONSTRAINT `fk_visits_customer` FOREIGN KEY (`user_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
