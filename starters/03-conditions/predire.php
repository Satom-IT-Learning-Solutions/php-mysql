<?php
// Extrait à prédire (exercice 03).
// Lancez-le depuis la racine du dépôt : php starters/03-conditions/predire.php

$quantite = 5;

if ($quantite > 5) {
    echo "Beaucoup";
} elseif ($quantite == 5) {
    echo "Pile cinq";
} else {
    echo "Peu";
}
echo "\n";

$quantite = 0;

if ($quantite > 5) {
    echo "Beaucoup";
} elseif ($quantite == 5) {
    echo "Pile cinq";
} else {
    echo "Peu";
}
echo "\n";
