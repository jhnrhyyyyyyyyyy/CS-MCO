-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 07:47 AM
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
-- Database: `consultation_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` enum('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `student_id`, `faculty_id`, `start_datetime`, `end_datetime`, `status`, `notes`, `created_at`) VALUES
(1, 1, 3, '2025-11-18 07:30:00', '2025-11-18 08:00:00', 'cancelled', 'MCO', '2025-11-13 22:23:13'),
(2, 1, 6, '2025-11-17 11:00:00', '2025-11-17 11:30:00', 'cancelled', 'csdcs', '2025-11-13 22:23:28'),
(3, 1, 3, '2025-11-20 08:30:00', '2025-11-20 09:00:00', 'approved', 'zdfb', '2025-11-13 22:24:07'),
(4, 11, 3, '2025-11-20 08:00:00', '2025-11-20 08:30:00', 'cancelled', 'rghfg', '2025-11-13 22:38:42'),
(5, 11, 5, '2025-11-19 10:30:00', '2025-11-19 11:00:00', 'pending', 'MCO', '2025-11-13 22:39:08'),
(6, 11, 3, '2025-11-18 08:30:00', '2025-11-18 09:00:00', 'cancelled', 'MCO', '2025-11-13 22:39:26'),
(7, 13, 3, '2025-11-18 08:00:00', '2025-11-18 08:30:00', 'approved', 'dfs', '2025-11-13 22:39:53'),
(8, 13, 3, '2025-11-20 07:30:00', '2025-11-20 08:00:00', 'cancelled', 'dvd', '2025-11-13 22:40:07'),
(9, 14, 3, '2025-11-18 08:30:00', '2025-11-18 09:00:00', 'cancelled', '', '2025-11-13 22:43:22'),
(10, 14, 5, '2025-11-18 09:00:00', '2025-11-18 09:30:00', 'cancelled', '', '2025-11-13 22:43:28'),
(11, 14, 3, '2025-11-20 08:00:00', '2025-11-20 08:30:00', 'approved', '', '2025-11-13 22:43:35'),
(12, 14, 4, '2025-11-14 08:00:00', '2025-11-14 08:30:00', 'cancelled', '', '2025-11-13 22:43:50'),
(13, 14, 6, '2025-11-17 10:00:00', '2025-11-17 10:30:00', 'cancelled', '', '2025-11-13 22:44:00'),
(14, 14, 3, '2025-11-20 07:30:00', '2025-11-20 08:00:00', 'cancelled', '', '2025-11-13 22:46:31'),
(15, 14, 9, '2025-11-19 15:00:00', '2025-11-19 15:30:00', 'cancelled', '', '2025-11-13 23:08:40'),
(16, 14, 8, '2025-11-24 14:00:00', '2025-11-24 14:30:00', 'cancelled', '', '2025-11-17 09:01:55'),
(17, 14, 3, '2025-11-18 07:30:00', '2025-11-18 08:00:00', 'cancelled', '', '2025-11-17 11:37:49'),
(18, 14, 3, '2025-11-20 07:30:00', '2025-11-20 08:00:00', 'cancelled', '', '2025-11-17 11:38:03'),
(19, 14, 8, '2025-11-24 14:00:00', '2025-11-24 14:30:00', 'pending', '', '2025-11-17 22:19:42'),
(20, 14, 9, '2025-11-24 15:00:00', '2025-11-24 15:30:00', 'pending', '', '2025-11-17 22:19:47'),
(21, 14, 10, '2025-11-24 16:00:00', '2025-11-24 16:30:00', 'pending', '', '2025-11-17 22:19:54'),
(22, 14, 6, '2025-11-24 10:00:00', '2025-11-24 10:30:00', 'cancelled', '', '2025-11-17 22:19:59'),
(23, 14, 7, '2025-11-24 13:00:00', '2025-11-24 13:30:00', 'pending', '', '2025-11-17 22:20:04');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_availability`
--

CREATE TABLE `faculty_availability` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_duration` int(11) NOT NULL DEFAULT 30,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_availability`
--

INSERT INTO `faculty_availability` (`id`, `faculty_id`, `subject`, `day_of_week`, `start_time`, `end_time`, `slot_duration`, `created_at`) VALUES
(1, 3, 'Software Engineering', 2, '07:30:00', '09:00:00', 30, '2025-11-13 22:20:56'),
(2, 3, 'Software Engineering', 4, '07:30:00', '09:00:00', 30, '2025-11-13 22:20:56'),
(3, 4, 'Networks and Communications', 1, '08:00:00', '09:00:00', 30, '2025-11-13 22:20:56'),
(4, 4, 'Networks and Communications', 5, '08:00:00', '09:00:00', 30, '2025-11-13 22:20:56'),
(5, 5, 'Operating Systems', 2, '09:00:00', '10:00:00', 30, '2025-11-13 22:20:56'),
(6, 5, 'Operating Systems', 4, '09:00:00', '10:00:00', 30, '2025-11-13 22:20:56'),
(7, 6, 'Programming Languages', 1, '10:00:00', '12:00:00', 30, '2025-11-13 22:20:56'),
(8, 5, 'Operating Systems', 3, '10:00:00', '12:00:00', 30, '2025-11-13 22:20:56'),
(9, 6, 'Programming Languages', 5, '10:00:00', '12:00:00', 30, '2025-11-13 22:20:56'),
(10, 7, 'Communication Effectively', 1, '13:00:00', '14:00:00', 30, '2025-11-13 23:07:14'),
(11, 7, 'Communication Effectively', 3, '13:00:00', '14:00:00', 30, '2025-11-13 23:07:14'),
(12, 7, 'Communication Effectively', 5, '13:00:00', '14:00:00', 30, '2025-11-13 23:07:14'),
(13, 8, 'Automata Theory', 1, '14:00:00', '15:00:00', 30, '2025-11-13 23:07:15'),
(14, 8, 'Automata Theory', 3, '14:00:00', '15:00:00', 30, '2025-11-13 23:07:15'),
(15, 8, 'Automata Theory', 5, '14:00:00', '15:00:00', 30, '2025-11-13 23:07:15'),
(16, 9, 'Computational Science', 1, '15:00:00', '16:00:00', 30, '2025-11-13 23:07:15'),
(17, 9, 'Computational Science', 3, '15:00:00', '16:00:00', 30, '2025-11-13 23:07:15'),
(18, 9, 'Computational Science', 5, '15:00:00', '16:00:00', 30, '2025-11-13 23:07:15'),
(19, 10, 'Quantitative Method', 1, '16:00:00', '17:00:00', 30, '2025-11-13 23:07:15'),
(20, 10, 'Quantitative Method', 3, '16:00:00', '17:00:00', 30, '2025-11-13 23:07:15'),
(21, 10, 'Quantitative Method', 5, '16:00:00', '17:00:00', 30, '2025-11-13 23:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('student','faculty') NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `password`) VALUES
(1, 'alexa', 'alexagazo@gmail.com', 'student', '1123'),
(3, 'Helen Valdez', 'helen.valdez@faculty.local', 'faculty', 'password123'),
(4, 'Harold Cabatic', 'harold.cabatic@faculty.local', 'faculty', 'password123'),
(5, 'Cliff Owen Pascua', 'cliff.pascua@faculty.local', 'faculty', 'password123'),
(6, 'Ninia Dumling', 'ninia.dumling@faculty.local', 'faculty', 'password123'),
(7, 'Clarisse Sunio', 'clarisse.sunio@faculty.local', 'faculty', 'password123'),
(8, 'Rosemarie Lee', 'rosemarie.lee@faculty.local', 'faculty', 'password123'),
(9, 'Harvie Virocel', 'harvie.virocel@faculty.local', 'faculty', 'password123'),
(10, 'Arjay Gacula', 'arjay.gacula@faculty.local', 'faculty', 'password123'),
(11, 'mj', 'mj@gmail.com', 'student', '1123'),
(12, 'cassy', 'cassy@gmail.com', 'student', '1123'),
(13, 'valorie', 'valorie@gmail.com', 'student', '1123'),
(14, 'John Rhay Domingo', 'jhnrhyyyyyyyyy@gmail.com', 'student', '1123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_availability`
--
ALTER TABLE `faculty_availability`
  ADD CONSTRAINT `faculty_availability_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
