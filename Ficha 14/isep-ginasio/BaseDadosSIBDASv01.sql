-- --------------------------------------------------------
-- Anfitrião:                    127.0.0.1
-- Versão do servidor:           8.0.30 - MySQL Community Server - GPL
-- SO do servidor:               Win64
-- HeidiSQL Versão:              12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- A despejar estrutura da base de dados para isep-ginasio
CREATE DATABASE IF NOT EXISTS `isep-ginasio` /*!40100 DEFAULT CHARACTER SET latin1 */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `isep-ginasio`;

-- A despejar estrutura para tabela isep-ginasio.agents
CREATE TABLE IF NOT EXISTS `agents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varbinary(200) DEFAULT NULL,
  `passwrd` varchar(200) DEFAULT NULL,
  `profile` varchar(20) DEFAULT NULL,
  `purl` varchar(20) DEFAULT NULL,
  `code` varchar(6) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- A despejar dados para tabela isep-ginasio.agents: ~4 rows (aproximadamente)
TRUNCATE `agents`;
INSERT INTO `agents` VALUES
	(0, AES_ENCRYPT('admin@isep.pt', 'Vduu47qL51hLn6bkYkY6NlO1nivsmdfD'), '$2y$10$aia', 'admin', NULL, NULL, NULL, NOW(), NULL, NULL),
	(0, AES_ENCRYPT('agente1@isep.pt', 'Vduu47qL51hLn6bkYkY6NlO1nivsmdfD'), '$2y$10$O', 'agent', NULL, NULL, NULL, NOW(), NULL, NULL),
	(0, AES_ENCRYPT('agente2@isep.pt', 'Vduu47qL51hLn6bkYkY6NlO1nivsmdfD'), '$2y$10$B5', 'agent', NULL, NULL, NULL, NOW(), NULL, NULL),
	(0, AES_ENCRYPT('agente3@isep.pt', 'Vduu47qL51hLn6bkYkY6NlO1nivsmdfD'), '$2y$10$DUZu', 'agent', NULL, NULL, NULL, NOW(), NULL, NULL);

-- A despejar estrutura para tabela isep-ginasio.clientes
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `sexo` varchar(1) DEFAULT NULL,
  `data_nascimento` datetime DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `telefone` varchar(10) DEFAULT NULL,
  `morada` varchar(50) DEFAULT NULL,
  `cidade` varchar(50) DEFAULT NULL,
  `cliente_ativo` tinyint unsigned DEFAULT NULL,
  `sistema_saude` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

-- A despejar dados para tabela isep-ginasio.clientes: ~7 rows (aproximadamente)
INSERT INTO `clientes` (`id`, `nome`, `sexo`, `data_nascimento`, `email`, `telefone`, `morada`, `cidade`, `cliente_ativo`, `sistema_saude`) VALUES
	(1, 'Francisca Gabriela Fernandes Ferreira', 'f', '1953-01-19 00:00:00', 'francisca.422.gabriela@gmail.com', '924040453', 'Rua Gonçalves Gomes n.º600 1º Esq', 'Viana do Castelo', 0, 'SNS'),
	(2, 'Beatriz Alexandra Ribeira Cunhou', 'f', '1950-05-10 00:00:00', 'beatriz.426.alexandra@outlook.com', '977342153', 'Avenida Ferreira Neves n.º195 2º Esq', 'Porto', 1, 'ADSE'),
	(3, 'Filipe Leandro Lima Gonçalves', 'm', '2003-11-23 00:00:00', 'filipe.855.leandro@outlook.com', '982858385', 'Praça Antunes Miranda n.º21 5º Drt', 'Braga', 1, 'CTT'),
	(4, 'Inês Teresa Barros Castro', 'f', '1968-01-15 00:00:00', 'in.701.teresa@hotmail.com', '998359433', 'Avenida Magalhães Martins n.º191 2º Drt', 'Covilhã', 1, 'PSP'),
	(5, 'Rosa Laura Araújo Matos', 'f', '1969-04-12 00:00:00', 'rosa.132.laura@gmail.com', '947595041', 'Praça Cardoso Lourenço n.º912 3º Esq', 'Setúbal', 1, 'MEDIS'),
	(6, 'Gabriel Rafael Matos Neves', 'm', '2000-09-06 00:00:00', 'gabriel.822.rafael@microsoft.com', '933172351', 'Rua Vieira Soares n.º123 4º Drt', 'Viseu', 1, NULL),
	(7, 'Luís Rúben Araújo Silva', 'm', '2001-12-08 00:00:00', 'lu.353.ren@outlook.com', '905824896', 'Avenida Soares Barbosa n.º646 2º Esq', 'Vila Real', 1, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
