-- sql/schema.sql : création des tables et des données de test
-- Régénérer la base : sqlite3 data/shop.db < sql/schema.sql

PRAGMA foreign_keys = ON;

-- Ordre inverse des dépendances pour pouvoir relancer le script
DROP TABLE IF EXISTS photo_produit;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT    NOT NULL,
    prix         REAL    NOT NULL CHECK (prix > 0),
    description  TEXT,
    note         INTEGER CHECK (note BETWEEN 1 AND 5),
    photo        TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie (id)
);

CREATE TABLE photo_produit (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier    TEXT    NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit (id) ON DELETE CASCADE
);

CREATE INDEX idx_produit_categorie ON produit (categorie_id);
CREATE INDEX idx_photo_produit     ON photo_produit (produit_id);

-- Données de test : catégories
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

-- Données de test : produits (images du template, dans public/assets/images/)
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
    ('Classic Spring',    120.00, 'Chaussures de printemps légères et confortables, idéales pour la ville.',        5, 'men-01.jpg',   1),
    ('Air Force 1 X',      90.00, 'Baskets montantes au style urbain, semelle épaisse et bonne tenue du pied.',     4, 'men-02.jpg',   1),
    ('Love Nana ''20',    150.00, 'Modèle de la collection 2020, finitions soignées et coloris exclusifs.',         5, 'men-03.jpg',   1),
    ('New Green Jacket',   75.00, 'Veste verte mi-saison, coupe droite, deux poches et doublure légère.',           4, 'women-01.jpg', 2),
    ('Classic Dress',      45.00, 'Robe classique facile à porter, tissu fluide pour toutes les occasions.',        5, 'women-02.jpg', 2),
    ('Spring Collection', 130.00, 'Ensemble de la collection de printemps, motifs fleuris et coupe ajustée.',       3, 'women-03.jpg', 2),
    ('School Collection',  80.00, 'Tenue complète pour la rentrée : solide, lavable et confortable.',               4, 'kid-01.jpg',   3),
    ('Summer Cap',         12.00, 'Casquette d''été réglable en coton, protège du soleil.',                         5, 'kid-02.jpg',   3),
    ('Classic Kid',        30.00, 'Ensemble décontracté pour enfant, tissu doux et résistant.',                     4, 'kid-03.jpg',   3);