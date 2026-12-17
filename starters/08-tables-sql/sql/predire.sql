-- Extrait à prédire (exercice 08).
-- Lancez-le depuis la racine du dépôt : php outils/sql.php starters/08-tables-sql/sql/predire.sql
DROP TABLE IF EXISTS essai;

CREATE TABLE essai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mot VARCHAR(20) NOT NULL
);

INSERT INTO essai (mot) VALUES ('bonjour');
INSERT INTO essai (mot) VALUES ('salut');

SELECT id, mot FROM essai;
