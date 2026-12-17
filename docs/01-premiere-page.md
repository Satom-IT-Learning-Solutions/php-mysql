# Exercice 1 - Creer une premiere page dynamique

**Duree indicative :** 5 h

**Prealable :** exercice [0](00-installation.md).

**Objectif :** distinguer HTML et PHP et produire une page dont le contenu depend d'une valeur.

## Etapes guidees

1. Ouvrez `starters/ex-01/index.php`. Il contient une page minimale avec des emplacements `TODO`.
2. Lancez le serveur depuis la racine du depot :
   ```bash
   php -S 127.0.0.1:8000 -t starters
   ```
   Puis ouvrez `http://127.0.0.1:8000/ex-01/`.
3. Completez les valeurs et les affichages demandes dans le fichier, puis rechargez l'adresse.
4. Utilisez `var_dump($visites);` pour observer le type et la valeur. Retirez le debogage de la page finale.
5. Dans le navigateur, faites **Afficher le code source**. Reperez le HTML genere et verifiez que le code PHP n'est pas transmis.
6. Verification locale :
   ```bash
   ./tests/check-ex-01.sh
   ```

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
