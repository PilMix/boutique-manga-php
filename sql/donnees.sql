-- ============================================================
-- Projet : Site e-commerce Manga
-- Fichier : donnees.sql
-- À exécuter APRÈS creation.sql (les tables doivent exister et être vides).
-- Les ISBN sont fictifs.
-- ============================================================

SET NAMES utf8mb4;

-- Genres (d'abord : p_manga a une clé étrangère vers p_genre)
INSERT INTO `p_genre` (`nomGenre`) VALUES
    ('Shonen'),
    ('Seinen'),
    ('Shojo');

-- Mangas (idGenre : 1 = Shonen, 2 = Seinen, 3 = Shojo)
INSERT INTO `p_manga`
    (`nom`, `auteur`, `description`, `imageCouverture`, `prix`, `idGenre`, `editeur`, `datePublication`, `isbn`, `stock`)
VALUES
    ('One Piece - Tome 1', 'Eiichiro Oda', 'Luffy rêve de devenir le roi des pirates.', 'one-piece-1.jpg', 6.90, 1, 'Glénat', '2000-06-01', '978-2-0000-0001-1', 25),
    ('Naruto - Tome 1', 'Masashi Kishimoto', 'Un jeune ninja rêve de devenir Hokage.', 'naruto-1.jpg', 6.85, 1, 'Kana', '2002-05-01', '978-2-0000-0002-2', 18),
    ('Dragon Ball - Tome 1', 'Akira Toriyama', 'Les aventures du jeune Sangoku.', 'dragon-ball-1.jpg', 6.95, 1, 'Glénat', '1993-09-01', '978-2-0000-0003-3', 12),
    ('Berserk - Tome 1', 'Kentaro Miura', 'Guts, le guerrier noir, parcourt un monde médiéval sombre et violent.', 'berserk-1.jpg', 7.90, 2, 'Glénat', '2004-02-01', '978-2-0000-0004-4', 8),
    ('Jujutsu Kaisen - Tome 1', 'Gege Akutami', 'Yuji Itadori avale un doigt maudit et rejoint une école d''exorcistes.', 'jujutsu-kaisen-1.jpg', 6.90, 1, 'Ki-oon', '2020-03-05', '978-2-0000-0005-5', 30),
    ('The Quintessential Quintuplets - Tome 1', 'Negi Haruba', 'Un lycéen devient le professeur particulier de cinq sœurs jumelles.', 'the-quintessential-quintuplets-1.jpg', 6.99, 1, 'Pika', '2019-01-09', '978-2-0000-0006-6', 4),
    ('Vinland Saga - Tome 1', 'Makoto Yukimura', 'Thorfinn, jeune viking, cherche à venger la mort de son père.', 'vinland-saga-1.jpg', 8.45, 2, 'Kurokawa', '2009-10-08', '978-2-0000-0007-7', 15),
    ('Your Lie in April - Tome 1', 'Naoshi Arakawa', 'Un jeune pianiste retrouve goût à la musique grâce à une violoniste.', 'your-lie-in-april-1.jpg', 6.95, 1, 'Ki-oon', '2016-06-23', '978-2-0000-0008-8', 0);

INSERT INTO `p_utilisateur`
    (`login`, `nom`, `prenom`, `email`, `mdpHache`, `emailAValider`, `nonce`, `estAdmin`)
VALUES
    ('admin', 'Martin', 'Alice', 'admin.manga@yopmail.com', '$2y$10$LZWPqy90Um3cN4clyF8b7O0pzkz/XKajckF9C12cUhcZI3TBnBiB6', 0, NULL, 1),
    ('lecteur', 'Durand', 'Paul', 'lecteur.manga@yopmail.com', '$2y$10$gnFuhxkmKW3iX2.IS5LyeeyYSZaxPnE/V4sxEZ54Fw0wnjeJFxXjK', 0, NULL, 0),
    ('otaku', 'Petit', 'Lina', 'otaku.manga@yopmail.com', '$2y$10$QrdyszWf.kAGZMqPimJFNOx41jfg9392WNxJB5F4m1he9LZSwPzmG', 0, NULL, 0);

INSERT INTO `p_commande` (`idCommande`, `login`, `dateCommande`, `prixTotal`) VALUES
    (1, 'lecteur', '2026-11-10 14:32:00', 20.65),
    (2, 'lecteur', '2026-11-20 09:15:00', 14.80),
    (3, 'otaku', '2026-11-22 18:47:00', 22.35);

INSERT INTO `p_ligne_commande` (`idCommande`, `idManga`, `quantite`, `prixUnitaire`) VALUES
    (1, 1, 2, 6.90),
    (1, 2, 1, 6.85),
    (2, 4, 1, 7.90),
    (2, 5, 1, 6.90),
    (3, 7, 1, 8.45),
    (3, 8, 2, 6.95);
