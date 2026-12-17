<?php
// Charge les fonctions de src/catalogue.php pour pouvoir les appeler dans cette page.
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/donnees.php';

// Une variable PHP commence par $. Le signe = lui donne une valeur.
// Un texte s'écrit entre guillemets. Chaque instruction se termine par ;
$nomBoutique = "La papeterie du campus";

$nomProduit = "Cahier <A5>";

$prix = 3.2;

$quantite = 12;

$produits = produitsDemo();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Catalogue</title>
</head>
<body>
    <h1><?= $nomBoutique ?></h1>

    <!-- TODO 3 : affichez aussi $nomProduit à travers e() : « Cahier <A5> » doit apparaître en entier. -->
    <h2><?= $nomProduit ?></h2>

    <p>Prix : <?= formaterPrix($prix) ?></p>
    <p>Quantité en stock : <?= $quantite ?></p>

    <p>État du stock : <?= etatStock($quantite) ?></p>

    <h2>Tous les produits</h2>
    <ul>
        <?php foreach ($produits as $produit): ?>
            <!-- TODO 2 : le nom d'un produit vient des données, pas de vous : faites-le passer par e(). -->
            <li><?= $produit['nom'] ?> — <?= formaterPrix($produit['prix']) ?> — <?= etatStock($produit['quantite']) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
