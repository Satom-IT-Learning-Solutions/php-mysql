# Suivi des jalons

Ce suivi utilise uniquement les dépôts de la liste fournie, les résultats GitHub Actions associés au jalon demandé et les dates GitHub publiées par l'API.

## Préparer la liste

1. Copiez le fichier `etudiants-exemple.csv` vers `etudiants.csv`.
2. Remplacez les valeurs factices par les dépôts individuels autorisés.
3. Renseignez un fichier par ligne pour chaque couple étudiant/jalon.
4. Ne mettez ni mot de passe, ni jeton, ni donnée personnelle inutile.

L'identifiant du dépôt doit avoir la forme `proprietaire/repository`. Les noms des jalons utilisent la forme commune `ex-02`.

`etudiants.csv` et les rapports générés sont ignorés par Git afin de limiter la diffusion des données locales.

## Vérifier l'accès GitHub

```bash
gh auth status
gh auth refresh -h github.com -s read:org,repo
```

Le compte utilisé doit avoir accès en lecture aux dépôts listés. Ne fournissez aucun jeton au script ou au dépôt. N'utilisez pas un compte enseignant ayant des droits plus larges que nécessaires.

## Générer les rapports

Depuis la racine du dépôt :

```bash
python3 scripts/generer-suivi.py
```

Options :

```bash
python3 scripts/generer-suivi.py \
  --input suivi/etudiants.csv \
  --csv suivi/suivi.csv \
  --html suivi/suivi.html
```

Le script ne clone pas les dépôts et n'exécute aucun fichier provenant des étudiants. Il lit uniquement les métadonnées GitHub, les dernières exécutions Actions et les champs saisis dans le fichier CSV.

## État des jalons

- `non commence` : aucune exécution du jalon trouvée ;
- `en cours` : l'exécution est en attente ou en cours ;
- `tests reussis` : le job portant le nom exact du jalon est concluant ;
- `revue necessaire` : le job a échoué ou doit être examiné.

Ces états soutiennent une discussion. Ils ne remplacent ni une explication orale, ni un débogage, ni une modification surprise de la solution.

## Conservation et droit d'accès

- Expliquez aux étudiants quelles informations sont collectées et pourquoi.
- Limitez l'accès au rapport enseignant aux personnes autorisées.
- Conservez le rapport uniquement pendant la période nécessaire au cours, puis supprimez les fichiers locaux.
- Demandez aux étudiants de faire les push convenus ; hors ligne, utilisez une copie locale analysée dans un cadre de confiance, sans transmettre de secrets.
