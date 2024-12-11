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
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_anggaran`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `anggaran` */

insert  into `anggaran`(`id_anggaran`,`id_bidang`,`id_rekening_program`,`id_rekening_kegiatan`,`id_rekening_kegiatan_sub`,`id_rekening_belanja`,`id_rekening_belanja_sub`,`id_rekening_belanja_sub_rincian`,`spesifikasi`,`nominal_anggaran`,`tahun`,`datetime`) values 
(1,1,1,1,1,1,1,1,'TG-340, Isi 12 Pcs','142200',2024,NULL),
(2,1,1,1,1,1,1,2,'No. 155','27300',2024,NULL),
(3,1,1,1,1,1,1,2,'No. 200','46200',2024,NULL),
(4,1,1,1,1,1,1,2,'No. 260','70800',2024,NULL),
(5,1,1,1,1,2,2,3,'Ukuran F4, 70 Gr','1359600',2024,NULL),
(6,1,1,1,1,3,3,4,'Makan','3430000',2024,NULL),
(7,1,1,1,2,1,1,1,'TG-340, Isi 12 Pcs','142200',2024,NULL),
(8,1,1,1,2,1,1,2,'No. 155','36400',2024,NULL),
(9,1,1,1,2,1,1,2,'No. 200','61600',2024,NULL),
(10,1,1,1,2,1,1,5,'HD 10CL','22600',2024,NULL),
(11,1,1,1,2,2,2,3,'Ukuran F4, 70 Gr','1359600',2024,NULL),
(12,1,1,1,2,4,4,6,'140 ml','730800',2024,NULL),
(13,1,1,2,3,5,5,7,'','2147483647',2024,NULL),
(14,1,1,2,3,6,6,8,'','444528000',2024,NULL),
(15,1,1,2,4,7,7,9,'Nilai Pagu Dana di atas Rp1M ...','8040000',2024,NULL),
(16,5,2,3,5,8,8,11,'Gebal','171099400',2024,NULL),
(17,5,2,3,5,8,8,12,'Pasang','135480000',2024,NULL),
(18,5,2,3,5,8,8,13,'Semen Portland Gresik 40 kg','138000000',2024,NULL),
(19,5,2,3,5,1,1,1,'TG-340, Isi 12 Pcs','237000',2024,NULL),
(20,5,2,3,5,1,1,2,'Ukuran 111','50000',2024,NULL),
(21,5,2,3,5,1,1,14,'-','138000',2024,NULL),
(22,5,2,3,5,2,9,15,'Bahan Korea Matte 440gsm','2556100',2024,NULL),
(23,5,2,3,6,9,10,16,'','703055000',2024,NULL),
(24,5,2,3,6,9,10,17,'','34000000',2024,NULL),
(25,5,2,3,6,9,10,18,'','48000000',2024,NULL),
(26,5,2,3,6,9,10,19,'','41000000',2024,NULL),
(27,5,2,3,6,9,11,16,'','200000000',2024,NULL),
(28,5,2,3,6,9,11,17,'','20000000',2024,NULL),
(29,5,2,3,6,9,11,18,'','14000000',2024,NULL),
(30,5,2,3,6,9,11,19,'','11000000',2024,NULL),
(31,5,2,3,6,9,12,16,'','340075000',2024,NULL),
(32,5,2,3,6,9,12,17,'','20000000',2024,NULL),
(33,5,2,3,6,9,12,18,'','28000000',2024,NULL),
(34,5,2,3,6,9,12,19,'','27000000',2024,NULL),
(35,3,3,4,7,10,13,20,'','30900000',2024,NULL),
(36,3,3,4,7,10,13,21,'','63500000',2024,NULL),
(37,3,3,4,7,11,14,22,'Sederhana (Kerusakan Maksimal 2%)','146952000',2024,NULL),
(38,3,3,4,8,12,15,16,'','1000000000',2024,NULL),
(39,3,3,4,8,12,15,17,'','100000000',2024,NULL),
(40,3,3,4,8,12,15,18,'','70000000',2024,NULL),
(41,3,3,4,8,12,15,19,'','70000000',2024,NULL),
(42,3,4,5,9,1,1,1,'TG340 Black, Gel Ink 1.0 mm','334500',2024,NULL),
(43,3,4,5,9,1,1,2,'No. 155','36400',2024,NULL),
(44,3,4,5,9,1,1,23,'No. 1, Isi 10 Pak','130000',2024,NULL),
(45,3,4,5,9,2,16,24,'Cotton Combad 24s, Sablon DTF','5600000',2024,NULL),
(46,3,4,5,9,13,17,16,'','2147483647',2024,NULL),
(47,3,4,5,9,13,17,17,'','100000000',2024,NULL),
(48,3,4,5,9,13,17,18,'','334999980',2024,NULL),
(49,3,4,5,9,13,17,19,'','150000020',2024,NULL),
(50,3,4,5,9,13,18,16,'','1656700000',2024,NULL),
(51,3,4,5,9,13,18,17,'','20000000',2024,NULL),
(52,3,4,5,9,13,18,18,'','100000000',2024,NULL),
(53,3,4,5,9,13,18,19,'','50000000',2024,NULL),
(54,3,4,5,9,13,19,16,'','2147483647',2024,NULL),
(55,3,4,5,9,13,19,17,'','100000000',2024,NULL),
(56,3,4,5,9,13,19,18,'','100000000',2024,NULL),
(57,3,4,5,9,13,19,19,'','50000000',2024,NULL);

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

/*Table structure for table `log` */

DROP TABLE IF EXISTS `log`;

CREATE TABLE `log` (
  `id_log` int(10) NOT NULL AUTO_INCREMENT,
  `detail` text DEFAULT NULL,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `log` */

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi` */

