# Exercice 09 - Interroger le catalogue : filtrer, trier, compter

**Jalon :** `ex-09` | **Durée indicative :** 3 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Filtrer et trier des lignes avec `WHERE`, `LIKE`, `ORDER BY` et `LIMIT`.
- Résumer une table avec les agrégats `COUNT(*)` et `SUM(...)`.
- **Prérequis :** exercice 08 terminé (correction dans `starters/09-requetes-sql/`).
- **Rappel express (sans note) :** à quoi sert `DEFAULT 0` dans la colonne `quantite` ? Pourquoi les textes s'écrivent-ils entre apostrophes en SQL ?

## 2. La notion en bref

La boutique se pose des questions : « quels produits coûtent moins de 5 € ? », « combien de références avons-nous ? », « que vaut notre stock ? ». En PHP, il faudrait une boucle et des conditions pour chaque question (exercice 04). En SQL, une seule requête suffit, et c'est MySQL qui fait le travail.

```sql
SELECT nom, ville FROM fournisseurs
WHERE ville = 'Lyon'          -- garder seulement certaines lignes
ORDER BY nom ASC              -- trier (ASC : croissant, DESC : décroissant)
LIMIT 2;                      -- garder au plus 2 lignes

SELECT nom FROM fournisseurs WHERE nom LIKE 'Pap%';   -- noms qui commencent par « Pap »

SELECT COUNT(*) AS nombre, SUM(points) AS total FROM clients;
```

- **Vocabulaire :**
  - **Filtre :** la clause `WHERE` garde les lignes pour lesquelles la condition est vraie. Les comparaisons s'écrivent comme en PHP (`<`, `<=`, `>`, `>=`), sauf l'égalité : un seul `=`.
  - **LIKE :** comparaison de textes avec des jokers : `%` remplace n'importe quelle suite de caractères. `'%er%'` signifie « contient er ».
  - **Agrégat :** calcul qui résume plusieurs lignes en une seule valeur : `COUNT(*)` compte les lignes, `SUM(expression)` additionne une expression calculée sur chaque ligne.
  - **AS :** donne un nom à une colonne calculée, pour pouvoir la lire facilement.
  - L'ordre des clauses est imposé : `SELECT ... FROM ... WHERE ... ORDER BY ... LIMIT ...`.
- **Pour aller plus loin :** [SELECT dans le manuel MySQL](https://dev.mysql.com/doc/refman/8.4/en/select.html), [LIKE](https://www.w3schools.com/sql/sql_like.asp) et [COUNT, SUM](https://www.w3schools.com/sql/sql_count.asp).
- **Exemple réduit :** fin de `starters/09-requetes-sql/sql/exemple.sql` (section « exercice 09 »).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```sql
SELECT nom, prix
FROM produits
WHERE prix > 3
ORDER BY prix DESC;
```

Aidez-vous de la liste des produits de `sql/donnees.sql`.

## 4. Exécuter et observer (Run)

1. Rechargez le catalogue pour partir de données connues, puis exécutez l'extrait :

   ```bash
   php outils/sql.php starters/09-requetes-sql/sql/schema.sql
   php outils/sql.php starters/09-requetes-sql/sql/donnees.sql
   php outils/sql.php starters/09-requetes-sql/sql/predire.sql
   ```

2. Comparez avec votre prédiction : nombre de lignes et ordre.
3. Exécutez `php outils/sql.php starters/09-requetes-sql/sql/exemple.sql` et repérez les deux nouvelles requêtes en fin de sortie.

## 5. Investiguer (Investigate)

- Dans `predire.sql`, remplacez `prix > 3` par `prix >= 3.20`. Le nombre de lignes change-t-il ? Pourquoi ?
- Retirez `ORDER BY prix DESC` et relancez. L'ordre obtenu est-il garanti ? Sur quoi semble-t-il reposer ?
- Remettez l'extrait d'origine, puis déplacez `ORDER BY prix DESC` **avant** `WHERE`. Lisez le message `You have an error in your SQL syntax ... near` : quel mot MySQL désigne-t-il ? Remettez l'ordre correct.

## 6. Modifier puis créer (Modify & Make)

- **Modification guidée :** chaque fichier de `sql/requetes/` contient une question. Écrivez la requête sous le commentaire, puis exécutez-la avec `php outils/sql.php starters/09-requetes-sql/sql/requetes/<fichier>`.
  - `TODO 1` (`02-moins-de-5-euros.sql`) : nom et prix des produits à moins de 5 €, du moins cher au plus cher.
  - `TODO 2` (`03-noms-contenant-er.sql`) : nom des produits dont le nom contient « er », par ordre alphabétique.
  - `TODO 3` (`04-nombre-de-produits.sql`) : nombre de produits, dans une colonne `nombre`.
  - `TODO 4` (`05-valeur-du-stock.sql`) : valeur totale du stock (somme des prix multipliés par les quantités), dans une colonne `valeur`.
- **Création autonome :** dans `06-trois-moins-chers.sql`, affichez le nom et le prix des trois produits les moins chers, du moins cher au plus cher.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-09: <ce que vous avez fait>"
  git push origin main
  git tag ex-09
  git push origin ex-09
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - `02-moins-de-5-euros.sql` affiche 4 lignes, en commençant par le Stylo ;
  - `04-nombre-de-produits.sql` affiche une seule ligne, avec une colonne `nombre` qui vaut 5 ;
  - `05-valeur-du-stock.sql` affiche la même valeur que votre fonction `valeurTotale` de l'exercice 04 appliquée aux mêmes produits (calculez-la à la main pour vérifier) ;
  - chaque requête fonctionne encore si l'on ajoute un produit dans la table.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-09`. Résultat attendu : `OK (5 tests, 5 assertions)`. Les tests utilisent leur propre catalogue de référence (les 5 produits de `donnees.sql`). Puis statut dans l'onglet **Actions** après le push du tag `ex-09`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Écrivez chaque requête en deux temps : d'abord `SELECT nom, prix FROM produits;` pour voir toutes les lignes, puis ajoutez une clause à la fois (`WHERE`, puis `ORDER BY`) en relançant entre deux.

</details>

<details><summary>Indice 2</summary>

Si le test montre les bonnes lignes mais dans le désordre, il manque `ORDER BY`. S'il montre une colonne en trop (`id`, `quantite`), remplacez `SELECT *` par la liste exacte des colonnes demandées.

</details>

<details><summary>Indice 3</summary>

Le message `Unknown column 'quantité' in 'field list'` désigne une colonne qui n'existe pas : les noms de colonnes sont ceux de `schema.sql`, sans accent.

</details>

<details><summary>Indice 4</summary>

Pour la valeur du stock, la multiplication se place **dans** l'agrégat : `SUM(prix * quantite)`. MySQL calcule `prix * quantite` pour chaque ligne, puis additionne les résultats.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** affichez, en une seule requête, le nombre de produits **en rupture** (quantité nulle).
- **Questions de transfert :**
  - `LIKE '%er%'` trouve-t-il « Classeur » si on cherche « ER » en majuscules ? Testez, puis comparez avec la recherche PHP de l'exercice 06.
  - Une requête de l'exercice doit afficher les 3 produits les **plus chers**. Que changez-vous dans `06-trois-moins-chers.sql` ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
