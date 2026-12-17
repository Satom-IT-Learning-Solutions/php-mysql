<?php
// Extrait à prédire (exercice 12). Aucune base n'est utilisée : on affiche seulement du texte.
// Lancez-le depuis la racine du dépôt : php starters/12-requetes-preparees/predire.php

$motCle = "d'été";
$sql = "SELECT nom FROM produits WHERE nom LIKE '%" . $motCle . "%'";
echo $sql;
echo "\n";

$motCle = "x' OR '1'='1";
$sql = "SELECT nom FROM produits WHERE nom LIKE '%" . $motCle . "%'";
echo $sql;
echo "\n";
