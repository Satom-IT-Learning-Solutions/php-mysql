-- Structure de la table des produits du catalogue.
-- Lancez-le depuis la racine du dépôt : php outils/sql.php starters/13-pdo-modifier/sql/schema.sql
DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0
);
