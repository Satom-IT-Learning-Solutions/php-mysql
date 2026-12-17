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
function rechercherProduitsBd(PDO $pdo, string $motCle): array
{
    $requete = $pdo->prepare("SELECT id, nom, prix, quantite FROM produits WHERE nom LIKE :motif ORDER BY nom");
    $requete->execute(['motif' => '%' . $motCle . '%']);

    return $requete->fetchAll();
}

function ajouterProduit(PDO $pdo, array $produit): int
{
    $requete = $pdo->prepare("INSERT INTO produits (nom, prix, quantite) VALUES (:nom, :prix, :quantite)");
    $requete->execute([
        'nom' => $produit['nom'],
        'prix' => $produit['prix'],
        'quantite' => $produit['quantite'],
    ]);

    return (int) $pdo->lastInsertId();
}

function trouverProduit(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare("SELECT id, nom, prix, quantite FROM produits WHERE id = :id");
    $requete->execute(['id' => $id]);
    $produit = $requete->fetch();
    if ($produit === false) {
        return null;
    }

    return $produit;
}

// TODO 1 : modifierProduit remplace le nom, le prix et la quantité du produit $id par ceux de $produit.
//          Elle retourne false, sans rien modifier, si aucun produit n'a cet identifiant
//          (réutilisez trouverProduit), et true sinon.
function modifierProduit(PDO $pdo, int $id, array $produit): bool
{
    return false;
}

// TODO 2 : supprimerProduit supprime le produit $id avec une requête DELETE préparée,
//          et retourne true si une ligne a été supprimée, false sinon ($requete->rowCount()).
function supprimerProduit(PDO $pdo, int $id): bool
{
    return false;
}
