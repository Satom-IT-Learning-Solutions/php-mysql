<?php
// Extrait à prédire (exercice 11). Il sert aussi d'EXEMPLE COMMENTÉ de connexion PDO.
// Rechargez d'abord le catalogue (sql/schema.sql puis sql/donnees.sql avec outils/sql.php), puis lancez :
//     php starters/11-pdo-connexion/predire.php

// 1. Lire les paramètres de connexion (un tableau associatif).
$config = require __DIR__ . '/config/database.php';

// 2. Le DSN décrit où se trouve la base : type (mysql), hôte, port, nom de la base, encodage.
$dsn = "mysql:host=" . $config['hote'] . ";port=" . $config['port'] . ";dbname=" . $config['base'] . ";charset=utf8mb4";

// 3. new PDO(...) ouvre la connexion. -> appelle une méthode de l'objet obtenu.
$pdo = new PDO($dsn, $config['utilisateur'], $config['mot_de_passe']);

// 4. query() envoie une requête SQL ; fetch() lit UNE ligne sous forme de tableau associatif.
$requete = $pdo->query("SELECT nom, prix FROM produits WHERE id = 1");
$ligne = $requete->fetch(PDO::FETCH_ASSOC);

echo $ligne['nom'];
echo "\n";
var_dump($ligne['prix']);
