<?php
// Extrait à prédire (exercice 06).
// Lancez-le depuis la racine du dépôt : php starters/06-formulaire-get/predire.php
// Ici, on remplit $_GET à la main pour imiter l'adresse : index.php?q=++Cahier++

$_GET = ['q' => '  Cahier  '];

$motCle = trim($_GET['q'] ?? '');
echo "[" . $motCle . "]";
echo "\n";

$autre = trim($_GET['page'] ?? '');
echo "[" . $autre . "]";
echo "\n";

if (str_contains(mb_strtolower('Classeur'), mb_strtolower('SEUR'))) {
    echo "trouvé";
} else {
    echo "absent";
}
echo "\n";
