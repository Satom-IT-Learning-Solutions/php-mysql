<?php
// Fonctions de la session : compteur de visites et panier.
// Le panier est rangé dans $_SESSION['panier'] : il associe l'id d'un produit à une quantité,
// par exemple [3 => 2, 5 => 1] (2 produits n° 3 et 1 produit n° 5).
// Ces fonctions lisent et modifient $_SESSION : la page doit avoir appelé session_start() avant.

// $_SESSION['visites'] ?? 0 lit le compteur, ou 0 s'il n'existe pas encore.
// La nouvelle valeur est rangée dans la session : elle sera retrouvée à la requête suivante.
function incrementerVisites(): int
{
    $_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;

    return $_SESSION['visites'];
}

function ajouterAuPanier(int $id): void
{
    $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
}

function nombreArticlesPanier(): int
{
    $total = 0;
    foreach ($_SESSION['panier'] ?? [] as $quantite) {
        $total = $total + $quantite;
    }

    return $total;
}

function viderPanier(): void
{
    unset($_SESSION['panier']);
}
