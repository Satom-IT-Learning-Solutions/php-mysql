# Questionnaire de positionnement PHP & MySQL

Ce questionnaire aide a choisir les notions a revoir avant ou pendant le parcours. Il ne note pas la valeur d'un etudiant : repondez sans aide et choisissez « Je ne sais pas encore » si necessaire.

## Indiquez votre confiance

Pour guider vos revisions, indiquez votre niveau sans modifier votre score :

| Theme | 1 - Je ne sais pas encore | 2 - J'ai besoin d'aide | 3 - Je peux faire avec un rappel | 4 - Je peux expliquer |
|---|---|---|---|---|
| HTML et fonctionnement Web | [ ] | [ ] | [ ] | [ ] |
| Variables, conditions et boucles PHP | [ ] | [ ] | [ ] | [ ] |
| Formulaires et echappement | [ ] | [ ] | [ ] | [ ] |
| Tables, clefs et SQL | [ ] | [ ] | [ ] | [ ] |
| PDO et requetes preparees | [ ] | [ ] | [ ] | [ ] |
| Sessions et mots de passe | [ ] | [ ] | [ ] | [ ] |

Cette indication est personnelle : elle sert a choisir les notions a revoir, pas a attribuer une note.

## Tache pratique courte

Sans copier une correction :

1. Ecrivez en PHP trois valeurs : un nombre entier, un prix decimal et un booleen.
2. Utilisez une condition pour afficher « stock disponible » uniquement si la quantite est strictement positive.
3. Ecrivez une requete SQL qui selectionne les produits dont le prix est superieur ou egal a 10, tries du plus cher au moins cher.

Verifiez par vous-meme :

- [ ] Chaque valeur a un type adapte.
- [ ] La condition utilise `> 0`.
- [ ] La requete utilise `WHERE` et `ORDER BY`.
- [ ] Vous pouvez expliquer une ligne de chaque reponse.

## Questions

**1. Quel est le role principal de HTML ?**

- A. Gerer une base de donnees
- B. Structurer le contenu d'une page
- C. Executer du code cote serveur
- D. Mettre en forme les couleurs

**2. Que se passe-t-il quand le navigateur demande une page PHP a un serveur configure ?**

- A. Le navigateur execute le PHP directement
- B. Le serveur execute PHP et renvoie une reponse, souvent HTML
- C. MySQL transforme le PHP en CSS
- D. Le fichier PHP est toujours telecharge tel quel

**3. Quelle syntaxe declare une variable PHP ?**

- A. `nom = "Ada";`
- B. `$nom = "Ada";`
- C. `var nom := "Ada";`
- D. `#nom = "Ada";`

**4. Quel type correspond a `true` ou `false` ?**

- A. Chaine
- B. Entier
- C. Booleen
- D. Tableau

**5. Quelle structure permet de choisir entre plusieurs comportements selon une condition ?**

- A. `if / elseif / else`
- B. `foreach`
- C. `echo`
- D. `include`

**6. Quelle boucle convient bien pour parcourir chaque element d'un tableau ?**

- A. `foreach`
- B. `switch`
- C. `try`
- D. `return`

**7. A quoi sert principalement une fonction ?**

- A. A repeter du code sans le regrouper
- B. A regrouper une operation reutilisable avec des parametres et eventuellement un resultat
- C. A creer une table SQL
- D. A demarrer Apache

**8. Que permet un tableau associatif PHP ?**

- A. Relier une valeur a une cle nommee
- B. Creer automatiquement une table MySQL
- C. Envoyer une requete HTTP
- D. Remplacer une fonction

**9. Quelle superglobale contient les champs d'un formulaire envoye en POST ?**

- A. `$_GET`
- B. `$_POST`
- C. `$_SESSION`
- D. `$_SERVER["SQL"]`

**10. Pourquoi valider un formulaire cote serveur ?**

- A. Parce que le navigateur peut etre contourne ou envoyer des donnees inattendues
- B. Pour rendre la page plus coloree
- C. Pour remplacer HTML
- D. Parce que POST valide automatiquement tous les champs

**11. A quoi sert `htmlspecialchars()` lors de l'affichage d'une valeur dans du HTML ?**

- A. A chiffrer le mot de passe
- B. A echapper les caracteres speciaux HTML
- C. A creer un utilisateur MySQL
- D. A valider une adresse courriel

**12. Que represente une table dans une base relationnelle ?**

- A. Un ensemble structure de lignes et de colonnes
- B. Une page HTML
- C. Une session PHP
- D. Un fichier CSS

**13. Quel est le role d'une cle primaire ?**

- A. Identifier de maniere unique chaque ligne
- B. Trier automatiquement toutes les tables
- C. Chiffrer la base
- D. Stocker uniquement des mots de passe

**14. Quelle instruction SQL lit des lignes ?**

- A. `SELECT`
- B. `INSERT`
- C. `DELETE`
- D. `CREATE`

**15. Quel risque presente `DELETE FROM produits;` sans condition ?**

