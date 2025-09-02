-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 26 avr. 2025 à 17:45
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cabazdb`
--

-- --------------------------------------------------------

--
-- Structure de la table `produtos`
--

DROP TABLE IF EXISTS `produtos`;
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT '0.00',
  `quantidade` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `preco`, `quantidade`) VALUES
(1, 'maza', 300.00, 118),
(2, 'sumol', 300.00, 60),
(3, 'cristal', 400.00, 82),
(4, 'sagres', 400.00, 89),
(5, 'sagico', 300.00, 163),
(6, 'pias', 400.00, 88),
(7, 'fanta', 300.00, 136),
(8, 'sagico', 99.00, 241),
(9, 'elton', 99.00, 264),
(10, 'mango', 300.00, 18),
(11, 'gel', 300.00, 11),
(12, 'mancara', 300.00, 30),
(13, 'sorvete', 300.00, 30),
(14, 'nunes', 300.00, 27),
(15, 'fo', 300.00, 0),
(16, 'vv', 300.00, 33),
(17, 'bb', 300.00, 30),
(18, 'bv', 300.00, 44),
(19, 'mazza', 300.00, 44),
(20, 'bnm', 300.00, 4);

-- --------------------------------------------------------

--
-- Structure de la table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(70) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL,
  `tipo` varchar(20) DEFAULT 'usuario',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`) VALUES
(1, 'elton', 'elton@rtn.sn', '$2y$10$TJ/7WcYOeUNNRobSb4BKKu5YahNVYc5NoKlsywlYBGY8GMK4/cxCi', 'usuario'),
(2, 'nunes', 'nunes@rtn.sn', '$2y$10$pzbP5Yz2CDqDD2vszOFaFO6YnhquMGj/kyLAjc4UTbKHR7BK83ucS', 'admin'),
(3, 'fo', 'fo@rtn.sn', 'nunes', 'admin'),
(4, 'Eduardo', 'eduardoantoniobassucodacosta@gmail.com', '$2y$10$YRLrotcRJveWQ5.Wt7YTSO9Kh/NsojrbrXYKLwh.aqAPojWDuQBl6', 'admin'),
(5, 'decio', 'decio@rtn.sn', '$2y$10$WvZz.w3c6uVisgx6sNxMuOwgRz1fLgYsvgVQJLxQej9SUqcITGCfW', 'usuario'),
(6, 'dje', 'dje@rtn.sn', '$2y$10$xQui1oRLeA2bNIhrI9d40.SmX4wmIKCMAVVkUCn2Y5ZX.c5nAf1pO', 'usuario'),
(7, 'ff', 'ff@rr.sn', '$2y$10$tBzkUQE0iJXH7Mr2Pt8aeuRPldHpIcj6LStbqw3yvdn0kU9d5UnEi', 'usuario'),
(8, 'ng', 'ng@er.dg', '$2y$10$rW7JUGMAYmwSelxauGpnOurTCQpQJOVdgJrRDwLiSA3gfkw8UVFKO', 'usuario'),
(9, 'hh', 'fgg@ff.gb', '$2y$10$h1iZfRpM4/SIiJZDuSUu..IIsnEK9Ckl9ONKR9hzmkwd7AqZuVyDS', 'usuario'),
(10, 'jhh', 'ghh@rr.fg', '$2y$10$ben2txxFFZRKVa6.KCE0F.gCM9I.LPozbcHLwfClILRg7VWWeADkO', 'usuario'),
(11, 'yhhh', 'hhg@rt.hj', '$2y$10$SxPwqOEg4UX9VN.7jt8UweK3XH/mC17OkXyoREEajPm.0jICXUOc2', 'usuario'),
(12, 'ggg', 'hhh@tt.fg', '$2y$10$OWunSENVMVccsX2lgQETnOl5V/mG09Hqi1J92TVYfUeUyGDXSCm.m', 'usuario'),
(13, 'hhhh', 'gghhug@rt.gg', '$2y$10$dGeW.xupffDhTZOtvZilYeiHIXHsufTczoKUUrRfTgos4SuIAdoRa', 'usuario'),
(14, 'zzzx', 'zzx', '$2y$10$GS8JDwftQpBU5ZgAYyrl1eRtFDyXUnLcXw17htes6Ycu1KNimH6BK', 'usuario'),
(15, 'vvvvv', 'vvvv@gn.sn', '$2y$10$b9ZFTNWEqEzBFahHVHQnL.8KVcvitbJqzDRm.vxizofoEU8X3JjgC', 'usuario'),
(16, 'bbbb', 'bbbb@ghb.fb', '$2y$10$xp.4SMWa9I3vZipVJwwMyeG4k.zsGfWladmfXsqN5ZHzhdqN.UMhy', 'usuario'),
(17, 'bb', 'ggg', '$2y$10$7J7z0io9rQ83mhbo9HulFuAK2IGZ6ONFrIvfqmZFZa.c1H19khEBW', 'usuario');

-- --------------------------------------------------------

--
-- Structure de la table `vendas`
--

DROP TABLE IF EXISTS `vendas`;
CREATE TABLE IF NOT EXISTS `vendas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produto` varchar(255) NOT NULL,
  `quantidade` int NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `usuario_id` int DEFAULT NULL,
  `nome_usuario` varchar(100) DEFAULT NULL,
  `data` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_usuario_venda` (`usuario_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vendas`
--

INSERT INTO `vendas` (`id`, `produto`, `quantidade`, `preco`, `usuario_id`, `nome_usuario`, `data`) VALUES
(1, 'maza', 3, 300.00, 2, 'nunes', '2025-04-23 20:59:16'),
(2, 'cristal', 3, 300.00, 2, 'nunes', '2025-04-23 20:59:17'),
(3, 'cristal', 3, 300.00, 2, 'nunes', '2025-04-24 00:53:17'),
(4, 'sagico', 7, 300.00, 2, 'nunes', '2025-04-24 00:53:18'),
(5, 'maza', 8, 300.00, 2, 'nunes', '2025-04-24 00:53:19'),
(6, 'maza', 3, 300.00, 2, 'nunes', '2025-04-24 00:53:20'),
(7, 'maza', 3, 300.00, 2, 'nunes', '2025-04-24 11:40:25'),
(8, 'maza', 60, 300.00, 2, 'nunes', '2025-04-24 13:06:59'),
(9, 'maza', 3, 300.00, 2, 'nunes', '2025-04-24 13:14:24'),
(10, 'maza', 3, 300.00, 2, 'nunes', '2025-04-26 02:19:29'),
(11, 'maza', 3, 300.00, 2, 'nunes', '2025-04-26 14:00:31'),
(12, 'maza', 3, 300.00, 2, 'nunes', '2025-04-26 14:06:02'),
(13, 'fo', 33, 300.00, 2, 'nunes', '2025-04-26 17:07:08');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
