<?php
// Fonctions qui lisent et modifient les produits dans MySQL, avec PDO.

// connexion() ouvre une connexion à la base décrite dans config/database.php et la retourne.
function connexion(): PDO
{
    $config = require __DIR__ . '/../config/database.php';
    $dsn = "mysql:host=" . $config['hote'] . ";port=" . $config['port'] . ";dbname=" . $config['base'] . ";charset=utf8mb4";

    // Réglages de PDO : lever une exception en cas d'erreur SQL, lire les lignes sous forme
    // de tableaux associatifs, et laisser MySQL préparer les requêtes lui-même.
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // TODO 1 : retournez une nouvelle connexion PDO créée avec 4 arguments, dans cet ordre :
    //          $dsn, l'utilisateur et le mot de passe lus dans $config, puis $options.
    //          Inspirez-vous de l'étape 3 de predire.php.
}

// TODO 2 : listerProduits envoie la requête
//              SELECT id, nom, prix, quantite FROM produits ORDER BY nom
//          avec $pdo->query(...), puis retourne TOUTES les lignes avec ->fetchAll().
function listerProduits(PDO $pdo): array
{
    return [];
}
