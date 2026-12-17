# Exercice 5 - Connecter PHP a MySQL avec PDO

**Duree indicative :** 10 h

**Prealable :** la base `atelier_php` et la table `produits` de l'[exercice 4](04-mysql.md).

**Objectif :** lire et modifier les donnees depuis PHP sans construire de requete a partir du texte saisi.

## Etapes guidees

1. Creez `config/database.local.php` (ignore par Git grace au `.gitignore` fourni). Construisez une connexion PDO vers la base `atelier_php` avec `charset=utf8mb4`.
2. Configurez PDO avec `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` et `PDO::ATTR_EMULATE_PREPARES => false`.
3. Pour un premier essai local, utilisez les identifiants locaux fournis par votre installation. Ne copiez pas de vrais identifiants dans un depot partage.
4. Dans une page de test, incluez le fichier de connexion avec `require __DIR__ . "/config/database.local.php";`. Si la connexion reussit, effectuez `SELECT id, nom, prix, quantite FROM produits ORDER BY nom`.
5. Recuperez les lignes avec `fetchAll()` et affichez-les dans un tableau HTML. Echappez le nom avec `htmlspecialchars(..., ENT_QUOTES, "UTF-8")`.
6. Ajoutez un formulaire POST pour creer un produit. Validez le nom, le prix et la quantite cote serveur avant l'insertion.
7. Inserez avec `prepare()` et `execute()` en utilisant des parametres nommes, par exemple `:nom`, `:prix`, `:quantite`. Ne concatenez jamais les valeurs du formulaire dans SQL.
8. Ajoutez un formulaire de modification pre-rempli pour un produit. Recuperez l'identifiant depuis la requete, validez-le, puis utilisez un `UPDATE ... WHERE id = :id` prepare.
9. Ajoutez une suppression declenchee par POST, avec une confirmation. Utilisez une requete preparee et verifiez l'identifiant cible.
10. Testez chaque operation avec des valeurs normales, vides, trop longues et contenant des apostrophes. Aucun nom de produit ne doit casser la requete.
11. En cas d'erreur PDO, consignez les details cote developpement prive. N'affichez pas les identifiants, la requete complete ou les details internes a un visiteur.

## Pourquoi preparer les requetes ?

Les parametres associent une valeur a une place reservee dans SQL ; ils evitent de traiter une saisie comme une partie de la commande SQL. Les requetes preparees ne remplacent pas la validation des donnees, les controles d'autorisation ou l'echappement de sortie HTML : ce sont des protections differentes.

## Rappel des notions precedentes

Comme dans l'exercice 3, distinguez **validation**, qui refuse une valeur invalide, et **echappement**, qui empeche son interpretation dans le HTML. Comme dans l'exercice 4, verifiez d'abord l'identifiant avec une lecture avant une modification SQL. Une requete preparee remplace la concatenation dangereuse, mais ne remplace aucune de ces autres protections.

## Criteres de reussite

- La liste de produits vient de MySQL.
- Creation, lecture, modification et suppression sont fonctionnelles.
- Toutes les valeurs fournies par l'utilisateur passent par des requetes preparees.
- Le HTML affiche les noms sans les interpreter comme des balises.
- Les erreurs visibles pour l'utilisateur ne revelent pas de details internes.

## Questions de reflexion

1. Quelles donnees doivent etre validees avant l'insertion ?
2. Pourquoi une requete preparee ne protege-t-elle pas contre une faille XSS dans l'affichage ?
3. A quoi sert `fetchAll()` ? Que retourne `fetch()` si aucune ligne ne correspond ?
4. Pourquoi ne doit-on pas publier un fichier de configuration qui contient un mot de passe ?
5. Comment empecher de modifier ou supprimer un produit qui n'appartient pas a l'utilisateur connecte ? (La notion d'autorisation sera approfondie ensuite.)

## Verification pratique et auto-reflexion

- [ ] Une recherche avec apostrophe fonctionne sans modifier SQL.
- [ ] L'identifiant vise par une modification ou suppression est verifie avec `SELECT` avant l'action.
- [ ] Vous pouvez expliquer PDO, les parametres nommes et le role de `fetchAll()`.

**Billet de sortie :** indiquez acquis, blocage, prochaine action, aide utilisée (aucune, IA, pair ou documentation) et niveau de confiance de 1 a 4.

**Ressources :** [PDO](https://www.php.net/manual/fr/book.pdo.php), [PDO::prepare](https://www.php.net/manual/fr/pdo.prepare.php).
