-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 25, 2026 at 12:25 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_security_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `log_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`log_id`, `username`, `action_type`, `action`, `log_time`) VALUES
(1, 'admin', '', 'Added student: Ali', '2026-05-22 17:59:44'),
(2, 'admin', '', 'Edited student ID: 2', '2026-05-22 18:00:22'),
(3, 'admin', '', 'Logged into the system', '2026-05-24 09:25:42'),
(4, 'admin', '', 'Logged into the system', '2026-05-24 11:45:43'),
(5, 'admin', '', 'Logged into the system', '2026-05-24 12:06:57'),
(6, 'admin', '', 'Logged into the system', '2026-05-24 12:30:34'),
(7, 'admin', '', 'Added student: Rakesh', '2026-05-24 12:47:26'),
(8, 'admin', '', 'Logged into the system', '2026-05-24 13:14:42'),
(9, 'admin', '', 'Logged into the system', '2026-05-24 14:56:34'),
(10, 'admin', '', 'Logged into the system', '2026-05-24 15:06:55'),
(11, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 15:42:33'),
(12, 'admin', '', 'Logged into the system', '2026-05-24 15:42:33'),
(13, 'admin', '', 'Updated student: Rakesh', '2026-05-24 15:45:02'),
(14, 'admin', 'ADD', 'admin added student record for Azrul salji', '2026-05-24 15:45:51'),
(15, 'admin', '', 'admin updated student record for Azrul', '2026-05-24 15:51:05'),
(16, 'admin', 'UPDATE', 'admin updated student record for Azrul Salji', '2026-05-24 15:54:15'),
(17, 'admin', '', 'admin deleted student record for ', '2026-05-24 15:54:36'),
(18, 'admin', 'ADD', 'admin added student record for Azrul Salji', '2026-05-24 15:56:23'),
(19, 'admin', 'DELETE', 'admin deleted student record for ', '2026-05-24 15:58:20'),
(20, 'admin', 'ADD', 'admin added student record for Azrul Salji', '2026-05-24 16:00:18'),
(21, 'admin', 'DELETE', 'admin deleted student record for ', '2026-05-24 16:00:29'),
(22, 'admin', 'ADD', 'admin added student record for Azrul Salji', '2026-05-24 16:01:34'),
(23, 'admin', 'DELETE', 'admin deleted student record for Azrul Salji', '2026-05-24 16:01:43'),
(24, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:03:49'),
(25, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:03:56'),
(26, 'admin', '', 'Logged into the system', '2026-05-24 16:03:56'),
(27, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:07:12'),
(28, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:07:17'),
(29, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:07:17'),
(30, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:07:34'),
(31, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:07:41'),
(32, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:07:41'),
(33, 'admin', 'ADD', 'admin added student record for Azrul Salji', '2026-05-24 16:08:07'),
(34, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:08:15'),
(35, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:08:21'),
(36, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:08:21'),
(37, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:12:48'),
(38, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:12:53'),
(39, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:21:33'),
(40, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:21:50'),
(41, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:22:00'),
(42, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:22:10'),
(43, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 16:23:56'),
(44, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 16:24:55'),
(45, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 17:22:26'),
(46, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 17:22:33'),
(47, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 17:27:36'),
(48, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 17:27:41'),
(49, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 17:39:25'),
(50, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 17:39:27'),
(51, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-24 17:39:34'),
(52, 'staff1', 'UPDATE', 'staff1 updated student record for Azrul Salji', '2026-05-24 17:40:55'),
(53, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-24 17:41:11'),
(54, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 17:41:17'),
(55, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 18:00:10'),
(56, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 18:01:44'),
(57, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-24 18:01:49'),
(58, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-24 18:03:29'),
(59, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 18:03:35'),
(60, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-24 18:12:13'),
(61, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-24 18:12:18'),
(62, 'staff1', 'ADD', 'staff1 added student record for Bruno Fernandes', '2026-05-24 18:13:55'),
(63, 'staff1', 'UPDATE', 'staff1 updated student record for Azrul Salji', '2026-05-24 18:14:05'),
(64, 'staff1', 'UPDATE', 'staff1 updated student record for Rakesh', '2026-05-24 18:14:13'),
(65, 'staff1', 'UPDATE', 'staff1 updated student record for Ali', '2026-05-24 18:14:21'),
(66, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-24 18:14:31'),
(67, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-24 18:14:38'),
(68, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-25 04:47:25'),
(69, 'staff1', 'ADD', 'staff1 added student record for John Doe', '2026-05-25 04:58:49'),
(70, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-25 05:05:12'),
(71, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 05:05:22'),
(72, 'admin', 'DELETE', 'admin deleted student record for John Doe', '2026-05-25 05:06:51'),
(73, 'admin', 'ADD', 'admin added student record for Frank Doe', '2026-05-25 05:17:36'),
(74, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 05:30:27'),
(75, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 05:31:42'),
(76, 'admin', 'UPDATE', 'admin updated student record for Frank Doe', '2026-05-25 05:36:31'),
(77, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 05:38:15'),
(78, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 05:38:21'),
(79, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 05:39:02'),
(80, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-25 05:39:07'),
(81, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-25 06:22:38'),
(82, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 06:22:59'),
(83, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 06:23:52'),
(84, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-25 06:24:09'),
(85, 'staff1', 'UPDATE', 'staff1 updated student record for Frank Doe', '2026-05-25 06:24:43'),
(86, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-25 06:24:47'),
(87, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 06:24:59'),
(88, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 06:26:00'),
(89, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 09:20:10'),
(90, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 09:20:14'),
(91, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 09:36:23'),
(92, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 09:36:29'),
(93, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-25 09:36:34'),
(94, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 10:09:21'),
(95, 'admin', 'LOGOUT', 'admin logged out from the system.', '2026-05-25 10:10:49'),
(96, 'staff1', 'LOGIN', 'staff1 logged into the system.', '2026-05-25 10:10:58'),
(97, 'staff1', 'ADD', 'staff1 added student record for Amin Qasim', '2026-05-25 10:13:32'),
(98, 'staff1', 'LOGOUT', 'staff1 logged out from the system.', '2026-05-25 10:14:52'),
(99, 'admin', 'LOGIN', 'admin logged into the system.', '2026-05-25 10:17:37'),
(100, 'admin', 'DELETE', 'admin deleted student record for Amin Qasim', '2026-05-25 10:18:52');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `email`, `course`, `phone`) VALUES
(2, 'Ali', 'ali@gmail.com', 'Degree in Information Technology', '0123456789'),
(3, 'Rakesh', 'rakesh@gmail.com', 'Degree in Computer Science', '0122345678'),
(8, 'Azrul Salji', 'azrul@gmail.com', 'Degree in Computer Science', '0123444444'),
(9, 'Bruno Fernandes', 'bruno@gmail.com', 'Diploma in Creative Multimedia', '0132356789'),
(11, 'Frank Doe', 'frank@gmail.com', 'Degree in Computer Science', '01222222224');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(3, 'admin', '$2y$10$3JkXMGuV1l2nX9Y0TBHh3O6caAYbQ7ZNCfo6M8kTH1woWXt4VVjOm', 'admin'),
(4, 'staff1', '$2y$10$SdPyexr.q4Jy8YUiHrbrzuick7KNkU3vdcCtqMO2PmgVpnbkGY/9C', 'staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
