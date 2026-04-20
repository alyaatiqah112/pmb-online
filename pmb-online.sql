-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 20, 2026 at 01:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pmb-online`
--

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` int NOT NULL,
  `pertanyaan` text,
  `pil_a` varchar(255) DEFAULT NULL,
  `pil_b` varchar(255) DEFAULT NULL,
  `pil_c` varchar(255) DEFAULT NULL,
  `pil_d` varchar(255) DEFAULT NULL,
  `kunci` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `pertanyaan`, `pil_a`, `pil_b`, `pil_c`, `pil_d`, `kunci`) VALUES
(1, 'Berapa Jumlah Kaki Manusia', '12', '2', '12', '4', 'b'),
(2, 'bagaimana jika anda tidak diterima di kampus ini?', 'malas', 'busuk', 'gila', 'waras', 'a'),
(3, 'Kenapa adam bisa turun ke bumi?', 'Karena Tuhan berkehendak', 'disuruh setan', 'Gabut aja', 'Karena makan buah Khuldi', 'd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `no_tes` varchar(20) DEFAULT NULL,
  `nilai_tes` int DEFAULT '0',
  `status_lulus` enum('menunggu','lulus','tidak lulus') DEFAULT 'menunggu',
  `nim` varchar(20) DEFAULT NULL,
  `alamat` text,
  `ttl` varchar(100) DEFAULT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `jurusan_lama` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `pilihan_prodi` varchar(100) DEFAULT NULL,
  `jawaban_benar` int DEFAULT '0',
  `jawaban_salah` int DEFAULT '0',
  `total_soal` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `no_tes`, `nilai_tes`, `status_lulus`, `nim`, `alamat`, `ttl`, `asal_sekolah`, `jurusan_lama`, `no_hp`, `pilihan_prodi`, `jawaban_benar`, `jawaban_salah`, `total_soal`) VALUES
(2, 'admin', 'admin@gmail.com', '$2y$10$ATP7x/98oRHK3g1SfJN4MOh1LV0BRhiW7lVyCh0d13ylPWOXdzBkG', 'admin', '', 0, 'menunggu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0),
(9, 'Rasya Nouval Nugraha', 'rasyanouval45@gmail.com', '$2y$10$32YOzdLrZ/1Sxk3jsNJJMuTUvqyVeXnX3yl4bqLWcWhfopVv.5uSW', 'user', 'TES-9179', 0, 'menunggu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0),
(10, 'aca', 'aca@gmail.com', '$2y$10$Khc0mcmNJu8RCbahNYXwBOAxYZR1Pc7MIJ/M7N.kxG3KKzbpRGH.y', 'user', 'TES-1042', 100, 'lulus', '2026106', 'Rasya Nouval Nugraha', 'Jakarta 16 November 2006', 'SMK Negeri 65 Jakarta', 'RPL', '081511927805', 'Informatika', 0, 0, 0),
(11, 'alya', 'alya@gmail.com', '$2y$10$CPntL6x4Uem9cDFl51Z9BudEKAKhfOx4jVD6IekYHloJtNUYD/WWK', 'user', 'TES-1638', 67, 'tidak lulus', NULL, 'Alya Atiqah', 'Jakarta 12 April 2007', 'SMK Negeri 65 Jakarta', 'Rekayasa Perangkat Lunak', '088212348987', 'Informatika', 0, 0, 0),
(12, 'aileen', 'aileen@yahoo.com', '$2y$10$9qqFK/FbrHWv0p2eM5c1Beg/tD3wOCW.zbKDlZDCHD.jjahsLh0Wu', 'user', 'TES-6181', 100, 'lulus', '20262406', NULL, NULL, NULL, NULL, NULL, NULL, 3, 0, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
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
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
