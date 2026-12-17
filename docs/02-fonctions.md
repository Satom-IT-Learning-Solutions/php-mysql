# Exercice 02 - Formater un prix avec une fonction

**Jalon :** `ex-02` | **Durée indicative :** 3 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Déclarer une fonction avec des paramètres et une valeur de retour, puis l'appeler depuis une page.
- Assembler des textes avec l'opérateur de concaténation `.` (point).
- **Prérequis :** exercice 01 terminé. Le dossier `starters/02-fonctions/` contient sa correction : comparez-la à votre travail.
- **Rappel express (sans note) :** quelle est la différence entre `$prix = 3.2;` et `$prix = "3.2";` ? Que fait `<?= $prix ?>` dans une page HTML ?

## 2. La notion en bref

Dans le catalogue, chaque prix doit s'afficher à la française : `3,20 €` et non `3.2`. Plutôt que de répéter ce calcul à chaque affichage, on l'écrit **une seule fois** dans une fonction, puis on l'appelle partout où l'on en a besoin. Si la règle d'affichage change, on ne modifie qu'un endroit.

```php
function saluer(string $prenom): string
{
    return "Bonjour " . $prenom . " !";
}

echo saluer("Ada");                              // Bonjour Ada !
echo number_format(1500.456, 1, '.', ',');       // 1,500.5
```

- **Vocabulaire :**
  - **Fonction :** bloc de code nommé, déclaré avec `function`, qu'on exécute en l'**appelant** par son nom suivi de parenthèses : `saluer("Ada")`.
  - **Paramètre :** valeur reçue par la fonction lors de l'appel ; `string $prenom` annonce un paramètre de type texte nommé `$prenom`.
  - **Valeur de retour :** résultat renvoyé par `return` à l'endroit de l'appel. `): string` annonce le type de ce résultat.
  - **Concaténation :** l'opérateur `.` colle deux textes : `"Bon" . "jour"` donne `"Bonjour"`.
  - `number_format($nombre, decimales, separateurDecimal, separateurMilliers)` est une fonction fournie par PHP : elle arrondit un nombre et l'écrit sous forme de texte.
  - `require_once __DIR__ . '/../src/catalogue.php';` (en haut de `index.php`, déjà écrit) charge les fonctions d'un autre fichier pour pouvoir les appeler dans la page.
- **Pour aller plus loin :** [les fonctions définies par l'utilisateur](https://www.php.net/manual/fr/functions.user-defined.php) et [number_format](https://www.php.net/manual/fr/function.number-format.php).
- **Exemple commenté :** `starters/02-fonctions/src/catalogue.php`, fonction `prixTTC` (lignes 4 à 13).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
function doubler(int $nombre): int
{
    return $nombre * 2;
}

$resultat = doubler(4);
echo $resultat;
echo "\n";

echo doubler($resultat);
echo "\n";

echo "Total : " . doubler(1) . " articles";
echo "\n";
```

## 4. Exécuter et observer (Run)

1. Depuis la racine du dépôt :

   ```bash
   php starters/02-fonctions/predire.php
   ```

   En cas de succès, trois lignes s'affichent.
2. Comparez la sortie observée avec votre prédiction. À quel moment le code entre les accolades de `doubler` est-il exécuté : à sa déclaration ou à chaque appel ?
3. Lancez la page de l'exercice et gardez-la ouverte pendant la suite :

   ```bash
   php -S 127.0.0.1:8000 -t starters/02-fonctions/public
   ```

   Ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000) : la page de l'exercice 01 s'affiche, avec `Prix : 3.2`.

## 5. Investiguer (Investigate)

- Dans `predire.php`, combien de fois la fonction `doubler` est-elle **appelée** ? Combien de fois est-elle **déclarée** ?
- Dans `predire.php`, supprimez le mot `return` (gardez `$nombre * 2;`), enregistrez et relancez. Lisez le message : quelle fonction est en cause, et que signifie `none returned` ? Remettez `return`.
- Dans `src/catalogue.php`, que retournerait `prixTTC(10)` ? Vérifiez votre calcul sans l'exécuter, puis expliquez le rôle de `float` devant `$prixHT`.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`src/catalogue.php`, fonction `formaterPrix`) : remplacez `""` par un appel à `number_format` qui donne 2 décimales, une virgule comme séparateur décimal et une espace entre les milliers. À cette étape, `formaterPrix(1234.5)` retourne `"1 234,50"`.
  - `TODO 2` (même fonction) : collez `" €"` (une espace, puis le symbole euro) à la fin du texte avec l'opérateur `.`. `formaterPrix(3.2)` retourne alors `"3,20 €"`.
  - `TODO 3` (`public/index.php`, ligne du prix) : remplacez `<?= $prix ?>` par un appel à `formaterPrix($prix)`. Rechargez la page : `Prix : 3,20 €`.
- **Création autonome :** dans `src/catalogue.php`, écrivez une fonction `libelleProduit(string $nom, float $prix): string` qui retourne le nom, puis ` : `, puis le prix formaté. Par exemple, `libelleProduit("Cahier", 3.2)` retourne `"Cahier : 3,20 €"`. Elle doit **réutiliser** `formaterPrix`.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-02: <ce que vous avez fait>"
  git push origin main
  git tag ex-02
  git push origin ex-02
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - la page affiche `Prix : 3,20 €` (avec votre prix) ;
  - `formaterPrix(0)` donnerait `0,00 €` et `formaterPrix(3.456)` donnerait `3,46 €` ;
  - `libelleProduit` n'effectue aucun calcul de format elle-même : elle appelle `formaterPrix`.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-02`. Résultat attendu : `OK (6 tests, 8 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-02`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Comparez avec l'exemple de la notion en bref : `number_format(1500.456, 1, '.', ',')`. Les quatre arguments sont : le nombre, le nombre de décimales, le séparateur décimal, le séparateur des milliers. Lequel faut-il changer pour obtenir des virgules et des espaces ?

</details>

<details><summary>Indice 2</summary>

Si le test affiche `Observé : "3,20€"`, il manque l'espace : le texte à coller est `" €"`, pas `"€"`.

</details>

<details><summary>Indice 3</summary>

Le message `PHP Fatal error: Uncaught Error: Call to undefined function formaterPrix()` signifie que la page ne connaît pas la fonction : vérifiez que la ligne `require_once` est toujours en haut de `index.php`, et que le nom est écrit pareil dans les deux fichiers.

</details>

<details><summary>Indice 4</summary>

Pour `libelleProduit`, partez de `return $nom . ...;` et complétez avec deux concaténations : le texte `" : "`, puis l'appel `formaterPrix($prix)`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** affichez le prix TTC du produit sous son prix, formaté lui aussi, en combinant `prixTTC` et `formaterPrix` dans un seul `<?= ... ?>`.
- **Questions de transfert :**
  - La boutique décide d'afficher les prix sans décimales (`3 €`). Combien de lignes devez-vous modifier ? Qu'est-ce que cela dit de l'intérêt des fonctions ?
  - Pourquoi `formaterPrix` retourne-t-elle un texte au lieu d'utiliser `echo` elle-même ? Pensez à `libelleProduit`.

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
