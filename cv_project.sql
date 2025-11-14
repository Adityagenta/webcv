-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 13, 2025 at 03:22 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_keahlian`
--

CREATE TABLE `tbl_keahlian` (
  `id` int NOT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `kategori` enum('Bahasa','Framework','Tools','Soft Skill','Database') NOT NULL,
  `level_kemahiran` int DEFAULT '75',
  `is_utama` tinyint(1) DEFAULT '0',
  `ikon` varchar(50) DEFAULT 'fas fa-star',
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_keahlian`
--

INSERT INTO `tbl_keahlian` (`id`, `nama_keahlian`, `kategori`, `level_kemahiran`, `is_utama`, `ikon`, `deskripsi`) VALUES
(1, 'HTML5', 'Bahasa', 95, 0, 'fas fa-star', NULL),
(2, 'CSS3', 'Bahasa', 90, 0, 'fas fa-star', NULL),
(3, 'JavaScript', 'Bahasa', 75, 0, 'fas fa-star', NULL),
(4, 'PHP', 'Bahasa', 80, 1, 'fas fa-laptop-code', 'Merancang dan membangun aplikasi web yang responsif dan fungsional dari awal hingga akhir, dengan fokus pada backend PHP (CodeIgniter 4) dan frontend modern.'),
(5, 'Bootstrap', 'Framework', 85, 0, 'fas fa-star', NULL),
(6, 'MySQL', 'Database', 70, 1, 'fas fa-database', 'Merancang dan mengelola skema database yang efisien dan optimal menggunakan MySQL, memastikan integritas dan ketersediaan data untuk aplikasi.'),
(7, 'Figma', 'Tools', 60, 1, 'fas fa-palette', 'Menerapkan prinsip-prinsip dasar UI/UX untuk menciptakan antarmuka yang tidak hanya terlihat bagus, tetapi juga intuitif dan mudah digunakan oleh pengguna.'),
(8, 'Komunikasi', 'Soft Skill', 80, 0, 'fas fa-star', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pendidikan`
--

CREATE TABLE `tbl_pendidikan` (
  `id` int NOT NULL,
  `nama_institusi` varchar(255) NOT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_mulai` int DEFAULT NULL,
  `tahun_selesai` varchar(10) DEFAULT 'Sekarang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pendidikan`
--

INSERT INTO `tbl_pendidikan` (`id`, `nama_institusi`, `jenjang`, `jurusan`, `tahun_mulai`, `tahun_selesai`) VALUES
(1, 'Universitas Muhammadiyah Sukabumi', 'S1', 'Teknik Informatika', 2023, 'Sekarang'),
(2, 'SMA Negeri 1 Cisaat', 'SMA', 'IPA', 2020, '2023');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengalaman`
--

CREATE TABLE `tbl_pengalaman` (
  `id` int NOT NULL,
  `posisi` varchar(255) NOT NULL,
  `nama_perusahaan_organisasi` varchar(255) NOT NULL,
  `tipe` enum('Organisasi','Magang','Proyek','Pekerjaan') NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` varchar(10) DEFAULT 'Sekarang',
  `deskripsi_tugas` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengalaman`
--

INSERT INTO `tbl_pengalaman` (`id`, `posisi`, `nama_perusahaan_organisasi`, `tipe`, `tanggal_mulai`, `tanggal_selesai`, `deskripsi_tugas`) VALUES
(1, 'Anggota Divisi Pengembangan Sumber Daya Manusia', 'Himpunan Mahasiswa Teknik Informatika', 'Organisasi', '2024-12-15', '2025-9 -20', '- Mengadakan acara Master Student (Pelatihan Pemrograman Web Dasar)\r\n- Mengadakan acara Hari Teknik Informatika 2025 (Webinar, TI CUP, dan Konser Musik) '),
(2, 'Wakil Ketua', 'Majelis Permusyawaratan Kelas SMAN 1 CISAAT', 'Organisasi', '2021-08-01', '2022-08-01', '- Membantu ketua dalam mengelola MPK SMAN 1 CISAAT selama 1 periode');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_prestasi`
--

CREATE TABLE `tbl_prestasi` (
  `id` int NOT NULL,
  `nama_prestasi` varchar(255) NOT NULL,
  `penyelenggara` varchar(255) DEFAULT NULL,
  `tingkat` varchar(100) DEFAULT NULL,
  `tahun` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_prestasi`
--

INSERT INTO `tbl_prestasi` (`id`, `nama_prestasi`, `penyelenggara`, `tingkat`, `tahun`) VALUES
(1, 'Juara 1 Lomba Cinematic Video', 'Adztionday 5.0', 'Nasional', 2022),
(2, 'Finalis Lomba Karya Tulis Ilmiah', 'Kementrian Pendidikan Jawa Barat (Youth Inovational Festival 2022)', 'Provinsi', 2022);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profil`
--

CREATE TABLE `tbl_profil` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `judul_profesi` varchar(255) DEFAULT NULL,
  `tentang_saya` text,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text,
  `minat_pribadi` text,
  `link_linkedin` varchar(255) DEFAULT NULL,
  `link_github` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_profil`
--

INSERT INTO `tbl_profil` (`id`, `nama_lengkap`, `foto_profil`, `judul_profesi`, `tentang_saya`, `email`, `telepon`, `alamat`, `minat_pribadi`, `link_linkedin`, `link_github`) VALUES
(1, 'Muhammad Aditya Genta Andhara', 'adit.jpg', 'Mahasiswa Teknik Informatika', 'Saya adalah mahasiswa Teknik Informatika yang bersemangat dalam pengembangan web dan UI/UX. Saya memiliki ketertarikan mendalam pada full-stack development, dengan fokus khusus pada teknologi backend seperti PHP (CodeIgniter 4) dan frontend modern seperti React. Saya menikmati proses memecahkan masalah dan mengubah ide-ide kompleks menjadi aplikasi yang fungsional dan user-friendly. Saat ini saya sedang mencari kesempatan magang untuk menerapkan dan mengembangkan keahlian saya.', 'maditygenta@gmail.com', '085159379995', 'Sukabumi, Jawa Barat', 'Di luar dunia coding, saya adalah penggemar berat olahraga, terutama futsal dan sepak bola. Saya juga sangat antusias dengan desain UI yang bagus dan selalu lebih memilih tampilan dark mode untuk aplikasi apapun yang saya gunakan.', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_prestasi`
--
ALTER TABLE `tbl_prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_prestasi`
--
ALTER TABLE `tbl_prestasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
