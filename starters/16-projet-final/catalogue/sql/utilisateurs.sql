-- Compte de démonstration, à charger APRÈS schema.sql :
--     php outils/sql.php starters/16-projet-final/catalogue/sql/utilisateurs.sql
-- Identifiant : admin ; mot de passe : catalogue.
-- La colonne mot_de_passe contient un hachage, jamais le mot de passe lui-même.
-- Pour un autre mot de passe : php outils/hacher.php "nouveau mot de passe"
INSERT INTO utilisateurs (identifiant, mot_de_passe) VALUES ('admin', '$2y$12$JZNM0mfm8yrU8JNfYOemf.mEDoG8aRW03gssq.QXP5EWnplpdWIW.');
