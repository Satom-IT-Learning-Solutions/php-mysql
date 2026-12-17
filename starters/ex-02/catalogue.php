<?php

/**
 * Calcule la valeur d'un produit en stock.
 *
 * TODO ex-02 : faites retourner $prix * $quantite.
 * Les quantites negatives sont considerees comme egales a 0.
 */
function calculerValeurStock(float $prix, int $quantite): float
{
    if ($prix < 0) {
        return 0.0;
    }

    if ($quantite < 0) {
        return 0.0;
    }

    // TODO : remplacer cette valeur de depart par le calcul attendu.
    return 0.0;
}

/**
 * Compte les produits en rupture de stock.
 */
function compterProduitsEnRupture(array $produits): int
{
    // TODO : parcourir $produits et compter ceux dont quantite vaut 0.
    return 0;
}

/**
 * Retourne les noms des produits en rupture.
 */
function nomsProduitsEnRupture(array $produits): array
{
    // TODO : parcourir $produits et ajouter les noms dont quantite vaut 0.
    return [];
}
