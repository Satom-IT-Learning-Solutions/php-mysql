# Exercice 12 - Se protéger des injections SQL avec les requêtes préparées

**Jalon :** `ex-12` | **Durée indicative :** 4 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Expliquer comment une injection SQL détourne une requête construite par concaténation.
- Écrire des requêtes préparées (`prepare`, marqueurs nommés, `execute`) pour rechercher et ajouter des produits.
- **Prérequis :** exercice 11 terminé (correction dans `starters/12-requetes-preparees/`).
- **Rappel express (sans note) :** que retourne `$requete->fetchAll()` ? Dans l'exercice 05, pourquoi n'affiche-t-on jamais une donnée saisie sans `e()` ?

## 2. La notion en bref

Pour faire chercher MySQL, une idée naturelle consiste à coller le mot-clé saisi dans le texte de la requête. Mais si le mot-clé contient une apostrophe, il **referme le texte SQL** : au mieux la requête plante, au pire le visiteur réécrit la requête à sa guise. C'est l'**injection SQL**. La parade : une **requête préparée**, envoyée en deux temps. D'abord le SQL, avec des emplacements nommés ; ensuite les valeurs, que MySQL traite toujours comme des données, jamais comme du SQL.

```php
$requete = $pdo->prepare("SELECT email FROM clients WHERE ville = :ville ORDER BY email");
$requete->execute(['ville' => $villeSaisie]);
$clients = $requete->fetchAll();

$requete = $pdo->prepare("INSERT INTO clients (email) VALUES (:email)");
$requete->execute(['email' => $emailSaisi]);
$id = (int) $pdo->lastInsertId();     // id attribué par AUTO_INCREMENT
```

- **Vocabulaire :**
  - **Injection SQL :** attaque qui glisse du SQL dans une donnée saisie pour changer le sens d'une requête.
  - **Requête préparée :** requête envoyée avec `prepare()`, puis exécutée avec `execute()` et un tableau de valeurs.
  - **Marqueur :** emplacement nommé comme `:ville` dans le SQL ; la clé `'ville'` du tableau passé à `execute()` lui donne sa valeur. Un marqueur remplace une **valeur entière** : pour un `LIKE`, les `%` font partie de la valeur (`'%' . $motCle . '%'`).
  - `$pdo->lastInsertId()` donne, sous forme de texte, l'`id` de la dernière ligne insérée ; `(int)` le convertit en nombre entier.
  - **`null` et `?array` :** `null` signifie « aucune valeur ». Une fonction déclarée `): ?array` retourne soit un tableau, soit `null`.
