# Exercice 10 - Modifier et supprimer des lignes sans risque

**Jalon :** `ex-10` | **Durée indicative :** 3 h | **Guidage :** guidé

## 1. Objectifs et prérequis

- Modifier une ligne précise avec `UPDATE ... SET ... WHERE`.
- Supprimer une ligne précise avec `DELETE ... WHERE`, après l'avoir vérifiée avec un `SELECT`.
- **Prérequis :** exercice 09 terminé (correction dans `starters/10-modifier-sql/`).
- **Rappel express (sans note) :** quelle clause SQL garde seulement certaines lignes ? Combien de lignes retourne `SELECT nom FROM produits WHERE id = 3;` ?

## 2. La notion en bref

Les stocks changent : un produit est réapprovisionné, un autre n'est plus vendu. `UPDATE` modifie des lignes existantes, `DELETE` en supprime. Ces deux instructions agissent sur **toutes** les lignes qui respectent leur `WHERE`… et sur toutes les lignes de la table s'il n'y a pas de `WHERE`. D'où une habitude de travail : **d'abord un `SELECT` avec le même `WHERE`** pour voir les lignes visées, ensuite seulement la modification.

```sql
SELECT id, email, points FROM clients WHERE id = 7;   -- 1. je regarde ce que je vais toucher
UPDATE clients SET points = points + 10 WHERE id = 7; -- 2. je modifie cette ligne seulement
DELETE FROM clients WHERE id = 9;                     -- supprime la ligne 9, et elle seule
```

- **Vocabulaire :**
  - **UPDATE :** `UPDATE table SET colonne = valeur WHERE condition;` La nouvelle valeur peut être calculée à partir de l'ancienne : `SET points = points + 10`.
  - **DELETE :** `DELETE FROM table WHERE condition;` Une ligne supprimée ne revient pas.
  - **Cibler par la clé primaire :** `WHERE id = 7` vise exactement une ligne, puisque `id` est unique. Un filtre sur le nom pourrait en viser plusieurs.
