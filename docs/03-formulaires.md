# Exercice 3 - Recevoir et valider un formulaire

**Duree indicative :** 8 h

**Objectif :** recevoir des donnees HTTP, les valider et les afficher sans interpreter le texte comme du HTML.

## Etapes guidees

1. Ouvrez `starters/ex-03/recherche.php`. Lancez PHP depuis la racine avec `php -S 127.0.0.1:8000 -t starters`, puis ouvrez `http://127.0.0.1:8000/ex-03/recherche.php`.
2. Faites pointer le formulaire vers `recherche.php`. Soumettez une recherche et observez l'URL : quelle information y apparait ?
3. Dans PHP, verifiez avec `isset($_GET["q"])` que le champ a ete transmis. Utilisez `trim()` pour retirer les espaces au debut et a la fin.
4. Si le mot-cle est vide, affichez un message demandant une saisie. Sinon, affichez le mot-cle recherche.
5. Echappez toute valeur injectee dans le HTML avec `htmlspecialchars($valeur, ENT_QUOTES, "UTF-8")`. Essayez comme mot-cle `<b>test</b>` et verifiez qu'il est affiche en texte.
6. Ajoutez un second formulaire de demonstration en `POST`, par exemple pour proposer un nouveau nom de produit. Lisez la donnee depuis `$_POST`, pas depuis `$_GET`.
7. Validez le contenu cote serveur : champ non vide et longueur raisonnable. Ne vous fiez pas uniquement a l'attribut HTML `required`.
8. Pour un formulaire avec une adresse courriel, validez-la cote serveur avec `filter_var($email, FILTER_VALIDATE_EMAIL)`.
9. Affichez les erreurs pres du formulaire et conservez les valeurs saisies apres une erreur, en les echappant elles aussi.
10. Dans les outils de developpement du navigateur, comparez une requete GET et une requete POST. N'envoyez aucune information sensible dans ce formulaire d'exercice.

## GET ou POST ?

GET convient notamment a une recherche que l'on peut partager dans une URL. POST convient generalement a l'envoi d'un formulaire qui cree ou modifie une donnee. POST ne chiffre pas les donnees : HTTPS est necessaire pour proteger le transport sur un vrai site.

## Rappel des notions precedentes

Reprenez les acquis de l'exercice 2 : une valeur de formulaire est une donnee PHP non fiable. Avant chaque traitement, identifiez son type, son absence possible et la condition qui valide son contenu. Une boucle ou une fonction doit etre reutilisee sans copier la logique du formulaire.

## Criteres de reussite

- Les champs manquants et vides sont geres sans avertissement PHP.
- Une entree inattendue est validee cote serveur.
- Le texte saisi ne peut pas ajouter de balise HTML a la page.
- Les erreurs sont compréhensibles et la page reste utilisable.

## Questions de reflexion

1. Pourquoi faut-il valider les donnees cote serveur meme si le navigateur valide deja certains champs ?
2. Quelle difference entre validation et echappement ?
3. Pourquoi GET est pratique pour une recherche, mais inapproprie pour un mot de passe ?
4. Un formulaire POST est-il automatiquement securise ? Pourquoi ?

## Verification pratique et auto-reflexion

- [ ] Un champ absent, vide et contenant `<b>test</b>` produit les comportements attendus.
- [ ] Vous pouvez expliquer ou modifier une validation sans consulter une correction complete.

**Billet de sortie :** indiquez acquis, blocage, prochaine action, aide utilisée (aucune, IA, pair ou documentation) et niveau de confiance de 1 a 4.

**Ressources :** [W3Schools - PHP Forms](https://www.w3schools.com/php/php_forms.asp), [GET/POST](https://www.w3schools.com/php/php_superglobals_get.asp), [htmlspecialchars](https://www.php.net/manual/fr/function.htmlspecialchars.php).
