# Exercice 4 - Concevoir et interroger une base MySQL

**Duree indicative :** 10 h

## 1. Objectifs et prerequis

**Objectif :** creer une table coherente, ajouter des donnees et ecrire des requetes SQL de lecture et modification.

**Prerequis :** avoir demarre MySQL dans XAMPP, ouvert phpMyAdmin et cree une base vide.

A la fin de l'exercice, vous savez decrire les contraintes d'une table, inserer des donnees, filtrer des lignes et modifier ou supprimer une ligne ciblee.

## 2. Prediction

Avant d'executer cette requete, anticipez le nombre de lignes restees et leur ordre :

```sql
SELECT nom, prix
FROM produits
WHERE prix >= 10
ORDER BY prix DESC;
```

Faites une prediction en vous appuyant sur les donnees que vous insererez ensuite. Que pourrait renvoyer la requete si aucun produit ne respecte le filtre ?

## 3. Execution et observation

Demarrez MySQL dans XAMPP et ouvrez phpMyAdmin. Creez une base `atelier_php` avec l'encodage `utf8mb4`.

Ouvrez l'onglet SQL et creez la table suivante :

```sql
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Inserez trois produits differents, puis executez :

```sql
SELECT * FROM produits;
```

## 4. Investigation

Expliquez le role de la cle primaire, de `AUTO_INCREMENT`, de `NOT NULL` et de la valeur par defaut. Testez ensuite une requete sans resultat et une requete avec plusieurs resultats.

Pour chaque modification, suivez cette sequence : selectionnez d'abord la ligne, executez `UPDATE` ou `DELETE` avec le meme filtre, puis selectionnez a nouveau la ligne pour observer le resultat.

## 5. Modification guidee

1. Selectionnez seulement `nom` et `prix` avec `SELECT`.
2. Filtrez les produits dont le prix est superieur a un montant choisi avec `WHERE`.
3. Triez le resultat par prix decroissant avec `ORDER BY`.
4. Recherchez des noms contenant un mot avec `LIKE`, puis limitez le resultat avec `LIMIT`.
5. Calculez `COUNT(*)` et `SUM(prix * quantite)`.
6. Modifiez la quantite d'un produit avec `UPDATE ... WHERE id = ...`. Verifiez que le `WHERE` cible une seule ligne.
7. Supprimez une ligne de test avec `DELETE ... WHERE id = ...`, apres un `SELECT` identique.
8. Exportez votre schema et quelques donnees de test si l'enseignant le demande ; ne publiez aucune donnee personnelle ou identifiant.

## 6. Creation autonome

Choisissez un produit a prix eleve et ajoutez trois nouvelles requetes :

- trouver les produits dont le nom commence ou finit par un mot choisi ;
- afficher les trois produits dont le prix est le plus bas ;
- afficher la valeur totale du stock pour les seuls produits dont la quantite est positive.

Pour cette premiere table, chaque ligne represente un produit et `id` identifie une ligne sans ambiguite.

## 7. Point de controle

Le point de controle est valide lorsque :

- la table respecte les types et contraintes demandes ;
- les insertions, filtres, tris et agregats retournent les resultats attendus ;
- `UPDATE` et `DELETE` ne touchent qu'a la ligne prevue ;
- vous pouvez expliquer pourquoi les donnees sont conservees apres fermeture de la page web.

**Indice 1 :** commencez par `SELECT * FROM produits` pour observer les valeurs disponibles.

**Indice 2 :** pour isoler une ligne, comparez plusieurs filtres dans `SELECT` avant d'utiliser `UPDATE` ou `DELETE`.

**Indice 3 :** si un agregat est inattendu, ajoutez d'abord `SELECT nom, prix, quantite FROM produits` pour recalculer les valeurs a la main.

## 8. Defi et bilan

**Defi facultatif :** proposez une nouvelle table `categories`, puis indiquez la cle primaire et la cle etrangere necessaires pour relier une categorie a chaque produit.

Repondez aux questions suivantes :

1. Pourquoi stocker le prix en `DECIMAL` plutot qu'en nombre flottant approximatif ?
2. Que se passe-t-il si une colonne `NOT NULL` n'est pas renseignee ?
3. Pourquoi `UPDATE` ou `DELETE` sans clause `WHERE` est-il dangereux ?
4. Qu'est-ce qu'une relation entre deux tables ? Quelle cle faudrait-il pour ajouter des categories ?
5. Quelle difference entre MySQL et SQL ?

**Billet de sortie :** notez ce que vous avez acquis, le blocage rencontre, la prochaine action que vous essayerez et l'aide utilisée (aucune, IA, pair ou documentation).

**Verification pratique :** ajoutez une ligne, filtrez-la, faites `UPDATE` puis `DELETE` sur son identifiant en suivant un `SELECT` identique. Indiquez votre niveau de confiance de 1 a 4 pour les contraintes, filtres, agregats et lignes ciblees.

**Ressources :** [W3Schools - MySQL](https://www.w3schools.com/mysql/), [manuel MySQL](https://dev.mysql.com/doc/).
