-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 04:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `seahealth_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `test_history`
--

CREATE TABLE `test_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `test_type` varchar(50) NOT NULL,
  `score` int(11) NOT NULL,
  `result_label` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_history`
--

INSERT INTO `test_history` (`id`, `user_id`, `test_type`, `score`, `result_label`, `created_at`) VALUES
(1, 1, 'phq9', 22, 'Depresi Berat', '2026-01-05 15:17:23'),
(2, 1, 'rage', 59, 'Teriak Lantang', '2026-01-05 15:19:08'),
(3, 1, 'rage', 89, 'PECAH!!', '2026-01-05 15:45:55'),
(4, 1, 'rage', 42, 'Teriak Lantang', '2026-01-05 15:46:13'),
(5, 1, 'rage', 100, 'PECAH!!', '2026-01-05 15:46:19'),
(6, 1, 'rage', 50, 'Teriak Lantang', '2026-01-05 16:05:13'),
(7, 1, 'rage', 11, 'Malu-malu', '2026-01-05 16:08:09'),
(8, 1, 'gad7', 12, 'Kecemasan Sedang', '2026-01-05 16:08:30'),
(9, 4, 'rage', 61, 'Teriak Lantang', '2026-01-07 15:21:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `created_at`) VALUES
(1, 'oncu@gmail.com', '$2y$10$2Z0Saioj9A0c4ZgJXTM4V.g42fULG3mge5pJ47Fs9/kdiC2AlJFV6', NULL, '2026-01-05 15:04:32'),
(2, 'eruin@gmail.com', '$2y$10$phRh1FozCa4o2bbhQdRxM.4dGGLtzeaN1mEdl43Jnb.y7cMdSw/tO', NULL, '2026-01-05 15:45:08'),
(3, 'david@gmail.com', '$2y$10$1StlQIJIdabDQ27VGhPBeOJczLyK6NMU9ZT13YhtIgrwyVHoYmL.e', NULL, '2026-01-05 16:09:02'),
(4, 'mgsmfr@gmail.com', '$2y$10$5aS9EZ1loOxg21ndxWOuC.f.1xHakUMez52p/PgUzewtyGmTG0drm', 'Eruin Santonon', '2026-01-07 15:19:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `test_history`
--
ALTER TABLE `test_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `test_history`
--
ALTER TABLE `test_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `test_history`
--
ALTER TABLE `test_history`
  ADD CONSTRAINT `test_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
