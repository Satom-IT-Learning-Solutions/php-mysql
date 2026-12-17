-- Extrait à prédire (exercice 10).
-- Rechargez d'abord le catalogue (schema.sql puis donnees.sql), puis lancez :
--     php outils/sql.php starters/10-modifier-sql/sql/predire.sql
UPDATE produits SET quantite = quantite + 1 WHERE prix < 2;

SELECT nom, quantite FROM produits WHERE prix < 2;
