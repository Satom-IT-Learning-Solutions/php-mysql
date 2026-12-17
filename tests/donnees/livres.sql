-- Livres de référence utilisés par les tests du projet final.
DROP TABLE IF EXISTS livres;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    annee INT NOT NULL
);

INSERT INTO livres (titre, auteur, annee) VALUES ('Vingt mille lieues sous les mers', 'Jules Verne', 1870);
INSERT INTO livres (titre, auteur, annee) VALUES ('L''Étranger', 'Albert Camus', 1942);
INSERT INTO livres (titre, auteur, annee) VALUES ('Les Misérables', 'Victor Hugo', 1862);
INSERT INTO livres (titre, auteur, annee) VALUES ('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943);
