# Exercice 06 - Rechercher un produit avec un formulaire GET

**Jalon :** `ex-06` | **Durée indicative :** 4 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Lire une donnée envoyée par un formulaire en GET, sans avertissement si elle est absente.
- Filtrer une liste selon un mot-clé saisi par l'utilisateur.
- **Prérequis :** exercice 05 terminé (correction dans `starters/06-formulaire-get/`).
- **Rappel express (sans note) :** pourquoi faut-il écrire `<?= e($nom) ?>` plutôt que `<?= $nom ?>` ? Que contient `$total` après une boucle qui additionne `[2, 3, 5]` ?

## 2. La notion en bref

Le catalogue grandit : le visiteur doit pouvoir chercher un produit par son nom. Le formulaire de recherche (déjà présent dans `index.php`) envoie le mot-clé **dans l'adresse de la page** : en cherchant « stylo », le navigateur demande `index.php?q=stylo`. PHP range automatiquement ces paramètres dans le tableau `$_GET`.

```php
// adresse demandée : meteo.php?ville=++Lyon
$ville = trim($_GET['ville'] ?? '');   // "Lyon"
$pays = trim($_GET['pays'] ?? '');     // "" : le paramètre est absent

str_contains("bonjour", "jour");       // true : "jour" est dans "bonjour"
mb_strtolower("ÉTÉ");                  // "été" : mise en minuscules, accents compris
```

```php
<?php if ($pays === ''): ?>
    <p>Aucun pays indiqué.</p>
<?php endif; ?>
```

- **Vocabulaire :**
  - **GET :** méthode d'envoi d'un formulaire qui place les données dans l'adresse (après le `?`). Pratique pour une recherche : on peut copier l'adresse et la partager.
  - **Superglobale :** variable que PHP remplit tout seul et qui existe partout, comme `$_GET`.
  - **Opérateur `??` :** `$a ?? $b` vaut `$a` s'il existe, sinon `$b`. Il évite l'avertissement `Undefined array key` quand le formulaire n'a pas encore été envoyé.
  - `trim()` retire les espaces au début et à la fin d'un texte.
- **Pour aller plus loin :** [la variable $_GET](https://www.php.net/manual/fr/reserved.variables.get.php), [str_contains](https://www.php.net/manual/fr/function.str-contains.php) et [l'opérateur ??](https://www.php.net/manual/fr/language.operators.comparison.php#language.operators.comparison.coalesce).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$_GET = ['q' => '  Cahier  '];

$motCle = trim($_GET['q'] ?? '');
echo "[" . $motCle . "]";
echo "\n";

$autre = trim($_GET['page'] ?? '');
echo "[" . $autre . "]";
echo "\n";

if (str_contains(mb_strtolower('Classeur'), mb_strtolower('SEUR'))) {
    echo "trouvé";
} else {
    echo "absent";
}
echo "\n";
```

Ici, `$_GET` est rempli à la main pour imiter l'adresse `index.php?q=++Cahier++` (un `+` représente une espace dans une adresse).

## 4. Exécuter et observer (Run)

1. `php starters/06-formulaire-get/predire.php`
2. Comparez avec votre prédiction. À quoi servent les crochets `[` `]` affichés autour du mot-clé ?
3. Lancez la page : `php -S 127.0.0.1:8000 -t starters/06-formulaire-get/public`, ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000), tapez `stylo` dans le champ de recherche et validez. Observez la barre d'adresse et la liste.

## 5. Investiguer (Investigate)

- Après la recherche, quelle adresse le navigateur affiche-t-il ? De quel attribut du `<form>` vient le nom `q` ?
- Dans la barre d'adresse, remplacez `stylo` par `classeur` et validez, sans passer par le formulaire. Que montre cette expérience sur la provenance des données de `$_GET` ?
- Dans `index.php`, remplacez temporairement `$motCle = "";` par `$motCle = $_GET['q'];` puis ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000) sans paramètre. Quel avertissement apparaît, et pourquoi `?? ''` l'évite-t-il ? Annulez la modification.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` : dans `index.php`, rangez dans `$motCle` le paramètre `q`, sans espaces autour, et sans avertissement quand il est absent.
  - `TODO 2` : dans `src/catalogue.php`, faites retourner à `rechercherProduits` les seuls produits dont le nom contient le mot-clé, sans tenir compte des majuscules. Avec un mot-clé vide, elle retourne toute la liste.
  - `TODO 3` : dans `index.php`, ne gardez dans `$produits` que les résultats de `rechercherProduits`.
  - `TODO 4` : quand aucun produit ne correspond, affichez au-dessus de la liste `Aucun produit ne correspond à « … ».`, avec le mot-clé échappé à la place des points de suspension.
- **Création autonome :** écrivez `filtrerParPrixMax(array $produits, float $max): array`, qui retourne les produits dont le prix est inférieur ou égal à `$max`, dans le même ordre.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-06: <ce que vous avez fait>"
  git push origin main
  git tag ex-06
  git push origin ex-06
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - `http://127.0.0.1:8000/?q=STYLO` n'affiche que le Stylo ;
  - `http://127.0.0.1:8000/` (sans paramètre) affiche tous les produits, sans avertissement ;
  - `http://127.0.0.1:8000/?q=<i>zzz` affiche le message « Aucun produit ne correspond à « <i>zzz ». », balises visibles ;
  - le champ de recherche garde le mot-clé saisi après la recherche.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-06`. Résultat attendu : `OK (7 tests, 11 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-06`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

`rechercherProduits` ressemble à `nomsProduits` de l'exercice 04 : une liste vide avant la boucle, une condition dans la boucle, la liste retournée après. La différence : on ajoute le **produit entier** (`$resultats[] = $produit;`), seulement s'il correspond.

</details>

<details><summary>Indice 2</summary>

Pour ignorer les majuscules, mettez en minuscules **les deux** textes avant de les comparer : `str_contains(mb_strtolower(...), mb_strtolower(...))`.

</details>

<details><summary>Indice 3</summary>

Le message `Warning: Undefined array key "q"` apparaît quand on lit `$_GET['q']` alors que l'adresse ne contient pas `?q=` : ajoutez `?? ''` juste après `$_GET['q']`, à l'intérieur de `trim(...)`.

</details>

<details><summary>Indice 4</summary>

Pour le message, une liste vide se teste avec `$produits === []`. Placez le bloc `<?php if (...): ?> ... <?php endif; ?>` juste avant la balise `<ul>`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** ajoutez au formulaire un second champ `max` (prix maximum) et appliquez `filtrerParPrixMax` après la recherche, seulement si ce champ n'est pas vide.
- **Questions de transfert :**
  - Pourquoi une recherche convient-elle bien à GET ? Citeriez-vous un formulaire qui ne devrait **pas** utiliser GET ?
  - Un visiteur cherche `  ` (deux espaces). Que retourne votre page, et est-ce le comportement souhaitable ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
