<?php
// Affiche le hachage d'un mot de passe, à coller dans un INSERT INTO utilisateurs.
// Utilisation, depuis la racine du dépôt : php outils/hacher.php "mon mot de passe"

if ($argc < 2) {
    fwrite(STDERR, "Indiquez le mot de passe entre guillemets, par exemple :\n    php outils/hacher.php \"catalogue\"\n");
    exit(1);
}

echo password_hash($argv[1], PASSWORD_DEFAULT) . "\n";
