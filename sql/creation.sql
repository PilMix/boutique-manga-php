-- ============================================================
-- Projet : Site e-commerce Manga
-- Fichier : creation.sql
-- SGBD : MariaDB 10.5
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Suppression des anciennes tables
-- Attention : ces commandes suppriment également leurs données.

DROP TABLE IF EXISTS `p_ligne_commande`;
DROP TABLE IF EXISTS `p_commande`;
DROP TABLE IF EXISTS `p_manga`;
DROP TABLE IF EXISTS `p_utilisateur`;
DROP TABLE IF EXISTS `p_genre`;

-- ============================================================
-- TABLE : p_genre
-- ============================================================

CREATE TABLE `p_genre` (
    `idGenre` INT(11) NOT NULL AUTO_INCREMENT,
    `nomGenre` VARCHAR(50) NOT NULL,

    PRIMARY KEY (`idGenre`),
    UNIQUE KEY `nomGenre` (`nomGenre`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- TABLE : p_utilisateur
-- ============================================================

CREATE TABLE `p_utilisateur` (
    `login` VARCHAR(50) NOT NULL,
    `nom` VARCHAR(100) NOT NULL,
    `prenom` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `mdpHache` VARCHAR(255) NOT NULL,
    `emailAValider` TINYINT(1) NOT NULL DEFAULT 1,
    `nonce` VARCHAR(255) DEFAULT NULL,
    `estAdmin` TINYINT(1) NOT NULL DEFAULT 0,

    PRIMARY KEY (`login`),
    UNIQUE KEY `email` (`email`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- TABLE : p_manga
-- ============================================================

CREATE TABLE `p_manga` (
    `idManga` INT(11) NOT NULL AUTO_INCREMENT,
    `nom` VARCHAR(100) NOT NULL,
    `auteur` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `imageCouverture` VARCHAR(255) NOT NULL,
    `prix` DECIMAL(10,2) NOT NULL,
    `idGenre` INT(11) NOT NULL,
    `editeur` VARCHAR(100) NOT NULL,
    `datePublication` DATE NOT NULL,
    `isbn` VARCHAR(20) NOT NULL,
    `stock` INT(11) NOT NULL,

    PRIMARY KEY (`idManga`),
    UNIQUE KEY `isbn` (`isbn`),
    KEY `idGenre` (`idGenre`),

    CONSTRAINT `fk_manga_genre`
        FOREIGN KEY (`idGenre`)
        REFERENCES `p_genre` (`idGenre`)
        ON UPDATE CASCADE,

    CONSTRAINT `check_stock`
        CHECK (`stock` >= 0),

    CONSTRAINT `check_prix`
        CHECK (`prix` >= 0)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- TABLE : p_commande
-- ============================================================

CREATE TABLE `p_commande` (
    `idCommande` INT(11) NOT NULL AUTO_INCREMENT,
    `login` VARCHAR(50) NOT NULL,
    `dateCommande` DATETIME NOT NULL,
    `prixTotal` DECIMAL(10,2) NOT NULL,

    PRIMARY KEY (`idCommande`),
    KEY `login` (`login`),

    CONSTRAINT `fk_commande_utilisateur`
        FOREIGN KEY (`login`)
        REFERENCES `p_utilisateur` (`login`)
        ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- TABLE : p_ligne_commande
-- ============================================================

CREATE TABLE `p_ligne_commande` (
    `idCommande` INT(11) NOT NULL,
    `idManga` INT(11) NOT NULL,
    `quantite` INT(11) NOT NULL,
    `prixUnitaire` DECIMAL(10,2) NOT NULL,

    PRIMARY KEY (`idCommande`, `idManga`),
    KEY `idManga` (`idManga`),

    CONSTRAINT `fk_ligne_commande_commande`
        FOREIGN KEY (`idCommande`)
        REFERENCES `p_commande` (`idCommande`)
        ON UPDATE CASCADE,

    CONSTRAINT `fk_ligne_commande_manga`
        FOREIGN KEY (`idManga`)
        REFERENCES `p_manga` (`idManga`)
        ON UPDATE CASCADE,

    CONSTRAINT `check_quantite`
        CHECK (`quantite` > 0)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- FIN DU SCRIPT
-- ============================================================