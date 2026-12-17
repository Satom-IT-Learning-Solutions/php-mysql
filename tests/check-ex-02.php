<?php

require_once __DIR__ . '/../starters/ex-02/catalogue.php';

$echecs = 0;

function testEqual(string $nom, $attendu, $observe, string $piste): void
{
    if ($attendu === $observe) {
        echo "[TEST] Reussi : {$nom}\n";
        return;
    }

    echo "[TEST] Echec : {$nom}\n";
    echo "  Attendu : " . var_export($attendu, true) . "\n";
    echo "  Observe : " . var_export($observe, true) . "\n";
    echo "  Prochaine piste : {$piste}\n";
    global $echecs;
    $echecs++;
}

$prixNormal = calculerValeurStock(12.5, 3);
testEqual(
    'calculerValeurStock avec des valeurs normales',
    37.5,
    $prixNormal,
    'multipliez le prix par la quantite, pas par une chaine de caracteres'
);

testEqual(
    'calculerValeurStock avec une quantite nulle',
    0.0,
    calculerValeurStock(12.5, 0),
    'verifiez que le produit donne zero quand la quantite vaut zero'
);

testEqual(
    'calculerValeurStock avec une quantite negative',
    0.0,
    calculerValeurStock(12.5, -2),
    'traitez une quantite negative comme une valeur invalide'
);

$produits = [
    ['nom' => 'Stylo', 'prix' => 1.5, 'quantite' => 0],
    ['nom' => 'Classeur', 'prix' => 4.0, 'quantite' => 3],
    ['nom' => 'Cahier', 'prix' => 2.5, 'quantite' => 0],
];

testEqual(
    'compterProduitsEnRupture',
    2,
    compterProduitsEnRupture($produits),
    'parcourez chaque produit et comparez sa quantite a zero'
);

testEqual(
    'nomsProduitsEnRupture',
    ['Stylo', 'Cahier'],
    nomsProduitsEnRupture($produits),
    'conservez l ordre du tableau et ajoutez seulement les noms en rupture'
);

testEqual(
    'compterProduitsEnRupture avec une liste vide',
    0,
    compterProduitsEnRupture([]),
    'une liste vide ne contient aucun produit en rupture'
);

exit($echecs === 0 ? 0 : 1);
