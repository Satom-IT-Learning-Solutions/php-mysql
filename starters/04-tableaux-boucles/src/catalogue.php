<?php
// Fonctions du catalogue. Ce fichier grandit d'exercice en exercice.

// function       : mot-clé qui déclare une fonction ;
// prixTTC        : nom de la fonction ;
// float $prixHT  : paramètre, c'est-à-dire la valeur reçue (ici un nombre décimal) ;
// : float        : type de la valeur retournée ;
// return         : renvoie le résultat à l'endroit où la fonction est appelée.
function prixTTC(float $prixHT): float
{
    return $prixHT * 1.2;
}

function formaterPrix(float $prix): string
{
    return number_format($prix, 2, ',', ' ') . " €";
}

function libelleProduit(string $nom, float $prix): string
{
    return $nom . " : " . formaterPrix($prix);
}

// if (condition) { ... } else { ... } : exécute le premier bloc si la condition est vraie,
// sinon le bloc après else. Une fonction s'arrête dès qu'elle rencontre return.
// Règle de la boutique : un produit est « Premium » à partir de 50 €, 50 € compris.
function niveauPrix(float $prix): string
{
    if ($prix >= 50) {
        return "Premium";
    } else {
        return "Standard";
    }
}

function etatStock(int $quantite): string
{
    if ($quantite <= 0) {
        return "Rupture";
    } elseif ($quantite <= 5) {
        return "Stock faible";
    } else {
        return "En stock";
    }
}

function fraisDePort(float $montant): float
{
    if ($montant >= 50) {
        return 0.0;
    }

    return 4.9;
}

// EXEMPLE COMMENTÉ
// $produit['nom'] lit la valeur rangée sous la clé 'nom' d'un tableau associatif.
// foreach ($produits as $produit) répète le bloc une fois par élément de $produits ;
// à chaque tour, $produit contient l'élément suivant.
// $noms[] = ... ajoute une valeur à la fin du tableau $noms.
function nomsProduits(array $produits): array
{
    $noms = [];
    foreach ($produits as $produit) {
        $noms[] = $produit['nom'];
    }

    return $noms;
}

// TODO 1 : valeurStock reçoit UN produit (tableau associatif).
//          Si sa quantité est inférieure ou égale à 0, retournez 0.0 ;
//          sinon retournez son prix multiplié par sa quantité.
function valeurStock(array $produit): float
{
    return -1.0;
}

// TODO 2 : compterRuptures reçoit une LISTE de produits.
//          Créez un compteur à 0, parcourez la liste avec foreach,
//          ajoutez 1 au compteur pour chaque produit dont la quantité est <= 0,
//          puis retournez le compteur.
function compterRuptures(array $produits): int
{
    return -1;
}
