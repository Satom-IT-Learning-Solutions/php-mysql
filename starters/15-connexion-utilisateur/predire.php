<?php
// Extrait à prédire (exercice 15).
// Lancez-le depuis la racine du dépôt : php starters/15-connexion-utilisateur/predire.php

$hachage1 = password_hash("secret", PASSWORD_DEFAULT);
$hachage2 = password_hash("secret", PASSWORD_DEFAULT);

if ($hachage1 === $hachage2) {
    echo "identiques";
} else {
    echo "différents";
}
echo "\n";

if (password_verify("secret", $hachage1)) {
    echo "secret : accepté";
} else {
    echo "secret : refusé";
}
echo "\n";

if (password_verify("Secret", $hachage2)) {
    echo "Secret : accepté";
} else {
    echo "Secret : refusé";
}
echo "\n";
