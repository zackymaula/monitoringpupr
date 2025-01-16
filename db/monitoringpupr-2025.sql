/*
SQLyog Community v13.2.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - simpu
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`simpu` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `simpu`;

/*Table structure for table `anggaran` */

DROP TABLE IF EXISTS `anggaran`;

CREATE TABLE `anggaran` (
  `id_anggaran` int(10) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) DEFAULT NULL,
  `id_bidang` int(10) DEFAULT NULL,
  `id_rekening_program` int(10) DEFAULT NULL,
  `id_rekening_kegiatan` int(10) DEFAULT NULL,
  `id_rekening_kegiatan_sub` int(10) DEFAULT NULL,
  `id_rekening_belanja` int(10) DEFAULT NULL,
  `id_rekening_belanja_sub` int(10) DEFAULT NULL,
  `id_rekening_belanja_sub_rincian` int(10) DEFAULT NULL,
  `spesifikasi` text DEFAULT NULL,
  `nominal_anggaran` char(21) DEFAULT NULL,
  `tahun` int(5) DEFAULT NULL,
  `kontrak` int(10) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_anggaran`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `anggaran` */

insert  into `anggaran`(`id_anggaran`,`id_pengguna`,`id_bidang`,`id_rekening_program`,`id_rekening_kegiatan`,`id_rekening_kegiatan_sub`,`id_rekening_belanja`,`id_rekening_belanja_sub`,`id_rekening_belanja_sub_rincian`,`spesifikasi`,`nominal_anggaran`,`tahun`,`kontrak`,`datetime`) values 
(1,3,1,1,1,1,17,1,1,'TG-340, Isi 12 Pcs','142200',2025,0,NULL),
(2,3,1,1,1,1,17,1,2,'No. 155','27300',2025,0,NULL),
(3,3,1,1,1,1,17,1,2,'No. 200','46200',2025,0,NULL),
(4,3,1,1,1,1,17,1,2,'No. 260','70800',2025,0,NULL),
(5,3,1,1,1,1,17,1,3,'HD 10CL','22600',2025,0,NULL),
(6,3,1,1,1,1,17,1,4,'No.10, Uk 5 Mm','48000',2025,0,NULL),
(7,3,1,1,1,1,17,1,5,'Isi 50','75600',2025,0,NULL),
(8,3,1,1,1,1,18,2,6,'Ukuran F4, 70 Gr','1359600',2025,0,NULL),
(9,3,1,1,1,1,19,3,7,'Kertas HVS Folio Uk. 70 gram','446900',2025,0,NULL),
(10,3,1,1,1,1,20,4,8,'140 ml','730800',2025,0,NULL),
(11,3,1,1,1,1,21,5,9,'Makan','3430000',2025,0,NULL),
(12,3,1,1,1,2,17,6,1,'TG-340, Isi 12 Pcs','142200',2025,0,NULL),
(13,3,1,1,1,2,17,6,2,'No. 155','36400',2025,0,NULL),
(14,3,1,1,1,2,17,6,2,'No. 200','61600',2025,0,NULL),
(15,3,1,1,1,2,17,6,3,'HD 10CL','22600',2025,0,NULL),
(16,3,1,1,1,2,17,6,4,'No.10, Uk 5 Mm','48000',2025,0,NULL),
(17,3,1,1,1,2,17,6,10,'Kertas, Ukuran Folio, Isi 50 Lembar','31800',2025,0,NULL),
(18,3,1,1,1,2,17,6,11,'Bahan Plastik, Ukuran 34 x 15 x 28 Cm','609000',2025,0,NULL),
(19,3,1,1,1,2,17,6,12,'Ukuran A5, Isi 50 Lembar','195000',2025,0,NULL),
(20,3,1,1,1,2,18,7,6,'Ukuran F4, 70 Gr','1359600',2025,0,NULL),
(21,3,1,1,1,2,19,8,7,'Kertas HVS Folio Uk. 70 gram','2227000',2025,0,NULL),
(22,3,1,1,1,2,20,9,8,'140 ml','730800',2025,0,NULL),
(23,3,1,1,1,2,21,10,9,'Makan','2450000',2025,0,NULL),
(24,3,1,1,1,2,22,11,13,'Full Board Acara Sosialisasi Dalam Kota (termasuk ...','19200000',2025,0,NULL),
(25,3,1,1,1,2,23,12,14,'Anggota DPRD / Pejabat Eselon II','5510000',2025,0,NULL),
(26,3,1,1,1,2,23,12,14,'Pejabat Eselon III/ Golongan IV','5536000',2025,0,NULL),
(27,3,1,1,1,2,23,12,14,'Pejabat Eselon IV/ Golongan III, II, I dan Non ASN','6760000',2025,0,NULL),
(28,3,1,1,1,2,24,13,15,'Perjalanan Dinas Luar Kota','3000000',2025,0,NULL),
(29,3,1,1,1,2,24,13,16,'Luar Daerah / Luar Kota (Untuk Penganggaran)','8480000',2025,0,NULL);

/*Table structure for table `bidang` */

DROP TABLE IF EXISTS `bidang`;

CREATE TABLE `bidang` (
  `id_bidang` int(10) NOT NULL AUTO_INCREMENT,
  `nama_bidang` char(30) DEFAULT NULL,
  PRIMARY KEY (`id_bidang`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `bidang` */

insert  into `bidang`(`id_bidang`,`nama_bidang`) values 
(1,'Sekretariat'),
(2,'Tata Ruang'),
(3,'Cipta Karya'),
(4,'Bina Marga'),
(5,'Sumber Daya Air');

/*Table structure for table `kontrak` */

DROP TABLE IF EXISTS `kontrak`;

CREATE TABLE `kontrak` (
  `id_kontrak` int(10) NOT NULL AUTO_INCREMENT,
  `id_anggaran` int(10) DEFAULT NULL,
  `nilai_kontrak` char(21) DEFAULT NULL,
  `spk_nomor` char(100) DEFAULT NULL,
  `spk_tanggal` char(30) DEFAULT NULL,
  `spmk_nomor` char(100) DEFAULT NULL,
  `spmk_tanggal` char(30) DEFAULT NULL,
  `spmk_tanggal_akhir` char(30) DEFAULT NULL,
  `waktu_pengerjaan` int(10) DEFAULT NULL,
  `cv_nama` varchar(100) DEFAULT NULL,
  `cv_alamat` text DEFAULT NULL,
  `bast_nomor` char(100) DEFAULT NULL,
  PRIMARY KEY (`id_kontrak`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kontrak` */

