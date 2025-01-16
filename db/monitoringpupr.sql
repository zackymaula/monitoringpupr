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
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `anggaran` */

insert  into `anggaran`(`id_anggaran`,`id_pengguna`,`id_bidang`,`id_rekening_program`,`id_rekening_kegiatan`,`id_rekening_kegiatan_sub`,`id_rekening_belanja`,`id_rekening_belanja_sub`,`id_rekening_belanja_sub_rincian`,`spesifikasi`,`nominal_anggaran`,`tahun`,`kontrak`,`datetime`) values 
(5,3,1,1,1,1,2,2,3,'Ukuran F4, 70 Gr','1359600',2024,NULL,NULL),
(6,3,1,1,1,1,3,3,4,'Makan','3430000',2024,NULL,NULL),
(7,3,1,1,1,2,1,1,1,'TG-340, Isi 12 Pcs','142200',2024,NULL,NULL),
(8,3,1,1,1,2,1,1,2,'No. 155','36400',2024,NULL,NULL),
(9,3,1,1,1,2,1,1,2,'No. 200','61600',2024,NULL,NULL),
(10,3,1,1,1,2,1,1,5,'HD 10CL','22600',2024,NULL,NULL),
(11,3,1,1,1,2,2,2,3,'Ukuran F4, 70 Gr','1359600',2024,NULL,NULL),
(12,3,1,1,1,2,4,4,6,'140 ml','730800',2024,NULL,NULL),
(13,3,1,1,2,3,5,5,7,'','3960300100',2024,NULL,NULL),
(14,3,1,1,2,3,6,6,8,'','444528000',2024,NULL,NULL),
(15,4,1,1,2,4,7,7,9,'Nilai Pagu Dana di atas Rp1M ...','8040000',2024,NULL,NULL),
(16,4,5,2,3,5,8,8,11,'Gebal','171099400',2024,NULL,NULL),
(17,4,5,2,3,5,8,8,12,'Pasang','135480000',2024,NULL,NULL),
(18,4,5,2,3,5,8,8,13,'Semen Portland Gresik 40 kg','138000000',2024,NULL,NULL),
(19,4,5,2,3,5,1,1,1,'TG-340, Isi 12 Pcs','237000',2024,NULL,NULL),
(20,4,5,2,3,5,1,1,2,'Ukuran 111','50000',2024,NULL,NULL),
(21,4,5,2,3,5,1,1,14,'-','138000',2024,NULL,NULL),
(22,4,5,2,3,5,2,9,15,'Bahan Korea Matte 440gsm','2556100',2024,NULL,NULL),
(23,4,5,2,3,6,9,10,16,'','703055000',2024,NULL,NULL),
(24,4,5,2,3,6,9,10,17,'','34000000',2024,NULL,NULL),
(25,4,5,2,3,6,9,10,18,'','48000000',2024,NULL,NULL),
(26,4,5,2,3,6,9,10,19,'','41000000',2024,NULL,NULL),
(27,4,5,2,3,6,9,11,16,'','200000000',2024,NULL,NULL),
(28,4,5,2,3,6,9,11,17,'','20000000',2024,NULL,NULL),
(29,4,5,2,3,6,9,11,18,'','14000000',2024,NULL,NULL),
(30,4,5,2,3,6,9,11,19,'','11000000',2024,NULL,NULL),
(31,4,5,2,3,6,9,12,16,'','340075000',2024,NULL,NULL),
(32,4,5,2,3,6,9,12,17,'','20000000',2024,NULL,NULL),
(33,4,5,2,3,6,9,12,18,'','28000000',2024,NULL,NULL),
(34,4,5,2,3,6,9,12,19,'','27000000',2024,NULL,NULL),
(35,5,3,3,4,7,10,13,20,'','30900000',2024,NULL,NULL),
(36,5,3,3,4,7,10,13,21,'','63500000',2024,NULL,NULL),
(37,5,3,3,4,7,11,14,22,'Sederhana (Kerusakan Maksimal 2%)','146952000',2024,NULL,NULL),
(38,5,3,3,4,8,12,15,16,'','1000000000',2024,NULL,NULL),
(39,5,3,3,4,8,12,15,17,'','100000000',2024,NULL,NULL),
(40,5,3,3,4,8,12,15,18,'','70000000',2024,NULL,NULL),
(41,5,3,3,4,8,12,15,19,'','70000000',2024,NULL,NULL),
(42,6,3,4,5,9,1,1,1,'TG340 Black, Gel Ink 1.0 mm','334500',2024,NULL,NULL),
(43,6,3,4,5,9,1,1,2,'No. 155','36400',2024,NULL,NULL),
(44,6,3,4,5,9,1,1,23,'No. 1, Isi 10 Pak','130000',2024,NULL,NULL),
(45,6,3,4,5,9,2,16,24,'Cotton Combad 24s, Sablon DTF','5600000',2024,NULL,NULL),
(46,6,3,4,5,9,13,17,16,'','7626000000',2024,NULL,NULL),
(47,6,3,4,5,9,13,17,17,'','100000000',2024,NULL,NULL),
(48,6,3,4,5,9,13,17,18,'','334999980',2024,NULL,NULL),
(49,6,3,4,5,9,13,17,19,'','150000020',2024,NULL,NULL),
(50,6,3,4,5,9,13,18,16,'','1656700000',2024,NULL,NULL),
(51,6,3,4,5,9,13,18,17,'','20000000',2024,NULL,NULL),
(52,6,3,4,5,9,13,18,18,'','100000000',2024,NULL,NULL),
(53,6,3,4,5,9,13,18,19,'','50000000',2024,NULL,NULL),
(54,6,3,4,5,9,13,19,16,'','2816400000',2024,NULL,NULL),
(55,6,3,4,5,9,13,19,17,'','100000000',2024,NULL,NULL),
(56,6,3,4,5,9,13,19,18,'','100000000',2024,NULL,NULL),
(57,6,3,4,5,9,13,19,19,'','50000000',2024,NULL,NULL),
(90,6,2,1,1,1,1,2,3,'hvs','123456',2024,NULL,NULL),
(91,6,2,1,1,1,1,2,5,'Hitam','12345',2024,NULL,NULL),
(93,6,1,1,1,1,1,1,1,'Hitam','100000',2023,NULL,NULL),
(94,6,1,1,1,1,1,1,2,'Hitam','300000',2023,NULL,NULL),
(95,6,2,1,1,1,1,1,3,'-','100000',2024,NULL,NULL),
(96,7,2,3,3,3,3,3,2,'-','100000',2024,NULL,NULL),
(97,7,2,3,3,3,3,3,4,'-','200000',2024,NULL,NULL),
(98,7,2,3,3,3,3,3,5,'-','300000',2024,NULL,NULL),
(99,7,2,3,3,3,3,3,4,'-','400000',2023,NULL,NULL),
(100,7,2,3,3,3,3,3,3,'-','1000000',2023,NULL,NULL),
(101,7,2,3,3,3,1,10,9,'-','300000',2023,NULL,NULL),
(102,7,2,3,3,3,1,10,1,'-','300000',2023,NULL,NULL),
(103,7,2,3,3,3,1,10,5,'-','500000',2023,NULL,NULL),
(108,7,2,3,3,3,3,3,4,'-','1000000',2024,NULL,NULL),
(109,8,1,1,1,1,1,4,15,'-','1000000',2024,NULL,NULL),
(110,8,1,1,1,1,1,4,12,'-','500000',2024,NULL,NULL),
(113,8,1,1,1,1,1,1,1,'A','3000000',2024,NULL,NULL),
(114,8,1,1,1,1,1,1,2,'A','4000000',2024,NULL,NULL),
(115,8,1,1,1,1,1,1,3,'B','7000000',2024,NULL,NULL),
(119,8,4,1,1,1,1,2,1,'A','1000000',2024,NULL,NULL),
(120,8,4,1,1,1,1,2,2,'B','2000000',2024,NULL,NULL),
(121,8,4,1,1,1,1,2,3,'C','3000000',2024,NULL,NULL),
(123,3,1,1,1,1,6,9,1,'-','1000000',2024,0,NULL),
(124,3,1,1,1,1,6,8,1,'-','3000000',2024,1,NULL),
(126,3,1,1,1,1,6,9,1,'x','3000000',2024,1,NULL),
(128,3,1,1,1,1,6,1,1,'-','4000000',2024,1,NULL),
(129,3,1,1,1,1,6,1,8,'-','3000000',2024,1,NULL),
(130,3,1,1,1,1,5,1,16,'-','100000000',2024,1,NULL),
(131,3,1,1,1,1,5,1,17,'-','200000000',2024,1,NULL),
(132,3,1,1,1,1,5,1,18,'-','300000000',2024,1,NULL),
(133,3,1,1,1,1,5,1,19,'-','10000000',2024,0,NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kontrak` */

insert  into `kontrak`(`id_kontrak`,`id_anggaran`,`nilai_kontrak`,`spk_nomor`,`spk_tanggal`,`spmk_nomor`,`spmk_tanggal`,`spmk_tanggal_akhir`,`waktu_pengerjaan`,`cv_nama`,`cv_alamat`,`bast_nomor`) values 
(2,123,NULL,'123',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(3,124,'400000','123',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(5,126,NULL,'123',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(7,128,'3000000','123','26/01/2025','123','01/20/2025','01/29/2025',30,'CV A','Alamat','-'),
(8,129,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(9,130,'70000000','123','12/12/2012','123','12/12/2012','12/12/2012',30,'X','-',''),
(10,131,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(11,132,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(12,133,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi` */

insert  into `realisasi`(`id_realisasi`,`id_anggaran`,`bulan_1`,`bulan_2`,`bulan_3`,`bulan_4`,`bulan_5`,`bulan_6`,`bulan_7`,`bulan_8`,`bulan_9`,`bulan_10`,`bulan_11`,`bulan_12`) values 
(5,5,0,5,0,0,0,0,62,0,0,0,0,0),
(6,6,0,6,0,0,0,0,0,63,0,0,0,0),
(7,7,0,7,0,0,0,0,0,64,0,0,0,0),
(8,8,0,8,0,0,0,0,0,0,65,0,0,0),
(9,9,0,9,0,0,0,0,0,0,66,0,0,0),
(10,10,0,10,0,0,0,0,0,0,67,0,0,0),
(11,11,0,0,11,0,0,0,0,0,68,0,0,0),
(12,12,0,0,12,0,0,0,0,0,0,69,0,0),
(13,13,0,0,0,13,0,0,0,0,0,70,0,0),
(14,14,0,0,0,14,0,0,0,0,0,71,0,0),
(15,15,0,0,0,15,0,0,0,0,0,0,72,0),
(16,16,0,0,0,16,0,0,0,0,0,0,73,0),
(17,17,0,0,0,0,17,0,0,0,0,0,0,74),
(18,18,0,0,0,0,18,0,0,0,0,0,0,75),
(19,19,0,0,0,0,0,19,0,0,0,0,0,76),
(20,20,0,0,0,0,0,20,0,0,0,0,0,77),
(21,21,0,0,0,0,0,21,0,0,0,0,78,0),
(22,22,0,0,0,0,0,0,22,0,0,0,79,0),
(23,23,0,0,0,0,0,0,23,0,0,0,80,0),
(24,24,0,0,0,0,0,0,24,0,0,0,81,0),
(25,25,0,0,0,0,0,0,25,0,0,0,82,0),
(26,26,0,0,0,0,0,0,26,0,0,0,83,0),
(27,27,0,0,0,0,0,0,0,27,0,0,84,0),
(28,28,0,0,0,0,0,0,0,28,0,0,85,0),
(29,29,0,0,0,0,0,0,0,29,0,0,86,0),
(30,30,0,0,0,0,0,0,0,30,0,0,87,0),
(31,31,0,31,0,0,0,0,0,0,0,88,0,0),
(32,32,0,32,0,0,0,0,0,0,0,89,0,0),
(33,33,0,0,33,0,0,0,0,0,0,90,0,0),
(34,34,0,0,0,34,0,0,0,0,0,91,0,0),
(35,35,0,0,0,35,0,0,0,0,92,0,0,0),
(36,36,0,0,0,0,36,0,0,0,93,0,0,0),
(37,37,0,0,0,0,37,0,0,0,94,0,0,0),
(38,38,0,0,0,0,0,38,0,0,95,0,0,0),
(39,39,0,0,0,0,0,0,39,0,96,0,0,0),
(40,40,0,0,0,0,0,0,40,0,0,97,0,0),
(41,41,0,0,0,0,0,0,41,0,0,98,0,0),
(42,42,42,0,0,0,0,0,0,0,0,99,0,0),
(43,43,0,43,0,0,0,0,0,0,0,100,0,0),
(44,44,0,0,44,0,0,0,0,0,0,101,0,0),
(45,45,0,0,0,0,102,0,0,0,45,0,0,0),
(46,46,0,0,0,0,103,0,0,0,0,46,0,0),
(47,47,0,0,0,104,0,0,0,0,0,47,0,0),
(48,48,0,0,0,105,0,0,0,0,0,48,0,0),
(49,49,0,0,0,106,0,0,0,0,0,49,0,0),
(50,50,0,0,0,107,0,0,0,0,0,0,50,0),
(51,51,0,0,0,108,0,0,0,0,0,0,0,51),
(52,52,0,0,0,109,0,0,0,0,0,0,0,52),
(53,53,0,0,0,110,0,0,0,0,0,0,0,53),
(54,54,0,0,0,111,0,0,0,0,0,0,0,54),
(55,55,0,0,0,0,112,0,0,0,0,0,55,0),
(56,56,0,0,0,0,113,0,0,0,0,56,0,0),
(57,57,0,0,0,0,0,114,0,0,57,0,0,0),
(66,90,0,0,0,0,0,0,0,0,0,0,0,0),
(67,91,0,0,0,0,0,0,0,0,0,0,0,0),
(69,93,0,0,0,0,117,0,0,0,0,0,0,0),
(70,94,0,0,0,0,0,118,0,0,0,0,0,0),
(71,95,0,0,0,0,0,0,0,0,0,0,0,0),
(72,96,0,0,0,0,0,0,0,0,0,0,0,0),
(73,97,0,0,0,0,0,0,0,0,0,0,0,0),
(74,98,0,0,0,0,0,0,0,0,0,0,0,0),
(75,99,0,0,0,0,0,0,0,0,0,0,0,0),
(76,100,0,0,0,0,0,0,0,0,0,0,0,0),
(77,101,0,0,0,0,0,0,0,0,0,0,0,0),
(78,102,0,0,0,0,0,0,0,0,0,0,0,0),
(79,103,0,0,0,0,0,0,0,0,0,0,0,0),
(84,108,167,168,169,170,171,172,173,174,175,176,177,178),
(85,109,179,180,181,182,183,184,185,186,187,188,189,190),
(86,110,191,192,193,194,195,196,197,198,199,200,201,202),
(89,113,227,228,229,230,231,232,233,234,235,236,237,238),
(90,114,239,240,241,242,243,244,245,246,247,248,249,250),
(91,115,251,252,253,254,255,256,257,258,259,260,261,262),
(95,119,299,300,301,302,303,304,305,306,307,308,309,310),
(96,120,311,312,313,314,315,316,317,318,319,320,321,322),
(97,121,323,324,325,326,327,328,329,330,331,332,333,334),
(99,123,347,348,349,350,351,352,353,354,355,356,357,358),
(100,124,359,360,361,362,363,364,365,366,367,368,369,370),
(102,126,383,384,385,386,387,388,389,390,391,392,393,394),
(104,128,407,408,409,410,411,412,413,414,415,416,417,418),
(105,129,419,420,421,422,423,424,425,426,427,428,429,430),
(106,130,431,432,433,434,435,436,437,438,439,440,441,442),
(107,131,443,444,445,446,447,448,449,450,451,452,453,454),
(108,132,455,456,457,458,459,460,461,462,463,464,465,466),
(109,133,467,468,469,470,471,472,473,474,475,476,477,478);

/*Table structure for table `realisasi_rincian` */

DROP TABLE IF EXISTS `realisasi_rincian`;

CREATE TABLE `realisasi_rincian` (
  `id_realisasi_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `id_anggaran` int(10) DEFAULT NULL,
  `rincian` text DEFAULT NULL,
  `nominal_realisasi` char(21) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi_rincian`)
) ENGINE=InnoDB AUTO_INCREMENT=479 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi_rincian` */

insert  into `realisasi_rincian`(`id_realisasi_rincian`,`id_anggaran`,`rincian`,`nominal_realisasi`,`datetime`) values 
(1,NULL,NULL,'70000',NULL),
(2,NULL,NULL,'10000',NULL),
(3,NULL,NULL,'20000',NULL),
(4,NULL,NULL,'30000',NULL),
(5,NULL,NULL,'1000000',NULL),
(6,NULL,NULL,'2000000',NULL),
(7,NULL,NULL,'100000',NULL),
(8,NULL,NULL,'20000',NULL),
(9,NULL,NULL,'30000',NULL),
(10,NULL,NULL,'10000',NULL),
(11,NULL,NULL,'700000',NULL),
(12,NULL,NULL,'200000',NULL),
(13,NULL,NULL,'2000000000',NULL),
(14,NULL,NULL,'100000000',NULL),
(15,NULL,NULL,'1000000',NULL),
(16,NULL,NULL,'100000000',NULL),
(17,NULL,NULL,'80000000',NULL),
(18,NULL,NULL,'90000000',NULL),
(19,NULL,NULL,'100000',NULL),
(20,NULL,NULL,'10000',NULL),
(21,NULL,NULL,'50000',NULL),
(22,NULL,NULL,'1000000',NULL),
(23,NULL,NULL,'300000000',NULL),
(24,NULL,NULL,'15000000',NULL),
(25,NULL,NULL,'30000000',NULL),
(26,NULL,NULL,'20000000',NULL),
(27,NULL,NULL,'100000000',NULL),
(28,NULL,NULL,'10000000',NULL),
(29,NULL,NULL,'10000000',NULL),
(30,NULL,NULL,'9000000',NULL),
(31,NULL,NULL,'200000000',NULL),
(32,NULL,NULL,'10000000',NULL),
(33,NULL,NULL,'10000000',NULL),
(34,NULL,NULL,'20000000',NULL),
(35,NULL,NULL,'20000000',NULL),
(36,NULL,NULL,'30000000',NULL),
(37,NULL,NULL,'100000000',NULL),
(38,NULL,NULL,'700000000',NULL),
(39,NULL,NULL,'80000000',NULL),
(40,NULL,NULL,'10000000',NULL),
(41,NULL,NULL,'10000000',NULL),
(42,NULL,NULL,'100000',NULL),
(43,NULL,NULL,'10000',NULL),
(44,NULL,NULL,'50000',NULL),
(45,NULL,NULL,'2000000',NULL),
(46,NULL,NULL,'6000000000',NULL),
(47,NULL,NULL,'30000000',NULL),
(48,NULL,NULL,'200000000',NULL),
(49,NULL,NULL,'100000000',NULL),
(50,NULL,NULL,'1300000000',NULL),
(51,NULL,NULL,'12000000',NULL),
(52,NULL,NULL,'60000000',NULL),
(53,NULL,NULL,'30000000',NULL),
(54,NULL,NULL,'2000000000',NULL),
(55,NULL,NULL,'60000000',NULL),
(56,NULL,NULL,'80000000',NULL),
(57,NULL,NULL,'30000000',NULL),
(58,NULL,NULL,'60000',NULL),
(59,NULL,NULL,'5000',NULL),
(60,NULL,NULL,'10000',NULL),
(61,NULL,NULL,'20000',NULL),
(62,NULL,NULL,'200000',NULL),
(63,NULL,NULL,'1000000',NULL),
(64,NULL,NULL,'10000',NULL),
(65,NULL,NULL,'10000',NULL),
(66,NULL,NULL,'30000',NULL),
(67,NULL,NULL,'10000',NULL),
(68,NULL,NULL,'300000',NULL),
(69,NULL,NULL,'300000',NULL),
(70,NULL,NULL,'500000000',NULL),
(71,NULL,NULL,'200000000',NULL),
(72,NULL,NULL,'7000000',NULL),
(73,NULL,NULL,'30000000',NULL),
(74,NULL,NULL,'20000000',NULL),
(75,NULL,NULL,'20000000',NULL),
(76,NULL,NULL,'50000',NULL),
(77,NULL,NULL,'20000',NULL),
(78,NULL,NULL,'30000',NULL),
(79,NULL,NULL,'500000',NULL),
(80,NULL,NULL,'300000000',NULL),
(81,NULL,NULL,'5000000',NULL),
(82,NULL,NULL,'10000000',NULL),
(83,NULL,NULL,'20000000',NULL),
(84,NULL,NULL,'50000000',NULL),
(85,NULL,NULL,'5000000',NULL),
(86,NULL,NULL,'2000000',NULL),
(87,NULL,NULL,'1000000',NULL),
(88,NULL,NULL,'40000000',NULL),
(89,NULL,NULL,'5000000',NULL),
(90,NULL,NULL,'8000000',NULL),
(91,NULL,NULL,'1000000',NULL),
(92,NULL,NULL,'5000000',NULL),
(93,NULL,NULL,'10000000',NULL),
(94,NULL,NULL,'20000000',NULL),
(95,NULL,NULL,'200000000',NULL),
(96,NULL,NULL,'10000000',NULL),
(97,NULL,NULL,'50000000',NULL),
(98,NULL,NULL,'30000000',NULL),
(99,NULL,NULL,'200000',NULL),
(100,NULL,NULL,'20000',NULL),
(101,NULL,NULL,'50000',NULL),
(102,NULL,NULL,'3000000',NULL),
(103,NULL,NULL,'1000000000',NULL),
(104,NULL,NULL,'50000000',NULL),
(105,NULL,NULL,'50000000',NULL),
(106,NULL,NULL,'30000000',NULL),
(107,NULL,NULL,'300000000',NULL),
(108,NULL,NULL,'5000000',NULL),
(109,NULL,NULL,'30000000',NULL),
(110,NULL,NULL,'10000000',NULL),
(111,NULL,NULL,'500000000',NULL),
(112,NULL,NULL,'30000000',NULL),
(113,NULL,NULL,'10000000',NULL),
(114,NULL,NULL,'10000000',NULL),
(115,NULL,NULL,'200000',NULL),
(116,NULL,NULL,'300000',NULL),
(117,NULL,NULL,'50000',NULL),
(118,NULL,NULL,'30000',NULL),
(119,NULL,NULL,'5000',NULL),
(120,NULL,NULL,'50000',NULL),
(121,NULL,NULL,'0',NULL),
(122,NULL,NULL,'0',NULL),
(123,NULL,NULL,'5000',NULL),
(124,NULL,NULL,'0',NULL),
(125,NULL,NULL,'0',NULL),
(126,NULL,NULL,'0',NULL),
(127,NULL,NULL,'0',NULL),
(128,NULL,NULL,'0',NULL),
(129,NULL,NULL,'0',NULL),
(130,NULL,NULL,'0',NULL),
(167,108,NULL,'30000',NULL),
(168,108,NULL,'0',NULL),
(169,108,NULL,'0',NULL),
(170,108,NULL,'0',NULL),
(171,108,NULL,'170000',NULL),
(172,108,NULL,'0',NULL),
(173,108,NULL,'0',NULL),
(174,108,NULL,'0',NULL),
(175,108,NULL,'0',NULL),
(176,108,NULL,'0',NULL),
(177,108,NULL,'0',NULL),
(178,108,'Test4','5000',NULL),
(179,109,NULL,'0',NULL),
(180,109,NULL,'0',NULL),
(181,109,NULL,'0',NULL),
(182,109,NULL,'0',NULL),
(183,109,NULL,'0',NULL),
(184,109,NULL,'0',NULL),
(185,109,NULL,'0',NULL),
(186,109,NULL,'0',NULL),
(187,109,'Test3','1',NULL),
(188,109,NULL,'0',NULL),
(189,109,NULL,'0',NULL),
(190,109,NULL,'0',NULL),
(191,110,NULL,'100000',NULL),
(192,110,NULL,'0',NULL),
(193,110,NULL,'0',NULL),
(194,110,NULL,'0',NULL),
(195,110,NULL,'0',NULL),
(196,110,NULL,'0',NULL),
(197,110,NULL,'0',NULL),
(198,110,NULL,'0',NULL),
(199,110,'Test2','1',NULL),
(200,110,NULL,'0',NULL),
(201,110,NULL,'0',NULL),
(202,110,'Test1','1',NULL),
(227,113,NULL,'0',NULL),
(228,113,NULL,'0',NULL),
(229,113,NULL,'0',NULL),
(230,113,NULL,'0',NULL),
(231,113,NULL,'0',NULL),
(232,113,NULL,'0',NULL),
(233,113,NULL,'0',NULL),
(234,113,NULL,'0',NULL),
(235,113,NULL,'0',NULL),
(236,113,NULL,'0',NULL),
(237,113,NULL,'0',NULL),
(238,113,NULL,'0',NULL),
(239,114,NULL,'0',NULL),
(240,114,NULL,'0',NULL),
(241,114,NULL,'0',NULL),
(242,114,NULL,'0',NULL),
(243,114,NULL,'0',NULL),
(244,114,NULL,'0',NULL),
(245,114,NULL,'0',NULL),
(246,114,NULL,'0',NULL),
(247,114,NULL,'0',NULL),
(248,114,NULL,'0',NULL),
(249,114,NULL,'0',NULL),
(250,114,NULL,'0',NULL),
(251,115,NULL,'0',NULL),
(252,115,NULL,'0',NULL),
(253,115,NULL,'0',NULL),
(254,115,NULL,'0',NULL),
(255,115,NULL,'0',NULL),
(256,115,NULL,'0',NULL),
(257,115,NULL,'0',NULL),
(258,115,NULL,'0',NULL),
(259,115,NULL,'0',NULL),
(260,115,NULL,'0',NULL),
(261,115,NULL,'0',NULL),
(262,115,NULL,'0',NULL),
(299,119,NULL,'0',NULL),
(300,119,NULL,'0',NULL),
(301,119,NULL,'0',NULL),
(302,119,NULL,'0',NULL),
(303,119,NULL,'0',NULL),
(304,119,NULL,'0',NULL),
(305,119,NULL,'0',NULL),
(306,119,NULL,'0',NULL),
(307,119,NULL,'0',NULL),
(308,119,NULL,'0',NULL),
(309,119,NULL,'0',NULL),
(310,119,NULL,'0',NULL),
(311,120,NULL,'0',NULL),
(312,120,NULL,'0',NULL),
(313,120,NULL,'100000',NULL),
(314,120,NULL,'0',NULL),
(315,120,NULL,'0',NULL),
(316,120,NULL,'0',NULL),
(317,120,NULL,'0',NULL),
(318,120,NULL,'0',NULL),
(319,120,NULL,'0',NULL),
(320,120,NULL,'0',NULL),
(321,120,NULL,'0',NULL),
(322,120,NULL,'0',NULL),
(323,121,NULL,'1000000',NULL),
(324,121,NULL,'0',NULL),
(325,121,NULL,'0',NULL),
(326,121,NULL,'0',NULL),
(327,121,NULL,'0',NULL),
(328,121,NULL,'0',NULL),
(329,121,NULL,'0',NULL),
(330,121,NULL,'0',NULL),
(331,121,NULL,'0',NULL),
(332,121,NULL,'0',NULL),
(333,121,NULL,'0',NULL),
(334,121,NULL,'0',NULL),
(347,123,NULL,'0',NULL),
(348,123,NULL,'0',NULL),
(349,123,NULL,'0',NULL),
(350,123,NULL,'0',NULL),
(351,123,NULL,'0',NULL),
(352,123,NULL,'0',NULL),
(353,123,NULL,'0',NULL),
(354,123,NULL,'0',NULL),
(355,123,NULL,'0',NULL),
(356,123,NULL,'0',NULL),
(357,123,NULL,'0',NULL),
(358,123,NULL,'0',NULL),
(359,124,NULL,'0',NULL),
(360,124,NULL,'0',NULL),
(361,124,NULL,'0',NULL),
(362,124,NULL,'0',NULL),
(363,124,NULL,'0',NULL),
(364,124,NULL,'0',NULL),
(365,124,NULL,'0',NULL),
(366,124,NULL,'0',NULL),
(367,124,NULL,'0',NULL),
(368,124,NULL,'0',NULL),
(369,124,NULL,'0',NULL),
(370,124,NULL,'0',NULL),
(383,126,NULL,'1000000',NULL),
(384,126,NULL,'0',NULL),
(385,126,NULL,'0',NULL),
(386,126,NULL,'0',NULL),
(387,126,NULL,'0',NULL),
(388,126,NULL,'0',NULL),
(389,126,NULL,'0',NULL),
(390,126,NULL,'0',NULL),
(391,126,NULL,'0',NULL),
(392,126,NULL,'0',NULL),
(393,126,NULL,'0',NULL),
(394,126,NULL,'0',NULL),
(407,128,NULL,'30000',NULL),
(408,128,NULL,'0',NULL),
(409,128,NULL,'0',NULL),
(410,128,NULL,'0',NULL),
(411,128,NULL,'0',NULL),
(412,128,NULL,'0',NULL),
(413,128,NULL,'0',NULL),
(414,128,NULL,'0',NULL),
(415,128,NULL,'0',NULL),
(416,128,NULL,'0',NULL),
(417,128,NULL,'0',NULL),
(418,128,NULL,'0',NULL),
(419,129,NULL,'0',NULL),
(420,129,NULL,'0',NULL),
(421,129,NULL,'0',NULL),
(422,129,NULL,'0',NULL),
(423,129,NULL,'0',NULL),
(424,129,NULL,'0',NULL),
(425,129,NULL,'0',NULL),
(426,129,NULL,'0',NULL),
(427,129,NULL,'0',NULL),
(428,129,NULL,'0',NULL),
(429,129,NULL,'0',NULL),
(430,129,NULL,'0',NULL),
(431,130,NULL,'0',NULL),
(432,130,NULL,'0',NULL),
(433,130,NULL,'0',NULL),
(434,130,NULL,'0',NULL),
(435,130,NULL,'0',NULL),
(436,130,NULL,'0',NULL),
(437,130,NULL,'0',NULL),
(438,130,NULL,'0',NULL),
(439,130,NULL,'0',NULL),
(440,130,NULL,'0',NULL),
(441,130,NULL,'0',NULL),
(442,130,NULL,'0',NULL),
(443,131,NULL,'0',NULL),
(444,131,NULL,'0',NULL),
(445,131,NULL,'0',NULL),
(446,131,NULL,'0',NULL),
(447,131,NULL,'0',NULL),
(448,131,NULL,'0',NULL),
(449,131,NULL,'0',NULL),
(450,131,NULL,'0',NULL),
(451,131,NULL,'0',NULL),
(452,131,NULL,'0',NULL),
(453,131,NULL,'0',NULL),
(454,131,NULL,'0',NULL),
(455,132,NULL,'0',NULL),
(456,132,NULL,'0',NULL),
(457,132,NULL,'0',NULL),
(458,132,NULL,'0',NULL),
(459,132,NULL,'0',NULL),
(460,132,NULL,'0',NULL),
(461,132,NULL,'0',NULL),
(462,132,NULL,'0',NULL),
(463,132,NULL,'0',NULL),
(464,132,NULL,'0',NULL),
(465,132,NULL,'0',NULL),
(466,132,NULL,'0',NULL),
(467,133,NULL,'300000',NULL),
(468,133,NULL,'0',NULL),
(469,133,NULL,'0',NULL),
(470,133,NULL,'0',NULL),
(471,133,NULL,'0',NULL),
(472,133,NULL,'0',NULL),
(473,133,NULL,'0',NULL),
(474,133,NULL,'0',NULL),
(475,133,NULL,'0',NULL),
(476,133,NULL,'0',NULL),
(477,133,NULL,'0',NULL),
(478,133,NULL,'0',NULL);

/*Table structure for table `rekening_belanja` */

DROP TABLE IF EXISTS `rekening_belanja`;

CREATE TABLE `rekening_belanja` (
  `id_rekening_belanja` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_belanja` char(50) NOT NULL,
  `nama_rekening_belanja` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja` */

insert  into `rekening_belanja`(`id_rekening_belanja`,`kode_rekening_belanja`,`nama_rekening_belanja`) values 
(1,'5.1.02.01.01.0024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor'),
(2,'5.1.02.01.01.0026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak'),
(3,'5.1.02.01.01.0052','Belanja Makanan dan Minuman Rapat'),
(4,'5.1.02.01.01.0029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer'),
(5,'5.1.01.01.01.0001','Belanja Gaji Pokok PNS'),
(6,'5.1.01.01.01.0002','Belanja Gaji Pokok PPPK'),
(7,'5.1.02.02.01.0080','Belanja Honorarium Penanggungjawaban Pengelola Keuangan'),
(8,'5.1.02.01.01.0001','Belanja Bahan-Bahan Bangunan dan Konstruksi'),
(9,'5.2.04.02.04.0005','Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai'),
(10,'5.1.02.02.01.0016','Belanja Jasa Tenaga Penanganan Prasarana dan Sarana Umum'),
(11,'5.1.02.03.03.0001','Belanja Pemeliharaan Bangunan Gedung-Bangunan Gedung Tempat Kerja-Bangunan Gedung Kantor'),
(12,'5.2.04.02.06.0006','Belanja Modal Bangunan Air Bersih/Air Baku Lainnya'),
(13,'5.2.04.02.07.0006','Belanja Modal Bangunan Air Kotor Lainnya'),
(14,'5.1.02.01.01.0025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover'),
(15,'5.1.02.01.02.0012','Belanja Pipa-Pipa Plastik PVC (UPVC)');

/*Table structure for table `rekening_belanja_sub` */

DROP TABLE IF EXISTS `rekening_belanja_sub`;

CREATE TABLE `rekening_belanja_sub` (
  `id_rekening_belanja_sub` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening_belanja_sub` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub` */

insert  into `rekening_belanja_sub`(`id_rekening_belanja_sub`,`nama_rekening_belanja_sub`) values 
(1,'Belanja Alat tulis Kantor'),
(2,'Kertas dan Cover'),
(3,'Makan Minum Rapat'),
(4,'Belanja Bahan Komputer'),
(5,'Belanja Gaji Pokok PNS'),
(6,'Belanja Gaji Pokok PPPK'),
(7,'Honorarium Bendahara Penerimaan'),
(8,'Belanja Bahan Bangunan dan Konstruksi'),
(9,'Belanja Alat/Bahan Cetak'),
(10,'Pembangunan Parapet dan Dinding Penahan Kel. Tamanan'),
(11,'Pembangunan Plengsengan Bawang-Betet'),
(12,'Pembangunan Plengsengan Kali Kandang Kel. Ngletih'),
(13,'Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(14,'Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(15,'Perluasan Jaringan Distribusi dan Sambungan Rumah (SR) Kel. Pesantren'),
(16,'Operasi dan Pemeliharaan Sistem Penyediaan Air Minum'),
(17,'Pembangunan IPLT Kota Kediri Sumber Dana : Dana Transfer Umum-Dana Alokasi Umum'),
(18,'Pembangunan IPAL Pondok Lirboyo Sumber Dana : Dana Transfer Umum-Dana Alokasi Umum'),
(19,'Pembangunan IPAL Pondok Lirboyo ( Sisi Barat Pondok Induk ) Sumber Dana : Dana Transfer Umum-Dana Alokasi Umum'),
(21,'Belanja Pipa-Pipa Lainnya'),
(22,'Rehabilitasi Jembatan RT.04 RW.01 Jl. Ngampel Raya'),
(23,'Rehabilitasi Pilar Jembatan Brawijaya');

/*Table structure for table `rekening_belanja_sub_rincian` */

DROP TABLE IF EXISTS `rekening_belanja_sub_rincian`;

CREATE TABLE `rekening_belanja_sub_rincian` (
  `id_rekening_belanja_sub_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening_belanja_sub_rincian` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub_rincian`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub_rincian` */

insert  into `rekening_belanja_sub_rincian`(`id_rekening_belanja_sub_rincian`,`nama_rekening_belanja_sub_rincian`) values 
(1,'Ballpoint'),
(2,'Binder Clips'),
(3,'Kertas HVS'),
(4,'Biaya Konsumsi Rapat Biasa'),
(5,'Hechmachine/Stapler'),
(6,'Tinta Printer'),
(7,'Belanja Gaji Pokok PNS'),
(8,'Belanja Gaji Pokok PPPK'),
(9,'Honorarium Bendahara Penerimaan'),
(11,'Batu'),
(12,'Pasir'),
(13,'Semen'),
(14,'Ordner Plastik'),
(15,'Cetak Banner'),
(16,'Fisik'),
(17,'Perencanaan'),
(18,'Pengawasan'),
(19,'Biaya Umum'),
(20,'Pekerja'),
(21,'Tukang'),
(22,'Pemeliharaan Rutin Gedung Negara'),
(23,'Trigonal Clip'),
(24,'Kaos Lapangan'),
(25,'Pipa PVC'),
(26,'Jembatan'),
(27,'Jasa Konsultansi Perencanaan Konstruksi Lainnya (Non Bangunan Gedung Negara)'),
(28,'Jasa Konsultansi Pengawasan Konstruksi Lainnya (Non Bangunan Gedung Negara)'),
(29,'Biaya Pengelolaan Konstruksi Lainnya (Non Bangunan Gedung Negara)'),
(30,'Printer');

/*Table structure for table `rekening_kegiatan` */

DROP TABLE IF EXISTS `rekening_kegiatan`;

CREATE TABLE `rekening_kegiatan` (
  `id_rekening_kegiatan` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_kegiatan` char(50) NOT NULL,
  `nama_rekening_kegiatan` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan` */

insert  into `rekening_kegiatan`(`id_rekening_kegiatan`,`kode_rekening_kegiatan`,`nama_rekening_kegiatan`) values 
(1,'1.03.01.2.01','Perencanaan, Penganggaran, dan Evaluasi Kinerja Perangkat Daerah'),
(2,'1.03.01.2.02','Administrasi Keuangan Perangkat Daerah'),
(3,'1.03.02.2.01','Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota'),
(4,'1.03.03.2.01','Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum (SPAM) di Daerah Kabupaten/Kota'),
(5,'1.03.05.2.01','Pengelolaan dan Pengembangan Sistem Air Limbah Domestik dalam Daerah Kabupaten/Kota'),
(6,'1.03.10.2.01','Penyelenggaraan Jalan Kabupaten/Kota');

/*Table structure for table `rekening_kegiatan_sub` */

DROP TABLE IF EXISTS `rekening_kegiatan_sub`;

CREATE TABLE `rekening_kegiatan_sub` (
  `id_rekening_kegiatan_sub` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_kegiatan_sub` char(50) NOT NULL,
  `nama_rekening_kegiatan_sub` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan_sub` */

insert  into `rekening_kegiatan_sub`(`id_rekening_kegiatan_sub`,`kode_rekening_kegiatan_sub`,`nama_rekening_kegiatan_sub`) values 
(1,'1.03.01.2.01.0001','Penyusunan Dokumen Perencanaan Perangkat Daerah'),
(2,'1.03.01.2.01.0006','Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD'),
(3,'1.03.01.2.02.0001','Penyediaan Gaji dan Tunjangan ASN'),
(4,'1.03.01.2.02.0003','Pelaksanaan Penatausahaan dan Pengujian/Verifikasi Keuangan SKPD'),
(5,'1.03.02.2.01.0073','Operasi dan Pemeliharaan Sungai'),
(6,'1.03.02.2.01.0115','Pembangunan Tanggul Sungai'),
(7,'1.03.03.2.01.0029','Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(8,'1.03.03.2.01.0032','Perluasan Sistem Penyediaan Air Minum (SPAM) Jaringan Perpipaan'),
(9,'1.03.05.2.01.0031','Pembangunan Sistem Pengelolaan Air Limbah Domestik (SPALD) Terpusat Skala Kawasan Tertentu'),
(10,'1.03.10.2.01.0039','Rehabilitasi Jembatan');

/*Table structure for table `rekening_program` */

DROP TABLE IF EXISTS `rekening_program`;

CREATE TABLE `rekening_program` (
  `id_rekening_program` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening_program` char(50) NOT NULL,
  `nama_rekening_program` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_program`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_program` */

insert  into `rekening_program`(`id_rekening_program`,`kode_rekening_program`,`nama_rekening_program`) values 
(1,'1.03.01','PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA'),
(2,'1.03.02','PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)'),
(3,'1.03.03','PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM PENYEDIAAN AIR MINUM'),
(4,'1.03.05','PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM AIR LIMBAH'),
(5,'1.03.10','PROGRAM PENYELENGGARAAN JALAN');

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
