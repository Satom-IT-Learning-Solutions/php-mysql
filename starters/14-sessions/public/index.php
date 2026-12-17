<?php
// TODO 3 : démarrez la session ici, avant toute autre instruction.

// Charge les fonctions de src/catalogue.php pour pouvoir les appeler dans cette page.
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/donnees.php';
require_once __DIR__ . '/../src/produits.php';
require_once __DIR__ . '/../src/panier.php';

// Une variable PHP commence par $. Le signe = lui donne une valeur.
// Un texte s'écrit entre guillemets. Chaque instruction se termine par ;
$nomBoutique = "La papeterie du campus";

$nomProduit = "Cahier <A5>";

$prix = 3.2;

$quantite = 12;

$motCle = trim($_GET['q'] ?? '');

$produits = rechercherProduitsBd(connexion(), $motCle);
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

    <!-- TODO 3 (suite) : après « Articles dans le panier : », affichez nombreArticlesPanier(). -->
    <p><a href="panier.php">Articles dans le panier : </a></p>

    <h2>Tous les produits</h2>
    <p><a href="ajouter.php">Ajouter un produit</a></p>
    <form method="get" action="index.php">
        <label for="q">Rechercher un produit</label>
        <input id="q" name="q" value="<?= e($motCle) ?>">
        <button type="submit">Rechercher</button>
    </form>

    <?php if ($produits === []): ?>
        <p>Aucun produit ne correspond à « <?= e($motCle) ?> ».</p>
    <?php endif; ?>
    <ul>
        <?php foreach ($produits as $produit): ?>
            <li>
                <?= e($produit['nom']) ?> — <?= formaterPrix($produit['prix']) ?> — <?= etatStock($produit['quantite']) ?>
                <a href="modifier.php?id=<?= $produit['id'] ?>">Modifier</a>
                <form method="post" action="panier.php">
                    <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
                <form method="post" action="supprimer.php">
                    <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
