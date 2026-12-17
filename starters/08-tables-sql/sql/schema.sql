-- Structure de la table des produits du catalogue.
-- Lancez-le depuis la racine du dépôt : php outils/sql.php starters/08-tables-sql/sql/schema.sql
DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY
    -- TODO 1 : ajoutez une virgule à la fin de la ligne id ci-dessus, puis, sur une nouvelle ligne,
    --          la colonne nom : texte de 120 caractères au plus, obligatoire.
    -- TODO 2 : ajoutez la colonne prix : nombre décimal avec 10 chiffres au total dont 2 après
    --          la virgule (DECIMAL(10, 2)), obligatoire.
    -- TODO 3 : ajoutez la colonne quantite : nombre entier, obligatoire, qui vaut 0 quand on ne la donne pas.
    --          Rappel : pas de virgule après la dernière colonne.
);
