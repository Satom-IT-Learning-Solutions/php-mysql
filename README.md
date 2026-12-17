# Parcours PHP & MySQL - debutant

Un parcours pratique, guide pas a pas, pour apprendre a construire une petite application web avec PHP et MySQL. Il complete les exercices PHP deja proposes en cours et accompagne les ressources de [W3Schools PHP](https://www.w3schools.com/php/default.asp).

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

Les exercices sont progressifs : ils construisent ensemble une petite application de catalogue de produits. Les solutions completes ne sont pas fournies ; les criteres de reussite et indices servent a verifier votre travail sans court-circuiter l'apprentissage.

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

## Exercices PHP complementaires

Une fois les exercices guides termines, entrainez-vous avec les sujets du cours : convertisseur, compteur, timer, melangeur, premier exercice PHP et recherche sur Laravel / phpMyAdmin / WordPress. Ces travaux sont distincts du parcours et permettent de consolider les notions.
