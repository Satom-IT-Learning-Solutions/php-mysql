# Exercice 6 - Comprendre les sessions utilisateur

**Duree indicative :** 6 h

**Objectif :** conserver une information entre plusieurs requetes et comprendre les limites d'une session.

## Etapes guidees

1. Creez une page `session.php`. Appelez `session_start()` avant tout HTML ou espace affiche.
2. Si `$_SESSION["compteur"]` n'existe pas, initialisez-le a zero ; sinon, augmentez-le de un.
3. Affichez le compteur puis rechargez la page plusieurs fois. Comparez avec une simple variable PHP reinitialisee a chaque requete.
4. Ajoutez un lien ou formulaire POST « Reinitialiser » qui remet le compteur a zero. Pour toute action de modification, preferez POST.
5. Dans une seconde page, demarrez la session et affichez la meme valeur. Expliquez pourquoi elle est disponible dans les deux pages.
6. Ajoutez un formulaire de demonstration de connexion avec un utilisateur de test et un mot de passe hache cree avec `password_hash()`. Verifiez le mot de passe avec `password_verify()`.
7. En cas de connexion reussie, regenerez l'identifiant de session avec `session_regenerate_id(true)` puis stockez uniquement l'identifiant utilisateur ou un indicateur de connexion dans `$_SESSION`.
8. Ajoutez une deconnexion qui vide les donnees de session et detruit la session. Testez qu'une page protegee n'est plus accessible ensuite.
9. Affichez les messages et noms en les echappant. Ne stockez jamais un mot de passe en clair dans la session ou la base.
10. Discutez en classe des protections complementaires requises sur une application reelle : HTTPS, cookies de session securises, jeton CSRF, expiration et controle d'acces.

## Important

Cet exercice est pedagogique ; il ne constitue pas un systeme d'authentification pret pour la production. Une session identifie un navigateur, mais chaque page doit quand meme verifier que l'utilisateur a le droit d'effectuer l'action demandee.

## Rappel des notions precedentes

Reutilisez les protections des exercices precedents : chaque champ est valide cote serveur, chaque sortie HTML est echappee et chaque requete contenant une valeur utilisateur reste preparee. Une session ajoute un etat entre les requetes ; elle ne remplace ni la validation, ni l'autorisation, ni le controle HTTP.

## Criteres de reussite

- La valeur de session est conservee entre les pages et les rechargements.
- L'identifiant de session est regenere apres la connexion.
- Le mot de passe est compare avec `password_verify()`, jamais stocke en clair.
- La deconnexion invalide l'etat de connexion.

## Questions de reflexion

1. HTTP conserve-t-il automatiquement l'etat entre deux requetes ?
2. Quelle difference entre une variable PHP, une session et un cookie ?
3. Pourquoi regenerer l'identifiant de session apres une connexion ?
4. Pourquoi `password_hash()` est-il prefere a un chiffrement reversible ou a un texte clair ?
5. Que devrait verifier une page qui supprime un produit ?

## Verification pratique et auto-reflexion

- [ ] Une page protegee refuse un visiteur non connecte.
- [ ] La session conserve un compteur ou un utilisateur identifie entre deux pages.
- [ ] La deconnexion empeche l'acces direct puis retour arriere.
- [ ] Vous pouvez expliquer le cycle : variable -> session -> verification d'autorisation.

**Billet de sortie :** indiquez acquis, blocage, prochaine action, aide utilisée (aucune, IA, pair ou documentation) et niveau de confiance de 1 a 4.

**Ressources :** [sessions PHP](https://www.php.net/manual/fr/book.session.php), [password_hash](https://www.php.net/manual/fr/function.password-hash.php).
