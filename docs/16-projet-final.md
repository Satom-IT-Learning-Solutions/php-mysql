# Exercice 16 - Projet final : la bibliothèque du campus

**Jalon :** `ex-16` | **Durée indicative :** 8 h | **Guidage :** autonome

## 1. Objectifs et prérequis

- Réinvestir, dans une nouvelle application, toutes les notions du parcours : pages dynamiques, fonctions, conditions, tableaux, formulaires validés, échappement, SQL, PDO, requêtes préparées, sessions et connexion.
- Organiser seul son code et sa démarche, puis l'expliquer.
- **Prérequis :** exercices 01 à 15 terminés. Le dossier `starters/16-projet-final/catalogue/` contient la correction complète de l'exercice 15 : consultez-la et réutilisez-en le code autant que nécessaire.
- **Rappel express (sans note) :** citez les trois protections vues dans le parcours, et pour chacune l'attaque ou l'erreur qu'elle empêche.

## 2. La notion en bref

Aucune notion nouvelle ici : vous assemblez celles du parcours. La différence avec le catalogue : **c'est vous qui choisissez** où et comment écrire le code des pages. Seules les fonctions du « Contrat technique » ont des noms imposés, parce que les tests automatiques les appellent.

- **Référence :** relisez les fiches [07](07-formulaire-post.md) (validation), [12](12-requetes-preparees.md) (requêtes préparées), [13](13-pdo-modifier.md) (modifier et supprimer) et [15](15-connexion-utilisateur.md) (connexion).
- **Pour aller plus loin :** [le manuel PHP](https://www.php.net/manual/fr/).

## 3. Cahier des charges

Le campus veut une petite application pour gérer le fonds de sa bibliothèque. Elle se trouve dans `starters/16-projet-final/bibliotheque/` et utilise la même base `atelier_php` que le catalogue (et donc la même table `utilisateurs`).

**Fonctionnalités attendues**

1. **Page publique** (`public/index.php`) : la liste de tous les livres (titre, auteur, année), triée par titre, avec un champ de recherche par titre (GET). Si aucun livre ne correspond, un message le dit.
2. **Connexion et déconnexion** : avec les comptes de la table `utilisateurs` (exercice 15), par exemple `admin` / `catalogue`.
3. **Gestion réservée aux utilisateurs connectés** : ajouter un livre, le modifier (formulaire pré-rempli) et le supprimer, par des formulaires POST. Un visiteur non connecté est redirigé vers la page de connexion.
4. **Messages** : chaque formulaire affiche les erreurs de validation près du champ concerné et garde les valeurs saisies ; chaque action réussie est confirmée.

**Contrat technique** (vérifié par les tests)

- Table `livres`, dans `sql/schema.sql`, avec exactement ces colonnes, dans cet ordre : `id` (entier, clé primaire numérotée automatiquement), `titre` (texte de 150 caractères au plus, obligatoire), `auteur` (texte de 100 caractères au plus, obligatoire), `annee` (entier, obligatoire). Le fichier `sql/donnees.sql` insère au moins 5 livres, dont un titre avec une apostrophe.
- Dans `src/bibliotheque.php`, ces fonctions, avec exactement ces noms et paramètres :

| Fonction | Rôle |
|---|---|
| `validerLivre(array $donnees): array` | Retourne les erreurs par champ (`'titre'`, `'auteur'`, `'annee'`), ou `[]`. Règles : titre obligatoire, 150 caractères au plus ; auteur obligatoire, 100 caractères au plus ; année obligatoire, écrite uniquement avec des chiffres, entre 1450 et l'année en cours (`date('Y')`). |
| `listerLivres(PDO $pdo): array` | Tous les livres (id, titre, auteur, annee), triés par titre. |
| `rechercherLivres(PDO $pdo, string $motCle): array` | Les livres dont le titre contient le mot-clé, triés par titre, avec une requête préparée. |
| `ajouterLivre(PDO $pdo, array $livre): int` | Insère le livre et retourne son identifiant. |
| `trouverLivre(PDO $pdo, int $id): ?array` | Le livre `$id`, ou `null`. |
| `modifierLivre(PDO $pdo, int $id, array $livre): bool` | Modifie le livre ; `false` s'il n'existe pas. |
| `supprimerLivre(PDO $pdo, int $id): bool` | Supprime le livre ; `false` si aucune ligne n'a été supprimée. |

- Les pages appellent ces fonctions ; elles ne contiennent elles-mêmes aucune requête SQL.
- Pour la connexion, copiez `src/utilisateurs.php` et `config/database.php` depuis `catalogue/` (le second est déjà présent).

## 4. Démarche conseillée

Vous organisez votre travail comme vous le souhaitez. Si vous hésitez, cet ordre permet de tester chaque étape :

1. `sql/schema.sql` et `sql/donnees.sql`, exécutés avec `php outils/sql.php starters/16-projet-final/bibliotheque/sql/schema.sql` (puis `donnees.sql`) ;
2. `validerLivre`, puis les fonctions PDO, en lançant les tests après chacune ;
3. la page publique, puis la connexion, puis les pages de gestion ;
4. une relecture « sécurité » de chaque page avec la grille ci-dessous.

Lancer l'application : `php -S 127.0.0.1:8000 -t starters/16-projet-final/bibliotheque/public`.

## 5. Tester et diagnostiquer

- Les tests n'appellent que les fonctions du contrat technique et le schéma. Ils ne lancent jamais vos pages et ne simulent aucune saisie au clavier : la logique (dans `src/`) est testée automatiquement, l'interface (dans `public/`) est vérifiée à la main et lors de la restitution.
- Avant la restitution, testez vous-même, à la main : un livre valide, un titre vide, une année `1449`, l'année prochaine, un titre `<b>gras</b>`, une recherche `l'`, un accès à la page d'ajout sans être connecté, une suppression après déconnexion.

## 6. Livrer

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-16: <ce que vous avez fait>"
  git push origin main
  git tag ex-16
  git push origin ex-16
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :** toutes les fonctionnalités du cahier des charges marchent dans le navigateur, y compris les cas de la section 5.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-16`. Résultat attendu : `OK (7 tests, ...)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-16`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Presque chaque fonction du contrat a une jumelle dans `catalogue/src/` : `validerProduit`, `listerProduits`, `rechercherProduitsBd`, `ajouterProduit`, `trouverProduit`, `modifierProduit`, `supprimerProduit`. Comparez les règles avant de recopier : elles ne sont pas identiques.

</details>

<details><summary>Indice 2</summary>

Si le test du schéma affiche `Observé : ['id int not null', 'titre varchar(150) not null', ...]` dans un ordre différent de l'attendu, l'ordre des colonnes de votre `CREATE TABLE` diffère du contrat.

</details>

<details><summary>Indice 3</summary>

Pour l'année, `ctype_digit` vérifie qu'elle ne contient que des chiffres ; comparez-la ensuite à 1450 et à `date('Y')`. Le test essaie notamment `1885.5` et l'année prochaine.

</details>

<details><summary>Indice 4</summary>

Si une page affiche `Call to undefined function estConnecte()`, il manque le `require_once` de `src/utilisateurs.php` en haut de la page, ou le fichier n'a pas été copié depuis `catalogue/src/`.

</details>

## 8. Grille d'évaluation

| Critère | Insuffisant | Acquis | Maîtrisé |
|---|---|---|---|
| **Pages dynamiques et fonctions** (objectif 1) | Code répété dans les pages, peu ou pas de fonctions. | Les fonctions du contrat existent et sont appelées par les pages. | Les pages ne contiennent que de l'affichage et des appels de fonctions ; le code est lisible et sans répétition. |
| **Listes de données** (objectif 2) | La liste est incomplète ou mal triée. | La liste et la recherche affichent les bons livres. | La liste gère aussi les cas limites (aucun livre, aucun résultat) avec un message adapté. |
| **Validation des entrées** (objectifs 3, 8) | Données invalides acceptées, ou erreurs PHP affichées. | Les règles du contrat sont appliquées côté serveur, avec un message par champ. | Valeurs conservées après erreur, cas limites testés (1449, année prochaine, 151 caractères) et expliqués. |
| **Échappement à l'affichage** (objectif 4) | Au moins une donnée affichée sans `e()`. | Toutes les données issues de la base ou d'un formulaire sont échappées. | L'étudiant montre une tentative de XSS neutralisée et explique pourquoi l'échappement se fait à l'affichage. |
| **Base de données et SQL** (objectif 5) | Schéma absent ou différent du contrat. | Schéma conforme, données de démonstration chargées. | Schéma conforme et justifié (types, contraintes, clé primaire) ; requêtes ciblées par `id`. |
| **PDO et requêtes préparées** (objectif 6) | Au moins une valeur saisie concaténée dans du SQL. | Toutes les requêtes avec une valeur saisie sont préparées. | L'étudiant montre une tentative d'injection neutralisée et explique le rôle des marqueurs. |
| **Sessions et accès** (objectif 7) | Une page de gestion reste accessible sans connexion. | Connexion, déconnexion et protection des trois pages de gestion fonctionnent. | Identifiant de session régénéré ; actions de modification uniquement en POST ; même message pour identifiant inconnu et mauvais mot de passe. |
| **Fonctionnalité attendue** | Moins de la moitié du cahier des charges. | Toutes les fonctionnalités principales marchent. | Tout marche, tests verts sur le jalon `ex-16`, et l'application reste utilisable après des erreurs de saisie. |
| **Sécurité de base** | Mot de passe en clair ou secret dans le dépôt. | Aucun secret dans le dépôt ; mots de passe hachés. | L'étudiant identifie lui-même une faiblesse restante de son application et propose une correction. |
| **Explication de la démarche** | Ne sait pas expliquer son propre code. | Explique le trajet d'un formulaire, du navigateur à la base et retour. | Justifie ses choix d'organisation et compare avec une autre approche possible. |
| **Diagnostic en direct** | Ne parvient pas à localiser une erreur introduite par l'enseignant. | Localise l'erreur grâce au message (fichier, ligne) et la corrige avec aide. | Localise et corrige seul, puis explique comment un test l'aurait détectée. |

## 9. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** ajoutez une colonne `disponible` (le livre est-il emprunté ?) et un bouton « Emprunter / Rendre » réservé aux utilisateurs connectés. Mettez à jour le schéma, les fonctions et la grille de tests manuels.
- **Questions de transfert :**
  - Quelles parties du catalogue avez-vous pu réutiliser telles quelles, et lesquelles avez-vous dû adapter ? Qu'est-ce que cela dit de la façon dont elles étaient écrites ?
  - Si la bibliothèque comptait 100 000 livres, quelle partie de votre application deviendrait lente ou peu pratique ? Que proposeriez-vous ?

## 10. Billet de sortie (à compléter avant la restitution)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
