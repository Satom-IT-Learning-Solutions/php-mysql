<?php
require_once __DIR__ . '/../src/catalogue.php';

// Valeurs affichées dans le formulaire (vides à la première visite).
$donnees = ['nom' => '', 'prix' => '', 'quantite' => ''];
$erreurs = [];
$succes = false;

// TODO 1 : si le formulaire a été envoyé en POST, remplissez $donnees avec les trois
//          champs reçus (sans espaces autour), validez-les avec validerProduit,
//          rangez le résultat dans $erreurs, et mettez $succes à true s'il n'y a aucune erreur.
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter un produit</title>
</head>
<body>
    <h1>Ajouter un produit</h1>
    <p><a href="index.php">Retour au catalogue</a></p>

    <?php if ($succes): ?>
        <p>Produit valide : <?= e($donnees['nom']) ?></p>
    <?php endif; ?>

    <form method="post" action="ajouter.php">
        <p>
            <label for="nom">Nom</label>
            <input id="nom" name="nom" value="<?= e($donnees['nom']) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <strong><?= e($erreurs['nom']) ?></strong>
            <?php endif; ?>
        </p>
        <p>
            <label for="prix">Prix (en euros, avec un point : 3.20)</label>
            <input id="prix" name="prix" value="<?= e($donnees['prix']) ?>">
            <!-- TODO 4 : comme pour le nom, affichez ici l'erreur du prix si elle existe. -->
        </p>
        <p>
            <label for="quantite">Quantité</label>
            <input id="quantite" name="quantite" value="<?= e($donnees['quantite']) ?>">
            <!-- TODO 4 (suite) : affichez ici l'erreur de la quantité si elle existe. -->
        </p>
        <button type="submit">Valider</button>
    </form>
</body>
</html>
