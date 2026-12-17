<?php
// Extrait à prédire (exercice 04).
// Lancez-le depuis la racine du dépôt : php starters/04-tableaux-boucles/predire.php

$produit = ['nom' => 'Gomme', 'prix' => 0.8];
echo $produit['nom'];
echo "\n";

$total = 0;
foreach ([2, 3, 5] as $nombre) {
    $total = $total + $nombre;
}
echo $total;
echo "\n";
