-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Feb 2026 pada 07.18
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
-- Database: `perpustakaan2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `penulis` varchar(255) DEFAULT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `tahun_terbit` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `deskripsi`, `cover`, `stok`) VALUES
(2, 4, 'Pengantar Ilmu Politik', 'Balidin Dongoran, S.T.', 'CV Mandala Jailani', '2008', 'Kajian dasar-dasar ilmu politik dan struktur kekuasaan dalam sistem demokrasi.\r\n\r\n', '1752217127_buku1.jpg', 1),
(7, 4, 'Sistem Pemerintahan Indonesia', 'Indah Mangunsong', 'UD Jailani Iswahyudi', '2005', 'Menjelaskan model sistem presidensial dan peran lembaga negara di Indonesia.\r\n', '1752217197_buku2.jpg', 1),
(8, 4, 'Reformasi Birokrasi Di Indonesia', 'R.A.Tiara Hidayat', 'CV Siregar', '2013', 'Studi reformasi birokrasi dan peran ASN dalam modernisasi administrasi.', '1752217232_buku3.png', 0),
(9, 4, 'Dinamika Politik Lokal', 'Sabrina Yuliarti, S.Pt', 'Perum Prasasta Marpaung', '2012', 'Menganalisis hubungan pusat-daerah dan kontestasi politik lokal.', '1752217244_buku4.jpg', 1),
(10, 4, 'Kepartaian dan Pemilu di Indonesia', 'Gabriella Yolanda', 'PD Yuniar Haryanti (Persero) Tbk', '2012', 'Membahas sejarah, fungsi, dan dinamika partai politik dalam demokrasi Indonesia.', '1752217254_buku5.jpeg', 1),
(11, 6, 'Dasar-dasar Ilmu Hukum', 'Aswani Waskita', 'PT Prayoga (Persero) Tbk', '2018', 'Pengantar teori dan cabang hukum di Indonesia. Cocok untuk pemula.', '1752217263_buku6.jpg', 1),
(12, 6, 'Hukum Tata Negara Indonesia', 'Dt. Bakiman Prakasa', 'PD Laksita Laksmiwati', '2006', 'Uraian struktur dan fungsi lembaga negara menurut konstitusi.', NULL, 1),
(13, 6, 'Hukum Administrasi Negara', 'Dr. Mitra Laksita, S.E.I', 'UD Pratama Hakim', '2005', 'Penjelasan hak dan kewajiban administrasi dalam pelaksanaan pemerintahan.', NULL, 2),
(14, 6, 'Prosedur Legislasi di Daerah', 'Ir. Azalea Safitri', 'PD Wahyuni', '2007', 'Panduan teknis dan yuridis proses pembentukan perda.', NULL, 1),
(15, 6, 'Analisis UU Pemerintahan Daerah', 'T. Cahyadi Tampubolon', 'CV Uwais', '2011', 'Ulasan UU No. 23 Tahun 2014 dan pelaksanaannya di daerah.', NULL, 1),
(16, 3, 'Ekonomi Makro Daerah', 'Dr. Rahmat Suryadi', 'Prenada Media', '2021', 'Buku ini membahas teori dan praktik ekonomi makro yang diaplikasikan dalam konteks pemerintahan daerah.', NULL, 1),
(17, 3, 'Manajemen Keuangan Daerah', ' Ir. Dedi Sunarya, M.M.', 'Rajawali Pers', '2020', 'Panduan praktis pengelolaan APBD dan strategi efisiensi fiskal daerah.', NULL, 1),
(18, 3, 'APBD dan Perencanaan Pembangunan', 'Lilis Kartikasari', 'Gava Media', '2019', 'Mengulas sinkronisasi antara APBD dengan rencana jangka menengah dan panjang daerah.', NULL, 1),
(19, 3, 'Pembangunan Berbasis Masyarakat', 'Ahmad Hidayat', 'Pustaka Pelajar', '2021', 'Pendekatan partisipatif dalam pembangunan untuk memperkuat peran warga.', NULL, 1),
(20, 3, 'Perencanaan Pembangunan Daerah', 'H. Bambang Sulistyo', 'Mitra Wacana Media', '2018', 'Strategi teknokratis dan partisipatif dalam RPJMD dan Renstra SKPD.', NULL, 1),
(21, 7, 'Kearifan Lokal Jawa Barat', 'Dr. Nia Kurniasih', 'Alfabeta', '2018', 'Menggali nilai-nilai tradisional sebagai dasar pembangunan sosial-budaya.', NULL, 1),
(22, 7, 'Strategi Pemberdayaan Masyarakat', 'Teten Rukmana', 'Deepublish', '2020', 'Konsep dan metode pemberdayaan masyarakat berbasis potensi lokal.', NULL, 1),
(23, 7, 'Pluralisme dan Integrasi Sosial', 'Siti Mariam', 'Pustaka Obor', '2021', 'Tantangan keberagaman budaya dalam pembangunan sosial.\r\n\r\n', NULL, 1),
(24, 7, 'Sejarah Budaya Sunda', 'Ajip Rosidi', 'Kiblat Buku Utama', '2016', 'Kajian mendalam tentang budaya dan tradisi Sunda dari masa ke masa.\r\n\r\n', NULL, 1),
(25, 7, 'Sosiologi Pedesaan di Jawa Barat', 'Dadan Sutisna', 'LKiS', '2022', 'Dinamika sosial dan perubahan struktur masyarakat desa.\r\n', NULL, 1),
(26, 8, 'Manajemen Lingkungan Hidup', 'Endang Sutrisno', 'Rajagrafindo ', '2018', 'Prinsip dan praktik pengelolaan lingkungan yang berkelanjutan.', NULL, 1),
(27, 8, 'Tata Ruang Wilayah Jawa Barat', 'Dinas Bappeda Jabar', 'Pemerintah Provinsi Jabar', '2021', 'Dokumen perencanaan ruang sebagai dasar pengembangan wilayah.\r\n\r\n', NULL, 1),
(28, 8, 'Pengelolaan Sampah Berkelanjutan', ' Ir. Taufik Hidayat', 'Penerbit Andi', '2020', 'Model 3R (Reduce, Reuse, Recycle) dan solusi kebijakan.', NULL, 1),
(29, 8, 'Konservasi Alam dan Keanekaragaman Hayati', ' Herlina Dewi', 'Gadjah Mada University Press', '2019', 'Strategi pelestarian lingkungan dan spesies lokal.', NULL, 1),
(30, 8, 'Dampak Perubahan Iklim Regional', 'Arif Prasetyo', 'Deepublish', '2022', 'Studi kasus dampak perubahan iklim di Jawa Barat.', NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `rak` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `kategori`, `rak`) VALUES
(3, 'Ekonomi dan Pembangunan Daerah', 'A1'),
(4, 'Politik Dan Pemerintahan', 'B1'),
(6, 'Hukum Dan Perundang-undangan', 'B2'),
(7, 'Sosial Dan Budaya Lokal', 'C1'),
(8, 'Lingkungan Hidup dan Tata Ruang', 'C1'),
(11, 'Novel', 'D1'),
(12, 'Fiksi Ilmiah', 'D4');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `periode_awal` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `tanggal_cetak` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `id_user`, `periode_awal`, `periode_akhir`, `tanggal_cetak`) VALUES
(3, 14, '2025-07-01', '2025-07-22', '2025-07-22 11:14:53'),
(4, 14, '2025-07-01', '2025-07-23', '2025-07-23 10:02:18'),
(5, 14, '2025-08-01', '2025-08-03', '2025-08-03 08:53:36'),
(6, 14, '2025-05-01', '2025-08-03', '2025-08-03 08:55:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `tanggal_peminjaman` varchar(255) DEFAULT NULL,
  `tanggal_pengembalian` varchar(255) DEFAULT NULL,
  `status_peminjaman` enum('dipinjam','dikembalikan','terlambat') DEFAULT NULL,
  `notifikasi` enum('belum','sudah') DEFAULT 'belum',
  `id_laporan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_buku`, `tanggal_peminjaman`, `tanggal_pengembalian`, `status_peminjaman`, `notifikasi`, `id_laporan`) VALUES
(1, 4, 8, '2025-01-22', '2025-01-25', 'dikembalikan', 'belum', NULL),
(2, 3, 7, '2025-01-22', '2025-01-23', 'terlambat', 'belum', NULL),
(3, 3, 2, '', '2025-01-22', 'terlambat', 'belum', NULL),
(4, 5, 8, '2025-01-22', '2025-01-24', 'terlambat', 'belum', NULL),
(5, 5, 9, '2025-01-23', '2025-01-25', 'terlambat', 'belum', NULL),
(6, 9, 2, '2025-01-16', '2025-01-22', 'terlambat', 'belum', NULL),
(9, 9, 8, '2025-01-29', '2025-02-13', 'terlambat', 'belum', NULL),
(10, 9, 9, '2025-01-30', '2025-02-02', 'terlambat', 'belum', NULL),
(11, 15, 8, '2025-06-13', '2025-06-13', 'dikembalikan', 'belum', 6),
(13, 18, 9, '2025-06-15', '2025-07-21', 'dikembalikan', 'belum', 6),
(14, 15, 2, '2025-06-19', '2025-07-16', 'dikembalikan', 'belum', 6),
(15, 15, 2, '2025-06-19', '2025-07-16', 'dikembalikan', 'belum', 6),
(16, 15, 13, '2025-07-16', '2025-07-21', 'dikembalikan', 'belum', 3),
(17, 15, 2, '2025-07-21', '2025-08-04', 'dikembalikan', 'belum', 3),
(18, 18, 7, '2025-07-21', '2025-07-21', 'dikembalikan', 'belum', 3),
(19, 18, 8, '2025-07-21', '2025-07-21', 'dikembalikan', 'belum', 3),
(20, 15, 10, '2025-07-21', '2025-08-04', 'dikembalikan', 'belum', 3),
(21, 15, 7, '2025-07-23', '2025-08-04', 'dikembalikan', 'belum', 6),
(22, 15, 13, '2025-07-24', '2025-07-24', 'dikembalikan', 'belum', 6),
(23, 15, 15, '2025-08-01', '2025-08-01', 'dikembalikan', 'belum', 5),
(24, 24, 9, '2025-08-03', '2025-08-03', 'dikembalikan', 'belum', 5),
(26, 24, 9, '2025-08-03', '2025-08-04', 'terlambat', 'belum', NULL),
(27, 14, 9, '2025-08-04', '2025-08-04', 'dikembalikan', 'belum', NULL),
(28, 14, 11, '2025-08-05', '2025-08-05', 'dikembalikan', 'belum', NULL),
(29, 14, 11, '2025-08-05', '2025-10-13', 'dikembalikan', 'belum', NULL),
(30, 15, 8, '2025-08-05', '2025-08-06', 'terlambat', 'belum', NULL),
(31, 14, 2, '2025-10-13', '2025-10-14', 'dikembalikan', 'belum', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `ulasan` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_user`, `id_buku`, `ulasan`, `rating`, `tanggal`) VALUES
(1, 1, 8, 'Menarik dan kata-katanya sangat baku dan enak dibaca', 5, '2025-08-03 21:37:58'),
(2, 1, 7, 'yoi bro jalan yeh', 8, '2025-08-03 21:37:58'),
(5, 1, 7, 'kumha ey', 1, '2025-08-03 21:37:58'),
(6, 3, 7, 'Bagus baget', 10, '2025-08-03 21:37:58'),
(7, 9, 7, 'Bagus Bgt ey', 5, '2025-08-03 21:37:58'),
(9, 18, 9, 'bagus deh pengen baca lagi apalagi kalo dibuat film kayaknya bakal laris wkwk', 10, '2025-08-03 21:37:58'),
(12, 14, 2, 'mantap', 1, '2025-08-03 21:37:58'),
(14, 24, 2, 'lumayan lah ya benar\" pengantar ilmu politik yang bagus wkwk', 9, '2025-08-03 16:46:02'),
(27, 24, 9, 'emang ada dinamikanya ya seru sih karna isu yang di ambil kebanyakan adalah true story wkwk', NULL, '2025-08-03 16:48:38'),
(46, 24, 9, 'p', 1, '2025-08-03 16:54:16'),
(55, 24, 12, 'GAk ada covernya ini', 6, '2025-08-03 22:31:54'),
(56, 24, 12, 'bagus lah ya', 5, '2025-08-03 22:40:19'),
(57, 14, 2, 'Over all cukup membantu lah ya untuk newbie ini', 5, '2025-08-03 22:48:22'),
(58, 14, 2, 'lumayan ya untuk penjelasnnya tidak terlalu deskriptip ', 4, '2025-10-13 14:40:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telepon` varchar(255) DEFAULT NULL,
  `level` enum('admin','petugas','peminjam') DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `email`, `alamat`, `no_telepon`, `level`, `foto`, `reset_token`, `reset_expiry`) VALUES
