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

// EXEMPLE COMMENTÉ
// if (condition) { ... } else { ... } : exécute le premier bloc si la condition est vraie,
// sinon le bloc après else. Une fonction s'arrête dès qu'elle rencontre return.
// Règle de la boutique : un produit est « Premium » à partir de 50 €, 50 € compris.
function niveauPrix(float $prix): string
{
    if ($prix > 50) {
        return "Premium";
    } else {
        return "Standard";
    }
}

// TODO 1 : dans etatStock, si $quantite est inférieure ou égale à 0, retournez "Rupture".
// TODO 2 : sinon, si $quantite est inférieure ou égale à 5, retournez "Stock faible" (utilisez elseif).
// TODO 3 : dans tous les autres cas, retournez "En stock" (utilisez else).
//          Remplacez la ligne return ""; par votre if / elseif / else.
function etatStock(int $quantite): string
{
    return "";
}
