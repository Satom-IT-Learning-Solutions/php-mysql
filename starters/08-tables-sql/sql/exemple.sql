-- EXEMPLE COMMENTÉ : une table de fournisseurs, de sa création à sa lecture.
-- Lancez-le depuis la racine du dépôt : php outils/sql.php starters/08-tables-sql/sql/exemple.sql

-- DROP TABLE IF EXISTS supprime la table si elle existe déjà : on peut relancer le fichier.
DROP TABLE IF EXISTS fournisseurs;

-- CREATE TABLE crée une table. Entre les parenthèses, une ligne par colonne, séparées par des virgules :
--   id    : nombre entier (INT), numéroté automatiquement (AUTO_INCREMENT), clé primaire ;
--   nom   : texte de 80 caractères au plus (VARCHAR(80)), obligatoire (NOT NULL) ;
--   ville : texte de 80 caractères au plus, qui vaut 'Paris' quand on ne le donne pas (DEFAULT).
CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    ville VARCHAR(80) DEFAULT 'Paris'
);

-- INSERT INTO ajoute une ligne : on nomme les colonnes, puis on donne les valeurs dans le même ordre.
-- Les textes s'écrivent entre apostrophes. On ne donne pas l'id : MySQL le calcule.
INSERT INTO fournisseurs (nom, ville) VALUES ('Papeterie Martin', 'Lyon');
INSERT INTO fournisseurs (nom) VALUES ('Bureau Plus');

-- SELECT lit des colonnes d'une table.
SELECT id, nom, ville FROM fournisseurs;
