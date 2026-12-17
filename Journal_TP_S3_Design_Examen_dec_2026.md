# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion |Design Prom 6|
| Groupe (numéro ou nom) |Romeo, Mikanto|
| Lien du dépôt Git |https://github.com/Mikanto4134/examen-20261226|
| SGBD choisi (MySQL ou PostgreSQL) |Sqlite|
| Heure de début du TP |08:30|
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
|RATSIRAHONANA Fifaliana Romeo|4382|ratsirahonanaromeo@gmail.com|romeo3432|
| RAMAROSON Mikantoniaindraibe Samoelina |4134 |mikantoniaina2104@gmail.com |Mikanto4134|

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données |E2|8:30|9:43|oui|
| 2. Requêtes SQL : activité et bénéfices |E2|8:30|9:44|oui|
| 3. Pannes et disponibilité |E2|8:30|9:45|oui|
| 4. Salaire et pourcentages modifiables |E2|8:30|9:46|oui|
| 5. Application web (3 pages) |les deux|10:10| |non|
| Bonus : interventions les plus rentables | | | |non|
| Bonus : taux de pannes mensuel | | | |non|

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
|9:00|Mikanto4134|Commit initial|source|
|9:30|romeo3432|journal_examen_20261226|journal examen|
|9:38|Mikanto4134|source|source|
|9:42|Mikanto4134|rebase|source|
|9:43|romeo3432|réfome|reorganisation tache fait|
|9:51|Mikanto4134|conception et base de donnee|conception et base de donnee|
|9:53|Mikanto4134|insertion es donnéee|insertion des données test|
|9:55|Mikanto4134|requete|requete|
|9:58|Mikanto4134|retablir_views|recherche probleme d'affichage|
|10:03|Mikanto4134|retab_regler|resolution probleme|
|10:12|Mikanto4134|débogage et test|test push|
|10:58|romeo3432|liste des interventions par jours filtre par date|lites des interventions filtrer par date|
|11:20|Mikanto4134 |formulaire_terminer |construction de page formulaire terminer |
|11:58|romeo3432|ajouts lien vers liste d'intervention|ajoute d'un lien vers la liste des interventions par jour|
|14:20|romeo3432||reponse aux etapes : 3. Étape 1 – Conception et base de données|

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
|tracteur|information sur les tracteurs|id_tracteur, immatriculation, modele, recette_minimum|
|chauffeur|information sur les chauffeurs|id_chauffeur, nom, prenom, telephone|
|client|information sur le client|id_client, nom, telephone|
|parcelle|information sur la parcelle a faire du client|id_parcelle, id_client, nom, surface_ha|
|affectation|le chaffeur et son tracteur associe|id_affect, id_chauffeur, id_tracteur, date_affectation|
|intervention|les demandes pour une parcelle|id_intervention, id_affectation, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil|
|panne|informations sur les pannes d'un tracteur sur une periode|id_panne, id_tracteur, date_debut, date_fin|
|parametre_salaire|parametre pour les salaires des chauffeurs seulon leur recettes journaliere|, id_parametre, taux_haut, taux_bas, date_debut_validite|

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text

```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : dans la table affectation
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : pour chaque panne dans une periode donne, ex : si dans la date du '2026-12-03' il n'y a pas de tracteur renvoyer avec le parametre 'WHERE NOT EXISTS', donc le tracteur et en panne
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : dans le notre, c'est dans tracteur du nom de "recette_minimum"
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse :dans le notre, c'est dans parametre_salaire du nom de "taux_haut" pour les 20% et "taux_bas" pour les "6%"

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
-- Coller ici les instructions principales (CREATE TABLE)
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

CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL REFERENCES client(id_client),
    nom TEXT NOT NULL,
    surface_ha REAL NOT NULL CHECK (surface_ha > 0)
);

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

CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_haut REAL NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),
    taux_bas REAL NOT NULL CHECK (taux_bas BETWEEN 0 AND 100),
    date_debut_validite TEXT NOT NULL UNIQUE
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT 
      a.date_affectation AS jour, 
      t.immatriculation, c.nom || ' ' || c.prenom AS chauffeur,
      SUM(p.surface_ha) AS hectares, 
      SUM(i.recette) AS recette, 
      SUM(i.gasoil) AS gasoil
FROM affectation a
JOIN tracteur t     ON t.id_tracteur = a.id_tracteur
JOIN chauffeur c    ON c.id_chauffeur = a.id_chauffeur
JOIN intervention i ON i.id_affectation = a.id_affect
JOIN parcelle p     ON p.id_parcelle = i.id_parcelle
GROUP BY a.id_affect
ORDER BY jour, t.immatriculation;
```

Résultat obtenu (copie du tableau ou capture) :

```text
+------------+-----------------+-----------+----------+-----------+-----------+
| jour       | immatriculation | chauffeur | hectares | recette   | gasoil    |
+------------+-----------------+-----------+----------+-----------+-----------+
| 2026-12-01 | 1234 TAA        |         0 |     4.25 | 510000.00 | 120000.00 |
| 2026-12-01 | 2345 TAB        |         0 |     1.20 | 144000.00 |  35000.00 |
| 2026-12-01 | 3456 TAC        |         0 |     3.00 | 360000.00 |  90000.00 |
| 2026-12-02 | 1234 TAA        |         0 |     3.00 | 360000.00 |  88000.00 |
| 2026-12-02 | 2345 TAB        |         0 |     2.95 | 354000.00 |  77000.00 |
| 2026-12-03 | 3456 TAC        |         0 |     5.50 | 660000.00 | 163000.00 |
| 2026-12-03 | 4567 TAD        |         0 |     2.95 | 324000.00 |  72000.00 |
+------------+-----------------+-----------+----------+-----------+-----------+
```

Difficultés rencontrées : jes jointures entre les bases

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT t.immatriculation, COALESCE(SUM(i.recette - i.gasoil), 0) AS benefice
FROM tracteur t
LEFT JOIN affectation a  ON a.id_tracteur = t.id_tracteur
LEFT JOIN intervention i ON i.id_affectation = a.id_affect
GROUP BY t.id_tracteur
ORDER BY benefice DESC;
```

Résultat obtenu :

```text
+-----------------+-----------+
| immatriculation | benefice  |
+-----------------+-----------+
| 3456 TAC        | 767000.00 |
| 1234 TAA        | 662000.00 |
| 2345 TAB        | 386000.00 |
| 4567 TAD        | 252000.00 |
+-----------------+-----------+

```

Vérification manuelle d'au moins un total (calcul à la main) : pour le tracteur 3456 TAC : (360000-90000)+(300000-72000)+(360000-91000) = 767000

### Demande 3 – Total du bénéfice par jour

```sql
SELECT 
    date(date_heure_debut) AS jour, 
    SUM(recette - gasoil) AS benefice
FROM intervention
GROUP BY jour
ORDER BY jour;
```

Résultat obtenu :

```text
+------------+-----------+
| jour       | benefice  |
+------------+-----------+
| 2026-12-01 | 769000.00 |
| 2026-12-02 | 549000.00 |
| 2026-12-03 | 749000.00 |
+------------+-----------+

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| | | | |
| | | | |
| | | | |

```sql

```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql

```

Résultat obtenu :

```text

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| | | | | |
| | | | | |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | |
| Contrôleurs | |
| Modèles ou accès base de données | |
| Vues | |
| Configuration de la base | |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | | | | |
| Liste par jour avec filtre sur la date | | | | |
| Salaire journalier et modification des pourcentages | | | | |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 