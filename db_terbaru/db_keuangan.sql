-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Jun 2024 pada 09.01
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_keuangan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_admin`
--

CREATE TABLE `data_admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_admin`
--

INSERT INTO `data_admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Admin', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_keluar`
--

CREATE TABLE `data_keluar` (
  `id_keluar` int(11) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `jumlah` varchar(50) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_keluar`
--

INSERT INTO `data_keluar` (`id_keluar`, `tanggal_keluar`, `jumlah`, `keterangan`) VALUES
(11, '2024-06-15', '4000000', 'Penggajian Karyawan'),
(12, '2024-06-15', '5000000', 'Penggajian Karyawan'),
(13, '2024-06-15', '6000000', 'Penggajian Karyawan'),
(14, '2024-06-15', '3000000', 'Penggajian Karyawan'),
(15, '2024-06-15', '2000000', 'Penggajian Karyawan'),
(16, '2024-06-17', '108000', 'galon le mineral 6x18'),
(17, '2024-06-17', '105000', 'kabel rol 3×35'),
(18, '2024-06-18', '100000', 'tinta printer'),
(19, '2024-06-18', '109000', 'kertas A3'),
(20, '2024-06-18', '56000', 'kertas A4'),
(21, '2024-06-18', '300000', 'wifi per bulan'),
(22, '2024-06-18', '15000', 'jilid gambar A3'),
(23, '2024-06-18', '1000000', 'perjalan dinas ke Bandung pp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_masuk`
--

CREATE TABLE `data_masuk` (
  `id_masuk` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_masuk`
--

INSERT INTO `data_masuk` (`id_masuk`, `tanggal_masuk`, `jumlah_masuk`, `keterangan`) VALUES
(32, '2024-06-16', 7000000, 'pembayaran invoice 25%'),
(33, '2024-06-16', 8000000, 'pembayaran invoice 65%'),
(34, '2024-06-16', 10000000, 'pembayaran invoice 100%'),
(35, '2024-06-16', 9000000, 'pembayaran invoice 75%'),
(36, '2024-06-16', 3000000, 'pembayaran invoice 30%'),
(37, '2024-06-16', 5000000, 'pembayaran invoice 55%'),
(38, '2024-06-16', 2000000, 'pembayaran invoice 15%'),
(39, '2024-06-16', 6000000, 'pembayaran invoice 60%');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_penggajian`
--

CREATE TABLE `data_penggajian` (
  `id_penggajian` int(11) NOT NULL,
  `nip` int(11) NOT NULL,
  `tanggal_gaji` date NOT NULL,
  `nama_karyawan` varchar(100) NOT NULL,
  `banyak_gaji` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_penggajian`
--

INSERT INTO `data_penggajian` (`id_penggajian`, `nip`, `tanggal_gaji`, `nama_karyawan`, `banyak_gaji`) VALUES
(7, 18873332, '2024-06-15', 'IRWAN SAPUTRA', '4000000'),
(8, 1442366373, '2024-06-15', 'M. REZA KURNIAWAN', '5000000'),
(9, 144334772, '2024-06-15', 'RIYADIH HIYADATULLAH', '6000000'),
(10, 1166388235, '2024-06-15', 'M. RIKFI FADILLAH', '3000000'),
(11, 1123336683, '2024-06-15', 'ADITYA BAYU NUGROHO', '2000000');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_admin`
--
ALTER TABLE `data_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `data_keluar`
--
ALTER TABLE `data_keluar`
  ADD PRIMARY KEY (`id_keluar`);

--
-- Indeks untuk tabel `data_masuk`
--
ALTER TABLE `data_masuk`
  ADD PRIMARY KEY (`id_masuk`);

--
-- Indeks untuk tabel `data_penggajian`
--
ALTER TABLE `data_penggajian`
  ADD PRIMARY KEY (`id_penggajian`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `data_admin`
--
ALTER TABLE `data_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `data_keluar`
--
ALTER TABLE `data_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `data_masuk`
--
ALTER TABLE `data_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `data_penggajian`
--
ALTER TABLE `data_penggajian`
  MODIFY `id_penggajian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
