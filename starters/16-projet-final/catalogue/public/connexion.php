<?php
session_start();
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/produits.php';
require_once __DIR__ . '/../src/utilisateurs.php';

$identifiant = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $id = verifierConnexion(connexion(), $identifiant, $_POST['mot_de_passe'] ?? '');
    if ($id !== null) {
        connecter($id);
        // header('Location: ...') demande au navigateur d'aller sur une autre page ;
        // exit arrête le script ici : rien d'autre ne doit être envoyé.
        header('Location: index.php');
        exit;
    }
    // Même message pour un identifiant inconnu et un mauvais mot de passe :
    // on ne révèle pas quels identifiants existent.
    $erreur = "Identifiant ou mot de passe incorrect.";
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>
    <?php if ($erreur !== ''): ?>
        <p><strong><?= e($erreur) ?></strong></p>
    <?php endif; ?>
    <form method="post" action="connexion.php">
        <p>
            <label for="identifiant">Identifiant</label>
            <input id="identifiant" name="identifiant" value="<?= e($identifiant) ?>">
        </p>
        <p>
            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" name="mot_de_passe" type="password">
        </p>
        <button type="submit">Se connecter</button>
    </form>
    <p><a href="index.php">Retour au catalogue</a></p>
</body>
</html>
