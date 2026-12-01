-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 02:34 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_kasih`
--

-- --------------------------------------------------------

--
-- Table structure for table `kasih_sija2`
--

CREATE TABLE `kasih_sija2` (
  `no` int(10) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `kompetensi` varchar(10) NOT NULL,
  `nis` int(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tahun_angkatan` int(4) NOT NULL,
  `file_foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasih_sija2`
--

INSERT INTO `kasih_sija2` (`no`, `kode`, `kompetensi`, `nis`, `nama`, `tahun_angkatan`, `file_foto`) VALUES
(26, 'k01', 'SIJA', 1000201, 'kasih', 2023, 'Screenshot 2026-07-28 073232.png');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_kelompok`
--

CREATE TABLE `kategori_kelompok` (
  `no` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `kompetensi` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_kelompok`
--

INSERT INTO `kategori_kelompok` (`no`, `kode`, `kompetensi`) VALUES
(1, 'k01', 'SIJA'),
(2, 'k01', 'SIJA'),
(3, 'k02', 'TKJ'),
(4, 'k03', 'RPL'),
(5, 'k04', 'DKV');

-- --------------------------------------------------------

--
-- Table structure for table `login_user`
--

CREATE TABLE `login_user` (
  `no` int(10) NOT NULL,
  `user` varchar(50) NOT NULL,
  `password` int(50) NOT NULL,
  `status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_user`
--

INSERT INTO `login_user` (`no`, `user`, `password`, `status`) VALUES
(1, 'admin', 1234, 0),
(2, 'guest', 1234, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kasih_sija2`
--
ALTER TABLE `kasih_sija2`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `kategori_kelompok`
--
ALTER TABLE `kategori_kelompok`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `login_user`
--
ALTER TABLE `login_user`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kasih_sija2`
--
ALTER TABLE `kasih_sija2`
  MODIFY `no` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `kategori_kelompok`
--
ALTER TABLE `kategori_kelompok`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login_user`
--
ALTER TABLE `login_user`
  MODIFY `no` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
