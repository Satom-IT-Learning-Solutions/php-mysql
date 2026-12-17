# Exercice 2 - Pratiquer les bases du langage PHP

**Jalon :** `ex-02` | **Duree indicative :** 10 h

## 1. Objectifs et prerequis

**Objectif :** utiliser variables, types, conditions, boucles, tableaux et fonctions dans un petit catalogue en memoire.

**Prerequis :** avoir un serveur PHP actif, savoir afficher une page dynamique et avoir cree un fichier `index.php`.

A la fin de l'exercice, vous savez preparer des donnees PHP, les parcourir et les utiliser dans des fonctions avant de les afficher.

## 2. Prediction

Avant d'executer le code, anticipez sa sortie :

```php
$prix = 12.5;
$quantite = 3;

echo $prix * $quantite;
```

Notez le resultat attendu sur papier. Remplacez ensuite `3` par `0`, puis par `"2"` : quel resultat voyez-vous et pourquoi ?

## 3. Execution et observation

Ouvrez `starters/ex-02/catalogue.php`. Le fichier contient deja les declarations de fonctions, mais chaque fonction comporte un emplacement `TODO`.

1. Lancez d'abord la verification initiale pour confirmer que PHP accepte la syntaxe :
   ```bash
   ./tests/check-ex-02.sh
   ```
2. La valeur normale devrait echouer tant que le calcul n'est pas complete.
3. Testez successivement une quantite positive, une quantite nulle et une quantite negative.
4. Employez `var_dump()` pour examiner les types pendant le diagnostic, puis retirez les appels de debogage une fois la verification terminee.

## 4. Investigation

Tracez les variables avec `var_dump()` et comparez leur contenu avant chaque calcul. Identifiez si une valeur est une chaine, un entier, un nombre decimal ou un booleen.

Modifiez temporairement une valeur pour trouver la cause d'un resultat inattendu : prix nul, quantite negative, liste vide ou type recu comme texte.

## 5. Modification guidee

1. Completez `calculerValeurStock($prix, $quantite)` pour retourner leur produit.
2. Completez `compterProduitsEnRupture($produits)` avec une boucle sur le tableau.
3. Completez `nomsProduitsEnRupture($produits)` en conservant l'ordre des produits trouves.
4. Utilisez les fonctions avec un tableau de plusieurs produits.
5. Preparez les donnees avant le HTML ; affichez-les ensuite dans la page.
6. Calculez le total de la valeur du stock et verifiez-le a la main.

Pensez a faire un commit local a la fin de cette etape :
```bash
git add starters/ex-02/catalogue.php
git commit -m "ex-02: modification et creation"
```

## 6. Creation autonome

Ajoutez un produit epuise et un produit dont la quantite est strictement positive. Creez ensuite une fonction qui classe les noms des produits en rupture dans un tableau.

Votre implementation peut etre differente de l'exemple, a condition d'utiliser au moins une condition, une boucle, un tableau associatif et une fonction qui retourne un resultat.

## 7. Point de controle

Le point de controle est valide lorsque :

- les valeurs numeriques sont calculees, pas concatenees comme du texte ;
- les deux branches de la condition ont ete testees ;
- tous les produits sont affiches sans dupliquer le code HTML ;
- les fonctions recoivent des parametres et retournent des resultats ;
- le total correspond au calcul manuel.

**Verification automatique :**
```bash
./tests/check-ex-02.sh
```
Tous les messages doivent indiquer `[TEST] Reussi`. Un message `[TEST] Echec` indique l'attendu, l'observe et la prochaine piste a verifier.

**Indice 1 :** affichez les valeurs avant et apres chaque calcul.

**Indice 2 :** verifiez que chaque element du tableau contient les memes clefs `nom`, `prix` et `quantite`.

**Indice 3 :** si le total est faux, calculez d'abord la valeur d'un seul produit puis comparez-la avec une ligne affichee.

## 8. Defi et bilan

**Defi facultatif :** classez les produits par prix croissant sans modifier le tableau d'origine, puis expliquez quelle fonction PHP pourrait effectuer cette operation.

Repondez aux questions suivantes :

1. Pourquoi une fonction qui retourne une valeur est-elle plus facile a reutiliser qu'une fonction qui affiche directement ?
2. Quelle difference entre un tableau indexe et un tableau associatif ?
3. Que se passe-t-il si le prix est saisi comme texte ?
4. Dans quel cas une boucle `foreach` est-elle plus claire qu'une boucle `for` ?
5. Comment tester les valeurs limites : prix nul, quantite nulle, liste vide ?

**Billet de sortie :** notez ce que vous avez acquis, le blocage rencontre, la prochaine action que vous essayerez et l'aide utilisée (aucune, IA, pair ou documentation).

**Verification pratique :** fermez puis relancez une nouvelle fois les exemples sans corriger le code deja termine ; creez un mini-catalogue de deux produits et modifiez sa valeur totale. Indiquez votre niveau de confiance de 1 a 4 pour variables, conditions, boucles, tableaux et fonctions.

**Ressources :** [variables](https://www.w3schools.com/php/php_variables.asp), [conditions](https://www.w3schools.com/php/php_if_else.asp), [boucles](https://www.w3schools.com/php/php_looping.asp), [fonctions](https://www.w3schools.com/php/php_functions.asp), [tableaux](https://www.w3schools.com/php/php_arrays.asp).
