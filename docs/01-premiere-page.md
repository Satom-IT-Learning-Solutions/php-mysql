# Exercice 01 - Afficher un produit dans une première page PHP

**Jalon :** `ex-01` | **Durée indicative :** 2 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Insérer du PHP dans une page HTML et afficher une valeur avec `echo` ou `<?= ... ?>`.
- Ranger une valeur dans une variable, puis la réutiliser.
- **Prérequis :** le [guide d'installation](00-installation.md) est terminé ; `php vendor/bin/phpunit --testsuite ex-01` affiche des tests en échec avec `TODO non complété`.
- **Rappel express (HTML, sans note) :** quelle balise affiche un titre de second niveau ? Que se passe-t-il si on oublie de fermer un `<p>` ?

## 2. La notion en bref

Une page HTML écrite à la main est **statique** : elle affiche toujours le même texte. PHP la rend **dynamique** : le serveur exécute le code PHP placé dans la page, et le navigateur ne reçoit que le résultat, du HTML ordinaire. Dans le catalogue, le nom et le prix d'un produit seront bientôt lus dans une base de données ; pour commencer, on les range dans des **variables**.

```php
<?php
$ville = "Lyon";        // un texte, entre guillemets
$temperature = 21.5;    // un nombre décimal, sans guillemets
echo "Il fait ";
echo $temperature;
?>
<p>Ville : <?= $ville ?></p>
```

- **Vocabulaire :**
  - **Balise PHP :** `<?php` ouvre une zone de code PHP, `?>` la ferme. `<?= $ville ?>` est une forme courte qui affiche une valeur dans le HTML.
  - **Variable :** nom qui commence par `$` et sous lequel PHP range une valeur ; le signe `=` lui donne (ou lui redonne) une valeur. Les majuscules comptent : `$prix` et `$Prix` sont deux variables différentes.
  - **Type :** nature d'une valeur. Un texte (`string`) s'écrit entre guillemets, un nombre entier (`int`) comme `12`, un nombre décimal (`float`) avec un point : `3.2`.
  - **Instruction :** une action PHP, comme `echo $prix;`. Chaque instruction se termine par un point-virgule.
  - `echo` affiche une valeur ; `"\n"` est un retour à la ligne dans le terminal.
- **Pour aller plus loin :** [les variables dans le manuel PHP](https://www.php.net/manual/fr/language.variables.basics.php).
- **Exemple commenté :** `starters/01-premiere-page/public/index.php`, lignes 2 à 5 (la variable `$nomBoutique`) et la ligne du `<h1>` (son affichage).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$nomProduit = "Stylo";
$prix = 1.5;

echo "Produit : ";
echo $nomProduit;
echo "\n";

echo $prix;
echo "\n";

$prix = 2.5;
echo $prix;
echo "\n";
```

Ce code se trouve dans `starters/01-premiere-page/predire.php`.

## 4. Exécuter et observer (Run)

1. Depuis la racine du dépôt, tapez :

   ```bash
   php starters/01-premiere-page/predire.php
   ```

   En cas de succès, la commande affiche trois lignes de texte, puis rend la main.
2. Comparez la sortie observée avec votre prédiction. Pourquoi la dernière ligne n'affiche-t-elle pas la même valeur que la deuxième ?
3. Lancez maintenant la page web du catalogue avec le serveur intégré de PHP :

   ```bash
   php -S 127.0.0.1:8000 -t starters/01-premiere-page/public
   ```

   Le terminal affiche `PHP 8.x.x Development Server (http://127.0.0.1:8000) started` et reste occupé : c'est normal, le serveur attend les visites. Ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000) dans le navigateur : vous voyez le titre « La papeterie du campus ». Pour arrêter le serveur, cliquez dans le terminal et appuyez sur `Ctrl` + `C`.

## 5. Investiguer (Investigate)

- Dans le navigateur, affichez le code source de la page (`Ctrl` + `U`). Dans la ligne du `<h1>`, voyez-vous `$nomBoutique` ou sa valeur ? Où a été exécuté le PHP ?
- Dans `predire.php`, supprimez le `;` à la fin de la ligne `$prix = 1.5;`, enregistrez et relancez la commande de la section 4. Quel numéro de ligne le message annonce-t-il ? Pourquoi n'est-ce pas exactement la ligne où manque le `;` ? Remettez le `;`.
- Toujours dans `predire.php`, remplacez `echo $nomProduit;` par `echo $nomproduit;` (p minuscule). Quel mot du message `Warning` vous met sur la piste ? Remettez la bonne casse.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :** ouvrez `starters/01-premiere-page/public/index.php` et traitez les `TODO` dans l'ordre. Après chaque `TODO`, enregistrez et rechargez la page dans le navigateur (le serveur doit tourner).
  - `TODO 1` (haut du fichier) : écrivez un nom de produit entre les guillemets de `$nomProduit`. Résultat : rien ne change encore à l'écran, la valeur est seulement rangée.
  - `TODO 2` : remplacez `0` par un prix décimal **sans guillemets**, par exemple `3.2`.
  - `TODO 3` (dans le `<body>`) : entre `<h2>` et `</h2>`, affichez `$nomProduit` en recopiant la forme de la ligne du `<h1>`. Résultat : le nom du produit apparaît sous le titre.
  - `TODO 4` : juste après `Prix : `, affichez `$prix` de la même façon. Résultat : `Prix : 3.2`.
- **Création autonome :** ajoutez une variable `$quantite` qui contient le nombre d'exemplaires en stock (un nombre entier, sans guillemets), puis un paragraphe qui affiche exactement `Quantité en stock : ` suivi de sa valeur, par exemple `Quantité en stock : 12`.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-01: <ce que vous avez fait>"
  git push origin main
  git tag ex-01
  git push origin ex-01
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - la page s'affiche sans message `Warning` ni `Parse error` ;
  - le nom du produit apparaît dans le `<h2>`, le prix après `Prix : `, la quantité après `Quantité en stock : ` ;
  - le code source vu par le navigateur (`Ctrl` + `U`) ne contient aucune trace de `$` ni de `<?`.
- **Vérification automatique :** depuis la racine du dépôt, `php vendor/bin/phpunit --testsuite ex-01`. Résultat attendu : `OK (5 tests, 6 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-01`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Chaque `TODO` modifie une seule ligne : celle qui se trouve juste en dessous du commentaire. Faites-les un par un et rechargez la page entre deux.

</details>

<details><summary>Indice 2</summary>

Si le test dit `$prix contient un nombre positif` et `Observé : "3.2"`, vous avez écrit le prix entre guillemets : c'est alors un texte. Retirez les guillemets. Et si PHP répond `syntax error, unexpected token ","`, vous avez écrit `3,2` : en PHP, la partie décimale se sépare avec un **point** (`3.2`).

</details>

<details><summary>Indice 3</summary>

Le message `PHP Parse error: syntax error, unexpected variable "$prix" ... on line 13` signifie que PHP a rencontré `$prix` alors qu'il attendait la fin de l'instruction précédente : il manque presque toujours un `;` **à la fin de l'instruction d'avant** (ici, après `$nomProduit = "Cahier"`). Remontez à partir de la ligne annoncée.

Le message `Warning: Undefined variable $nomproduit` indique une variable inconnue : comparez lettre par lettre (et majuscule par majuscule) avec le nom écrit en haut du fichier.

</details>

<details><summary>Indice 4</summary>

Pour la création autonome, le test cherche exactement le texte `Quantité en stock : ` (avec l'accent et les deux espaces autour des deux-points), suivi de la valeur de `$quantite`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** affichez aussi `$nomBoutique` dans l'onglet du navigateur, entre `<title>` et `</title>`.
- **Questions de transfert :**
  - Si vous écrivez `$prix = "3.2";`, l'affichage change-t-il ? Pourquoi le test, lui, refuse-t-il cette valeur ?
  - Un camarade ouvre `index.php` par double-clic, sans `php -S` : il voit le code PHP au lieu de la page. Expliquez-lui pourquoi.

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
