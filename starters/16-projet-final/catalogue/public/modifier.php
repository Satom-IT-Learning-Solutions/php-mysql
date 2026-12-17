<?php
session_start();
require_once __DIR__ . '/../src/utilisateurs.php';
if (estConnecte() === false) {
    header('Location: connexion.php');
    exit;
}

require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/produits.php';

// L'identifiant arrive dans l'adresse (modifier.php?id=3) ou, après envoi, dans un champ caché.
// (int) convertit le texte reçu en nombre entier : "3" devient 3, "abc" devient 0.
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$pdo = connexion();
$produit = trouverProduit($pdo, $id);

$donnees = ['nom' => '', 'prix' => '', 'quantite' => ''];
$erreurs = [];
$succes = false;

if ($produit !== null) {
    $donnees['nom'] = $produit['nom'];
    $donnees['prix'] = $produit['prix'];
    $donnees['quantite'] = $produit['quantite'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $donnees['nom'] = trim($_POST['nom'] ?? '');
        $donnees['prix'] = trim($_POST['prix'] ?? '');
        $donnees['quantite'] = trim($_POST['quantite'] ?? '');
        $erreurs = validerProduit($donnees);
        if ($erreurs === []) {
            modifierProduit($pdo, $id, $donnees);
            $succes = true;
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier un produit</title>
</head>
<body>
    <h1>Modifier un produit</h1>
    <p><a href="index.php">Retour au catalogue</a></p>

    <?php if ($produit === null): ?>
        <p>Produit introuvable.</p>
    <?php else: ?>
        <?php if ($succes): ?>
            <p>Produit modifié : <?= e($donnees['nom']) ?></p>
        <?php endif; ?>

        <form method="post" action="modifier.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <p>
                <label for="nom">Nom</label>
                <input id="nom" name="nom" value="<?= e($donnees['nom']) ?>">
                <?php if (isset($erreurs['nom'])): ?><strong><?= e($erreurs['nom']) ?></strong><?php endif; ?>
            </p>
            <p>
                <label for="prix">Prix</label>
                <input id="prix" name="prix" value="<?= e($donnees['prix']) ?>">
                <?php if (isset($erreurs['prix'])): ?><strong><?= e($erreurs['prix']) ?></strong><?php endif; ?>
            </p>
            <p>
                <label for="quantite">Quantité</label>
                <input id="quantite" name="quantite" value="<?= e($donnees['quantite']) ?>">
                <?php if (isset($erreurs['quantite'])): ?><strong><?= e($erreurs['quantite']) ?></strong><?php endif; ?>
            </p>
            <button type="submit">Enregistrer</button>
        </form>
    <?php endif; ?>
</body>
</html>
