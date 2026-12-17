# 00 - Installer et vérifier son environnement

**Durée indicative :** 3 h | **Guidage :** très guidé

Ce guide installe, dans l'ordre : Git et GitHub, PHP, MySQL, Composer et l'éditeur, puis lance les premiers tests. Après chaque commande, comparez ce que vous voyez avec la sortie attendue avant de passer à la suite.

<!-- satom-git:installation v1 -->
## Git et GitHub

**Git** enregistre l'historique de votre code sur votre ordinateur. **GitHub** conserve une copie de votre travail en ligne et vérifie automatiquement vos exercices. Ces étapes se font **une seule fois par ordinateur**.

### 1. Créer un compte GitHub

Si vous n'en avez pas encore, créez un compte sur [github.com/signup](https://github.com/signup). Notez votre **identifiant** : il apparaît dans l'adresse de vos dépôts, `https://github.com/<votre-identifiant>`.

### 2. Installer Git et GitHub CLI

- **Windows :** installez [Git for Windows](https://git-scm.com/download/win) en gardant les options par défaut, puis [GitHub CLI](https://cli.github.com/).
- **macOS :** installez [Homebrew](https://brew.sh/) si vous ne l'avez pas, puis lancez `brew install git gh`.
- **Linux :** installez le paquet `git` avec le gestionnaire de paquets de votre distribution, puis GitHub CLI en suivant [les instructions officielles](https://github.com/cli/cli/blob/trunk/docs/install_linux.md).

Fermez le terminal, ouvrez-en un nouveau, puis vérifiez :

```bash
git --version
gh --version
```

Chaque commande doit afficher un numéro de version (par exemple `git version 2.x.x` et `gh version 2.x.x`). Si le terminal répond que la commande est introuvable, fermez-le, rouvrez-le, et vérifiez l'installation.

### 3. Vous présenter à Git

```bash
git config --global user.name "Prénom Nom"
git config --global user.email "votre-adresse@example.com"
git config --global init.defaultBranch main
```

Remplacez le nom et l'adresse par les vôtres. Utilisez l'adresse de votre compte GitHub, ou l'adresse `…@users.noreply.github.com` indiquée dans **Settings → Emails** de GitHub si vous préférez garder votre adresse privée. Ces informations apparaissent dans l'historique de vos commits ; ce ne sont pas des mots de passe.

### 4. Connecter le terminal à GitHub

```bash
gh auth login
```

Répondez aux questions dans cet ordre : `GitHub.com` → `HTTPS` → `Yes` (authentifier Git avec vos identifiants GitHub) → `Login with a web browser`. Copiez le code à 8 caractères affiché, appuyez sur Entrée, collez le code dans la page qui s'ouvre et validez. Vérifiez ensuite :

```bash
gh auth status
```

La réponse doit contenir `Logged in to github.com account <votre-identifiant>`.

**Critère de réussite :** `git --version`, `gh --version` et `gh auth status` fonctionnent sans erreur.

## Copier le cours

Suivez maintenant la section **« Copier le cours dans votre compte GitHub »** du [README](../README.md#avant-de-commencer), puis revenez ici. À partir de maintenant, **toutes les commandes se lancent depuis la racine de votre copie** (le dossier `php-mysql`).

## Le rôle de chaque outil

| Outil | Rôle dans le cours |
|---|---|
| **Terminal** | Fenêtre où l'on tape des commandes (sous Windows : PowerShell ou le terminal de VS Code). |
| **PHP** | Exécute vos fichiers `.php`. Avec `php -S`, il devient aussi un petit **serveur web** : il reçoit les demandes du navigateur, exécute le PHP et renvoie la page HTML produite. |
| **MySQL** (ou MariaDB) | Range les données dans des tables et répond aux requêtes SQL. C'est un programme séparé de PHP. |
| **Composer** | Installe les outils PHP dont le cours a besoin, ici **PHPUnit**, qui lance les tests automatiques. |
| **VS Code** | Éditeur dans lequel vous modifiez les fichiers. |

Un **test automatique** est un petit programme qui appelle votre code et vérifie qu'il produit le résultat attendu. Chaque exercice en fournit dans `tests/` ; vous ne les modifiez jamais.

## Installer PHP et MySQL

### Windows : XAMPP

1. Téléchargez XAMPP (version avec PHP 8.2) depuis [apachefriends.org](https://www.apachefriends.org/) et installez-le dans `C:\xampp`, en gardant les options par défaut.
2. Ajoutez PHP au `PATH` pour pouvoir taper `php` dans n'importe quel terminal : menu Démarrer → tapez « variables d'environnement » → **Modifier les variables d'environnement système** → **Variables d'environnement** → dans « Variables utilisateur », sélectionnez **Path** → **Modifier** → **Nouveau** → saisissez `C:\xampp\php` → **OK** trois fois.
3. Ouvrez le **XAMPP Control Panel** et cliquez sur **Start** sur la ligne **MySQL**. Le nom `MySQL` doit passer sur fond vert. Vous n'avez pas besoin de démarrer Apache : le cours utilise le serveur intégré de PHP.

### macOS : Homebrew

```bash
brew install php mysql
brew services start mysql
```

MySQL installé par Homebrew accepte l'utilisateur `root` sans mot de passe : c'est le réglage attendu par défaut.

### Linux (Debian, Ubuntu) : paquets

```bash
sudo apt update
sudo apt install php-cli php-mysql php-mbstring php-xml mariadb-server
sudo systemctl start mariadb
```

Sous Linux, l'utilisateur `root` de MariaDB n'accepte pas de connexion depuis PHP. Créez un utilisateur réservé au cours, qui n'a accès qu'aux deux bases du cours :

```bash
sudo mariadb -e "CREATE USER 'etudiant'@'localhost' IDENTIFIED BY 'etudiant';"
sudo mariadb -e "GRANT ALL PRIVILEGES ON atelier_php.* TO 'etudiant'@'localhost';"
sudo mariadb -e "GRANT ALL PRIVILEGES ON atelier_php_test.* TO 'etudiant'@'localhost';"
```

Puis, depuis la racine du dépôt, copiez le fichier d'exemple de configuration :

```bash
cp config.local.exemple.php config.local.php
```

`config.local.php` contient vos réglages de connexion ; il est ignoré par Git et ne sera jamais publié.

### Vérifier PHP

```bash
php -v
```

Sortie attendue (le dernier chiffre peut varier) :

```text
PHP 8.2.12 (cli) (built: ...)
```

Le numéro doit commencer par `8.2` ou plus. Si le terminal répond `php : le terme « php » n'est pas reconnu` (Windows) ou `command not found`, PHP n'est pas dans le `PATH` : refaites l'étape 2 de Windows, puis **fermez et rouvrez le terminal**.

```bash
php -m
```

La liste affichée doit contenir `mbstring` et `pdo_mysql`. Si `pdo_mysql` manque sous Linux, installez le paquet `php-mysql`.

### Vérifier MySQL

Depuis la racine du dépôt :

```bash
php outils/sql.php outils/verifier-mysql.sql
```

Sortie attendue (le numéro de version varie) :

```text
+-----------------+
| version         |
+-----------------+
| 10.4.32-MariaDB |
+-----------------+
1 ligne(s)
```

Cette commande crée aussi, si besoin, la base `atelier_php` utilisée par les exercices.

- Si vous voyez `Impossible de se connecter à MySQL` avec `Connection refused` ou `Aucune connexion n'a pu être établie` : MySQL n'est pas démarré (XAMPP : bouton **Start** ; macOS : `brew services start mysql` ; Linux : `sudo systemctl start mariadb`).
- Si vous voyez `Access denied for user` : l'utilisateur ou le mot de passe ne correspond pas. Sous Linux, vérifiez `config.local.php`.

## Installer Composer et PHPUnit

1. Installez Composer :
   - **Windows :** téléchargez et lancez [Composer-Setup.exe](https://getcomposer.org/Composer-Setup.exe) ; quand il le demande, choisissez `C:\xampp\php\php.exe`.
   - **macOS :** `brew install composer`.
   - **Linux :** `sudo apt install composer`.
2. Fermez et rouvrez le terminal, revenez à la racine du dépôt, puis vérifiez :

   ```bash
   composer --version
   ```

   Sortie attendue : `Composer version 2.x.x ...`.
3. Installez PHPUnit (une seule fois par copie du cours) :

   ```bash
   composer install
   ```

   La commande télécharge PHPUnit dans le dossier `vendor/` (ignoré par Git) et se termine par `Generating autoload files`. Si elle signale une extension manquante (`ext-mbstring`, `ext-xml`, `ext-dom`), installez-la (Linux : `sudo apt install php-mbstring php-xml`).

## Éditeur : Visual Studio Code

Installez [VS Code](https://code.visualstudio.com/), puis ouvrez le dossier du cours : **Fichier → Ouvrir le dossier** → `php-mysql`. Le terminal intégré (**Affichage → Terminal**) s'ouvre directement à la racine du dépôt.

## Premier lancement des tests

Depuis la racine du dépôt :

```bash
php vendor/bin/phpunit --testsuite ex-01
```

**À ce stade, les tests échouent : c'est normal**, vous n'avez pas encore fait l'exercice 01. La sortie ressemble à ceci :

```text
PHPUnit 11.5.x by Sebastian Bergmann and contributors.

FFFFF                                                               5 / 5 (100%)

Premiere Page
 ✘ Todo1 la variable nomProduit contient un nom
   │
   │ [TEST] $nomProduit contient un nom
   │   TODO non complété : TODO 1 : $nomProduit est encore vide
   │   Piste   : écrivez un nom entre les guillemets : $nomProduit = "Cahier";
   ...
FAILURES!
Tests: 5, Assertions: 5, Failures: 5.
```

- Chaque `F` est un test en échec ; chaque `✘` donne son nom, puis un bloc `[TEST]` qui dit ce qui manque.
- Quand un exercice est terminé, la dernière ligne devient `OK (5 tests, ...)`.
- Si vous voyez `Could not open input file: vendor/bin/phpunit`, lancez `composer install` (ou vérifiez que vous êtes bien à la racine du dépôt).
- Si vous voyez `No tests executed!`, vérifiez le nom du jalon : `ex-01`, avec deux chiffres.

Les tests des exercices 08 et suivants utilisent MySQL : ils travaillent dans une base jetable, `atelier_php_test`, recréée à chaque test. Votre base `atelier_php` n'est jamais modifiée par les tests.

## Critères de réussite

- [ ] Le critère de réussite de la section « Git et GitHub » est rempli.
- [ ] La vérification de l'étape 5 de « Copier le cours » (README) montre l'adresse de **votre** copie.
- [ ] `php -v` affiche une version 8.2 ou plus, et `php -m` contient `pdo_mysql`.
- [ ] `php outils/sql.php outils/verifier-mysql.sql` affiche une version de MySQL ou MariaDB.
- [ ] `php vendor/bin/phpunit --testsuite ex-01` affiche des tests en échec avec `TODO non complété`.

## Si quelque chose bloque

| Si vous voyez… | Vérifiez… |
|---|---|
| `php` n'est pas reconnu | Le `PATH` (Windows, étape 2), puis fermez et rouvrez le terminal. |
| `Could not open input file: outils/sql.php` | Que vous êtes à la racine du dépôt : la commande `ls` doit lister `README.md`, `starters` et `outils`. |
| `could not find driver` | L'extension `pdo_mysql` : `php -m` doit la lister (Linux : paquet `php-mysql`). |
| MySQL ne démarre pas dans XAMPP (port 3306 occupé) | Qu'un autre MySQL ne tourne pas déjà ; fermez-le ou demandez de l'aide. Ne modifiez pas plusieurs réglages à la fois. |
| `Your requirements could not be resolved` avec Composer | La version de PHP (`php -v`) : il faut PHP 8.2 ou plus. |
