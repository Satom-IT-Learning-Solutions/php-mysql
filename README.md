# Parcours PHP & MySQL - debutant

Un parcours pratique, guide pas a pas, pour apprendre a construire une petite application web avec PHP et MySQL. Il complete les exercices PHP déjà proposés en cours et accompagne les ressources de [W3Schools PHP](https://www.w3schools.com/php/default.asp) et de [codewars](https://www.codewars.com/collections/php-beginner). Ce cours donne accès à la certification officielle de [Oracle](https://www.mysql.com/fr/certification/).

## Objectifs

A la fin du parcours, vous pourrez :

- installer et verifier un environnement local PHP/MySQL ;
- ecrire des pages dynamiques en PHP et traiter des formulaires ;
- concevoir une base relationnelle et interroger MySQL avec SQL ;
- connecter PHP a MySQL avec PDO et des requetes preparees ;
- realiser un CRUD et conserver un etat utilisateur avec les sessions ;
- expliquer quelques precautions de securite essentielles.

**Public :** debutants en developpement logiciel. Des bases HTML/CSS et un peu de logique sont utiles ; aucune connaissance prealable de PHP ou SQL n'est requise.

**Duree indicative :** 62 heures, a adapter au rythme du groupe.
**Environnement de reference :** Windows 10/11, VS Code et XAMPP. Des notes permettent aussi de travailler sur macOS/Linux.

## Avant de commencer

1. Faites le [questionnaire de positionnement](docs/auto-diagnostic.md) sans chercher les reponses.
2. Installez les outils en suivant [l'exercice 0](docs/00-installation.md).
3. Gardez un navigateur, un editeur de code et un terminal ouverts. Prenez des notes sur les erreurs rencontrees.
4. Pour chaque exercice, lisez les etapes dans l'ordre, testez chaque petite modification, puis repondez aux questions de reflexion.

## Creer votre copie du cours

Si le depot est configure comme modele GitHub :

1. Cliquez sur **Use this template**, puis sur **Create a new repository**.
2. Choisissez un nom comme `php-mysql-prenom-nom` ou demandez le nom attendu par l'enseignant.
3. Conservez une copie privee si votre enseignant vous demande de ne pas publier votre travail.
4. Ouvrez votre nouveau depot sur GitHub et cliquez sur **Code**, puis copiez son URL HTTPS.
5. Dans un terminal, clonez votre copie :

   ```bash
   git clone https://github.com/VOTRE-COMPTE/php-mysql-prenom-nom.git
   cd php-mysql-prenom-nom
   ```

Si GitHub demande une authentification, suivez les instructions de connexion proposees par votre environnement. Un fork peut remplacer le modele uniquement si l'enseignant a autorise cette methode.

Avant de modifier un fichier, verifiez que le depot contient bien ses fichiers :

```bash
git status
php -v
```

## Demarrage local rapide

Depuis la racine du depot :

```bash
php -v
php -S 127.0.0.1:8000 -t starters
```

Gardez ce terminal ouvert. Dans un navigateur, ouvrez ensuite
`http://127.0.0.1:8000/ex-01/`.

Pour les exercices PHP sans navigateur, lancez les verifications depuis la racine du depot :

```bash
./tests/check-ex-01.sh
./tests/check-ex-02.sh
```

Les serveurs web locaux ne donnent pas acces a MySQL automatiquement : installez ensuite MariaDB/MySQL comme indique dans l'exercice 0.

### Lire les resultats

Les starters peuvent volontairement contenir des zones `TODO`.

- `[TEST] Reussi` confirme que le comportement teste est obtenu.
- `[TEST] Echec` indique l'attendu, l'observe et la prochaine piste a verifier.
- Une erreur `php -l` signale une erreur de syntaxe PHP.
- Un message de navigateur comme `Warning` ou `Fatal error` doit etre recherche dans la console du serveur avant de modifier plusieurs fichiers.

Ne copiez pas une solution complete pour contourner un test : predit, executez, investiguez, modifiez puis creez.

## Faire et envoyer des commits

Travaillez petitement. A la fin d'un jalon reussi ou lorsque l'exercice indique un point de commit :

```bash
git status
git add starters/ex-02/catalogue.php
git diff --cached
git commit -m "ex-02: modification et creation"
git push
```

Exemples de commits pour les premiers exercices :

```bash
git commit -m "ex-01: premiere page PHP"
git commit -m "ex-02: fonctions du catalogue"
git commit -m "ex-03: formulaire valide"
```

Ne commitez jamais `.env`, `config/database.local.php`, une sauvegarde SQL, un mot de passe, un jeton ou une vraie adresse personnelle. Les fichiers locaux sont deja partiellement ignores par `.gitignore`, mais un secret apparent dans `git status` doit etre retire avant le commit.

Pour verifier votre historique sans noter les autres utilisations :

```bash
git --no-pager log --oneline -5
```

Les exercices sont progressifs : ils construisent ensemble une petite application de catalogue de produits. Les solutions completes ne sont pas fournies ; les criteres de reussite et indices servent a verifier votre travail sans court-circuiter l'apprentissage.

## Format commun des exercices

Chaque exercice suit huit moments :

1. **Objectifs et prerequis** : savoir avant de commencer.
2. **Prediction** : anticiper le resultat d'un court exemple.
3. **Execution et observation** : lancer le programme ou la requete.
4. **Investigation** : tracer, expliquer ou corriger.
5. **Modification guidee** : adapter un exemple avec une aide detaillee.
6. **Creation autonome** : realiser une petite variation sans solution complete.
7. **Point de controle** : verifier un comportement observable avec des indices progressifs.
8. **Bilan** : relever l'acquis, le blocage rencontre et la prochaine action.

Les deux exercices pilotes [2. Bases du langage PHP](docs/02-bases-php.md) et [4. Concevoir et interroger une base MySQL](docs/04-mysql.md) utilisent deja ce format.

Le pilote verifiable PHP est disponible dans `starters/ex-02/catalogue.php`. Lancez sa verification avec `./tests/check-ex-02.sh` depuis la racine du depot.

## Parcours

| Etape | Sujet | Duree indicative |
|---|---|---:|
| [0. Installer et verifier PHP/MySQL](docs/00-installation.md) | XAMPP, Apache, PHP, MySQL, VS Code | 4 h |
| [1. Premiere page dynamique](docs/01-premiere-page.md) | Requete web, HTML, PHP, sorties | 5 h |
| [2. Bases du langage PHP](docs/02-bases-php.md) | Variables, types, conditions, boucles, tableaux, fonctions | 10 h |
| [3. Formulaires et validation](docs/03-formulaires.md) | GET, POST, validation, echappement HTML | 8 h |
| [4. Concevoir et interroger une base MySQL](docs/04-mysql.md) | Tables, contraintes, CRUD SQL, filtres et agregats | 10 h |
| [5. PHP, PDO et CRUD](docs/05-pdo-crud.md) | Connexion, requetes preparees, liste et modifications | 10 h |
| [6. Sessions et authentification](docs/06-sessions.md) | Etat HTTP, sessions, mots de passe | 6 h |
| [7. Projet de synthese](docs/07-projet-final.md) | Application CRUD securisee, tests, restitution | 9 h |
| **Total** |  | **62 h** |

Ce programme reprend les themes du cours : introduction et fonctions MySQL, conception de base de donnees, PHP et ses fonctions, fonctions/classes, erreurs, formulaires, connexion a MySQL et sessions. Une API REST peut etre ajoutee comme prolongement du projet final.

## Auto-evaluation

Le [questionnaire avec bareme et pistes de revision](docs/auto-diagnostic.md) aide a reperer les sujets a travailler. Il ne remplace pas une evaluation validee par l'enseignant.

L'evaluation formative comprend aussi une courte tache pratique, un niveau de confiance personnel pour chaque theme, des rappels brefs entre les exercices et une verification finale. Ces indications guident la revision : elles ne constituent pas une note.

## Ressources

- [Tutoriel PHP W3Schools](https://www.w3schools.com/php/default.asp) — utilisez-le en parallele, surtout pour les syntaxes et petits exemples.
- [Installation XAMPP](https://www.apachefriends.org/) — telechargement depuis le site officiel.
- [Manuel PHP](https://www.php.net/manual/fr/)
- [Tutoriel PHP PDO](https://www.php.net/manual/fr/book.pdo.php)
- [Manuel MySQL](https://dev.mysql.com/doc/)

## Regles de travail

- Travaillez localement ; ne placez jamais un vrai mot de passe ou des donnees personnelles dans ce depot.
- Utilisez des requetes preparees pour toute valeur venant d'un formulaire.
- Echappez les donnees avant de les afficher dans une page HTML.
- Ne publiez pas de fichier de configuration local, de sauvegarde de base, ni de dossier `vendor/`.
- En cas d'erreur, lisez le message, identifiez l'etape qui echoue et notez la correction.

## Usage transparent de l'IA

- Une utilisation explicative est autorisee : demander une explication d'une erreur, comparer des approches ou faire préciser une notion.
- Toute utilisation est a declarer dans le billet de sortie : outil ou pair utilise, objectif de l'aide et portion du travail concernee.
- Ne confiez pas aveuglement un exercice entier a une IA : faites d'abord votre prediction, executez le starter, tracez les valeurs puis choisissez votre modification.
- L'historique Git ne permet pas de determiner avec fiabilite qui a produit une ligne de code. Il n'est donc pas utilise comme preuve d'une faute ni comme score d'apprentissage.
- La comprehension est evaluee par une explication orale ou ecrite, un debogage, une modification surprenante ou une question de cas limite.
- Aucun detecteur de texte IA ne sera utilise. En cas de doute sur un resultat, l'enseignant proposera une discussion pour comprendre le raisonnement et les prochaines pistes de travail.
- La soumission doit rester conforme aux regles annoncees par l'enseignant. Une aide sans declaration ou une solution recue sans comprehension n'est pas considérée comme une validation des acquis.

## Copier le cours et suivre les jalons

- Dans GitHub, utilisez **Use this template** pour creer votre copie individuelle. Si votre enseignant gere une organisation, il pourra aussi creer un depot prive depuis ce modele et vous donner acces.
- Conservez le depot prive si les consignes de votre cours l'exigent ou si votre travail contient des informations confidentielles.
- Faites un commit aux jalons importants, puis envoyez-le avec `git push`.
- Les tests locaux sont les memes sources que le workflow GitHub Actions. Apres `git push`, ouvrez l'onglet **Actions** de votre copie.
- Attendez la fin des jobs puis ouvrez `ex-01` ou `ex-02`. Un echec indique l'attendu, l'observe et une piste ; il ne fournit pas la solution complete.
- Un test local vert ne garantit pas que PHP/MySQL soit configure sur GitHub : les exercices bases sur une base locale seront verifies localement et avec les jalons definis par l'enseignant.
- Le nom commun `ex-02` permet a l'enseignant de reperer le resultat du jalon. Le nombre de commits et leur volume ne sont pas une mesure d'apprentissage.
- Utilisez l'IA seulement selon les regles annoncees par l'enseignant. Indiquez dans votre billet de sortie toute aide utilisee (IA, pair ou documentation). Expliquez vos choix et sachez expliquer, deboguer ou adapter votre travail : l'historique Git ne permet pas d'evaluer seul la comprehension.

## Suivi pédagogique

L'enseignant peut partir d'une copie locale du fichier [suivi/etudiants-exemple.csv](suivi/etudiants-exemple.csv), renseigner uniquement les dépôts nécessaires et générer un rapport. La procédure, les colonnes attendues et les durées de conservation sont décrites dans [suivi/README.md](suivi/README.md).

Le rapport utilise les résultats Actions associés au nom commun du jalon (`ex-02` pour le pilote). Il indique les acquis et les blocages, sans convertir les commits ou leur volume en note.

Avant d'etendre le parcours, utilisez le [protocole du pilote](docs/pilote.md). Il explique comment tester les bases PHP, MySQL puis PDO/CRUD, collecter peu de données utiles et ajuster les consignes sans mesurer les participants par leur volume de commits.

## Exercices PHP complementaires

Une fois les exercices guides termines, entrainez-vous avec les sujets du cours : convertisseur, compteur, timer, melangeur, premier exercice PHP et recherche sur Laravel / phpMyAdmin / WordPress. Ces travaux sont distincts du parcours et permettent de consolider les notions.
