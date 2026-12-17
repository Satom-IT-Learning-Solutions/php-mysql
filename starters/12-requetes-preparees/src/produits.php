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

    return new PDO($dsn, $config['utilisateur'], $config['mot_de_passe'], $options);
}

function listerProduits(PDO $pdo): array
{
    $requete = $pdo->query("SELECT id, nom, prix, quantite FROM produits ORDER BY nom");

    return $requete->fetchAll();
}

function compterProduitsBd(PDO $pdo): int
{
    $requete = $pdo->query("SELECT COUNT(*) FROM produits");

    return $requete->fetchColumn();
}

// Recherche des produits dont le nom contient $motCle, triés par nom.
// Elle semble fonctionner... mais lisez la section 5 de la fiche avant de l'utiliser.
// TODO 1 : réécrivez cette fonction avec une requête préparée : un marqueur :motif dans le SQL,
//          puis prepare(), execute() avec la valeur '%' . $motCle . '%', et fetchAll().
function rechercherProduitsBd(PDO $pdo, string $motCle): array
{
    $sql = "SELECT id, nom, prix, quantite FROM produits WHERE nom LIKE '%" . $motCle . "%' ORDER BY nom";

    return $pdo->query($sql)->fetchAll();
}

// TODO 2 : ajouterProduit insère le produit reçu ($produit['nom'], $produit['prix'],
//          $produit['quantite']) avec une requête INSERT préparée et trois marqueurs nommés.
// TODO 3 : elle retourne ensuite l'identifiant du produit créé, converti en nombre entier :
//          (int) $pdo->lastInsertId()
function ajouterProduit(PDO $pdo, array $produit): int
{
    return 0;
}
