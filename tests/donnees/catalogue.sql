-- Catalogue de référence utilisé par les tests (exercices 09 et suivants).
DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0
);

INSERT INTO produits (nom, prix, quantite) VALUES ('Cahier', 3.20, 12);
INSERT INTO produits (nom, prix, quantite) VALUES ('Stylo', 1.50, 0);
INSERT INTO produits (nom, prix, quantite) VALUES ('Classeur', 4.90, 3);
INSERT INTO produits (nom, prix, quantite) VALUES ('Agenda', 12.00, 7);
INSERT INTO produits (nom, prix, quantite) VALUES ('<b>Feutre</b> fluo', 2.00, 25);
