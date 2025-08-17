-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: bdproyecto
-- ------------------------------------------------------
-- Server version	10.4.24-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cuenjuego`
--

DROP TABLE IF EXISTS `cuenjuego`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cuenjuego` (
  `nomcuenta` varchar(100) NOT NULL,
  `titjue` varchar(100) NOT NULL,
  PRIMARY KEY (`nomcuenta`,`titjue`),
  KEY `titjue` (`titjue`),
  CONSTRAINT `cuenjuego_ibfk_1` FOREIGN KEY (`nomcuenta`) REFERENCES `cuentas` (`nombre`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cuenjuego_ibfk_2` FOREIGN KEY (`titjue`) REFERENCES `juegos` (`titulo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuenjuego`
--

LOCK TABLES `cuenjuego` WRITE;
/*!40000 ALTER TABLE `cuenjuego` DISABLE KEYS */;
INSERT INTO `cuenjuego` VALUES ('cuenta_prueba','Cyberpunk 2077'),('cuenta_prueba','Minecraft'),('cuenta_prueba','The Witcher 3'),('Los Durums','The Witcher 3'),('Palominos','Among Us'),('Palominos','FIFA 23');
/*!40000 ALTER TABLE `cuenjuego` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuentas`
--

DROP TABLE IF EXISTS `cuentas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cuentas` (
  `nombre` varchar(100) NOT NULL,
  `saldo` int(100) NOT NULL,
  PRIMARY KEY (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuentas`
--

LOCK TABLES `cuentas` WRITE;
/*!40000 ALTER TABLE `cuentas` DISABLE KEYS */;
INSERT INTO `cuentas` VALUES ('cuenta_prueba',500),('Los Durums',300),('Palominos',25),('Victor y Carlos',50);
/*!40000 ALTER TABLE `cuentas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `juegos`
--

DROP TABLE IF EXISTS `juegos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `juegos` (
  `titulo` varchar(100) NOT NULL,
  `precio` int(100) NOT NULL,
  `descripcion` varchar(300) DEFAULT NULL,
  `nota` int(2) NOT NULL,
  `imagen` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`titulo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `juegos`
--

LOCK TABLES `juegos` WRITE;
/*!40000 ALTER TABLE `juegos` DISABLE KEYS */;
INSERT INTO `juegos` VALUES ('Among Us',5,'Juego multijugador de deducción social.',7,'Among Us.jpg'),('Balatro',3,'Juego roguelike de construcción de mazos de cartas.',7,'Balatro.jpg'),('Cyberpunk 2077',50,'RPG futurista en una ciudad distópica.',7,'Cyberpunk 2077.jpg'),('FIFA 23',60,'Juego de fútbol con equipos y ligas internacionales.',7,'FIFA 23.jpg'),('Minecraft',20,'Juego de construcción y aventura en mundo abierto.',7,'Minecraft.jpg'),('The Witcher 3',40,'RPG de fantasía y mundo abierto con una historia inmersiva.',7,'The Witcher 3.jpg');
/*!40000 ALTER TABLE `juegos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `usuario` varchar(100) NOT NULL,
  `contrasena` binary(40) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `nacimiento` date NOT NULL,
  PRIMARY KEY (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES ('admin','7110eda4d09e062aa5e4a390b0a572ac0d2c0220','admin@example.com','1995-04-20'),('alejandra_l','127dcd8e0713447dc1cf33a56294efaf339eba55','alejandra@example.com','2010-12-01'),('carlos','d1d981d40b234d989135393745982e3bb28959a7','carlos@example.com','1988-09-05'),('creador','7110eda4d09e062aa5e4a390b0a572ac0d2c0220','creador@example.com','1995-04-20'),('fernando','5849991b194aaf8a613afd816be0f6abf3880008','fernando@example.com','1993-06-10'),('usu','7110eda4d09e062aa5e4a390b0a572ac0d2c0220','usu@example.com','1995-04-20'),('victor','974808e79761335723748d15ac8253f8dcac1c4f','victor@example.com','1990-07-15');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usucuenta`
--

DROP TABLE IF EXISTS `usucuenta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usucuenta` (
  `usu` varchar(100) NOT NULL,
  `nomcuen` varchar(100) NOT NULL,
  `rol` text NOT NULL,
  PRIMARY KEY (`usu`,`nomcuen`),
  KEY `nomcuen` (`nomcuen`),
  CONSTRAINT `usucuenta_ibfk_1` FOREIGN KEY (`usu`) REFERENCES `usuarios` (`usuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `usucuenta_ibfk_2` FOREIGN KEY (`nomcuen`) REFERENCES `cuentas` (`nombre`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usucuenta`
--

LOCK TABLES `usucuenta` WRITE;
/*!40000 ALTER TABLE `usucuenta` DISABLE KEYS */;
INSERT INTO `usucuenta` VALUES ('admin','cuenta_prueba','admin'),('alejandra_l','Palominos','user'),('carlos','Los Durums','admin'),('carlos','Palominos','creador'),('carlos','Victor y Carlos','user'),('creador','cuenta_prueba','creador'),('fernando','Los Durums','creador'),('usu','cuenta_prueba','user'),('victor','Los Durums','user'),('victor','Palominos','admin'),('victor','Victor y Carlos','creador');
/*!40000 ALTER TABLE `usucuenta` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-12-17 19:21:21
