# Exercice 15 - Réserver la gestion aux utilisateurs connectés

**Jalon :** `ex-15` | **Durée indicative :** 4 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Stocker des mots de passe sous forme de hachage et les vérifier avec `password_hash` et `password_verify`.
- Connecter un utilisateur avec une session, et refuser l'accès aux pages de gestion à un visiteur non connecté.
- **Prérequis :** exercices 12 (requêtes préparées) et 14 (sessions) terminés ; correction de l'exercice 14 dans `starters/15-connexion-utilisateur/`.
- **Rappel express (sans note) :** pourquoi `session_start()` doit-elle être la première instruction d'une page ? Pourquoi l'identifiant saisi doit-il passer par un marqueur `:identifiant` ?

## 2. La notion en bref

Aujourd'hui, n'importe quel visiteur peut ajouter, modifier ou supprimer des produits. On ajoute donc des comptes : une table `utilisateurs`, une page de connexion, et une vérification en haut de chaque page de gestion. Un mot de passe n'est **jamais** stocké tel quel : la base contient son **hachage**, une empreinte à sens unique. Si la base fuit, les mots de passe restent inconnus.

```php
$hachage = password_hash("motDePasseChoisi", PASSWORD_DEFAULT);   // à l'inscription : on stocke $hachage
password_verify("motDePasseSaisi", $hachage);                      // à la connexion : true ou false

if (isset($_SESSION['utilisateur']) === false) {
    header('Location: connexion.php');   // demande au navigateur d'aller ailleurs
    exit;                                // arrête la page ici : rien d'autre n'est envoyé
}
```

- **Vocabulaire :**
  - **Hachage :** transformation à sens unique d'un mot de passe. `password_hash` ajoute un « sel » aléatoire : deux hachages du même mot de passe sont différents, mais `password_verify` sait les vérifier.
  - **Redirection :** réponse `header('Location: ...')` qui envoie le navigateur vers une autre page. Elle est **toujours** suivie de `exit`, sinon la suite de la page s'exécute quand même.
  - `session_regenerate_id(true)` donne un nouvel identifiant de session au moment de la connexion : un identifiant volé ou imposé avant la connexion devient inutilisable.
  - **UNIQUE** (SQL) : contrainte qui interdit deux lignes avec la même valeur dans une colonne, ici deux comptes avec le même identifiant.
