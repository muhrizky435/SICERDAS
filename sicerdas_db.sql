-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 11, 2025 at 02:26 PM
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
-- Database: `sicerdas_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_user`
--

CREATE TABLE `data_user` (
  `id_data` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `umur` int(11) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `sekolah` varchar(100) NOT NULL,
  `kelas` varchar(25) NOT NULL,
  `tgl_deteksi` date NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_user`
--

INSERT INTO `data_user` (`id_data`, `id_user`, `nama`, `umur`, `jenis_kelamin`, `sekolah`, `kelas`, `tgl_deteksi`, `no_hp`, `alamat`, `created_at`) VALUES
(15, 5, 'Akmal', 10, 'Laki-laki', 'sdn 2 test', '1A', '2025-10-10', '1234', 'Konoha', '2025-10-09 22:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_screening`
--

CREATE TABLE `hasil_screening` (
  `id_hasil` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `skor_anxietas` int(11) NOT NULL,
  `skor_depresi` int(11) NOT NULL,
  `saran` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_screening`
--

INSERT INTO `hasil_screening` (`id_hasil`, `id_user`, `skor_anxietas`, `skor_depresi`, `saran`, `tanggal`) VALUES
(19, 5, 3, 3, 'Konseling awal, diagnosis keperawatan, serta tatalaksana medis dan psikologis sesuai kondisi anak.\r\n      Pemeriksaan lanjut disarankan untuk memastikan diagnosis awal.', '2025-10-01 03:48:59'),
(23, 5, 2, 2, 'Konseling awal, diagnosis keperawatan, serta tatalaksana medis dan psikologis sesuai kondisi anak.\r\n      Pemeriksaan lanjut disarankan untuk memastikan diagnosis awal.', '2025-10-01 03:48:59');

-- --------------------------------------------------------

--
-- Table structure for table `pertanyaan`
--

CREATE TABLE `pertanyaan` (
  `id_pertanyaan` int(11) NOT NULL,
  `kategori` enum('anxietas','depresi') NOT NULL,
  `pertanyaan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pertanyaan`
--

INSERT INTO `pertanyaan` (`id_pertanyaan`, `kategori`, `pertanyaan`) VALUES
(1, 'anxietas', '1. Dalam 2 minggu terakhir, anak sering merasa khawatir atau tidak tenang, tegang, deg-degan dan gelisah terutama terhadap hal-hal negatif atau yang belum terjadi?'),
(2, 'anxietas', '2. Dalam 2 minggu terakhir, anak berpikir berlebihan dan tidak bisa mengendalikan diri, terutama terhadap hal-hal negatif atau yang belum tentu terjadi?'),
(3, 'anxietas', '3. Dalam 2 minggu terakhir, anak sulit tidur dan berkonsentrasi terutama saat memikirkan hal-hal negative yang belum tentu terjadi?'),
(4, 'depresi', '1. Dalam 2 minggu terakhir, anak sering merasa sedih atau tertekan padahal tidak ada penyebab yang jelas?'),
(5, 'depresi', '2. Dalam 2 minggu terakhir, anak tidak tertarik lagi dengan kegiatan atau hal-hal yang biasanya dia suka?'),
(6, 'depresi', '3. Dalam 2 minggu terakhir, anak sering merasa lelah, sulit tidur dan sulit fokus saat belajar atau melakukan kegiata?');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super-admin','admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','active','rejected') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `created_at`, `status`) VALUES
(3, 'Sky', '$2y$10$76gaJ6A4Z4PyYSyIddDyPOpHTM3BdrQIZtrcdP2LZtWsKIVsoO782', 'admin', '2025-08-23 14:44:52', 'active'),
(5, 'user', '$2y$10$Lr5LY0yIhcK/EWaxoDEtpOGLT1/fjLd.A/.qCoG2HLqTi0kuBk902', 'user', '2025-08-23 17:19:17', 'active'),
(11, 'super', '$2y$10$k.jJcxES85Kdrux83.n.C.akK0CnfiPLq6eMSj1HkmCdpwX.pVcLq', 'super-admin', '2025-10-11 10:58:03', 'active'),
(15, 'admin4', '$2y$10$zoiG9yYjlasEDgSlxQ.MWei9s17npb2QaRIk8FgxZntNXLhB9iqOG', 'admin', '2025-10-11 12:00:50', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_user`
--
ALTER TABLE `data_user`
  ADD PRIMARY KEY (`id_data`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `hasil_screening`
--
ALTER TABLE `hasil_screening`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `pertanyaan`
--
ALTER TABLE `pertanyaan`
  ADD PRIMARY KEY (`id_pertanyaan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_user`
--
ALTER TABLE `data_user`
  MODIFY `id_data` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `hasil_screening`
--
ALTER TABLE `hasil_screening`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pertanyaan`
--
ALTER TABLE `pertanyaan`
  MODIFY `id_pertanyaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_user`
--
ALTER TABLE `data_user`
  ADD CONSTRAINT `data_user_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `hasil_screening`
--
ALTER TABLE `hasil_screening`
  ADD CONSTRAINT `hasil_screening_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
