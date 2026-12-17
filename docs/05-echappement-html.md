# Exercice 05 - Afficher des données sans risque (échappement HTML)

**Jalon :** `ex-05` | **Durée indicative :** 3 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Expliquer ce qu'est une faille XSS et pourquoi elle apparaît.
- Échapper toute donnée affichée dans une page avec `htmlspecialchars`, grâce à une petite fonction `e()`.
- **Prérequis :** exercice 04 terminé (correction dans `starters/05-echappement-html/`).
- **Rappel express (sans note) :** dans `foreach ($produits as $produit)`, que contient `$produit` au deuxième tour ? Comment lit-on son nom ?

## 2. La notion en bref

Pour le navigateur, tout ce qui ressemble à une balise **est** une balise. Si un nom de produit contient `<b>`, le texte passe en gras ; s'il contient `<script>`, du JavaScript s'exécute chez chaque visiteur. Or, bientôt, les noms viendront d'un formulaire ou d'une base de données : n'importe qui pourra y glisser des balises. La règle est donc simple : **toute donnée affichée dans du HTML est échappée**, au moment de l'affichage.

```php
$commentaire = "J'adore <i>ce</i> stylo";
echo htmlspecialchars($commentaire, ENT_QUOTES, 'UTF-8');
```

`htmlspecialchars` remplace cinq caractères par leur « entité » HTML : `<` devient `&lt;`, `>` devient `&gt;`, `&` devient `&amp;`, `"` devient `&quot;`, et, grâce à l'option `ENT_QUOTES`, `'` devient `&#039;`. Le navigateur affiche alors ces caractères au lieu de les interpréter. `'UTF-8'` indique l'encodage du texte, pour que les accents soient conservés.

- **Vocabulaire :**
  - **Échappement :** transformation des caractères spéciaux d'un texte pour qu'ils s'affichent tels quels.
  - **XSS (Cross-Site Scripting) :** faille qui permet d'injecter du HTML ou du JavaScript dans une page, parce qu'une donnée y est affichée sans échappement.
  - **Entité HTML :** code comme `&lt;` que le navigateur affiche sous la forme du caractère `<`.
- **Pour aller plus loin :** [htmlspecialchars](https://www.php.net/manual/fr/function.htmlspecialchars.php) et la [fiche OWASP sur les XSS](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$texte = "<b>Promo</b> & 'soldes'";

echo $texte;
echo "\n";

echo htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
echo "\n";
```

## 4. Exécuter et observer (Run)

1. `php starters/05-echappement-html/predire.php`
2. Comparez avec votre prédiction : combien de caractères ont été remplacés dans la deuxième ligne ?
3. Lancez la page : `php -S 127.0.0.1:8000 -t starters/05-echappement-html/public` et ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000). Regardez le titre du produit vedette et le dernier produit de la liste.

## 5. Investiguer (Investigate)

- Le produit vedette s'appelle `Cahier <A5>` (voir `index.php`), mais la page n'affiche que « Cahier ». Ouvrez le code source (`Ctrl` + `U`) : où est passé `<A5>` ?
- Le dernier produit de `src/donnees.php` s'affiche en gras. Qui a décidé de cette mise en forme : vous, ou la personne qui a saisi la donnée ?
- Ajoutez temporairement dans `src/donnees.php` un produit nommé `<script>alert('Piraté')</script>` et rechargez la page. Que se passe-t-il ? Imaginez la même chose sur un site visité par des milliers de personnes. Retirez ce produit.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` : dans `src/catalogue.php`, faites retourner à `e()` le texte échappé par `htmlspecialchars`, avec les options vues dans la notion en bref.
  - `TODO 2` : dans la liste des produits, le nom vient des données : faites-le passer par `e()`. Le dernier produit doit s'afficher `<b>Feutre</b> fluo`, balises visibles et sans gras.
  - `TODO 3` : faites de même pour le titre du produit vedette, qui doit s'afficher `Cahier <A5>` en entier.
- **Création autonome :** écrivez `ligneProduit(array $produit): string`, qui retourne la ligne HTML complète d'un produit : `<li>`, le nom échappé, ` — `, le prix formaté, ` — `, l'état du stock, `</li>`. Par exemple : `<li>Cahier — 3,20 € — En stock</li>`. Les balises `<li>` et `</li>`, écrites par vous, ne sont pas échappées.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-05: <ce que vous avez fait>"
  git push origin main
  git tag ex-05
  git push origin ex-05
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - la page affiche `Cahier <A5>` et `<b>Feutre</b> fluo` comme du texte, balises visibles ;
  - dans le code source de la page, ces noms apparaissent avec `&lt;` et `&gt;` ;
  - les accents (`Quantité`, `État`) sont intacts.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-05`. Résultat attendu : `OK (6 tests, 8 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-05`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

`e()` ne fait qu'une chose : elle retourne le résultat d'un appel à `htmlspecialchars`, avec trois arguments. Son corps tient en une ligne.

</details>

<details><summary>Indice 2</summary>

Si le test `e neutralise les apostrophes` échoue avec `Observé : "L'atelier ..."`, l'apostrophe n'est pas échappée : il manque l'option `ENT_QUOTES` en deuxième argument.

</details>

<details><summary>Indice 3</summary>

Si le message est `PHP Fatal error: Uncaught ArgumentCountError: Too few arguments to function e()`, vous avez écrit `e()` sans rien entre les parenthèses : la valeur à échapper va **dedans**, par exemple `e($nomProduit)`.

</details>

<details><summary>Indice 4</summary>

Pour `ligneProduit`, assemblez les morceaux avec des concaténations, dans l'ordre de l'exemple. Si le test échoue, comparez caractère par caractère les lignes `Attendu` et `Observé` : une espace oubliée autour du tiret long `—` suffit à faire échouer le test.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** utilisez `ligneProduit` dans la boucle de `index.php` à la place du contenu du `<li>`. Attention : faut-il alors écrire `<?= e(ligneProduit($produit)) ?>` ou `<?= ligneProduit($produit) ?>` ? Testez les deux.
- **Questions de transfert :**
  - Pourquoi échapper **au moment de l'affichage** plutôt qu'au moment où l'on range la donnée ?
  - Un prix (`3,20 €`) a-t-il besoin d'être échappé ? Et un nom de produit qui ne contient aucun `<` aujourd'hui ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