- **Pour aller plus loin :** [UPDATE](https://dev.mysql.com/doc/refman/8.4/en/update.html) et [DELETE](https://dev.mysql.com/doc/refman/8.4/en/delete.html).
- **Exemple réduit :** fin de `starters/10-modifier-sql/sql/exemple.sql` (section « exercice 10 »).

## 3. Prédire (Predict)

> Avant d'exécuter le code ci-dessous, notez ce que vous pensez qu'il va afficher ou produire, et pourquoi.

```sql
UPDATE produits SET quantite = quantite + 1 WHERE prix < 2;

SELECT nom, quantite FROM produits WHERE prix < 2;
```

## 4. Exécuter et observer (Run)

1. Rechargez le catalogue, puis exécutez l'extrait :

   ```bash
   php outils/sql.php starters/10-modifier-sql/sql/schema.sql
   php outils/sql.php starters/10-modifier-sql/sql/donnees.sql
   php outils/sql.php starters/10-modifier-sql/sql/predire.sql
   ```

2. Comparez avec votre prédiction. Le Feutre (2,00 €) a-t-il été modifié ? Pourquoi ?
3. Relancez seulement `predire.sql`, sans recharger le catalogue. Qu'est-ce qui change, et pourquoi ?

## 5. Investiguer (Investigate)

- Ouvrez `sql/bug-a-corriger.sql`. Son objectif est écrit en commentaire. Avant de l'exécuter, prédisez combien de produits il va modifier.
- Rechargez le catalogue, exécutez `bug-a-corriger.sql`, puis `requetes/01-tous-les-produits.sql`. Que s'est-il passé ? Dans un vrai magasin, quelles seraient les conséquences ?
- Pourquoi `WHERE nom = 'Cahier'` serait-il moins sûr que `WHERE id = 1` pour cibler le Cahier ?

## 6. Modifier puis créer (Modify & Make)

Avant chaque fichier, rechargez le catalogue (`schema.sql` puis `donnees.sql`) pour repartir des 5 produits d'origine.

- **Modification guidée :**
  - `TODO 1` (`requetes/07-reapprovisionner-stylo.sql`) : passez la quantité du Stylo (id 2) à 20. Vérifiez ensuite avec un `SELECT` que seul le Stylo a changé.
  - `TODO 2` (`requetes/08-supprimer-classeur.sql`) : supprimez le Classeur (id 3), et lui seul.
  - `TODO 3` (`sql/bug-a-corriger.sql`) : corrigez la requête pour qu'elle ne modifie que le prix du Cahier.
- **Création autonome :** dans `requetes/09-solder-agenda.sql`, baissez de 10 % le prix de l'Agenda (id 4), en calculant le nouveau prix à partir de l'ancien dans la requête, sans écrire le résultat à la main.

<!-- satom-git:rappel v1 -->
- 💡 **Enregistrez votre travail et posez le jalon :**

  ```bash
  git add .
  git commit -m "ex-10: <ce que vous avez fait>"
  git push origin main
  git tag ex-10
  git push origin ex-10
  ```

  Résultat dans l'onglet **Actions** de votre copie GitHub. En cas de message d'erreur, consultez « Problèmes fréquents » dans le [README](../README.md).

## 7. Point de contrôle

- **Critères de réussite observables :**
  - après chaque fichier, `01-tous-les-produits.sql` montre que seule la ligne visée a changé ;
  - `bug-a-corriger.sql` exécuté sur le catalogue d'origine laisse le Stylo à 1,50 € ;
  - l'Agenda passe de 12.00 à 10.80, et la requête donnerait 9.72 si on l'exécutait une seconde fois.
- **Vérification automatique :** `php vendor/bin/phpunit --testsuite ex-10`. Résultat attendu : `OK (4 tests, 4 assertions)`. Chaque test repart du catalogue de référence. Puis statut dans l'onglet **Actions** après le push du tag `ex-10`.
- **Indices progressifs :**

<details><summary>Indice 1</summary>

Commencez chaque fichier par la version `SELECT` : `SELECT id, nom, quantite FROM produits WHERE id = 2;`. Si elle affiche la bonne ligne et une seule, gardez le même `WHERE` pour l'`UPDATE` ou le `DELETE`.

</details>

<details><summary>Indice 2</summary>

Si le test montre plusieurs lignes modifiées (`Observé`), votre requête n'a pas de `WHERE`, ou son `WHERE` est trop large. Comparez la liste `Attendu` et la liste `Observé` ligne par ligne.

</details>

<details><summary>Indice 3</summary>

Si `outils/sql.php` affiche `OK : DELETE FROM produits WHERE id = 3` mais que le Classeur est toujours là, vérifiez que vous n'avez pas rechargé `donnees.sql` **après** la suppression.

</details>

<details><summary>Indice 4</summary>

Baisser de 10 %, c'est garder 90 % : multipliez l'ancien prix par `0.9`, dans le `SET`.

</details>

## 8. Défi facultatif et questions de réflexion

*Cette section est facultative et n'est pas comptée dans la durée indicative.*

- **Défi (optionnel) :** en une seule requête, augmentez de 5 la quantité de tous les produits en rupture. Vérifiez d'abord avec un `SELECT` combien de lignes seront touchées.
- **Questions de transfert :**
  - Un collègue propose de supprimer les produits en rupture avec `DELETE FROM produits WHERE quantite = 0;`. Quels risques voyez-vous ?
  - Votre requête de solde est exécutée deux fois par erreur. Que vaut le prix ? Comment rendre la requête « sûre à relancer » ?

## 9. Billet de sortie (à compléter avant de passer à la suite)

- **Ce que j'ai retenu :** ...
- **Blocage rencontré / besoin d'aide :** (ou « Aucun »)
- **Aide utilisée (IA, pair, doc) :** déclaration transparente en 1 ligne.
- **Prochaine action :** ...
