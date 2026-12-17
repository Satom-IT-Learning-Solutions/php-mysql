<?php
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/produits.php';

$message = "Aucune suppression : utilisez le bouton Supprimer du catalogue.";

// TODO 4 : seulement si la page est appelée en POST, lisez l'identifiant envoyé (champ « id »)
//          converti en entier, appelez supprimerProduit, puis remplacez $message par
//          « Produit supprimé. » ou « Produit introuvable. » selon le résultat.
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Supprimer un produit</title>
</head>
<body>
    <h1>Supprimer un produit</h1>
    <p><?= e($message) ?></p>
    <p><a href="index.php">Retour au catalogue</a></p>
</body>
</html>
