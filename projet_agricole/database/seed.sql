-- Données de test (montants en Ariary)
INSERT INTO tracteur (immatriculation, modele, recette_minimum) VALUES
('1234 TAA', 'Massey Ferguson 375', 400000),
('2345 TAB', 'Kubota L4508', 300000),
('3456 TAC', 'John Deere 5050D', 450000),
('4567 TAD', 'Mahindra 575', 350000);
INSERT INTO chauffeur (nom, prenom, telephone) VALUES
('Rakoto', 'Jean', '034 11 111 11'),
('Randria', 'Hery', '034 22 222 22'),
('Rasoa', 'Voahangy', '033 33 333 33'),
('Andry', 'Tojo', '032 44 444 44');
INSERT INTO client (nom, telephone) VALUES
('Rabe Mirana', '034 55 555 55'),
('Razafy Lalaina', '033 66 666 66'),
('Ravelo Nirina', '034 88 888 88');
INSERT INTO parcelle (id_client, nom, surface_ha) VALUES
(1, 'Antanety', 2.5),
(2, 'Vinaninkarena', 1.75),
(3, 'Andranomanelatra', 3.0),
(1, 'Ambano', 1.2);
INSERT INTO affectation (id_chauffeur, id_tracteur, date_affectation) VALUES
(1, 1, '2026-12-01'), (2, 2, '2026-12-01'), (3, 3, '2026-12-01'),
(1, 2, '2026-12-02'), (2, 1, '2026-12-02'),
(3, 3, '2026-12-03'), (4, 4, '2026-12-03');
INSERT INTO intervention (id_affectation, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil) VALUES
(1, 1, '2026-12-01 07:00:00', '2026-12-01 11:00:00', 300000, 70000),
(1, 2, '2026-12-01 13:00:00', '2026-12-01 16:00:00', 210000, 50000),
(2, 4, '2026-12-01 07:30:00', '2026-12-01 10:00:00', 144000, 35000),
(3, 3, '2026-12-01 08:00:00', '2026-12-01 13:00:00', 360000, 90000),
(4, 2, '2026-12-02 07:00:00', '2026-12-02 10:00:00', 210000, 45000),
(4, 4, '2026-12-02 11:00:00', '2026-12-02 13:30:00', 144000, 32000),
(5, 3, '2026-12-02 07:30:00', '2026-12-02 12:30:00', 360000, 88000),
(6, 1, '2026-12-03 07:00:00', '2026-12-03 11:00:00', 300000, 72000),
(6, 3, '2026-12-03 12:30:00', '2026-12-03 17:00:00', 360000, 91000),
(7, 4, '2026-12-03 08:00:00', '2026-12-03 10:30:00', 144000, 30000),
(7, 2, '2026-12-03 13:00:00', '2026-12-03 15:30:00', 180000, 42000);
INSERT INTO panne (id_tracteur, date_debut, date_fin) VALUES
(4, '2026-12-01', '2026-12-02'),
(2, '2026-12-03', '2026-12-05');
-- Nouveaux taux à partir du 3 décembre (test de modification)
INSERT INTO parametre_salaire (taux_haut, taux_bas, date_debut_validite) VALUES (25, 8, '2026-12-03');
