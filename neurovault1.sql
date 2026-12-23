-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 04, 2026 at 05:55 AM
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
-- Database: `neurovault1`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_type` enum('Admin','Doctor','Assistant Doctor','Receptionist') NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_type`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 3.', NULL, '2026-09-19 10:07:57'),
(2, 'Admin', 1, 'Create User Account', 'Created Doctor user account: meet10.', NULL, '2026-09-21 14:59:03'),
(3, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 14:59:13'),
(4, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 14:59:45'),
(5, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 14:59:50'),
(6, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 14:59:52'),
(7, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 15:09:45'),
(8, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-09-21 15:10:22'),
(9, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 10.', NULL, '2026-09-21 15:10:33'),
(10, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 14.', NULL, '2026-09-21 15:10:38'),
(11, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 14.', NULL, '2026-09-21 15:10:41'),
(12, 'Admin', 1, 'Create User Account', 'Created Doctor user account: divyesh.', NULL, '2026-09-23 06:25:13'),
(13, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-09-23 06:25:32'),
(14, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-09-23 06:25:55'),
(15, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-09-23 06:26:02'),
(16, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-09-23 06:26:21'),
(17, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-09-23 06:26:29'),
(18, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-09-23 07:07:45'),
(19, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-09-23 07:53:34'),
(20, 'Admin', 1, 'Create User Account', 'Created Receptionist user account: pal.', NULL, '2026-09-23 07:54:15'),
(21, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-09-29 06:35:55'),
(22, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-09-29 06:36:00'),
(23, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 16.', NULL, '2026-09-29 06:36:04'),
(24, 'Admin', 16, 'Register Patient', 'Registered Meet Modi (NEURO-2026-0001).', NULL, '2026-09-30 11:07:01'),
(25, 'Admin', 16, 'Register Patient', 'Registered Divyesh (NEURO-2026-0002).', NULL, '2026-09-30 11:26:22'),
(26, 'Admin', 16, 'Route Visit', 'Logged follow-up visit #2 for patient ID 1. Room: OPD Room 102, Doctor: 10.', NULL, '2026-09-30 15:51:25'),
(27, 'Admin', 16, 'Route Visit', 'Logged follow-up visit #3 for patient ID 1. Room: OPD Room 102, Doctor: 10.', NULL, '2026-09-30 15:52:16'),
(28, 'Admin', 16, 'Register Patient', 'Registered Hetal Modi (NEUR-2026-0003).', NULL, '2026-10-01 14:37:14'),
(29, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 06:02:09'),
(30, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-07 06:02:13'),
(31, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 06:09:37'),
(32, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-07 06:09:40'),
(33, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 06:09:45'),
(34, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-07 06:09:49'),
(35, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-10-07 06:09:56'),
(36, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 16.', NULL, '2026-10-07 06:09:59'),
(37, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-10-07 15:58:52'),
(38, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 14.', NULL, '2026-10-07 15:58:55'),
(39, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 14.', NULL, '2026-10-07 15:58:59'),
(40, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 16.', NULL, '2026-10-07 15:59:02'),
(41, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 15:59:17'),
(42, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 16:01:19'),
(43, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-07 16:02:13'),
(44, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-07 16:02:21'),
(45, 'Admin', 1, 'Create User Account', 'Created Assistant Doctor user account: Karan Sharma.', NULL, '2026-10-07 16:15:09'),
(46, 'Admin', 1, 'Create User Account', 'Created Receptionist user account: sf.', NULL, '2026-10-08 06:30:46'),
(47, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 18.', NULL, '2026-10-08 06:31:02'),
(48, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 18.', NULL, '2026-10-08 06:35:32'),
(49, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-08 07:02:50'),
(50, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-10-08 07:02:53'),
(51, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 14.', NULL, '2026-10-08 07:02:55'),
(52, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 17.', NULL, '2026-10-08 07:02:58'),
(53, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-10-08 07:03:02'),
(54, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 16.', NULL, '2026-10-08 07:07:36'),
(55, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 17.', NULL, '2026-10-08 07:11:38'),
(56, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 5 (Patient UID: NEUR-2026-0003).', NULL, '2026-10-08 07:18:40'),
(57, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 1 (Patient UID: NEURO-2026-0001).', NULL, '2026-10-08 07:21:01'),
(58, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 2 (Patient UID: NEURO-2026-0002).', NULL, '2026-10-08 07:31:00'),
(59, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-08 08:49:12'),
(60, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 10.', NULL, '2026-10-08 08:49:15'),
(61, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-10-08 08:50:38'),
(62, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-08 08:50:42'),
(63, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 17.', NULL, '2026-10-08 08:50:45'),
(64, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-10-08 08:50:47'),
(65, 'Admin', 1, 'Create User Account', 'Created Assistant Doctor user account: Dr. Varma.', NULL, '2026-10-08 09:38:11'),
(66, 'Admin', 28, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:38:56'),
(67, 'Admin', 28, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:45:38'),
(68, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-08 09:54:05'),
(69, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 10.', NULL, '2026-10-08 09:54:07'),
(70, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 14.', NULL, '2026-10-08 09:54:10'),
(71, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 17.', NULL, '2026-10-08 09:54:13'),
(72, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 16.', NULL, '2026-10-08 09:54:16'),
(73, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 18.', NULL, '2026-10-08 09:54:19'),
(74, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:54:38'),
(75, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:56:12'),
(76, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:57:31'),
(77, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:57:43'),
(78, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:57:53'),
(79, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:58:06'),
(80, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 09:58:18'),
(81, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 10:10:12'),
(82, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 10:13:33'),
(83, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 4 (Patient UID: NEURO-2026-0001).', NULL, '2026-10-08 10:39:39'),
(84, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 10:48:32'),
(85, 'Admin', 10, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 10:49:58'),
(86, 'Admin', 15, 'Password Reset Requested', 'OTP generated for password reset.', NULL, '2026-10-08 10:50:26'),
(87, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-08 18:03:47'),
(88, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-08 18:08:55'),
(89, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-08 18:20:17'),
(90, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-08 18:23:21'),
(91, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-08 18:23:31'),
(92, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-08 18:25:42'),
(93, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-08 18:51:20'),
(94, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-08 18:52:00'),
(95, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-10-08 18:52:51'),
(96, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-08 18:52:54'),
(97, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 28.', NULL, '2026-10-08 18:52:56'),
(98, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 10.', NULL, '2026-10-08 18:52:59'),
(99, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 17.', NULL, '2026-10-08 18:53:03'),
(100, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-08 18:53:13'),
(101, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 28.', NULL, '2026-10-08 18:53:16'),
(102, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 17.', NULL, '2026-10-08 18:53:19'),
(103, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-09 18:11:55'),
(104, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-09 18:12:30'),
(105, 'Admin', 1, 'Create User Account', 'Created Doctor user account: Dr. Verma.', NULL, '2026-10-13 14:18:14'),
(106, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 28.', NULL, '2026-10-13 14:18:29'),
(107, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-13 14:18:36'),
(108, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-14 07:16:41'),
(109, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 28.', NULL, '2026-10-14 07:16:44'),
(110, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEURO-2026-0001 (Visit #1).', NULL, '2026-10-14 08:33:56'),
(111, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0006. Amount: ₹300', NULL, '2026-10-14 08:47:04'),
(112, 'Admin', 14, 'Process Consultation', 'Completed consultation for patient UID: NEURO-2026-0002 (Visit #1).', NULL, '2026-10-14 08:57:52'),
(113, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0007. Amount: ₹300', NULL, '2026-10-14 09:41:59'),
(114, 'Admin', 10, 'Process Consultation', 'Completed consultation for patient UID: NEURO-2026-0001 (Visit #3).', NULL, '2026-10-14 09:56:51'),
(115, 'Admin', 16, 'Billing Checkout', 'Processed visit #3. Receipt: REC-2026-0008. Amount: ₹300', NULL, '2026-10-14 09:57:27'),
(116, 'Admin', 10, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0003 (Visit #1).', NULL, '2026-10-14 10:04:24'),
(117, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0009. Amount: ₹300', NULL, '2026-10-14 10:23:36'),
(118, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 3 (Patient UID: NEURO-2026-0001).', NULL, '2026-10-14 13:09:49'),
(119, 'Admin', 10, 'Process Consultation', 'Completed consultation for patient UID: NEURO-2026-0001 (Visit #2).', NULL, '2026-10-14 13:12:44'),
(120, 'Admin', 16, 'Billing Checkout', 'Processed visit #2. Receipt: REC-2026-0010. Amount: ₹300', NULL, '2026-10-14 13:20:16'),
(121, 'Admin', 16, 'Register Patient', 'Registered Raj Patel (NEUR-2026-0004).', NULL, '2026-10-14 13:47:50'),
(122, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 6 (Patient UID: NEUR-2026-0004).', NULL, '2026-10-14 13:50:24'),
(123, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0004 (Visit #1).', NULL, '2026-10-14 13:53:56'),
(124, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0012. Amount: ₹300', NULL, '2026-10-14 14:19:10'),
(125, 'Admin', 16, 'Register Patient', 'Registered Dhruv Patel (NEUR-2026-0005).', NULL, '2026-10-21 03:29:55'),
(126, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 7 (Patient UID: NEUR-2026-0005).', NULL, '2026-10-21 03:31:14'),
(127, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0005 (Visit #1).', NULL, '2026-10-21 03:32:45'),
(128, 'Admin', 16, 'Register Patient', 'Registered Divyesh  (NEUR-2026-0006).', NULL, '2026-10-21 05:59:19'),
(129, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 8 (Patient UID: NEUR-2026-0006).', NULL, '2026-10-21 05:59:59'),
(130, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0006 (Visit #1).', NULL, '2026-10-21 06:00:47'),
(131, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0015. Amount: ₹300', NULL, '2026-10-21 06:01:33'),
(132, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-21 06:07:36'),
(133, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-21 06:08:07'),
(134, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0016. Amount: ₹300', NULL, '2026-10-21 06:10:38'),
(135, 'Admin', 16, 'Register Patient', 'Registered het  (NEUR-2026-0007).', NULL, '2026-10-21 20:28:09'),
(136, 'Admin', 16, 'Book Returning Patient Visit', 'Booked returning visit #2 for Patient ID 5. Doctor ID: 14, Room: OPD Room 102.', NULL, '2026-10-21 21:25:32'),
(137, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 10 (Patient UID: NEUR-2026-0005).', NULL, '2026-10-21 23:31:19'),
(138, 'Admin', 14, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0005 (Visit #2).', NULL, '2026-10-21 23:35:04'),
(139, 'Admin', 16, 'Billing Checkout', 'Processed visit #2. Receipt: REC-2026-0019. Amount: ₹300', NULL, '2026-10-21 23:35:37'),
(140, 'Admin', 17, 'Record Vitals', 'Recorded vitals for visit ID: 9 (Patient UID: NEUR-2026-0007).', NULL, '2026-10-21 23:47:06'),
(141, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0007 (Visit #1).', NULL, '2026-10-21 23:47:34'),
(142, 'Admin', 16, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0020. Amount: ₹300', NULL, '2026-10-21 23:47:55'),
(143, 'Admin', 1, 'Create User Account', 'Created Receptionist user account: Hetvi.', NULL, '2026-10-23 05:42:10'),
(144, 'Admin', 30, 'Register Patient', 'Registered Dhruvin Panchal (NEUR-2026-0008).', NULL, '2026-10-23 05:45:01'),
(145, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 16.', NULL, '2026-10-23 05:45:46'),
(146, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 18.', NULL, '2026-10-23 05:45:49'),
(147, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 28.', NULL, '2026-10-23 05:45:59'),
(148, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-10-23 05:46:03'),
(149, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 14.', NULL, '2026-10-23 05:46:28'),
(150, 'Admin', 1, 'Create User Account', 'Created Assistant Doctor user account: Divyesh Patel.', NULL, '2026-10-23 05:47:41'),
(151, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 11 (Patient UID: NEUR-2026-0008).', NULL, '2026-10-23 05:55:14'),
(152, 'Admin', 1, 'Create User Account', 'Created Doctor user account: Anirudh Apte.', NULL, '2026-10-23 06:09:00'),
(153, 'Admin', 29, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0008 (Visit #1).', NULL, '2026-10-23 06:33:22'),
(154, 'Admin', 30, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0022. Amount: ₹1000', NULL, '2026-10-23 06:34:42'),
(155, 'Admin', 30, 'Register Patient', 'Registered Darshil Patel (NEUR-2026-0009).', NULL, '2026-10-23 07:33:31'),
(156, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 12 (Patient UID: NEUR-2026-0009).', NULL, '2026-10-23 07:35:02'),
(157, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0009 (Visit #1).', NULL, '2026-10-23 07:38:17'),
(158, 'Admin', 30, 'Register Patient', 'Registered Yashvi (NEUR-2026-0010).', NULL, '2026-10-23 08:49:19'),
(159, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 13 (Patient UID: NEUR-2026-0010).', NULL, '2026-10-23 08:50:05'),
(160, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0010 (Visit #1).', NULL, '2026-10-23 08:50:27'),
(161, 'Admin', 30, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0025. Amount: ₹1500', NULL, '2026-10-23 14:34:56'),
(162, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 30.', NULL, '2026-10-23 14:36:16'),
(163, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 30.', NULL, '2026-10-23 14:36:20'),
(164, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 10.', NULL, '2026-10-23 14:57:00'),
(165, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-23 14:57:26'),
(166, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 32.', NULL, '2026-10-23 14:57:34'),
(167, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 15.', NULL, '2026-10-23 14:57:37'),
(168, 'Admin', 10, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-23 14:58:23'),
(169, 'Admin', 10, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-23 14:59:14'),
(170, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 32.', NULL, '2026-10-23 15:02:50'),
(171, 'Admin', 30, 'Book Returning Patient Visit', 'Booked returning visit #2 for Patient ID 8. Doctor ID: 15, Room: Room 30.', NULL, '2026-10-24 17:07:48'),
(172, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 14 (Patient UID: NEUR-2026-0008).', NULL, '2026-10-24 17:08:49'),
(173, 'Admin', 15, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0008 (Visit #2).', NULL, '2026-10-24 17:09:49'),
(174, 'Admin', 30, 'Billing Checkout', 'Processed visit #2. Receipt: REC-2026-0027. Amount: ₹700', NULL, '2026-10-24 17:11:42'),
(175, 'Admin', 30, 'Register Patient', 'Registered Pal Vaid (NEUR-2026-0011).', NULL, '2026-10-29 03:54:27'),
(176, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 15 (Patient UID: NEUR-2026-0011).', NULL, '2026-10-29 03:56:56'),
(177, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0011 (Visit #1).', NULL, '2026-10-29 03:58:50'),
(178, 'Admin', 30, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0029. Amount: ₹500', NULL, '2026-10-29 04:01:27'),
(179, 'Admin', 30, 'Register Patient', 'Registered Dhruvi Sodha (NEUR-2026-0012).', NULL, '2026-10-29 04:03:52'),
(180, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 16 (Patient UID: NEUR-2026-0012).', NULL, '2026-10-29 04:06:01'),
(181, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0012 (Visit #1).', NULL, '2026-10-29 04:08:42'),
(182, 'Admin', 15, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-10-29 04:17:33'),
(183, 'Admin', 15, 'Password Reset Completed', 'Password successfully changed.', NULL, '2026-10-29 04:19:06'),
(184, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 15.', NULL, '2026-10-29 04:20:31'),
(185, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 29.', NULL, '2026-10-29 04:20:36'),
(186, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 10.', NULL, '2026-10-29 04:20:41'),
(187, 'Admin', 1, 'Toggle User Status', 'Deactivated user ID: 17.', NULL, '2026-10-29 04:21:05'),
(188, 'Admin', 30, 'Register Patient', 'Registered Rakesh Sawant88 (NEUR-2026-0013).', NULL, '2026-10-29 06:15:56'),
(189, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 17 (Patient UID: NEUR-2026-0013).', NULL, '2026-10-29 06:22:29'),
(190, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0013 (Visit #1).', NULL, '2026-10-29 06:25:11'),
(191, 'Admin', 30, 'Billing Checkout', 'Processed visit #1. Receipt: REC-2026-0032. Amount: ₹300', NULL, '2026-10-29 06:27:18'),
(192, 'Admin', 30, 'Book Returning Patient Visit', 'Booked returning visit #2 for Patient ID 13. Doctor ID: 32, Room: OPD Room 102.', NULL, '2026-10-29 06:30:46'),
(193, 'Admin', 1, 'Create User Account', 'Created Receptionist user account: raj.', NULL, '2026-10-29 06:32:58'),
(194, 'Admin', 33, 'Book Returning Patient Visit', 'Booked returning visit #3 for Patient ID 13. Doctor ID: 32, Room: OPD Room 102.', NULL, '2026-10-29 06:34:01'),
(195, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 18 (Patient UID: NEUR-2026-0013).', NULL, '2026-10-29 06:36:40'),
(196, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0013 (Visit #2).', NULL, '2026-10-29 06:39:17'),
(197, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 19 (Patient UID: NEUR-2026-0013).', NULL, '2026-10-29 06:44:29'),
(198, 'Admin', 32, 'Process Consultation', 'Completed consultation for patient UID: NEUR-2026-0013 (Visit #3).', NULL, '2026-10-29 06:44:59'),
(199, 'Admin', 30, 'Register Patient', 'Registered Vansh Patel (NEUR-2026-0014).', NULL, '2026-10-29 15:32:41'),
(200, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 20 (Patient UID: NEUR-2026-0014).', NULL, '2026-10-29 15:33:26'),
(201, 'Admin', 30, 'Register Patient', 'Registered Meet Modi111 (NEUR-2026-0015).', NULL, '2026-10-29 16:06:28'),
(202, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 23 (Patient UID: NEUR-2026-0015).', NULL, '2026-10-29 16:11:03'),
(203, 'Admin', 30, 'Check In Patient', 'Checked in patient ID: 13 for Visit #4 (Room: OPD 101, Doctor ID: 32).', NULL, '2026-10-30 05:12:46'),
(204, 'Admin', 30, 'Register Patient', 'Registered Dhruval Patel (NEUR-2026-0016).', NULL, '2026-10-30 06:06:41'),
(205, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 29.', NULL, '2026-11-04 09:46:24'),
(206, 'Admin', 1, 'Toggle User Status', 'Activated user ID: 29.', NULL, '2026-11-04 09:47:52'),
(207, 'Admin', 30, 'Book Returning Patient Visit', 'Booked returning visit #2 for Patient ID 15. Doctor ID: 32, Room: OPD Room 101.', NULL, '2026-11-04 09:57:32'),
(208, 'Admin', 1, 'Password Reset Requested', 'OTP sent to registered email.', NULL, '2026-11-05 12:00:04'),
(209, 'Admin', 31, 'Record Vitals', 'Recorded vitals for visit ID: 24 (Patient UID: NEUR-2026-0013).', NULL, '2026-11-08 20:45:02'),
(210, 'Admin', 32, 'Process Consultation', 'Completed consultation and structured prescription for Patient UID: NEUR-2026-0013 (Visit #4).', NULL, '2026-11-08 20:51:16'),
(211, 'Admin', 32, 'Process Consultation', 'Completed consultation and structured prescription for Patient UID: NEUR-2026-0014 (Visit #1).', NULL, '2026-11-11 06:02:21');

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `visit_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `room_number` varchar(50) NOT NULL,
  `admission_reason` text DEFAULT NULL,
  `treatment_plan` text DEFAULT NULL,
  `admission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `discharge_date` timestamp NULL DEFAULT NULL,
  `discharge_notes` text DEFAULT NULL,
  `status` enum('Admitted','Discharged') DEFAULT 'Admitted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`id`, `patient_id`, `visit_id`, `doctor_id`, `room_number`, `admission_reason`, `treatment_plan`, `admission_date`, `discharge_date`, `discharge_notes`, `status`) VALUES
(1, 9, 12, NULL, 'WARD 100', NULL, NULL, '2026-10-23 07:57:47', NULL, NULL, 'Discharged'),
(2, 1, 3, NULL, 'WARD 60', NULL, NULL, '2026-10-23 07:58:09', NULL, NULL, 'Discharged'),
(3, 1, 1, NULL, 'Ward 10', NULL, NULL, '2026-10-23 08:12:58', NULL, NULL, 'Discharged'),
(4, 12, 16, NULL, 'Ward 10', NULL, NULL, '2026-10-29 04:11:53', NULL, NULL, 'Discharged'),
(5, 13, 18, NULL, 'Ward 14', NULL, NULL, '2026-10-29 06:41:05', NULL, NULL, 'Discharged'),
(6, 13, 19, NULL, 'Ward 10', NULL, NULL, '2026-10-29 15:25:12', '2026-10-29 16:03:16', NULL, 'Discharged'),
(8, 14, 20, 32, 'Ward 10', 'hvgfvgt', 'hggftyftg', '2026-11-11 06:02:21', '2026-11-11 07:13:52', NULL, 'Discharged');

-- --------------------------------------------------------

--
-- Table structure for table `consultations`
--

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL,
  `visit_id` int(11) NOT NULL,
  `doctor_notes` text NOT NULL,
  `diagnosis` varchar(255) NOT NULL,
  `prescription` text NOT NULL,
  `logged_by` int(11) NOT NULL,
  `logged_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consultations`
--

INSERT INTO `consultations` (`id`, `visit_id`, `doctor_notes`, `diagnosis`, `prescription`, `logged_by`, `logged_at`) VALUES
(1, 1, 'Patient Seems to be tensed', 'Brain Headache Problem', 'Ec 500mg (1-1-0)\r\nzidus 200mg (0-0-1)\r\n\r\ncheck after 6 months', 29, '2026-10-14 08:33:56'),
(2, 2, 'Patient Needs EEG Reports\r\nBlood flow unconscious', 'Miggrane Problem / Attacks', 'Redt 500mg ( 1 - 1 - 0)\r\nMipllo 100mg (0 - 0 - 1)\r\n\r\nMedication Consume After Eat\r\nCheck After 7 months...', 14, '2026-10-14 08:57:52'),
(3, 4, 'Miggrane Attacks', 'Brain Headache', 'No Medication Required \r\nFullfill the 8 hours of sleep requirement', 10, '2026-10-14 09:56:51'),
(4, 5, 'Patient tensedd', 'Blood flow stoped', 'ECC 500mg (1 - 0 - 1)', 10, '2026-10-14 10:04:24'),
(5, 3, 'Headache Problem', 'Miggrane Chronic Attacks', 'mipplo 500mg\r\n(daily 1 after dinner/lunch)', 10, '2026-10-14 13:12:44'),
(6, 6, 'Unusuall Activity of blood', 'Chronic Attacks', 'Epicllos 500mg ( 1 - 0 - 1)\r\n\r\nCheck After 10 months', 29, '2026-10-14 13:53:56'),
(7, 7, 'Patient Seems to Tensed', 'Miggrane Attacks', 'byplo 500mg ( 1 - 1 - 0 )\r\n\r\nCheck Up after 6 months', 29, '2026-10-21 03:32:45'),
(8, 8, 'Uneasy', 'Miggrane chronic attacks', 'Biplo 500mg', 29, '2026-10-21 06:00:47'),
(9, 10, 'bhdvhvf', 'Miggrane', 'Ecr500mg  (1 - 1 - 9)\r\n\r\ncheck after 5 months', 14, '2026-10-21 23:35:04'),
(10, 9, 'h hcvhbhv', 'jcxbhvxh', 'nbhxcvhxbh', 29, '2026-10-21 23:47:34'),
(11, 11, 'Chronic Attacks of Miggrane', 'Miggrane Attacks', 'Tiplo EC ( 500mg ) ( 1 - 0 - 1)\r\n\r\nCheck After 2 months', 29, '2026-10-23 06:33:22'),
(12, 12, 'Normal Headache / Lack of sleep', 'Miggrane', 'TOPISS - 500mg \r\n(1 - 0 - 0)\r\n\r\ncheck after 2 months', 32, '2026-10-23 07:38:17'),
(13, 13, 'bhcbhsv', 'hnchbc', 'v hcsvbhcvbhcgvb', 32, '2026-10-23 08:50:27'),
(14, 14, 'hvhdvbhf', 'vvgcdv', 'v cdgvv c', 15, '2026-10-24 17:09:49'),
(15, 15, 'Patient seems to be uneasy during day', 'Miggrane Attacks / anxiety', 'Tiplo 500mg ( 1 - 0 - 1) \r\n\r\ncheck up after 6 months', 32, '2026-10-29 03:58:50'),
(16, 16, 'patient seems that she has gone through emotional damage', 'Memory Loss', 'Valprin 500mg  (0 - 0 - 1)\r\n\r\nFollow up after 1 month', 32, '2026-10-29 04:08:42'),
(17, 17, 'Patient Seems to be uneasy', 'Miggrane', 'Tiplo 500mg \r\n(1 - 1 - 0)\r\n\r\nFollow up after 6 months', 32, '2026-10-29 06:25:11'),
(18, 18, 'bjfb', 'dgdggb', 'gfdh', 32, '2026-10-29 06:39:17'),
(19, 19, 'bjbvj', 'hugc', 'hghycg', 32, '2026-10-29 06:44:59'),
(22, 24, 'jbvjdzx', 'b cbgx xvhz', 'b hvb 500mg | 1 unit (Oral) | Once Daily (OD) | Duration: 14 Days\n\nGeneral Instructions: gbv chv', 32, '2026-11-08 20:51:16'),
(23, 20, 'hbhgbyufg', 'hbhgv', '\nGeneral Instructions: nbhgvygfty', 32, '2026-11-11 06:02:21');

-- --------------------------------------------------------

--
-- Table structure for table `consultation_prescriptions`
--

CREATE TABLE `consultation_prescriptions` (
  `id` int(11) NOT NULL,
  `consultation_id` int(11) DEFAULT NULL,
  `visit_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medicine_name` varchar(150) NOT NULL,
  `dosage_strength` varchar(50) DEFAULT NULL,
  `dose_per_admin` varchar(50) DEFAULT NULL,
  `route` varchar(50) DEFAULT 'Oral',
  `frequency` varchar(50) DEFAULT 'Twice Daily (BD)',
  `duration` varchar(50) DEFAULT '7 Days',
  `instructions` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `change_type` enum('New','Continued','Increased','Reduced','Stopped','Replaced') DEFAULT 'New',
  `change_reason` varchar(255) DEFAULT NULL,
  `previous_dose` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consultation_prescriptions`
--

INSERT INTO `consultation_prescriptions` (`id`, `consultation_id`, `visit_id`, `patient_id`, `doctor_id`, `medicine_name`, `dosage_strength`, `dose_per_admin`, `route`, `frequency`, `duration`, `instructions`, `quantity`, `change_type`, `change_reason`, `previous_dose`, `created_at`) VALUES
(5, 22, 24, 13, 32, 'b hvb', '500mg', '1 unit', 'Oral', 'Once Daily (OD)', '14 Days', '', 1, 'New', '', '', '2026-11-08 20:51:16');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_specialties`
--

CREATE TABLE `doctor_specialties` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `specialty` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_specialties`
--

INSERT INTO `doctor_specialties` (`id`, `doctor_id`, `specialty`) VALUES
(1, 14, 'NeuroSurgen'),
(2, 15, 'Neurosurgen'),
(3, 29, 'Neurologist'),
(4, 32, 'Neurologist');

-- --------------------------------------------------------

--
-- Table structure for table `inpatient_treatment_plans`
--

CREATE TABLE `inpatient_treatment_plans` (
  `id` int(11) NOT NULL,
  `admission_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `treatment_description` text NOT NULL,
  `therapy_instructions` text DEFAULT NULL,
  `medication_orders` text DEFAULT NULL,
  `clinical_observations` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inpatient_treatment_plans`
--

INSERT INTO `inpatient_treatment_plans` (`id`, `admission_id`, `patient_id`, `doctor_id`, `treatment_description`, `therapy_instructions`, `medication_orders`, `clinical_observations`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
(1, 8, 14, 32, 'hggftyftg', 'hvgfvgt', '\nGeneral Instructions: nbhgvygfty', 'Admitted during Consultation Visit #1', '2026-11-11', NULL, '2026-11-11 06:02:21', '2026-11-11 06:02:21');

-- --------------------------------------------------------

--
-- Table structure for table `medical_documents`
--

CREATE TABLE `medical_documents` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `visit_id` int(11) DEFAULT NULL,
  `document_name` varchar(255) NOT NULL,
  `document_type` enum('Prescription','MRI Report','CT Scan','X-Ray','Blood Report','EEG Report','Medical Certificate','Other') NOT NULL,
  `file_path` varchar(512) NOT NULL,
  `uploaded_by_role` enum('Admin','Doctor','Assistant Doctor','Receptionist') NOT NULL,
  `uploaded_by_id` int(11) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_documents`
--

INSERT INTO `medical_documents` (`id`, `patient_id`, `visit_id`, `document_name`, `document_type`, `file_path`, `uploaded_by_role`, `uploaded_by_id`, `upload_date`) VALUES
(1, 16, NULL, 'mri', 'MRI Report', 'uploads/reports/1794378539_1st Sem.pdf', 'Admin', 0, '2026-11-11 06:28:59'),
(2, 16, NULL, 'cdsf', 'EEG Report', 'uploads/reports/1794378685_2nd Sem.pdf', 'Admin', 0, '2026-11-11 06:31:25'),
(3, 16, NULL, 'aSfEWGd', 'Blood Report', 'uploads/reports/1794378793_4th Sem.pdf', 'Admin', 0, '2026-11-11 06:33:13'),
(4, 16, NULL, 'njbh', 'MRI Report', 'uploads/reports/1794378936_3rd Sem.pdf', 'Admin', 0, '2026-11-11 06:35:36'),
(5, 16, NULL, 'csvaVD', '', 'uploads/reports/1794379171_2nd Sem.pdf', 'Admin', 0, '2026-11-11 06:39:31'),
(6, 9, NULL, 'adsbff', 'EEG Report', 'uploads/reports/1794379291_2nd Sem.pdf', 'Admin', 0, '2026-11-11 06:41:31'),
(7, 16, NULL, 'mrixz', 'MRI Report', 'uploads/1794380522_Passport.pdf', 'Admin', 0, '2026-11-11 07:02:02'),
(8, 16, NULL, 'njbayhfs', '', 'uploads/1794380781_10th_marksheet.jpeg', 'Admin', 0, '2026-11-11 07:06:21'),
(9, 16, NULL, 'bhvbh', '', 'uploads/1794381194_sign.jpg', 'Receptionist', 30, '2026-11-11 07:13:14');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_uid` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `age` int(11) NOT NULL,
  `dob` date NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `emergency_contact` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_uid`, `full_name`, `gender`, `age`, `dob`, `blood_group`, `mobile_number`, `address`, `emergency_contact`, `created_at`) VALUES
(1, 'NEURO-2026-0001', 'Meet Modi', 'Male', 20, '2005-10-28', 'AB+', '9328801211', 'Adajan Surat', '9727139522', '2026-09-30 11:07:01'),
(2, 'NEURO-2026-0002', 'Divyesh', 'Male', 8, '2005-02-02', 'AB+', '1234355553', 'Surat', '9727132221', '2026-09-30 11:26:22'),
(3, 'NEUR-2026-0003', 'Hetal Modi', 'Female', 46, '1980-01-04', 'AB+', '9727139522', 'Pal , Surat', '9328801273', '2026-10-01 14:37:14'),
(4, 'NEUR-2026-0004', 'Raj Patel', 'Male', 18, '2008-05-28', 'AB-', '9825522155', 'Baben , Bardoli', '8758635605', '2026-10-14 13:47:50'),
(5, 'NEUR-2026-0005', 'Dhruv Patel', 'Male', 21, '2005-10-20', 'AB+', '8965356245', 'Adajan Surat', '8965754856', '2026-10-21 03:29:55'),
(6, 'NEUR-2026-0006', 'Divyesh ', 'Male', 20, '2006-10-20', 'AB+', '8956542544', 'Amroli , Surat', '8965895745', '2026-10-21 05:59:19'),
(7, 'NEUR-2026-0007', 'het ', 'Male', 21, '2005-01-20', 'AB-', '8922228813', 'cdavd', '21165615615151', '2026-10-21 20:28:09'),
(8, 'NEUR-2026-0008', 'Dhruvin Panchal', 'Male', 18, '2008-04-28', 'B-', '8965742365', 'Navsari , Gujarat', '7898565456', '2026-10-23 05:45:01'),
(9, 'NEUR-2026-0009', 'Darshil Patel', 'Male', 21, '2005-07-25', 'AB+', '8965365620', 'Adajan , Pal Surat - 395009', '8756985625', '2026-10-23 07:33:31'),
(10, 'NEUR-2026-0010', 'Yashvi', 'Female', 21, '2005-10-20', 'A+', '9758698566', 'Vapi', '8758695654', '2026-10-23 08:49:19'),
(11, 'NEUR-2026-0011', 'Pal Vaid', 'Female', 20, '2005-12-23', 'O+', '7466667333', 'Adajan ,Surat', '7865786545', '2026-10-29 03:54:27'),
(12, 'NEUR-2026-0012', 'Dhruvi Sodha', 'Female', 20, '2006-04-18', 'O+', '4567898765', 'Amroli , Surat', '5678908767', '2026-10-29 04:03:52'),
(13, 'NEUR-2026-0013', 'Rakesh Savant', 'Male', 46, '1980-10-28', 'AB+', '8987789087', 'Surat', '67898786545', '2026-10-29 06:15:56'),
(14, 'NEUR-2026-0014', 'Vansh Patel', 'Male', 18, '2008-05-20', 'B-', '8987787667', 'Adajan , Surat', '9889877876', '2026-10-29 15:32:40'),
(15, 'NEUR-2026-0015', 'Meet Modi111', 'Male', 21, '2005-10-28', 'AB+', '9328801273', 'c v d', '1222333333', '2026-10-29 16:06:28'),
(16, 'NEUR-2026-0016', 'Dhruval Patel', 'Male', 18, '2008-05-20', 'B-', '8987565456', 'Adajan , Surat', '4567899878', '2026-10-30 06:06:41');

-- --------------------------------------------------------

--
-- Table structure for table `patient_visits`
--

CREATE TABLE `patient_visits` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `visit_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `visit_number` int(11) NOT NULL,
  `status` enum('Registered','Vitals Recorded','Consultation Completed','Completed') DEFAULT 'Registered',
  `receptionist_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `allocated_room` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_visits`
--

INSERT INTO `patient_visits` (`id`, `patient_id`, `visit_date`, `visit_number`, `status`, `receptionist_id`, `doctor_id`, `allocated_room`, `remarks`) VALUES
(1, 1, '2026-09-30 11:07:01', 1, '', 16, 29, 'Ward 10', 'Patient Seems to be tensed'),
(2, 2, '2026-09-30 11:26:22', 1, 'Completed', 16, 14, 'OPD 56', 'Patient Needs EEG Reports\r\nBlood flow unconscious'),
(3, 1, '2026-09-30 15:51:25', 2, '', 16, 10, 'WARD 60', 'Headache Problem'),
(4, 1, '2026-09-30 15:52:16', 3, 'Completed', 16, 10, 'OPD Room 102', 'Miggrane Attacks'),
(5, 3, '2026-10-01 14:37:14', 1, 'Completed', 16, 10, 'Room 10', 'Patient tensedd'),
(6, 4, '2026-10-14 13:47:50', 1, 'Completed', 16, 29, 'Room 13', 'Unusuall Activity of blood'),
(7, 5, '2026-10-21 03:29:55', 1, 'Completed', 16, 29, 'Room 30', 'Patient Seems to Tensed'),
(8, 6, '2026-10-21 05:59:19', 1, 'Completed', 16, 29, 'Room 12', 'Uneasy'),
(9, 7, '2026-10-21 20:28:09', 1, 'Completed', 16, 29, '45', 'h hcvhbhv'),
(10, 5, '2026-10-21 21:25:32', 2, 'Completed', 16, 14, 'OPD Room 102', 'bhdvhvf'),
(11, 8, '2026-10-23 05:45:01', 1, 'Completed', 30, 29, 'Room 15', 'Chronic Attacks of Miggrane'),
(12, 9, '2026-10-23 07:33:31', 1, '', 30, 32, 'WARD 100', 'Normal Headache / Lack of sleep'),
(13, 10, '2026-10-23 08:49:19', 1, 'Completed', 30, 32, 'Room 90', 'bhcbhsv'),
(14, 8, '2026-10-24 17:07:48', 2, 'Completed', 30, 15, 'Room 30', 'hvhdvbhf'),
(15, 11, '2026-10-29 03:54:27', 1, 'Completed', 30, 32, 'Room 22', 'Patient seems to be uneasy during day'),
(16, 12, '2026-10-29 04:03:52', 1, '', 30, 32, 'Ward 10', 'patient seems that she has gone through emotional damage'),
(17, 13, '2026-10-29 06:15:56', 1, 'Completed', 30, 32, 'Room 12', 'Patient Seems to be uneasy'),
(18, 13, '2026-10-29 06:30:46', 2, '', 30, 32, 'Ward 14', 'bjfb'),
(19, 13, '2026-10-29 06:34:00', 3, '', 33, 32, 'Ward 10', 'bjbvj'),
(20, 14, '2026-10-29 15:32:40', 1, 'Consultation Completed', 30, 32, 'Room 4', 'hbhgbyufg'),
(23, 15, '2026-10-29 16:06:28', 1, 'Vitals Recorded', 30, 32, 'fbdb', NULL),
(24, 13, '2026-10-30 05:12:46', 4, 'Consultation Completed', 30, 32, 'OPD 101', 'jbvjdzx'),
(25, 16, '2026-10-30 06:06:41', 1, 'Registered', 30, 32, 'Room 40', NULL),
(26, 15, '2026-11-04 09:57:32', 2, 'Registered', 30, 32, 'OPD Room 101', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_vitals`
--

CREATE TABLE `patient_vitals` (
  `id` int(11) NOT NULL,
  `visit_id` int(11) NOT NULL,
  `bp` varchar(20) NOT NULL,
  `heart_rate` int(11) NOT NULL,
  `temperature` decimal(4,1) NOT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `primary_complaints` text NOT NULL,
  `nursing_observations` text DEFAULT NULL,
  `logged_by` int(11) NOT NULL,
  `logged_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_vitals`
--

INSERT INTO `patient_vitals` (`id`, `visit_id`, `bp`, `heart_rate`, `temperature`, `weight`, `primary_complaints`, `nursing_observations`, `logged_by`, `logged_at`) VALUES
(1, 5, '100', 96, 56.0, 65.00, 'Miggrane.. \r\nPatient Seems to be Tensed', 'Lectic 400 Attack happened \r\nSeems to be unhappy / tensed', 17, '2026-10-08 07:18:40'),
(2, 1, '56', 89, 66.0, 99.00, 'Pain', 'Headache', 17, '2026-10-08 07:21:01'),
(3, 2, '64', 56, 98.0, 62.00, 'Miggrane Chronic attacks', 'Patient Seems to be tensed and feels sleepy', 17, '2026-10-08 07:31:00'),
(4, 4, '90.56', 65, 54.0, 56.00, '--', '--', 17, '2026-10-08 10:39:39'),
(5, 3, '68', 78, 95.0, 64.00, 'Patient Seems to tensed', 'Unusuall Activity during sleep', 17, '2026-10-14 13:09:49'),
(6, 6, '98', 56, 98.0, 56.00, 'Seems Headache ', 'Nothing', 17, '2026-10-14 13:50:24'),
(7, 7, '90', 98, 56.0, 65.00, 'Patient Seems To be uneasy', 'Vomitting and Headache at sleep', 17, '2026-10-21 03:31:14'),
(8, 8, '56', 56, 89.0, 65.00, 'Patient Seems to be tensed', 'Miggrane Attacks', 17, '2026-10-21 05:59:59'),
(9, 10, '89', 98, 56.0, 54.00, 'jvjbvdjb v', 'dvvsdsdvvd', 17, '2026-10-21 23:31:19'),
(10, 9, '89', 85, 20.0, 64.00, 'kvksdknbk', 'mj jvb jvbjv', 17, '2026-10-21 23:47:06'),
(11, 11, '89', 65, 89.0, 56.00, 'Headache Pain Sometimes', 'Patient Seems to uneasyness during sleep', 31, '2026-10-23 05:55:14'),
(12, 12, '89', 56, 98.0, 64.00, 'Headache in back side of brain', 'Patient seems to be uneasyy during work', 31, '2026-10-23 07:35:02'),
(13, 13, '89', 85, 33.0, 45.00, 'jbhbjvbjv', 'bubfdubdugbg', 31, '2026-10-23 08:50:05'),
(14, 14, '89', 54, 89.0, 54.00, 'bhvbhvdbhbvh', 'vgcvfchvdsf', 31, '2026-10-24 17:08:49'),
(15, 15, '69', 76, 67.0, 60.00, 'Headache / Dizziness', 'Patient Seems to be tensed during sleeping', 31, '2026-10-29 03:56:56'),
(16, 16, '67', 89, 78.0, 87.00, 'memory issues ,short term memory loss', 'Patient seems to be depressed', 31, '2026-10-29 04:06:01'),
(17, 17, '77', 89, 56.0, 56.00, 'Patient seems to be tensed', 'headache', 31, '2026-10-29 06:22:29'),
(18, 18, '89', 56, 56.0, 65.00, 'nvjknbjvbv', 'bhvbshv', 31, '2026-10-29 06:36:40'),
(19, 19, '89', 54, 45.0, 56.00, 'huyhgfuyd', 'jghgdbf', 31, '2026-10-29 06:44:29'),
(20, 20, '89', 87, 56.0, 54.00, 'hbhvfv', 'vhhgdvhvdc', 31, '2026-10-29 15:33:26'),
(23, 23, '67', 56, 67.0, 55.00, 'bjbvdsf', 'hvhgvh', 31, '2026-10-29 16:11:03'),
(24, 24, '89', 98, 56.0, 54.00, 'Patient Seems to be tensed ', 'Uneasyness during sleeps', 31, '2026-11-08 20:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `visit_id` int(11) NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `registration_fee` decimal(10,2) DEFAULT 0.00,
  `file_charge` decimal(10,2) DEFAULT 0.00,
  `consultation_charge` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_mode` enum('Cash','UPI','Card') NOT NULL,
  `payment_status` enum('Paid','Pending','Refunded') DEFAULT 'Paid',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `collected_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `patient_id`, `visit_id`, `receipt_number`, `registration_fee`, `file_charge`, `consultation_charge`, `total_amount`, `payment_mode`, `payment_status`, `payment_date`, `collected_by`) VALUES
(1, 1, 1, 'REC2026-0001', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-09-30 11:07:01', 16),
(2, 2, 2, 'REC2026-0002', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-09-30 11:26:22', 16),
(3, 1, 3, 'REC-2026-0003', 0.00, 0.00, 0.00, 0.00, 'UPI', 'Paid', '2026-09-30 15:51:25', 16),
(4, 1, 4, 'REC-2026-0004', 0.00, 0.00, 0.00, 0.00, 'UPI', 'Paid', '2026-09-30 15:52:16', 16),
(5, 3, 5, 'REC2026-0005', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-01 14:37:14', 16),
(6, 1, 1, 'REC-2026-0006', 0.00, 0.00, 300.00, 300.00, 'UPI', 'Paid', '2026-10-14 08:47:04', 16),
(7, 2, 2, 'REC-2026-0007', 0.00, 0.00, 300.00, 300.00, 'UPI', 'Paid', '2026-10-14 09:41:59', 16),
(8, 1, 4, 'REC-2026-0008', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-14 09:57:27', 16),
(9, 3, 5, 'REC-2026-0009', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-14 10:23:36', 16),
(10, 1, 3, 'REC-2026-0010', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-14 13:20:16', 16),
(11, 4, 6, 'REC2026-0011', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-14 13:47:50', 16),
(12, 4, 6, 'REC-2026-0012', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-14 14:19:10', 16),
(13, 5, 7, 'REC2026-0013', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-21 03:29:55', 16),
(14, 6, 8, 'REC2026-0014', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-21 05:59:19', 16),
(15, 6, 8, 'REC-2026-0015', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-21 06:01:33', 16),
(16, 5, 7, 'REC-2026-0016', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-21 06:10:38', 16),
(17, 7, 9, 'REC2026-0017', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-21 20:28:09', 16),
(18, 5, 10, 'REC-2026-0018', 0.00, 0.00, 500.00, 500.00, 'UPI', 'Paid', '2026-10-21 21:25:32', 16),
(19, 5, 10, 'REC-2026-0019', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-21 23:35:37', 16),
(20, 7, 9, 'REC-2026-0020', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-21 23:47:55', 16),
(21, 8, 11, 'REC2026-0021', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-23 05:45:01', 30),
(22, 8, 11, 'REC-2026-0022', 0.00, 0.00, 500.00, 1000.00, 'Cash', 'Paid', '2026-10-23 06:34:42', 30),
(23, 9, 12, 'REC2026-0023', 500.00, 100.00, 0.00, 600.00, 'Cash', 'Paid', '2026-10-23 07:33:31', 30),
(24, 10, 13, 'REC2026-0024', 500.00, 300.00, 0.00, 800.00, 'Cash', 'Paid', '2026-10-23 08:49:19', 30),
(25, 10, 13, 'REC-2026-0025', 0.00, 0.00, 1000.00, 1500.00, 'Cash', 'Paid', '2026-10-23 14:34:56', 30),
(26, 8, 14, 'REC-2026-0026', 0.00, 0.00, 700.00, 700.00, 'UPI', 'Paid', '2026-10-24 17:07:48', 30),
(27, 8, 14, 'REC-2026-0027', 0.00, 0.00, 700.00, 700.00, 'Cash', 'Paid', '2026-10-24 17:11:42', 30),
(28, 11, 15, 'REC2026-0028', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-29 03:54:27', 30),
(29, 11, 15, 'REC-2026-0029', 0.00, 0.00, 300.00, 500.00, 'Cash', 'Paid', '2026-10-29 04:01:27', 30),
(30, 12, 16, 'REC2026-0030', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-29 04:03:52', 30),
(31, 13, 17, 'REC2026-0031', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-29 06:15:56', 30),
(32, 13, 17, 'REC-2026-0032', 0.00, 0.00, 300.00, 300.00, 'Cash', 'Paid', '2026-10-29 06:27:18', 30),
(33, 13, 18, 'REC-2026-0033', 0.00, 0.00, 500.00, 500.00, 'UPI', 'Paid', '2026-10-29 06:30:46', 30),
(34, 13, 19, 'REC-2026-0034', 0.00, 0.00, 500.00, 500.00, 'UPI', 'Paid', '2026-10-29 06:34:00', 33),
(35, 14, 20, 'REC2026-0035', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-29 15:32:40', 30),
(38, 15, 23, 'REC2026-0036', 200.00, 100.00, 0.00, 300.00, 'Cash', 'Paid', '2026-10-29 16:06:28', 30),
(39, 16, 25, 'REC2026-0037', 200.00, 100.00, 0.00, 300.00, 'UPI', 'Paid', '2026-10-30 06:06:41', 30);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('Admin','Doctor','Assistant Doctor','Receptionist') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$8MssUxY1INcWkDkerCIrUuq4Za.PAj1tkN2rYGhNhR/hu0P1FpfLi', 'NeuroVault Admin', 'admin@gmail.com', 'Admin', 1, '2026-09-19 09:00:39', '2026-10-23 06:12:51'),
(10, 'meet', '$2y$10$mYuuqm19FFPD8yX3vpjmIOJKF7lHPsQRkkpEzijVu6Wal/fkO9TNe', 'Meet', 'meetm5266@gmail.com', 'Doctor', 0, '2026-09-21 14:54:47', '2026-10-29 04:20:41'),
(14, 'meet10', '$2y$10$Sz8XracDdkCL1/1.5GvQEO90bjJBpZnOA1fAsOGLdD8t9bgED43ce', 'Meet', 'meetm10@gmail.com', 'Doctor', 0, '2026-09-21 14:59:03', '2026-10-23 06:12:51'),
(15, 'divyesh', '$2y$10$qeSAhPDjOqH6RuZNbSZxl.qXIoXs2yrpdYp8KoVj8pj6X60sJ1Agi', 'divyesh', '24bmiit008@gmail.com', 'Doctor', 0, '2026-09-23 06:25:13', '2026-10-29 04:20:31'),
(16, 'pal', '$2y$10$Heqh5xCuh982jd85uqqxaOoXeKFFMXcqKurbFCofSLAyaSv5HKH22', 'pal vaid', 'pal21@gmail.com', 'Receptionist', 0, '2026-09-23 07:54:15', '2026-10-23 06:12:51'),
(17, 'Karan Sharma', '$2y$10$lgKNqyg7THP7LiOXscDiF.7iiFlsWxwwB.I7WfNN4Dji1B0XxJg3a', 'Karan Sharma', 'assistantdoctor11@gmail.com', 'Assistant Doctor', 0, '2026-10-07 16:15:09', '2026-10-29 04:21:05'),
(18, 'sf', '$2y$10$nml7iDjVlvuI9462pThr7uHpmULeQvfJ07yRpCP1atymQUy/ODB5i', 'bfdbf', 'ooo@gmail.com', 'Receptionist', 0, '2026-10-08 06:30:46', '2026-10-23 06:12:51'),
(28, 'Dr. Varma', '$2y$10$zvXKSr8PtOXknYetx1ROg.sU4jeqFPmLWlUQ05ub9oyxWlBeSvwkG', 'Varma Shah', 'hetalmodi.hm70@gmail.com', 'Assistant Doctor', 0, '2026-10-08 09:38:11', '2026-10-23 06:12:51'),
(29, 'Dr. Verma', '$2y$10$k7rNWzFvA4HvjArQ4YLTcu2zIl.8jykWIjRk8e.XjerVeAsXUSE32', 'Verma Shah', 'doctor11@gmail.com', 'Doctor', 1, '2026-10-13 14:18:14', '2026-11-04 09:46:24'),
(30, 'Hetvi', '$2y$10$RaiKvHQgiPxS4ypNcprehewhQHxiGskix2WBt0qPmfYA8/Y0.SYCC', 'Hetvi Patel', 'hetvi12@gmail.com', 'Receptionist', 1, '2026-10-23 05:42:10', '2026-10-23 14:36:20'),
(31, 'Divyesh Patel', '$2y$10$uI.kjI/2E/oPNFM7xtTI7esud.KVmr/wXQrRxxgAmdy/fS8Oi92n2', 'Divyesh Patel', 'divyesh10@gmail.com', 'Assistant Doctor', 1, '2026-10-23 05:47:41', '2026-10-23 05:47:41'),
(32, 'Anirudh Apte', '$2y$10$bmlVOWik8cd/DkBz8P8woO8Fu6bupO1bMfL2VJHE5QzNU1dw.TmHa', 'Anirudh Apte', 'anirudhapte20@gmail.com', 'Doctor', 1, '2026-10-23 06:09:00', '2026-10-23 15:02:50'),
(33, 'raj', '$2y$10$5wRsSRb0zWjdGMPyLZZFe.ZXkbiax14Wf8rEMar9Nj8bxAfOJIoEK', 'raj patel', 'rajpatel@gmail.com', 'Receptionist', 1, '2026-10-29 06:32:58', '2026-10-29 06:32:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `visit_id` (`visit_id`);

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visit_id` (`visit_id`),
  ADD KEY `logged_by` (`logged_by`);

--
-- Indexes for table `consultation_prescriptions`
--
ALTER TABLE `consultation_prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visit_id` (`visit_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `consultation_id` (`consultation_id`);

--
-- Indexes for table `doctor_specialties`
--
ALTER TABLE `doctor_specialties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `inpatient_treatment_plans`
--
ALTER TABLE `inpatient_treatment_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admission_id` (`admission_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medical_documents`
--
ALTER TABLE `medical_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `visit_id` (`visit_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_uid` (`patient_uid`),
  ADD KEY `idx_patient_uid` (`patient_uid`),
  ADD KEY `idx_mobile` (`mobile_number`),
  ADD KEY `idx_name` (`full_name`);

--
-- Indexes for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `receptionist_id` (`receptionist_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `patient_vitals`
--
ALTER TABLE `patient_vitals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visit_id` (`visit_id`),
  ADD KEY `logged_by` (`logged_by`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `visit_id` (`visit_id`),
  ADD KEY `collected_by` (`collected_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=212;

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `consultation_prescriptions`
--
ALTER TABLE `consultation_prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctor_specialties`
--
ALTER TABLE `doctor_specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inpatient_treatment_plans`
--
ALTER TABLE `inpatient_treatment_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `medical_documents`
--
ALTER TABLE `medical_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `patient_vitals`
--
ALTER TABLE `patient_vitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admissions_ibfk_2` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `consultations`
--
ALTER TABLE `consultations`
  ADD CONSTRAINT `consultations_ibfk_1` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultations_ibfk_2` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `doctor_specialties`
--
ALTER TABLE `doctor_specialties`
  ADD CONSTRAINT `doctor_specialties_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_documents`
--
ALTER TABLE `medical_documents`
  ADD CONSTRAINT `medical_documents_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_documents_ibfk_2` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD CONSTRAINT `patient_visits_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_visits_ibfk_2` FOREIGN KEY (`receptionist_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `patient_visits_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `patient_vitals`
--
ALTER TABLE `patient_vitals`
  ADD CONSTRAINT `patient_vitals_ibfk_1` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_vitals_ibfk_2` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`collected_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
