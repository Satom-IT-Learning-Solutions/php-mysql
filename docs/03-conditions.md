# Exercice 03 - Afficher l'état du stock avec des conditions

**Jalon :** `ex-03` | **Durée indicative :** 3 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Faire prendre une décision à une fonction avec `if`, `elseif` et `else`.
- Comparer deux valeurs avec les opérateurs `<`, `<=`, `>`, `>=`, `==` et `===`.
- **Prérequis :** exercice 02 terminé (sa correction est dans `starters/03-conditions/`).
- **Rappel express (sans note) :** que retourne `formaterPrix(0)` ? Dans `return "Total : " . $n;`, à quoi sert le point ?

## 2. La notion en bref

Un client veut savoir d'un coup d'œil si un produit est disponible. Selon la quantité en stock, le catalogue doit afficher « Rupture », « Stock faible » ou « En stock » : le programme doit **choisir** entre plusieurs réponses. C'est le rôle d'une condition.

```php
function mention(int $note): string
{
    if ($note >= 16) {
        return "Très bien";
    } elseif ($note >= 12) {
        return "Bien";
    } else {
        return "Passable";
    }
}
```

PHP teste les conditions **de haut en bas** et exécute le premier bloc dont la condition est vraie ; `else` attrape tous les autres cas. Comme `return` termine la fonction, un seul texte est retourné.

- **Vocabulaire :**
  - **Condition :** expression qui vaut vrai (`true`) ou faux (`false`), placée entre les parenthèses du `if`.
  - **Opérateur de comparaison :** `<` (strictement inférieur), `<=` (inférieur ou égal), `>`, `>=`, `==` (égal en valeur), `===` (égal en valeur **et** en type : `5 === 5` est vrai, `5 === "5"` est faux).
  - **Valeur limite :** valeur où la réponse change, comme 5 ou 0 ici. C'est là que se cachent la plupart des erreurs.
- **Pour aller plus loin :** [la structure if](https://www.php.net/manual/fr/control-structures.if.php) et [les opérateurs de comparaison](https://www.php.net/manual/fr/language.operators.comparison.php).
- **Exemple commenté :** `starters/03-conditions/src/catalogue.php`, fonction `niveauPrix`. Attention : elle contient une erreur, que vous allez chercher en section 5.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$quantite = 5;

if ($quantite > 5) {
    echo "Beaucoup";
} elseif ($quantite == 5) {
    echo "Pile cinq";
} else {
    echo "Peu";
}
echo "\n";

$quantite = 0;

if ($quantite > 5) {
    echo "Beaucoup";
} elseif ($quantite == 5) {
    echo "Pile cinq";
} else {
    echo "Peu";
}
echo "\n";
```

## 4. Exécuter et observer (Run)

1. Depuis la racine du dépôt :

   ```bash
   php starters/03-conditions/predire.php
   ```

   En cas de succès, deux lignes s'affichent.
2. Comparez avec votre prédiction. Pour `$quantite = 5`, pourquoi le premier bloc n'est-il pas exécuté ?
3. Lancez la page de l'exercice : `php -S 127.0.0.1:8000 -t starters/03-conditions/public`, puis ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000). Une ligne `État du stock :` vide apparaît sous la quantité.

## 5. Investiguer (Investigate)

- La règle de la boutique, écrite au-dessus de `niveauPrix`, dit : « Premium à partir de 50 €, 50 € compris ». Sans exécuter le code, que retourne `niveauPrix(50)` ? Et `niveauPrix(50.01)` ?
- Trouvez l'opérateur qui ne respecte pas la règle et corrigez-le. Un test (`Erreur niveauPrix ...`) vérifie votre correction.
- Pour `etatStock`, listez les valeurs limites à tester avant d'écrire le code (indice : il y en a au moins quatre, dont une négative).

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :** dans `src/catalogue.php`, remplacez la ligne `return "";` de `etatStock` par un `if` / `elseif` / `else` :
  - `TODO 1` : `if` : si `$quantite` est inférieure ou égale à 0, retournez `"Rupture"` ;
  - `TODO 2` : `elseif` : si elle est inférieure ou égale à 5, retournez `"Stock faible"` ;
  - `TODO 3` : `else` : dans tous les autres cas, retournez `"En stock"`.
  - `TODO 4` (`public/index.php`) : après `État du stock : `, affichez le résultat de `etatStock($quantite)`. Rechargez : avec une quantité de 12, la page affiche `État du stock : En stock`.
- **Création autonome :** écrivez `fraisDePort(float $montant): float`. La livraison coûte `4.9` € pour une commande de moins de 50 €, et elle est gratuite (`0.0`) à partir de 50 €, 50 € compris.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-03: <ce que vous avez fait>"
  git push origin main
  git tag ex-03
  git push origin ex-03
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - en changeant `$quantite` dans `index.php` (0, 3, 5, 6), la page affiche successivement `Rupture`, `Stock faible`, `Stock faible`, `En stock` ;
  - `niveauPrix(50)` respecte la règle de la boutique ;
  - `fraisDePort(49.99)` et `fraisDePort(50)` donnent des résultats différents.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-03`. Résultat attendu : `OK (6 tests, 14 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-03`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Écrivez d'abord le squelette complet, sans les conditions : `if (...) { return "Rupture"; } elseif (...) { return "Stock faible"; } else { return "En stock"; }`. Remplissez ensuite les parenthèses.

</details>

<details><summary>Indice 2</summary>

Si le test indique `etatStock(5)`, `Attendu : "Stock faible"`, `Observé : "En stock"`, votre deuxième condition exclut 5 : `< 5` s'arrête à 4, `<= 5` inclut 5.

</details>

<details><summary>Indice 3</summary>

Le message `PHP Parse error: syntax error, unexpected token "elseif"` signale souvent un `}` manquant ou en trop juste avant le `elseif`. Vérifiez que chaque `{` a son `}` : VS Code surligne la paire quand le curseur est sur l'une d'elles.

</details>

<details><summary>Indice 4</summary>

Pour `fraisDePort`, la limite est la même que dans la règle de `niveauPrix` : « à partir de 50, 50 compris ». Retournez `0.0` (un décimal) et non `0`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** écrivez `etatStock` dans l'ordre inverse (d'abord `> 5`, puis `> 0`, puis `else`). Les tests passent-ils toujours ?
- **Questions de transfert :**
  - Que se passerait-il si on inversait l'ordre du `if` et du `elseif` dans votre version actuelle ? Donnez une quantité pour laquelle le résultat serait faux.
  - La boutique fixe le seuil de « Stock faible » à 10. Quelles lignes changez-vous, et quels cas limites testez-vous ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
