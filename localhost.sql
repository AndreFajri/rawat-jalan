-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 07, 2026 at 04:13 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rawat_jalan_db`
--
CREATE DATABASE IF NOT EXISTS `rawat_jalan_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `rawat_jalan_db`;

-- --------------------------------------------------------

--
-- Table structure for table `asesmen`
--

CREATE TABLE `asesmen` (
  `id_asesmen` int NOT NULL,
  `id_kunjungan` int NOT NULL,
  `keluhan_utama` text NOT NULL,
  `tekanan_darah` varchar(20) NOT NULL,
  `suhu_tubuh` decimal(4,1) NOT NULL,
  `berat_badan` decimal(5,2) NOT NULL,
  `diagnosis_awal` varchar(150) NOT NULL,
  `tindakan_terapi` text NOT NULL,
  `catatan_dokter` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `asesmen`
--

INSERT INTO `asesmen` (`id_asesmen`, `id_kunjungan`, `keluhan_utama`, `tekanan_darah`, `suhu_tubuh`, `berat_badan`, `diagnosis_awal`, `tindakan_terapi`, `catatan_dokter`, `created_at`) VALUES
(1, 1, 'Demam dan sakit kepala sejak dua hari lalu', '120/80', 38.2, 65.50, 'Demam akut', 'Pemberian obat penurun panas dan istirahat cukup', 'Pasien disarankan kontrol kembali jika demam tidak turun dalam 3 hari', '2026-05-07 03:50:42'),
(2, 4, 'Ngilu di gigi geraham', '130/80', 35.0, 85.00, 'Gigi berlubang', 'Cabut giginya', 'Pasien disarankan untuk menggosok gigi 4x sehari', '2026-05-07 04:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id_kunjungan` int NOT NULL,
  `id_pasien` int NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `poli_tujuan` varchar(100) NOT NULL,
  `dokter` varchar(100) NOT NULL,
  `jenis_pembayaran` varchar(50) NOT NULL,
  `status` enum('Terdaftar','Sudah Asesmen','Batal') DEFAULT 'Terdaftar',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kunjungan`
--

INSERT INTO `kunjungan` (`id_kunjungan`, `id_pasien`, `tanggal_kunjungan`, `poli_tujuan`, `dokter`, `jenis_pembayaran`, `status`, `created_at`) VALUES
(1, 1, '2026-05-07', 'Poli Umum', 'dr. Andi Pratama', 'BPJS', 'Sudah Asesmen', '2026-05-07 03:50:42'),
(2, 2, '2026-05-07', 'Poli Gigi', 'drg. Rina Marlina', 'Umum', 'Terdaftar', '2026-05-07 03:50:42'),
(3, 3, '2026-05-08', 'Poli Anak', 'dr. Dimas Saputra', 'Asuransi', 'Batal', '2026-05-07 03:50:42'),
(4, 4, '2026-05-06', 'Poli Gigi', 'dr. Charles', 'Umum', 'Sudah Asesmen', '2026-05-07 04:02:11');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama_pasien`, `tanggal_lahir`, `jenis_kelamin`, `no_hp`, `alamat`, `created_at`) VALUES
(1, 'Ahmad Fauzi', '1990-05-12', 'Laki-laki', '081234567890', 'Jl. Merdeka No. 10', '2026-05-07 03:50:42'),
(2, 'Siti Aminah', '1988-09-21', 'Perempuan', '082112223333', 'Jl. Anggrek No. 5', '2026-05-07 03:50:42'),
(3, 'Budi Santoso', '1975-01-30', 'Laki-laki', '085233334444', 'Jl. Melati No. 8', '2026-05-07 03:50:42'),
(4, 'Andre Fajri Ananda', '2001-05-27', 'Laki-laki', '082284667317', 'Komplek Damai Langgeng Blok 1-1 No.23', '2026-05-07 04:02:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asesmen`
--
ALTER TABLE `asesmen`
  ADD PRIMARY KEY (`id_asesmen`),
  ADD KEY `id_kunjungan` (`id_kunjungan`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id_kunjungan`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asesmen`
--
ALTER TABLE `asesmen`
  MODIFY `id_asesmen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id_kunjungan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `asesmen`
--
ALTER TABLE `asesmen`
  ADD CONSTRAINT `asesmen_ibfk_1` FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`) ON DELETE CASCADE;

--
-- Constraints for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD CONSTRAINT `kunjungan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
