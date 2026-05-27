-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 26 Apr 2026 pada 06.33
-- Versi server: 9.1.0
-- Versi PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bengkel_online1`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `brand`
--

DROP TABLE IF EXISTS `brand`;
CREATE TABLE IF NOT EXISTS `brand` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `brand`
--

INSERT INTO `brand` (`id`, `nama_brand`, `created_at`, `updated_at`) VALUES
('a1a23456-0148-4e4a-9ff9-925ebb5de91c', 'Yamaha', '2026-04-25 22:12:28', '2026-04-25 22:12:28'),
('a1a23469-4ca2-470c-a650-3127a44d62b3', 'Suzuki', '2026-04-25 22:12:40', '2026-04-25 22:12:40'),
('a1a2344b-a4eb-4ea6-9ff5-66c58dc45d8a', 'Honda', '2026-04-25 22:12:21', '2026-04-25 22:12:21'),
('a1a23472-9170-447f-9a73-4c98be9d53cf', 'Kawasaki', '2026-04-25 22:12:46', '2026-04-25 22:12:46'),
('a1a2347c-41ec-4595-a30a-af407930781e', 'Ducati', '2026-04-25 22:12:53', '2026-04-25 22:12:53'),
('a1a2348b-ce9d-41c2-b7ee-8db9a6ad5c53', 'KTM', '2026-04-25 22:13:03', '2026-04-25 22:13:03'),
('a1a2349e-cdd0-4cff-a760-3dfe0e7f72fe', 'Mitsubishi Motors', '2026-04-25 22:13:15', '2026-04-25 22:13:15'),
('a1a234ac-13e8-4ce9-8cef-f624a8934537', 'Nissan', '2026-04-25 22:13:24', '2026-04-25 22:13:24'),
('a1a234b7-b6e1-49ff-a54b-e62c411964ef', 'Daihatsu', '2026-04-25 22:13:32', '2026-04-25 22:13:32'),
('a1a234c1-d90d-4176-a76a-29c39e60eac1', 'Mazda', '2026-04-25 22:13:38', '2026-04-25 22:13:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
('a1a238da-0503-43fa-be5e-c7ebe7c022ec', 'Matic', '2026-04-25 22:25:05', '2026-04-25 22:25:05'),
('a1a238e3-4203-4ec2-bbf6-b769a1c74330', 'Sport', '2026-04-25 22:25:11', '2026-04-25 22:25:11'),
('a1a238ea-f8e0-4355-a921-6ab4fcf8fd19', 'Bebek', '2026-04-25 22:25:16', '2026-04-25 22:25:16'),
('a1a238f2-c81e-4722-a248-b2bb8a441dd4', 'Trail', '2026-04-25 22:25:22', '2026-04-25 22:25:22'),
('a1a238fb-1b8f-4907-88de-1f5483ec068f', 'Touring', '2026-04-25 22:25:27', '2026-04-25 22:25:27'),
('a1a23904-9279-463e-9e14-d0c74398cb35', 'SUV', '2026-04-25 22:25:33', '2026-04-25 22:25:33'),
('a1a2390c-6027-47e7-9208-9bedb6f772d6', 'MPV', '2026-04-25 22:25:38', '2026-04-25 22:25:38'),
('a1a23916-30a4-4885-99ed-5b97c715960d', 'Sedan', '2026-04-25 22:25:45', '2026-04-25 22:25:45'),
('a1a23921-a53f-4cbf-99d3-409668ac81cf', 'Hatchback', '2026-04-25 22:25:52', '2026-04-25 22:25:52'),
('a1a2392b-19ff-4f15-b1d7-a7a9a6db62ae', 'Pickup', '2026-04-25 22:25:58', '2026-04-25 22:25:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

DROP TABLE IF EXISTS `keranjang`;
CREATE TABLE IF NOT EXISTS `keranjang` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_produk` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjang_user_id_kode_produk_unique` (`user_id`,`kode_produk`),
  KEY `keranjang_kode_produk_foreign` (`kode_produk`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id`, `user_id`, `kode_produk`, `jumlah`, `created_at`, `updated_at`) VALUES
