<?php
// Extrait à prédire (exercice 07).
// Lancez-le depuis la racine du dépôt : php starters/07-formulaire-post/predire.php

$erreurs = [];

$nom = trim("   ");
if ($nom === '') {
    $erreurs['nom'] = "Le nom est obligatoire.";
}
echo count($erreurs);
echo "\n";

if (is_numeric("12.5")) {
    echo "12.5 est un nombre";
} else {
    echo "12.5 n'est pas un nombre";
}
echo "\n";

if (is_numeric("12,5")) {
    echo "12,5 est un nombre";
} else {
    echo "12,5 n'est pas un nombre";
}
echo "\n";
