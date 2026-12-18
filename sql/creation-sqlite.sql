-- ============================================================
-- Projet : Site e-commerce Manga
-- Fichier : creation-sqlite.sql
-- Même schéma que creation.sql, écrit pour SQLite
-- (utilisé par la démo en ligne, où PHP tourne dans le navigateur).
-- ============================================================

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS p_ligne_commande;
DROP TABLE IF EXISTS p_commande;
DROP TABLE IF EXISTS p_manga;
DROP TABLE IF EXISTS p_utilisateur;
DROP TABLE IF EXISTS p_genre;

CREATE TABLE p_genre (
    idGenre INTEGER PRIMARY KEY AUTOINCREMENT,
    nomGenre VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE p_utilisateur (
    login VARCHAR(50) NOT NULL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mdpHache VARCHAR(255) NOT NULL,
    emailAValider INTEGER NOT NULL DEFAULT 1,
    nonce VARCHAR(255) DEFAULT NULL,
    estAdmin INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE p_manga (
    idManga INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    imageCouverture VARCHAR(255) NOT NULL,
    prix NUMERIC NOT NULL CHECK (prix >= 0),
    idGenre INTEGER NOT NULL REFERENCES p_genre (idGenre) ON UPDATE CASCADE,
    editeur VARCHAR(100) NOT NULL,
    datePublication DATE NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    stock INTEGER NOT NULL CHECK (stock >= 0)
);
CREATE INDEX idx_manga_genre ON p_manga (idGenre);

CREATE TABLE p_commande (
    idCommande INTEGER PRIMARY KEY AUTOINCREMENT,
    login VARCHAR(50) NOT NULL REFERENCES p_utilisateur (login) ON UPDATE CASCADE,
    dateCommande DATETIME NOT NULL,
    prixTotal NUMERIC NOT NULL
);
CREATE INDEX idx_commande_login ON p_commande (login);

CREATE TABLE p_ligne_commande (
    idCommande INTEGER NOT NULL REFERENCES p_commande (idCommande) ON UPDATE CASCADE,
    idManga INTEGER NOT NULL REFERENCES p_manga (idManga) ON UPDATE CASCADE,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prixUnitaire NUMERIC NOT NULL,
    PRIMARY KEY (idCommande, idManga)
);
CREATE INDEX idx_ligne_manga ON p_ligne_commande (idManga);
