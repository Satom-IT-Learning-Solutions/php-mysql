# Exercice 11 - Lire les produits dans MySQL depuis PHP (PDO)

**Jalon :** `ex-11` | **Durée indicative :** 4 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Ouvrir une connexion de PHP vers MySQL avec PDO.
- Envoyer une requête de lecture et récupérer toutes les lignes dans un tableau PHP.
- **Prérequis :** exercices 04 (tableaux, `foreach`) et 08 à 10 (SQL) terminés. La correction de l'exercice 10 est dans `starters/11-pdo-connexion/`.
- **Rappel express (sans note) :** que retourne `SELECT id, nom, prix, quantite FROM produits ORDER BY nom;` ? Dans `$produit['prix']`, comment s'appelle `'prix'` ?

## 2. La notion en bref

Les produits sont maintenant dans MySQL, mais la page web lit toujours `produitsDemo()`. Il faut relier les deux mondes : PHP va **se connecter** à MySQL, lui **envoyer** une requête SQL, puis **récupérer** les lignes sous la forme d'une liste de tableaux associatifs, exactement comme `produitsDemo()`. Le reste de la page (boucle, `formaterPrix`, `etatStock`, recherche) ne change pas.

```php
$pdo = new PDO($dsn, $utilisateur, $motDePasse, $options);   // 1. se connecter
$requete = $pdo->query("SELECT email FROM clients ORDER BY email");   // 2. envoyer la requête
$clients = $requete->fetchAll();                             // 3. récupérer toutes les lignes
foreach ($clients as $client) {
    echo $client['email'];
}
```

- **Vocabulaire :**
  - **PDO** (*PHP Data Objects*) : extension de PHP qui se connecte à une base de données et lui envoie des requêtes.
  - **Objet :** valeur qui regroupe des données et des actions. `new PDO(...)` crée un objet « connexion », rangé dans `$pdo`.
  - **Méthode :** action d'un objet, appelée avec une flèche `->` : `$pdo->query(...)` envoie une requête ; `$requete->fetchAll()` lit toutes les lignes du résultat ; `$requete->fetch()` n'en lit qu'une.
  - **DSN :** texte qui indique à PDO où trouver la base : `mysql:host=127.0.0.1;port=3306;dbname=atelier_php;charset=utf8mb4`.
  - **Exception :** erreur « lancée » par PHP, qui arrête le script si rien ne la traite. Avec l'option `PDO::ERRMODE_EXCEPTION`, toute erreur SQL devient une exception au message explicite, au lieu de passer inaperçue.
  - `var_dump($valeur)` affiche une valeur **avec son type**, par exemple `string(4) "3.20"`. C'est un outil de diagnostic : on le retire ensuite.
