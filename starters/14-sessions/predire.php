<?php
// Extrait à prédire (exercice 14).
// En ligne de commande, il n'y a pas de navigateur : on remplit $_SESSION à la main.
// Lancez-le depuis la racine du dépôt : php starters/14-sessions/predire.php

$_SESSION = [];

$_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;
$_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;
echo $_SESSION['visites'];
echo "\n";

$_SESSION['panier'][3] = 2;
echo count($_SESSION['panier']);
echo "\n";
