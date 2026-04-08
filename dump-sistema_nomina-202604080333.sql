/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.7.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: sistema_nomina
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `empleados`
--

DROP TABLE IF EXISTS `empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `empleados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `departamento` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleados`
--

LOCK TABLES `empleados` WRITE;
/*!40000 ALTER TABLE `empleados` DISABLE KEYS */;
INSERT INTO `empleados` VALUES
(1,'Ana','García','2021-03-15','Recursos Humanos'),
(2,'Carlos','López','2019-11-01','Desarrollo'),
(3,'María','Fernández','2022-06-20','Marketing'),
(4,'Juan','Pérez','2018-01-10','Finanzas'),
(5,'Lucía','Martínez','2023-02-05','Desarrollo'),
(6,'Jorge','Díaz','2020-09-12','Soporte'),
(7,'Elena','Sánchez','2021-12-01','Ventas'),
(8,'Miguel','Romero','2017-05-18','Dirección'),
(9,'Sofía','Ruiz','2022-10-30','Marketing'),
(10,'David','Torres','2024-01-15','Soporte'),
(11,'Jimena','Salazar','2026-04-08','Recursos Humanos'),
(12,'Ana','García','2021-03-15','Recursos Humanos'),
(13,'Carlos','López','2019-11-01','Desarrollo'),
(14,'María','Fernández','2022-06-20','Marketing'),
(15,'Juan','Pérez','2018-01-10','Finanzas'),
(16,'Lucía','Martínez','2023-02-05','Desarrollo'),
(17,'Jorge','Díaz','2020-09-12','Soporte'),
(18,'Elena','Sánchez','2021-12-01','Ventas'),
(19,'Miguel','Romero','2017-05-18','Dirección'),
(20,'Sofía','Ruiz','2022-10-30','Marketing'),
(21,'David','Torres','2024-01-15','Soporte');
/*!40000 ALTER TABLE `empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salarios`
--

DROP TABLE IF EXISTS `salarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `salarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `anio` int(11) NOT NULL,
  `mes` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `salario_reportado` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_empleado` (`id_empleado`),
  CONSTRAINT `salarios_ibfk_1` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salarios`
--

LOCK TABLES `salarios` WRITE;
/*!40000 ALTER TABLE `salarios` DISABLE KEYS */;
INSERT INTO `salarios` VALUES
(1,2023,1,1,1500.00),
(2,2023,2,1,1500.00),
(3,2023,3,1,1500.00),
(4,2023,4,1,1500.00),
(5,2023,5,1,1500.00),
(6,2023,6,1,1550.00),
(7,2023,7,1,1550.00),
(8,2023,8,1,1550.00),
(9,2023,9,1,1550.00),
(10,2023,10,1,1550.00),
(11,2023,11,1,1550.00),
(12,2023,12,1,1550.00),
(13,2023,11,2,2200.00),
(14,2023,12,2,2200.00),
(15,2023,10,3,1800.00),
(16,2023,11,3,1800.00),
(17,2023,12,3,1800.00),
(18,2023,1,1,1500.00),
(19,2023,2,1,1500.00),
(20,2023,3,1,1500.00),
(21,2023,4,1,1500.00),
(22,2023,5,1,1500.00),
(23,2023,6,1,1550.00),
(24,2023,7,1,1550.00),
(25,2023,8,1,1550.00),
(26,2023,9,1,1550.00),
(27,2023,10,1,1550.00),
(28,2023,11,1,1550.00),
(29,2023,12,1,1550.00),
(30,2023,11,2,2200.00),
(31,2023,12,2,2200.00),
(32,2023,10,3,1800.00),
(33,2023,11,3,1800.00),
(34,2023,12,3,1800.00);
/*!40000 ALTER TABLE `salarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sistema_nomina'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-04-08  3:33:27
