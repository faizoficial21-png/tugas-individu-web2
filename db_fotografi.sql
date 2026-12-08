/*
SQLyog Community v13.1.7 (64 bit)
MySQL - 8.0.30 : Database - db_fotografi
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_fotografi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_fotografi`;

/*Table structure for table `tb_klien` */

DROP TABLE IF EXISTS `tb_klien`;

CREATE TABLE `tb_klien` (
  `kode_booking` varchar(20) NOT NULL,
  `nama_klien` varchar(100) NOT NULL,
  `paket_foto` varchar(50) NOT NULL,
  `tgl_sesi` date NOT NULL,
  `status_bayar` varchar(20) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  PRIMARY KEY (`kode_booking`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_klien` */

insert  into `tb_klien`(`kode_booking`,`nama_klien`,`paket_foto`,`tgl_sesi`,`status_bayar`,`lokasi`) values 
('BK-001','Raka Pratama','Graduation','2026-12-15','Lunas','Kampus UNPAM Viktor'),
('BK-002','Siti Aminah','Engagement','2026-12-20','DP','Sawangan, Depok');

/*Table structure for table `tb_user` */

DROP TABLE IF EXISTS `tb_user`;

CREATE TABLE `tb_user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_user` */

insert  into `tb_user`(`user_id`,`username`,`password`) values 
(1,'admin','admin123');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
