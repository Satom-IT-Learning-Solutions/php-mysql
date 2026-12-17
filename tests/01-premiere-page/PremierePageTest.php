<?php

final class PremierePageTest extends ExerciceTestCase
{
    protected const EXERCICE = '01-premiere-page';

    private function page(): array
    {
        return $this->rendrePage('public/index.php');
    }

    public function test_todo1_la_variable_nomProduit_contient_un_nom(): void
    {
        [, $variables] = $this->page();
        $nom = $variables['nomProduit'] ?? null;
        if ($nom === '') {
            $this->todoNonComplete('$nomProduit contient un nom', 'TODO 1 : $nomProduit est encore vide', 'écrivez un nom entre les guillemets : $nomProduit = "Cahier";');
        }
        $this->verifierQue(is_string($nom) && trim($nom) !== '', '$nomProduit contient un nom', 'un texte non vide, par exemple "Cahier"', self::decrire($nom), 'gardez les guillemets autour du nom.');
    }

    public function test_todo2_la_variable_prix_contient_un_nombre_positif(): void
    {
        [, $variables] = $this->page();
        $prix = $variables['prix'] ?? null;
        if ($prix === 0) {
            $this->todoNonComplete('$prix contient un nombre positif', 'TODO 2 : $prix vaut encore 0', 'remplacez 0 par un prix, par exemple 3.2 (sans guillemets).');
        }
        $this->verifierQue((is_float($prix) || is_int($prix)) && $prix > 0, '$prix contient un nombre positif', 'un nombre supérieur à 0, écrit sans guillemets', self::decrire($prix), 'un prix entre guillemets est un texte, pas un nombre : retirez les guillemets.');
    }

    public function test_todo3_le_titre_h2_affiche_le_nom_du_produit(): void
    {
        [$html, $variables] = $this->page();
        $nom = (string) ($variables['nomProduit'] ?? '');
        if (str_contains($html, '<h2></h2>')) {
            $this->todoNonComplete('le titre h2 affiche le nom du produit', 'TODO 3 : la balise <h2> est encore vide', 'copiez la forme de la ligne du <h1> en remplaçant $nomBoutique par $nomProduit.');
        }
        $this->verifierQue($nom !== '' && str_contains($html, "<h2>$nom</h2>"), 'le titre h2 affiche le nom du produit', "<h2>$nom</h2> dans la page", self::extrait($html, '<h2>'), 'vérifiez la balise courte <?= $nomProduit ?> entre <h2> et </h2>.');
    }

    public function test_todo4_le_paragraphe_affiche_le_prix(): void
    {
        [$html, $variables] = $this->page();
        $prix = (string) ($variables['prix'] ?? '');
        if (str_contains($html, '<p>Prix : </p>')) {
            $this->todoNonComplete('le paragraphe affiche le prix', 'TODO 4 : rien n\'est affiché après « Prix : »', 'ajoutez <?= $prix ?> juste avant </p>.');
        }
        $this->verifierQue(str_contains($html, "Prix : $prix"), 'le paragraphe affiche le prix', "« Prix : $prix » dans la page", self::extrait($html, 'Prix'), 'vérifiez le nom de la variable : $prix, en minuscules.');
    }

    public function test_creation_la_page_affiche_la_quantite_en_stock(): void
    {
        [$html, $variables] = $this->page();
        if (!array_key_exists('quantite', $variables)) {
            $this->todoNonComplete('la page affiche la quantité en stock', 'création autonome : la variable $quantite n\'existe pas encore', 'créez $quantite en haut du fichier, avec un nombre entier sans guillemets.');
        }
        $quantite = $variables['quantite'];
        $this->verifierQue(is_int($quantite) && $quantite >= 0, '$quantite contient un nombre entier', 'un nombre entier positif ou nul, sans guillemets ni point', self::decrire($quantite), 'un nombre entier s\'écrit sans point : 12, pas 12.0 ni "12".');
        $this->verifierQue(str_contains($html, "Quantité en stock : $quantite"), 'la page affiche la quantité en stock', "« Quantité en stock : $quantite » dans la page", self::extrait($html, 'Quantit'), 'recopiez exactement le libellé « Quantité en stock : » (avec l\'accent), suivi de la valeur.');
    }

    private static function extrait(string $html, string $repere): string
    {
        $position = strpos($html, $repere);
        if ($position === false) {
            return "aucun « $repere » dans la page";
        }
        $ligne = strtok(substr($html, $position), "\n");

        return trim((string) $ligne);
    }
}
