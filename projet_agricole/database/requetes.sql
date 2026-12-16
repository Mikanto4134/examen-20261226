-- 1. Par jour : tracteurs, chauffeur, hectares, recette, gasoil
SELECT a.date_affectation AS jour, t.immatriculation, c.nom || ' ' || c.prenom AS chauffeur,
       SUM(p.surface_ha) AS hectares, SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil
FROM affectation a
JOIN tracteur t     ON t.id_tracteur = a.id_tracteur
JOIN chauffeur c    ON c.id_chauffeur = a.id_chauffeur
JOIN intervention i ON i.id_affectation = a.id_affect
JOIN parcelle p     ON p.id_parcelle = i.id_parcelle
GROUP BY a.id_affect
ORDER BY jour, t.immatriculation;

-- 2. Bénéfice par tracteur
SELECT t.immatriculation, COALESCE(SUM(i.recette - i.gasoil), 0) AS benefice
FROM tracteur t
LEFT JOIN affectation a  ON a.id_tracteur = t.id_tracteur
LEFT JOIN intervention i ON i.id_affectation = a.id_affect
GROUP BY t.id_tracteur
ORDER BY benefice DESC;

-- 3. Bénéfice par jour
SELECT date(date_heure_debut) AS jour, SUM(recette - gasoil) AS benefice
FROM intervention
GROUP BY jour
ORDER BY jour;

-- 4. Tracteurs disponibles à une date donnée (remplacer la date)
SELECT t.immatriculation, t.modele
FROM tracteur t
WHERE NOT EXISTS (SELECT 1 FROM panne pa
                  WHERE pa.id_tracteur = t.id_tracteur
                    AND '2026-12-03' BETWEEN pa.date_debut AND pa.date_fin);

-- 5. Salaire journalier (taux en vigueur à la date travaillée)
SELECT a.date_affectation AS jour, c.nom || ' ' || c.prenom AS chauffeur,
       SUM(i.recette) AS recette, t.recette_minimum,
       CASE WHEN SUM(i.recette) >= t.recette_minimum THEN ps.taux_haut ELSE ps.taux_bas END AS taux,
       SUM(i.recette) * CASE WHEN SUM(i.recette) >= t.recette_minimum
                             THEN ps.taux_haut ELSE ps.taux_bas END / 100.0 AS salaire
FROM affectation a
JOIN chauffeur c    ON c.id_chauffeur = a.id_chauffeur
JOIN tracteur t     ON t.id_tracteur = a.id_tracteur
JOIN intervention i ON i.id_affectation = a.id_affect
JOIN parametre_salaire ps ON ps.date_debut_validite =
     (SELECT MAX(date_debut_validite) FROM parametre_salaire
      WHERE date_debut_validite <= a.date_affectation)
GROUP BY a.id_affect
ORDER BY jour, chauffeur;
