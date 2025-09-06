-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2024 at 10:39 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_buku` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` char(255) NOT NULL,
  `stok` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `penerbit_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `id_buku`, `kategori`, `nama`, `harga`, `stok`, `created_at`, `updated_at`, `penerbit_id`) VALUES
(5, 'K1002', 'keilmuan', 'Artifical Intelligence', '45.000', 60, '2024-04-04 00:34:01', '2024-04-04 00:42:08', 2),
(6, 'K2003', 'keilmuan', 'Autocad 3 Dimensi', '40.000', 25, '2024-04-04 00:43:00', '2024-04-04 00:43:30', 2),
(7, 'B1001', 'Bisnis', 'Bisnis 0nline', '75.000', 9, '2024-04-04 00:44:10', '2024-04-04 00:44:10', 2),
(8, 'K3004', 'keilmuan', 'Cloud Computing Technology', '85.000', 15, '2024-04-04 00:45:13', '2024-04-04 00:45:13', 2),
(9, 'B1002', 'Bisnis', 'Etika Bisnis dan Tanggung jawab Sosial', '67.500', 20, '2024-04-04 00:46:43', '2024-04-04 00:46:43', 2),
(10, 'N1001', 'Novel', 'Cahaya Di Penjuru Hati', '68.000', 10, '2024-04-04 00:47:44', '2024-04-04 00:52:35', 3),
(11, 'N1002', 'Novel', 'Aku Ingin Cerita', '48.000', 12, '2024-04-04 00:53:24', '2024-04-04 00:53:24', 4),
(12, '12HU', 'Novel', 'Andi offset', '50.000', 60, '2024-04-04 01:35:10', '2024-04-04 01:35:10', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_penerbit_id_foreign` (`penerbit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_penerbit_id_foreign` FOREIGN KEY (`penerbit_id`) REFERENCES `penerbit` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
