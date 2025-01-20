-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Jan 2025 pada 10.56
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simpu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_belanja`
--

CREATE TABLE `rekening_belanja` (
  `id_rekening_belanja` int(10) NOT NULL,
  `kode_rekening_belanja` char(50) NOT NULL,
  `nama_rekening_belanja` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_belanja`
--

INSERT INTO `rekening_belanja` (`id_rekening_belanja`, `kode_rekening_belanja`, `nama_rekening_belanja`) VALUES
(17, '5.1.02.01.01.0024', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor'),
(18, '5.1.02.01.01.0025', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover'),
(19, '5.1.02.01.01.0026', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak'),
(20, '5.1.02.01.01.0029', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer'),
(21, '5.1.02.01.01.0052', 'Belanja Makanan dan Minuman Rapat'),
(22, '5.1.02.02.01.0047', 'Belanja Jasa Penyelenggaraan Acara'),
(23, '5.1.02.02.05.0043', 'Belanja Sewa Hotel'),
(24, '5.1.02.04.01.0001', 'Belanja Perjalanan Dinas Biasa'),
(25, '5.1.01.01.01.0001', 'Belanja Gaji Pokok PNS'),
(26, '5.1.01.01.01.0002', 'Belanja Gaji Pokok PPPK'),
(27, '5.1.01.01.02.0001', 'Belanja Tunjangan Keluarga PNS'),
(28, '5.1.01.01.02.0002', 'Belanja Tunjangan Keluarga PPPK'),
(29, '5.1.01.01.03.0001', 'Belanja Tunjangan Jabatan PNS'),
(30, '5.1.01.01.04.0002', 'Belanja Tunjangan Fungsional PPPK'),
(31, '5.1.01.01.05.0001', 'Belanja Tunjangan Fungsional Umum PNS'),
(32, '5.1.01.01.05.0002', 'Belanja Tunjangan Fungsional Umum PPPK'),
(33, '5.1.01.01.06.0001', 'Belanja Tunjangan Beras PNS'),
(34, '5.1.01.01.06.0002', 'Belanja Tunjangan Beras PPPK'),
(35, '5.1.01.01.07.0001', 'Belanja Tunjangan PPh/Tunjangan Khusus PNS'),
(36, '5.1.01.01.07.0002', 'Belanja Tunjangan PPh/Tunjangan Khusus PPPK'),
(37, '5.1.01.01.08.0001', 'Belanja Pembulatan Gaji PNS'),
(38, '5.1.01.01.08.0002', 'Belanja Pembulatan Gaji PPPK'),
(39, '5.1.01.01.09.0001', 'Belanja Iuran Jaminan Kesehatan PNS'),
(40, '5.1.01.01.09.0002', 'Belanja Iuran Jaminan Kesehatan PPPK'),
(41, '5.1.01.01.10.0001', 'Belanja Iuran Jaminan Kecelakaan Kerja PNS'),
(42, '5.1.01.01.10.0002', 'Belanja Iuran Jaminan Kecelakaan Kerja PPPK'),
(43, '5.1.01.01.11.0001', 'Belanja Iuran Jaminan Kematian PNS'),
(44, '5.1.01.01.11.0002', 'Belanja Iuran Jaminan Kematian PPPK'),
(45, '5.1.01.01.12.0001', 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PNS'),
(46, '5.1.01.01.12.0002', 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PPPK'),
(47, '5.1.01.02.01.0001', 'Tambahan Penghasilan berdasarkan Beban Kerja PNS'),
(48, '5.1.01.02.01.0002', 'Tambahan Penghasilan berdasarkan Beban Kerja PPPK'),
(49, '5.1.01.02.03.0001', 'Tambahan Penghasilan berdasarkan Kondisi Kerja PNS'),
(50, '5.1.01.02.03.0002', 'Tambahan Penghasilan berdasarkan Kondisi Kerja PPPK'),
(51, '5.1.01.02.06.0035', 'Belanja Insentif bagi ASN atas Pemungutan Retribusi Daerah-Retribusi Jasa Usaha-Pemakaian Kekayaan Daerah'),
(52, '5.1.01.02.06.0050', 'Belanja Insentif bagi ASN atas Pemungutan Retribusi Daerah-Retribusi Perizinan Tertentu-Persetujuan Bangunan Gedung'),
(53, '5.1.02.02.01.0080', 'Belanja Honorarium Penanggungjawaban Pengelola Keuangan'),
(54, '5.1.02.01.01.0075', 'Belanja Pakaian Batik Tradisional'),
(55, '5.1.02.01.01.0032', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Perlengkapan Dinas'),
(56, '5.1.02.02.01.0003', 'Honorarium Narasumber atau Pembahas, Moderator, Pembawa Acara, dan Panitia'),
(57, '5.1.02.02.12.0001', 'Belanja Kursus Singkat/Pelatihan'),
(58, '5.1.02.02.01.0005', 'Honorarium Pemberi Keterangan Ahli, Saksi Ahli, dan Beracara'),
(59, '5.1.02.01.01.0031', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Listrik'),
(60, '5.1.02.02.01.0062', 'Belanja Langganan Jurnal/Surat Kabar/Majalah'),
(61, '5.1.02.02.09.0014', 'Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Khusus'),
(62, '5.1.02.01.01.0043', 'Belanja Natura dan Pakan-Natura'),
(63, '5.1.02.01.01.0053', 'Belanja Makanan dan Minuman Jamuan Tamu'),
(64, '5.1.02.04.01.0003', 'Belanja Perjalanan Dinas Dalam Kota'),
(65, '5.2.02.05.02.0001', 'Belanja Modal Mebel'),
(66, '5.2.02.05.02.0004', 'Belanja Modal Alat Pendingin'),
(67, '5.2.02.05.02.0006', 'Belanja Modal Alat Rumah Tangga Lainnya (Home Use)'),
(68, '5.2.02.06.01.0001', 'Belanja Modal Peralatan Studio Audio'),
(69, '5.2.02.06.01.0002', 'Belanja Modal Peralatan Studio Video dan Film'),
(70, '5.2.02.10.01.0002', 'Belanja Modal Personal Computer'),
(71, '5.2.02.10.02.0003', 'Belanja Modal Peralatan Personal Computer'),
(72, '5.1.02.01.01.0001', 'Belanja Bahan-Bahan Bangunan dan Konstruksi'),
(73, '5.1.02.01.01.0035', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Suvenir/Cendera Mata'),
(74, '5.1.02.01.01.0036', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat/Bahan untuk Kegiatan Kantor Lainnya'),
(75, '5.1.02.01.02.0009', 'Belanja Pipa-Pipa Baja'),
(76, '5.1.02.01.02.0012', 'Belanja Pipa-Pipa Plastik PVC (UPVC)'),
(77, '5.2.02.05.01.0005', 'Belanja Modal Alat Kantor Lainnya'),
(78, '5.1.02.02.01.0059', 'Belanja Tagihan Telepon'),
(79, '5.1.02.02.01.0060', 'Belanja Tagihan Air'),
(80, '5.1.02.02.01.0061', 'Belanja Tagihan Listrik'),
(81, '5.1.02.02.01.0063', 'Belanja Kawat/Faksimili/Internet/TV Berlangganan'),
(82, '5.1.02.02.04.0022', 'Belanja Sewa Electric Generating Set'),
(83, '5.1.02.02.04.0117', 'Belanja Sewa Alat Kantor Lainnya'),
(84, '5.1.02.02.04.0118', 'Belanja Sewa Mebel'),
(85, '5.1.02.02.04.0121', 'Belanja Sewa Alat Pendingin'),
(86, '5.1.02.02.04.0123', 'Belanja Sewa Alat Rumah Tangga Lainnya (Home Use)'),
(87, '5.1.02.02.04.0132', 'Belanja Sewa Peralatan Studio Audio'),
(88, '5.1.02.02.04.0416', 'Belanja Sewa Elektronik/Electric'),
(89, '5.1.02.01.01.0008', 'Belanja Bahan-Bahan/Bibit Tanaman'),
(90, '5.1.02.01.01.0027', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Benda Pos'),
(91, '5.1.02.01.01.0030', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Perabot Kantor'),
(92, '5.1.02.02.01.0016', 'Belanja Jasa Tenaga Penanganan Prasarana dan Sarana Umum'),
(93, '5.1.02.02.01.0025', 'Belanja Jasa Tenaga Kesenian dan Kebudayaan'),
(94, '5.1.02.02.01.0026', 'Belanja Jasa Tenaga Administrasi'),
(95, '5.1.02.02.01.0030', 'Belanja Jasa Tenaga Kebersihan'),
(96, '5.1.02.02.01.0031', 'Belanja Jasa Tenaga Keamanan'),
(97, '5.1.02.02.01.0045', 'Belanja Jasa Pelayanan Kearsipan'),
(98, '5.1.02.02.01.0049', 'Belanja Jasa Pencucian Pakaian, Alat Kesenian dan Kebudayaan, serta Alat Rumah Tangga'),
(99, '5.1.02.02.01.0051', 'Belanja Jasa Pengolahan Sampah'),
(100, '5.1.02.02.01.0055', 'Belanja Jasa Iklan/Reklame, Film, dan Pemotretan'),
(101, '5.1.02.02.02.0005', 'Belanja Iuran Jaminan Kesehatan bagi Non ASN'),
(102, '5.1.02.02.02.0006', 'Belanja Iuran Jaminan Kecelakaan Kerja bagi Non ASN'),
(103, '5.1.02.02.02.0007', 'Belanja Iuran Jaminan Kematian bagi Non ASN'),
(104, '5.1.02.02.04.0035', 'Belanja Sewa Kendaraan Dinas Bermotor Perorangan'),
(105, '5.1.02.01.01.0004', 'Belanja Bahan-Bahan Bakar dan Pelumas'),
(106, '5.1.02.02.01.0067', 'Belanja Pembayaran Pajak, Bea, dan Perizinan'),
(107, '5.1.02.03.02.0009', 'Belanja Pemeliharaan Alat Besar-Alat Besar Darat-Loader'),
(108, '5.1.02.03.02.0036', 'Belanja Pemeliharaan Alat Angkutan-Alat Angkutan Darat Bermotor-Kendaraan Bermotor Penumpang'),
(109, '5.1.02.03.02.0115', 'Belanja Pemeliharaan Alat Kantor dan Rumah Tangga-Alat Kantor-Alat Reproduksi (Penggandaan)'),
(110, '5.1.02.03.02.0195', 'Belanja Pemeliharaan Alat Studio, Komunikasi, dan Pemancar-Peralatan Pemancar-Sumber Tenaga'),
(111, '5.1.02.03.02.0405', 'Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer'),
(112, '5.1.02.03.02.0409', 'Belanja Pemeliharaan Komputer-Peralatan Komputer-Peralatan Personal Computer'),
(113, '5.1.02.03.03.0001', 'Belanja Pemeliharaan Bangunan Gedung-Bangunan Gedung Tempat Kerja-Bangunan Gedung Kantor'),
(114, '5.1.02.03.02.0121', 'Belanja Pemeliharaan Alat Kantor dan Rumah Tangga-Alat Rumah Tangga-Alat Pendingin'),
(115, '5.1.02.02.04.0012', 'Belanja Sewa Alat Besar Darat Lainnya'),
(116, '5.2.04.02.01.0005', 'Belanja Modal Bangunan Pengaman Irigasi'),
(117, '5.1.02.01.04.0448', 'Belanja Peralatan dan Mesin-Alat Keselamatan Kerja-Alat Pelindung-Topi Kerja'),
(118, '5.1.02.01.04.0450', 'Belanja Peralatan dan Mesin-Alat Keselamatan Kerja-Alat Pelindung-Sepatu Lapangan'),
(119, '5.1.02.01.04.0621', 'Belanja Jalan, Jaringan, dan Irigasi-Bangunan Air-Bangunan Pengaman Sungai/Pantai dan Penanggulangan Bencana Alam-Bangunan Pengaman Sungai/Pantai dan Penanggulangan Bencana Alam'),
(120, '5.1.02.02.08.0027', 'Belanja Jasa Konsultansi Spesialis-Jasa Pembuatan Peta'),
(121, '5.1.02.02.08.0036', 'Belanja Jasa Konsultansi Lainnya-Jasa Manajamen Proyek Terkait Konstruksi Pekerjaan Teknik Sipil Keairan'),
(122, '5.1.02.02.09.0012', 'Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Studi Penelitian dan Bantuan Teknik'),
(123, '5.2.04.02.06.0006', 'Belanja Modal Bangunan Air Bersih/Air Baku Lainnya'),
(124, '5.1.02.05.01.0005', 'Belanja Transfer Keuangan Daerah dan Desa (TKDD)'),
(125, '5.1.02.01.01.0012', 'Belanja Bahan-Bahan Lainnya'),
(126, '5.1.02.02.01.0015', 'Belanja Jasa Tenaga Laboratorium'),
(127, '5.1.02.03.02.0037', 'Belanja Pemeliharaan Alat Angkutan-Alat Angkutan Darat Bermotor-Kendaraan Bermotor Angkutan Barang'),
(128, '5.1.02.03.02.0123', 'Belanja Pemeliharaan Alat Kantor dan Rumah Tangga-Alat Rumah Tangga-Alat Rumah Tangga Lainnya (Home Use)'),
(129, '5.2.02.02.01.0006', 'Belanja Modal Kendaraan Bermotor Khusus'),
(130, '5.2.04.02.07.0001', 'Belanja Modal Bangunan Pembawa Air Kotor'),
(131, '5.1.02.01.01.0058', 'Belanja Makanan dan Minuman Aktivitas Lapangan'),
(132, '5.1.02.01.01.0076', 'Belanja Pakaian Olahraga'),
(133, '5.1.02.02.04.0037', 'Belanja Sewa Kendaraan Bermotor Angkutan Barang'),
(134, '5.1.02.03.02.0008', 'Belanja Pemeliharaan Alat Besar-Alat Besar Darat-Aggregate and Concrete Equipment'),
(135, '5.1.02.03.02.0022', 'Belanja Pemeliharaan Alat Besar-Alat Bantu-Electric Generating Set'),
(136, '5.1.02.03.02.0023', 'Belanja Pemeliharaan Alat Besar-Alat Bantu-Pompa'),
(137, '5.1.02.03.02.0025', 'Belanja Pemeliharaan Alat Besar-Alat Bantu-Unit Pemeliharaan Lapangan'),
(138, '5.1.02.03.02.0064', 'Belanja Pemeliharaan Alat Bengkel dan Alat Ukur-Alat Bengkel Bermesin-Perkakas Bengkel Kayu'),
(139, '5.2.04.03.03.0003', 'Belanja Modal Bangunan Penampung Sampah'),
(140, '5.2.03.01.01.0001', 'Belanja Modal Bangunan Gedung Kantor'),
(141, '5.2.03.01.01.0009', 'Belanja Modal Bangunan Gedung Tempat Pertemuan'),
(142, '5.2.03.01.01.0012', 'Belanja Modal Bangunan Gedung Pertokoan/Koperasi/Pasar'),
(143, '5.2.03.01.01.0016', 'Belanja Modal Bangunan Gedung Perpustakaan'),
(144, '5.1.02.01.01.0034', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Perlengkapan Pendukung Olahraga'),
(145, '5.1.02.01.01.0069', 'Belanja Pakaian Teknik'),
(146, '5.1.02.02.04.0008', 'Belanja Sewa Aggregate and Concrete Equipment'),
(147, '5.1.02.02.04.0073', 'Belanja Sewa Perkakas Standard (Standard Tools)'),
(148, '5.1.02.03.02.0039', 'Belanja Pemeliharaan Alat Angkutan-Alat Angkutan Darat Bermotor-Kendaraan Bermotor Beroda Tiga'),
(149, '5.2.02.03.01.0002', 'Belanja Modal Perkakas Konstruksi Logam yang Transportable (Berpindah)'),
(150, '5.1.02.02.08.0002', 'Belanja Jasa Konsultansi Perencanaan Arsitektur-Jasa Desain Arsitektural'),
(151, '5.1.05.05.03.0001', 'Belanja Hibah Uang kepada Badan dan Lembaga Nirlaba, Sukarela Bersifat Sosial Kemasyarakatan'),
(152, '5.1.02.02.01.0029', 'Belanja Jasa Tenaga Ahli');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_belanja_sub`
--

CREATE TABLE `rekening_belanja_sub` (
  `id_rekening_belanja_sub` int(10) NOT NULL,
  `nama_rekening_belanja_sub` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_belanja_sub`
--

INSERT INTO `rekening_belanja_sub` (`id_rekening_belanja_sub`, `nama_rekening_belanja_sub`) VALUES
(1, 'Belanja Alat Tulis Kantor'),
(2, 'Belanja Kertas dan Cover'),
(3, 'Penggandaan'),
(4, 'Belanja Bahan Komputer'),
(5, 'Makan Minum Rapat'),
(8, 'Belanja Cetak dan Penggandaan'),
(10, 'Belanja Makanan dan Minuman Penyusunan RPJMD'),
(11, 'Belanja Jasa Penyelenggaraan Acara Penyusunan RPJMD'),
(12, 'Belanja Sewa Penginapan Penyusunan RPJMD'),
(13, 'Belanja Perjalanan Dinas Biasa Penyusunan RPJMD'),
(14, 'Belanja Gaji Pokok PNS'),
(15, 'Belanja Gaji Pokok PPPK'),
(16, 'Belanja Tunjangan Keluarga PNS'),
(17, 'Belanja Tunjangan Keluarga PPPK'),
(18, 'Belanja Tunjangan Jabatan PNS'),
(19, 'Belanja Tunjangan Fungsional PPPK'),
(20, 'Belanja Tunjangan Fungsional Umum PNS'),
(21, 'Belanja Tunjangan Fungsional Umum PPPK'),
(22, 'Belanja Tunjangan Beras PNS'),
(23, 'Belanja Tunjangan Beras PPPK'),
(24, 'Belanja Tunjangan PPh/Tunjangan Khusus PNS'),
(25, 'Belanja Tunjangan PPh/Tunjangan Khusus PPPK'),
(26, 'Belanja Pembulatan Gaji PNS'),
(27, 'Belanja Pembulatan Gaji PPPK'),
(28, 'Belanja Iuran Jaminan Kesehatan PNS'),
(29, 'Belanja Iuran Jaminan Kesehatan PPPK'),
(30, 'Belanja Iuran Jaminan Kecelakaan Kerja PNS'),
(31, 'Belanja Iuran Jaminan Kecelakaan Kerja PPPK'),
(32, 'Belanja Iuran Jaminan Kematian PNS'),
(33, 'Belanja Iuran Jaminan Kematian PPPK'),
(34, 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PNS'),
(35, 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PPPK'),
(36, 'Tambahan Penghasilan berdasarkan Beban Kerja PNS'),
(37, 'Tambahan Penghasilan berdasarkan Beban Kerja PPPK'),
(38, 'Tambahan Penghasilan berdasarkan Kondisi Kerja PNS'),
(39, 'Tambahan Penghasilan berdasarkan Kondisi Kerja PPPK'),
(40, 'Belanja Insentif bagi Pegawai Non ASN atas Pemungutan Retribusi Jasa Usaha-Pemakaian Kekayaan Daerah'),
(41, 'Belanja Insentif bagi ASN atas Pemungutan Retribusi Perizinan Tertentu-Persetujuan Bangunan Gedung'),
(42, 'Honorarium Bendahara Penerimaan'),
(43, 'Honorarium Bendahara Pengeluaran'),
(44, 'Honorarium Kuasa Pengguna Anggaran (KPA) Bina Marga'),
(45, 'Honorarium Kuasa Pengguna Anggaran (KPA) Cipta Karya'),
(46, 'Honorarium Kuasa Pengguna Anggaran (KPA) SDA'),
(47, 'Honorarium Kuasa Pengguna Anggaran (KPA) Tata Ruang'),
(48, 'Honorarium Penata Usaha Keuangan'),
(49, 'Honorarium PPTK'),
(50, 'Belanja Seragam batik'),
(51, 'Belanja Perlengkapan Dinas'),
(52, 'Belanja Seragam Tactical'),
(53, 'Honorarium Narasumber'),
(54, 'Belanja Jasa Paket Meeting Bimbingan Teknis'),
(55, 'Belanja Registrasi/Keanggotaan - Diklat PBJ'),
(56, 'Belanja Registrasi/Keanggotaan - Penyelenggara Acara'),
(57, 'Belanja Makanan dan Minuman Rapat'),
(58, 'Honorarium Pemberi Keterangan Ahli, Saksi Ahli'),
(59, 'Belanja Alat-alat Listrik'),
(60, 'Belanja Bahan Cetak'),
(61, 'Belanja Alat Tulis Kantor - Penyusunan Dokumen Analisa Harga Satuan Pekerjaan Dinas PUPR'),
(62, 'Belanja Alat Tulis Kantor - Penyusunan Dokumen Harga Satuan Barang dan Jasa Dinas PUPR'),
(63, 'Belanja Kertas dan Cover - Penyusunan Dokumen Analisa Harga Satuan Pekerjaan Dinas PUPR'),
(64, 'Belanja Kertas dan Cover - Penyusunan Dokumen Harga Satuan Barang dan Jasa Dinas PUPR'),
(65, 'Belanja Cetak - Penyusunan Dokumen Analisa Harga Satuan Pekerjaan Dinas PUPR'),
(66, 'Belanja Cetak - Penyusunan Dokumen Harga Satuan Barang dan Jasa Dinas PUPR'),
(67, 'Belanja Bahan Komputer - Penyusunan Dokumen Analisa Harga Satuan Pekerjaan Dinas PUPR'),
(68, 'Belanja Bahan Komputer - Penyusunan Dokumen Harga Satuan Barang dan Jasa Dinas PUPR'),
(69, 'Belanja Langganan Jurnal/Surat Kabar/Majalah'),
(70, 'Belanja Jasa Survei - Penyusunan Dokumen Analisa Harga Satuan Pekerjaan Dinas PUPR'),
(71, 'Belanja Jasa Survei - Penyusunan Dokumen Harga Satuan Barang dan Jasa Dinas PUPR'),
(72, 'Belanja Makanan dan Minuman Jamuan Tamu'),
(73, 'Belanja Perjalanan Dinas Luar Daerah'),
(74, 'Belanja Perjalanan Dinas Dalam Daerah'),
(75, 'Belanja Makanan dan Minuman Tamu'),
(76, 'Belanja Peralatan dan Perlengkapan Kantor'),
(77, 'Belanja Mebel Kantor'),
(78, 'Belanja Alat Pendingin'),
(79, 'Belanja Peralatan Studio Audio'),
(80, 'Belanja Videotron Indoor'),
(81, 'Belanja Peralatan Studio Video dan Film'),
(82, 'Belanja Personal Komputer'),
(83, 'Belanja Personal Komputer - Tablet'),
(84, 'Belanja Peralatan Personal Computer'),
(85, 'Belanja Bahan Bangunan dan Konstruksi'),
(86, 'Belanja Alat/Bahan Listrik'),
(87, 'Belanja Suvenir/Cendera Mata'),
(88, 'Belanja Alat/Bahan untuk Kegiatan Kantor Lainnya'),
(89, 'Belanja Bendera'),
(90, 'Belanja Pipa Baja Galvanis'),
(91, 'Belanja Pipa Plastik PVC (UPVC)'),
(92, 'Belanja Tagihan Telepon'),
(93, 'Belanja Tagihan Air'),
(94, 'Belanja Tagihan Listrik'),
(95, 'Belanja Berlangganan Internet'),
(96, 'Belanja Sewa Sumber Tenaga'),
(97, 'Belanja Sewa Perlengkapan Kantor Lainya'),
(98, 'Belanja Sewa Mebel'),
(99, 'Belanja Sewa Alat Pendingin'),
(100, 'Belanja Sewa Alat Rumah Tangga Lainnya (Home Use)'),
(101, 'Belanja Sewa Peralatan Studio Audio'),
(102, 'Belanja Sewa Elektronik/Electric'),
(103, 'Belanja Bahan-Bahan/Bibit Tanaman - Pembasmi Hama'),
(104, 'Belanja Benda Pos - Belanja Materai'),
(105, 'Belanja Alat/Bahan Perabot Kantor'),
(106, 'Belanja Jasa Tenaga Administrasi'),
(107, 'Tenaga Kontrak Saluran'),
(108, 'Tenaga Teknis'),
(109, 'Belanja Jasa Tenaga Instruktur Senam'),
(110, 'Belanja Jasa Tenaga Administrasi (Difabel)'),
(111, 'Belanja Jasa Tenaga Kebersihan'),
(112, 'Belanja Jasa Tenaga Keamanan'),
(113, 'Jasa Digitalisasi Arsip Dinas PUPR Kota Kediri'),
(114, 'Jasa Penataan / Pengolahan Arsip DPUPR Kota Kediri'),
(115, 'Belanja Jasa Laundry'),
(116, 'Belanja Jasa Pengolahan Sampah - Retribusi Sampah'),
(117, 'Belanja Jasa Iklan'),
(118, 'Belanja Iuran Jaminan Kesehatan bagi Non ASN'),
(119, 'Belanja Iuran Jaminan Kecelakaan Kerja bagi Non ASN'),
(120, 'JHT Tenaga Kontrak'),
(121, 'JKM Tenaga Kontrak'),
(122, 'Belanja Sewa Kendaraan Dinas Bermotor Perorangan'),
(123, 'Belanja Bahan - bahan Bakar'),
(124, 'Belanja Jasa KIR'),
(125, 'Belanja Pajak Kendaraan Bermotor'),
(126, 'Pemeliharaan Alat Berat'),
(127, 'Pemeliharaan Kendaraan Dinas'),
(128, 'Pemeliharaan Proyektor'),
(129, 'Pemeliharaan Genset'),
(130, 'Pemeliharaan Komputer'),
(131, 'Pemeliharaan Printer'),
(132, 'BELANJA BAHAN BAKU BANGUNAN'),
(133, 'BELANJA UPAH TENAGA'),
(134, 'PEMELIHARAAN RUTIN - PEMELIHARAAN BANGUNAN GEDUNG'),
(135, 'Belanja pemeliharaan alat pendingin'),
(136, 'Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover'),
(137, 'Belanja Alat/Bahan Cetak'),
(138, 'Belanja Alat/Bahan Perlengkapan Dinas'),
(139, 'Honorarium Narasumber atau Pembahas, Moderator, Pembawa Acara dan Panitia'),
(140, 'Belanja Jasa Tenaga Penanganan Prasarana dan Sarana Umum'),
(141, 'Belanja Sewa Alat Besar Darat Lainnya'),
(142, 'Rehabilitasi Saluran Irigasi DI. Gande'),
(143, 'Rehabilitasi Saluran Irigasi DI. Sb. Cakarwesi'),
(144, ' Rehabilitasi Saluran Irigasi DI. Sb. Glodok'),
(145, 'Rehabilitasi Saluran Irigasi DI. Sb. Jiput'),
(146, 'Rehabilitasi Saluran Irigasi DI. Sb, Ngasinan'),
(147, 'Rehabilitasi Saluran Irigasi DI. Sb. Soyo'),
(148, 'Rehabilitasi Saluran Irigasi DI. Sb. Wiyu'),
(149, 'Rehabilitasi Saluran Irigasi Kel. Bawang'),
(150, 'Rehabilitasi Saluran Irigasi Kel. Betet'),
(151, 'Rehabilitasi Saluran Irigasi Kel. Jamsaren'),
(152, 'Rehabilitasi Saluran Irigasi Kel. Jamsaren (Bawah DAM Pojok)'),
(153, 'Rehabilitasi Saluran Irigasi Kel. Ngronggo'),
(154, 'Rehabilitasi Saluran Irigasi Kel. Pakunden'),
(155, 'Rehabilitasi Saluran Irigasi Kel. Semampir'),
(156, 'Rehabilitasi Saluran Irigasi Kel. Tosaren (Atas Sumber Bulus)'),
(157, 'Rehabilitasi Saluran Irigasi Lingk. Jegles Kel. Blabak'),
(158, 'Rehabilitasi Saluran Irigasi Lingkungan Cakarwesi Kelurahan Tosaren'),
(159, 'Rehabilitasi Saluran Irigasi Lingkungan Ronggojali Kel. Ngronggo'),
(160, 'Rehabilitasi Saluran Irigasi Ngronggo Singonegaran'),
(161, 'Rehabilitasi Saluran Irigasi Sb. Ngembak Kel. Gayam'),
(162, 'Rehabilitasi Saluran Irigasi Sb. Rempi'),
(163, 'Rehabiltasi Saluran Irigasi DI. Sb. Klampis'),
(164, 'Belanja Bahan-Bahan Bangunan dan Konstruksi'),
(165, 'Belanja Bahan-Bahan Bakar dan Pelumas'),
(166, 'Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak'),
(167, 'Belanja Alat/Bahan untuk Kegiatan Kantor-Perlengkapan Dinas'),
(168, 'Belanja Alat/Bahan untuk Kegiatan Kantor-Alat/Bahan untuk Kegiatan Kantor Lainnya'),
(169, 'Belanja Topi Lapangan'),
(170, 'Belanja Peralatan dan Mesin-Alat Keselamatan Kerja-Alat Pelindung-Sepatu Lapangan'),
(171, 'Belanja Pintu Air'),
(172, 'Honorarium Tenaga Teknis'),
(173, 'Belanja Jasa Penyelenggaraan Acara'),
(174, 'Belanja Sewa Alat Kantor Lainnya'),
(175, 'Belanja Perjalanan Dinas Biasa'),
(176, 'Belanja Perjalanan Dinas Dalam Kota'),
(177, 'Kajian Pembangunan Sodetan Pengendali Banjir Kelurahan Campurejo'),
(178, 'Penyusunan Peta Sosio - Hidrologi'),
(179, 'Updating Inventarisasi Data Irigasi Kota Kediri'),
(180, 'Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(181, 'Perluasan Jaringan Distribusi dan Sambungan Rumah (SR) Kel ketami'),
(182, 'Biaya Penunjang DAK'),
(183, 'Pembangunan tangki septik individu perdesaan Kel.Ketami'),
(184, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Banjaran'),
(185, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel.Jamsaren'),
(186, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Manisrenggo'),
(187, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Mojoroto'),
(188, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel.Pakunden'),
(189, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel.Bandar Lor'),
(190, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel. Bawang'),
(191, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel. Burengan'),
(192, 'Sosialisasi Pengelolaan Air Limbah Domestik'),
(193, 'Operasi dan Pemeliharaan Sistem Pengelolaan Air Limbah Domestik (SPALD)'),
(194, 'Kendaraan Bermotor Khusus'),
(195, 'Pelayanan Penyedotan Lumpur Tinja dan Lumpur Tinja Terjadwal (LTT)'),
(196, 'Alat Rumah Tangga Lainnya'),
(197, 'Penyusunan Database Sanitasi Kota Kediri'),
(198, 'Penyusunan Naskah Akademik Rancangan Perda Air Limbah Domestik'),
(199, 'Rehabilitasi Pembangunan Gorong-gorong dan Trotoar Jl. Trunojoyo Kel. Pakelan'),
(200, 'Rehabilitasi Saluran Drainase dan Trotoar Jl. Sersan Bahrun'),
(201, 'Rehabilitasi Saluran Drainase dan Trotoar Jl. Sriwijaya'),
(202, 'Rehabilitasi Saluran Drainase dan Trotoar Jl. Stasiun'),
(203, 'Rehabilitasi Saluran Drainase Jl.Kombespol. Duryat'),
(204, 'Pembangunan Saluran Drainase dan Trotoar Jl. Slamet Riyadi Kel. Banjaran'),
(205, 'Pembangunan Saluran Drainase Jl. Anggrek Kel. Pesantren'),
(206, 'Pembangunan Saluran Drainase Jl. Betet Bawang'),
(207, 'Pembangunan Saluran Drainase Jl. Bujel Gg. 1'),
(208, 'Pembangunan Saluran Drainase Jl. Joyo Royo'),
(209, 'Pembangunan Saluran Drainase Jl. Mojoroto Gg. 1'),
(210, 'Pembangunan Saluran Drainase Jl. Setono'),
(211, 'Pembangunan Saluran Drainase Kel. Lirboyo'),
(212, 'Pembangunan Saluran Drainase Rw. 02 Kel. Bandar Kidul'),
(213, 'Belanja Pakaian Kerja'),
(214, 'Belanja Makanan dan Minuman Lapangan'),
(215, 'Sewa Kendaraan Bermotor Angkutan Barang'),
(216, 'Belanja Pemeliharaan Alat Bantu Pemeliharaan Lapangan'),
(217, 'Belanja Pemeliharaan Electric Generating Set'),
(218, 'Belanja Perjalanan Dinas'),
(219, 'Peningkatan / Rehabilitasi TPS3R Kel. Ketami'),
(220, 'Pembangunan TPA 4'),
(221, 'Pembangunan TPS 3R Kelurahan Ngletih'),
(222, 'Pembangunan TPS 3R Kelurahan Tamanan'),
(223, 'Rehabilitasi Gedung BPR Kota Kediri'),
(224, 'Rehabilitasi Gedung Kantor DPRD Kota Kediri'),
(225, 'Rehabilitasi Gedung Kantor Kec. Mojoroto'),
(226, 'Rehabilitasi Gedung Kantor Kel. Blabak'),
(227, 'Rehabilitasi Gedung Kantor Kel. Kaliombo'),
(228, 'Rehabilitasi Gedung Kantor Kel. Pakelan'),
(229, 'Rehabilitasi Gedung Pelayanan Metrologi Legal Dinas Perdagangan dan Perindustrian Kota Kediri'),
(230, 'Rehabilitasi Kantor UPT DAMKAR Satpol PP Kota Kediri'),
(231, 'Rehabilitasi Gedung Serba Guna Kel. Balowerti'),
(232, 'Rehabilitasi Gedung Serba Guna Kel. Dandangan'),
(233, 'Rehabilitasi Pasar Loak Kaliombo (Lanjutan)'),
(234, 'Rehabilitasi Ruko Jl. Dhoho No. 57 Kota Kediri'),
(235, 'Rehabilitasi Ruko Jl. Dhoho No. 61 Kota Kediri'),
(236, 'Rehabilitasi Gedung Perpustakaan Umum MASTRIP Kota Kediri'),
(237, 'Pemeliharaan, Perawatan, dan Pemeriksaan Berkala Bangunan Gedung Kantor'),
(238, 'Perlengkapan Pendukung Olahraga'),
(239, 'Pakaian Teknik'),
(240, 'Uji Laboratorium'),
(241, 'Honorarium Bendahara Pengeluaran Pembantu'),
(242, 'Honorarium KPA'),
(243, 'Sewa Alat'),
(244, 'Sewa Hotel'),
(245, 'Pemeliharaan Kendaraan'),
(246, 'Pemeliharaan Rutin Gedung Negara'),
(247, 'Perjalanan Dinas Luar Kota'),
(248, 'Transport Narasumber'),
(249, 'Perkakas Konstruksi Logam'),
(250, 'Perlengkapan Kantor'),
(251, 'Amdal Lalin Pembangunan Gedung Pelayanan Umum di Kawasan Perkantoran Pemerintah Kota Kediri'),
(252, 'Dokumen Lingkungan Pembangunan Gedung Pelayanan Umum di Kawasan Perkantoran Pemerintah Kota Kediri'),
(253, 'FS Pembangunan Sentra Pujasera Lapangan Mojoroto'),
(254, 'FS Pembangunan Tempat Parkir Eks Pasific Motor'),
(255, 'Updating Database Bangunan Gedung Kota Kediri'),
(256, 'DED Pembangunan Gedung Pelayanan umum di Kawasan Perkantoran Pemerintah Kota Kediri'),
(257, 'Pembangunan Gapura Sumber Bulus Kel. Tosaren'),
(258, 'Pembangunan Pagar Lapangan Sepak bola Kel. Tosaren'),
(259, 'Pembangunan Tempat Parkir Kel. Tosaren'),
(260, 'Pembangunan Kawasan Terpadu Kec. Pesantren di Kel. Bangsal'),
(261, 'Pembangunan Pagar Panti PKK Kel. Blabak'),
(262, 'Pembangunan Gedung Pertemuan Kel. Ketami'),
(263, 'Pembangunan Gedung Serba Guna Kelurahan Ringin Anom (Lanjutan)'),
(264, 'Bahan untuk Kegiatan Kantor Lainnya'),
(265, 'Penyelenggaraan Penerbitan PBG, SLF, SBKBG, RTB dan SIMBG'),
(266, 'Penyusunan Database dan Potensi PAD PBG Kota Kediri'),
(267, 'Jasa Tenaga Ahli'),
(268, 'Pemeliharaan Bangunan Gedung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_belanja_sub_rincian`
--

CREATE TABLE `rekening_belanja_sub_rincian` (
  `id_rekening_belanja_sub_rincian` int(10) NOT NULL,
  `nama_rekening_belanja_sub_rincian` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_belanja_sub_rincian`
--

INSERT INTO `rekening_belanja_sub_rincian` (`id_rekening_belanja_sub_rincian`, `nama_rekening_belanja_sub_rincian`) VALUES
(1, 'Ballpoint'),
(2, 'Binder Clips'),
(3, 'Hechmachine/Stapler'),
(4, 'Isi Staples'),
(5, 'Stopmap Kertas'),
(6, 'Kertas HVS'),
(7, 'Fotocopy'),
(8, 'Tinta Printer'),
(9, 'Biaya Konsumsi Rapat Biasa (Eselon II Kebawah/Masyarakat) Sesuai Perpres 53 Tahun 2023'),
(10, 'Stopmap'),
(11, 'Tas Dokumen'),
(12, 'Block Note'),
(13, 'Jasa Paket Meeting'),
(14, 'Biaya Penginapan Perjalanan Dinas Luar Daerah (Untuk Penganggaran)'),
(15, 'Biaya Transport (Penganggaran)'),
(16, 'Uang Harian Perjalanan Dinas'),
(17, 'Belanja Gaji Pokok PNS'),
(18, 'Belanja Gaji Pokok PPPK'),
(19, 'Belanja Tunjangan Keluarga PNS'),
(20, 'Belanja Tunjangan Keluarga PPPK'),
(21, 'Belanja Tunjangan Jabatan PNS'),
(22, 'Belanja Tunjangan Fungsional PPPK'),
(23, 'Belanja Tunjangan Fungsional Umum PNS'),
(24, 'Belanja Tunjangan Fungsional Umum PPPK'),
(25, 'Belanja Tunjangan Beras PNS'),
(26, 'Belanja Tunjangan Beras PPPK'),
(27, 'Belanja Tunjangan PPh/Tunjangan Khusus PNS'),
(28, 'Belanja Tunjangan PPh/Tunjangan Khusus PPPK'),
(29, 'Belanja Pembulatan Gaji PNS'),
(30, 'Belanja Pembulatan Gaji PPPK'),
(31, 'Belanja Iuran Jaminan Kesehatan PNS'),
(32, 'Belanja Iuran Jaminan Kesehatan PPPK'),
(33, 'Belanja Iuran Jaminan Kecelakaan Kerja PNS'),
(34, 'Belanja Iuran Jaminan Kecelakaan Kerja PPPK'),
(35, 'Belanja Iuran Jaminan Kematian PNS'),
(36, 'Belanja Iuran Jaminan Kematian PPPK'),
(37, 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PNS'),
(38, 'Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PPPK'),
(39, 'Tambahan Penghasilan berdasarkan Beban Kerja PNS'),
(40, 'Tambahan Penghasilan berdasarkan Beban Kerja PPPK'),
(41, 'Tambahan Penghasilan berdasarkan Kondisi Kerja PNS'),
(42, 'Tambahan Penghasilan berdasarkan Kondisi Kerja PPPK'),
(43, 'Belanja Insentif bagi Pegawai Non ASN atas Pemungutan Retribusi Jasa Usaha-Pemakaian Kekayaan Daerah'),
(44, 'Belanja Insentif bagi ASN atas Pemungutan Retribusi Perizinan Tertentu-Persetujuan Bangunan Gedung'),
(45, 'Honorarium Bendahara Penerimaan'),
(46, 'Honorarium Bendahara Pengeluaran'),
(47, 'Honorarium Pejabat Pengelola Keuangan Daerah (PPKD)/ Kuasa Pengguna Anggaran (KPA)'),
(48, 'Honorarium Pejabat Penatausahaan Keuangan SKPD/Unit SKPD'),
(49, 'Honorarium Pejabat Pelaksana Teknis Kegiatan (PPTK)'),
(50, 'Seragam Batik'),
(51, 'Seminar Kit'),
(52, 'Cetak Banner'),
(53, 'Kaos Lapangan'),
(54, 'Seragam Tactical Lapangan'),
(55, 'Honorarium Narasumber / Pembahas Profesional'),
(56, 'Honorarium Narasumber / Pembahas dalam Kegiatan Seminar, Rapat, Sosialisasi, Diseminasi, Bimtek, Workshop, Lokakarya, Sarasehan, Simposium dan Kegiatan sejenisnya (tidak termasuk untuk Kegiatan Pendidikan dan Pelatihan)'),
(57, 'Biaya Kepesertaan / Registrasi Kepesertaan'),
(58, 'Air Mineral'),
(59, 'Biaya Konsumsi Rapat'),
(60, 'Snack'),
(61, 'Honorarium Narasumber/ Pembahas'),
(62, 'Honorarium Beracara'),
(63, 'Kabel Microphone'),
(64, 'Baterai Kotak'),
(65, 'Baterai'),
(66, 'Lampu Led'),
(67, 'Konektor'),
(68, 'Saklar Lampu'),
(69, 'Stop Kontak'),
(70, 'Stop Kontak T'),
(71, 'Isolasi Listrik/ kabel'),
(72, 'Kabel Tis / kabel ties'),
(73, 'Kabel'),
(74, 'Jack Microphone Amphenol'),
(75, 'Lampu Led Downlight Light'),
(76, 'Bak Stempel/Stamp Pad'),
(77, 'Buku Kwarto'),
(78, 'Buku Tulis'),
(79, 'Cutter'),
(80, 'Isi Cutter'),
(81, 'Isi Ballpoint'),
(82, 'Isolasi Jilid Hitam'),
(83, 'Isolasi'),
(84, 'Lem'),
(85, 'Odner'),
(86, 'Penggaris Baja'),
(87, 'Penghapus Pensil'),
(88, 'Stempel Flash'),
(89, 'Pensil 2B'),
(90, 'Post It'),
(91, 'Spidol'),
(92, 'Spidol Marker'),
(93, 'Correction Pen'),
(94, 'Stabilo'),
(95, 'Tinta Stempel'),
(96, 'Trigonal Clip'),
(97, 'Plastik Kemasan'),
(98, 'Amplop'),
(99, 'Glossy Photo Paper'),
(100, 'Kertas Continous Form'),
(101, 'Cetak Amplop Dinas'),
(102, 'Cetak Buku Blangko SPPD'),
(103, 'Cetak Stop Map'),
(104, 'Berlangganan Surat Kabar/Koran'),
(105, 'Jasa Konsultansi'),
(106, 'Air Mineral Galon'),
(107, 'Gula Pasir'),
(108, 'Kopi Bubuk'),
(109, 'Teh Celup'),
(110, 'Jamuan Prasmanan'),
(111, 'Uang Representasi Perjalanan Dinas'),
(112, 'Uang Transportasi Lokal Dalam Kota'),
(113, 'Box Arsip'),
(114, 'Kursi Kerja Susun'),
(115, 'Kursi Staf'),
(116, 'Kursi Ruang Tamu'),
(117, 'AC Split'),
(118, 'Microphone'),
(119, 'Mic Meja Wireless'),
(120, 'Videotron Indoor'),
(121, 'Speaker Aktif'),
(122, 'Mixer Audio'),
(123, 'Drone'),
(124, 'Personal Computer'),
(125, 'Laptop/Notebook'),
(126, 'Tablet PC'),
(127, 'Printer Multifungsi'),
(128, 'Printer A3'),
(129, 'Scanner'),
(130, 'Kran Air'),
(131, 'Kran Air Stainless Steel'),
(132, 'Seal Tape'),
(133, 'Lampu Led Sorot'),
(134, 'Saklar Tanam'),
(135, 'Steker'),
(136, 'Lampu Hias Selang'),
(137, 'Lampu Hemat Energi'),
(138, 'Klem'),
(139, 'Karangan Bunga'),
(140, 'Umbul-umbul'),
(141, 'Gunting Taman Besar'),
(142, 'Bendera Merah Putih'),
(143, 'Besi Pipa Galvanish'),
(144, 'Pipa PVC'),
(145, 'Mesin Pemotong Rumput'),
(146, 'Tandon Air'),
(147, 'Tarif Telepon'),
(148, 'Biaya Pemakaian Air'),
(149, 'Biaya Pemakaian Listrik'),
(150, 'Tarif Berlangganan Internet'),
(151, 'Sewa Genset'),
(152, 'Sewa Barikade / Pagar Pembatas'),
(153, 'Sewa Dekorasi'),
(154, 'Sewa LED Screen / Videotron'),
(155, 'Sewa Panggung'),
(156, 'Sewa Panggung k1/rigging Hollo k1/m'),
(157, 'Sewa Stand Pameran'),
(158, 'Sewa Taman/Tanamana Hias/Dekorasi'),
(159, 'Sewa Tenda'),
(160, 'Sewa Kursi Lipat'),
(161, 'Sewa Kursi Sofa'),
(162, 'Sewa Kursi Susun'),
(163, 'Sewa Meja'),
(164, 'Sewa Meja Bulat / Round Table'),
(165, 'Sewa Cooler / Pendingin Udara'),
(166, 'Sewa Karpet'),
(167, 'Sewa Sound System Medium'),
(168, 'Sewa Lighting Panggung'),
(169, 'Obat Hama'),
(170, 'Materai'),
(171, 'Cikrak'),
(172, 'Cikrak Bambu'),
(173, 'Gayung'),
(174, 'Kain Lap Kuning'),
(175, 'Refil Pel Sumbu'),
(176, 'Kapur Barus/Kamper'),
(177, 'Kemoceng'),
(178, 'Keset'),
(179, 'Sikat WC'),
(180, 'Obat Nyamuk Spray'),
(181, 'Alat Pel'),
(182, 'Pembersih Kaca'),
(183, 'Pembersih Lantai'),
(184, 'Sapu Lidi Stick'),
(185, 'Sapu Pel'),
(186, 'Sikat Lantai Gagang'),
(187, 'Tempat Sampah'),
(188, 'Timba'),
(189, 'Sabun Cuci Tangan'),
(190, 'Tissue'),
(191, 'Pengharum Ruangan'),
(192, 'Tenaga Kontrak'),
(193, 'Jasa Tenaga Instruktur Senam'),
(194, 'Jasa Scan Dokumen'),
(195, 'Jasa Penataan Arsip Dinamis'),
(196, 'Jasa Laundry'),
(197, 'Jasa Pengolahan Sampah / Retribusi Sampah / Retribusi Jasa Umum Atas Pelayanan Kebersihan Sesuai PERDA KOTA KEDIRI Nomor 6 Tahun 2023'),
(198, 'Jasa Iklan Layanan Masyarakat (ILM)'),
(199, 'Media Cetak Harian Nasional'),
(200, 'Jasa Publikasi Media Online'),
(201, 'Jasa Pembuatan Video'),
(202, 'Asuransi Kesehatan Tenaga Kontrak'),
(203, 'JKK Tenaga Kontrak'),
(204, 'JHT Tenaga Kontrak'),
(205, 'JKM Tenaga Kontrak'),
(206, 'Sewa Kendaraan Dinas Pejabat'),
(207, 'BBM Dexlite'),
(208, 'BBM Pertamax'),
(209, 'Jasa KIR'),
(210, 'Pajak Kendaraan Bermotor'),
(211, 'Pemeliharaan Alat Berat'),
(212, 'Biaya Pemeliharaan Kendaraan Operasional Berpenumpang'),
(213, 'Pemeliharaan Kendaraan Operasional Angkutan Barang'),
(214, 'Pemeliharaan Alat Kantor-Alat Kantor Lainnya'),
(215, 'Biaya Pemeliharaan Sumber Tenaga'),
(216, 'Pemeliharaan Personal Computer'),
(217, 'Pemeliharaan Peralatan Personal Computer'),
(218, 'Batu Bata'),
(219, 'Cat Besi / Kayu Gunung'),
(220, 'Minyak Cat/Thinner'),
(221, 'Cat Tembok Exterior'),
(222, 'Cat Waterproof'),
(223, 'Pasir'),
(224, 'Paku Kayu'),
(225, 'Ampelas Kayu'),
(226, 'Kuas 2 Inch'),
(227, 'Semen'),
(228, 'Kuas Roll'),
(229, 'Pekerja'),
(230, 'Tukang'),
(231, 'Pemeliharaan Rutin Gedung Negara'),
(232, 'Pemeliharaan Alat Pendingin'),
(233, 'Bahan Bangunan dan Konstruksi'),
(234, 'Ordner Plastik'),
(235, 'Perforator/Punch'),
(236, 'Snelhecter Kertas'),
(237, 'Kertas NCR'),
(238, 'Rompi Safety'),
(239, 'Honorarium Moderator'),
(240, 'Honorarium Pembawa Acara Profesional'),
(241, 'Sewa Alat Berat'),
(242, 'Sewa Truk Pengangkut Alat Berat'),
(243, 'Paper Clips'),
(244, 'Fisik - Pasangan Batu Kali'),
(245, 'Perencanaan'),
(246, 'Pengawasan'),
(247, 'Biaya Umum'),
(248, 'Fisik - Rehabilitasi Berat Saluran Batu Kali Tipe 2'),
(249, 'Fisik - Rehabilitasi Berat Saluran Batu Kali Tipe 4'),
(250, 'Sabit'),
(251, 'Cangkul'),
(252, 'Sekop'),
(253, 'Nasi Tumpeng'),
(254, 'Topi'),
(255, 'Sepatu boot'),
(256, 'Pintu Air'),
(257, 'Sewa Photo Booth'),
(258, 'Bantuan Transport Dalam Kota'),
(259, 'Map Snel Transparan'),
(260, 'Penjilidan'),
(261, 'Jasa Konsultansi Penyusunan Dokumen'),
(262, 'Spidol White Board'),
(263, 'Fisik - Bangunan Gedung Negara'),
(264, 'Biaya Pengelolaan'),
(265, 'Honorarium Jasa Tenaga Koordinator dan Fasilitator Lapangan'),
(266, 'Pembangunan tangki septik individu perdesaan Kel.Ketami'),
(267, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Banjaran'),
(268, ' Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel.Jamsaren'),
(269, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Manisrenggo'),
(270, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel. Mojoroto'),
(271, 'Pembangunan Tangki Septik Individu Skala Perdesaan (Min 25 KK) Kel.Pakunden'),
(272, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel.Bandar Lor'),
(273, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel. Bawang'),
(274, 'Pembangunan Tangki Septik Individu Skala Perkotaan (Min 50 KK) Kel. Burengan'),
(275, 'Honorarium Moderator Profesional'),
(276, 'Sarung tangan karet'),
(277, 'Hand Sanitizer'),
(278, 'Cetak Blangko'),
(279, 'Kertas Buffalo'),
(280, 'Uji Limbah Cair'),
(281, 'Pemeliharaan Toilet'),
(282, 'Truck Tangki Sedot Tinja'),
(283, 'Toilet Portable'),
(284, 'Jasa Konsultansi Penelitian'),
(285, 'Fisik - Rehabilitasi Berat Saluran Beton Tertutup Dengan Trotoar Tipe B'),
(286, 'Fisik - Rehabilitasi Berat Saluran U DITCH 80.80.120 Dengan Trotoar'),
(287, 'Fisik - Rehabilitasi Berat Saluran U DITCH 120.120.120 Dengan Trotoar'),
(288, 'Fisik - Rehabilitasi Berat Saluran Beton Tertutup Dengan Trotoar Tipe A'),
(289, 'Fisik - Saluran Drainase Batu Kali Tipe C'),
(290, 'Fisik - Saluran Beton Tertutup Tipe A'),
(291, 'Fisik - Saluran Beton Tertutup Tipe B'),
(292, 'Fisik - Saluran Beton Tertutup Tipe C'),
(293, 'Fisik - Saluran Beton Tertutup Tipe D'),
(294, 'Besi Beton'),
(295, 'Batu'),
(296, 'Tegel Dote Difabel'),
(297, 'Penggaris Besi'),
(298, 'Jas Hujan'),
(299, 'Jaket Lapangan'),
(300, 'Kemeja Lengan Panjang'),
(301, 'Biaya Konsumsi Lapangan'),
(302, 'Kaos Jersey Lengan Pendek'),
(303, 'Sewa Kendaraan Angkut Barang Dalam Kota'),
(304, 'Pemeliharaan Peralatan Produksi'),
(305, 'Pemeliharaan Pompa'),
(306, 'Pemeliharaan Unit Pemeliharaan Lapangan'),
(307, 'Biaya Pemeliharaan Kendaraan Bermotor'),
(308, 'Belanja Pemeliharaan Alat Angkutan-Alat Angkutan Darat Bermotor-Kendaraan Bermotor Penumpang'),
(309, 'Pemeliharaan Kendaraan Bermotor Angkutan Barang'),
(310, 'Biaya Pemeliharaan Kendaraan Operasional'),
(311, 'Pemeliharaan Perkakas Bengkel Kayu'),
(312, 'Uang Harian Perjalanan Dinas Kegiatan Rapat atau Pertemuan di Luar Kota (Fullboard)'),
(313, 'Pekerjaan urugan Tanah Pematangan lahan'),
(314, 'Pembangunan halaman paving K.300'),
(315, 'Pembangunan Jembatan'),
(316, 'Peningkatan / Rehabilitasi TPS3R Kel. Ketami'),
(317, 'Besi Beton Polos'),
(318, 'Belanja Bahan-Bahan Bangunan dan Konstruksi'),
(319, 'Cat Interior'),
(320, 'Sepatu Olahraga'),
(321, 'Kemeja Tactical'),
(322, 'Uji Laboratorium'),
(323, 'Honorarium Bendahara Pengeluaran Pembantu'),
(324, 'Sewa Molen'),
(325, 'Sewa Scafolding'),
(326, 'Biaya Penginapan Narasumber Eksternal (Bidang Kesehatan)'),
(327, 'Satuan Biaya Tiket Pesawat Jakarta - Surabaya'),
(328, 'Gerinda'),
(329, 'Mesin Bor Impact Tanpa Kabel'),
(330, 'Televisi Layar Datar'),
(331, 'Desktop All in One (AiO) PC'),
(332, 'Printer Inkjet/Inktank'),
(333, 'Sewa Lisensi dan Jaringan'),
(334, 'POKMAS SUMBER SARI [HIBAH]'),
(335, 'POKMAS TIRTOSARI [HIBAH]'),
(336, 'POKMAS TIRTA GRAHA [HIBAH]'),
(337, 'Biaya Pengelolaan (Bangunan Gedung Negara Klasifikasi Sederhana)'),
(338, 'Plat U Aluminium'),
(339, 'Kemeja Pria'),
(340, 'Jasa Tenaga Ahli Arsitek/Sipil'),
(341, 'Belanja Transfer Keuangan Daerah dan Desa (TKDD)'),
(342, 'Biaya Penunjang DAK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_kegiatan`
--

CREATE TABLE `rekening_kegiatan` (
  `id_rekening_kegiatan` int(10) NOT NULL,
  `kode_rekening_kegiatan` char(50) NOT NULL,
  `nama_rekening_kegiatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_kegiatan`
--

INSERT INTO `rekening_kegiatan` (`id_rekening_kegiatan`, `kode_rekening_kegiatan`, `nama_rekening_kegiatan`) VALUES
(1, '1.03.01.2.01', 'Perencanaan, Penganggaran, dan Evaluasi Kinerja Perangkat Daerah'),
(2, '1.03.01.2.02', 'Administrasi Keuangan Perangkat Daerah'),
(3, '1.03.01.2.05', 'Administrasi Kepegawaian Perangkat Daerah'),
(4, '1.03.01.2.06', 'Administrasi Umum Perangkat Daerah'),
(5, '1.03.01.2.07', 'Pengadaan Barang Milik Daerah Penunjang Urusan Pemerintah Daerah'),
(6, '1.03.01.2.08', 'Penyediaan Jasa Penunjang Urusan Pemerintahan Daerah'),
(7, '1.03.01.2.09', 'Pemeliharaan Barang Milik Daerah Penunjang Urusan Pemerintahan Daerah'),
(8, '1.03.02.2.01', 'Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota'),
(9, '1.03.02.2.02', 'Pengembangan dan Pengelolaan Sistem Irigasi Primer dan Sekunder pada Daerah Irigasi yang Luasnya di Bawah 1000 Ha dalam 1 (Satu) Daerah Kabupaten/Kota'),
(10, '1.03.03.2.01', 'Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum (SPAM) di Daerah Kabupaten/Kota'),
(11, '1.03.04.2.01', 'Pengembangan Sistem dan Pengelolaan Persampahan di Daerah Kabupaten/Kota'),
(12, '1.03.05.2.01', 'Pengelolaan dan Pengembangan Sistem Air Limbah Domestik dalam Daerah Kabupaten/Kota'),
(13, '1.03.06.2.01', 'Pengelolaan dan Pengembangan Sistem Drainase yang Terhubung Langsung dengan Sungai dalam Daerah Kabupaten/Kota'),
(14, '1.03.08.2.01', 'Penyelenggaraan Bangunan Gedung di Wilayah Daerah Kabupaten/Kota, Pemberian Izin Mendirikan Bangunan (IMB) dan Sertifikat Laik Fungsi Bangunan Gedung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_kegiatan_sub`
--

CREATE TABLE `rekening_kegiatan_sub` (
  `id_rekening_kegiatan_sub` int(10) NOT NULL,
  `kode_rekening_kegiatan_sub` char(50) NOT NULL,
  `nama_rekening_kegiatan_sub` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_kegiatan_sub`
--

INSERT INTO `rekening_kegiatan_sub` (`id_rekening_kegiatan_sub`, `kode_rekening_kegiatan_sub`, `nama_rekening_kegiatan_sub`) VALUES
(1, '1.03.01.2.01.0001', 'Penyusunan Dokumen Perencanaan Perangkat Daerah'),
(2, '1.03.01.2.01.0006', 'Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD'),
(3, '1.03.01.2.02.0001', 'Penyediaan Gaji dan Tunjangan ASN'),
(4, '1.03.01.2.02.0003', 'Pelaksanaan Penatausahaan dan Pengujian/Verifikasi Keuangan SKPD'),
(5, '1.03.01.2.05.0002', 'Pengadaan Pakaian Dinas beserta Atribut Kelengkapannya'),
(6, '1.03.01.2.05.0009', 'Pendidikan dan Pelatihan Pegawai Berdasarkan Tugas dan Fungsi'),
(7, '1.03.01.2.05.0010', 'Sosialisasi Peraturan Perundang-Undangan'),
(8, '1.03.01.2.06.0001', 'Penyediaan Komponen Instalasi Listrik/Penerangan Bangunan Kantor'),
(9, '1.03.01.2.06.0002', 'Penyediaan Peralatan dan Perlengkapan Kantor'),
(10, '1.03.01.2.06.0005', 'Penyediaan Barang Cetakan dan Penggandaan'),
(11, '1.03.01.2.06.0006', 'Penyediaan Bahan Bacaan dan Peraturan Perundang-undangan'),
(12, '1.03.01.2.06.0009', 'Penyelenggaraan Rapat Koordinasi dan Konsultasi SKPD'),
(13, '1.03.01.2.07.0006', 'Pengadaan Peralatan dan Mesin Lainnya'),
(14, '1.03.01.2.07.0010', 'Pengadaan Sarana dan Prasarana Gedung Kantor atau Bangunan Lainnya'),
(15, '1.03.01.2.08.0002', 'Penyediaan Jasa Komunikasi, Sumber Daya Air dan Listrik'),
(16, '1.03.01.2.08.0003', 'Penyediaan Jasa Peralatan dan Perlengkapan Kantor'),
(17, '1.03.01.2.08.0004', 'Penyediaan Jasa Pelayanan Umum Kantor'),
(18, '1.03.01.2.09.0002', 'Penyediaan Jasa Pemeliharaan, Biaya Pemeliharaan, Pajak dan Perizinan Kendaraan Dinas Operasional atau Lapangan'),
(19, '1.03.01.2.09.0006', 'Pemeliharaan Peralatan dan Mesin Lainnya'),
(20, '1.03.01.2.09.0009', 'Pemeliharaan/Rehabilitasi Gedung Kantor dan Bangunan Lainnya'),
(21, '1.03.01.2.09.0010', 'Pemeliharaan/Rehabilitasi Sarana dan Prasarana Gedung Kantor atau Bangunan Lainnya'),
(22, '1.03.02.2.01.0073', 'Operasi dan Pemeliharaan Sungai'),
(23, '1.03.02.2.01.0115', 'Pembangunan Tanggul Sungai'),
(24, '1.03.02.2.01.0126', 'Rehabilitasi Tanggul Sungai'),
(25, '1.03.02.2.02.0002', 'Pembangunan Jaringan Irigasi Permukaan'),
(26, '1.03.02.2.02.0014', 'Rehabilitasi Jaringan Irigasi Permukaan'),
(27, '1.03.02.2.02.0021', 'Operasi dan Pemeliharaan Jaringan Irigasi Permukaan'),
(28, '1.03.02.2.02.0035', 'Penyusunan Rencana Teknis dan Dokumen Lingkungan Hidup untuk Konstruksi Irigasi dan Rawa'),
(29, '1.03.03.2.01.0032', 'Perluasan Sistem Penyediaan Air Minum (SPAM) Jaringan Perpipaan'),
(30, '1.03.03.2.01.0029', 'Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(31, '1.03.05.2.01.0031', 'Pembangunan Sistem Pengelolaan Air Limbah Domestik (SPALD) Terpusat Skala Kawasan Tertentu'),
(32, '1.03.05.2.01.0035', 'Pengembangan Kapasitas Kelembagaan Sistem Pengelolaan Air Limbah Domestik (SPALD)'),
(33, '1.03.05.2.01.0038', 'Operasi dan Pemeliharaan Sistem Pengelolaan Air Limbah Domestik (SPALD)'),
(34, '1.03.05.2.01.0041', 'Penyusunan Rencana, Kebijakan, Strategi dan Teknis Sistem Pengelolaan Air Limbah Domestik (SPALD)'),
(35, '1.03.06.2.01.0028', 'Rehabilitasi Sistem Drainase Perkotaan'),
(36, '1.03.06.2.01.0029', 'Pembangunan Sistem Drainase Perkotaan'),
(37, '1.03.06.2.01.0031', 'Operasi dan Pemeliharaan Sistem Drainase Perkotaan'),
(38, '1.03.04.2.01.0010', 'Pembangunan TPA/TPST/SPA/TPS-3R/TPS'),
(39, '1.03.08.2.01.0017', 'Pengubahsuaian Bangunan Gedung untuk Kepentingan Strategis Daerah Kabupaten/Kota'),
(40, '1.03.08.2.01.0018', 'Pemeliharaan, Perawatan, dan Pemeriksaan Berkala Bangunan Gedung untuk Kepentingan Strategis Daerah Kabupaten/Kota'),
(41, '1.03.08.2.01.0021', 'Pembangunan, Pemanfaatan, Pelestariaan dan Pembongkaran Bangunan Gedung untuk Kepentingan Strategis Daerah Kabupaten/Kota'),
(42, '1.03.08.2.01.0023', 'Penyelenggaraan Penerbitan Persetujuan Bangunan Gedung (PBG), Sertifikat Laik Fungsi (SLF), Surat Bukti Kepemilikan Bangunan Gedung (SBKBG), Rencana Teknis Pembongkaran Bangunan Gedung (RTB), Tim Profesi Ahli (TPA), Tim Penilai Teknis (TPT), Penilik, dan Pendataan Bangunan Gedung melalui SIMBG');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekening_program`
--

CREATE TABLE `rekening_program` (
  `id_rekening_program` int(10) NOT NULL,
  `kode_rekening_program` char(50) NOT NULL,
  `nama_rekening_program` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekening_program`
--

INSERT INTO `rekening_program` (`id_rekening_program`, `kode_rekening_program`, `nama_rekening_program`) VALUES
(1, '1.03.01', 'PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA'),
(2, '1.03.02', 'PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)'),
(3, '1.03.03', 'PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM PENYEDIAAN AIR MINUM'),
(4, '1.03.05', 'PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM AIR LIMBAH'),
(5, '1.03.06', 'PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM DRAINASE'),
(6, '1.03.04', 'PROGRAM PENGEMBANGAN SISTEM DAN PENGELOLAAN PERSAMPAHAN REGIONAL'),
(7, '1.03.08', 'PROGRAM PENATAAN BANGUNAN GEDUNG');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `rekening_belanja`
--
ALTER TABLE `rekening_belanja`
  ADD PRIMARY KEY (`id_rekening_belanja`);

--
-- Indeks untuk tabel `rekening_belanja_sub`
--
ALTER TABLE `rekening_belanja_sub`
  ADD PRIMARY KEY (`id_rekening_belanja_sub`);

--
-- Indeks untuk tabel `rekening_belanja_sub_rincian`
--
ALTER TABLE `rekening_belanja_sub_rincian`
  ADD PRIMARY KEY (`id_rekening_belanja_sub_rincian`);

--
-- Indeks untuk tabel `rekening_kegiatan`
--
ALTER TABLE `rekening_kegiatan`
  ADD PRIMARY KEY (`id_rekening_kegiatan`);

--
-- Indeks untuk tabel `rekening_kegiatan_sub`
--
ALTER TABLE `rekening_kegiatan_sub`
  ADD PRIMARY KEY (`id_rekening_kegiatan_sub`);

--
-- Indeks untuk tabel `rekening_program`
--
ALTER TABLE `rekening_program`
  ADD PRIMARY KEY (`id_rekening_program`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `rekening_belanja`
--
ALTER TABLE `rekening_belanja`
  MODIFY `id_rekening_belanja` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT untuk tabel `rekening_belanja_sub`
--
ALTER TABLE `rekening_belanja_sub`
  MODIFY `id_rekening_belanja_sub` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT untuk tabel `rekening_belanja_sub_rincian`
--
ALTER TABLE `rekening_belanja_sub_rincian`
  MODIFY `id_rekening_belanja_sub_rincian` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=343;

--
-- AUTO_INCREMENT untuk tabel `rekening_kegiatan`
--
ALTER TABLE `rekening_kegiatan`
  MODIFY `id_rekening_kegiatan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `rekening_kegiatan_sub`
--
ALTER TABLE `rekening_kegiatan_sub`
  MODIFY `id_rekening_kegiatan_sub` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `rekening_program`
--
ALTER TABLE `rekening_program`
  MODIFY `id_rekening_program` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