- **Pour aller plus loin :** [se connecter avec PDO](https://www.php.net/manual/fr/pdo.connections.php) et [PDOStatement::fetchAll](https://www.php.net/manual/fr/pdostatement.fetchall.php).
- **Exemple commenté :** `starters/11-pdo-connexion/predire.php`, qui est aussi l'extrait à prédire. Les paramètres de connexion (hôte, base, utilisateur) viennent de `config/database.php`, qui lit `outils/config.php` : vous n'avez rien à y écrire.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```php
$config = require __DIR__ . '/config/database.php';

$dsn = "mysql:host=" . $config['hote'] . ";port=" . $config['port'] . ";dbname=" . $config['base'] . ";charset=utf8mb4";

$pdo = new PDO($dsn, $config['utilisateur'], $config['mot_de_passe']);

$requete = $pdo->query("SELECT nom, prix FROM produits WHERE id = 1");
$ligne = $requete->fetch(PDO::FETCH_ASSOC);

echo $ligne['nom'];
echo "\n";
var_dump($ligne['prix']);
```

Question piège : le prix est-il un nombre ou un texte pour PHP ?

## 4. Exécuter et observer (Run)

1. Rechargez le catalogue dans votre base `atelier_php`, puis exécutez l'extrait :

   ```bash
   php outils/sql.php starters/11-pdo-connexion/sql/schema.sql
   php outils/sql.php starters/11-pdo-connexion/sql/donnees.sql
   php starters/11-pdo-connexion/predire.php
   ```

   En cas de succès, l'extrait affiche le nom du produit n° 1, puis une ligne qui commence par `string(` ou `float(`.
2. Comparez avec votre prédiction. MySQL renvoie les colonnes `DECIMAL` sous forme de **texte**, pour ne perdre aucun chiffre ; PHP les convertira en nombre quand on les passera à `formaterPrix`.
3. Lancez la page : `php -S 127.0.0.1:8000 -t starters/11-pdo-connexion/public`. Pour l'instant, elle affiche toujours les produits de `produitsDemo()`.

## 5. Investiguer (Investigate)

- Arrêtez MySQL (XAMPP : **Stop** ; macOS : `brew services stop mysql` ; Linux : `sudo systemctl stop mariadb`) et relancez `predire.php`. Lisez la première ligne du message : quel est le code `SQLSTATE`, et quel mot décrit le problème ? Redémarrez MySQL.
- Dans `predire.php`, remplacez `WHERE id = 1` par `WHERE id = 999` et relancez. Que retourne `fetch()` quand aucune ligne ne correspond, et quel avertissement en découle ? Remettez `id = 1`.
- Dans `src/produits.php`, lisez la fonction `connexion()` : quelles étapes de `predire.php` y retrouvez-vous ? Que manque-t-il pour qu'elle retourne une connexion ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :**
  - `TODO 1` (`src/produits.php`, fin de `connexion()`) : ajoutez `return new PDO(...)` avec, dans cet ordre, `$dsn`, `$config['utilisateur']`, `$config['mot_de_passe']` et `$options`.
  - `TODO 2` (`listerProduits`) : remplacez `return [];` par deux lignes : envoyez la requête `SELECT id, nom, prix, quantite FROM produits ORDER BY nom` avec `$pdo->query(...)` et rangez le résultat dans `$requete` ; retournez `$requete->fetchAll()`.
  - `TODO 3` (`public/index.php`) : remplacez `produitsDemo()` par `listerProduits(connexion())`. Rechargez la page : les produits viennent maintenant de MySQL. Pour le vérifier, modifiez une quantité avec un `UPDATE` (exercice 10) et rechargez.
- **Création autonome :** dans `src/produits.php`, écrivez `compterProduitsBd(PDO $pdo): int`, qui retourne le nombre de produits de la table en le faisant calculer par MySQL (`COUNT(*)`, exercice 09). Pour lire une valeur unique, consultez [fetchColumn](https://www.php.net/manual/fr/pdostatement.fetchcolumn.php).

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-11: <ce que vous avez fait>"
  git push origin main
  git tag ex-11
  git push origin ex-11
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - la page affiche les produits de la table `produits`, triés par nom ;
  - un produit ajouté avec un `INSERT` apparaît après un simple rechargement de la page ;
  - la recherche de l'exercice 06 fonctionne toujours ;
  - MySQL arrêté, la page affiche une erreur PDO explicite (et non une page vide).
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-11`. Résultat attendu : `OK (5 tests, 8 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-11`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Le `TODO 1` tient en une ligne, juste avant l'accolade fermante de `connexion()`. L'étape 3 de `predire.php` montre la forme à suivre ; il suffit d'ajouter `$options` en quatrième argument et `return` au début.

</details>

<details><summary>Indice 2</summary>

Le message `connexion(): Return value must be of type PDO, none returned` signifie que la fonction se termine sans `return` : le `TODO 1` n'est pas fait, ou le `return` est placé au mauvais endroit.

</details>

<details><summary>Indice 3</summary>

`SQLSTATE[HY000] [2002] Connection refused` (ou `Aucune connexion n'a pu être établie`) : MySQL n'est pas démarré. `SQLSTATE[HY000] [1045] Access denied for user` : l'utilisateur ou le mot de passe est faux (voir `config.local.php`). `SQLSTATE[HY000] [1049] Unknown database` : la base n'existe pas encore (lancez `php outils/sql.php outils/verifier-mysql.sql`).

</details>

<details><summary>Indice 4</summary>

`SQLSTATE[42S02]: Base table or view not found` signifie que la table `produits` n'existe pas dans `atelier_php` : rechargez `schema.sql` puis `donnees.sql` (section 4).

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** affichez sous la liste `Nombre de produits en base : ` suivi de `compterProduitsBd(connexion())`.
- **Questions de transfert :**
  - La page appelle `connexion()`, et `connexion()` lit `config/database.php`. Pourquoi est-il préférable de ne **jamais** écrire le mot de passe directement dans `src/produits.php` ?
  - `listerProduits` et `produitsDemo` retournent des données de même forme. Quel avantage cela a-t-il eu au `TODO 3` ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
