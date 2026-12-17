<?php
// Extrait à prédire (exercice 13).
// Rechargez d'abord le catalogue (sql/schema.sql puis sql/donnees.sql avec outils/sql.php), puis lancez :
//     php starters/13-pdo-modifier/predire.php

require __DIR__ . '/src/produits.php';

$pdo = connexion();

$requete = $pdo->prepare("UPDATE produits SET quantite = :quantite WHERE id = :id");
$requete->execute(['quantite' => 8, 'id' => 999]);
echo $requete->rowCount();
echo "\n";

$requete->execute(['quantite' => 8, 'id' => 3]);
echo $requete->rowCount();
echo "\n";