- A. Il peut supprimer toutes les lignes de la table
- B. Il supprime uniquement la premiere ligne
- C. Il affiche la table
- D. Il ajoute un produit

**16. Quelle interface PHP est utilisee dans ce parcours pour acceder a MySQL ?**

- A. PDO
- B. CSS
- C. DOM
- D. FTP

**17. Comment transmettre une valeur utilisateur a une requete PDO ?**

- A. En concatenant directement le texte utilisateur dans SQL
- B. Avec une requete preparee et des parametres
- C. En renommant le champ HTML
- D. En l'ajoutant dans un commentaire SQL

**18. A quoi sert `password_hash()` ?**

- A. A enregistrer un mot de passe en clair
- B. A produire un hachage adapte au stockage d'un mot de passe
- C. A recuperer le mot de passe original
- D. A ouvrir une session MySQL

**19. Que faut-il faire pour utiliser les sessions PHP ?**

- A. Appeler `session_start()` avant d'envoyer du contenu
- B. Creer une table CSS
- C. Appeler `session_end()` a chaque page
- D. Placer toutes les valeurs dans l'URL

**20. Quelle affirmation sur POST est correcte ?**

- A. POST chiffre automatiquement les donnees
- B. POST ne chiffre pas les donnees ; HTTPS protege le transport
- C. POST rend toute requete SQL sure
- D. POST remplace la validation serveur

## Reponses et explications

| Question | Reponse | Pourquoi |
|---:|:---:|---|
| 1 | B | HTML structure le contenu ; CSS le presente. |
| 2 | B | Le serveur execute PHP avant de renvoyer sa reponse. |
| 3 | B | Les variables PHP commencent par `$`. |
| 4 | C | Un booleen vaut `true` ou `false`. |
| 5 | A | `if`, `elseif` et `else` conditionnent l'execution. |
| 6 | A | `foreach` parcourt directement les elements d'un tableau. |
| 7 | B | Une fonction encapsule une operation reutilisable. |
| 8 | A | Les tableaux associatifs utilisent des cles nommees. |
| 9 | B | Les donnees de formulaire POST sont dans `$_POST`. |
| 10 | A | Le serveur doit traiter toute entree comme non fiable. |
| 11 | B | L'echappement evite qu'une valeur soit interpretee comme du balisage HTML. |
| 12 | A | Une table organise les donnees en lignes et colonnes. |
| 13 | A | La cle primaire distingue chaque ligne. |
| 14 | A | `SELECT` lit les donnees. |
| 15 | A | Sans `WHERE`, toutes les lignes sont ciblees. |
| 16 | A | PDO fournit une interface d'acces aux bases de donnees depuis PHP. |
| 17 | B | Les parametres separent les donnees de la commande SQL. |
| 18 | B | Le hachage est concu pour le stockage ; on le verifie avec `password_verify()`. |
| 19 | A | `session_start()` initialise ou reprend la session avant toute sortie. |
| 20 | B | POST ne chiffre rien a lui seul ; TLS/HTTPS protege le transport. |

## Interpretez votre resultat

Comptez une bonne reponse par question ; les questions laissees sans reponse ne sont pas penalisees.

- **0-7 :** consolidez les bases Web et logique. Reprenez les exercices 0, 1 et 2 lentement, puis refaites les questions 1 a 8.
- **8-13 :** vous avez des reperes, mais certains fondamentaux restent a pratiquer. Faites les exercices 0 a 4 et ciblez les chapitres correspondant aux questions ratees.
- **14-17 :** commencez le parcours complet ; passez plus de temps sur formulaires, SQL et PDO si les questions 9 a 17 vous ont pose probleme.
- **18-20 :** vous pouvez avancer rapidement sur les bases, mais faites les exercices pratiques et les questions de reflexion ; le questionnaire ne mesure pas votre capacite a programmer une application.

### Pistes par sujet

- **1-2 :** exercice 0 et premiere partie de l'exercice 1.
- **3-8 :** exercice 2 et les lecons W3Schools sur variables, conditions, boucles, fonctions et tableaux.
- **9-11, 20 :** exercice 3 ; revoir GET/POST, validation et echappement.
- **12-15 :** exercice 4 ; pratiquer les requetes SQL sur des donnees de test.
- **16-17 :** exercice 5 ; revoir PDO et les requetes preparees.
- **18-19 :** exercice 6 ; revoir hachage de mots de passe et sessions.
- **Questions ratees dans plusieurs themes :** refaire les exemples sans copier-coller, puis expliquer a voix haute ce que fait chaque etape.

## Reflexion personnelle

1. Quelle notion vous semble deja familiere ? Donnez un exemple.
2. Quelle notion devez-vous travailler en premier, et comment saurez-vous que vous l'avez comprise ?
3. Quel message d'erreur ou quelle manipulation vous intimide le plus ?
4. Refaites le questionnaire apres le parcours et comparez vos reponses, pas seulement votre score.
