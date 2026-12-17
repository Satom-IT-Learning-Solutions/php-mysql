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

function valeurStock(array $produit): float
{
    if ($produit['quantite'] <= 0) {
        return 0.0;
    }

    return $produit['prix'] * $produit['quantite'];
}

function compterRuptures(array $produits): int
{
    $compteur = 0;
    foreach ($produits as $produit) {
        if ($produit['quantite'] <= 0) {
            $compteur = $compteur + 1;
        }
    }

    return $compteur;
}

function valeurTotale(array $produits): float
{
    $total = 0.0;
    foreach ($produits as $produit) {
        $total = $total + valeurStock($produit);
    }

    return $total;
}

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function ligneProduit(array $produit): string
{
    return "<li>" . e($produit['nom']) . " — " . formaterPrix($produit['prix']) . " — " . etatStock($produit['quantite']) . "</li>";
}

// TODO 2 : rechercherProduits retourne seulement les produits dont le nom contient $motCle,
//          sans tenir compte des majuscules. Si $motCle est vide, elle retourne tous les produits.
//          Pour l'instant, elle retourne toujours la liste complète.
function rechercherProduits(array $produits, string $motCle): array
{
    return $produits;
}
