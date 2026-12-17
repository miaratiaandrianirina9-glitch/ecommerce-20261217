-- Création des tables et données (TD E-commerce, partie 1)
PRAGMA foreign_keys = OFF;

-- Suppression dans l'ordre inverse des dépendances
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

PRAGMA foreign_keys = ON;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    image TEXT              -- nom du fichier dans assets/images/
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    photo TEXT,             -- chemin relatif à public/
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id),
    CHECK (prix >= 0)
);

INSERT INTO categorie (id, nom, description, image) VALUES
(1, 'Femmes',  'Des détails soignés, du jour au soir.',       'women-01.jpg'),
(2, 'Hommes',  'Des basiques solides et quelques audaces.',   'men-02.jpg'),
(3, 'Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg');

INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES
('New Green Jacket',   75.00, 'Veste verte, coupe droite.',     'assets/images/women-01.jpg', 1),
('Classic Dress',      45.00, 'Robe simple, du jour au soir.',  'assets/images/women-02.jpg', 1),
('Spring Collection', 130.00, 'Ensemble de printemps.',         'assets/images/women-03.jpg', 1),
('Classic Spring',    120.00, 'Tenue de printemps.',            'assets/images/men-01.jpg',   2),
('Air Force 1 X',      90.00, 'Basket basse blanche, talon et semelle noirs.', 'assets/images/men-02.jpg', 2),
('Love Nana ''20',    150.00, 'Sweat à capuche.',               'assets/images/men-03.jpg',   2),
('School Collection',  80.00, 'Tenue d''école.',                'assets/images/kid-01.jpg',   3),
('Summer Cap',         12.00, 'Casquette d''été.',              'assets/images/kid-02.jpg',   3),
('Classic Kid',        30.00, 'Tenue enfant, résistante.',      'assets/images/kid-03.jpg',   3);
