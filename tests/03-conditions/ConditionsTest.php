<?php

final class ConditionsTest extends ExerciceTestCase
{
    protected const EXERCICE = '03-conditions';

    private function etat(int $quantite): string
    {
        $this->exigerFonction('etatStock', 'TODO 1');
        $observe = etatStock($quantite);
        if ($observe === '') {
            $this->todoNonComplete("etatStock($quantite)", 'TODO 1 à 3 : etatStock retourne encore ""', 'remplacez return ""; par un if / elseif / else qui retourne un texte dans chaque cas.');
        }

        return $observe;
    }

    public function test_erreur_niveauPrix_considere_50_euros_comme_premium(): void
    {
        $this->exigerFonction('niveauPrix', 'erreur à corriger');
        $this->verifier('Premium', niveauPrix(50), 'niveauPrix(50)', 'la règle dit « à partir de 50 €, 50 € compris » : quel opérateur de comparaison inclut la valeur 50 ?');
        $this->verifier('Standard', niveauPrix(49.99), 'niveauPrix(49.99)', 'un prix inférieur à 50 doit rester « Standard ».');
        $this->verifier('Premium', niveauPrix(80), 'niveauPrix(80)', 'un prix supérieur à 50 doit être « Premium ».');
    }

    public function test_todo1_quantite_nulle_ou_negative_donne_rupture(): void
    {
        $this->verifier('Rupture', $this->etat(0), 'etatStock(0)', 'la première condition doit accepter 0 : utilisez <= plutôt que <.');
        $this->verifier('Rupture', $this->etat(-3), 'etatStock(-3)', 'une quantité négative est aussi une rupture : 0 et moins.');
    }

    public function test_todo2_quantite_de_1_a_5_donne_stock_faible(): void
    {
        $this->verifier('Stock faible', $this->etat(1), 'etatStock(1)', 'vérifiez la condition du elseif et l\'orthographe exacte : "Stock faible".');
        $this->verifier('Stock faible', $this->etat(5), 'etatStock(5)', '5 est une valeur limite : la condition du elseif doit inclure 5 (<=).');
    }

    public function test_todo3_quantite_au_dela_de_5_donne_en_stock(): void
    {
        $this->verifier('En stock', $this->etat(6), 'etatStock(6)', 'le bloc else doit retourner exactement "En stock" : majuscule seulement au E.');
        $this->verifier('En stock', $this->etat(100), 'etatStock(100)', 'toute quantité supérieure à 5 passe par le else.');
    }

    public function test_todo4_la_page_affiche_l_etat_du_stock(): void
    {
        [$html, $variables] = $this->rendrePage('public/index.php');
        $quantite = (int) ($variables['quantite'] ?? 0);
        $attendu = 'État du stock : ' . match (true) {
            $quantite <= 0 => 'Rupture',
            $quantite <= 5 => 'Stock faible',
            default => 'En stock',
        };
        $this->verifierQue(str_contains($html, $attendu), 'la page affiche l\'état du stock', "« $attendu » dans la page", self::ligne($html, 'État'), 'dans public/index.php, ajoutez <?= etatStock($quantite) ?> juste avant </p>.');
    }

    public function test_creation_fraisDePort_gratuits_a_partir_de_50_euros(): void
    {
        $this->exigerFonction('fraisDePort', 'création autonome');
        $this->verifier(4.9, fraisDePort(20.0), 'fraisDePort(20.0)', 'sous 50 €, les frais de port valent 4.9 (un nombre décimal, sans guillemets).');
        $this->verifier(4.9, fraisDePort(49.99), 'fraisDePort(49.99)', '49.99 est juste sous la limite : frais de 4.9.');
        $this->verifier(0.0, fraisDePort(50.0), 'fraisDePort(50.0)', 'à partir de 50 €, 50 compris, la livraison est gratuite : retournez 0.0 (et non 0).');
        $this->verifier(0.0, fraisDePort(120.0), 'fraisDePort(120.0)', 'au-dessus de 50 €, la livraison est gratuite.');
    }

    private static function ligne(string $html, string $repere): string
    {
        $position = strpos($html, $repere);

        return $position === false ? "aucun « $repere » dans la page" : trim((string) strtok(substr($html, $position), "\n"));
    }
}
