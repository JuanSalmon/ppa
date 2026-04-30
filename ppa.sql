-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 04:31 PM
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
-- Database: `ppa`
--

-- --------------------------------------------------------

--
-- Table structure for table `anak_ppa`
--

CREATE TABLE `anak_ppa` (
  `nama_anak` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `jenis_kelamin` enum('Laki - laki','Perempuan') NOT NULL,
  `usia` varchar(10) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `tahun_masuk` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anak_ppa`
--

INSERT INTO `anak_ppa` (`nama_anak`, `tempat_lahir`, `jenis_kelamin`, `usia`, `alamat`, `tahun_masuk`) VALUES
('Adara Graviella Damaris Lasbaun', 'Kupang', 'Perempuan', '7', 'Manutapen', '2024'),
('Angri A.Y Sompu', 'Kupang', 'Laki - laki', '19', 'Penkase Oeleta', '2011'),
('Aprilio Alesandro Tara', 'Sabu', 'Laki - laki', '7', 'Osmok', '2024'),
('Betrix Toy', 'Soe', 'Perempuan', '12', 'Osmok', '2018'),
('Dayana Enjelika Luin', 'Kupang', 'Perempuan', '19', 'Alak', '2011'),
('Elvano Junior Karma', 'Palembang', 'Laki - laki', '8', 'Penkase Oeleta', '2023'),
('Jeriko D. Gaelo', 'Sabu', 'Laki - laki', '15', 'Oeleta', '2021'),
('Mexy RadjaS', 'Sabu', 'Laki - laki', '17', 'Oeleta', '2021'),
('Phapy P. Sompu', 'Kupang', 'Laki - laki', '14', 'Penkase Oeleta', '2021'),
('Sanjan Riyani Abi', 'Kupang', 'Perempuan', '11', 'Lasbaun', '2020');

-- --------------------------------------------------------

--
-- Table structure for table `kelompok_usia`
--

CREATE TABLE `kelompok_usia` (
  `id_kelompok_usia` int(10) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `kategori_usia` varchar(50) NOT NULL,
  `id_mentor` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelompok_usia`
--

INSERT INTO `kelompok_usia` (`id_kelompok_usia`, `nama_anak`, `kategori_usia`, `id_mentor`) VALUES
(18, 'Dayana Enjelika Luin', '19+ Tahun', 4),
(19, 'Betrix Toy', '12-14 Tahun', 6),
(20, 'Sanjan Riyani Abi', '12-14 Tahun', 11),
(21, 'Phapy P. Sompu', '14-18 Tahun', 9),
(22, 'Angri A.Y Sompu', '19+ Tahun', 10),
(23, 'Mexy RadjaS', '14-18 Tahun', 12),
(24, 'Adara Graviella Damaris Lasbaun', '3-8 Tahun', 5),
(25, 'Aprilio Alesandro Tara', '15-18 tahun', 7),
(26, 'Jeriko D. Gaelo', '3-8 Tahun', 13),
(27, 'Elvano Junior Karma', '8-10 Tahun', 8);

-- --------------------------------------------------------

--
-- Table structure for table `keluarga`
--

CREATE TABLE `keluarga` (
  `id_keluarga` int(10) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keluarga`
--

INSERT INTO `keluarga` (`id_keluarga`, `nama_anak`, `nama_ayah`, `nama_ibu`, `alamat`) VALUES
(3, 'Betrix Toy', 'Bernad Toy', 'Vicroria Lopo', 'Osmok'),
(4, 'Dayana Enjelika Luin', 'Sem Yaveed Luin', 'Sarce Mooy', 'Alak'),
(5, 'Elvano Junior Karma', 'Dimaria Karma', 'Giorgina Kase', 'Penkase Oeleta'),
(7, 'Sanjan Riyani Abi', 'Kornelis Abi', 'Elisabeth Guma', 'Lasbaun'),
(8, 'Aprilio Alesandro Tara', 'Judistira Tara', 'Teresia Kollo', 'Osmok'),
(9, 'Jeriko D. Gaelo', 'Julvan Gaelo', 'Inggrid Radja', 'Oeleta'),
(10, 'Adara Graviella Damaris Lasbaun', 'Arian Lasbaun', 'Vaneza Baok', 'Manutapen'),
(11, 'Angri A.Y Sompu', 'Yehezkiel Sompu', 'Yumima Christin', 'Penkase Oeleta'),
(12, 'Mexy RadjaS', 'Fernando Radja', 'Margareth', 'Oeleta'),
(13, 'Phapy P. Sompu', 'Dedy Sompu', 'Tini Suharti', 'Penkase Oeleta');

-- --------------------------------------------------------

--
-- Table structure for table `mentor`
--

CREATE TABLE `mentor` (
  `id_mentor` int(10) NOT NULL,
  `nama_mentor` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki - laki','Perempuan','','') NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `tahun_masuk` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mentor`
--

INSERT INTO `mentor` (`id_mentor`, `nama_mentor`, `jenis_kelamin`, `alamat`, `tahun_masuk`) VALUES
(4, 'Dana Sompu', 'Perempuan', 'Penkase Oeleta', '2016'),
(5, 'Yomatris', 'Laki - laki', 'Penkase', '2019'),
(6, 'Velma Maubuti', 'Perempuan', 'Penkase', '2019'),
(7, 'Emriani Lalus', 'Perempuan', 'Penkase Oeleta', '2016'),
(8, 'Oliviana Sales', 'Perempuan', 'Osmok', '2020'),
(9, 'Chali Djade', 'Laki - laki', 'Oeleta', '2018'),
(10, 'Enjel Obidaka', 'Perempuan', 'Penkase Oeleta', '2016'),
(11, 'Santi Kinlee', 'Perempuan', 'Oeleta', '2018'),
(12, 'Leonora Maubuti', 'Perempuan', 'Penkase', '2019'),
(13, 'Marlin Toamanu', 'Perempuan', 'Penkase Oeleta', '2016');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id_pendidikan` int(10) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `tingkat_pendidikan` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id_pendidikan`, `nama_anak`, `nama_sekolah`, `tingkat_pendidikan`, `status`) VALUES
(4, 'Dayana Enjelika Luin', 'Universitas Nusa Cendana', 'S1', 'Aktif'),
(5, 'Betrix Toy', 'SMPN 14 KOTA KUPANG', 'SMP', 'Aktif'),
(6, 'Phapy P. Sompu', 'SMPN 2 KOTA KUPANG', 'SMP', 'Aktif'),
(7, 'Sanjan Riyani Abi', 'SD PETRA', 'SD', 'Aktif'),
(8, 'Elvano Junior Karma', 'SD INPRES OELETA', 'SD', 'Aktif'),
(9, 'Aprilio Alesandro Tara', 'SD INPRES FATUFETO', 'SD', 'Aktif'),
(10, 'Jeriko D. Gaelo', 'SMPN 2 KOTA KUPANG', 'SMP', 'Aktif'),
(11, 'Adara Graviella Damaris Lasbaun', 'SD INPRES OELETA', 'SD', 'Aktif'),
(12, 'Angri A.Y Sompu', 'POLITEKNIK NEGERI KUPANG', 'D4', 'Aktif'),
(13, 'Mexy RadjaS', 'SMA 8 KOTA KUPANG', 'SMA', 'Aktif'),
(14, 'dinda', 'SMA 8 KOTA KUPANG', 'SMA', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(100) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `sandi` varchar(15) NOT NULL,
  `level` enum('Admin','YCI','Mentor','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `username`, `sandi`, `level`) VALUES
(1, 'Dinda', 'dinda', '1', 'Admin'),
(2, 'Mentor', 'mentor', '1', 'Mentor'),
(3, 'Yayasan Compassion Indonesia', 'yci', '1', 'YCI');

-- --------------------------------------------------------

--
-- Table structure for table `pertumbuhan`
--

CREATE TABLE `pertumbuhan` (
  `id_pertumbuhan` int(10) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `tinggi` varchar(10) NOT NULL,
  `berat` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pertumbuhan`
--

INSERT INTO `pertumbuhan` (`id_pertumbuhan`, `nama_anak`, `tinggi`, `berat`) VALUES
(5, 'Dayana Enjelika Luin', '153 cm', '51 kg'),
(6, 'Sanjan Riyani Abi', '136 cm', '33 kg'),
(7, 'Elvano Junior Karma', '145 cm', '40 kg'),
(8, 'Betrix Toy', '150 cm', '35 kg'),
(9, 'Phapy P. Sompu', '160 cm', '41 kg'),
(10, 'Adara Graviella Damaris Lasbaun', '108,5 cm', '18 kg'),
(11, 'Mexy RadjaS', '160 cm', '48 kg'),
(12, 'Aprilio Alesandro Tara', '188 cm', '16 kg'),
(13, 'Angri A.Y Sompu', '156,8 cm', '55 kg'),
(14, 'Jeriko D. Gaelo', '156 cm', '55 kg');

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`nama`, `alamat`) VALUES
('PPA IO-500 EXODUS', 'ALAK');

-- --------------------------------------------------------

--
-- Table structure for table `sponsor`
--

CREATE TABLE `sponsor` (
  `id_sponsor` int(10) NOT NULL,
  `nama_sponsor` varchar(100) NOT NULL,
  `asal_negara` varchar(50) NOT NULL,
  `nama_anak` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sponsor`
--

INSERT INTO `sponsor` (`id_sponsor`, `nama_sponsor`, `asal_negara`, `nama_anak`) VALUES
(3, 'Marvel', 'Indonesia', 'Phapy P. Sompu'),
(4, 'Liam Connor', 'Australia', 'Dayana Enjelika Luin'),
(5, 'Evelin Yad', 'Inggris', 'Elvano Junior Karma'),
(6, 'Olivia Thomson', 'Belanda', 'Betrix Toy'),
(7, 'Ngunyen Van Minh', 'Vietnam', 'Sanjan Riyani Abi'),
(8, 'Diego Fernando Gracia', 'Spanyol', 'Aprilio Alesandro Tara'),
(9, 'Luciana Sanchezz', 'Kanada', 'Jeriko D. Gaelo'),
(10, 'Emiko Matsumato', 'Jepang', 'Adara Graviella Damaris Lasbaun'),
(11, 'Liu Ling', 'Tiongkok', 'Mexy RadjaS'),
(12, 'Wolfgang Amadeus Muller', 'Jerman', 'Angri A.Y Sompu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anak_ppa`
--
ALTER TABLE `anak_ppa`
  ADD PRIMARY KEY (`nama_anak`);

--
-- Indexes for table `kelompok_usia`
--
ALTER TABLE `kelompok_usia`
  ADD PRIMARY KEY (`id_kelompok_usia`),
  ADD UNIQUE KEY `nama_anak` (`nama_anak`);

--
-- Indexes for table `keluarga`
--
ALTER TABLE `keluarga`
  ADD PRIMARY KEY (`id_keluarga`),
  ADD UNIQUE KEY `nama_anak` (`nama_anak`);

--
-- Indexes for table `mentor`
--
ALTER TABLE `mentor`
  ADD PRIMARY KEY (`id_mentor`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id_pendidikan`),
  ADD UNIQUE KEY `nama_anak` (`nama_anak`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `pertumbuhan`
--
ALTER TABLE `pertumbuhan`
  ADD PRIMARY KEY (`id_pertumbuhan`),
  ADD UNIQUE KEY `nama_anak` (`nama_anak`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`nama`);

--
-- Indexes for table `sponsor`
--
ALTER TABLE `sponsor`
  ADD PRIMARY KEY (`id_sponsor`),
  ADD UNIQUE KEY `nama_anak` (`nama_anak`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kelompok_usia`
--
ALTER TABLE `kelompok_usia`
  MODIFY `id_kelompok_usia` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `keluarga`
--
ALTER TABLE `keluarga`
  MODIFY `id_keluarga` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `mentor`
--
ALTER TABLE `mentor`
  MODIFY `id_mentor` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id_pendidikan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pertumbuhan`
--
ALTER TABLE `pertumbuhan`
  MODIFY `id_pertumbuhan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sponsor`
--
ALTER TABLE `sponsor`
  MODIFY `id_sponsor` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
