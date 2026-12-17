<?php
// Fonctions du catalogue. Ce fichier grandit d'exercice en exercice.

// EXEMPLE COMMENTÉ
// function       : mot-clé qui déclare une fonction ;
// prixTTC        : nom de la fonction ;
// float $prixHT  : paramètre, c'est-à-dire la valeur reçue (ici un nombre décimal) ;
// : float        : type de la valeur retournée ;
// return         : renvoie le résultat à l'endroit où la fonction est appelée.
function prixTTC(float $prixHT): float
{
    return $prixHT * 1.2;
}

// TODO 1 : dans formaterPrix, remplacez "" par un appel à number_format pour obtenir
//          le prix avec 2 décimales, une virgule décimale et une espace entre les milliers.
//          Exemple : formaterPrix(1234.5) doit alors retourner "1 234,50".
// TODO 2 : collez ensuite " €" (une espace puis le symbole euro) à la fin du texte,
//          avec l'opérateur . (point). Exemple final : formaterPrix(3.2) retourne "3,20 €".
function formaterPrix(float $prix): string
{
    return "";
}
