# Auto-diagnostic : par où commencer ?

**Durée :** 30 minutes pour les questions, 15 minutes pour la tâche pratique. **Ce questionnaire n'est pas noté.** Il sert à repérer les exercices sur lesquels vous passerez plus de temps. Répondez **sans chercher** les réponses : « je ne sais pas » est une réponse utile.

## 1. Questions

Pour chaque question, notez votre réponse, puis votre **niveau de confiance** :
1 = je devine, 2 = j'hésite, 3 = je suis sûr(e).

| N° | Question | Votre réponse | Confiance (1 à 3) | Exercice concerné |
|---|---|---|---|---|
| 1 | Un fichier `index.php` contient `<h1><?= $titre ?></h1>`. Que reçoit le navigateur : ce texte tel quel, ou autre chose ? | | | [01](01-premiere-page.md) |
| 2 | Quelle est la différence entre `$prix = 3.2;` et `$prix = "3.2";` ? | | | [01](01-premiere-page.md) |
| 3 | Que retourne une fonction déclarée `function f(int $n): int { return $n + 1; }` quand on l'appelle avec `f(4)` ? | | | [02](02-fonctions.md) |
| 4 | Que vaut `"Prix : " . "3,20 €"` ? | | | [02](02-fonctions.md) |
| 5 | Avec `if ($q <= 0) { ... } elseif ($q <= 5) { ... } else { ... }`, quel bloc s'exécute pour `$q = 5` ? | | | [03](03-conditions.md) |
| 6 | Comment lire le prix rangé dans `$produit = ['nom' => 'Cahier', 'prix' => 3.2];` ? | | | [04](04-tableaux-boucles.md) |
| 7 | Combien de fois s'exécute le bloc de `foreach ([2, 3, 5] as $n) { ... }` ? | | | [04](04-tableaux-boucles.md) |
| 8 | Pourquoi afficher un nom de produit avec `htmlspecialchars` plutôt que directement ? | | | [05](05-echappement-html.md) |
| 9 | Un formulaire de recherche en GET envoie le champ `q`. Où PHP range-t-il sa valeur, et que se passe-t-il si on lit `$_GET['q']` alors que le formulaire n'a pas été envoyé ? | | | [06](06-formulaire-get.md) |
| 10 | Un champ HTML porte l'attribut `required`. Faut-il quand même vérifier en PHP qu'il n'est pas vide ? Pourquoi ? | | | [07](07-formulaire-post.md) |
| 11 | Dans une table, à quoi sert une clé primaire `id INT AUTO_INCREMENT PRIMARY KEY` ? | | | [08](08-tables-sql.md) |
| 12 | Écrivez la requête SQL qui affiche le nom des produits dont le prix est inférieur à 5, du moins cher au plus cher. | | | [09](09-requetes-sql.md) |
| 13 | Que fait `UPDATE produits SET prix = 2;` sur une table de 5 produits ? | | | [10](10-modifier-sql.md) |
| 14 | Que faut-il à PHP pour envoyer une requête à MySQL ? Citez l'outil (l'extension) utilisé dans ce cours. | | | [11](11-pdo-connexion.md) |
| 15 | Pourquoi est-il dangereux d'écrire `"... WHERE nom LIKE '%" . $motCle . "%'"` avec un mot-clé saisi par un visiteur ? | | | [12](12-requetes-preparees.md) |
| 16 | Une page de suppression peut-elle être déclenchée par un simple lien `supprimer.php?id=3` ? Pourquoi ? | | | [13](13-pdo-modifier.md) |
| 17 | Deux pages PHP différentes peuvent-elles partager une variable ? Si oui, avec quel mécanisme ? | | | [14](14-sessions.md) |
| 18 | Faut-il enregistrer le mot de passe d'un utilisateur tel quel dans la base ? Sinon, que stocke-t-on ? | | | [15](15-connexion-utilisateur.md) |

## 2. Tâche pratique (15 minutes)

