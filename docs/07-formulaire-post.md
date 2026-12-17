# Exercice 07 - Valider un formulaire POST côté serveur

**Jalon :** `ex-07` | **Durée indicative :** 3 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Recevoir les champs d'un formulaire envoyé en POST.
- Valider chaque champ côté serveur et renvoyer des messages d'erreur précis, champ par champ.
- **Prérequis :** exercice 06 terminé (correction dans `starters/07-formulaire-post/`).
- **Rappel express (sans note) :** que vaut `trim($_GET['q'] ?? '')` si l'adresse ne contient pas `?q=` ? Pourquoi les données de `$_GET` ne sont-elles pas fiables ?

## 2. La notion en bref

Le catalogue a maintenant une page `ajouter.php` pour proposer un nouveau produit. Ce formulaire **crée** une donnée : il utilise la méthode POST, qui envoie les champs dans le corps de la requête, hors de l'adresse. PHP les range dans `$_POST`. Mais l'attribut HTML `required` ou un champ `type="number"` se contournent en deux clics (outils de développement du navigateur) : seule une **validation côté serveur**, en PHP, protège vraiment l'application.

```php
function validerInscription(array $donnees): array
{
    $erreurs = [];
    $age = trim($donnees['age'] ?? '');
    if (ctype_digit($age) === false) {
        $erreurs['age'] = "L'âge doit être un nombre entier.";
    } elseif ($age < 16) {
        $erreurs['age'] = "Il faut avoir au moins 16 ans.";
    }

    return $erreurs;   // [] si tout est valide
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // le formulaire vient d'être envoyé
    $erreurs = validerInscription($_POST);
}
```

- **Vocabulaire :**
  - **POST :** méthode d'envoi qui place les données dans le corps de la requête ; à utiliser pour tout formulaire qui crée, modifie ou supprime quelque chose.
  - **Validation :** vérification qu'une donnée reçue respecte les règles attendues **avant** de l'utiliser. Elle ne remplace pas l'échappement à l'affichage : ce sont deux protections différentes.
  - `$_SERVER['REQUEST_METHOD']` vaut `'GET'` quand on ouvre la page, `'POST'` quand on envoie le formulaire.
  - `is_numeric($texte)` est vrai si le texte est un nombre écrit avec un point (`"12.5"`), `ctype_digit($texte)` si le texte ne contient que des chiffres (`"12"`), `mb_strlen($texte)` compte les caractères, accents compris.
  - `isset($erreurs['prix'])` est vrai si la clé `'prix'` existe dans le tableau.
  - Pour tester qu'une fonction répond « non », on écrit `ctype_digit($age) === false`.
