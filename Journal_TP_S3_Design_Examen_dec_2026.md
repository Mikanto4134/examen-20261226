# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion |Design Prom 6|
| Groupe (numéro ou nom) |Romeo Mikanto|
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
|11:56 |Mikanto4134 |page_salaire_terminer |Page du salaire journalier des chauffeurs, avec un formulaire pour modifier les pourcentages |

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
  Réponse :
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse :
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse :
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse :

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
-- Coller ici les instructions principales (CREATE TABLE)
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql

```

Résultat obtenu (copie du tableau ou capture) :

```text

```

Difficultés rencontrées :

### Demande 2 – Total du bénéfice par tracteur

```sql

```

Résultat obtenu :

```text

```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql

```

Résultat obtenu :

```text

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
