import importlib.util
import tempfile
import unittest
from pathlib import Path
from unittest.mock import patch


SCRIPT = Path(__file__).parents[1] / "scripts" / "generer-suivi.py"
SPEC = importlib.util.spec_from_file_location("generer_suivi", SCRIPT)
MODULE = importlib.util.module_from_spec(SPEC)
SPEC.loader.exec_module(MODULE)


class GenererSuiviTests(unittest.TestCase):
    def test_charger_etudiants_refuse_un_depot_invalide(self):
        with tempfile.TemporaryDirectory() as dossier:
            chemin = Path(dossier) / "etudiants.csv"
            chemin.write_text(
                "etudiant,depot,jalon,blocage,retour_enseignant,prochaine_action\n"
                "Alice,DepotSansSlash,ex-02,,,",
                encoding="utf-8",
            )
            with self.assertRaises(ValueError):
                MODULE.charger_etudiants(chemin)

    def test_jalon_sans_execution_reste_non_commence(self):
        with patch.object(MODULE, "gh_api", return_value={"workflow_runs": []}):
            etat, resultat, date = MODULE.lire_derniere_execution(
                "proprietaire/repository", "ex-02"
            )
        self.assertEqual(etat, "non commence")
        self.assertEqual(resultat, "aucune execution")
        self.assertEqual(date, "")

    def test_jalon_reussi_affiche_tests_reussis(self):
        runs = {
            "workflow_runs": [
                {"id": 42, "status": "completed", "updated_at": "2026-12-17T10:00:00Z"}
            ]
        }
        jobs = {
            "jobs": [
                {"name": "ex-02", "conclusion": "success"}
            ]
        }

        def fausse_api(endpoint):
            if "runs/42/jobs" in endpoint:
                return jobs
            return runs

        with patch.object(MODULE, "gh_api", side_effect=fausse_api):
            etat, resultat, date = MODULE.lire_derniere_execution(
                "proprietaire/repository", "ex-02"
            )
        self.assertEqual(etat, "tests reussis")
        self.assertEqual(resultat, "success")
        self.assertEqual(date, "2026-12-17T10:00:00Z")

    def test_html_echappe_les_contenus_csv(self):
        with tempfile.TemporaryDirectory() as dossier:
            chemin = Path(dossier) / "rapport.html"
            MODULE.ecrire_html(chemin, [{
                "etudiant": "<Alice>",
                "depot": "proprietaire/repo",
                "jalon": "ex-02",
                "etat": "en cours",
                "dernier_resultat": "in_progress",
                "date_test": "",
                "date_derniere_mise_a_jour": "",
                "blocage": "<script>",
                "retour_enseignant": "",
                "prochaine_action": "",
            }])
            document = chemin.read_text(encoding="utf-8")
        self.assertIn("&lt;Alice&gt;", document)
        self.assertIn("&lt;script&gt;", document)


if __name__ == "__main__":
    unittest.main()
