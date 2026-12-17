# Piloter et ameliorer les exercices

Ce pilote sert a tester le parcours avec un petit groupe avant de convertir les exercices restants. Il ne mesure pas la valeur d'un etudiant : il permet d'ameliorer les consignes, les indices et les messages de test.

## Public du pilote

- Recrutez un petit groupe representatif, par exemple 4 a 8 personnes.
- Faites tester les trois surfaces suivantes :
  1. [Exercice 2 - bases PHP](02-bases-php.md), avec `ex-02` et `./tests/check-ex-02.sh`.
  2. [Exercice 4 - MySQL](04-mysql.md), avec les operations SQL normales et leurs cas limites.
  3. [Exercice 5 - PDO/CRUD](05-pdo-crud.md), avec validation, requetes preparees et XSS.
- Prenez 60 a 90 minutes pour les bases PHP, puis une periode distincte pour SQL et une autre pour PDO/CRUD.

## Avant la session

1. Expliquez que les observations servent a modifier le cours, pas a noter les participants.
2. Utilisez des identifiants anonymes tels que `P01`, `P02` ou `P03`.
3. Ne relevez ni nom complet, ni adresse electronique, ni mot de passe, ni requete contenant une vraie donne personnelle.
4. Confirmez que chaque participant sait declarer toute aide utilisee (IA, pair ou documentation).
5. Preparez les environnements PHP/MySQL localement. Ne donnez pas au pilote des identifiants personnels ou des secrets.

## Pendant la session

Pour chaque exercice, demandez au participant de suivre cette sequence :

1. Lire la prediction et la consigne avant d'executer.
2. Executer le starter ou la requete.
3. Noter ou expliquer le premier blocage rencontre.
4. Lire un indice uniquement apres avoir cherche une piste.
5. Corriger ou expliquer la correction realisee.
6. Ajouter un cas limite et expliquer pourquoi il est utile.
7. Compléter le billet de sortie.

Relevez les faits suivants dans [suivi/pilote-observations-exemple.csv](../suivi/pilote-observations-exemple.csv) :

- l'identifiant anonyme ;
- le jalon teste ;
- la premiere erreur ou demande d'aide ;
- le message de test affiche ;
- si l'indice a permis une prochaine action ;
- la difficulte de comprehension ;
- la modification apportée aux consignes ou aux tests ;
- la prochaine action retenue.

## Verifier les erreurs frequentes

Classez chaque observation dans une seule categorie :

| Categorie | Exemple | Regle d'ajustement |
|---|---|---|
| Consigne | une action reste ambigue | reformuler sans donner la solution |
| Environnement | PHP, MySQL ou XAMPP ne demarre pas | ajouter une verification ou une erreur frequente |
| Syntaxe | point-virgule, `$`, guillemets ou requete SQL | ajouter une piste courte a la sortie du test |
| Logique | quantite negative, cas vide, filtre incorrect | ajouter un cas limite au starter ou au test |
| Feedback | le message ne conduit pas a une action | rendre l'attendu, l'observe et la prochaine piste plus explicites |
| Transfert | l'etudiant obtient le test vert sans expliquer | ajouter une question de cas limite ou une modification surprise |

## Criteres d'ajustement

Avant de modifier un exercice :

- chercher au moins deux occurrences du meme blocage avant d'etendre la consigne ;
- distinguer un blocage environnemental d'un blocage de notion ;
- conserver un defaut de depart verifiable et sans erreur fatale ;
- ajouter une piste progressive avant une reponse complete ;
- verifier qu'un nouveau cas limite reste observable avec une commande locale.

Le pilote est termine pour une version quand :

- les exercices representatifs peuvent etre executes sans blocage environnemental recurrent ;
- les messages indiquent une prochaine action sans exposer une solution complete ;
- au moins une correction est reussie apres modification surprise ;
- les participants peuvent expliquer le choix et distinguer PHP, SQL, validation et echappement ;
- les temps de maintenance locale des tests restent acceptables pour l'enseignant.

## Apres chaque session

1. Exportez ou recopiez seulement les observations utiles.
2. Affectez une priorite : bloquant, recurrent, ponctuel ou hors perimetre.
3. Modifiez une seule partie du parcours a la fois.
4. Relancez les deux ou trois participants les plus touches par le changement.
5. Documentez la modification, sa raison et le controle realise.
6. Supprimez les fichiers locaux contenant des observations lorsque leur duree de conservation est terminee.

Ne convertissez pas tous les exercices tant que ces controles n'ont pas ete repetes sur les trois surfaces representatives.
