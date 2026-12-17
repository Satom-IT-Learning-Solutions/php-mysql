# Exercice 13 - Modifier et supprimer des produits depuis le site

**Jalon :** `ex-13` | **Durée indicative :** 4 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Écrire des fonctions PDO qui modifient (`UPDATE`) et suppriment (`DELETE`) une ligne ciblée, et qui disent si l'opération a eu lieu.
- Déclencher ces opérations depuis des pages, uniquement par un formulaire POST.
- **Prérequis :** exercices 10 et 12 terminés (correction de l'exercice 12 dans `starters/13-pdo-modifier/`, avec `trouverProduit`).
- **Rappel express (sans note) :** pourquoi faut-il toujours un `WHERE` dans un `UPDATE` ? Que retourne `trouverProduit($pdo, 999)` ?

## 2. La notion en bref

Chaque produit de la liste a maintenant un lien « Modifier » et un bouton « Supprimer ». Le lien ouvre `modifier.php?id=3` : un formulaire pré-rempli, qui renvoie ses champs en POST avec l'identifiant dans un **champ caché**. Le bouton envoie un petit formulaire POST vers `supprimer.php`. Une suppression ne se déclenche **jamais** par un simple lien (GET) : un navigateur, un robot d'indexation ou un aperçu de lien peuvent suivre un lien tout seul.

```php
$requete = $pdo->prepare("UPDATE clients SET points = :points WHERE id = :id");
$requete->execute(['points' => 50, 'id' => $id]);
echo $requete->rowCount();     // nombre de lignes réellement modifiées
```

```html
<form method="post" action="archiver.php">
    <input type="hidden" name="id" value="7">
    <button type="submit">Archiver</button>
</form>
```

- **Vocabulaire :**
  - `rowCount()` donne le nombre de lignes touchées par la dernière exécution d'un `UPDATE` ou d'un `DELETE`. Attention : pour un `UPDATE`, MySQL ne compte que les lignes dont une valeur a **vraiment changé**.
  - **Champ caché** (`type="hidden"`) : champ de formulaire invisible, envoyé avec les autres. Le visiteur peut quand même le modifier : sa valeur se valide comme les autres.
  - `(int) ($_POST['id'] ?? 0)` convertit l'identifiant reçu en nombre entier : `"3"` devient `3`, un texte quelconque devient `0`, qui ne correspond à aucun produit.
- **Pour aller plus loin :** [PDOStatement::rowCount](https://www.php.net/manual/fr/pdostatement.rowcount.php) et [les méthodes HTTP sûres](https://developer.mozilla.org/fr/docs/Glossary/Safe/HTTP).
- **Où regarder dans le starter :** les boutons de `public/index.php` (dans le `<li>`), le formulaire de `public/modifier.php` et la page `public/supprimer.php`.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
require __DIR__ . '/src/produits.php';

$pdo = connexion();

$requete = $pdo->prepare("UPDATE produits SET quantite = :quantite WHERE id = :id");
$requete->execute(['quantite' => 8, 'id' => 999]);
echo $requete->rowCount();
echo "\n";

$requete->execute(['quantite' => 8, 'id' => 3]);
echo $requete->rowCount();
echo "\n";
```

## 4. Exécuter et observer (Run)

1. Rechargez le catalogue (`schema.sql` puis `donnees.sql` de `starters/13-pdo-modifier/sql/`), puis :

   ```bash
   php starters/13-pdo-modifier/predire.php
   ```

2. Comparez avec votre prédiction : pourquoi deux valeurs différentes ?
3. Lancez la page (`php -S 127.0.0.1:8000 -t starters/13-pdo-modifier/public`), cliquez sur « Modifier » pour un produit, puis sur « Supprimer ». Que font ces pages pour l'instant ?

## 5. Investiguer (Investigate)

- Relancez `predire.php` **sans** recharger le catalogue. Pourquoi la seconde valeur devient-elle `0`, alors que le produit 3 existe ? Qu'en déduisez-vous pour savoir si un produit existe avant de le modifier ?
- Ouvrez [http://127.0.0.1:8000/modifier.php?id=abc](http://127.0.0.1:8000/modifier.php?id=abc). Quelle valeur prend `$id` après `(int)` ? Quel message affiche la page, et pourquoi ?
- Dans le code source de la liste (`Ctrl` + `U`), retrouvez le champ caché d'un bouton « Supprimer ». Qu'est-ce qui empêcherait un visiteur de changer sa valeur ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`src/produits.php`) : `modifierProduit` retourne `false` si `trouverProduit` ne trouve pas `$id` ; sinon, elle met à jour nom, prix et quantité avec une requête préparée et retourne `true`.
  - `TODO 2` : `supprimerProduit` supprime la ligne `$id` avec une requête préparée et retourne `true` si une ligne a été supprimée, `false` sinon.
  - `TODO 3` (`public/modifier.php`) : si le produit existe, pré-remplissez `$donnees` avec ses valeurs ; en POST, relisez et validez les champs comme dans `ajouter.php`, puis, sans erreur, appelez `modifierProduit` et passez `$succes` à `true`.
  - `TODO 4` (`public/supprimer.php`) : seulement en POST, appelez `supprimerProduit` avec l'identifiant reçu et affichez `Produit supprimé.` ou `Produit introuvable.`.
- **Création autonome :** écrivez `ajusterStock(PDO $pdo, int $id, int $delta): bool`, qui ajoute `$delta` (positif ou négatif) à la quantité du produit, et retourne `true`. Si le produit n'existe pas, ou si la quantité deviendrait négative, rien ne change et la fonction retourne `false`.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-13: <ce que vous avez fait>"
  git push origin main
  git tag ex-13
  git push origin ex-13
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - « Modifier » ouvre un formulaire pré-rempli ; après enregistrement, la liste montre les nouvelles valeurs ;
  - un enregistrement invalide (nom vide) affiche l'erreur et ne modifie pas la base ;
  - « Supprimer » retire le produit de la liste ; ouvrir directement `supprimer.php?id=2` dans la barre d'adresse ne supprime rien ;
  - un produit dont le nom contient une apostrophe se modifie sans erreur.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-13`. Résultat attendu : `OK (8 tests, 22 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-13`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Ne vous fiez pas à `rowCount()` dans `modifierProduit` (section 5) : l'existence du produit se vérifie **avant** la mise à jour, avec `trouverProduit($pdo, $id) === null`.

</details>

<details><summary>Indice 2</summary>

Pour `supprimerProduit`, `rowCount()` est fiable : une ligne supprimée compte toujours. Retournez directement la comparaison `$requete->rowCount() === 1`.

</details>

<details><summary>Indice 3</summary>

Si `modifier.php` affiche `Warning: Undefined array key "nom"` en POST, vous lisez `$_POST['nom']` sans `?? ''`. Si la modification « ne fait rien », vérifiez que l'`id` envoyé par le champ caché arrive bien : `$id` est calculé en haut de la page à partir de `$_GET` **ou** de `$_POST`.

</details>

<details><summary>Indice 4</summary>

Pour `ajusterStock`, récupérez d'abord le produit avec `trouverProduit`, testez les deux cas de refus, puis seulement exécutez `UPDATE produits SET quantite = quantite + :delta WHERE id = :id`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** ajoutez dans chaque ligne de la liste deux boutons `+1` et `-1` qui appellent `ajusterStock` via une nouvelle page `stock.php` (en POST).
- **Questions de transfert :**
  - Pourquoi une suppression par lien GET est-elle dangereuse, même si le lien n'est visible que par vous ?
  - En l'état, n'importe quel visiteur peut supprimer un produit. Que manque-t-il au site ? (Vous y répondrez aux exercices 14 et 15.)

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
