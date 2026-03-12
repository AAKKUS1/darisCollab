-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 09 mars 2026 à 15:01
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
-- Base de données : `hotel`
--

-- --------------------------------------------------------

--
-- Structure de la table `bar`
--

DROP TABLE IF EXISTS `bar`;
CREATE TABLE IF NOT EXISTS `bar` (
  `id_bar` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id_bar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bar_boisson`
--

DROP TABLE IF EXISTS `bar_boisson`;
CREATE TABLE IF NOT EXISTS `bar_boisson` (
  `id_bar` int NOT NULL,
  `id_boisson` int NOT NULL,
  `quantite_stock` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_bar`,`id_boisson`),
  KEY `fk_bb_boisson` (`id_boisson`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `boisson`
--

DROP TABLE IF EXISTS `boisson`;
CREATE TABLE IF NOT EXISTS `boisson` (
  `id_boisson` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `prix_un` float NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_boisson`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chambre`
--

DROP TABLE IF EXISTS `chambre`;
CREATE TABLE IF NOT EXISTS `chambre` (
  `id_chambre` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `options` varchar(255) DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `occupe` tinyint(1) NOT NULL DEFAULT '0',
  `categorie` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_chambre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id_client` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_boisson`
--

DROP TABLE IF EXISTS `client_boisson`;
CREATE TABLE IF NOT EXISTS `client_boisson` (
  `id_client` int NOT NULL,
  `id_boisson` int NOT NULL,
  `quantite` int NOT NULL DEFAULT '1',
  `date` date NOT NULL,
  PRIMARY KEY (`id_client`,`id_boisson`,`date`),
  KEY `fk_cb_boisson` (`id_boisson`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_chambre`
--

DROP TABLE IF EXISTS `client_chambre`;
CREATE TABLE IF NOT EXISTS `client_chambre` (
  `id_client` int NOT NULL,
  `id_chambre` int NOT NULL,
  `num_reservation` int NOT NULL AUTO_INCREMENT,
  `date_debut_reservation` date NOT NULL,
  `date_fin_reservation` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'en attente',
  PRIMARY KEY (`num_reservation`),
  KEY `fk_cc_client` (`id_client`),
  KEY `fk_cc_chambre` (`id_chambre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_facture`
--

DROP TABLE IF EXISTS `client_facture`;
CREATE TABLE IF NOT EXISTS `client_facture` (
  `id_client` int NOT NULL,
  `id_facture` int NOT NULL,
  PRIMARY KEY (`id_client`,`id_facture`),
  KEY `fk_cf_facture` (`id_facture`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_menu`
--

DROP TABLE IF EXISTS `client_menu`;
CREATE TABLE IF NOT EXISTS `client_menu` (
  `id_client` int NOT NULL,
  `id_menu` int NOT NULL,
  `quantite` int NOT NULL DEFAULT '1',
  `date` date NOT NULL,
  PRIMARY KEY (`id_client`,`id_menu`,`date`),
  KEY `fk_cm_menu` (`id_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_piscine`
--

DROP TABLE IF EXISTS `client_piscine`;
CREATE TABLE IF NOT EXISTS `client_piscine` (
  `id_client` int NOT NULL,
  `id_piscine` int NOT NULL,
  `num_reservation` int NOT NULL AUTO_INCREMENT,
  `date_debut_reservation` date NOT NULL,
  `date_fin_reservation` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'en attente',
  PRIMARY KEY (`num_reservation`),
  KEY `fk_cp_client` (`id_client`),
  KEY `fk_cp_piscine` (`id_piscine`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client_salle`
--

DROP TABLE IF EXISTS `client_salle`;
CREATE TABLE IF NOT EXISTS `client_salle` (
  `id_client` int NOT NULL,
  `id_salle` int NOT NULL,
  `num_reservation` int NOT NULL AUTO_INCREMENT,
  `date_debut_reservation` date NOT NULL,
  `date_fin_reservation` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'en attente',
  PRIMARY KEY (`num_reservation`),
  KEY `fk_cs_client` (`id_client`),
  KEY `fk_cs_salle` (`id_salle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `id_facture` int NOT NULL AUTO_INCREMENT,
  `num_reference` int NOT NULL,
  `date` date NOT NULL,
  `total_ttc` float NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_facture`),
  UNIQUE KEY `num_reference` (`num_reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `menu`
--

DROP TABLE IF EXISTS `menu`;
CREATE TABLE IF NOT EXISTS `menu` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `prix_un` float NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `piscine`
--

DROP TABLE IF EXISTS `piscine`;
CREATE TABLE IF NOT EXISTS `piscine` (
  `id_piscine` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `ouverture` time DEFAULT NULL,
  `fermeture` time DEFAULT NULL,
  `nettoyage` date DEFAULT NULL,
  PRIMARY KEY (`id_piscine`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `restaurant`
--

DROP TABLE IF EXISTS `restaurant`;
CREATE TABLE IF NOT EXISTS `restaurant` (
  `id_restaurant` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id_restaurant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `restaurant_menu`
--

DROP TABLE IF EXISTS `restaurant_menu`;
CREATE TABLE IF NOT EXISTS `restaurant_menu` (
  `id_restaurant` int NOT NULL,
  `id_menu` int NOT NULL,
  PRIMARY KEY (`id_restaurant`,`id_menu`),
  KEY `fk_rm_menu` (`id_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `salle`
--

DROP TABLE IF EXISTS `salle`;
CREATE TABLE IF NOT EXISTS `salle` (
  `id_salle` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `options` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_salle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `bar_boisson`
--
ALTER TABLE `bar_boisson`
  ADD CONSTRAINT `fk_bb_bar` FOREIGN KEY (`id_bar`) REFERENCES `bar` (`id_bar`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bb_boisson` FOREIGN KEY (`id_boisson`) REFERENCES `boisson` (`id_boisson`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_boisson`
--
ALTER TABLE `client_boisson`
  ADD CONSTRAINT `fk_cb_boisson` FOREIGN KEY (`id_boisson`) REFERENCES `boisson` (`id_boisson`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cb_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_chambre`
--
ALTER TABLE `client_chambre`
  ADD CONSTRAINT `fk_cc_chambre` FOREIGN KEY (`id_chambre`) REFERENCES `chambre` (`id_chambre`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cc_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_facture`
--
ALTER TABLE `client_facture`
  ADD CONSTRAINT `fk_cf_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cf_facture` FOREIGN KEY (`id_facture`) REFERENCES `facture` (`id_facture`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_menu`
--
ALTER TABLE `client_menu`
  ADD CONSTRAINT `fk_cm_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cm_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_piscine`
--
ALTER TABLE `client_piscine`
  ADD CONSTRAINT `fk_cp_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cp_piscine` FOREIGN KEY (`id_piscine`) REFERENCES `piscine` (`id_piscine`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_salle`
--
ALTER TABLE `client_salle`
  ADD CONSTRAINT `fk_cs_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cs_salle` FOREIGN KEY (`id_salle`) REFERENCES `salle` (`id_salle`) ON DELETE CASCADE;

--
-- Contraintes pour la table `restaurant_menu`
--
ALTER TABLE `restaurant_menu`
  ADD CONSTRAINT `fk_rm_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rm_restaurant` FOREIGN KEY (`id_restaurant`) REFERENCES `restaurant` (`id_restaurant`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