- **Pour aller plus loin :** [requêtes préparées dans le manuel PHP](https://www.php.net/manual/fr/pdo.prepared-statements.php) et [la fiche OWASP sur les injections SQL](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$motCle = "d'été";
$sql = "SELECT nom FROM produits WHERE nom LIKE '%" . $motCle . "%'";
echo $sql;
echo "\n";

$motCle = "x' OR '1'='1";
$sql = "SELECT nom FROM produits WHERE nom LIKE '%" . $motCle . "%'";
echo $sql;
echo "\n";
```

Aucune base n'est contactée : on affiche seulement le texte SQL obtenu.

## 4. Exécuter et observer (Run)

1. `php starters/12-requetes-preparees/predire.php`
2. Comparez avec votre prédiction. Dans chaque ligne, repérez où commence et où finit le texte entre apostrophes **selon MySQL**. Que devient `OR '1'='1'` dans la seconde requête ?
3. Rechargez le catalogue (`schema.sql` puis `donnees.sql` de `starters/12-requetes-preparees/sql/`) et lancez la page : `php -S 127.0.0.1:8000 -t starters/12-requetes-preparees/public`.

## 5. Investiguer (Investigate)

- Dans `src/produits.php`, la fonction `rechercherProduitsBd` construit sa requête par concaténation, comme dans `predire.php`. Dans `index.php`, faites tout de suite le `TODO 4` (utiliser `rechercherProduitsBd`), puis cherchez `d'été` dans la page. Quel message obtenez-vous, et que contient-il de la requête ?
- Cherchez maintenant `x' OR '1'='1`. Combien de produits s'affichent ? Pourquoi est-ce grave si, demain, la même requête vérifie un mot de passe ?
- Laissez le `TODO 4` en place : il restera valable après la correction de `rechercherProduitsBd`.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` : réécrivez `rechercherProduitsBd` avec une requête préparée et un marqueur `:motif` ; passez `'%' . $motCle . '%'` à `execute()`, puis retournez `fetchAll()`. Gardez le tri par nom.
  - `TODO 2` : écrivez le corps de `ajouterProduit` : une requête `INSERT` préparée avec trois marqueurs (`:nom`, `:prix`, `:quantite`) remplis à partir de `$produit`.
  - `TODO 3` : à la fin de `ajouterProduit`, retournez l'identifiant du produit créé, converti en entier.
  - `TODO 4` : dans `index.php`, la recherche passe par `rechercherProduitsBd(connexion(), $motCle)` (déjà fait en section 5) ; dans `ajouter.php`, quand il n'y a pas d'erreur, enregistrez le produit avec `ajouterProduit(connexion(), $donnees)` et rangez l'identifiant dans `$idCree`.
- **Création autonome :** écrivez `trouverProduit(PDO $pdo, int $id): ?array`, qui retourne le produit (id, nom, prix, quantite) dont l'identifiant est `$id`, ou `null` s'il n'existe pas. Elle servira à l'exercice suivant.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-12: <ce que vous avez fait>"
  git push origin main
  git tag ex-12
  git push origin ex-12
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - chercher `d'été` n'affiche plus d'erreur, mais le message « Aucun produit ne correspond » ;
  - chercher `x' OR '1'='1` n'affiche aucun produit ;
  - un produit ajouté depuis `ajouter.php` (par exemple `Cahier d'été`) apparaît dans la liste, avec son apostrophe ;
  - plus aucune requête de `src/produits.php` ne contient de `.` collant une variable dans le SQL.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-12`. Résultat attendu : `OK (7 tests, 12 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-12`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Une requête préparée se fait toujours en trois temps : `$requete = $pdo->prepare("... :motif ...");`, puis `$requete->execute(['motif' => ...]);`, puis `return $requete->fetchAll();`.

</details>

<details><summary>Indice 2</summary>

N'écrivez pas d'apostrophes autour d'un marqueur : `LIKE :motif`, et non `LIKE ':motif'`. Avec les apostrophes, MySQL cherche littéralement le texte « :motif ».

</details>

<details><summary>Indice 3</summary>

Le message `SQLSTATE[HY093]: Invalid parameter number` signifie que les marqueurs du SQL et les clés du tableau d'`execute()` ne correspondent pas : même nombre, mêmes noms (sans les deux-points dans les clés).

</details>

<details><summary>Indice 4</summary>

Pour `trouverProduit`, lisez une seule ligne avec `$requete->fetch()`. Quand aucune ligne ne correspond, `fetch()` retourne `false` : testez ce cas avec `=== false` et retournez `null`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** après un ajout réussi, affichez un lien « Voir le catalogue » qui ramène à `index.php?q=` suivi du nom du produit créé. Quel caractère pose problème dans une adresse, et quelle fonction de PHP pourrait le régler ([urlencode](https://www.php.net/manual/fr/function.urlencode.php)) ?
- **Questions de transfert :**
  - Une requête préparée protège-t-elle aussi contre les XSS de l'exercice 05 ? Que se passe-t-il si un produit nommé `<script>...</script>` est ajouté par `ajouter.php` ?
  - Pourquoi valider les données (exercice 07) **et** préparer la requête ? Donnez un cas que l'une des protections laisse passer.

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
