# Exercice 14 - Garder un panier d'une page à l'autre avec les sessions

**Jalon :** `ex-14` | **Durée indicative :** 3 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Expliquer pourquoi une variable PHP est perdue entre deux pages, et comment une session la conserve.
- Démarrer une session et lire ou modifier `$_SESSION` pour gérer un panier.
- **Prérequis :** exercice 13 terminé (correction dans `starters/14-sessions/`).
- **Rappel express (sans note) :** pourquoi l'ajout au panier passe-t-il par un formulaire POST et non par un lien ? Que fait `$liste[$cle] = ($liste[$cle] ?? 0) + 1;` si `$cle` n'existe pas encore ?

## 2. La notion en bref

Chaque fois que le navigateur demande une page, PHP repart de zéro : toutes les variables de la page précédente ont disparu. Pour un panier, c'est un problème : il doit survivre d'une page à l'autre. Une **session** règle ce problème : le serveur garde un petit tableau de données pour chaque navigateur, et le navigateur le retrouve grâce à un **cookie** qui contient un identifiant de session.

```php
<?php
session_start();                                  // tout en haut de la page, avant le moindre HTML

$_SESSION['langue'] = 'fr';                       // ranger une valeur pour les pages suivantes
$langue = $_SESSION['langue'] ?? 'en';            // la relire, avec une valeur par défaut
unset($_SESSION['langue']);                       // l'oublier
```

- **Vocabulaire :**
  - **Session :** mémoire que le serveur conserve pour un navigateur entre deux pages, accessible dans le tableau `$_SESSION`.
  - **Cookie :** petite donnée que le navigateur renvoie au serveur à chaque requête ; ici, le cookie `PHPSESSID` contient l'identifiant de la session.
  - `session_start()` démarre ou reprend la session ; elle doit être appelée **dans chaque page** qui utilise `$_SESSION`, avant tout affichage.
  - `unset($tableau['cle'])` retire une clé d'un tableau.
  - Une fonction déclarée `): void` ne retourne rien : elle agit (ici, sur `$_SESSION`).
- **Pour aller plus loin :** [les sessions dans le manuel PHP](https://www.php.net/manual/fr/session.examples.basic.php).
- **Exemple commenté :** `starters/14-sessions/src/panier.php`, fonction `incrementerVisites`.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$_SESSION = [];

$_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;
$_SESSION['visites'] = ($_SESSION['visites'] ?? 0) + 1;
echo $_SESSION['visites'];
echo "\n";

$_SESSION['panier'][3] = 2;
echo count($_SESSION['panier']);
echo "\n";
```

En ligne de commande, il n'y a ni navigateur ni cookie : on remplit `$_SESSION` à la main pour observer le fonctionnement du tableau.

## 4. Exécuter et observer (Run)

1. `php starters/14-sessions/predire.php`
2. Comparez avec votre prédiction. Le panier contient deux articles du produit 3 : pourquoi `count` affiche-t-il `1` ?
3. Rechargez le catalogue (`schema.sql` puis `donnees.sql` de `starters/14-sessions/sql/`), lancez la page (`php -S 127.0.0.1:8000 -t starters/14-sessions/public`) et cliquez sur « Ajouter au panier » pour un produit, deux fois. Que montre la page du panier ?

## 5. Investiguer (Investigate)

- Ouvrez les outils de développement du navigateur (`F12`), onglet **Application** (Chrome, Edge) ou **Stockage** (Firefox), rubrique **Cookies**. Le cookie `PHPSESSID` existe-t-il déjà ? Pourquoi, à votre avis ?
- Dans `index.php`, remplacez temporairement le futur `session_start();` par une simple variable `$visites = 0; $visites = $visites + 1;` affichée dans la page. Rechargez plusieurs fois : que vaut-elle à chaque fois ? Annulez.
- Que se passe-t-il si `session_start();` est appelée **après** le `<!doctype html>` ? Lisez l'avertissement `Session cannot be started after headers have already been sent` : quelle ligne a « déjà envoyé » quelque chose ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`src/panier.php`) : `ajouterAuPanier` ajoute 1 à la quantité du produit `$id` dans `$_SESSION['panier']`, en partant de 0 si le produit n'y est pas encore.
  - `TODO 2` : `nombreArticlesPanier` retourne la somme des quantités du panier, ou 0 si le panier n'existe pas.
  - `TODO 3` (`public/index.php`) : démarrez la session en haut de la page, et affichez `nombreArticlesPanier()` dans le lien « Articles dans le panier ».
  - `TODO 4` (`public/panier.php`) : démarrez la session, puis, en POST, ajoutez au panier le produit dont l'identifiant arrive dans le champ `id`.
- **Création autonome :** écrivez `viderPanier(): void`, qui retire le panier de la session sans toucher au reste (par exemple le compteur de visites), et ajoutez à `panier.php` un bouton « Vider le panier » qui l'appelle.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-14: <ce que vous avez fait>"
  git push origin main
  git tag ex-14
  git push origin ex-14
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - après trois ajouts, la page d'accueil et la page du panier affichent toutes deux `Articles dans le panier : 3` ;
  - le total survit au rechargement de la page, mais pas à une fenêtre de navigation privée (nouvelle session) ;
  - ouvrir `panier.php` sans cliquer sur un bouton n'ajoute rien ;
  - « Vider le panier » remet le total à 0.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-14`. Résultat attendu : `OK (6 tests, 11 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-14`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

`ajouterAuPanier` tient en une ligne, sur le modèle de `incrementerVisites` : la clé n'est plus `'visites'` mais `['panier'][$id]`.

</details>

<details><summary>Indice 2</summary>

`nombreArticlesPanier` additionne des **valeurs** : une boucle `foreach ($_SESSION['panier'] ?? [] as $quantite)` et un total, comme `valeurTotale` à l'exercice 04.

</details>

<details><summary>Indice 3</summary>

Si le total reste à 0 malgré les clics, vérifiez que **les deux** pages (`index.php` et `panier.php`) appellent `session_start()` : sans elle, `$_SESSION` est un tableau vide qui n'est jamais enregistré.

</details>

<details><summary>Indice 4</summary>

L'avertissement `session_start(): Session cannot be started after headers have already been sent (output started at ...index.php:2)` indique la ligne qui a affiché quelque chose trop tôt : `session_start();` doit être la première instruction, juste après `<?php`, sans espace ni ligne vide avant `<?php`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** sur `panier.php`, affichez le détail du panier : pour chaque identifiant, le nom du produit (avec `trouverProduit`) et la quantité.
- **Questions de transfert :**
  - Où sont stockées les données de la session : dans le navigateur ou sur le serveur ? Que contient réellement le cookie ?
  - Un panier doit-il être rangé dans la session ou dans la base de données si l'on veut le retrouver sur un autre ordinateur ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