- **Pour aller plus loin :** [la variable $_POST](https://www.php.net/manual/fr/reserved.variables.post.php) et [is_numeric](https://www.php.net/manual/fr/function.is-numeric.php).
- **Exemple commenté :** `starters/07-formulaire-post/src/catalogue.php`, règle du nom dans `validerProduit` (en bas du fichier), et l'affichage de l'erreur du nom dans `public/ajouter.php`.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$erreurs = [];

$nom = trim("   ");
if ($nom === '') {
    $erreurs['nom'] = "Le nom est obligatoire.";
}
echo count($erreurs);
echo "\n";

if (is_numeric("12.5")) {
    echo "12.5 est un nombre";
} else {
    echo "12.5 n'est pas un nombre";
}
echo "\n";

if (is_numeric("12,5")) {
    echo "12,5 est un nombre";
} else {
    echo "12,5 n'est pas un nombre";
}
echo "\n";
```

`count($tableau)` donne le nombre d'éléments d'un tableau.

## 4. Exécuter et observer (Run)

1. `php starters/07-formulaire-post/predire.php`
2. Comparez avec votre prédiction. Pourquoi `"12,5"` n'est-il pas reconnu comme un nombre par PHP ?
3. Lancez le serveur (`php -S 127.0.0.1:8000 -t starters/07-formulaire-post/public`) et ouvrez [http://127.0.0.1:8000/ajouter.php](http://127.0.0.1:8000/ajouter.php). Envoyez le formulaire vide, puis avec un nom : que se passe-t-il pour l'instant ?

## 5. Investiguer (Investigate)

- Envoyez le formulaire, puis observez la barre d'adresse. Contrairement à la recherche de l'exercice 06, les champs y apparaissent-ils ?
- Dans `ajouter.php`, repérez les deux moments de la page : la partie PHP en haut (traitement), puis le HTML (affichage). Dans quel ordre s'exécutent-ils quand on envoie le formulaire ?
- Dans la règle du nom, pourquoi tester `$nom === ''` **après** `trim` ? Quel envoi passerait sinon la validation ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`ajouter.php`) : quand la page est appelée en POST, remplissez `$donnees` avec les trois champs reçus, sans espaces autour ; validez-les avec `validerProduit` ; rangez le résultat dans `$erreurs`, et passez `$succes` à `true` s'il n'y a aucune erreur.
  - `TODO 2` (`validerProduit`) : le prix est obligatoire et doit être un nombre strictement positif ; sinon, rangez un message dans `$erreurs['prix']`.
  - `TODO 3` (`validerProduit`) : la quantité est obligatoire et ne contient que des chiffres (un entier positif ou nul) ; sinon, rangez un message dans `$erreurs['quantite']`.
  - `TODO 4` (`ajouter.php`) : affichez l'erreur du prix et celle de la quantité à côté de leur champ, comme celle du nom.
- **Création autonome :** ajoutez à `validerProduit` une règle pour un champ facultatif `description` : absent ou vide, il est accepté ; au-delà de 500 caractères, il produit une erreur sous la clé `'description'`. Si vous le souhaitez, ajoutez le champ au formulaire.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-07: <ce que vous avez fait>"
  git push origin main
  git tag ex-07
  git push origin ex-07
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - un envoi valide (`Gomme`, `0.80`, `4`) affiche `Produit valide : Gomme` ;
  - un envoi avec `gratuit` comme prix et `-2` comme quantité affiche deux messages, chacun près de son champ, et garde les valeurs saisies dans les champs ;
  - un prix saisi `<b>9</b>` réapparaît dans le champ tel quel, sans gras (les valeurs sont échappées) ;
  - la première visite de la page (en GET) n'affiche aucune erreur.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-07`. Résultat attendu : `OK (6 tests, 20 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-07`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Le `TODO 1` suit le schéma de la fin de la notion en bref : un `if` sur `$_SERVER['REQUEST_METHOD']`, puis, à l'intérieur, trois lignes de la forme `$donnees['nom'] = trim($_POST['nom'] ?? '');`, puis l'appel à `validerProduit`.

</details>

<details><summary>Indice 2</summary>

Pour le prix, deux cas d'erreur : « ce n'est pas un nombre » (`is_numeric(...) === false`) et « c'est un nombre mais pas positif » (`<= 0`). Enchaînez-les avec `if` / `elseif`, comme dans l'exemple de la notion en bref.

</details>

<details><summary>Indice 3</summary>

Si le test affiche `validerProduit refuse quantite = '-1'` avec `Observé : aucune erreur`, votre règle accepte le signe moins. `ctype_digit` refuse tout ce qui n'est pas un chiffre, y compris `-` et `.`.

</details>

<details><summary>Indice 4</summary>

Si la page affiche `Warning: Undefined array key "prix"`, vous affichez `$erreurs['prix']` sans vérifier qu'elle existe : entourez l'affichage d'un `<?php if (isset($erreurs['prix'])): ?> ... <?php endif; ?>`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** ajoutez `required` et `type="number"` aux champs du formulaire, puis, dans les outils de développement du navigateur (`F12`), retirez ces attributs et envoyez un formulaire invalide. Votre validation PHP tient-elle ?
- **Questions de transfert :**
  - Quelle est la différence entre **valider** une donnée et l'**échapper** ? Donnez un exemple où l'une ne remplace pas l'autre.
  - La boutique accepte désormais les prix écrits avec une virgule (`3,20`). Quelle ligne de `validerProduit` changeriez-vous, et quel risque cela crée-t-il pour la suite (calculs, base de données) ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
