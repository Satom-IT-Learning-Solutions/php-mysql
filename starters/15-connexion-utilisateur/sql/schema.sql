-- Structure de la table des produits du catalogue.
-- Lancez-le depuis la racine du dépôt : php outils/sql.php starters/15-connexion-utilisateur/sql/schema.sql
DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0
);

-- Comptes autorisés à gérer le catalogue.
DROP TABLE IF EXISTS utilisateurs;

-- TODO 1 : créez la table utilisateurs avec trois colonnes :
--          id : clé primaire numérotée automatiquement, comme pour les produits ;
--          identifiant : texte de 50 caractères au plus, obligatoire, et UNIQUE (deux comptes
--          ne peuvent pas avoir le même identifiant) ;
--          mot_de_passe : texte de 255 caractères au plus, obligatoire (il contiendra un hachage).
