/*
SQLyog Community v12.4.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - visitor_logging
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`visitor_logging` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `visitor_logging`;

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`username`,`password_hash`,`full_name`,`created_at`) values 

(1,'reggie','$2y$10$Q35ynd1Rex7jKI3TP2RQu.p9yBQS3nmcHx07jNQM.90XCqc4S752.','reggie','2025-12-02 10:15:15');

/*Table structure for table `visitors` */

DROP TABLE IF EXISTS `visitors`;

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `visitor_name` varchar(150) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `school_office` varchar(150) DEFAULT NULL,
  `purpose` enum('INQUIRY','EXAM','VISIT','OTHERS') DEFAULT 'INQUIRY',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `visitors_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `visitors` */

insert  into `visitors`(`id`,`visitor_name`,`visit_date`,`visit_time`,`address`,`contact`,`school_office`,`purpose`,`created_by`,`created_at`) values 

(2,'carlo di magiba','2025-12-02','10:18:00','macalaya','09635834681','school','EXAM',1,'2025-12-02 10:25:45'),

(3,'boboy','2025-12-02','10:25:00','macalaya','09635834681','school','INQUIRY',1,'2025-12-02 10:26:32'),

(4,'Maria Santos','2025-01-10','09:15:00','Quezon City','09171234567','Registrar','INQUIRY',1,'2025-12-03 09:42:29'),

(5,'John Dela Cruz','2025-01-10','09:30:00','Manila','09981234567','Admission','INQUIRY',1,'2025-12-03 09:42:29'),

(6,'Anna Mendoza','2025-01-10','10:05:00','Pasig City','09221235555','Guidance Office','INQUIRY',1,'2025-12-03 09:42:29'),

(7,'Robert Castillo','2025-01-10','10:45:00','Caloocan','09184561234','Registrar','INQUIRY',1,'2025-12-03 09:42:29'),

(8,'Elena Rivera','2025-01-10','11:20:00','Makati','09356781234','Cashier','INQUIRY',1,'2025-12-03 09:42:29'),

(9,'Mark Villanueva','2025-01-10','13:10:00','Taguig','09457891234','IT Office','INQUIRY',1,'2025-12-03 09:42:29'),

(10,'Sarah Lopez','2025-01-10','13:40:00','Mandaluyong','09179876543','Admission','INQUIRY',1,'2025-12-03 09:42:29'),

(11,'Christian Ramos','2025-01-10','14:05:00','San Juan','09234567891','Registrar','INQUIRY',1,'2025-12-03 09:42:29'),

(12,'Jennifer Cruz','2025-01-10','14:50:00','Marikina','09561237890','Guidance Office','INQUIRY',1,'2025-12-03 09:42:29'),

(13,'Paulo Hernandez','2025-01-10','15:20:00','Malabon','09673451289','Cashier','INQUIRY',1,'2025-12-03 09:42:29'),

(66,'RAYMOND','2025-12-03','10:45:00','CALPI','09102937549','STUDEN','EXAM',1,'2025-12-03 10:45:22'),

(67,'RODAH','2025-12-03','10:45:00','MISALAY','09438472312','STUDEN','INQUIRY',1,'2025-12-03 10:45:54'),

(69,'JOSILITO','2025-12-03','11:01:00','SAN RAFAEL','098479837','IT','OTHERS',1,'2025-12-03 11:01:28');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
