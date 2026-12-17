<?php
$valeurGet = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$valeurPost = isset($_POST["produit"]) ? trim($_POST["produit"]) : "";
$erreurGet = "";
$erreurPost = "";

// TODO ex-03 : si $valeurGet est vide, renseignez $erreurGet.
// TODO ex-03 : si $valeurPost est vide ou trop longue, renseignez $erreurPost.
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Recherche et formulaire</title>
</head>
<body>
    <h1>Rechercher un produit</h1>
    <form method="get" action="recherche.php">
        <label for="q">Mot-cle</label>
        <input id="q" name="q" value="<?= htmlspecialchars($valeurGet, ENT_QUOTES, "UTF-8") ?>">
        <button type="submit">Rechercher</button>
    </form>
    <?php if ($valeurGet !== "" && $erreurGet === ""): ?>
        <p>Mot-cle recherche : <?= htmlspecialchars($valeurGet, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <?php if ($erreurGet !== ""): ?>
        <p><?= htmlspecialchars($erreurGet, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <h2>Proposer un produit</h2>
    <form method="post" action="recherche.php">
        <label for="produit">Nom du produit</label>
        <input id="produit" name="produit" value="<?= htmlspecialchars($valeurPost, ENT_QUOTES, "UTF-8") ?>">
        <button type="submit">Envoyer</button>
    </form>
    <?php if ($erreurPost !== ""): ?>
        <p><?= htmlspecialchars($erreurPost, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
</body>
</html>
