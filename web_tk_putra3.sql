-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 04:38 AM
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
-- Database: `web_tk_putra3`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_account`
--

CREATE TABLE `tbl_account` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `is_admin` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_account`
--

INSERT INTO `tbl_account` (`id`, `username`, `password`, `is_admin`) VALUES
(1, 'admin', 'superadmin', 'Y'),
(2, 'gresty', 'password', 'N');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_news`
--

CREATE TABLE `tbl_news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` varchar(300) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `created_date` date NOT NULL,
  `created_by` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_news`
--

INSERT INTO `tbl_news` (`id`, `title`, `content`, `gambar`, `created_date`, `created_by`) VALUES
(2, 'ppdb online', 'sekolah tk putra iii bekerja sam aderngan stmik pranata indonesia', '68940e8a0e741.jpg', '2025-08-07', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ppdb`
--

CREATE TABLE `tbl_ppdb` (
  `id` int(11) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_pendaftaran` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `kelamin` varchar(1) NOT NULL,
  `nama_ortu` varchar(100) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `kk` varchar(50) NOT NULL,
  `akta` varchar(50) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `updated_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ppdb`
--

INSERT INTO `tbl_ppdb` (`id`, `nik`, `no_pendaftaran`, `nama`, `tempat_lahir`, `tanggal_lahir`, `kelamin`, `nama_ortu`, `no_hp`, `kk`, `akta`, `kelas`, `tanggal_daftar`, `updated_by`) VALUES
(2, '3276052509870007', 'tk a-07 Aug 2025-3276052509870007', 'Brahmana', 'Yokohama', '2010-01-20', 'L', 'Yudistira', '081514662643', '68940ac0ee87e.jpg', '68940ac0ee887.jpg', 'tk a', '2025-08-07', 'user'),
(4, '3276051204770004', 'tk b-07 Aug 2025-3276051204770004', 'dewa', 'depok', '2021-02-07', 'L', 'wahyu', '08129612243', '68940b9407f47.jpg', '68940b9407f52.jpg', 'tk b', '2025-08-07', 'user'),
(5, '3467894567832146', 'tk a-07 Aug 2025-3467894567832146', 'arista put', 'batu jombang', '2021-06-05', 'L', 'sutisna', '0874645464674', '68940d15108dc.jpg', '68940d15108f0.jpg', 'tk a', '2025-08-07', 'user'),
(6, '3235466666666777', 'tk a-07 Aug 2025-32354666666667777', 'dewa', 'bogor', '2023-11-30', 'w', 'adiutt', '434343434343', '68940f31b6e64.jpg', '68940f31b6e6c.jpg', 'tk a', '2025-08-07', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_account`
--
ALTER TABLE `tbl_account`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_news`
--
ALTER TABLE `tbl_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_ppdb`
--
ALTER TABLE `tbl_ppdb`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_account`
--
ALTER TABLE `tbl_account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_news`
--
ALTER TABLE `tbl_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_ppdb`
--
ALTER TABLE `tbl_ppdb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
