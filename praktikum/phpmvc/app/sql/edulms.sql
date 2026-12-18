-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 18, 2026 at 03:35 AM
-- Server version: 11.4.9-MariaDB
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `edulms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
CREATE TABLE IF NOT EXISTS `dosen` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `keahlian` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `nidn` (`nidn`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `icon`, `status`, `created_at`) VALUES
(1, 'Programming', 'Belajar pemrograman dan teknologi.', 'bi-code-slash', 'aktif', '2026-11-27 04:36:19'),
(2, 'Database', 'Pelajari pengelolaan basis data.', 'bi-database', 'aktif', '2026-11-27 04:36:19'),
(3, 'Design', 'Pelajari desain grafis dan UI/UX.', 'bi-palette', 'aktif', '2026-11-27 04:36:19'),
(4, 'Data Science', 'Pelajari analisis dan pengolahan data.', 'bi-graph-up', 'aktif', '2026-11-27 04:36:19');

-- --------------------------------------------------------

--
-- Table structure for table `kursus`
--

DROP TABLE IF EXISTS `kursus`;
CREATE TABLE IF NOT EXISTS `kursus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori_id` int(11) NOT NULL,
  `dosen_id` int(11) DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('draft','aktif','nonaktif') DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `kategori_id` (`kategori_id`),
  KEY `dosen_id` (`dosen_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kursus`
--

INSERT INTO `kursus` (`id`, `kategori_id`, `dosen_id`, `judul`, `deskripsi`, `gambar`, `status`, `created_at`) VALUES
(1, 1, NULL, 'Belajar Web Programming', 'Belajar HTML, CSS, JavaScript dan PHP dari dasar hingga mahir.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3', 'aktif', '2026-11-27 04:38:47'),
(2, 2, NULL, 'Belajar Database MySQL', 'Memahami database, SQL, relasi tabel, dan pengelolaan data.', 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d', 'aktif', '2026-11-27 04:38:47'),
(3, 4, NULL, 'Belajar Data Analytics', 'Pelajari teknik analisis data dan visualisasi informasi.', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71', 'aktif', '2026-11-27 04:38:47');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `program_studi` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `user_id`, `nim`, `program_studi`) VALUES
(1, 1, '123', NULL),
(2, 5, NULL, NULL),
(3, 6, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

DROP TABLE IF EXISTS `pendaftaran`;
CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `kursus_id` int(11) NOT NULL,
  `tanggal_daftar` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('pending','aktif','ditolak') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`kursus_id`),
  KEY `kursus_id` (`kursus_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

DROP TABLE IF EXISTS `tugas`;
CREATE TABLE IF NOT EXISTS `tugas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kursus_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `deadline` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `kursus_id` (`kursus_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `kursus_id`, `judul`, `deskripsi`, `deadline`, `created_at`) VALUES
(1, 1, 'Test', 'Test', NULL, '2026-12-17 13:53:15'),
(2, 2, 'Tes kedua', 'Tes tugas', NULL, '2026-12-17 13:54:25');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

DROP TABLE IF EXISTS `ulasan`;
CREATE TABLE IF NOT EXISTS `ulasan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `kursus_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`kursus_id`),
  KEY `kursus_id` (`kursus_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'test', 'test@email.com', 'lukman', '$2y$10$0Mz2m6G2VJz2ooRtJe6LR.WKsNs58h/sxnUJZ4V6CHuE22tAODuJa', 'mahasiswa', 'aktif', '2026-12-17 12:51:16'),
(6, NULL, NULL, 'lukman123', '$2y$10$VAZJfIf1KtiEeuHXXdt2I.Jkq7I3K6rYJqJwchvOfrcrHzE/jo8Su', 'mahasiswa', 'aktif', '2026-12-18 03:05:42'),
(5, NULL, NULL, 'zee', '$2y$10$QVDZlCiSFTmfOLEIUC1QXO0Sf3R8S7fjCluC5HvyifmeiVEUA7S76', 'mahasiswa', 'aktif', '2026-12-17 13:26:22');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_detail_kursus`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `view_detail_kursus`;
CREATE TABLE IF NOT EXISTS `view_detail_kursus` (
`id` int(11)
,`judul` varchar(150)
,`deskripsi` text
,`gambar` varchar(255)
,`status` enum('draft','aktif','nonaktif')
,`nama_kategori` varchar(100)
,`nama_dosen` varchar(100)
,`jumlah_peserta` bigint(21)
,`rating` decimal(7,4)
);

-- --------------------------------------------------------

--
-- Structure for view `view_detail_kursus`
--
DROP TABLE IF EXISTS `view_detail_kursus`;

DROP VIEW IF EXISTS `view_detail_kursus`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_detail_kursus`  AS SELECT `k`.`id` AS `id`, `k`.`judul` AS `judul`, `k`.`deskripsi` AS `deskripsi`, `k`.`gambar` AS `gambar`, `k`.`status` AS `status`, `kat`.`nama_kategori` AS `nama_kategori`, `u`.`nama` AS `nama_dosen`, (select count(0) from `pendaftaran` `p` where `p`.`kursus_id` = `k`.`id` and `p`.`status` = 'aktif') AS `jumlah_peserta`, (select coalesce(avg(`ul`.`rating`),0) from `ulasan` `ul` where `ul`.`kursus_id` = `k`.`id`) AS `rating` FROM ((`kursus` `k` join `kategori` `kat` on(`k`.`kategori_id` = `kat`.`id`)) left join `users` `u` on(`k`.`dosen_id` = `u`.`id`)) WHERE `k`.`status` = 'aktif' AND `kat`.`status` = 'aktif' ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
