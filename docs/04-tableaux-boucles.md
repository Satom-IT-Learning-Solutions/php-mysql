# Exercice 04 - Parcourir la liste des produits

**Jalon :** `ex-04` | **Durée indicative :** 3 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Représenter un produit par un tableau associatif, et un catalogue par une liste de produits.
- Parcourir une liste avec `foreach` pour calculer un résultat ou générer du HTML.
- **Prérequis :** exercice 03 terminé (correction dans `starters/04-tableaux-boucles/`).
- **Rappel express (sans note) :** que retourne `etatStock(5)` ? Quelle est la différence entre `<` et `<=` ?

## 2. La notion en bref

Jusqu'ici, la page n'affichait qu'un seul produit, rangé dans trois variables séparées. Un vrai catalogue en contient des dizaines : on range chaque produit dans un **tableau associatif** (nom, prix, quantité réunis), puis tous les produits dans une **liste**. Une **boucle** applique ensuite le même traitement à chaque produit, sans recopier le code.

```php
$eleve = ['prenom' => 'Lina', 'note' => 14];   // un tableau associatif
echo $eleve['prenom'];                         // Lina

$notes = [12, 15, 9];                          // une liste
$somme = 0;
foreach ($notes as $note) {                    // un tour par élément
    $somme = $somme + $note;
}
// $somme vaut 36 ; $notes[] = 18; ajouterait 18 à la fin de la liste
```

Dans une page HTML, on écrit la boucle avec deux-points et `endforeach`, pour bien voir où elle s'arrête :

```php
<?php foreach ($notes as $note): ?>
    <li><?= $note ?></li>
<?php endforeach; ?>
```

- **Vocabulaire :**
  - **Tableau associatif :** tableau dont chaque valeur est rangée sous un nom, sa **clé** : dans `$produit['prix']`, la clé est `'prix'`.
  - **Liste :** tableau dont les éléments sont numérotés automatiquement à partir de 0 : `[12, 15, 9]`. Une liste peut contenir des tableaux associatifs.
  - **Boucle :** instruction qui répète un bloc ; `foreach ($liste as $element)` le répète une fois par élément, en rangeant l'élément courant dans `$element`.
  - **Compteur / accumulateur :** variable initialisée avant la boucle (`$somme = 0;`) et mise à jour à chaque tour.
- **Pour aller plus loin :** [les tableaux](https://www.php.net/manual/fr/language.types.array.php) et [foreach](https://www.php.net/manual/fr/control-structures.foreach.php).
- **Exemple commenté :** `starters/04-tableaux-boucles/src/catalogue.php`, fonction `nomsProduits` (en bas du fichier). Les données sont dans `src/donnees.php`.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$produit = ['nom' => 'Gomme', 'prix' => 0.8];
echo $produit['nom'];
echo "\n";

$total = 0;
foreach ([2, 3, 5] as $nombre) {
    $total = $total + $nombre;
}
echo $total;
echo "\n";
```

## 4. Exécuter et observer (Run)

1. Depuis la racine du dépôt :

   ```bash
   php starters/04-tableaux-boucles/predire.php
   ```

   La commande doit afficher deux courtes lignes, sans message d'erreur.
2. Comparez avec votre prédiction. Combien de tours la boucle fait-elle ? Que vaut `$total` après chaque tour ?
3. Lancez la page : `php -S 127.0.0.1:8000 -t starters/04-tableaux-boucles/public`, puis ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000). Sous « Tous les produits », la liste est encore vide.

## 5. Investiguer (Investigate)

- Ouvrez `src/donnees.php`. Combien de produits contient la liste ? Écrivez l'expression PHP qui donne le prix du Classeur (indice : le premier élément porte le numéro 0).
- Tracez à la main `nomsProduits(produitsDemo())` : notez la valeur de `$noms` après chaque tour de boucle.
- Dans `predire.php`, remplacez `$produit['nom']` par `$produit['Nom']` et relancez. Que dit le message `Warning: Undefined array key` ? Remettez la bonne clé.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`src/catalogue.php`, `valeurStock`) : si `$produit['quantite']` est inférieure ou égale à 0, retournez `0.0` ; sinon retournez `$produit['prix']` multiplié par `$produit['quantite']`. `valeurStock(['nom' => 'Cahier', 'prix' => 3.2, 'quantite' => 12])` doit donner `38.4`.
  - `TODO 2` (`compterRuptures`) : créez un compteur à 0 avant un `foreach` sur `$produits` ; dans la boucle, ajoutez 1 au compteur quand la quantité du produit est inférieure ou égale à 0 ; retournez le compteur après la boucle.
  - `TODO 3` (`public/index.php`, en haut) : remplacez `[]` par `produitsDemo()`.
  - `TODO 4` (`public/index.php`, dans le `<li>`) : affichez le nom du produit, ` — `, son prix formaté avec `formaterPrix`, ` — `, puis son état avec `etatStock`. La page affiche alors une ligne par produit, par exemple `Cahier — 3,20 € — En stock`.
- **Création autonome :** écrivez `valeurTotale(array $produits): float`, qui additionne la valeur de stock de tous les produits de la liste (réutilisez `valeurStock`). Pour une liste vide, elle retourne `0.0`.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-04: <ce que vous avez fait>"
  git push origin main
  git tag ex-04
  git push origin ex-04
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - la page affiche les 4 produits de `produitsDemo()`, chacun sur une ligne, avec son prix formaté et son état ;
  - si vous ajoutez un cinquième produit dans `src/donnees.php`, il apparaît sans modifier `index.php` ;
  - `compterRuptures(produitsDemo())` vaut 1 (le Stylo).
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-04`. Résultat attendu : `OK (6 tests, 12 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-04`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

`valeurStock` reçoit **un** produit, `compterRuptures` en reçoit **une liste**. Seule la seconde a besoin d'une boucle.

</details>

<details><summary>Indice 2</summary>

Inspirez-vous de `nomsProduits` pour `compterRuptures` : même structure (variable avant la boucle, boucle, `return` après), mais la variable est un nombre et elle n'augmente que sous une condition (`if` à l'intérieur du `foreach`).

</details>

<details><summary>Indice 3</summary>

Le message `Warning: Undefined array key "quantité"` indique une clé qui n'existe pas : les clés de `src/donnees.php` sont écrites sans accent (`'quantite'`). Le message `Warning: foreach() argument must be of type array|object` signale une boucle sur autre chose qu'une liste : vérifiez le `TODO 3`.

</details>

<details><summary>Indice 4</summary>

Le test du `TODO 4` cherche, pour chaque produit, le nom suivi de ` — ` et du prix formaté. Le tiret est un tiret long (`—`), entouré de deux espaces : copiez-le depuis le commentaire du `TODO`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** sous la liste, affichez `Valeur totale du stock : ` suivie de `valeurTotale($produits)` formatée, et `Produits en rupture : ` suivi du nombre de ruptures.
- **Questions de transfert :**
  - Un produit arrive avec une quantité de `-2` (erreur de saisie). Que retourne votre `valeurStock` ? Pourquoi est-ce plus sûr que `prix * quantite` tout court ?
  - On veut afficher seulement les produits disponibles. Où ajouteriez-vous une condition : dans la boucle de la page, ou dans une nouvelle fonction ? Justifiez.

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
