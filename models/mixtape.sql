-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 01:34 AM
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
-- Database: `mixtape`
--

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id_song` int(11) NOT NULL,
  `cover` blob NOT NULL,
  `judul` varchar(100) NOT NULL,
  `penyanyi` varchar(100) NOT NULL,
  `album` varchar(100) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `tanggal_rilis` date DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `spotify_link` varchar(255) DEFAULT NULL,
  `lirik` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`id_song`, `cover`, `judul`, `penyanyi`, `album`, `tahun`, `tanggal_rilis`, `kategori`, `spotify_link`, `lirik`, `created_at`) VALUES
(3, 0x736576656e7465656e2e6a666966, 'sonogong', 'Seventeen', NULL, '2023', '2023-10-28', 'Lainnya', NULL, NULL, '2025-10-27 19:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `email`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin@bnsp.com', 'admin', '$2y$10$zq7gVb1t5hlyL3.VtR99y.Oc5WeRlvQSTCZgzP54Iu0D6YtIKZfTi', 'admin', '2025-10-27 18:12:12'),
(2, 'user2@gmail.com', 'Horanghae', '7teen123', 'client', '2025-10-27 18:19:35'),
(3, '', 'Destiana', '$2y$10$jxWi5u60isY5N/zIRdK0.exHJScFqrMQZcvpNoXHHHKTiPOA0CdXG', 'admin', '2025-10-27 18:36:41'),
(7, 'user5@gmail.com', 'scoupes', '$2y$10$8SyLSPY8whwtMtFsKnxKfeOgPn.4oS4Q93N537bL2wWltcNdmUhOa', 'client', '2025-10-27 22:51:41'),
(8, 'user7@gmail.com', 'Woozi', '$2y$10$gZOg9bhI9QN8ZXuo.rJU9uO.wVkRfhdbwum2IGFeIKvdiiL5eTsWK', 'client', '2025-10-27 22:52:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id_song`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `id_song` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
