-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 05:01 PM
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
-- Database: `pm25_uk`
--
CREATE DATABASE IF NOT EXISTS `pm25_uk` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pm25_uk`;

-- --------------------------------------------------------

--
-- Table structure for table `bidang`
--

CREATE TABLE `bidang` (
  `bidang_id` int(11) NOT NULL,
  `nama_bidang` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bidang`
--

INSERT INTO `bidang` (`bidang_id`, `nama_bidang`) VALUES
(1, 'Software'),
(2, 'Hardware'),
(3, 'Jaringan');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance`
--

CREATE TABLE `maintenance` (
  `no_transaksi` varchar(5) NOT NULL,
  `pelanggan_id` varchar(6) NOT NULL,
  `tanggal_maintenance` date NOT NULL,
  `teknisi_id` varchar(6) NOT NULL,
  `keluhan` varchar(150) NOT NULL,
  `biaya_adm` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance`
--

INSERT INTO `maintenance` (`no_transaksi`, `pelanggan_id`, `tanggal_maintenance`, `teknisi_id`, `keluhan`, `biaya_adm`) VALUES
('TR001', 'PS.001', '2025-08-03', 'TK.001', 'File Corrupt', 125000),
('TR002', 'PS.002', '2025-08-04', 'TK.002', 'HDD Not Detected', 75000),
('TR003', 'PS.003', '2025-08-05', 'TK.003', 'Runtime Error', 90000);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `pelanggan_id` varchar(6) NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(15) NOT NULL,
  `alamat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`pelanggan_id`, `nama_pelanggan`, `tanggal_lahir`, `jenis_kelamin`, `alamat`) VALUES
('PS.001', 'Barata Yuda', '1980-08-13', 'Laki - laki', 'Jakarta'),
('PS.002', 'Indah Susanti', '2008-06-11', 'Perempuan', 'Jakarta'),
('PS.003', 'Kurniawan', '2015-03-17', 'Laki - laki', 'Jakarta');

-- --------------------------------------------------------

--
-- Table structure for table `teknisi`
--

CREATE TABLE `teknisi` (
  `teknisi_id` varchar(6) NOT NULL,
  `nama_teknisi` varchar(50) NOT NULL,
  `bidang_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teknisi`
--

INSERT INTO `teknisi` (`teknisi_id`, `nama_teknisi`, `bidang_id`) VALUES
('TK.001', 'ms. Ratna', 1),
('TK.002', 'mr. Rudy', 2),
('TK.003', 'mr. Joko', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bidang`
--
ALTER TABLE `bidang`
  ADD PRIMARY KEY (`bidang_id`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`no_transaksi`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`pelanggan_id`);

--
-- Indexes for table `teknisi`
--
ALTER TABLE `teknisi`
  ADD PRIMARY KEY (`teknisi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bidang`
--
ALTER TABLE `bidang`
  MODIFY `bidang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
