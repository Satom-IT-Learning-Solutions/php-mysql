#!/usr/bin/env python3

import argparse
import csv
import html
import json
import re
import subprocess
import sys
from pathlib import Path


CHAMP_ETUDIANTS = [
    "etudiant",
    "depot",
    "jalon",
    "blocage",
    "retour_enseignant",
    "prochaine_action",
]
DEPOT_RE = re.compile(r"^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$")
JALON_RE = re.compile(r"^ex-[0-9]{2}$")


def gh_api(endpoint):
    resultat = subprocess.run(
        ["gh", "api", endpoint],
        check=True,
        capture_output=True,
        text=True,
    )
    return json.loads(resultat.stdout)


def charger_etudiants(chemin):
    with chemin.open("r", encoding="utf-8", newline="") as fichier:
        lecteur = csv.DictReader(fichier)
        champs_manquants = set(CHAMP_ETUDIANTS) - set(lecteur.fieldnames or [])
        if champs_manquants:
            raise ValueError(
                "Colonnes manquantes : " + ", ".join(sorted(champs_manquants))
            )

        lignes = []
        for numero, ligne in enumerate(lecteur, start=2):
            depot = ligne["depot"].strip()
            jalon = ligne["jalon"].strip()
            if not DEPOT_RE.fullmatch(depot):
                raise ValueError(
                    f"Ligne {numero} : depot attendu au format proprietaire/repository"
                )
            if not JALON_RE.fullmatch(jalon):
                raise ValueError(
                    f"Ligne {numero} : jalon attendu au format ex-XX"
                )
            lignes.append(ligne)
        return lignes


def lire_derniere_execution(depot, jalon):
    runs = gh_api(
        f"repos/{depot}/actions/runs?per_page=20"
    ).get("workflow_runs", [])

    for run in runs:
        jobs = gh_api(
            f"repos/{depot}/actions/runs/{run['id']}/jobs?per_page=100"
        ).get("jobs", [])

        jalon_present = any(
            job.get("name") == jalon
            for job in jobs
        )
        if not jalon_present:
            continue

        jobs_jalon = [
            job for job in jobs
            if job.get("name") == jalon
        ]
        conclusion = jobs_jalon[0].get("conclusion")
        statut_run = run.get("status")

        if statut_run in ("queued", "in_progress", "waiting", "requested", "pending"):
            etat = "en cours"
        elif conclusion == "success":
            etat = "tests reussis"
        else:
            etat = "revue necessaire"

        date = run.get("updated_at") or run.get("created_at") or ""
        resultat = conclusion or statut_run or "sans resultat"
        return etat, resultat, date

    return "non commence", "aucune execution", ""


def lire_dernier_push(depot):
    repository = gh_api(f"repos/{depot}")
    return repository.get("pushed_at") or repository.get("updated_at") or ""


def construire_lignes(etudiants):
    lignes = []
    for etudiant in etudiants:
        depot = etudiant["depot"].strip()
        jalon = etudiant["jalon"].strip()
        etat, resultat, date_test = lire_derniere_execution(depot, jalon)
        lignes.append({
            "etudiant": etudiant["etudiant"].strip(),
            "depot": depot,
            "jalon": jalon,
            "etat": etat,
            "dernier_resultat": resultat,
            "date_test": date_test,
            "date_derniere_mise_a_jour": lire_dernier_push(depot),
            "blocage": etudiant["blocage"].strip(),
            "retour_enseignant": etudiant["retour_enseignant"].strip(),
            "prochaine_action": etudiant["prochaine_action"].strip(),
        })
    return lignes


def ecrire_csv(chemin, lignes):
    chemin.parent.mkdir(parents=True, exist_ok=True)
    champs = [
        "etudiant", "depot", "jalon", "etat", "dernier_resultat",
        "date_test", "date_derniere_mise_a_jour", "blocage",
        "retour_enseignant", "prochaine_action",
    ]
    with chemin.open("w", encoding="utf-8", newline="") as fichier:
        lecteur = csv.DictWriter(fichier, fieldnames=champs)
        lecteur.writeheader()
        lecteur.writerows(lignes)


def ecrire_html(chemin, lignes):
    chemin.parent.mkdir(parents=True, exist_ok=True)
    colonnes = [
        ("Etudiant", "etudiant"),
        ("Depot", "depot"),
        ("Jalon", "jalon"),
        ("Etat", "etat"),
        ("Dernier resultat", "dernier_resultat"),
        ("Date test", "date_test"),
        ("Derniere mise a jour", "date_derniere_mise_a_jour"),
        ("Blocage", "blocage"),
        ("Retour enseignant", "retour_enseignant"),
        ("Prochaine action", "prochaine_action"),
    ]

    entetes = "".join(
        f"<th>{html.escape(titre)}</th>" for titre, _ in colonnes
    )
    corps = []
    for ligne in lignes:
        cellules = "".join(
            f"<td>{html.escape(str(ligne[champ]))}</td>"
            for _, champ in colonnes
        )
        corps.append(f"<tr>{cellules}</tr>")

    document = (
        "<!doctype html>\n"
        "<html lang=\"fr\"><head><meta charset=\"utf-8\">\n"
        "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n"
        "<title>Suivi des jalons PHP &amp; MySQL</title>\n"
        "<style>body{font-family:sans-serif;margin:2rem}"
        "table{border-collapse:collapse;width:100%}"
        "th,td{border:1px solid #bbb;padding:.5rem;text-align:left}"
        "th{background:#eee}</style></head><body>\n"
        "<h1>Suivi des jalons PHP &amp; MySQL</h1>\n"
        "<table><thead><tr>" + entetes + "</tr></thead><tbody>"
        + "".join(corps)
        + "</tbody></table>\n"
        "</body></html>\n"
    )
    chemin.write_text(document, encoding="utf-8")


def main():
    analyseur = argparse.ArgumentParser(
        description="Genere un rapport de suivi a partir de GitHub Actions."
    )
    analyseur.add_argument(
        "--input",
        type=Path,
        default=Path("suivi/etudiants.csv"),
    )
    analyseur.add_argument(
        "--csv",
        dest="sortie_csv",
        type=Path,
        default=Path("suivi/suivi.csv"),
    )
    analyseur.add_argument(
        "--html",
        dest="sortie_html",
        type=Path,
        default=Path("suivi/suivi.html"),
    )
    arguments = analyseur.parse_args()

    try:
        etudiants = charger_etudiants(arguments.input)
        lignes = construire_lignes(etudiants)
        ecrire_csv(arguments.sortie_csv, lignes)
        ecrire_html(arguments.sortie_html, lignes)
    except (ValueError, subprocess.CalledProcessError, json.JSONDecodeError) as erreur:
        print(f"[ERREUR] Rapport non genere : {erreur}", file=sys.stderr)
        return 1

    print(
        f"[SUIVI] Rapport genere : {arguments.sortie_csv} et "
        f"{arguments.sortie_html}"
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
