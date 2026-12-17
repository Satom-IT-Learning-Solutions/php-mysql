<?php
// Paramètres de connexion à MySQL utilisés par les exercices, les outils et les tests.
// Valeurs par défaut : celles de XAMPP (utilisateur root, sans mot de passe).
// Pour d'autres réglages, copiez config.local.exemple.php en config.local.php.
// Les variables d'environnement DB_HOTE, DB_PORT, DB_BASE, DB_UTILISATEUR et
// DB_MOT_DE_PASSE, si elles existent, sont prioritaires (utilisé par GitHub Actions).

$config = [
    'hote' => '127.0.0.1',
    'port' => 3306,
    'base' => 'atelier_php',
    'utilisateur' => 'root',
    'mot_de_passe' => '',
];

$fichierLocal = __DIR__ . '/../config.local.php';
if (is_file($fichierLocal)) {
    $config = array_merge($config, require $fichierLocal);
}

$variables = [
    'hote' => 'DB_HOTE',
    'port' => 'DB_PORT',
    'base' => 'DB_BASE',
    'utilisateur' => 'DB_UTILISATEUR',
    'mot_de_passe' => 'DB_MOT_DE_PASSE',
];
foreach ($variables as $cle => $variable) {
    $valeur = getenv($variable);
    if ($valeur !== false) {
        $config[$cle] = $valeur;
    }
}

return $config;
