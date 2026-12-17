# Exercice 2 - Pratiquer les bases du langage PHP

**Duree indicative :** 10 h

**Objectif :** utiliser variables, types, conditions, boucles, tableaux et fonctions dans un petit catalogue en memoire.

## Etapes guidees

1. Dans `index.php`, creez quelques variables : un nom de produit (chaine), un prix (nombre decimal), une quantite (entier) et une disponibilite (booleen).
2. Affichez chaque valeur avec une etiquette claire. Employez `var_dump()` pour examiner les types, puis retirez-le.
3. Calculez la valeur du stock (`prix * quantite`). Affichez le resultat avec deux chiffres apres la virgule, par exemple avec `number_format()`.
4. Ajoutez une condition : si la quantite est nulle, afficher « Rupture de stock » ; sinon, afficher la quantite. Testez les deux cas.
5. Creez un tableau associatif pour representer un produit avec les cles `nom`, `prix` et `quantite`. Affichez ses valeurs.
6. Creez un tableau de plusieurs produits. Utilisez `foreach` pour generer une ligne HTML par produit.
7. Ecrivez une fonction `calculerValeurStock` qui recoit le prix et la quantite et retourne leur produit. Appelez-la pour chaque produit.
8. Ecrivez une fonction qui recoit un tableau de produits et retourne le nombre d'articles en rupture.
9. Ajoutez une boucle ou un calcul qui affiche le total de la valeur du stock. Verifiez le resultat a la main avec deux ou trois produits.
10. Separez le traitement et l'affichage autant que possible : preparez les donnees avant le HTML, puis parcourez-les dans la page.

## Questions de reflexion

1. Pourquoi une fonction qui retourne une valeur est-elle plus facile a reutiliser qu'une fonction qui affiche directement ?
2. Quelle difference entre un tableau indexe et un tableau associatif ?
3. Que se passe-t-il si le prix est saisi comme texte ?
4. Dans quel cas une boucle `foreach` est-elle plus claire qu'une boucle `for` ?
5. Comment tester les valeurs limites : prix nul, quantite nulle, liste vide ?

## Criteres de reussite

- Les valeurs numeriques sont calculees, pas concatenees comme du texte.
- Les deux branches de la condition ont ete testees.
- Tous les produits sont affiches sans dupliquer le code HTML.
- Les fonctions recoivent des parametres et retournent des resultats.
- Le total correspond au calcul manuel.

**Ressources :** [variables](https://www.w3schools.com/php/php_variables.asp), [conditions](https://www.w3schools.com/php/php_if_else.asp), [boucles](https://www.w3schools.com/php/php_looping.asp), [fonctions](https://www.w3schools.com/php/php_functions.asp), [tableaux](https://www.w3schools.com/php/php_arrays.asp).