Sans aide, dans un fichier `essai.html` que vous ne commiterez pas, écrivez une page HTML qui contient :

1. un titre de niveau 1 « Ma bibliothèque » ;
2. une liste à puces de trois livres ;
3. un formulaire avec un champ texte nommé `titre`, son étiquette `<label>` et un bouton « Ajouter ».

Ouvrez la page dans le navigateur. Vérifiez vous-même : le titre, la liste et le formulaire s'affichent ; cliquer sur l'étiquette place le curseur dans le champ ; le bouton recharge la page en ajoutant `?titre=...` à l'adresse.

- Si vous avez réussi seul en moins de 15 minutes : vos prérequis HTML sont acquis.
- Sinon : avant l'exercice 01, revoyez [les bases HTML de W3Schools](https://www.w3schools.com/html/) (titres, listes, formulaires). Le parcours suppose ces balises connues.

## 3. Lire vos résultats

Comparez vos réponses avec le corrigé ci-dessous, **après** avoir tout rempli. Pour chaque question, appliquez **une seule** des trois règles suivantes, selon votre réponse et votre confiance :

| Votre réponse | Confiance | Que faire dans l'exercice concerné |
|---|---|---|
| Fausse, incomplète ou « je ne sais pas » | 1, 2 ou 3 | Suivez l'exercice en entier, lisez « La notion en bref » avant de commencer, et ouvrez les indices un par un dès que vous bloquez plus de 10 minutes. Si votre confiance était 3, notez cette surprise dans le billet de sortie : c'est une idée reçue à corriger. |
| Juste | 1 ou 2 | Suivez l'exercice normalement : la notion est en train de s'installer. |
| Juste | 3 | Suivez l'exercice normalement, puis faites le défi facultatif de la section 8. |

Gardez cette page : vous pourrez refaire le questionnaire à mi-parcours (après l'exercice 08) pour mesurer vos progrès.

<details><summary>Corrigé (à ouvrir après avoir tout rempli)</summary>

1. Autre chose : le serveur exécute le PHP et le navigateur reçoit `<h1>` suivi de la **valeur** de `$titre`. Il ne voit jamais `<?=` ni `$titre`.
2. `3.2` est un nombre décimal (`float`) ; `"3.2"` est un texte (`string`) qui ressemble à un nombre.
3. `5`.
4. `"Prix : 3,20 €"` : le point colle les deux textes.
5. Le bloc du `elseif` : `5 <= 0` est faux, `5 <= 5` est vrai.
6. `$produit['prix']`.
7. Trois fois, une par élément.
8. Si le nom contient des balises (`<b>`, `<script>`), le navigateur les interpréterait : risque de faille XSS. `htmlspecialchars` les fait afficher comme du texte.
9. Dans `$_GET['q']`. Si le formulaire n'a pas été envoyé, la clé n'existe pas : PHP affiche l'avertissement `Undefined array key "q"`. On écrit `$_GET['q'] ?? ''`.
10. Oui : `required` se contourne facilement depuis le navigateur. Seule la validation côté serveur est fiable.
11. À identifier chaque ligne sans ambiguïté ; MySQL la numérote tout seul (1, 2, 3…).
12. `SELECT nom FROM produits WHERE prix < 5 ORDER BY prix ASC;`
13. Il met le prix de **tous** les produits à 2, faute de `WHERE`.
14. Une connexion ; dans ce cours, l'extension **PDO**.
15. Le texte saisi devient une partie de la requête SQL : une apostrophe la fait planter, et un visiteur peut en changer le sens (injection SQL). Il faut une requête préparée.
16. Non : un lien (GET) peut être suivi par un robot, un aperçu ou un simple clic involontaire. Une suppression passe par un formulaire POST.
17. Oui, avec une **session** (`session_start()` et `$_SESSION`).
18. Non : on stocke son **hachage**, obtenu avec `password_hash`, et on le vérifie avec `password_verify`.

</details>
