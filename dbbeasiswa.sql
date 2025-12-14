-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 01:29 PM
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
-- Database: `dbbeasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `idkriteria` int(11) NOT NULL,
  `nama_kriteria` varchar(50) DEFAULT NULL,
  `sifat` enum('benefit','cost') DEFAULT NULL,
  `bobot` decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`idkriteria`, `nama_kriteria`, `sifat`, `bobot`) VALUES
(1, 'Pendapatan Orang Tua', 'cost', 0.40),
(2, 'IPK', 'benefit', 0.35),
(3, 'Jumlah Saudara', 'benefit', 0.25);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `alamat` varchar(150) DEFAULT NULL,
  `telp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama_mahasiswa`, `alamat`, `telp`) VALUES
('2023001', 'Adit Pratama', 'Bandung', '081234001'),
('2023002', 'Bella Sari', 'Bandung', '081234002'),
('2023003', 'Candra Putra', 'Bekasi', '081234003'),
('2023004', 'Dwi Anggraini', 'Depok', '081234004'),
('2023005', 'Eko Santoso', 'Jakarta', '081234005'),
('2023006', 'Fajar Nugraha', 'Bogor', '081234006'),
('2023007', 'Gita Permata', 'Tangerang', '081234007'),
('2023008', 'Hendra Wijaya', 'Surabaya', '081234008'),
('2023009', 'Indah Lestari', 'Solo', '081234009'),
('2023010', 'Joko Riyadi', 'Yogyakarta', '081234010'),
('2023011', 'Kiki Amelia', 'Semarang', '081234011'),
('2023012', 'Lutfi Hakim', 'Malang', '081234012'),
('2023013', 'Mila Rahmawati', 'Makassar', '081234013'),
('2023014', 'Nanda Febrian', 'Medan', '081234014'),
('2023015', 'Olivia Putri', 'Palembang', '081234015'),
('2023016', 'Putra Adi', 'Padang', '081234016'),
('2023017', 'Qory Annissa', 'Bali', '081234017'),
('2023018', 'Rafi Saputra', 'Cirebon', '081234018'),
('2023019', 'Satria Prabowo', 'Lampung', '081234019'),
('2023020', 'Tasya Hapsari', 'Pontianak', '081234020'),
('2023021', 'Udin Mahfudz', 'Banjarmasin', '081234021'),
('2023022', 'Vina Oktaviani', 'Bandar Lampung', '081234022'),
('2023023', 'Wahyu Firmansyah', 'Banten', '081234023'),
('2023024', 'Yuni Puspita', 'NTB', '081234024'),
('2023025', 'Zaki Ramadhan', 'Aceh', '081234025'),
('31123022', 'Jono', 'Surabaya', '087646447474'),
('31123023', 'Agus Purnwan', 'Jombang', '081555811001');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `iddaftar` int(11) NOT NULL,
  `tgldaftar` date DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `nim` varchar(10) DEFAULT NULL,
  `pendapatan_ortu` int(11) DEFAULT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `jml_saudara` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`iddaftar`, `tgldaftar`, `tahun`, `nim`, `pendapatan_ortu`, `ipk`, `jml_saudara`) VALUES
(2, '2025-01-10', '2025', '2023001', 3500000, 3.21, 2),
(3, '2025-01-10', '2025', '2023002', 1500000, 3.87, 4),
(4, '2025-01-11', '2025', '2023003', 4200000, 3.45, 1),
(5, '2025-01-11', '2025', '2023004', 2800000, 3.75, 3),
(6, '2025-01-12', '2025', '2023005', 5000000, 3.12, 1),
(7, '2025-01-12', '2025', '2023006', 2900000, 3.56, 2),
(8, '2025-01-13', '2025', '2023007', 1200000, 3.92, 5),
(9, '2025-01-13', '2025', '2023008', 6100000, 2.95, 1),
(10, '2025-01-14', '2025', '2023009', 3300000, 3.61, 2),
(11, '2025-01-14', '2025', '2023010', 7400000, 2.88, 0),
(12, '2025-01-15', '2025', '2023011', 2500000, 3.79, 3),
(13, '2025-01-15', '2025', '2023012', 1800000, 3.66, 4),
(14, '2025-01-16', '2025', '2023013', 2700000, 3.51, 2),
(15, '2025-01-16', '2025', '2023014', 4600000, 3.22, 1),
(16, '2025-01-17', '2025', '2023015', 1500000, 3.93, 5),
(17, '2025-01-17', '2025', '2023016', 5200000, 3.10, 1),
(18, '2025-01-18', '2025', '2023017', 1400000, 3.88, 5),
(19, '2025-01-18', '2025', '2023018', 3100000, 3.44, 2),
(20, '2025-01-19', '2025', '2023019', 2000000, 3.63, 4),
(21, '2025-01-19', '2025', '2023020', 3900000, 3.40, 3),
(22, '2025-01-20', '2025', '2023021', 800000, 3.95, 6),
(23, '2025-01-20', '2025', '2023022', 3200000, 3.75, 2),
(24, '2025-01-21', '2025', '2023023', 4800000, 3.05, 1),
(25, '2025-01-21', '2025', '2023024', 2100000, 3.52, 4),
(26, '2025-01-22', '2025', '2023025', 900000, 3.90, 7),
(28, '2025-12-14', '2025', '31123023', 6000000, 4.00, 8),
(29, '2025-12-14', '2025', '2023020', 3000000, 3.80, 2);

-- --------------------------------------------------------

--
-- Table structure for table `perangkingan`
--

CREATE TABLE `perangkingan` (
  `idperangkingan` int(11) NOT NULL,
  `iddaftar` int(11) DEFAULT NULL,
  `n_pendapatan` decimal(5,3) DEFAULT NULL,
  `n_ipk` decimal(5,3) DEFAULT NULL,
  `n_saudara` decimal(5,3) DEFAULT NULL,
  `preferensi` decimal(5,3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perangkingan`
