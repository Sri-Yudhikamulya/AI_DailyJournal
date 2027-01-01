-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 01, 2027 at 02:51 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webdailyjournal`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_log`
--

CREATE TABLE `ai_log` (
  `id` int NOT NULL,
  `article_id` int NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ai_log`
--

INSERT INTO `ai_log` (`id`, `article_id`, `pesan`, `waktu`) VALUES
(1, 24, 'Format terjemahan tidak sesuai', '2027-01-01 11:33:21'),
(2, 24, 'Format terjemahan tidak sesuai', '2027-01-01 13:46:26');

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int NOT NULL,
  `judul` text,
  `isi` text,
  `gambar` text,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `status_privasi` varchar(20) NOT NULL DEFAULT 'belum',
  `temuan` text,
  `judul_en` text,
  `isi_en` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`, `status_privasi`, `temuan`, `judul_en`, `isi_en`) VALUES
(1, 'Perpustakaan kampus', 'qwertyuiopasdfghjklzxcvbnm', 'foto2.jpeg', NULL, 'admin', 'disetujui', '[]', 'Campus Library', 'qwertyuiopasdfghjklzxcvbnm'),
(2, 'Ruang kelas', 'qwertyuiopasdfghjklzxcvbnm', 'foto3.jpeg', NULL, 'admin', 'disetujui', NULL, NULL, NULL),
(3, 'Kelompok Belajar', 'qwertyuiopasdfghjklzxcvbnm', 'foto4.jpeg', NULL, 'admin', 'disetujui', NULL, NULL, NULL),
(4, 'auditorium', 'qwertyuiopasdfghjklzxcvbnm', 'foto5.jpeg', NULL, 'admin', 'disetujui', NULL, NULL, NULL),
(22, 'Taman', 'qwertyuiopasdfghjklzxcvbnm', 'foto6.jpeg', NULL, 'admin', 'disetujui', NULL, NULL, NULL),
(24, 'saya suka cwk', 'awidauhwfiAWhfbjhefaf', '2026121605590550654.jpg', '2026-12-16 05:59:05', 'Admin', 'aman', '[]', NULL, NULL),
(25, 'akusukabakso@gmail.com', 'No WA : 085374885762', '2027010111250590630.jpg', '2027-01-01 11:25:05', 'Admin', 'perlu_review', '[{\"jenis\":\"Nomor HP\",\"kutipan\":\"085374885762\",\"saran\":\"Hapus atau samarkan.\"},{\"jenis\":\"Email\",\"kutipan\":\"akusukabakso@gmail.com\",\"saran\":\"Hapus atau samarkan.\"}]', NULL, NULL),
(26, 'saya mau ke taman dan naik buroq', 'fever dream at its finest', '2027010111365276452.jpg', '2027-01-01 11:36:52', 'Admin', 'aman', '[]', 'I want to go to the park and ride Buraq', 'fever dream at its finest');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` text,
  `foto` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'Admin', 'e10adc3949ba59abbe56e057f20f883e', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_log`
--
ALTER TABLE `ai_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_log`
--
ALTER TABLE `ai_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
