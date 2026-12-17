# Exercice 08 - Créer la table des produits en SQL

**Jalon :** `ex-08` | **Durée indicative :** 4 h | **Guidage :** très guidé

## 1. Objectifs et prérequis

- Créer une table MySQL avec des colonnes typées, une clé primaire et des contraintes.
- Ajouter des lignes avec `INSERT` et les lire avec `SELECT`.
- **Prérequis :** exercice 07 terminé ; MySQL démarré et vérifié (voir « Vérifier MySQL » dans le [guide d'installation](00-installation.md)).
- **Rappel express (sans note) :** dans `src/donnees.php`, quelles sont les trois clés de chaque produit ? Quel est le type PHP de `3.2`, et celui de `12` ?

## 2. La notion en bref

Pour l'instant, les produits sont écrits dans un fichier PHP : pour en ajouter un, il faut modifier le code, et ce qu'un visiteur saisit dans `ajouter.php` disparaît aussitôt. Une **base de données** conserve les données durablement et permet de les interroger. Elle range les données dans des **tables**, que l'on manipule avec le langage **SQL**. Dans cet exercice, on crée la table `produits` et on y range les 5 produits de `src/donnees.php`.

```sql
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    solde DECIMAL(8, 2) NOT NULL,
    points INT NOT NULL DEFAULT 0
);

INSERT INTO clients (email, solde) VALUES ('ada@example.com', 12.50);
SELECT id, email, points FROM clients;
```

- **Vocabulaire :**
  - **SQL :** langage qui sert à créer des tables et à lire ou modifier leurs données. Chaque instruction se termine par `;`.
  - **Table :** ensemble de **lignes** qui ont toutes les mêmes **colonnes**, comme une feuille de tableur.
  - **Type d'une colonne :** `INT` (nombre entier), `VARCHAR(n)` (texte de `n` caractères au plus), `DECIMAL(10, 2)` (nombre décimal exact, ici 10 chiffres dont 2 après la virgule, idéal pour les prix).
  - **Contrainte :** règle que MySQL impose aux données : `NOT NULL` (valeur obligatoire), `DEFAULT 0` (valeur utilisée si on n'en donne pas).
  - **Clé primaire :** colonne qui identifie chaque ligne sans ambiguïté (`PRIMARY KEY`) ; avec `AUTO_INCREMENT`, MySQL la numérote tout seul : 1, 2, 3…
  - En SQL, un texte s'écrit entre **apostrophes** (`'Cahier'`) et un décimal avec un **point** (`3.20`). Une ligne qui commence par `--` est un commentaire.
- **Pour aller plus loin :** [CREATE TABLE](https://dev.mysql.com/doc/refman/8.4/en/create-table.html) et [le tutoriel SQL de W3Schools](https://www.w3schools.com/sql/sql_create_table.asp).
- **Exemple commenté :** `starters/08-tables-sql/sql/exemple.sql` (table `fournisseurs`, de sa création à sa lecture).
- **Exécuter un fichier SQL :** dans tout le parcours, on utilise `php outils/sql.php <fichier.sql>`, qui exécute le fichier sur la base `atelier_php` et affiche les résultats sous forme de tableau. Sous Windows, vous pouvez aussi coller les requêtes dans phpMyAdmin (XAMPP, bouton **Admin** de MySQL, onglet **SQL**), base `atelier_php`.

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```sql
DROP TABLE IF EXISTS essai;

CREATE TABLE essai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mot VARCHAR(20) NOT NULL
);

INSERT INTO essai (mot) VALUES ('bonjour');
INSERT INTO essai (mot) VALUES ('salut');

SELECT id, mot FROM essai;
```

## 4. Exécuter et observer (Run)

1. Depuis la racine du dépôt :

   ```bash
   php outils/sql.php starters/08-tables-sql/sql/predire.sql
   ```

   En cas de succès, la commande affiche une ligne `OK : ...` par instruction qui modifie la base, puis un tableau encadré de `+---+` pour le `SELECT`, et enfin le nombre de lignes.
2. Comparez avec votre prédiction. D'où viennent les valeurs de la colonne `id`, que l'`INSERT` ne donne pas ?
3. Exécutez l'exemple commenté et lisez-le en parallèle :

   ```bash
   php outils/sql.php starters/08-tables-sql/sql/exemple.sql
   ```

   Quelle valeur a reçu la colonne `ville` du fournisseur « Bureau Plus » ?

## 5. Investiguer (Investigate)

- Relancez `predire.sql` une deuxième fois. Pourquoi les `id` repartent-ils de 1 ? Quel serait le problème sans la ligne `DROP TABLE IF EXISTS` ?
- Ajoutez temporairement à la fin de `predire.sql` : `INSERT INTO essai (id) VALUES (5);` puis relancez. Lisez le message : quelle instruction est en cause (numéro), et quelle colonne MySQL réclame-t-il ? Quelle contrainte en est responsable ? Retirez la ligne.
- Dans `exemple.sql`, pourquoi l'`INSERT` de « Bureau Plus » ne cite-t-il pas la colonne `ville` ?

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :** ouvrez `starters/08-tables-sql/sql/schema.sql`.
  - `TODO 1` : ajoutez une virgule à la fin de la ligne `id ...`, puis, sur la ligne suivante, la colonne `nom` : `VARCHAR(120)`, obligatoire. Exécutez `php outils/sql.php starters/08-tables-sql/sql/schema.sql` : il doit afficher deux lignes `OK`.
  - `TODO 2` : ajoutez la colonne `prix` : `DECIMAL(10, 2)`, obligatoire. N'oubliez pas la virgule entre deux colonnes, et pas de virgule après la dernière.
  - `TODO 3` : ajoutez la colonne `quantite` : `INT`, obligatoire, avec `0` comme valeur par défaut. Relancez `schema.sql`.
  - `TODO 4` : dans `sql/donnees.sql`, écrivez un `INSERT INTO produits (nom, prix, quantite) VALUES (...);` par produit de `src/donnees.php`, soit 5 lignes. Exécutez `php outils/sql.php starters/08-tables-sql/sql/donnees.sql` : 5 lignes `OK`.
- **Création autonome :** dans `sql/requetes/01-tous-les-produits.sql`, écrivez la requête qui affiche le nom et le prix de tous les produits (et seulement ces deux colonnes). Exécutez-la avec `outils/sql.php`.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-08: <ce que vous avez fait>"
  git push origin main
  git tag ex-08
  git push origin ex-08
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - `schema.sql` puis `donnees.sql` s'exécutent sans erreur, autant de fois qu'on le souhaite ;
  - `01-tous-les-produits.sql` affiche un tableau de 5 lignes et 2 colonnes, `nom` et `prix` ;
  - le prix du Cahier s'affiche `3.20` (deux décimales), et le nom `<b>Feutre</b> fluo` est conservé tel quel.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-08` (MySQL doit être démarré). Résultat attendu : `OK (6 tests, 14 assertions)`. Puis statut dans l'onglet **Actions** après le push du tag `ex-08`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Comparez votre `CREATE TABLE produits` ligne par ligne avec la table `fournisseurs` de `exemple.sql` : même structure, une ligne par colonne : `nom_de_colonne TYPE CONTRAINTES,`.

</details>

<details><summary>Indice 2</summary>

Le message `You have an error in your SQL syntax; check the manual ... near ')' at line 6` signale souvent une **virgule en trop** après la dernière colonne. `near 'nom VARCHAR(120)'` signale plutôt une **virgule manquante** juste avant `nom`.

</details>

<details><summary>Indice 3</summary>

Le message `Table 'atelier_php.produits' doesn't exist` en exécutant `donnees.sql` signifie que `schema.sql` n'a pas été exécuté avec succès juste avant : relancez-le et lisez sa sortie.

</details>

<details><summary>Indice 4</summary>

Dans un `INSERT`, les valeurs suivent l'ordre des colonnes citées : `(nom, prix, quantite) VALUES ('Cahier', 3.20, 12)`. Le nom entre apostrophes, les nombres sans.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** essayez d'insérer un produit dont le nom fait 130 caractères. Que fait MySQL ? Comparez avec la règle de `validerProduit` (exercice 07) : pourquoi est-il utile d'avoir la même limite des deux côtés ?
- **Questions de transfert :**
  - Pourquoi stocker un prix en `DECIMAL(10, 2)` plutôt qu'en nombre décimal approximatif (`FLOAT`) ? Pensez à `0.1 + 0.2`.
  - Pourquoi ne pas utiliser le nom du produit comme clé primaire ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
