<?php

final class FonctionsTest extends ExerciceTestCase
{
    protected const EXERCICE = '02-fonctions';

    private function formater(float $prix): string
    {
        $this->exigerFonction('formaterPrix', 'TODO 1');
        $resultat = formaterPrix($prix);
        if ($resultat === '') {
            $this->todoNonComplete("formaterPrix($prix)", 'TODO 1 : formaterPrix retourne encore ""', 'remplacez "" par un appel à number_format($prix, 2, ...).');
        }

        return $resultat;
    }

    public function test_todo1_formaterPrix_affiche_deux_decimales_et_une_virgule(): void
    {
        $observe = $this->formater(3.2);
        $this->verifierQue(str_starts_with($observe, '3,20'), 'formaterPrix(3.2) commence par "3,20"', '"3,20" au début du texte', self::decrire($observe), 'vérifiez les 2e et 3e arguments de number_format : 2 décimales, puis "," comme séparateur décimal.');
    }

    public function test_todo1_formaterPrix_separe_les_milliers_par_une_espace(): void
    {
        $observe = $this->formater(1234.5);
        $this->verifierQue(str_starts_with($observe, '1 234,50'), 'formaterPrix(1234.5) commence par "1 234,50"', '"1 234,50" au début du texte', self::decrire($observe), 'le 4e argument de number_format est le séparateur des milliers : une espace " ".');
    }

    public function test_todo2_formaterPrix_ajoute_le_symbole_euro(): void
    {
        $this->verifier('3,20 €', $this->formater(3.2), 'formaterPrix(3.2)', 'collez " €" à la fin avec l\'opérateur . (point), sans oublier l\'espace avant €.');
    }

    public function test_todo2_formaterPrix_arrondit_et_gere_zero(): void
    {
        $this->verifier('0,00 €', $this->formater(0), 'formaterPrix(0)', 'number_format ajoute lui-même les décimales manquantes : vérifiez que vous lui passez bien 2.');
        $this->verifier('3,46 €', $this->formater(3.456), 'formaterPrix(3.456)', 'number_format arrondit à 2 décimales : n\'ajoutez pas d\'autre calcul.');
    }

    public function test_todo3_la_page_affiche_le_prix_formate(): void
    {
        [$html, $variables] = $this->rendrePage('public/index.php');
        $attendu = 'Prix : ' . number_format((float) ($variables['prix'] ?? 0), 2, ',', ' ') . ' €';
        $this->verifierQue(str_contains($html, $attendu), 'la page affiche le prix formaté', "« $attendu » dans la page", self::ligne($html, 'Prix'), 'dans public/index.php, remplacez <?= $prix ?> par <?= formaterPrix($prix) ?>.');
    }

    public function test_creation_libelleProduit_assemble_le_nom_et_le_prix(): void
    {
        $this->exigerFonction('libelleProduit', 'création autonome');
        $this->verifier('Cahier : 3,20 €', libelleProduit('Cahier', 3.2), 'libelleProduit("Cahier", 3.2)', 'réutilisez formaterPrix dans libelleProduit plutôt que de refaire le calcul ; vérifiez « : » entouré d\'espaces.');
        $this->verifier('Agenda : 12,00 €', libelleProduit('Agenda', 12), 'libelleProduit("Agenda", 12)', 'le nom reçu en paramètre doit apparaître tel quel au début du texte.');
    }

    private static function ligne(string $html, string $repere): string
    {
        $position = strpos($html, $repere);

        return $position === false ? "aucun « $repere » dans la page" : trim((string) strtok(substr($html, $position), "\n"));
    }
}
