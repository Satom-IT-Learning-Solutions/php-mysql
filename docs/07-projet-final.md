# Exercice 7 - Projet final : mini-catalogue securise

**Duree indicative :** 9 h

**Objectif :** assembler PHP, formulaires, MySQL, PDO et sessions dans une application CRUD coherente.

## Cahier des charges

Realisez un mini-catalogue de produits avec :

- une page publique qui liste les produits et permet une recherche par nom ;
- un formulaire de connexion pour un compte de demonstration ;
- une zone de gestion reservee a l'utilisateur connecte ;
- la creation, la modification et la suppression de produits ;
- des messages de validation et d'erreur compréhensibles ;
- une deconnexion qui invalide la session.

## Etapes guidees

1. Dessinez les pages et le parcours d'un visiteur avant de coder. Identifiez les pages publiques et protegees.
2. Reprenez la table `produits` de l'exercice 4. Ajoutez une table `utilisateurs` avec une cle primaire, un nom de compte unique et un champ `mot_de_passe` assez long pour un hachage.
3. Creez un compte de demonstration avec `password_hash()`. N'enregistrez pas de mot de passe en clair.
4. Organisez le projet : pages, configuration locale non publiee et fonctions partagees. Gardez les identifiants hors du depot.
5. Connectez la page publique avec PDO et affichez les produits. Ajoutez une recherche preparee et un etat vide lorsque rien ne correspond.
6. Construisez le formulaire de connexion. Validez les champs, recherchez le compte par requete preparee, puis utilisez `password_verify()`.
7. Apres authentification, regenerez l'identifiant de session. Proteger chaque page et chaque action de gestion par une verification de session.
8. Ajoutez les formulaires de creation, modification et suppression. Chaque action qui modifie les donnees doit verifier la methode HTTP, les champs et l'autorisation.
9. Ajoutez une protection CSRF abordee avec l'enseignant pour les formulaires modifies/supprimes. Ne considerez pas un bouton cache comme un controle de securite.
10. Echappez toutes les donnees au moment de l'affichage HTML. Les requetes SQL restent preparees.
11. Testez les cas nominaux et les erreurs : utilisateur inconnu, mauvais mot de passe, champ vide, produit absent, saisie avec apostrophe, acces direct a une page protegee, deconnexion puis retour arriere.
12. Presentez l'application en expliquant une decision de conception, une erreur rencontree et les protections implementees.

## Extensions (si les bases sont acquises)

- Ajouter les categories avec cle etrangere et jointure `JOIN`.
- Ajouter une pagination.
- Exposer une petite API JSON en lecture seule et expliquer les codes HTTP.
- Ajouter des tests automatises pour les fonctions de validation.
- Proposer une architecture en fonctions ou classes sans ajouter de framework obligatoire.

## Grille d'auto-verification

- [ ] Le visiteur peut lister et rechercher les produits.
- [ ] Seul un utilisateur authentifie peut modifier le catalogue.
- [ ] Les mots de passe sont haches et verifies correctement.
- [ ] Les requetes avec entrees utilisateur sont preparees.
- [ ] Les sorties HTML sont echappees.
- [ ] Les formulaires refusent des donnees invalides cote serveur.
- [ ] La suppression et la modification exigent une action POST et une autorisation.
- [ ] La deconnexion invalide la session.
- [ ] Les messages d'erreur ne devoilent pas d'informations techniques.
- [ ] Aucune cle, mot de passe ou donnee personnelle n'est publiee.

## Grille formative du projet

Utilisez 0, 1 ou 2 pour chaque dimension : 0 = absent ou incorrect, 1 = partiel avec aide, 2 = fonctionne seul et peut etre explique. Cette grille fournit un feedback ; elle ne remplace pas l'evaluation du raisonnement ni la revue humaine.

| Dimension | 0 | 1 | 2 |
|---|---|---|---|
| Fonctionnalites | Actions principales absentes | Certaines actions fonctionnent | Liste, recherche, creation, modification, suppression et deconnexion sont completes |
| Validation des entrees | Donnees invalides acceptees | Validation partielle ou incoherente | Champ absent, vide, trop long et entree inhabituelle traites clairement |
| Acces aux donnees | SQL non prepare ou erreur exposee | PDO fonctionne mais certains cas restent fragiles | PDO prepare, lecture correcte, modifications ciblees et erreurs discretes |
| Securite | Mot de passe clair, sortie non echappee ou action sans autorisation | Une partie des protections est presente | Requetes preparees, echappement, hachage, session et autorisation verifies |
| Explication | Principes difficiles a expliquer | Explication avec rappels | Parcours, decisions et limites expliques sans aide |
| Capacite a corriger | Blocage persistant apres un message | Correction guidee avec aide | Erreur identifiee, test adapte et correction verifiee |

Notez chaque dimension, puis choisissez une prochaine action sur le score le plus faible.

## Auto-reflexion finale

Avant la restitution, refaites rapidement un cas normal et un cas limite : par exemple un nom valide puis une entree vide ou contenant des caracteres HTML. Ensuite, notez :

- une fonctionnalité que vous pouvez expliquer ;
- une protection que vous pouvez adapter seul ;
- un blocage restant et la prochaine action ;
- l'aide utilisée (aucune, IA, pair ou documentation) et son rôle dans votre démarche ;
- votre niveau de confiance de 1 a 4 pour chaque dimension de la grille.

## Questions de restitution

1. Decrivez le trajet d'un formulaire depuis le navigateur jusqu'a la base puis le retour HTML.
2. Quelles mesures reduisent les risques d'injection SQL, de XSS et de CSRF ?
3. Pourquoi la verification de session ne suffit-elle pas toujours a autoriser une action ?
4. Quelles parties du projet separeriez-vous si l'application grandissait ?
