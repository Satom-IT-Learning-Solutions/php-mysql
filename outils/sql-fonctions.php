<?php
// Fonctions partagées par outils/sql.php et par les tests.
// Vous n'avez pas besoin de lire ce fichier pour suivre le cours.

/**
 * Découpe le contenu d'un fichier SQL en instructions.
 * Les lignes qui commencent par « -- » sont des commentaires et sont ignorées.
 * Chaque instruction se termine par un point-virgule en fin de ligne.
 */
function instructionsSql(string $contenu): array
{
    $lignes = [];
    foreach (preg_split('/\R/', $contenu) as $ligne) {
        if (str_starts_with(ltrim($ligne), '--')) {
            continue;
        }
        $lignes[] = $ligne;
    }

    $instructions = [];
    foreach (preg_split('/;\s*(\R|$)/', implode("\n", $lignes)) as $morceau) {
        if (trim($morceau) !== '') {
            $instructions[] = trim($morceau);
        }
    }

    return $instructions;
}

/** Ouvre une connexion au serveur MySQL, sans choisir de base. */
function connexionServeur(array $config): PDO
{
    $dsn = 'mysql:host=' . $config['hote'] . ';port=' . $config['port'] . ';charset=utf8mb4';

    return new PDO($dsn, $config['utilisateur'], $config['mot_de_passe'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

/** Crée la base si besoin et la sélectionne. */
function utiliserBase(PDO $pdo, string $base): void
{
    $nom = '`' . str_replace('`', '', $base) . '`';
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $nom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE $nom");
}

/**
 * Exécute une instruction SQL.
 * Retourne les lignes obtenues pour une lecture (SELECT), ou null pour une modification.
 */
function executerInstruction(PDO $pdo, string $instruction): ?array
{
    $requete = $pdo->query($instruction);
    if ($requete->columnCount() > 0) {
        return $requete->fetchAll();
    }

    return null;
}
