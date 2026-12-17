-- Extrait à prédire (exercice 09).
-- Rechargez d'abord le catalogue (schema.sql puis donnees.sql), puis lancez :
--     php outils/sql.php starters/09-requetes-sql/sql/predire.sql
SELECT nom, prix
FROM produits
WHERE prix > 3
ORDER BY prix DESC;
