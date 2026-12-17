<?php
// Fonctions de la session : compteur de visites et panier.
// Le panier est rangé dans $_SESSION['panier'] : il associe l'id d'un produit à une quantité,
// par exemple [3 => 2, 5 => 1] (2 produits n° 3 et 1 produit n° 5).
// Ces fonctions lisent et modifient $_SESSION : la page doit avoir appelé session_start() avant.

// EXEMPLE COMMENTÉ
// $_SESSION['visites'] ?? 0 lit le compteur, ou 0 s'il n'existe pas encore.
// La nouvelle valeur est rangée dans la session : elle sera retrouvée à la requête suivante.
function incrementerVisites(): int
{
    $_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;

    return $_SESSION['visites'];
}

// TODO 1 : ajouterAuPanier ajoute 1 à la quantité du produit $id dans $_SESSION['panier'].
//          Si le produit n'est pas encore dans le panier, sa quantité part de 0.
//          Le type void signifie que la fonction ne retourne rien.
function ajouterAuPanier(int $id): void
{
}

// TODO 2 : nombreArticlesPanier retourne la somme des quantités du panier,
//          et 0 si le panier n'existe pas encore.
function nombreArticlesPanier(): int
{
    return -1;
}
