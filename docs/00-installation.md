# Exercice 0 - Installer et verifier l'environnement

**Duree indicative :** 4 h

**Objectif :** comprendre le role de l'editeur, du serveur web, de PHP et de MySQL, puis verifier que chaque outil fonctionne.

## Materiel et logiciels

- Un ordinateur (le support de cours de reference est Windows 10/11).
- Un navigateur web et Visual Studio Code.
- XAMPP, qui fournit Apache, PHP, MySQL/MariaDB et phpMyAdmin.

## Demarrage rapide sur Linux

Cette installation utilise PHP sans Apache pour les exercices PHP qui ne contactent pas encore MySQL.

```bash
php -v
php -m
php -S 127.0.0.1:8000 -t .
```

Ouvrez `http://127.0.0.1:8000/` dans le navigateur. Sur Ubuntu/Debian, installez PHP et les modules suivants si une commande manque :

```bash
sudo apt update
sudo apt install php-cli php-mysql mariadb-server mariadb-client
sudo systemctl start mariadb
sudo mariadb
```

Dans `mariadb`, la verification minimale peut etre executee avec :

```sql
SELECT VERSION();
EXIT;
```

L'adresse habituelle pour PDO est `127.0.0.1`, avec un utilisateur local cree par l'enseignant ou l'utilisateur du laboratoire. Ne copiez jamais un mot de passe personnel dans le depot.

Telechargez XAMPP depuis [apachefriends.org](https://www.apachefriends.org/). Prenez une version recente qui inclut PHP 8.x. Sur macOS ou Linux, XAMPP est une option ; vous pouvez aussi utiliser les paquets PHP/MySQL de votre systeme, mais les commandes d'installation dependent de la distribution. Demandez a l'enseignant de valider cette variante.

## Etapes guidees

1. Installez VS Code, puis XAMPP. Conservez le chemin d'installation propose, par exemple `C:\xampp`.
2. Ouvrez le panneau de controle XAMPP et demarrez **Apache** et **MySQL**. Si un port est occupe, arretez l'application qui le reserve ou demandez de l'aide ; ne modifiez pas plusieurs reglages a la fois.
3. Dans un navigateur, ouvrez `http://localhost/`. La page d'accueil XAMPP confirme qu'Apache repond.
4. Dans `C:\xampp\htdocs`, creez le dossier `php-mysql-debutant`, puis le fichier `index.php`.
5. Ajoutez temporairement :

   ```php
   <?php
   echo "PHP fonctionne";
   ```

6. Ouvrez `http://localhost/php-mysql-debutant/`. Vous devez voir le texte, et non le code source PHP.
7. Depuis un terminal, verifiez PHP avec `C:\xampp\php\php.exe -v`. Si PHP est ajoute au `PATH`, `php -v` suffit. Notez la version.
8. Dans le panneau XAMPP, ouvrez **Admin** pour MySQL, ou accedez a `http://localhost/phpmyadmin/`. Reperez les bases systeme sans les modifier.
9. Dans VS Code, ouvrez le dossier `php-mysql-debutant`. Creez un fichier `notes.md` hors de `htdocs` si vous consignez des identifiants locaux.
10. Supprimez le message temporaire et laissez une page `index.php` vide ou avec un titre HTML simple.

## Comprendre ce qui s'est passe

Le navigateur a demande une URL a Apache. Apache a transmis le fichier `.php` a PHP ; PHP a produit une reponse HTML que le navigateur sait afficher. MySQL est un service different : il ne sert pas la page web, il stocke et interroge des donnees.

## Verification

- [ ] `http://localhost/` repond.
- [ ] Le fichier PHP s'execute par l'URL locale et sa source n'est pas affichee.
- [ ] La commande PHP retourne une version.
- [ ] Le service MySQL demarre et phpMyAdmin s'ouvre.
- [ ] Je sais arreter les services apres la seance.

## Questions de reflexion

1. Pourquoi le double-clic sur `index.php` ne remplace-t-il pas l'URL `http://localhost/...` ?
2. Quelle difference y a-t-il entre Apache et PHP ? Entre PHP et MySQL ?
3. Que verrait-on si on ouvrait le fichier PHP directement depuis le disque ?
4. Quels indices permettent de savoir si le probleme vient d'Apache, de PHP ou de MySQL ?

**Indice de depannage :** une page inaccessible peut indiquer qu'Apache est arrete ou que le port est occupe. Une erreur de connexion a phpMyAdmin concerne plutot MySQL. Distinguez les deux avant de modifier la configuration.

## Verification pratique et auto-reflexion

- [ ] Dans le navigateur, l'environnement affiche une page PHP executee localement.
- [ ] Une erreur Apache, PHP ou MySQL peut etre rattachee au bon service.

Notez votre acquis, le blocage rencontre et la prochaine action. Indiquez aussi votre confiance : 1 - pas encore, 2 - avec aide, 3 - avec un rappel, 4 - capable d'expliquer.