('ac617b4e-518d-4b54-8826-af12c166be6e', 'a1a20ae7-8650-4235-ae28-a50265a307d1', 'PRD002', 1, '2026-04-25 23:18:48', '2026-04-25 23:18:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_04_11_000001_create_kategori_table', 1),
(6, '2024_04_11_000002_create_brand_table', 1),
(7, '2024_04_11_000003_create_produk_table', 1),
(8, '2024_04_11_000004_create_pembelian_table', 1),
(9, '2026_04_11_000001_create_keranjang_table', 2),
(10, '2026_04_11_000002_add_nama_to_users_table', 2),
(11, '2026_04_11_000003_update_pembelian_status_values', 3),
(12, '2026_04_12_000001_add_profile_pesanan_fields', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('adilaramadhan25@gmail.com', '$2y$10$6wT48q.C.agvxSlAyghsBOch/NMi.DYtVJzKrdu41KgdKbGIgRhCO', '2026-04-11 09:03:52'),
('pusat@bengkel.test', '$2y$10$t1Tvoq8zXRLbUxhXV4TWWehFEWFoPin23Ge0ryhbqZM/ZYqZ31gVy', '2026-04-25 20:33:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

DROP TABLE IF EXISTS `pembelian`;
CREATE TABLE IF NOT EXISTS `pembelian` (
  `id_pembelian` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_produk` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL,
  `total_bayar` bigint UNSIGNED NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pesanan_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resi_pengiriman` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_pembelian`),
  KEY `pembelian_user_id_foreign` (`user_id`),
  KEY `pembelian_kode_produk_foreign` (`kode_produk`),
  KEY `pembelian_pesanan_id_index` (`pesanan_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `user_id`, `kode_produk`, `jumlah`, `total_bayar`, `tanggal_transaksi`, `status`, `created_at`, `updated_at`, `pesanan_id`, `metode_pembayaran`, `resi_pengiriman`) VALUES
('8fb24eab-d9e8-4b96-b416-750660447e23', 'a1a20ae7-8650-4235-ae28-a50265a307d1', 'PRD009', 2, 700000, '2026-04-25 23:23:59', 'pending', '2026-04-25 23:23:59', '2026-04-25 23:23:59', '7318546c-2d27-4ca3-a103-8487e2a32fad', 'bank', NULL),
('9aef3841-f4d6-4365-a7e7-78f292b0a47e', 'a1a20ae7-8650-4235-ae28-a50265a307d1', 'PRD004', 1, 30000, '2026-04-25 23:22:27', 'diproses', '2026-04-25 23:22:27', '2026-04-25 23:24:44', '3d4d2382-4e47-49df-9c1a-f76b7c93b906', 'bank', NULL),
('e9aaf83d-02a9-4bf2-9682-7580c913343f', 'a1a20ae7-8650-4235-ae28-a50265a307d1', 'PRD005', 1, 150000, '2026-04-25 23:23:59', 'pending', '2026-04-25 23:23:59', '2026-04-25 23:23:59', '7318546c-2d27-4ca3-a103-8487e2a32fad', 'bank', NULL),
('0c36dca7-2d51-4430-891c-bbaef06e7d3a', 'a1a20ae7-8650-4235-ae28-a50265a307d1', 'PRD001', 1, 70000, '2026-04-25 23:22:27', 'diproses', '2026-04-25 23:22:27', '2026-04-25 23:24:44', '3d4d2382-4e47-49df-9c1a-f76b7c93b906', 'bank', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

DROP TABLE IF EXISTS `produk`;
CREATE TABLE IF NOT EXISTS `produk` (
  `kode_produk` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` bigint UNSIGNED NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kode_produk`),
  KEY `produk_kategori_id_foreign` (`kategori_id`),
  KEY `produk_brand_id_foreign` (`brand_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`kode_produk`, `nama_produk`, `tipe_kendaraan`, `kategori_id`, `harga`, `stok`, `gambar`, `brand_id`, `created_at`, `updated_at`) VALUES
('PRD001', 'Oli Mesin', 'Motor', 'a1a238da-0503-43fa-be5e-c7ebe7c022ec', 70000, 19, 'produk/qjEYmT9JORxs3UBfcJkpdDCwRiKqzQPcarO6YOsf.jpg', 'a1a2344b-a4eb-4ea6-9ff5-66c58dc45d8a', '2026-04-25 22:39:13', '2026-04-25 23:22:27'),
('PRD002', 'Filter Oli', 'Mobil', 'a1a238da-0503-43fa-be5e-c7ebe7c022ec', 150000, 25, 'produk/IsUiV7ihxXFOThp7ogTdCrDfbt6Xz4FuXuaPkHPE.jpg', 'a1a23456-0148-4e4a-9ff9-925ebb5de91c', '2026-04-25 22:55:28', '2026-04-25 22:55:28'),
('PRD003', 'Filter Udara', 'Motor', 'a1a238da-0503-43fa-be5e-c7ebe7c022ec', 35000, 25, 'produk/Ty5QMKr9s5gOIrbflTpvuHBjL5wTV93NCJD8E8gz.jpg', 'a1a2344b-a4eb-4ea6-9ff5-66c58dc45d8a', '2026-04-25 22:57:15', '2026-04-25 22:57:15'),
('PRD004', 'Busi', 'Motor', 'a1a238ea-f8e0-4355-a921-6ab4fcf8fd19', 30000, 24, 'produk/wjY1yoa2Zbyasl6RyYGBxLbFbNC61AR4Or47uwzM.jpg', 'a1a23456-0148-4e4a-9ff9-925ebb5de91c', '2026-04-25 22:58:46', '2026-04-25 23:22:27'),
('PRD005', 'Kampas Rem', 'Motor', 'a1a238e3-4203-4ec2-bbf6-b769a1c74330', 150000, 14, 'produk/mtFvx3myRNABLC1FId68FU7gO7hMIB0aPGQm9H9u.jpg', 'a1a23472-9170-447f-9a73-4c98be9d53cf', '2026-04-25 23:00:16', '2026-04-25 23:23:59'),
('PRD006', 'Cakram Rem', 'Mobil', 'a1a23916-30a4-4885-99ed-5b97c715960d', 200000, 20, 'produk/E7SKGAO909QLszn8JosoeMN554vXd1f7ZvVRyiyT.jpg', 'a1a234c1-d90d-4176-a76a-29c39e60eac1', '2026-04-25 23:02:52', '2026-04-25 23:02:52'),
('PRD007', 'Rantai Motor', 'Motor', 'a1a238ea-f8e0-4355-a921-6ab4fcf8fd19', 30000, 30, 'produk/Affb20qEAzjqvrqCCtxlkreqfxOoYfNX22iiEsSd.jpg', 'a1a2344b-a4eb-4ea6-9ff5-66c58dc45d8a', '2026-04-25 23:05:11', '2026-04-25 23:05:11'),
('PRD008', 'Gear Set (Gear Depan & Belakang)', 'Motor', 'a1a238e3-4203-4ec2-bbf6-b769a1c74330', 300000, 15, 'produk/7UhTlF7eNEw3MvUSiomUohamMJ90SHbfsL7NTxrJ.jpg', 'a1a2347c-41ec-4595-a30a-af407930781e', '2026-04-25 23:06:27', '2026-04-25 23:06:27'),
('PRD009', 'Aki / Accu', 'Mobil', 'a1a23916-30a4-4885-99ed-5b97c715960d', 350000, 8, 'produk/jjwPWZc6zf9px4Tx1CT2K5N6ieNihzWi0HrIzCTB.jpg', 'a1a23469-4ca2-470c-a650-3127a44d62b3', '2026-04-25 23:09:06', '2026-04-25 23:23:59'),
('PRD010', 'Radiator', 'Mobil', 'a1a23916-30a4-4885-99ed-5b97c715960d', 50000, 10, 'produk/FQVsgsxq7TRNVXeU4JGZSHQqrJwizXYRfmvPbWLC.jpg', 'a1a234c1-d90d-4176-a76a-29c39e60eac1', '2026-04-25 23:10:18', '2026-04-25 23:10:18'),
('PRD011', 'Kipas Radiator', 'Mobil', 'a1a23916-30a4-4885-99ed-5b97c715960d', 100000, 10, 'produk/FAcVFtky4adA7UEpntTMRtxTpMa3lUhiebcxzmzw.jpg', 'a1a2349e-cdd0-4cff-a760-3dfe0e7f72fe', '2026-04-25 23:11:36', '2026-04-25 23:17:17'),
('PRD012', 'Alternator', 'Mobil', 'a1a2392b-19ff-4f15-b1d7-a7a9a6db62ae', 500000, 0, 'produk/mdt6SxPU5PLKmNj8Z7rfDGIWC89gZz8PF9QMux2k.jpg', 'a1a2349e-cdd0-4cff-a760-3dfe0e7f72fe', '2026-04-25 23:13:01', '2026-04-25 23:17:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('ADM_PUSAT','ADM_CAB','User') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_hp` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `nama`, `alamat`, `no_hp`) VALUES
('a184a347-8541-48c7-8990-4bf6847363a1', 'adminpusat', 'pusat@bengkel.test', '$2y$10$8YqrLqCX/8q2i7bHDOJZQOxbfS2ppw8N2GVI3n5UeyOCnjVeo8jhq', 'ADM_PUSAT', 'yIBKYQpJNUQ8mpvUK05Kp1tIUI0EjnvadYr2USDPb72GGb4hK4T6ZMLJDf0s', '2026-04-11 05:27:51', '2026-04-25 20:11:24', NULL, NULL, NULL),
('a184a347-a11b-423a-a579-790370180084', 'admincabang', 'cabang@bengkel.test', '$2y$10$IRL.A/qG7AhSHjtPYsFoDOWRCt3wXX/gg0j3rVGyJ9H91G0mHxnH.', 'ADM_CAB', 'ntX4VnZH3khlQyde1WX5qK23pK52v1GxcY5r0pVNZX5TrtoH1FaVPw8awnb5', '2026-04-11 05:27:51', '2026-04-25 20:12:44', 'ADILA RAMADHAN', NULL, NULL),
('a1a20ae7-8650-4235-ae28-a50265a307d1', 'Adila', 'adila@gmail.com', '$2y$10$HWfVAvf3to3CyiWmrZu0UOiBhZ5eO8cQZ.W67uhFMAvBXe.LT7LJ2', 'User', 's3Zxg3y5rgBYKkVoA0wV9uoNJTwpyXfaEx3gpjEDXQreCgMZmP7u4JWHZqh0', '2026-04-25 20:16:37', '2026-04-25 20:18:54', NULL, 'Jl. Kartini XII', '085700009999'),
('a1a239ab-644c-47af-88d9-d9a94006aafd', 'RAJA', 'raja@gmail.com', '$2y$10$hiF5BDTJW5gh1FsLEVjWG.ugSl1PU/A2IBWdDN/vHNezRM0bhmltm', 'ADM_CAB', NULL, '2026-04-25 22:27:23', '2026-04-25 22:27:23', 'RAJA BEJO', NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
