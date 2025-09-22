-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2025 at 08:52 AM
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
-- Database: `db_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pembayaran`
--

CREATE TABLE `detail_pembayaran` (
  `id_pembayaran` varchar(255) NOT NULL,
  `netto` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dump_truck`
--

CREATE TABLE `dump_truck` (
  `id_truck` bigint(20) UNSIGNED NOT NULL,
  `no_kendaraan` varchar(255) NOT NULL,
  `merk_mobil` varchar(255) NOT NULL,
  `kapasitas_tangki` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `id_supir` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dump_truck`
--

INSERT INTO `dump_truck` (`id_truck`, `no_kendaraan`, `merk_mobil`, `kapasitas_tangki`, `status`, `id_supir`, `created_at`, `updated_at`) VALUES
(1, 'BA 135 L', 'Hino Dutri', '35', 'NonAktif', 2, '2025-05-04 09:36:54', '2025-05-04 10:57:59');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(37, '2025_04_26_120413_create_perkebunan_table', 1),
(38, '2025_04_26_120425_create_pabrik_table', 1),
(39, '2025_04_26_120432_create_user_table', 1),
(40, '2025_04_26_120433_create_supir_table', 1),
(41, '2025_04_26_120434_create_dump_truck_table', 1),
(42, '2025_04_26_120502_create_timbangan_kebun_table', 1),
(43, '2025_04_26_120510_create_timbangan_pabrik_table', 1),
(44, '2025_04_26_120537_create_pembayaran_table', 1),
(45, '2025_04_26_120538_create_detail_pembayaran_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pabrik`
--

CREATE TABLE `pabrik` (
  `id_pabrik` bigint(20) UNSIGNED NOT NULL,
  `nama_pabrik` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pabrik`
--

INSERT INTO `pabrik` (`id_pabrik`, `nama_pabrik`, `alamat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ARB Enam Saudara', 'Payakumbuh', 'NonAktif', '2025-05-04 09:18:52', '2025-05-04 09:20:09');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` varchar(255) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `harga_kg` bigint(20) NOT NULL,
  `total` bigint(20) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perkebunan`
--

CREATE TABLE `perkebunan` (
  `id_perkebunan` bigint(20) UNSIGNED NOT NULL,
  `nama_perkebunan` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perkebunan`
--

INSERT INTO `perkebunan` (`id_perkebunan`, `nama_perkebunan`, `alamat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Kelapa', 'Padang', 'Aktif', '2025-05-04 09:07:53', '2025-05-04 09:08:22'),
(2, 'Jagung', 'Bukittinggi', 'Aktif', '2025-05-04 23:17:33', '2025-05-04 23:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `supir`
--

CREATE TABLE `supir` (
  `id_supir` bigint(20) UNSIGNED NOT NULL,
  `no_nik_supir` varchar(255) NOT NULL,
  `nama_supir` varchar(255) NOT NULL,
  `username_supir` varchar(255) NOT NULL,
  `password_supir` varchar(255) NOT NULL,
  `no_tlp` varchar(255) NOT NULL,
  `no_sim_supir` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supir`
--

INSERT INTO `supir` (`id_supir`, `no_nik_supir`, `nama_supir`, `username_supir`, `password_supir`, `no_tlp`, `no_sim_supir`, `status`, `created_at`, `updated_at`) VALUES
(2, '1111111', 'supir', 'supir', '$2y$10$VF6L8cRzurt5BZVYnCb4U.1qQKYlEd3aFU1sjU.uq/yq210NrCp4e', '22222', '33333', 'NonAktif', '2025-05-04 09:01:23', '2025-05-04 09:01:33'),
(3, '2222222', 'supir 2', 'supir 2', '$2y$10$UXMpKXV0AfCJ/6IO3dlvteTytLvNobEGfp/d1pl7ghzl0hgVVi/6O', '03333333', '3334444', 'Aktif', '2025-05-04 10:58:28', '2025-05-04 10:58:28'),
(4, '121212', 'budi', 'budi', '$2y$10$LTjZRP5g7KcAw.B/W1A4VOLUOh.3v8wSqGygnVrxHpfONc2133dW.', '12345', '24343', 'Aktif', '2025-05-04 22:59:36', '2025-05-04 22:59:36');

-- --------------------------------------------------------

--
-- Table structure for table `timbangan_kebun`
--

CREATE TABLE `timbangan_kebun` (
  `id_timbangan_kebun` bigint(20) UNSIGNED NOT NULL,
  `no_tiket_kebun` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `tarra` bigint(20) NOT NULL,
  `bruto` bigint(20) NOT NULL,
  `netto` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timbangan_pabrik`
--

CREATE TABLE `timbangan_pabrik` (
  `id_timbangan_pabrik` bigint(20) UNSIGNED NOT NULL,
  `no_tiket_pabrik` varchar(255) NOT NULL,
  `no_tiket_kebun` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `tarra` bigint(20) NOT NULL,
  `bruto` bigint(20) NOT NULL,
  `berat-netto` bigint(20) NOT NULL,
  `potongan` bigint(20) NOT NULL,
  `netto` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_pengguna` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_pengguna`, `email`, `jabatan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$leMoFOwJeyUQd/55ktGnpONMwHIcIG5ESedGt/UOvtDZc4Q1j577m', 'Admin', 'romaguera.daija@example.net', 'admin', 'Aktif', '2025-05-04 07:29:44', '2025-05-04 07:29:44'),
(2, 'owner', '$2y$10$u/lMuYfLpSjwqr.NigJC3uGQaRSe78h6l33dhmAlAmL3aM.lCqBui', 'Direktur', 'rebecca50@example.net', 'owner', 'Aktif', '2025-05-04 07:29:44', '2025-05-04 07:29:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pembayaran`
--
ALTER TABLE `detail_pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indexes for table `dump_truck`
--
ALTER TABLE `dump_truck`
  ADD PRIMARY KEY (`id_truck`),
  ADD KEY `dump_truck_id_supir_foreign` (`id_supir`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pabrik`
--
ALTER TABLE `pabrik`
  ADD PRIMARY KEY (`id_pabrik`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indexes for table `perkebunan`
--
ALTER TABLE `perkebunan`
  ADD PRIMARY KEY (`id_perkebunan`);

--
-- Indexes for table `supir`
--
ALTER TABLE `supir`
  ADD PRIMARY KEY (`id_supir`);

--
-- Indexes for table `timbangan_kebun`
--
ALTER TABLE `timbangan_kebun`
  ADD PRIMARY KEY (`id_timbangan_kebun`),
  ADD UNIQUE KEY `timbangan_kebun_no_tiket_kebun_unique` (`no_tiket_kebun`);

--
-- Indexes for table `timbangan_pabrik`
--
ALTER TABLE `timbangan_pabrik`
  ADD PRIMARY KEY (`id_timbangan_pabrik`),
  ADD KEY `timbangan_pabrik_no_tiket_kebun_foreign` (`no_tiket_kebun`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dump_truck`
--
ALTER TABLE `dump_truck`
  MODIFY `id_truck` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `pabrik`
--
ALTER TABLE `pabrik`
  MODIFY `id_pabrik` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `perkebunan`
--
ALTER TABLE `perkebunan`
  MODIFY `id_perkebunan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supir`
--
ALTER TABLE `supir`
  MODIFY `id_supir` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `timbangan_kebun`
--
ALTER TABLE `timbangan_kebun`
  MODIFY `id_timbangan_kebun` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timbangan_pabrik`
--
ALTER TABLE `timbangan_pabrik`
  MODIFY `id_timbangan_pabrik` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pembayaran`
--
ALTER TABLE `detail_pembayaran`
  ADD CONSTRAINT `detail_pembayaran_id_pembayaran_foreign` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE;

--
-- Constraints for table `dump_truck`
--
ALTER TABLE `dump_truck`
  ADD CONSTRAINT `dump_truck_id_supir_foreign` FOREIGN KEY (`id_supir`) REFERENCES `supir` (`id_supir`) ON DELETE CASCADE;

--
-- Constraints for table `timbangan_pabrik`
--
ALTER TABLE `timbangan_pabrik`
  ADD CONSTRAINT `timbangan_pabrik_no_tiket_kebun_foreign` FOREIGN KEY (`no_tiket_kebun`) REFERENCES `timbangan_kebun` (`no_tiket_kebun`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
