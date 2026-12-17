<?php
// Charge les fonctions de src/catalogue.php pour pouvoir les appeler dans cette page.
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/donnees.php';

// Une variable PHP commence par $. Le signe = lui donne une valeur.
// Un texte s'écrit entre guillemets. Chaque instruction se termine par ;
$nomBoutique = "La papeterie du campus";

$nomProduit = "Cahier";

$prix = 3.2;

$quantite = 12;

// TODO 3 : remplacez [] par un appel à produitsDemo(), qui retourne la liste des produits.
$produits = [];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Catalogue</title>
</head>
<body>
    <h1><?= $nomBoutique ?></h1>

    <h2><?= $nomProduit ?></h2>

    <p>Prix : <?= formaterPrix($prix) ?></p>
    <p>Quantité en stock : <?= $quantite ?></p>

    <p>État du stock : <?= etatStock($quantite) ?></p>

    <h2>Tous les produits</h2>
    <ul>
        <?php foreach ($produits as $produit): ?>
            <!-- TODO 4 : complétez ce <li> pour afficher le nom du produit, son prix formaté
                 avec formaterPrix et son état avec etatStock, séparés par « — ».
                 Exemple de ligne attendue : Cahier — 3,20 € — En stock -->
            <li></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
