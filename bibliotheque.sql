-- ==================================================
--  Script SQL - Bibliothèque
--  Créez cette base de données avant de lancer le projet
-- ==================================================

CREATE DATABASE IF NOT EXISTS bibliotheque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bibliotheque;

-- ---- Table auteurs ----
CREATE TABLE IF NOT EXISTS auteurs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    prenom      VARCHAR(100) NOT NULL,
    nationalite VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- Table categories ----
CREATE TABLE IF NOT EXISTS categories (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- Table livres ----
CREATE TABLE IF NOT EXISTS livres (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titre        VARCHAR(150) NOT NULL,
    isbn         VARCHAR(50)  NOT NULL,
    annee        INT          NOT NULL,
    quantite     INT          NOT NULL DEFAULT 0,
    auteur_id    INT,
    categorie_id INT,
    FOREIGN KEY (auteur_id)    REFERENCES auteurs(id)    ON DELETE SET NULL,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- Données de test ----
INSERT INTO auteurs (nom, prenom, nationalite) VALUES
    ('Hugo',     'Victor',   'Française'),
    ('Camus',    'Albert',   'Française'),
    ('Tolkien',  'J.R.R.',   'Britannique');

INSERT INTO categories (libelle) VALUES
    ('Roman'),
    ('Philosophie'),
    ('Fantasy');

INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES
    ('Les Misérables',   '978-2-07-040850-4', 1862, 5, 1, 1),
    ('L\'Étranger',      '978-2-07-036024-5', 1942, 3, 2, 2),
    ('Le Seigneur des anneaux', '978-2-07-061886-2', 1954, 4, 3, 3);
