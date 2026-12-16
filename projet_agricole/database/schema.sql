-- Coopérative agricole d'Antsirabe - location de tracteurs (SQLite)
PRAGMA foreign_keys = ON;

CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE,
    modele TEXT,
    recette_minimum REAL NOT NULL DEFAULT 0 CHECK (recette_minimum >= 0)
);
CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    telephone TEXT
);
CREATE TABLE client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT
);
-- Surface de chaque parcelle connue à l'avance
CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL REFERENCES client(id_client),
    nom TEXT NOT NULL,
    surface_ha REAL NOT NULL CHECK (surface_ha > 0)
);
-- Un chauffeur garde le même tracteur toute la journée
CREATE TABLE affectation (
    id_affect INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL REFERENCES chauffeur(id_chauffeur),
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    date_affectation TEXT NOT NULL,
    UNIQUE (id_tracteur, date_affectation),
    UNIQUE (id_chauffeur, date_affectation)
);
CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_affectation INTEGER NOT NULL REFERENCES affectation(id_affect),
    id_parcelle INTEGER NOT NULL REFERENCES parcelle(id_parcelle),
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette REAL NOT NULL DEFAULT 0 CHECK (recette >= 0),
    gasoil REAL NOT NULL DEFAULT 0 CHECK (gasoil >= 0),
    CHECK (date_heure_fin >= date_heure_debut)
);
CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    CHECK (date_fin >= date_debut)
);
-- Historique des taux : on ajoute une ligne, on ne modifie jamais les anciennes
CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_haut REAL NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),
    taux_bas REAL NOT NULL CHECK (taux_bas BETWEEN 0 AND 100),
    date_debut_validite TEXT NOT NULL UNIQUE
);
INSERT INTO parametre_salaire (taux_haut, taux_bas, date_debut_validite) VALUES (20, 6, '2000-01-01');
