<?php
// Exécute un fichier SQL sur la base « atelier_php » et affiche les résultats.
// Utilisation, depuis la racine du dépôt :
//     php outils/sql.php starters/08-tables-sql/sql/schema.sql

require __DIR__ . '/sql-fonctions.php';

if ($argc < 2) {
    fwrite(STDERR, "Indiquez le fichier SQL à exécuter, par exemple :\n");
    fwrite(STDERR, "    php outils/sql.php starters/08-tables-sql/sql/schema.sql\n");
    exit(1);
}

$fichier = $argv[1];
if (!is_file($fichier)) {
    fwrite(STDERR, "Fichier introuvable : $fichier\n");
    fwrite(STDERR, "Vérifiez le chemin et lancez la commande depuis la racine du dépôt.\n");
    exit(1);
}

$config = require __DIR__ . '/config.php';

try {
    $pdo = connexionServeur($config);
    utiliserBase($pdo, $config['base']);
} catch (PDOException $erreur) {
    fwrite(STDERR, "Impossible de se connecter à MySQL ({$config['hote']}:{$config['port']}, utilisateur « {$config['utilisateur']} »).\n");
    fwrite(STDERR, "Message de MySQL : " . $erreur->getMessage() . "\n");
    fwrite(STDERR, "Piste : MySQL est-il démarré ? Voir docs/00-installation.md, section « Vérifier MySQL ».\n");
    exit(1);
}

$instructions = instructionsSql(file_get_contents($fichier));
if ($instructions === []) {
    echo "Le fichier ne contient aucune instruction SQL (seulement des commentaires ?).\n";
    exit(0);
}

foreach ($instructions as $numero => $instruction) {
    try {
        $lignes = executerInstruction($pdo, $instruction);
    } catch (PDOException $erreur) {
        fwrite(STDERR, "\nErreur SQL dans $fichier, instruction n° " . ($numero + 1) . " :\n");
        fwrite(STDERR, $instruction . "\n");
        fwrite(STDERR, "Message de MySQL : " . ($erreur->errorInfo[2] ?? $erreur->getMessage()) . "\n");
        exit(1);
    }

    if ($lignes === null) {
        echo "OK : " . strtok($instruction, "\n") . "\n";
        continue;
    }

    afficherTableau($lignes);
}

/** Affiche des lignes sous forme de tableau texte. */
function afficherTableau(array $lignes): void
{
    if ($lignes === []) {
        echo "(aucune ligne)\n";
        return;
    }

    $colonnes = array_keys($lignes[0]);
    $largeurs = [];
    foreach ($colonnes as $colonne) {
        $largeurs[$colonne] = mb_strlen($colonne);
        foreach ($lignes as $ligne) {
            $largeurs[$colonne] = max($largeurs[$colonne], mb_strlen((string) $ligne[$colonne]));
        }
    }

    $separateur = '+';
    foreach ($colonnes as $colonne) {
        $separateur .= str_repeat('-', $largeurs[$colonne] + 2) . '+';
    }

    echo $separateur . "\n|";
    foreach ($colonnes as $colonne) {
        echo ' ' . $colonne . str_repeat(' ', $largeurs[$colonne] - mb_strlen($colonne)) . ' |';
    }
    echo "\n" . $separateur . "\n";
    foreach ($lignes as $ligne) {
        echo '|';
        foreach ($colonnes as $colonne) {
            $valeur = $ligne[$colonne] === null ? 'NULL' : (string) $ligne[$colonne];
            echo ' ' . $valeur . str_repeat(' ', $largeurs[$colonne] - mb_strlen($valeur)) . ' |';
        }
        echo "\n";
    }
    echo $separateur . "\n";
    echo count($lignes) . " ligne(s)\n";
}
