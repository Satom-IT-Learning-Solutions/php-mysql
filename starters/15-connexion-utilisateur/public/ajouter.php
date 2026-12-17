<?php
// EXEMPLE COMMENTÉ : page réservée aux utilisateurs connectés.
// Un visiteur non connecté est renvoyé vers connexion.php, et la page s'arrête avec exit.
session_start();
require_once __DIR__ . '/../src/utilisateurs.php';
if (estConnecte() === false) {
    header('Location: connexion.php');
    exit;
}

require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/produits.php';

// Valeurs affichées dans le formulaire (vides à la première visite).
$donnees = ['nom' => '', 'prix' => '', 'quantite' => ''];
$erreurs = [];
$succes = false;
$idCree = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees['nom'] = trim($_POST['nom'] ?? '');
    $donnees['prix'] = trim($_POST['prix'] ?? '');
    $donnees['quantite'] = trim($_POST['quantite'] ?? '');
    $erreurs = validerProduit($donnees);
    if ($erreurs === []) {
        $succes = true;
        $idCree = ajouterProduit(connexion(), $donnees);
    }
}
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
        <p>Produit ajouté : <?= e($donnees['nom']) ?> (n° <?= $idCree ?>)</p>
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
            <?php if (isset($erreurs['prix'])): ?>
                <strong><?= e($erreurs['prix']) ?></strong>
            <?php endif; ?>
        </p>
        <p>
            <label for="quantite">Quantité</label>
            <input id="quantite" name="quantite" value="<?= e($donnees['quantite']) ?>">
            <?php if (isset($erreurs['quantite'])): ?>
                <strong><?= e($erreurs['quantite']) ?></strong>
            <?php endif; ?>
        </p>
        <button type="submit">Valider</button>
    </form>
</body>
</html>
