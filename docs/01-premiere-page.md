# Exercice 1 - Creer une premiere page dynamique

**Duree indicative :** 5 h

**Prealable :** exercice [0](00-installation.md).

**Objectif :** distinguer HTML et PHP et produire une page dont le contenu depend d'une valeur.

## Etapes guidees

1. Dans le dossier de projet sous `htdocs`, creez `index.php` avec une structure HTML : `doctype`, `html`, `head`, `title` et `body`.
2. Dans le corps, ajoutez un titre `<h1>Mon catalogue</h1>` et un paragraphe expliquant le but de la page.
3. Dans une zone PHP `<?php ... ?>`, declarez `$nomCours = "PHP & MySQL";`.
4. Affichez cette variable dans un paragraphe. Vous pouvez utiliser `echo` ou sortir du mode PHP puis le reprendre.
5. Ajoutez `$dateDuJour = date("d/m/Y");` et affichez la date.
6. Creez `$visites = 3;`, puis affichez une phrase indiquant le nombre d'elements de demonstration. Faites varier la valeur et rechargez la page.
7. Utilisez `var_dump($visites);` pour observer le type et la valeur. Retirez le debogage de la page finale.
8. Dans le navigateur, faites **Afficher le code source**. Reperez le HTML genere et verifiez que le code PHP n'est pas transmis.

## A retenir

- Une variable PHP commence par `$`.
- Les instructions se terminent par `;`.
- PHP s'execute cote serveur ; le navigateur recoit le resultat, pas le script.
- Le navigateur affiche HTML ; utilisez une structure HTML valide autour du contenu genere.

## A ameliorer

Ajoutez un message different selon que `$visites` vaut zero ou non. Reflechissez aux valeurs possibles avant d'ecrire la condition.

## Criteres de reussite

- La page charge via `localhost` sans erreur.
- Le titre, le nom du cours et la date sont visibles.
- Le contenu change quand une valeur PHP change.
- La source HTML affiche le resultat, sans le code PHP.

## Questions de reflexion

1. Que signifie « dynamique » dans cet exercice ?
2. Quelle est la difference entre le texte `"3"` et le nombre `3` ?
3. Pourquoi un fichier `.php` peut-il contenir du HTML ?
4. A quel moment la fonction `date()` est-elle executee ?

## Verification pratique et auto-reflexion

- [ ] Je peux expliquer pourquoi une variable PHP affiche une valeur differente apres modification.
- [ ] Je peux distinguer un affichage navigateur d'une erreur serveur.

**Billet de sortie :** relevez l'acquis, le blocage rencontre, la prochaine action, l'aide utilisée (aucune, IA, pair ou documentation) et votre niveau de confiance de 1 a 4.

**Ressource :** [W3Schools - PHP Introduction](https://www.w3schools.com/php/php_intro.asp) et [PHP Syntax](https://www.w3schools.com/php/php_syntax.asp).