--

INSERT INTO `perangkingan` (`idperangkingan`, `iddaftar`, `n_pendapatan`, `n_ipk`, `n_saudara`, `preferensi`) VALUES
(1, 28, 0.133, 1.000, 1.000, 0.653),
(2, 26, 0.889, 0.975, 0.875, 0.916),
(3, 25, 0.381, 0.880, 0.500, 0.585),
(4, 24, 0.167, 0.763, 0.125, 0.365),
(5, 23, 0.250, 0.938, 0.250, 0.491),
(6, 22, 1.000, 0.988, 0.750, 0.933),
(7, 21, 0.205, 0.850, 0.375, 0.473),
(8, 20, 0.400, 0.908, 0.500, 0.603),
(9, 19, 0.258, 0.860, 0.250, 0.467),
(10, 18, 0.571, 0.970, 0.625, 0.724),
(11, 17, 0.154, 0.775, 0.125, 0.364),
(12, 16, 0.533, 0.983, 0.625, 0.713),
(13, 15, 0.174, 0.805, 0.125, 0.383),
(14, 14, 0.296, 0.878, 0.250, 0.488),
(15, 13, 0.444, 0.915, 0.500, 0.623),
(16, 12, 0.320, 0.948, 0.375, 0.553),
(17, 11, 0.108, 0.720, 0.000, 0.295),
(18, 10, 0.242, 0.903, 0.250, 0.475),
(19, 9, 0.131, 0.738, 0.125, 0.342),
(20, 8, 0.667, 0.980, 0.625, 0.766),
(21, 7, 0.276, 0.890, 0.250, 0.484),
(22, 6, 0.160, 0.780, 0.125, 0.368),
(23, 5, 0.286, 0.938, 0.375, 0.536),
(24, 4, 0.190, 0.863, 0.125, 0.409),
(25, 3, 0.533, 0.968, 0.500, 0.677),
(26, 2, 0.229, 0.803, 0.250, 0.435);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`idkriteria`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`iddaftar`),
  ADD KEY `fk_pendaftaran_mahasiswa` (`nim`);

--
-- Indexes for table `perangkingan`
--
ALTER TABLE `perangkingan`
  ADD PRIMARY KEY (`idperangkingan`),
  ADD KEY `fk_perangkingan_pendaftaran` (`iddaftar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `idkriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `iddaftar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `perangkingan`
--
ALTER TABLE `perangkingan`
  MODIFY `idperangkingan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `fk_pendaftaran_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE,
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`);

--
-- Constraints for table `perangkingan`
--
ALTER TABLE `perangkingan`
  ADD CONSTRAINT `fk_perangkingan_pendaftaran` FOREIGN KEY (`iddaftar`) REFERENCES `pendaftaran` (`iddaftar`) ON DELETE CASCADE,
  ADD CONSTRAINT `perangkingan_ibfk_1` FOREIGN KEY (`iddaftar`) REFERENCES `pendaftaran` (`iddaftar`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
