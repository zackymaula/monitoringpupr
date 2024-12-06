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
  `nominal_anggaran` int(20) DEFAULT NULL,
  `tahun` int(5) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_anggaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `anggaran` */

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
  `nominal_realisasi` int(20) DEFAULT NULL,
  `datetime` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi_rincian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `realisasi_rincian` */

/*Table structure for table `rekening_belanja` */

DROP TABLE IF EXISTS `rekening_belanja`;

CREATE TABLE `rekening_belanja` (
  `id_rekening_belanja` int(10) NOT NULL AUTO_INCREMENT,
  `nomor_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja` */

/*Table structure for table `rekening_belanja_sub` */

DROP TABLE IF EXISTS `rekening_belanja_sub`;

CREATE TABLE `rekening_belanja_sub` (
  `id_rekening_belanja_sub` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening` text NOT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub` */

/*Table structure for table `rekening_belanja_sub_rincian` */

DROP TABLE IF EXISTS `rekening_belanja_sub_rincian`;

CREATE TABLE `rekening_belanja_sub_rincian` (
  `id_rekening_belanja_sub_rincian` int(10) NOT NULL AUTO_INCREMENT,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_belanja_sub_rincian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_belanja_sub_rincian` */

/*Table structure for table `rekening_kegiatan` */

DROP TABLE IF EXISTS `rekening_kegiatan`;

CREATE TABLE `rekening_kegiatan` (
  `id_rekening_kegiatan` int(10) NOT NULL AUTO_INCREMENT,
  `nomor_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan` */

/*Table structure for table `rekening_kegiatan_sub` */

DROP TABLE IF EXISTS `rekening_kegiatan_sub`;

CREATE TABLE `rekening_kegiatan_sub` (
  `id_rekening_kegiatan_sub` int(10) NOT NULL AUTO_INCREMENT,
  `nomor_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_kegiatan_sub`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_kegiatan_sub` */

/*Table structure for table `rekening_program` */

DROP TABLE IF EXISTS `rekening_program`;

CREATE TABLE `rekening_program` (
  `id_rekening_program` int(10) NOT NULL AUTO_INCREMENT,
  `nomor_rekening` char(50) NOT NULL,
  `nama_rekening` text DEFAULT NULL,
  PRIMARY KEY (`id_rekening_program`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `rekening_program` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
