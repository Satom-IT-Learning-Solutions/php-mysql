<?php
// EXEMPLE COMMENTÉ
// Une variable PHP commence par $. Le signe = lui donne une valeur.
// Un texte s'écrit entre guillemets. Chaque instruction se termine par ;
$nomBoutique = "La papeterie du campus";

// TODO 1 : entre les guillemets ci-dessous, écrivez le nom d'un produit,
//          par exemple Cahier. Gardez les guillemets.
$nomProduit = "";

// TODO 2 : remplacez 0 par le prix du produit, SANS guillemets,
//          avec un point comme séparateur décimal, par exemple 3.2
$prix = 0;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Catalogue</title>
</head>
<body>
    <!-- EXEMPLE COMMENTÉ : la balise courte PHP ci-dessous affiche la valeur de $nomBoutique. -->
    <h1><?= $nomBoutique ?></h1>

    <!-- TODO 3 : entre <h2> et </h2>, affichez $nomProduit en imitant la ligne du h1. -->
    <h2></h2>

    <!-- TODO 4 : juste après « Prix : », affichez $prix de la même façon. -->
    <p>Prix : </p>
</body>
</html>