(1, 'Darma Karma', 'Admin1', '482c811da5d5b4bc6d497ffa98491e38', 'admin@gmail.com', 'Bandung selatan ciwidey', '0812774645', 'admin', 'OIP.jpg', NULL, NULL),
(2, 'Petugas 1', 'petugas', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'petugas@gmail.com', 'cukungkuralk', '07882973984', 'petugas', NULL, NULL, NULL),
(3, 'Deriana', 'deriana', 'e27a6d59ee1cc144e7869fc6cd1b67df', 'deriana@gmail.com', 'cipuspa', '0813676472', 'peminjam', NULL, NULL, NULL),
(4, 'Peminjam 1', 'peminjam1', 'd192e8083fb41156babcab75c345cccf', 'peminjam1@gmail.com', 'Bojong waru kaler', '081231223133', 'peminjam', NULL, NULL, NULL),
(5, 'fadil', 'fadil', '9063eb76c0cc024f54d08e4afdf284a3', 'fadil@gmail.com', 'pangandaran', '090762135241', 'peminjam', NULL, NULL, NULL),
(6, 'fadil2', 'fadil2', '9063eb76c0cc024f54d08e4afdf284a3', 'fadil@gmail.com', 'pangandaran', '090762135241', 'peminjam', NULL, NULL, NULL),
(9, 'Taufik Munawar', 'opik', '$2y$10$jJSoFa9fPW01AU9wbcEXj.Q7X3xcLdoMa3ie0g3g9GZwOAbHQRTJa', 'mmtaufik20@gmail.com', 'Ciwidey Kaler', '081356675673', 'peminjam', 'https://www.gravatar.com/avatar/e4c19967a46a04ec89df863763c72e01', '8983eb30f6c09edc483c7e56306a7a85', '2025-04-28 16:07:01'),
(12, 'Yani Kusuma', 'yani12', 'd6f409f68b31d9b41b62b7997a148084', 'yani12@gmail.com', 'bandung', '08498978758', 'admin', 'https://www.gravatar.com/avatar/ef612458dca219af6f1ccd1428251942', NULL, NULL),
(14, 'Yushi', 'yushi123', 'c938d90e65c29b0556104baa66da6070', 'yushi12@gmail.com', 'Cianjur Kaler', '08498978758', 'admin', 'https://www.gravatar.com/avatar/ef612458dca219af6f1ccd1428251942', NULL, NULL),
(15, 'Taufik Munawar', 'Taufik20', 'a96697c9ced48372369b18fb47c003c0', 'mmtaufik20@gmail.com', 'Ciwid88', '081222798438', 'peminjam', 'https://www.gravatar.com/avatar/e4c19967a46a04ec89df863763c72e01', NULL, NULL),
(16, 'Dani Sugara', 'dani23', '8fc828b696ba1cd92eab8d0a6ffb17d6', 'dani@gmail.com', 'pangandaran', '0987654345', 'petugas', 'https://www.gravatar.com/avatar/3bccd59be0a57b39bdd9b2760702795e', NULL, NULL),
(18, 'Dea Kursari', 'Dea21', '1b7076746accde285991d21c7dd87849', 'dea21@gmail.com', 'Cikalong kaler', '0867567864456', 'peminjam', 'https://www.gravatar.com/avatar/2e66608e85d8dfab870dd9df33db5c2a', NULL, NULL),
(20, 'Daniel Diandra', 'daniel12', '$2y$10$ZgT6pqEF7Dz1dG1Qooy87.atsSb7I8IbC08oBvTY.mUq6BUqSKAVC', 'daniel21@gmail.com', 'Cinunuk', '090762135241', 'admin', NULL, NULL, NULL),
(22, 'Januar Ari', 'januar12', '$2y$10$Z42KJL5PNCXkU2MPMibhgeg4GOEy88BbzyDOtDaK2hU/wzXQ.me/S', 'januar@gmail.com', 'Alama Endah', '0836387322', 'petugas', NULL, NULL, NULL),
(23, 'Syadira Rashid', 'sadira34', '$2y$10$Q6za01P0HqUj5aBb6qWlpucmZfyET5L7nmcMUHGiglmRpeZJU2Uoe', 'sadira34@gmail.com', 'Bandung Selatan', '073974648', 'admin', NULL, NULL, NULL),
(24, 'Syadira Rashid', 'sadira34', '482c811da5d5b4bc6d497ffa98491e38', 'sadira34@gmail.com', 'Sukabumi', '073974648', 'peminjam', 'https://www.gravatar.com/avatar/b64f0d2c162c3e6d899c0914afb3f007', NULL, NULL),
(25, 'Yura Syahida', 'yura23', '5d276be2da8e731187a6852c7a5bca69', 'yura23@gmail.com', 'Cikutra Selatan', '0876767537782', 'petugas', 'https://www.gravatar.com/avatar/2fbcb25bd3d275dc1b4fa0c0488e023b', NULL, NULL),
(27, 'Lee Leo', 'leeleo12', '657b298b04e033810343842f993c9817', 'leeleo12@gmail.com', 'Korea Selatan', '0876767537782', 'peminjam', 'https://www.gravatar.com/avatar/e0266b9cfc54b4810903d8379dd01893', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `fk_laporan` (`id_laporan`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`) ON DELETE SET NULL,
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
