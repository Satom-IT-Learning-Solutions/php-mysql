<?php
// Vérifie la syntaxe de tous les fichiers PHP du dépôt (hors vendor/).
// Utilisation, depuis la racine du dépôt : php outils/verifier-syntaxe.php

$racine = dirname(__DIR__);
$fichiers = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS));
$erreurs = 0;
$total = 0;

foreach ($fichiers as $fichier) {
    $chemin = $fichier->getPathname();
    if ($fichier->getExtension() !== 'php' || preg_match('#[/\\\\](vendor|\.git)[/\\\\]#', $chemin)) {
        continue;
    }
    $total++;
    $sortie = [];
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($chemin) . ' 2>&1', $sortie, $code);
    if ($code !== 0) {
        $erreurs++;
        echo implode("\n", $sortie) . "\n";
    }
}

echo "$total fichier(s) PHP vérifié(s), $erreurs erreur(s) de syntaxe.\n";
exit($erreurs === 0 ? 0 : 1);
