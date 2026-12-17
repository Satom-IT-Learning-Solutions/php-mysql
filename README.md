# Parcours PHP & MySQL pour débutants

Apprenez à construire pas à pas une petite application web en PHP et MySQL : le **catalogue d'une papeterie**. D'un exercice à l'autre, la même application grandit : une page qui affiche un produit, puis une liste, une recherche, un formulaire, une base de données, et enfin un espace de gestion réservé aux utilisateurs connectés. Le projet final vous demande de réinvestir tout cela dans une nouvelle application : une bibliothèque.

Ce parcours complète les exercices PHP vus en cours et peut être suivi en parallèle des tutoriels [W3Schools PHP](https://www.w3schools.com/php/default.asp). Il prépare aux notions de base attendues avant une certification [MySQL d'Oracle](https://www.mysql.com/fr/certification/) ou un cours de framework PHP.

## Objectifs

À la fin du parcours, vous pourrez :

1. **écrire une page PHP dynamique** qui affiche des variables, appelle des fonctions et prend des décisions avec des conditions (exercices 01 à 03) ;
2. **manipuler une liste de données** avec des tableaux associatifs et des boucles (exercice 04) ;
3. **recevoir et valider les données d'un formulaire** côté serveur, en GET et en POST (exercices 06 et 07) ;
4. **afficher des données sans risque** grâce à l'échappement HTML (exercice 05) ;
5. **concevoir une table MySQL** et l'interroger en SQL : créer, lire, filtrer, agréger, modifier, supprimer (exercices 08 à 10) ;
6. **connecter PHP à MySQL avec PDO** et des requêtes préparées pour lire, ajouter, modifier et supprimer des données (exercices 11 à 13) ;
7. **conserver un état entre deux pages** avec les sessions, et réserver des pages aux utilisateurs connectés avec des mots de passe hachés (exercices 14 et 15) ;
8. **expliquer, tester et déboguer** votre code à l'aide de tests automatiques et des messages d'erreur (tous les exercices, projet final).

## Public, prérequis et environnement

- **Public :** débutants en programmation web.
- **Prérequis :** savoir utiliser un ordinateur (dossiers, fichiers, navigateur) et écrire une page HTML simple (`<h1>`, `<p>`, `<ul>`, `<li>`, `<form>`). Aucune connaissance de PHP, de SQL ou de Git n'est demandée.
- **Durée indicative :** 62 heures, installation et auto-diagnostic compris (voir le tableau du parcours).
- **Environnement de référence :** Windows 10/11 avec XAMPP (PHP 8.2 et MySQL/MariaDB), Composer et Visual Studio Code. macOS et Linux fonctionnent aussi : le guide d'installation donne les commandes de chaque système.
- **Convention :** toutes les commandes du cours se lancent depuis la **racine du dépôt** (le dossier `php-mysql`), dans un terminal. Elles sont identiques sur Windows, macOS et Linux.

## Avant de commencer

1. Faites l'[auto-diagnostic](docs/auto-diagnostic.md) (30 minutes, sans chercher les réponses) : il vous indique les exercices à soigner.
2. Suivez la section « Git et GitHub » du [guide d'installation](docs/00-installation.md).
3. Copiez le cours dans votre compte GitHub :

<!-- satom-git:copie v1 -->
### Copier le cours dans votre compte GitHub

Ce dépôt est un **modèle** : vous travaillez dans **votre propre copie**, jamais dans le dépôt du cours.

1. En haut de la page de ce dépôt, cliquez sur **Use this template**, puis **Create a new repository**.
2. Remplissez le formulaire :
   - **Owner :** votre compte ;
   - **Repository name :** `php-mysql` ;
   - **Visibilité :** **Private**, sauf consigne contraire de votre enseignant.
3. Cliquez sur **Create repository**. Vous arrivez sur votre copie : `https://github.com/<votre-identifiant>/php-mysql`.
4. Dans un terminal, placez-vous dans le dossier où vous rangez vos cours, puis récupérez votre copie :

   ```bash
   gh repo clone <votre-identifiant>/php-mysql
   cd php-mysql
   ```

   **Toutes les commandes du cours se lancent depuis ce dossier** (la racine du dépôt).
5. Vérifiez que votre dossier est bien relié à votre copie :

   ```bash
   git remote -v
   ```

   Les deux lignes affichées doivent contenir `github.com/<votre-identifiant>/php-mysql`. Si elles contiennent `Satom-IT-Learning-Solutions`, vous avez récupéré le dépôt du cours au lieu de votre copie : supprimez ce dossier et recommencez à l'étape 1.
6. *Si votre enseignant le demande*, donnez-lui accès à votre copie : **Settings** → **Collaborators** → **Add people**, puis saisissez son identifiant GitHub.

4. Terminez le [guide d'installation](docs/00-installation.md) : PHP, MySQL, Composer, puis premier lancement des tests.

## Travailler avec Git et GitHub

<!-- satom-git:travail v1 -->
### Enregistrer son travail

Un **commit** est une photo de votre code à un instant donné, accompagnée d'un message qui dit ce qui a changé. Un **push** envoie vos commits sur GitHub. Faites un commit dès qu'une étape fonctionne, et un push au moins à la fin de chaque séance.

```bash
git status
git add .
git commit -m "ex-01: <ce que vous avez fait>"
git push origin main
```

| Commande | Ce qu'elle fait |
|---|---|
| `git status` | Liste les fichiers modifiés depuis le dernier commit. |
| `git add .` | Ajoute toutes ces modifications au prochain commit. |
| `git commit -m "…"` | Crée le commit avec votre message. |
| `git push origin main` | Envoie vos commits sur votre copie GitHub. |

- Dans le message, remplacez `01` par le numéro de l'exercice en cours et décrivez la modification en quelques mots, par exemple `ex-02: ajouter le constructeur`.
- Avant `git add .`, lisez la liste affichée par `git status` : aucun mot de passe, fichier personnel ou dossier de compilation ne doit y apparaître.
- Pour revoir vos derniers commits : `git log --oneline -5`.

Dans ce cours, le dossier `vendor/` (installé par Composer) et le fichier `config.local.php` (vos réglages MySQL) sont déjà ignorés par Git : ils ne doivent jamais apparaître dans `git status`.

<!-- satom-git:jalon v1 -->
### Poser un jalon

Un **jalon** est une étiquette Git (un *tag*) nommée `ex-01`, `ex-02`… que vous posez sur votre dernier commit pour dire « j'ai terminé cet exercice ». Quand vous envoyez cette étiquette sur GitHub, les tests de l'exercice se lancent automatiquement.

À la fin de chaque exercice, depuis la racine du dépôt (exemple pour l'exercice 01) :

```bash
git status
git push origin main
git tag ex-01
git push origin ex-01
```

| Commande | Ce qu'elle fait |
|---|---|
| `git status` | Doit afficher `nothing to commit, working tree clean`. Sinon, faites d'abord un commit (voir « Enregistrer son travail »). |
| `git push origin main` | Envoie votre code sur GitHub, s'il ne l'est pas déjà. |
| `git tag ex-01` | Pose l'étiquette `ex-01` sur votre dernier commit. |
| `git push origin ex-01` | Envoie l'étiquette sur GitHub : la vérification démarre. |

Pour voir vos étiquettes et le commit sur lequel chacune est posée :

```bash
git tag
git log --oneline --decorate -5
```

L'étiquette apparaît entre parenthèses à côté du commit, par exemple `(tag: ex-01)`.

Vous pouvez reposer une étiquette autant de fois que nécessaire (voir « Problèmes fréquents ») : seule la dernière vérification compte.

<!-- satom-git:resultat v1 -->
### Lire le résultat de la vérification

1. Sur la page de votre copie GitHub, ouvrez l'onglet **Actions**.
2. Repérez la ligne **Vérification ex-01** (avec le numéro de votre exercice). Un rond jaune signifie que la vérification est en cours : attendez quelques minutes.
3. Lisez le résultat :
   - ✅ **coche verte** : les tests de l'exercice passent. Vous pouvez passer à l'exercice suivant.
   - ❌ **croix rouge** : au moins un test échoue. Cliquez sur la ligne, puis sur l'étape marquée en rouge, et cherchez les lignes qui commencent par `[TEST]`. Elles indiquent ce qui était attendu, ce qui a été observé et une piste à vérifier.
4. Après une croix rouge : corrigez votre code, relancez les tests sur votre ordinateur avec la commande indiquée dans l'exercice, faites un commit, puis reposez l'étiquette (voir « Problèmes fréquents »).

Un push sans étiquette lance seulement une vérification de compilation, nommée **Vérification main** : une coche verte sur celle-ci ne signifie pas que l'exercice est réussi.

<!-- satom-git:problemes v1 -->
### Problèmes fréquents

| Message ou situation | Que faire |
|---|---|
| `fatal: not a git repository` | Vous n'êtes pas dans le dossier du cours. Placez-vous dedans avec `cd`, puis recommencez. |
| `Author identity unknown` ou `Please tell me who you are` | Faites l'étape « Vous présenter à Git » du guide d'installation. |
| `Authentication failed`, `Permission denied`, ou le terminal demande un mot de passe | Lancez `gh auth login` (voir le guide d'installation), puis `gh auth setup-git`, et recommencez. |
| `nothing to commit, working tree clean` au moment du commit | Il n'y a rien de nouveau à enregistrer. Vérifiez que vos fichiers sont bien sauvegardés dans l'éditeur. |
| `src refspec main does not match any` | Aucun commit n'existe encore. Faites un commit, puis recommencez le push. |
| `! [rejected] main -> main (fetch first)` | Votre copie GitHub contient un commit que vous n'avez pas (par exemple une modification faite sur le site). Lancez `git pull --no-rebase --no-edit origin main`, puis `git push origin main`. N'utilisez **jamais** `--force`. |
| `CONFLICT` après `git pull` | Ouvrez chaque fichier indiqué, gardez la bonne version entre les marqueurs `<<<<<<<`, `=======` et `>>>>>>>`, supprimez les marqueurs, puis lancez `git add .`, `git commit -m "ex-01: résoudre le conflit"` et `git push origin main`. En cas de doute, demandez de l'aide avant de continuer. |
| `tag 'ex-01' already exists`, étiquette posée sur le mauvais commit, ou exercice corrigé après une croix rouge | Reposez l'étiquette sur votre dernier commit avec les commandes ci-dessous. |
| L'étiquette est envoyée mais pas le code | Lancez `git push origin main`, puis reposez l'étiquette avec les commandes ci-dessous. |
| Aucune vérification n'apparaît dans l'onglet **Actions** | Vérifiez que l'étiquette a été envoyée (`git push origin ex-01`) et que vous regardez **votre copie**, pas le dépôt du cours. |

**Reposer une étiquette** (exemple pour l'exercice 01) :

```bash
git tag -d ex-01
git push origin --delete ex-01
git tag ex-01
git push origin ex-01
```

| Commande | Ce qu'elle fait |
|---|---|
| `git tag -d ex-01` | Supprime l'étiquette sur votre ordinateur. |
| `git push origin --delete ex-01` | Supprime l'étiquette sur GitHub. Si GitHub répond qu'elle n'existe pas, continuez. |
| `git tag ex-01` | Pose l'étiquette sur votre dernier commit. |
| `git push origin ex-01` | Envoie l'étiquette : une nouvelle vérification démarre. |

## Le parcours

Chaque exercice a son dossier dans `starters/` : c'est là que vous travaillez. Le dossier d'un exercice contient la **correction de l'exercice précédent**, plus les `TODO` du nouvel exercice. Si vous avez bloqué, vous repartez donc d'une base qui fonctionne, et vous pouvez comparer votre travail à la correction.

| Étape | Sujet | Jalon | Guidage | Durée indicative |
|---|---|---|---|---:|
| [Auto-diagnostic](docs/auto-diagnostic.md) | Repérer ce qui est déjà acquis | — | — | 1 h |
| [00. Installation](docs/00-installation.md) | Git, GitHub, PHP, MySQL, Composer, premiers tests | — | très guidé | 3 h |
| [01. Première page PHP](docs/01-premiere-page.md) | Balises PHP, `echo`, variables | `ex-01` | très guidé | 2 h |
| [02. Fonctions](docs/02-fonctions.md) | Déclarer et appeler une fonction, concaténation | `ex-02` | très guidé | 3 h |
| [03. Conditions](docs/03-conditions.md) | `if` / `elseif` / `else`, comparaisons | `ex-03` | très guidé | 3 h |
| [04. Tableaux et boucles](docs/04-tableaux-boucles.md) | Tableaux associatifs, `foreach` | `ex-04` | très guidé | 3 h |
| [05. Échappement HTML](docs/05-echappement-html.md) | Faille XSS, `htmlspecialchars` | `ex-05` | guidé | 3 h |
| [06. Formulaire GET](docs/06-formulaire-get.md) | `$_GET`, recherche | `ex-06` | guidé | 4 h |
| [07. Formulaire POST](docs/07-formulaire-post.md) | `$_POST`, validation côté serveur | `ex-07` | guidé | 3 h |
| [08. Tables SQL](docs/08-tables-sql.md) | `CREATE TABLE`, `INSERT`, `SELECT` | `ex-08` | très guidé | 4 h |
| [09. Requêtes SQL](docs/09-requetes-sql.md) | `WHERE`, `ORDER BY`, `LIKE`, `COUNT`, `SUM` | `ex-09` | guidé | 3 h |
| [10. Modifier en SQL](docs/10-modifier-sql.md) | `UPDATE`, `DELETE` ciblés | `ex-10` | guidé | 3 h |
| [11. Connexion PDO](docs/11-pdo-connexion.md) | Connecter PHP à MySQL, `fetchAll` | `ex-11` | très guidé | 4 h |
| [12. Requêtes préparées](docs/12-requetes-preparees.md) | Injection SQL, `prepare` / `execute` | `ex-12` | guidé | 4 h |
| [13. Modifier avec PDO](docs/13-pdo-modifier.md) | Modifier et supprimer depuis une page | `ex-13` | guidé | 4 h |
| [14. Sessions](docs/14-sessions.md) | `session_start`, `$_SESSION`, panier | `ex-14` | guidé | 3 h |
| [15. Connexion utilisateur](docs/15-connexion-utilisateur.md) | Mots de passe hachés, pages protégées | `ex-15` | guidé | 4 h |
| [16. Projet final](docs/16-projet-final.md) | Une bibliothèque complète, en autonomie | `ex-16` | autonome | 8 h |
| **Total** | | | | **62 h** |

Chaque fiche d'exercice suit le même plan : objectifs, notion en bref, prédire, exécuter, investiguer, modifier puis créer, point de contrôle, défi facultatif, billet de sortie.

## Glossaire

| Terme | Définition | Première apparition |
|---|---|---|
| Agrégat | Calcul SQL qui résume plusieurs lignes en une seule valeur, comme `COUNT(*)` ou `SUM(...)`. | [09](docs/09-requetes-sql.md) |
| Balise PHP | Repère `<?php ... ?>` ou `<?= ... ?>` qui indique au serveur où commence et finit le code PHP dans une page. | [01](docs/01-premiere-page.md) |
| Boucle | Instruction qui répète un bloc de code, par exemple une fois par élément d'une liste (`foreach`). | [04](docs/04-tableaux-boucles.md) |
| Champ caché | Champ de formulaire invisible (`type="hidden"`), envoyé avec les autres ; sa valeur reste modifiable par le visiteur. | [13](docs/13-pdo-modifier.md) |
| Clé (d'un tableau) | Nom sous lequel une valeur est rangée dans un tableau associatif, par exemple `'prix'` dans `$produit['prix']`. | [04](docs/04-tableaux-boucles.md) |
| Clé primaire | Colonne dont la valeur identifie chaque ligne d'une table sans ambiguïté, en général `id`. | [08](docs/08-tables-sql.md) |
| Concaténation | Assemblage de plusieurs textes en un seul avec l'opérateur `.` (point). | [02](docs/02-fonctions.md) |
| Condition | Expression vraie ou fausse qui décide si un bloc de code est exécuté (`if`). | [03](docs/03-conditions.md) |
| Contrainte UNIQUE | Règle SQL qui interdit deux lignes avec la même valeur dans une colonne, par exemple deux comptes au même identifiant. | [15](docs/15-connexion-utilisateur.md) |
| Cookie | Petite donnée que le navigateur renvoie au serveur à chaque requête ; le cookie `PHPSESSID` permet de retrouver la session. | [14](docs/14-sessions.md) |
| DSN | Texte qui indique à PDO où trouver la base : type, hôte, port, nom de la base, encodage. | [11](docs/11-pdo-connexion.md) |
| Échappement | Transformation des caractères spéciaux d'un texte (`<`, `>`, `&`, `'`, `"`) pour qu'ils s'affichent tels quels au lieu d'être interprétés comme du HTML. | [05](docs/05-echappement-html.md) |
| Exception | Erreur que PHP « lance » et qui arrête le script si rien ne la traite, par exemple une erreur SQL avec PDO. | [11](docs/11-pdo-connexion.md) |
| Fonction | Bloc de code nommé, qui reçoit des paramètres et retourne un résultat, réutilisable partout. | [02](docs/02-fonctions.md) |
| GET | Méthode d'envoi d'un formulaire qui place les données dans l'adresse de la page (`?q=cahier`). | [06](docs/06-formulaire-get.md) |
| Hachage | Transformation à sens unique d'un mot de passe : on peut vérifier un mot de passe avec, mais pas le retrouver. | [15](docs/15-connexion-utilisateur.md) |
| Injection SQL | Attaque qui glisse du SQL dans une donnée saisie pour modifier le sens d'une requête. | [12](docs/12-requetes-preparees.md) |
| Marqueur | Emplacement nommé, comme `:nom`, laissé dans une requête préparée et rempli au moment de l'exécution. | [12](docs/12-requetes-preparees.md) |
| Méthode | Fonction attachée à un objet, appelée avec `->`, par exemple `$pdo->query(...)`. | [11](docs/11-pdo-connexion.md) |
| Objet | Valeur qui regroupe des données et des méthodes ; `new PDO(...)` crée un objet de connexion. | [11](docs/11-pdo-connexion.md) |
| Paramètre | Valeur reçue par une fonction au moment de son appel, comme `$prix` dans `formaterPrix($prix)`. | [02](docs/02-fonctions.md) |
| PDO | Extension de PHP qui permet de se connecter à une base de données et d'y envoyer des requêtes. | [11](docs/11-pdo-connexion.md) |
| POST | Méthode d'envoi d'un formulaire qui place les données dans le corps de la requête, hors de l'adresse. | [07](docs/07-formulaire-post.md) |
| Redirection | Réponse du serveur qui demande au navigateur d'aller sur une autre page (`header('Location: ...')`). | [15](docs/15-connexion-utilisateur.md) |
| Requête préparée | Requête SQL envoyée en deux temps : d'abord le texte avec des marqueurs, puis les valeurs. | [12](docs/12-requetes-preparees.md) |
| Serveur web | Programme qui reçoit les demandes du navigateur, exécute le PHP et renvoie la page HTML produite. | [00](docs/00-installation.md) |
| Session | Mémoire que le serveur garde pour un navigateur entre deux pages, dans `$_SESSION`. | [14](docs/14-sessions.md) |
| SQL | Langage qui sert à créer des tables et à lire ou modifier leurs données. | [08](docs/08-tables-sql.md) |
| Superglobale | Variable que PHP remplit tout seul et qui existe partout, comme `$_GET`, `$_POST` ou `$_SESSION`. | [06](docs/06-formulaire-get.md) |
| Table | Ensemble de lignes qui ont toutes les mêmes colonnes, comme une feuille de tableur dans une base. | [08](docs/08-tables-sql.md) |
| Tableau associatif | Tableau dont chaque valeur est rangée sous un nom (une clé) : `['nom' => 'Cahier', 'prix' => 3.2]`. | [04](docs/04-tableaux-boucles.md) |
| Test automatique | Petit programme qui appelle votre code et vérifie qu'il produit le résultat attendu. | [00](docs/00-installation.md) |
| Type | Nature d'une valeur : texte (`string`), nombre entier (`int`), nombre décimal (`float`), vrai/faux (`bool`), tableau (`array`). | [01](docs/01-premiere-page.md) |
| Validation | Vérification, côté serveur, qu'une donnée reçue respecte les règles attendues avant de l'utiliser. | [07](docs/07-formulaire-post.md) |
| Variable | Nom, commençant par `$`, sous lequel PHP range une valeur pour la réutiliser. | [01](docs/01-premiere-page.md) |
| XSS | Faille qui permet d'injecter du HTML ou du JavaScript dans une page parce qu'une donnée est affichée sans échappement. | [05](docs/05-echappement-html.md) |

## Lire un message d'erreur

Quand PHP ne peut pas exécuter votre code, il affiche un message comme celui-ci (ici, un `;` oublié) :

```text
PHP Parse error:  syntax error, unexpected token "echo" in C:\cours\php-mysql\starters\01-premiere-page\predire.php on line 8
```

1. **Le type** : `Parse error` (le code est mal écrit), `Warning` (PHP continue mais quelque chose cloche), `Fatal error` (PHP s'arrête).
2. **La description** : `unexpected token "echo"` : PHP a trouvé `echo` à un endroit où il attendait autre chose.
3. **Le fichier et la ligne** : `predire.php on line 8`. L'erreur est souvent **juste avant** cette ligne : ici, il manque un `;` à la fin de la ligne 7.
4. **Corrigez toujours la première erreur affichée**, puis relancez : les suivantes en sont souvent la conséquence.

Les tests suivent la même logique : cherchez les lignes `[TEST]`, puis lisez `Attendu`, `Observé` et `Piste`.

## Règles de travail et usage transparent de l'IA

- **Pas de secret dans le dépôt :** jamais de vrai mot de passe, de clé ou de donnée personnelle. Vos réglages MySQL vont dans `config.local.php`, qui est ignoré par Git.
- **Sécurité dès le départ :** toute donnée affichée dans une page passe par l'échappement (exercice 05) ; toute valeur saisie qui entre dans une requête SQL passe par une requête préparée (exercice 12).
- **Usages de l'IA autorisés :** demander l'explication d'un message d'erreur, d'une notion ou d'une ligne de code que vous avez écrite ; comparer votre solution à une autre approche **après** avoir obtenu la vôtre.
- **Usages interdits :** faire générer la solution d'un `TODO` ou d'une création autonome, puis la recopier sans la comprendre.
- **Déclaration :** dans le billet de sortie de chaque exercice, indiquez en une ligne l'aide utilisée (IA, camarade, documentation, aucune).
- **Évaluation de la compréhension :** elle se fait par une explication orale ou écrite, un débogage en direct ou une modification surprise de votre code. Aucun détecteur de texte IA n'est utilisé, et le nombre de commits n'est jamais une note.

## Ressources

- [Manuel PHP officiel (en français)](https://www.php.net/manual/fr/)
- [Tutoriel PHP de W3Schools](https://www.w3schools.com/php/default.asp)
- [Documentation PDO](https://www.php.net/manual/fr/book.pdo.php)
- [Manuel de référence MySQL 8.4](https://dev.mysql.com/doc/refman/8.4/en/)
- [Tutoriel SQL de W3Schools](https://www.w3schools.com/sql/)
- [Fiche OWASP sur la prévention des XSS](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)
- [Documentation PHPUnit](https://docs.phpunit.de/en/11.5/)
- [XAMPP](https://www.apachefriends.org/) et [Composer](https://getcomposer.org/)
