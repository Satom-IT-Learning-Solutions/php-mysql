# Les tests automatiques

Chaque exercice a ses tests dans `tests/NN-<notion>/`. Ils sont écrits avec **PHPUnit**, l'outil de test standard de PHP, et vérifient le code de `starters/NN-<notion>/`. Vous ne modifiez jamais ces fichiers : vous modifiez le code de l'exercice jusqu'à ce que les tests passent.

## Lancer les tests d'un exercice

La commande est **la même sur Windows, macOS et Linux**. Lancez-la depuis la racine du dépôt, en indiquant le jalon de l'exercice :

```bash
php vendor/bin/phpunit --testsuite ex-03
```

- La première fois, installez PHPUnit avec `composer install` (voir le [guide d'installation](../docs/00-installation.md)).
- Indiquez toujours `--testsuite` : les exercices se testent un par un. Sans cette option, PHPUnit chargerait les fonctions de tous les exercices à la fois et s'arrêterait sur une erreur `Cannot redeclare function`.
- À partir de l'exercice 08, les tests utilisent MySQL : démarrez-le avant. Ils travaillent dans une base jetable, `atelier_php_test`, recréée à chaque test ; votre base `atelier_php` n'est jamais touchée.

## Lire le résultat

```text
 ✘ Todo2 quantite de 1 a 5 donne stock faible
   │
   │ [TEST] etatStock(5)
   │   Attendu : "Stock faible"
   │   Observé : "En stock"
   │   Piste   : 5 est une valeur limite : la condition du elseif doit inclure 5 (<=).
```

- `✔` : test réussi ; `✘` : test en échec.
- Le nom du test commence par le `TODO` concerné (`Todo2`), par `Creation` pour la création autonome, ou par `Erreur` pour l'erreur à corriger.
- `TODO non complété` signifie que vous n'avez pas encore commencé cette partie : c'est normal au début de l'exercice.
- La dernière ligne résume : `OK (6 tests, 14 assertions)` quand tout passe, `FAILURES!` sinon.

## Sur GitHub

Le même jeu de tests s'exécute dans l'onglet **Actions** de votre copie quand vous envoyez une étiquette `ex-NN` (voir « Poser un jalon » dans le [README](../README.md)). Sur GitHub, MySQL est fourni automatiquement.

## Pour l'équipe pédagogique

Les tests visent par défaut `starters/`. La variable d'environnement `COURS_DOSSIER_EXERCICES` permet de les lancer contre un autre dossier organisé de la même façon (par exemple une solution de référence) : `COURS_DOSSIER_EXERCICES=/chemin/vers/solutions php vendor/bin/phpunit --testsuite ex-03`.
