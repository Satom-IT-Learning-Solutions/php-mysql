<?php
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/panier.php';

// TODO 4 : démarrez la session (première instruction de la page), puis, si la page est appelée
//          en POST, ajoutez au panier le produit dont l'identifiant arrive dans le champ « id ».
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Panier</title>
</head>
<body>
    <h1>Panier</h1>
    <p>Articles dans le panier : <?= nombreArticlesPanier() ?></p>
    <p><a href="index.php">Retour au catalogue</a></p>
</body>
</html>