/*Table structure for table `realisasi_rincian` */

DROP TABLE IF EXISTS `realisasi_rincian`;

CREATE TABLE `realisasi_rincian` (
  `id_realisasi_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `rincian` text DEFAULT NULL,
  `nominal_realisasi` char(21) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi_rincian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi_rincian` */

/*Table structure for table `rekening_belanja` */

DROP TABLE IF EXISTS `rekening_belanja`;

CREATE TABLE `rekening_belanja` (
  `id_rekening_belanja` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja` */

insert  into `rekening_belanja`(`id_rekening_belanja`,`kode_rekening`,`nama_rekening`) values 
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
(13,'5.2.04.02.07.0006','Belanja Modal Bangunan Air Kotor Lainnya');

/*Table structure for table `rekening_belanja_sub` */

DROP TABLE IF EXISTS `rekening_belanja_sub`;

CREATE TABLE `rekening_belanja_sub` (
  `id_rekening_belanja_sub` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub` */

insert  into `rekening_belanja_sub`(`id_rekening_belanja_sub`,`nama_rekening`) values 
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
(19,'Pembangunan IPAL Pondok Lirboyo ( Sisi Barat Pondok Induk ) Sumber Dana : Dana Transfer Umum-Dana Alokasi Umum');

/*Table structure for table `rekening_belanja_sub_rincian` */

DROP TABLE IF EXISTS `rekening_belanja_sub_rincian`;

CREATE TABLE `rekening_belanja_sub_rincian` (
  `id_rekening_belanja_sub_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub_rincian`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub_rincian` */

insert  into `rekening_belanja_sub_rincian`(`id_rekening_belanja_sub_rincian`,`nama_rekening`) values 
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
(24,'Kaos Lapangan');

/*Table structure for table `rekening_kegiatan` */

DROP TABLE IF EXISTS `rekening_kegiatan`;

CREATE TABLE `rekening_kegiatan` (
  `id_rekening_kegiatan` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan` */

insert  into `rekening_kegiatan`(`id_rekening_kegiatan`,`kode_rekening`,`nama_rekening`) values 
(1,'1.03.01.2.01','Perencanaan, Penganggaran, dan Evaluasi Kinerja Perangkat Daerah'),
(2,'1.03.01.2.02','Administrasi Keuangan Perangkat Daerah'),
(3,'1.03.02.2.01','Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota'),
(4,'1.03.03.2.01','Pengelolaan dan Pengembangan Sistem Penyediaan Air Minum (SPAM) di Daerah Kabupaten/Kota'),
(5,'1.03.05.2.01','Pengelolaan dan Pengembangan Sistem Air Limbah Domestik dalam Daerah Kabupaten/Kota');

/*Table structure for table `rekening_kegiatan_sub` */

DROP TABLE IF EXISTS `rekening_kegiatan_sub`;

CREATE TABLE `rekening_kegiatan_sub` (
  `id_rekening_kegiatan_sub` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan_sub`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan_sub` */

insert  into `rekening_kegiatan_sub`(`id_rekening_kegiatan_sub`,`kode_rekening`,`nama_rekening`) values 
(1,'1.03.01.2.01.0001','Penyusunan Dokumen Perencanaan Perangkat Daerah'),
(2,'1.03.01.2.01.0006','Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD'),
(3,'1.03.01.2.02.0001','Penyediaan Gaji dan Tunjangan ASN'),
(4,'1.03.01.2.02.0003','Pelaksanaan Penatausahaan dan Pengujian/Verifikasi Keuangan SKPD'),
(5,'1.03.02.2.01.0073','Operasi dan Pemeliharaan Sungai'),
(6,'1.03.02.2.01.0115','Pembangunan Tanggul Sungai'),
(7,'1.03.03.2.01.0029','Operasi dan Pemeliharaan Sistem Penyediaan Air Minum (SPAM)'),
(8,'1.03.03.2.01.0032','Perluasan Sistem Penyediaan Air Minum (SPAM) Jaringan Perpipaan'),
(9,'1.03.05.2.01.0031','Pembangunan Sistem Pengelolaan Air Limbah Domestik (SPALD) Terpusat Skala Kawasan Tertentu');

/*Table structure for table `rekening_program` */

DROP TABLE IF EXISTS `rekening_program`;

CREATE TABLE `rekening_program` (
  `id_rekening_program` int(10) NOT NULL AUTO_INCREMENT,
  `kode_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_program`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_program` */

insert  into `rekening_program`(`id_rekening_program`,`kode_rekening`,`nama_rekening`) values 
(1,'1.03.01','PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA'),
(2,'1.03.02','PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)'),
(3,'1.03.03','PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM PENYEDIAAN AIR MINUM'),
(4,'1.03.05','PROGRAM PENGELOLAAN DAN PENGEMBANGAN SISTEM AIR LIMBAH');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
