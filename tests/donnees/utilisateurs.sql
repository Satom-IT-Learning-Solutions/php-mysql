-- Utilisateurs de référence utilisés par les tests (exercices 15 et 16).
-- alice : mot de passe « secret-alice » ; bob : mot de passe « secret-bob ».
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

INSERT INTO utilisateurs (identifiant, mot_de_passe) VALUES ('alice', '$2y$12$f.DT9g3NVTabhtw7YNDB0eaT6Xb7VlwzpOiJTrcZb8phh.7S21XW2');
INSERT INTO utilisateurs (identifiant, mot_de_passe) VALUES ('bob', '$2y$12$ZejnDWEAwuKhEuhZiFwgn.5JjOM7Of5IajLY.xGXSGk4uBsgDy5Tu');
