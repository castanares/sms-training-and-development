-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 12:27 PM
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
-- Database: `training_and_development`
--

-- --------------------------------------------------------

--
-- Table structure for table `training_enrollments`
--

CREATE TABLE `training_enrollments` (
  `id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('enrolled','completed') DEFAULT 'enrolled',
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `progress` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_enrollments`
--

INSERT INTO `training_enrollments` (`id`, `training_id`, `user_id`, `status`, `enrolled_at`, `progress`) VALUES
(1, 4, 9, 'enrolled', '2025-09-09 06:46:50', 0),
(6, 6, 9, 'enrolled', '2025-09-09 07:30:45', 0),
(31, 3, 9, 'enrolled', '2025-09-09 07:44:22', 0),
(33, 4, 10, 'enrolled', '2025-09-09 07:57:24', 0),
(34, 3, 10, 'enrolled', '2025-09-09 08:08:05', 0);

-- --------------------------------------------------------

--
-- Table structure for table `training_programs`
--

CREATE TABLE `training_programs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_programs`
--

INSERT INTO `training_programs` (`id`, `name`, `start_date`, `end_date`, `capacity`, `created_at`) VALUES
(3, 'Leadership', '2025-09-17', '2025-09-27', 45, '2025-09-09 02:33:39'),
(4, 'Communnication', '2025-09-09', '2025-09-10', 900, '2025-09-09 02:36:32'),
(6, 'Technical Skills', '2025-09-09', '2025-09-10', 50, '2025-09-09 06:14:12'),
(7, 'Team building', '2025-09-10', '2025-09-09', 10, '2025-09-09 08:19:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `position`, `department`, `role`, `avatar`, `created_at`) VALUES
(8, 'John', 'Doe', 'john.doe@example.com', '12345678910', '$2y$10$HQIDl89xBeJSoA.85SPZK./pJKlYE/ZgL.koHbewalHo3pqiQKf6.', 'Absolute ', 'IT-Department', 'Admin', '../../uploads/avatars/1757413312_images (2).jfif', '2025-09-09 03:48:26'),
(9, 'Jane', 'Smith', 'jane.smith@example.com', '', '$2y$10$xF8ToJiqyu9g1BA14Avf3.SdUF.t/VOi3fV81FQSUoq22XvL6USIG', '', '', 'Employee', '../../uploads/avatars/1757413449_images (3).jfif', '2025-09-09 04:08:53'),
(10, 'maria', 'labuo', 'maria@gmail.com', '123456789123', '$2y$10$tJBBondudj64EeCaTOB.nO.tAHbmdWUFQk9vPBgfiBBpcl6XcScuq', 'Student', 'IT-Department', 'Employee', '../../uploads/avatars/1757396687_images (1).jfif', '2025-09-09 04:13:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`training_id`,`user_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `training_programs`
--
ALTER TABLE `training_programs`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `training_programs`
--
ALTER TABLE `training_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `training_enrollments`
--
ALTER TABLE `training_enrollments`
  ADD CONSTRAINT `fk_training` FOREIGN KEY (`training_id`) REFERENCES `training_programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
