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

// TODO 1 : lisez le mot-clé envoyé par le formulaire de recherche (champ « q »)
//          sans provoquer d'avertissement s'il est absent, et retirez les espaces autour.
$motCle = "";

// TODO 3 : ne gardez que les produits qui correspondent à $motCle, grâce à rechercherProduits.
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

    <h2><?= e($nomProduit) ?></h2>

    <p>Prix : <?= formaterPrix($prix) ?></p>
    <p>Quantité en stock : <?= $quantite ?></p>

    <p>État du stock : <?= etatStock($quantite) ?></p>

    <h2>Tous les produits</h2>
    <form method="get" action="index.php">
        <label for="q">Rechercher un produit</label>
        <input id="q" name="q" value="<?= e($motCle) ?>">
        <button type="submit">Rechercher</button>
    </form>

    <!-- TODO 4 : si $produits est vide, affichez « Aucun produit ne correspond à « … ». »
         avec le mot-clé échappé à la place des points de suspension. -->
    <ul>
        <?php foreach ($produits as $produit): ?>
            <li><?= e($produit['nom']) ?> — <?= formaterPrix($produit['prix']) ?> — <?= etatStock($produit['quantite']) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
