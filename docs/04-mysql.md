# Exercice 4 - Concevoir et interroger une base MySQL

**Duree indicative :** 10 h

**Objectif :** creer une table coherente, ajouter des donnees et ecrire des requetes SQL de lecture et modification.

## Etapes guidees

1. Demarrez MySQL dans XAMPP et ouvrez phpMyAdmin. Creez une base `atelier_php` avec l'encodage `utf8mb4`.
2. Ouvrez l'onglet SQL et creez la table suivante :

   ```sql
   CREATE TABLE produits (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nom VARCHAR(120) NOT NULL,
       prix DECIMAL(10, 2) NOT NULL,
       quantite INT NOT NULL DEFAULT 0,
       cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

3. Expliquez le role de la cle primaire, de `AUTO_INCREMENT`, de `NOT NULL` et de la valeur par defaut.
4. Inserez trois produits avec des valeurs differentes. Utilisez un `INSERT` distinct ou inserez plusieurs lignes.
5. Affichez tous les produits avec `SELECT`. Puis ne selectionnez que `nom` et `prix`.
6. Filtrez les produits dont le prix est superieur a un montant choisi (`WHERE`) et triez le resultat par prix decroissant (`ORDER BY`).
7. Utilisez `LIKE` pour rechercher les noms contenant un mot et `LIMIT` pour limiter le resultat.
8. Calculez le nombre de produits avec `COUNT(*)` et la valeur totale du stock avec `SUM(prix * quantite)`.
9. Modifiez la quantite d'un produit avec `UPDATE ... WHERE id = ...`. Avant d'executer, verifiez que le `WHERE` cible une seule ligne.
10. Supprimez une ligne de test avec `DELETE ... WHERE id = ...`. Faites d'abord un `SELECT` avec le meme filtre.
11. Exportez votre schema et quelques donnees de test si l'enseignant le demande ; ne publiez aucune donnee personnelle ou identifiant.

## Modele relationnel

Pour cette premiere table, chaque ligne represente un produit et `id` identifie une ligne sans ambiguite. Dans une prochaine etape, on pourrait separer les categories dans une table `categories` et relier les tables avec une cle etrangere.

## Criteres de reussite

- La table respecte les types et contraintes demandes.
- Les insertions, filtres, tris et agregats retournent les resultats attendus.
- `UPDATE` et `DELETE` ne touchent qu'a la ligne prevue.
- Vous pouvez expliquer pourquoi les donnees sont conservees apres fermeture de la page web.

## Questions de reflexion

1. Pourquoi stocker le prix en `DECIMAL` plutot qu'en nombre flottant approximatif ?
2. Que se passe-t-il si une colonne `NOT NULL` n'est pas renseignee ?
3. Pourquoi `UPDATE` ou `DELETE` sans clause `WHERE` est-il dangereux ?
4. Qu'est-ce qu'une relation entre deux tables ? Quelle cle faudrait-il pour ajouter des categories ?
5. Quelle difference entre MySQL et SQL ?

**Ressources :** [W3Schools - MySQL](https://www.w3schools.com/mysql/), [manuel MySQL](https://dev.mysql.com/doc/).