insert  into `kontrak`(`id_kontrak`,`id_anggaran`,`nilai_kontrak`,`spk_nomor`,`spk_tanggal`,`spmk_nomor`,`spmk_tanggal`,`spmk_tanggal_akhir`,`waktu_pengerjaan`,`cv_nama`,`cv_alamat`,`bast_nomor`) values 
(1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(2,2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(3,3,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(4,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(5,5,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(6,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(7,7,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(8,8,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(9,9,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(10,10,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(11,11,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(12,12,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(13,13,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(14,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(15,15,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(16,16,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(17,17,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(18,18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(19,19,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(20,20,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(21,21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(22,22,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(23,23,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(24,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(25,25,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(26,26,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(27,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(28,28,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(29,29,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `log` */

DROP TABLE IF EXISTS `log`;

CREATE TABLE `log` (
  `id_log` int(10) NOT NULL AUTO_INCREMENT,
  `detail` text DEFAULT NULL,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `log` */

/*Table structure for table `pengguna` */

DROP TABLE IF EXISTS `pengguna`;

CREATE TABLE `pengguna` (
  `id_pengguna` int(10) NOT NULL AUTO_INCREMENT,
  `nip` char(50) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `hak_akses` int(10) DEFAULT NULL,
  `passwd` char(50) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `pengguna` */

insert  into `pengguna`(`id_pengguna`,`nip`,`nama`,`hak_akses`,`passwd`,`jabatan`) values 
(1,'admin','Administrator',1,'123456','Administrator'),
(2,'kadin','Kepada Dinas',2,'123456','Kepala Dinas'),
(3,'197807092001121002','IKHWAN HARAHAP, S.T., M.M.',3,'123456','PPTK'),
(4,'197710102003122007','Ir. MERI OKTAVIA SULAIMAN, S.T., M.M.',3,'123456','PPTK'),
(5,'197906162010011019','HERMAWAN AGUNG T, S.T.',3,'123456','PPTK'),
(6,'197708242010011009','TIMBUL JOKO UTOMO, S.T.',3,'123456','PPTK'),
(7,'197704212001121003','Ir. DEDIK SUWANDRIANTO, S.T., M.Si',3,'123456','PPTK'),
(8,'196811151990031012','SUNARTO, S.T.',3,'123456','PPTK'),
(9,'197106302001121003','LINGGA GUNAWAN, A.Md.',3,'123456','PPTK'),
(10,'197112271998031012','CHAIRIL ANWAR, S.T., M.Eng.',3,'123456','PPTK');

/*Table structure for table `realisasi` */

DROP TABLE IF EXISTS `realisasi`;

CREATE TABLE `realisasi` (
  `id_realisasi` int(10) NOT NULL AUTO_INCREMENT,
  `id_anggaran` int(10) NOT NULL,
  `bulan_1` int(10) DEFAULT NULL,
  `bulan_2` int(10) DEFAULT NULL,
  `bulan_3` int(10) DEFAULT NULL,
  `bulan_4` int(10) DEFAULT NULL,
  `bulan_5` int(10) DEFAULT NULL,
  `bulan_6` int(10) DEFAULT NULL,
  `bulan_7` int(10) DEFAULT NULL,
  `bulan_8` int(10) DEFAULT NULL,
  `bulan_9` int(10) DEFAULT NULL,
  `bulan_10` int(10) DEFAULT NULL,
  `bulan_11` int(10) DEFAULT NULL,
  `bulan_12` int(20) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi` */

insert  into `realisasi`(`id_realisasi`,`id_anggaran`,`bulan_1`,`bulan_2`,`bulan_3`,`bulan_4`,`bulan_5`,`bulan_6`,`bulan_7`,`bulan_8`,`bulan_9`,`bulan_10`,`bulan_11`,`bulan_12`) values 
(1,1,1,2,3,4,5,6,7,8,9,10,11,12),
(2,2,13,14,15,16,17,18,19,20,21,22,23,24),
(3,3,25,26,27,28,29,30,31,32,33,34,35,36),
(4,4,37,38,39,40,41,42,43,44,45,46,47,48),
(5,5,49,50,51,52,53,54,55,56,57,58,59,60),
(6,6,61,62,63,64,65,66,67,68,69,70,71,72),
(7,7,73,74,75,76,77,78,79,80,81,82,83,84),
(8,8,85,86,87,88,89,90,91,92,93,94,95,96),
(9,9,97,98,99,100,101,102,103,104,105,106,107,108),
(10,10,109,110,111,112,113,114,115,116,117,118,119,120),
(11,11,121,122,123,124,125,126,127,128,129,130,131,132),
(12,12,133,134,135,136,137,138,139,140,141,142,143,144),
(13,13,145,146,147,148,149,150,151,152,153,154,155,156),
(14,14,157,158,159,160,161,162,163,164,165,166,167,168),
(15,15,169,170,171,172,173,174,175,176,177,178,179,180),
(16,16,181,182,183,184,185,186,187,188,189,190,191,192),
(17,17,193,194,195,196,197,198,199,200,201,202,203,204),
(18,18,205,206,207,208,209,210,211,212,213,214,215,216),
(19,19,217,218,219,220,221,222,223,224,225,226,227,228),
(20,20,229,230,231,232,233,234,235,236,237,238,239,240),
(21,21,241,242,243,244,245,246,247,248,249,250,251,252),
(22,22,253,254,255,256,257,258,259,260,261,262,263,264),
(23,23,265,266,267,268,269,270,271,272,273,274,275,276),
(24,24,277,278,279,280,281,282,283,284,285,286,287,288),
(25,25,289,290,291,292,293,294,295,296,297,298,299,300),
(26,26,301,302,303,304,305,306,307,308,309,310,311,312),
(27,27,313,314,315,316,317,318,319,320,321,322,323,324),
(28,28,325,326,327,328,329,330,331,332,333,334,335,336),
(29,29,337,338,339,340,341,342,343,344,345,346,347,348);

/*Table structure for table `realisasi_rincian` */

DROP TABLE IF EXISTS `realisasi_rincian`;

CREATE TABLE `realisasi_rincian` (
  `id_realisasi_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `id_anggaran` int(10) DEFAULT NULL,
  `rincian` text DEFAULT NULL,
  `nominal_realisasi` char(21) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi_rincian`)
) ENGINE=InnoDB AUTO_INCREMENT=349 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi_rincian` */

insert  into `realisasi_rincian`(`id_realisasi_rincian`,`id_anggaran`,`rincian`,`nominal_realisasi`,`datetime`) values 
(1,1,NULL,'0',NULL),
(2,1,NULL,'0',NULL),
(3,1,NULL,'0',NULL),
(4,1,NULL,'0',NULL),
(5,1,NULL,'0',NULL),
(6,1,NULL,'0',NULL),
(7,1,NULL,'0',NULL),
(8,1,NULL,'0',NULL),
(9,1,NULL,'0',NULL),
(10,1,NULL,'0',NULL),
(11,1,NULL,'0',NULL),
(12,1,NULL,'0',NULL),
(13,2,NULL,'0',NULL),
(14,2,NULL,'0',NULL),
(15,2,NULL,'0',NULL),
(16,2,NULL,'0',NULL),
(17,2,NULL,'0',NULL),
(18,2,NULL,'0',NULL),
(19,2,NULL,'0',NULL),
(20,2,NULL,'0',NULL),
(21,2,NULL,'0',NULL),
(22,2,NULL,'0',NULL),
(23,2,NULL,'0',NULL),
(24,2,NULL,'0',NULL),
(25,3,NULL,'0',NULL),
(26,3,NULL,'0',NULL),
(27,3,NULL,'0',NULL),
(28,3,NULL,'0',NULL),
(29,3,NULL,'0',NULL),
(30,3,NULL,'0',NULL),
(31,3,NULL,'0',NULL),
(32,3,NULL,'0',NULL),
(33,3,NULL,'0',NULL),
(34,3,NULL,'0',NULL),
(35,3,NULL,'0',NULL),
(36,3,NULL,'0',NULL),
(37,4,NULL,'0',NULL),
(38,4,NULL,'0',NULL),
(39,4,NULL,'0',NULL),
(40,4,NULL,'0',NULL),
(41,4,NULL,'0',NULL),
(42,4,NULL,'0',NULL),
(43,4,NULL,'0',NULL),
(44,4,NULL,'0',NULL),
(45,4,NULL,'0',NULL),
(46,4,NULL,'0',NULL),
(47,4,NULL,'0',NULL),
(48,4,NULL,'0',NULL),
(49,5,NULL,'0',NULL),
(50,5,NULL,'0',NULL),
(51,5,NULL,'0',NULL),
(52,5,NULL,'0',NULL),
(53,5,NULL,'0',NULL),
(54,5,NULL,'0',NULL),
(55,5,NULL,'0',NULL),
(56,5,NULL,'0',NULL),
(57,5,NULL,'0',NULL),
(58,5,NULL,'0',NULL),
(59,5,NULL,'0',NULL),
(60,5,NULL,'0',NULL),
(61,6,NULL,'0',NULL),
(62,6,NULL,'0',NULL),
(63,6,NULL,'0',NULL),
(64,6,NULL,'0',NULL),
(65,6,NULL,'0',NULL),
(66,6,NULL,'0',NULL),
(67,6,NULL,'0',NULL),
(68,6,NULL,'0',NULL),
(69,6,NULL,'0',NULL),
(70,6,NULL,'0',NULL),
(71,6,NULL,'0',NULL),
(72,6,NULL,'0',NULL),
(73,7,NULL,'0',NULL),
(74,7,NULL,'0',NULL),
(75,7,NULL,'0',NULL),
(76,7,NULL,'0',NULL),
(77,7,NULL,'0',NULL),
(78,7,NULL,'0',NULL),
(79,7,NULL,'0',NULL),
(80,7,NULL,'0',NULL),
(81,7,NULL,'0',NULL),
(82,7,NULL,'0',NULL),
(83,7,NULL,'0',NULL),
(84,7,NULL,'0',NULL),
(85,8,NULL,'0',NULL),
(86,8,NULL,'0',NULL),
(87,8,NULL,'0',NULL),
(88,8,NULL,'0',NULL),
(89,8,NULL,'0',NULL),
(90,8,NULL,'0',NULL),
(91,8,NULL,'0',NULL),
(92,8,NULL,'0',NULL),
(93,8,NULL,'0',NULL),
(94,8,NULL,'0',NULL),
(95,8,NULL,'0',NULL),
(96,8,NULL,'0',NULL),
(97,9,NULL,'0',NULL),
(98,9,NULL,'0',NULL),
(99,9,NULL,'0',NULL),
(100,9,NULL,'0',NULL),
(101,9,NULL,'0',NULL),
(102,9,NULL,'0',NULL),
(103,9,NULL,'0',NULL),
(104,9,NULL,'0',NULL),
(105,9,NULL,'0',NULL),
(106,9,NULL,'0',NULL),
(107,9,NULL,'0',NULL),
(108,9,NULL,'0',NULL),
(109,10,NULL,'0',NULL),
(110,10,NULL,'0',NULL),
(111,10,NULL,'0',NULL),
(112,10,NULL,'0',NULL),
(113,10,NULL,'0',NULL),
(114,10,NULL,'0',NULL),
(115,10,NULL,'0',NULL),
(116,10,NULL,'0',NULL),
(117,10,NULL,'0',NULL),
(118,10,NULL,'0',NULL),
(119,10,NULL,'0',NULL),
(120,10,NULL,'0',NULL),
(121,11,NULL,'0',NULL),
(122,11,NULL,'0',NULL),
(123,11,NULL,'0',NULL),
(124,11,NULL,'0',NULL),
(125,11,NULL,'0',NULL),
(126,11,NULL,'0',NULL),
(127,11,NULL,'0',NULL),
(128,11,NULL,'0',NULL),
(129,11,NULL,'0',NULL),
(130,11,NULL,'0',NULL),
(131,11,NULL,'0',NULL),
(132,11,NULL,'0',NULL),
(133,12,NULL,'0',NULL),
(134,12,NULL,'0',NULL),
(135,12,NULL,'0',NULL),
(136,12,NULL,'0',NULL),
(137,12,NULL,'0',NULL),
(138,12,NULL,'0',NULL),
(139,12,NULL,'0',NULL),
(140,12,NULL,'0',NULL),
(141,12,NULL,'0',NULL),
(142,12,NULL,'0',NULL),
(143,12,NULL,'0',NULL),
(144,12,NULL,'0',NULL),
(145,13,NULL,'0',NULL),
(146,13,NULL,'0',NULL),
(147,13,NULL,'0',NULL),
(148,13,NULL,'0',NULL),
(149,13,NULL,'0',NULL),
(150,13,NULL,'0',NULL),
(151,13,NULL,'0',NULL),
(152,13,NULL,'0',NULL),
(153,13,NULL,'0',NULL),
(154,13,NULL,'0',NULL),
(155,13,NULL,'0',NULL),
(156,13,NULL,'0',NULL),
(157,14,NULL,'0',NULL),
(158,14,NULL,'0',NULL),
(159,14,NULL,'0',NULL),
(160,14,NULL,'0',NULL),
(161,14,NULL,'0',NULL),
(162,14,NULL,'0',NULL),
(163,14,NULL,'0',NULL),
(164,14,NULL,'0',NULL),
(165,14,NULL,'0',NULL),
(166,14,NULL,'0',NULL),
(167,14,NULL,'0',NULL),
(168,14,NULL,'0',NULL),
(169,15,NULL,'0',NULL),
(170,15,NULL,'0',NULL),
(171,15,NULL,'0',NULL),
(172,15,NULL,'0',NULL),
(173,15,NULL,'0',NULL),
(174,15,NULL,'0',NULL),
(175,15,NULL,'0',NULL),
(176,15,NULL,'0',NULL),
(177,15,NULL,'0',NULL),
(178,15,NULL,'0',NULL),
(179,15,NULL,'0',NULL),
(180,15,NULL,'0',NULL),
(181,16,NULL,'0',NULL),
(182,16,NULL,'0',NULL),
(183,16,NULL,'0',NULL),
(184,16,NULL,'0',NULL),
(185,16,NULL,'0',NULL),
(186,16,NULL,'0',NULL),
(187,16,NULL,'0',NULL),
(188,16,NULL,'0',NULL),
(189,16,NULL,'0',NULL),
(190,16,NULL,'0',NULL),
(191,16,NULL,'0',NULL),
(192,16,NULL,'0',NULL),
(193,17,NULL,'0',NULL),
(194,17,NULL,'0',NULL),
(195,17,NULL,'0',NULL),
(196,17,NULL,'0',NULL),
(197,17,NULL,'0',NULL),
(198,17,NULL,'0',NULL),
(199,17,NULL,'0',NULL),
(200,17,NULL,'0',NULL),
(201,17,NULL,'0',NULL),
(202,17,NULL,'0',NULL),
(203,17,NULL,'0',NULL),
(204,17,NULL,'0',NULL),
(205,18,NULL,'0',NULL),
(206,18,NULL,'0',NULL),
(207,18,NULL,'0',NULL),
(208,18,NULL,'0',NULL),
(209,18,NULL,'0',NULL),
(210,18,NULL,'0',NULL),
(211,18,NULL,'0',NULL),
(212,18,NULL,'0',NULL),
(213,18,NULL,'0',NULL),
(214,18,NULL,'0',NULL),
(215,18,NULL,'0',NULL),
(216,18,NULL,'0',NULL),
(217,19,NULL,'0',NULL),
(218,19,NULL,'0',NULL),
(219,19,NULL,'0',NULL),
(220,19,NULL,'0',NULL),
(221,19,NULL,'0',NULL),
(222,19,NULL,'0',NULL),
(223,19,NULL,'0',NULL),
(224,19,NULL,'0',NULL),
(225,19,NULL,'0',NULL),
(226,19,NULL,'0',NULL),
(227,19,NULL,'0',NULL),
(228,19,NULL,'0',NULL),
(229,20,NULL,'0',NULL),
(230,20,NULL,'0',NULL),
(231,20,NULL,'0',NULL),
(232,20,NULL,'0',NULL),
(233,20,NULL,'0',NULL),
(234,20,NULL,'0',NULL),
(235,20,NULL,'0',NULL),
(236,20,NULL,'0',NULL),
(237,20,NULL,'0',NULL),
(238,20,NULL,'0',NULL),
(239,20,NULL,'0',NULL),
(240,20,NULL,'0',NULL),
(241,21,NULL,'0',NULL),
(242,21,NULL,'0',NULL),
(243,21,NULL,'0',NULL),
(244,21,NULL,'0',NULL),
(245,21,NULL,'0',NULL),
(246,21,NULL,'0',NULL),
(247,21,NULL,'0',NULL),
(248,21,NULL,'0',NULL),
(249,21,NULL,'0',NULL),
(250,21,NULL,'0',NULL),
(251,21,NULL,'0',NULL),
(252,21,NULL,'0',NULL),
(253,22,NULL,'0',NULL),
(254,22,NULL,'0',NULL),
(255,22,NULL,'0',NULL),
(256,22,NULL,'0',NULL),
(257,22,NULL,'0',NULL),
(258,22,NULL,'0',NULL),
(259,22,NULL,'0',NULL),
(260,22,NULL,'0',NULL),
(261,22,NULL,'0',NULL),
(262,22,NULL,'0',NULL),
(263,22,NULL,'0',NULL),
(264,22,NULL,'0',NULL),
(265,23,NULL,'0',NULL),
(266,23,NULL,'0',NULL),
(267,23,NULL,'0',NULL),
(268,23,NULL,'0',NULL),
(269,23,NULL,'0',NULL),
(270,23,NULL,'0',NULL),
(271,23,NULL,'0',NULL),
(272,23,NULL,'0',NULL),
(273,23,NULL,'0',NULL),
(274,23,NULL,'0',NULL),
(275,23,NULL,'0',NULL),
(276,23,NULL,'0',NULL),
(277,24,NULL,'0',NULL),
(278,24,NULL,'0',NULL),
(279,24,NULL,'0',NULL),
(280,24,NULL,'0',NULL),
(281,24,NULL,'0',NULL),
(282,24,NULL,'0',NULL),
(283,24,NULL,'0',NULL),
(284,24,NULL,'0',NULL),
(285,24,NULL,'0',NULL),
(286,24,NULL,'0',NULL),
(287,24,NULL,'0',NULL),
(288,24,NULL,'0',NULL),
(289,25,NULL,'0',NULL),
(290,25,NULL,'0',NULL),
(291,25,NULL,'0',NULL),
(292,25,NULL,'0',NULL),
(293,25,NULL,'0',NULL),
(294,25,NULL,'0',NULL),
(295,25,NULL,'0',NULL),
(296,25,NULL,'0',NULL),
(297,25,NULL,'0',NULL),
(298,25,NULL,'0',NULL),
(299,25,NULL,'0',NULL),
(300,25,NULL,'0',NULL),
(301,26,NULL,'0',NULL),
(302,26,NULL,'0',NULL),
(303,26,NULL,'0',NULL),
(304,26,NULL,'0',NULL),
(305,26,NULL,'0',NULL),
(306,26,NULL,'0',NULL),
(307,26,NULL,'0',NULL),
(308,26,NULL,'0',NULL),
(309,26,NULL,'0',NULL),
(310,26,NULL,'0',NULL),
(311,26,NULL,'0',NULL),
(312,26,NULL,'0',NULL),
(313,27,NULL,'0',NULL),
(314,27,NULL,'0',NULL),
(315,27,NULL,'0',NULL),
(316,27,NULL,'0',NULL),
(317,27,NULL,'0',NULL),
(318,27,NULL,'0',NULL),
(319,27,NULL,'0',NULL),
(320,27,NULL,'0',NULL),
(321,27,NULL,'0',NULL),
(322,27,NULL,'0',NULL),
(323,27,NULL,'0',NULL),
(324,27,NULL,'0',NULL),
(325,28,NULL,'0',NULL),
(326,28,NULL,'0',NULL),
(327,28,NULL,'0',NULL),
(328,28,NULL,'0',NULL),
(329,28,NULL,'0',NULL),
(330,28,NULL,'0',NULL),
(331,28,NULL,'0',NULL),
(332,28,NULL,'0',NULL),
(333,28,NULL,'0',NULL),
(334,28,NULL,'0',NULL),
(335,28,NULL,'0',NULL),
(336,28,NULL,'0',NULL),
(337,29,NULL,'0',NULL),
(338,29,NULL,'0',NULL),
(339,29,NULL,'0',NULL),
(340,29,NULL,'0',NULL),
(341,29,NULL,'0',NULL),
(342,29,NULL,'0',NULL),
(343,29,NULL,'0',NULL),
(344,29,NULL,'0',NULL),
(345,29,NULL,'0',NULL),
(346,29,NULL,'0',NULL),
(347,29,NULL,'0',NULL),
(348,29,NULL,'0',NULL);

/*Table structure for table `rekening_belanja` */

DROP TABLE IF EXISTS `rekening_belanja`;

CREATE TABLE `rekening_belanja` (
  `id_rekening_belanja` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_belanja` char(50) NOT NULL,
  `nama_rekening_belanja` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja` */

insert  into `rekening_belanja`(`id_rekening_belanja`,`kode_rekening_belanja`,`nama_rekening_belanja`) values 
(17,'5.1.02.01.01.0024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor'),
(18,'5.1.02.01.01.0025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover'),
(19,'5.1.02.01.01.0026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak'),
(20,'5.1.02.01.01.0029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer'),
(21,'5.1.02.01.01.0052','Belanja Makanan dan Minuman Rapat'),
(22,'5.1.02.02.01.0047','Belanja Jasa Penyelenggaraan Acara'),
(23,'5.1.02.02.05.0043','Belanja Sewa Hotel'),
(24,'5.1.02.04.01.0001','Belanja Perjalanan Dinas Biasa'),
(25,'5.1.01.01.01.0001','Belanja Gaji Pokok PNS'),
(26,'5.1.01.01.01.0002','Belanja Gaji Pokok PPPK'),
(27,'5.1.01.01.02.0001','Belanja Tunjangan Keluarga PNS'),
(28,'5.1.01.01.02.0002','Belanja Tunjangan Keluarga PPPK'),
(29,'5.1.01.01.03.0001','Belanja Tunjangan Jabatan PNS'),
(30,'5.1.01.01.04.0002','Belanja Tunjangan Fungsional PPPK'),
(31,'5.1.01.01.05.0001','Belanja Tunjangan Fungsional Umum PNS'),
(32,'5.1.01.01.05.0002','Belanja Tunjangan Fungsional Umum PPPK'),
(33,'5.1.01.01.06.0001','Belanja Tunjangan Beras PNS'),
(34,'5.1.01.01.06.0002','Belanja Tunjangan Beras PPPK'),
(35,'5.1.01.01.07.0001','Belanja Tunjangan PPh/Tunjangan Khusus PNS'),
(36,'5.1.01.01.07.0002','Belanja Tunjangan PPh/Tunjangan Khusus PPPK'),
(37,'5.1.01.01.08.0001','Belanja Pembulatan Gaji PNS'),
(38,'5.1.01.01.08.0002','Belanja Pembulatan Gaji PPPK'),
(39,'5.1.01.01.09.0001','Belanja Iuran Jaminan Kesehatan PNS'),
(40,'5.1.01.01.09.0002','Belanja Iuran Jaminan Kesehatan PPPK'),
(41,'5.1.01.01.10.0001','Belanja Iuran Jaminan Kecelakaan Kerja PNS'),
(42,'5.1.01.01.10.0002','Belanja Iuran Jaminan Kecelakaan Kerja PPPK'),
(43,'5.1.01.01.11.0001','Belanja Iuran Jaminan Kematian PNS'),
(44,'5.1.01.01.11.0002','Belanja Iuran Jaminan Kematian PPPK'),
(45,'5.1.01.01.12.0001','Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PNS'),
(46,'5.1.01.01.12.0002','Belanja Iuran Simpanan Peserta Tabungan Perumahan Rakyat PPPK'),
(47,'5.1.01.02.01.0001','Tambahan Penghasilan berdasarkan Beban Kerja PNS'),
(48,'5.1.01.02.01.0002','Tambahan Penghasilan berdasarkan Beban Kerja PPPK'),
(49,'5.1.01.02.03.0001','Tambahan Penghasilan berdasarkan Kondisi Kerja PNS'),
(50,'5.1.01.02.03.0002','Tambahan Penghasilan berdasarkan Kondisi Kerja PPPK'),
(51,'5.1.01.02.06.0035','Belanja Insentif bagi ASN atas Pemungutan Retribusi Daerah-Retribusi Jasa Usaha-Pemakaian Kekayaan Daerah'),
(52,'5.1.01.02.06.0050','Belanja Insentif bagi ASN atas Pemungutan Retribusi Daerah-Retribusi Perizinan Tertentu-Persetujuan Bangunan Gedung');

/*Table structure for table `rekening_belanja_sub` */

DROP TABLE IF EXISTS `rekening_belanja_sub`;

CREATE TABLE `rekening_belanja_sub` (
  `id_rekening_belanja_sub` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening_belanja_sub` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub` */

insert  into `rekening_belanja_sub`(`id_rekening_belanja_sub`,`nama_rekening_belanja_sub`) values 
(1,'Alat tulis Kantor'),
(2,'Kertas dan Cover'),
(3,'Penggandaan'),
(4,'Bahan Komputer'),
(5,'Makan Minum Rapat'),
(6,'Belanja Alat Tulis Kantor'),
(7,'Belanja Kertas dan Cover'),
(8,'Belanja Cetak dan Penggandaan'),
(9,'Belanja Bahan Komputer'),
(10,'Belanja Makanan dan Minuman Penyusunan RPJMD'),
(11,'Belanja Jasa Penyelenggaraan Acara Penyusunan RPJMD'),
(12,'Belanja Sewa Penginapan Penyusunan RPJMD'),
(13,'Belanja Perjalanan Dinas Biasa Penyusunan RPJMD');

/*Table structure for table `rekening_belanja_sub_rincian` */

DROP TABLE IF EXISTS `rekening_belanja_sub_rincian`;

CREATE TABLE `rekening_belanja_sub_rincian` (
  `id_rekening_belanja_sub_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening_belanja_sub_rincian` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub_rincian`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub_rincian` */

insert  into `rekening_belanja_sub_rincian`(`id_rekening_belanja_sub_rincian`,`nama_rekening_belanja_sub_rincian`) values 
(1,'Ballpoint'),
(2,'Binder Clips'),
(3,'Hechmachine/Stapler'),
(4,'Isi Staples'),
(5,'Stopmap Kertas'),
(6,'Kertas HVS'),
(7,'Fotocopy'),
(8,'Tinta Printer'),
(9,'Biaya Konsumsi Rapat Biasa (Eselon II Kebawah/Masyarakat) Sesuai Perpres 53 Tahun 2023'),
(10,'Stopmap'),
(11,'Tas Dokumen'),
(12,'Block Note'),
(13,'Jasa Paket Meeting'),
(14,'Biaya Penginapan Perjalanan Dinas Luar Daerah (Untuk Penganggaran)'),
(15,'Biaya Transport (Penganggaran)'),
(16,'Uang Harian Perjalanan Dinas');

/*Table structure for table `rekening_kegiatan` */

DROP TABLE IF EXISTS `rekening_kegiatan`;

CREATE TABLE `rekening_kegiatan` (
  `id_rekening_kegiatan` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_kegiatan` char(50) NOT NULL,
  `nama_rekening_kegiatan` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan` */

insert  into `rekening_kegiatan`(`id_rekening_kegiatan`,`kode_rekening_kegiatan`,`nama_rekening_kegiatan`) values 
(1,'1.03.01.2.01','Perencanaan, Penganggaran, dan Evaluasi Kinerja Perangkat Daerah'),
(2,'1.03.01.2.02','Administrasi Keuangan Perangkat Daerah');

/*Table structure for table `rekening_kegiatan_sub` */

DROP TABLE IF EXISTS `rekening_kegiatan_sub`;

CREATE TABLE `rekening_kegiatan_sub` (
  `id_rekening_kegiatan_sub` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_kegiatan_sub` char(50) NOT NULL,
  `nama_rekening_kegiatan_sub` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan_sub` */

insert  into `rekening_kegiatan_sub`(`id_rekening_kegiatan_sub`,`kode_rekening_kegiatan_sub`,`nama_rekening_kegiatan_sub`) values 
(1,'1.03.01.2.01.0001','Penyusunan Dokumen Perencanaan Perangkat Daerah'),
(2,'1.03.01.2.01.0006','Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD'),
(3,'1.03.01.2.02.0001','Penyediaan Gaji dan Tunjangan ASN');

/*Table structure for table `rekening_program` */

DROP TABLE IF EXISTS `rekening_program`;

CREATE TABLE `rekening_program` (
  `id_rekening_program` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_program` char(50) NOT NULL,
  `nama_rekening_program` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_program`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_program` */

insert  into `rekening_program`(`id_rekening_program`,`kode_rekening_program`,`nama_rekening_program`) values 
(1,'1.03.01','PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA');

/*Table structure for table `target` */

DROP TABLE IF EXISTS `target`;

CREATE TABLE `target` (
  `id_target` int(10) NOT NULL AUTO_INCREMENT,
  `id_anggaran` int(10) DEFAULT NULL,
  PRIMARY KEY (`id_target`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `target` */

/*Table structure for table `view_anggaran_detail` */

DROP TABLE IF EXISTS `view_anggaran_detail`;

/*!50001 DROP VIEW IF EXISTS `view_anggaran_detail` */;
/*!50001 DROP TABLE IF EXISTS `view_anggaran_detail` */;

/*!50001 CREATE TABLE  `view_anggaran_detail`(
 `id_bidang` int(10) ,
 `nama_bidang` char(30) ,
 `id_rekening_program` int(10) ,
 `kode_rekening_program` char(50) ,
 `nama_rekening_program` text ,
 `id_rekening_kegiatan` int(10) ,
 `kode_rekening_kegiatan` char(50) ,
 `nama_rekening_kegiatan` text ,
 `id_rekening_kegiatan_sub` int(10) ,
 `kode_rekening_kegiatan_sub` char(50) ,
 `nama_rekening_kegiatan_sub` text ,
 `id_rekening_belanja` int(10) ,
 `kode_rekening_belanja` char(50) ,
 `nama_rekening_belanja` text ,
 `id_rekening_belanja_sub` int(10) ,
 `nama_rekening_belanja_sub` text ,
 `id_rekening_belanja_sub_rincian` int(10) ,
 `nama_rekening_belanja_sub_rincian` text ,
 `id_anggaran` int(10) ,
 `spesifikasi` text ,
 `nominal_anggaran` char(21) ,
 `tahun` int(5) ,
 `id_pengguna` int(10) ,
 `nip` char(50) ,
 `nama` varchar(100) ,
 `hak_akses` int(10) ,
 `jabatan` varchar(50) ,
 `kontrak` int(10) ,
 `id_kontrak` int(10) ,
 `nilai_kontrak` char(21) ,
 `spk_nomor` char(100) ,
 `spk_tanggal` char(30) ,
 `spmk_nomor` char(100) ,
 `spmk_tanggal` char(30) ,
 `spmk_tanggal_akhir` char(30) ,
 `waktu_pengerjaan` int(10) ,
 `cv_nama` varchar(100) ,
 `cv_alamat` text ,
 `bast_nomor` char(100) 
)*/;

/*Table structure for table `view_anggaran_realisasi_rincian` */

DROP TABLE IF EXISTS `view_anggaran_realisasi_rincian`;

/*!50001 DROP VIEW IF EXISTS `view_anggaran_realisasi_rincian` */;
/*!50001 DROP TABLE IF EXISTS `view_anggaran_realisasi_rincian` */;

/*!50001 CREATE TABLE  `view_anggaran_realisasi_rincian`(
 `id_anggaran` int(10) ,
 `id_bidang` int(10) ,
 `id_rekening_program` int(10) ,
 `id_rekening_kegiatan` int(10) ,
 `id_rekening_kegiatan_sub` int(10) ,
 `id_rekening_belanja` int(10) ,
 `id_rekening_belanja_sub` int(10) ,
 `id_rekening_belanja_sub_rincian` int(10) ,
 `spesifikasi` text ,
 `tahun` int(5) ,
 `nominal_anggaran` char(21) ,
 `id_realisasi` int(10) ,
 `bulan_1` int(10) ,
 `nominal_bulan_1` varchar(21) ,
 `rincian_bulan_1` text ,
 `bulan_2` int(10) ,
 `nominal_bulan_2` varchar(21) ,
 `rincian_bulan_2` text ,
 `bulan_3` int(10) ,
 `nominal_bulan_3` varchar(21) ,
 `rincian_bulan_3` text ,
 `bulan_4` int(10) ,
 `nominal_bulan_4` varchar(21) ,
 `rincian_bulan_4` text ,
 `bulan_5` int(10) ,
 `nominal_bulan_5` varchar(21) ,
 `rincian_bulan_5` text ,
 `bulan_6` int(10) ,
 `nominal_bulan_6` varchar(21) ,
 `rincian_bulan_6` text ,
 `bulan_7` int(10) ,
 `nominal_bulan_7` varchar(21) ,
 `rincian_bulan_7` text ,
 `bulan_8` int(10) ,
 `nominal_bulan_8` varchar(21) ,
 `rincian_bulan_8` text ,
 `bulan_9` int(10) ,
 `nominal_bulan_9` varchar(21) ,
 `rincian_bulan_9` text ,
 `bulan_10` int(10) ,
 `nominal_bulan_10` varchar(21) ,
 `rincian_bulan_10` text ,
 `bulan_11` int(10) ,
 `nominal_bulan_11` varchar(21) ,
 `rincian_bulan_11` text ,
 `bulan_12` int(20) ,
 `nominal_bulan_12` varchar(21) ,
 `rincian_bulan_12` text ,
 `total_realisasi` double ,
 `sisa_anggaran` double 
)*/;

/*View structure for view view_anggaran_detail */

/*!50001 DROP TABLE IF EXISTS `view_anggaran_detail` */;
/*!50001 DROP VIEW IF EXISTS `view_anggaran_detail` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_anggaran_detail` AS select `bidang`.`id_bidang` AS `id_bidang`,`bidang`.`nama_bidang` AS `nama_bidang`,`rekening_program`.`id_rekening_program` AS `id_rekening_program`,`rekening_program`.`kode_rekening_program` AS `kode_rekening_program`,`rekening_program`.`nama_rekening_program` AS `nama_rekening_program`,`rekening_kegiatan`.`id_rekening_kegiatan` AS `id_rekening_kegiatan`,`rekening_kegiatan`.`kode_rekening_kegiatan` AS `kode_rekening_kegiatan`,`rekening_kegiatan`.`nama_rekening_kegiatan` AS `nama_rekening_kegiatan`,`rekening_kegiatan_sub`.`id_rekening_kegiatan_sub` AS `id_rekening_kegiatan_sub`,`rekening_kegiatan_sub`.`kode_rekening_kegiatan_sub` AS `kode_rekening_kegiatan_sub`,`rekening_kegiatan_sub`.`nama_rekening_kegiatan_sub` AS `nama_rekening_kegiatan_sub`,`rekening_belanja`.`id_rekening_belanja` AS `id_rekening_belanja`,`rekening_belanja`.`kode_rekening_belanja` AS `kode_rekening_belanja`,`rekening_belanja`.`nama_rekening_belanja` AS `nama_rekening_belanja`,`rekening_belanja_sub`.`id_rekening_belanja_sub` AS `id_rekening_belanja_sub`,`rekening_belanja_sub`.`nama_rekening_belanja_sub` AS `nama_rekening_belanja_sub`,`rekening_belanja_sub_rincian`.`id_rekening_belanja_sub_rincian` AS `id_rekening_belanja_sub_rincian`,`rekening_belanja_sub_rincian`.`nama_rekening_belanja_sub_rincian` AS `nama_rekening_belanja_sub_rincian`,`anggaran`.`id_anggaran` AS `id_anggaran`,`anggaran`.`spesifikasi` AS `spesifikasi`,`anggaran`.`nominal_anggaran` AS `nominal_anggaran`,`anggaran`.`tahun` AS `tahun`,`pengguna`.`id_pengguna` AS `id_pengguna`,`pengguna`.`nip` AS `nip`,`pengguna`.`nama` AS `nama`,`pengguna`.`hak_akses` AS `hak_akses`,`pengguna`.`jabatan` AS `jabatan`,`anggaran`.`kontrak` AS `kontrak`,`kontrak`.`id_kontrak` AS `id_kontrak`,`kontrak`.`nilai_kontrak` AS `nilai_kontrak`,`kontrak`.`spk_nomor` AS `spk_nomor`,`kontrak`.`spk_tanggal` AS `spk_tanggal`,`kontrak`.`spmk_nomor` AS `spmk_nomor`,`kontrak`.`spmk_tanggal` AS `spmk_tanggal`,`kontrak`.`spmk_tanggal_akhir` AS `spmk_tanggal_akhir`,`kontrak`.`waktu_pengerjaan` AS `waktu_pengerjaan`,`kontrak`.`cv_nama` AS `cv_nama`,`kontrak`.`cv_alamat` AS `cv_alamat`,`kontrak`.`bast_nomor` AS `bast_nomor` from (((((((((`anggaran` join `bidang` on(`anggaran`.`id_bidang` = `bidang`.`id_bidang`)) join `rekening_program` on(`anggaran`.`id_rekening_program` = `rekening_program`.`id_rekening_program`)) join `rekening_kegiatan` on(`anggaran`.`id_rekening_kegiatan` = `rekening_kegiatan`.`id_rekening_kegiatan`)) join `rekening_kegiatan_sub` on(`anggaran`.`id_rekening_kegiatan_sub` = `rekening_kegiatan_sub`.`id_rekening_kegiatan_sub`)) join `rekening_belanja` on(`anggaran`.`id_rekening_belanja` = `rekening_belanja`.`id_rekening_belanja`)) join `rekening_belanja_sub` on(`anggaran`.`id_rekening_belanja_sub` = `rekening_belanja_sub`.`id_rekening_belanja_sub`)) join `rekening_belanja_sub_rincian` on(`anggaran`.`id_rekening_belanja_sub_rincian` = `rekening_belanja_sub_rincian`.`id_rekening_belanja_sub_rincian`)) join `pengguna` on(`anggaran`.`id_pengguna` = `pengguna`.`id_pengguna`)) left join `kontrak` on(`anggaran`.`id_anggaran` = `kontrak`.`id_anggaran`)) */;

/*View structure for view view_anggaran_realisasi_rincian */

/*!50001 DROP TABLE IF EXISTS `view_anggaran_realisasi_rincian` */;
/*!50001 DROP VIEW IF EXISTS `view_anggaran_realisasi_rincian` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_anggaran_realisasi_rincian` AS select `anggaran`.`id_anggaran` AS `id_anggaran`,`anggaran`.`id_bidang` AS `id_bidang`,`anggaran`.`id_rekening_program` AS `id_rekening_program`,`anggaran`.`id_rekening_kegiatan` AS `id_rekening_kegiatan`,`anggaran`.`id_rekening_kegiatan_sub` AS `id_rekening_kegiatan_sub`,`anggaran`.`id_rekening_belanja` AS `id_rekening_belanja`,`anggaran`.`id_rekening_belanja_sub` AS `id_rekening_belanja_sub`,`anggaran`.`id_rekening_belanja_sub_rincian` AS `id_rekening_belanja_sub_rincian`,`anggaran`.`spesifikasi` AS `spesifikasi`,`anggaran`.`tahun` AS `tahun`,`anggaran`.`nominal_anggaran` AS `nominal_anggaran`,`realisasi`.`id_realisasi` AS `id_realisasi`,`realisasi`.`bulan_1` AS `bulan_1`,ifnull(`rr1`.`nominal_realisasi`,0) AS `nominal_bulan_1`,`rr1`.`rincian` AS `rincian_bulan_1`,`realisasi`.`bulan_2` AS `bulan_2`,ifnull(`rr2`.`nominal_realisasi`,0) AS `nominal_bulan_2`,`rr2`.`rincian` AS `rincian_bulan_2`,`realisasi`.`bulan_3` AS `bulan_3`,ifnull(`rr3`.`nominal_realisasi`,0) AS `nominal_bulan_3`,`rr3`.`rincian` AS `rincian_bulan_3`,`realisasi`.`bulan_4` AS `bulan_4`,ifnull(`rr4`.`nominal_realisasi`,0) AS `nominal_bulan_4`,`rr4`.`rincian` AS `rincian_bulan_4`,`realisasi`.`bulan_5` AS `bulan_5`,ifnull(`rr5`.`nominal_realisasi`,0) AS `nominal_bulan_5`,`rr5`.`rincian` AS `rincian_bulan_5`,`realisasi`.`bulan_6` AS `bulan_6`,ifnull(`rr6`.`nominal_realisasi`,0) AS `nominal_bulan_6`,`rr6`.`rincian` AS `rincian_bulan_6`,`realisasi`.`bulan_7` AS `bulan_7`,ifnull(`rr7`.`nominal_realisasi`,0) AS `nominal_bulan_7`,`rr7`.`rincian` AS `rincian_bulan_7`,`realisasi`.`bulan_8` AS `bulan_8`,ifnull(`rr8`.`nominal_realisasi`,0) AS `nominal_bulan_8`,`rr8`.`rincian` AS `rincian_bulan_8`,`realisasi`.`bulan_9` AS `bulan_9`,ifnull(`rr9`.`nominal_realisasi`,0) AS `nominal_bulan_9`,`rr9`.`rincian` AS `rincian_bulan_9`,`realisasi`.`bulan_10` AS `bulan_10`,ifnull(`rr10`.`nominal_realisasi`,0) AS `nominal_bulan_10`,`rr10`.`rincian` AS `rincian_bulan_10`,`realisasi`.`bulan_11` AS `bulan_11`,ifnull(`rr11`.`nominal_realisasi`,0) AS `nominal_bulan_11`,`rr11`.`rincian` AS `rincian_bulan_11`,`realisasi`.`bulan_12` AS `bulan_12`,ifnull(`rr12`.`nominal_realisasi`,0) AS `nominal_bulan_12`,`rr12`.`rincian` AS `rincian_bulan_12`,sum(ifnull(`rr1`.`nominal_realisasi`,0) + ifnull(`rr2`.`nominal_realisasi`,0) + ifnull(`rr3`.`nominal_realisasi`,0) + ifnull(`rr4`.`nominal_realisasi`,0) + ifnull(`rr5`.`nominal_realisasi`,0) + ifnull(`rr6`.`nominal_realisasi`,0) + ifnull(`rr7`.`nominal_realisasi`,0) + ifnull(`rr8`.`nominal_realisasi`,0) + ifnull(`rr9`.`nominal_realisasi`,0) + ifnull(`rr10`.`nominal_realisasi`,0) + ifnull(`rr11`.`nominal_realisasi`,0) + ifnull(`rr12`.`nominal_realisasi`,0)) AS `total_realisasi`,sum(`anggaran`.`nominal_anggaran` - (ifnull(`rr1`.`nominal_realisasi`,0) + ifnull(`rr2`.`nominal_realisasi`,0) + ifnull(`rr3`.`nominal_realisasi`,0) + ifnull(`rr4`.`nominal_realisasi`,0) + ifnull(`rr5`.`nominal_realisasi`,0) + ifnull(`rr6`.`nominal_realisasi`,0) + ifnull(`rr7`.`nominal_realisasi`,0) + ifnull(`rr8`.`nominal_realisasi`,0) + ifnull(`rr9`.`nominal_realisasi`,0) + ifnull(`rr10`.`nominal_realisasi`,0) + ifnull(`rr11`.`nominal_realisasi`,0) + ifnull(`rr12`.`nominal_realisasi`,0))) AS `sisa_anggaran` from (((((((((((((`anggaran` left join `realisasi` on(`anggaran`.`id_anggaran` = `realisasi`.`id_anggaran`)) left join `realisasi_rincian` `rr1` on(`realisasi`.`bulan_1` = `rr1`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr2` on(`realisasi`.`bulan_2` = `rr2`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr3` on(`realisasi`.`bulan_3` = `rr3`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr4` on(`realisasi`.`bulan_4` = `rr4`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr5` on(`realisasi`.`bulan_5` = `rr5`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr6` on(`realisasi`.`bulan_6` = `rr6`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr7` on(`realisasi`.`bulan_7` = `rr7`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr8` on(`realisasi`.`bulan_8` = `rr8`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr9` on(`realisasi`.`bulan_9` = `rr9`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr10` on(`realisasi`.`bulan_10` = `rr10`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr11` on(`realisasi`.`bulan_11` = `rr11`.`id_realisasi_rincian`)) left join `realisasi_rincian` `rr12` on(`realisasi`.`bulan_12` = `rr12`.`id_realisasi_rincian`)) group by `realisasi`.`id_anggaran` */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
