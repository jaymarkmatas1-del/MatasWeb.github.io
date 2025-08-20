-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2025 at 08:12 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, 'jaymark', 'jaymark1@gmail.com', 'to barangay mambaling', 'i like this website i always updated', '2025-04-07 04:52:19'),
(2, 'jaymark', 'jaymark1@gmail.com', 'to barangay mambaling', 'i like this website i always updated', '2025-04-07 04:53:41'),
(3, 'jaymark', 'jaymark1@gmail.com', 'hellow world', 'hi', '2025-04-07 04:54:05'),
(4, 'jaymark', 'jaymark1@gmail.com', 'hellow world', 'hi', '2025-04-07 04:55:59'),
(5, 'jaymark', 'jaymark1@gmail.com', 'hellow world', 'hi', '2025-04-07 04:56:39'),
(6, 'jaymark', 'jaymark1@gmail.com', 'hellow world', 'hi', '2025-04-07 04:58:10'),
(7, 'jaymark', 'j@gmai.com', 'wala lang', 'asdadasd', '2025-04-07 06:02:13');

-- --------------------------------------------------------

--
-- Table structure for table `form_submissions`
--

CREATE TABLE `form_submissions` (
  `feature_type` varchar(255) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `id` int(11) NOT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form_submissions`
--

INSERT INTO `form_submissions` (`feature_type`, `user_name`, `email`, `phone`, `message`, `id`, `event_date`, `event_time`, `created_at`) VALUES
('', 'sdas', 'jay@gmail.com', '123456789', 'dasdas', 1, NULL, NULL, '2025-04-07 03:33:59'),
('', 'jaymark1', 'jaymarkmatas1@gmail.com', '098642487731', 'pa apil ko ', 2, NULL, NULL, '2025-04-07 03:33:59'),
('', 'matas', 'jaymarkmatas1@gmail.com', '123456789', 'jajdasd', 3, NULL, NULL, '2025-04-07 03:33:59'),
('', 'matas', 'jaymarkmatas1@gmail.com', '123456789', 'jajdasd', 4, NULL, NULL, '2025-04-07 03:33:59'),
('', 'matas', 'jaymarkmatas1@gmail.com', '123456789', 'jajdasd', 5, NULL, NULL, '2025-04-07 03:33:59'),
('Medical Mission', 'jaymark1', 'jaymark1@gmail.com', '123456789', '', 6, NULL, NULL, '2025-04-07 03:33:59'),
('Event', 'jaymark', 'jaymark1@gmail.com', '123456789', '', 7, NULL, NULL, '2025-04-07 03:33:59'),
('Event', 'jaymark', 'jaymark1@gmail.com', '123456789', '', 8, NULL, NULL, '2025-04-07 03:34:05'),
('Event', 'tas', 'tas@gmail.com', '123456789', 'asdda', 9, NULL, NULL, '2025-04-07 03:34:33'),
('Event', 'tas', 'tas@gmail.com', '123456789', 'asdda', 10, NULL, NULL, '2025-04-07 03:37:07'),
('Event', 'tas', 'tas@gmail.com', '123456789', 'asdda', 11, NULL, NULL, '2025-04-07 03:42:17'),
('Event', 'jaymnark', 'ja@gmail.com', '123456789', 'aklsda', 12, NULL, NULL, '2025-04-07 06:01:41');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_requests`
--

CREATE TABLE `password_reset_requests` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `reset_token` varchar(32) NOT NULL,
  `reset_token_expiry` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_requests`
--

INSERT INTO `password_reset_requests` (`id`, `email`, `reset_token`, `reset_token_expiry`, `created_at`) VALUES
(1, 'edcilmatas1@gmail.com', '1ded94d2ccd4e3e9ec5eb58a99a34a2c', '2025-04-03 11:41:49', '2025-04-03 08:41:49'),
(2, 'edcilmatas1@gmail.com', '1fd9e384c6ec04f73f3073b3d07ab2a8', '2025-04-03 11:42:09', '2025-04-03 08:42:09'),
(6, 'edcilmatas1@gmail.com', 'bd9c403985baa7d268dc2b9cf7b7ec30', '2025-04-03 11:48:26', '2025-04-03 08:48:26'),
(7, 'edcilmatas1@gmail.com', '5adc1bf8285868bf17c1788a90e2949c', '2025-04-03 11:49:34', '2025-04-03 08:49:34'),
(8, 'may1@gmail.com', '1f99d8a40d213585cabca561d87552e6', '2025-04-03 11:52:04', '2025-04-03 08:52:04');

-- --------------------------------------------------------

--
-- Table structure for table `tokenss`
--

CREATE TABLE `tokenss` (
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `revoked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Lastname` varchar(50) DEFAULT NULL,
  `Firstname` varchar(50) DEFAULT NULL,
  `phone` int(11) DEFAULT NULL,
  `created_at` date DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT 'uploads/default.png',
  `reset_code` varchar(255) DEFAULT NULL,
  `reset_code_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `Lastname`, `Firstname`, `phone`, `created_at`, `profile_image`, `reset_code`, `reset_code_expiry`) VALUES
(3, 'jaymark1', 'jaymarkmatas1@gmail.com', '$2y$10$yDcvROx9vWhaEpJdyaG6J.VVyweZmqRh3MadhReAlSp8rJlqc6UWO', 'matas', 'jaymark', 142588, NULL, 'uploads/img_67f362884d8c68.79282152.jpg', '719042', '2025-04-03 10:36:37'),
(4, 'jay1', 'jay@gmail.com', '$2y$10$ojHjiIF7Go.hN4Xo09FiJuxc7BCPhfC3DBrxKxE02K6qIVbGGtiAS', 'mark', 'jay', 123456789, '2025-04-02', 'uploads/img_67ee2aeef31b42.91902791.jpg', NULL, NULL),
(5, 'kads1', 'kadongskie1@gmail.com', '$2y$10$pONMrD/uIxUhimpomITVP.0KnvDF0uwwNsz0uE4OHn7UM.HXdB7Xu', 'kads', 'kadongs', 123456789, '2025-04-03', 'uploads/default.png', NULL, NULL),
(6, 'eyy1', 'ey@gmail.com', '$2y$10$Lq4Gp8F0WEHDVGwoa4dAG.tetUjNJ7TaCSq8yGWyQDGg3NX79x6Mm', 'eey ', 'eyy', 855435198, '2025-04-03', 'uploads/img_67ee2da20d00b2.38034207.jpg', NULL, NULL),
(7, 'tan1', 'jaymark@gmail.com', '$2y$10$wPhYv0YW/oFJ5z18AtBWyue1/drh1a1Dbfaf7O3k2EAg6hCfUUtwG', 'mark', 'jay', 986424877, '2025-04-03', 'uploads/img_67ee362d64abf1.33466781.jpg', NULL, NULL),
(8, 'lance1', 'edcilmatas1@gmail.com', '$2y$10$UoCnUMSHad1jmZ.Ohqnm0OwV8eNdBW.IujSa2/bYHUkamqyqIUZMy', 'lance', 'lance', 123456789, '2025-04-03', 'uploads/default.png', NULL, NULL),
(9, 'may1', 'may1@gmail.com', '$2y$10$XFTojaYPqq6/Erk3AqNogeurnAZXCTqVzS/.0tjYyu8wnMsBiqg0u', 'may', 'may', 123456789, '2025-04-03', 'uploads/default.png', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `form_submissions`
--
ALTER TABLE `form_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
