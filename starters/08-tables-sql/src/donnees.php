<?php
// Données de démonstration : une liste de produits.
// Chaque produit est un tableau associatif avec les clés 'nom', 'prix' et 'quantite'.

function produitsDemo(): array
{
    return [
        ['nom' => 'Cahier', 'prix' => 3.2, 'quantite' => 12],
        ['nom' => 'Stylo', 'prix' => 1.5, 'quantite' => 0],
        ['nom' => 'Classeur', 'prix' => 4.9, 'quantite' => 3],
        ['nom' => 'Agenda', 'prix' => 12.0, 'quantite' => 7],
        ['nom' => '<b>Feutre</b> fluo', 'prix' => 2.0, 'quantite' => 25],
    ];
}
