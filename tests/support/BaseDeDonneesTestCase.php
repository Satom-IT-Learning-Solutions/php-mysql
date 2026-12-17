<?php

/**
 * Base des tests qui utilisent MySQL.
 *
 * Chaque test travaille dans une base jetable « atelier_php_test », recréée
 * à chaque fois : vos données de la base « atelier_php » ne sont jamais touchées.
 */
abstract class BaseDeDonneesTestCase extends ExerciceTestCase
{
    protected const BASE_TEST = 'atelier_php_test';

    protected PDO $pdo;

    protected function setUp(): void
    {
        $config = require dirname(__DIR__, 2) . '/outils/config.php';

        try {
            $this->pdo = connexionServeur($config);
        } catch (PDOException $erreur) {
            $this->fail(
                "\n[TEST] connexion à MySQL\n"
                . "  Attendu : un serveur MySQL qui répond sur {$config['hote']}:{$config['port']}\n"
                . "  Observé : " . $erreur->getMessage() . "\n"
                . "  Piste   : démarrez MySQL (XAMPP : bouton Start de MySQL), puis relancez les tests.\n"
            );
        }

        $this->pdo->exec('DROP DATABASE IF EXISTS `' . self::BASE_TEST . '`');
        utiliserBase($this->pdo, self::BASE_TEST);

        // Les fonctions des exercices 11 et suivants doivent viser la base de test.
        putenv('DB_BASE=' . self::BASE_TEST);
    }

    protected function tearDown(): void
    {
        putenv('DB_BASE');
    }

    /** Charge le catalogue de référence (table produits + 5 produits). */
    protected function chargerCatalogueDeReference(): void
    {
        $this->executerFichier(dirname(__DIR__) . '/donnees/catalogue.sql', 'tests/donnees/catalogue.sql');
    }

    /**
     * Exécute un fichier SQL et retourne les lignes de la dernière lecture (SELECT).
     */
    protected function executerFichier(string $chemin, string $nomAffiche): ?array
    {
        $instructions = instructionsSql(file_get_contents($chemin));
        $resultat = null;
        foreach ($instructions as $numero => $instruction) {
            try {
                $lignes = executerInstruction($this->pdo, $instruction);
            } catch (PDOException $erreur) {
                $this->fail(
                    "\n[TEST] exécution de $nomAffiche\n"
                    . "  Attendu : des instructions SQL valides\n"
                    . "  Observé : erreur à l'instruction n° " . ($numero + 1) . " : " . ($erreur->errorInfo[2] ?? $erreur->getMessage()) . "\n"
                    . "  Piste   : lancez « php outils/sql.php $nomAffiche » pour voir l'instruction en cause.\n"
                );
            }
            if ($lignes !== null) {
                $resultat = $lignes;
            }
        }

        return $resultat;
    }

    /**
     * Exécute un fichier SQL de l'exercice. Échoue avec « TODO non complété »
     * si le fichier ne contient encore aucune instruction.
     */
    protected function executerFichierExercice(string $relatif, string $todo): ?array
    {
        $chemin = static::chemin($relatif);
        if (!is_file($chemin) || instructionsSql(file_get_contents($chemin)) === []) {
            $this->todoNonComplete(
                "le fichier $relatif contient une requête",
                "$todo : $relatif ne contient encore aucune instruction SQL",
                "écrivez la requête sous les commentaires, et terminez-la par un point-virgule."
            );
        }

        return $this->executerFichier($chemin, 'starters/' . static::EXERCICE . '/' . $relatif);
    }

    /** Une connexion à la base de test, réglée comme celle des exercices (connexion()). */
    protected function pdoExercice(): PDO
    {
        $config = require dirname(__DIR__, 2) . '/outils/config.php';

        return new PDO(
            'mysql:host=' . $config['hote'] . ';port=' . $config['port'] . ';dbname=' . self::BASE_TEST . ';charset=utf8mb4',
            $config['utilisateur'],
            $config['mot_de_passe'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    /** Lit une colonne de la table produits, ligne par ligne, triée par id. */
    protected function produits(): array
    {
        return $this->pdo->query('SELECT id, nom, prix, quantite FROM produits ORDER BY id')->fetchAll();
    }
}
