<?php

use PHPUnit\Framework\TestCase;

/**
 * Base commune des tests d'exercice.
 *
 * Par défaut, les tests vérifient le dossier starters/<exercice>.
 * La variable d'environnement COURS_DOSSIER_EXERCICES permet de viser un autre
 * dossier qui a la même organisation (utilisé par l'équipe pédagogique).
 */
abstract class ExerciceTestCase extends TestCase
{
    /** Nom du dossier de l'exercice, par exemple « 02-fonctions ». */
    protected const EXERCICE = '';

    protected static function dossier(): string
    {
        $racine = getenv('COURS_DOSSIER_EXERCICES') ?: dirname(__DIR__, 2) . '/starters';

        return rtrim($racine, '/\\') . '/' . static::EXERCICE;
    }

    protected static function chemin(string $relatif): string
    {
        return static::dossier() . '/' . $relatif;
    }

    /** Affiche un échec lisible : test, attendu, observé, piste. */
    protected static function message(string $test, string $attendu, string $observe, string $piste): string
    {
        return "\n[TEST] $test\n"
            . "  Attendu : $attendu\n"
            . "  Observé : $observe\n"
            . "  Piste   : $piste\n";
    }

    protected static function decrire(mixed $valeur): string
    {
        return match (true) {
            is_string($valeur) => '"' . $valeur . '"',
            is_null($valeur) => 'null',
            is_bool($valeur) => $valeur ? 'true' : 'false',
            is_float($valeur) => var_export($valeur, true) . ' (nombre décimal)',
            is_int($valeur) => $valeur . ' (nombre entier)',
            default => str_replace("\n", ' ', var_export($valeur, true)),
        };
    }

    /** Compare strictement une valeur observée à la valeur attendue. */
    protected function verifier(mixed $attendu, mixed $observe, string $test, string $piste): void
    {
        $this->assertSame(
            $attendu,
            $observe,
            self::message($test, self::decrire($attendu), self::decrire($observe), $piste)
        );
    }

    /** Compare deux nombres décimaux à 0,001 près (les calculs décimaux sont arrondis). */
    protected function verifierNombre(float $attendu, mixed $observe, string $test, string $piste): void
    {
        $this->assertTrue(
            (is_float($observe) || is_int($observe)) && abs($attendu - $observe) < 0.001,
            self::message($test, var_export($attendu, true), self::decrire($observe), $piste)
        );
    }

    /** Vérifie une condition, avec un message rédigé à la main. */
    protected function verifierQue(bool $condition, string $test, string $attendu, string $observe, string $piste): void
    {
        $this->assertTrue($condition, self::message($test, $attendu, $observe, $piste));
    }

    /** Signale un TODO non complété, sans faire planter les tests suivants. */
    protected function todoNonComplete(string $test, string $todo, string $piste): never
    {
        $this->fail("\n[TEST] $test\n  TODO non complété : $todo\n  Piste   : $piste\n");
    }

    /** Charge un fichier PHP de l'exercice (une seule fois). */
    protected function charger(string $relatif): void
    {
        $chemin = static::chemin($relatif);
        if (!is_file($chemin)) {
            $this->todoNonComplete(
                "le fichier $relatif existe",
                "le fichier $relatif est introuvable dans starters/" . static::EXERCICE,
                "créez le fichier à cet endroit, ou vérifiez son nom (majuscules, extension .php)."
            );
        }
        require_once $chemin;
    }

    /** Vérifie qu'une fonction demandée existe. */
    protected function exigerFonction(string $fonction, string $todo, string $fichier = 'src/catalogue.php'): void
    {
        $this->charger($fichier);
        if (!function_exists($fonction)) {
            $this->todoNonComplete(
                "la fonction $fonction() existe",
                "$todo : la fonction $fonction() est introuvable dans $fichier",
                "vérifiez l'orthographe exacte du nom (majuscules comprises) et que la fonction est écrite dans $fichier."
            );
        }
    }

    /**
     * Exécute une page PHP comme le ferait le serveur et retourne le HTML produit
     * ainsi que les variables créées par la page.
     *
     * @return array{0: string, 1: array}
     */
    protected function rendrePage(string $relatif, array $get = [], array $post = [], string $methode = 'GET'): array
    {
        $chemin = static::chemin($relatif);
        if (!is_file($chemin)) {
            $this->todoNonComplete(
                "la page $relatif existe",
                "la page $relatif est introuvable dans starters/" . static::EXERCICE,
                "créez la page à cet endroit."
            );
        }

        $_GET = $get;
        $_POST = $post;
        $_SERVER['REQUEST_METHOD'] = $methode;

        $executer = static function (string $__page): array {
            ob_start();
            try {
                include $__page;
            } finally {
                $__html = ob_get_clean();
            }
            $__variables = get_defined_vars();
            unset($__variables['__page'], $__variables['__html']);

            return [$__html, $__variables];
        };

        return $executer($chemin);
    }

    /**
     * Exécute une page dans un processus PHP séparé (pages qui utilisent les sessions
     * ou qui s'arrêtent avec exit). Retourne html, session, termine (false si la page
     * s'est arrêtée avant la fin, par exemple après une redirection) et erreur.
     */
    protected function executerPageIsolee(string $relatif, array $get = [], array $post = [], array $session = [], string $methode = 'GET'): array
    {
        $chemin = static::chemin($relatif);
        if (!is_file($chemin)) {
            $this->todoNonComplete("la page $relatif existe", "la page $relatif est introuvable dans starters/" . static::EXERCICE, 'créez la page à cet endroit.');
        }

        $processus = proc_open(
            [PHP_BINARY, __DIR__ . '/executer-page.php'],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $tubes
        );
        fwrite($tubes[0], json_encode(['page' => realpath($chemin), 'get' => $get, 'post' => $post, 'session' => $session, 'methode' => $methode]));
        fclose($tubes[0]);

        stream_set_blocking($tubes[1], false);
        $sortie = '';
        $limite = microtime(true) + 10;
        while (!feof($tubes[1]) && microtime(true) < $limite) {
            $sortie .= (string) fread($tubes[1], 65536);
            usleep(10000);
        }
        $erreurs = stream_get_contents($tubes[2]);
        fclose($tubes[1]);
        fclose($tubes[2]);
        proc_terminate($processus);
        proc_close($processus);

        $resultat = json_decode($sortie, true);
        if (!is_array($resultat)) {
            $this->fail(self::message("exécution de la page $relatif", 'une page qui s\'exécute jusqu\'au bout en moins de 10 secondes', trim($erreurs . ' ' . $sortie) ?: 'aucune sortie', 'lancez la page dans le navigateur et lisez le premier message d\'erreur affiché.'));
        }

        return $resultat;
    }
}
