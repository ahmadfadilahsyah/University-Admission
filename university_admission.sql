-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Bulan Mei 2026 pada 09.43
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_admission`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `doc_reviews`
--

CREATE TABLE `doc_reviews` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `reviewed_by` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('approved','rejected','revision') DEFAULT 'approved',
  `reviewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `doc_reviews`
--

INSERT INTO `doc_reviews` (`id`, `registration_id`, `reviewed_by`, `notes`, `status`, `reviewed_at`) VALUES
(1, 1, 1, '', 'approved', '2026-05-18 07:09:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('draft','submitted','doc_review','exam_scheduled','exam_done','announced','reenrolled','completed') DEFAULT 'draft',
  `id_card_path` varchar(255) DEFAULT NULL,
  `diploma_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `exam_score` int(11) DEFAULT NULL,
  `decision` enum('pending','accepted','rejected') DEFAULT 'pending',
  `announcement_text` text DEFAULT NULL,
  `reenrollment_payment_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `registrations`
--

INSERT INTO `registrations` (`id`, `user_id`, `status`, `id_card_path`, `diploma_path`, `photo_path`, `exam_date`, `exam_score`, `decision`, `announcement_text`, `reenrollment_payment_status`, `created_at`, `updated_at`) VALUES
(1, 2, 'completed', 'uploads/1779087936_Tugas Kisi-kisi UAS.pdf', 'uploads/1779087936_Tugas Kisi-kisi UAS.pdf', 'uploads/1779087936_Tugas Kisi-kisi UAS.pdf', '2026-05-18', 80, 'accepted', 'Selamat, Anda dinyatakan diterima sebagai mahasiswa baru.', 'paid', '2026-05-18 07:05:36', '2026-05-18 07:11:01'),
(2, 3, 'submitted', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(3, 4, 'doc_review', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(4, 5, 'exam_scheduled', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(5, 6, 'exam_done', NULL, NULL, NULL, NULL, 16, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(6, 7, 'announced', NULL, NULL, NULL, NULL, 19, 'rejected', NULL, 'paid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(7, 8, 'completed', NULL, NULL, NULL, NULL, 43, 'accepted', NULL, 'paid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(8, 9, '', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(9, 10, 'submitted', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(10, 11, 'doc_review', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(11, 12, 'exam_done', NULL, NULL, NULL, NULL, 86, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(12, 13, 'announced', NULL, NULL, NULL, NULL, 99, 'rejected', NULL, 'paid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(13, 14, 'completed', NULL, NULL, NULL, NULL, 14, 'accepted', NULL, 'paid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(14, 15, 'exam_scheduled', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57'),
(15, 16, 'draft', NULL, NULL, NULL, NULL, NULL, 'pending', NULL, 'unpaid', '2026-05-18 07:33:57', '2026-05-18 07:33:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('candidate','admin') DEFAULT 'candidate',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Universitas', 'admin@univ.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-05-18 06:38:54'),
(2, 'Ahmad Fadilah Syah', 'ahmadfadilahsyah@gmail.com', '$2y$10$Zzg.esYBlhzGwUnkOgoPkOi092NJCVN0bSR9hF62Jvirzxk0LTqO.', 'candidate', '2026-05-18 07:04:55'),
(3, 'Putri Maharani', 'putri.maharani@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(4, 'Rizki Pratama', 'rizki.pratama@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(5, 'Nadia Anjani', 'nadia.anjani@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(6, 'Muhammad Fauzan', 'fauzan.m@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(7, 'Sarah Amelia', 'sarah.amelia@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(8, 'Dian Purnama', 'dian.purnama@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(9, 'Andi Wijaya', 'andi.wijaya@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(10, 'Rina Febrianti', 'rina.febrianti@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(11, 'Bayu Saputra', 'bayu.saputra@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(12, 'Lestari Handayani', 'lestari.handayani@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(13, 'Eko Prasetyo', 'eko.prasetyo@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(14, 'Mega Utami', 'mega.utami@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(15, 'Aditya Nugroho', 'aditya.nugroho@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49'),
(16, 'Citra Kirana', 'citra.kirana@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate', '2026-05-18 07:31:49');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `doc_reviews`
--
ALTER TABLE `doc_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indeks untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `doc_reviews`
--
ALTER TABLE `doc_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `doc_reviews`
--
ALTER TABLE `doc_reviews`
  ADD CONSTRAINT `doc_reviews_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`),
  ADD CONSTRAINT `doc_reviews_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