- **Pour aller plus loin :** [password_hash](https://www.php.net/manual/fr/function.password-hash.php), [password_verify](https://www.php.net/manual/fr/function.password-verify.php) et [la fiche OWASP sur l'authentification](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html).
- **Exemples commentés :** la fonction `estConnecte` dans `src/utilisateurs.php`, la protection en haut de `public/ajouter.php` et la page `public/connexion.php` (complète).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$hachage1 = password_hash("secret", PASSWORD_DEFAULT);
$hachage2 = password_hash("secret", PASSWORD_DEFAULT);

if ($hachage1 === $hachage2) {
    echo "identiques";
} else {
    echo "différents";
}
echo "\n";

if (password_verify("secret", $hachage1)) {
    echo "secret : accepté";
} else {
    echo "secret : refusé";
}
echo "\n";

if (password_verify("Secret", $hachage2)) {
    echo "Secret : accepté";
} else {
    echo "Secret : refusé";
}
echo "\n";
```

## 4. Exécuter et observer (Run)

1. `php starters/15-connexion-utilisateur/predire.php`
2. Comparez avec votre prédiction. Ajoutez temporairement `echo $hachage1;` : à quoi ressemble un hachage ? Retrouvez-vous le mot `secret` dedans ?
3. Lancez la page (`php -S 127.0.0.1:8000 -t starters/15-connexion-utilisateur/public`) et ouvrez [http://127.0.0.1:8000/ajouter.php](http://127.0.0.1:8000/ajouter.php) : où arrivez-vous, et pourquoi ?

## 5. Investiguer (Investigate)

- Ouvrez `public/connexion.php`. Pourquoi affiche-t-on le même message pour un identifiant inconnu et pour un mauvais mot de passe ?
- Ouvrez directement [http://127.0.0.1:8000/modifier.php?id=1](http://127.0.0.1:8000/modifier.php?id=1) sans être connecté. Que se passe-t-il ? Qu'est-ce qui distingue `modifier.php` de `ajouter.php` ?
- Dans la protection de `ajouter.php`, imaginez qu'on supprime `exit;`. Le navigateur serait redirigé… mais que contiendrait quand même la réponse envoyée ? Et si la page était `supprimer.php` ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`sql/schema.sql`) : créez la table `utilisateurs` (id, identifiant unique de 50 caractères au plus, mot_de_passe de 255 caractères au plus). Rechargez ensuite le catalogue **et** le compte de démonstration :

    ```bash
    php outils/sql.php starters/15-connexion-utilisateur/sql/schema.sql
    php outils/sql.php starters/15-connexion-utilisateur/sql/donnees.sql
    php outils/sql.php starters/15-connexion-utilisateur/sql/utilisateurs.sql
    ```

  - `TODO 2` (`src/utilisateurs.php`) : `verifierConnexion` cherche l'utilisateur avec une requête préparée, vérifie le mot de passe avec `password_verify` et retourne son `id` (entier), ou `null` dans tous les autres cas.
  - `TODO 3` : `connecter` régénère l'identifiant de session, puis range l'`id` dans `$_SESSION['utilisateur']`. Testez : connectez-vous avec `admin` / `catalogue`, puis ouvrez `ajouter.php`.
  - `TODO 4` : protégez `modifier.php` et `supprimer.php` comme `ajouter.php`.
- **Création autonome :** écrivez `deconnecter(): void`, qui oublie l'utilisateur connecté (sans vider le panier), puis une page `public/deconnexion.php` qui l'appelle et redirige vers `index.php`. Le lien « Se déconnecter » de l'accueil y mène déjà.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-15: <ce que vous avez fait>"
  git push origin main
  git tag ex-15
  git push origin ex-15
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - `admin` / `catalogue` permet de se connecter ; un mauvais mot de passe affiche « Identifiant ou mot de passe incorrect. » ;
  - non connecté, `ajouter.php`, `modifier.php?id=1` et `supprimer.php` renvoient vers `connexion.php`, et aucune suppression n'a lieu ;
  - connecté, les trois pages fonctionnent comme à l'exercice 13 ;
  - après « Se déconnecter », les pages de gestion sont de nouveau refusées, mais le panier est conservé ;
  - dans la table `utilisateurs`, la colonne `mot_de_passe` ne contient que des hachages (`$2y$...`).
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-15`. Résultat attendu : `OK (8 tests, 16 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-15`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

`verifierConnexion` combine trois choses déjà vues : une requête préparée qui lit une ligne (`fetch()`, comme `trouverProduit`), un premier test `=== false` (utilisateur inconnu), puis un second test sur `password_verify(...)`.

</details>

<details><summary>Indice 2</summary>

`password_verify` prend **d'abord** le mot de passe saisi, **ensuite** le hachage lu en base : `password_verify($motDePasse, $utilisateur['mot_de_passe'])`. Inversés, ils ne correspondent jamais.

</details>

<details><summary>Indice 3</summary>

Si la connexion échoue toujours avec le bon mot de passe, vérifiez que `utilisateurs.sql` a bien été chargé **après** `schema.sql` : recharger `schema.sql` supprime la table et donc le compte `admin`. Le message `Duplicate entry 'admin' for key` signifie au contraire que le compte existe déjà.

</details>

<details><summary>Indice 4</summary>

Si une page protégée affiche `Warning: Cannot modify header information - headers already sent`, quelque chose a été affiché avant `header(...)` : la protection doit être tout en haut de la page, juste après `<?php`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** sur la page d'accueil, n'affichez les liens « Modifier » et les boutons « Supprimer » qu'aux utilisateurs connectés. La protection des pages reste-t-elle nécessaire ? Pourquoi ?
- **Questions de transfert :**
  - Pourquoi `password_hash` donne-t-il un résultat différent à chaque appel, et pourquoi n'est-ce pas un problème pour `password_verify` ?
  - Masquer un bouton suffit-il à protéger une action ? Que ferait un visiteur qui connaît l'adresse `supprimer.php` ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
