<?php
// Extrait à prédire (exercice 02).
// Lancez-le depuis la racine du dépôt : php starters/02-fonctions/predire.php

function doubler(int $nombre): int
{
    return $nombre * 2;
}

$resultat = doubler(4);
echo $resultat;
echo "\n";

echo doubler($resultat);
echo "\n";

echo "Total : " . doubler(1) . " articles";
echo "\n";
