<?php
// Extrait à prédire (exercice 05).
// Lancez-le depuis la racine du dépôt : php starters/05-echappement-html/predire.php

$texte = "<b>Promo</b> & 'soldes'";

echo $texte;
echo "\n";

echo htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
echo "\n";
