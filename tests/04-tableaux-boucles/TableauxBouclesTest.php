<?php

final class TableauxBouclesTest extends ExerciceTestCase
{
    protected const EXERCICE = '04-tableaux-boucles';

    private const LISTE = [
        ['nom' => 'Gomme', 'prix' => 0.8, 'quantite' => 0],
        ['nom' => 'Règle', 'prix' => 2.0, 'quantite' => 4],
        ['nom' => 'Feutre', 'prix' => 1.5, 'quantite' => 0],
        ['nom' => 'Trousse', 'prix' => 6.0, 'quantite' => -2],
    ];

    public function test_todo1_valeurStock_multiplie_prix_et_quantite(): void
    {
        $this->exigerFonction('valeurStock', 'TODO 1');
        $observe = valeurStock(['nom' => 'Cahier', 'prix' => 3.2, 'quantite' => 12]);
        if ($observe === -1.0) {
            $this->todoNonComplete('valeurStock(Cahier : 3.2 € × 12)', 'TODO 1 : valeurStock retourne encore -1.0', 'lisez $produit[\'prix\'] et $produit[\'quantite\'], puis retournez leur produit.');
        }
        $this->verifierNombre(38.4, $observe, 'valeurStock(Cahier : 3.2 € × 12)', 'utilisez les clés exactes \'prix\' et \'quantite\' (sans accent) et l\'opérateur *.');
    }

    public function test_todo1_valeurStock_vaut_zero_sans_stock(): void
    {
        $this->exigerFonction('valeurStock', 'TODO 1');
        $this->verifierNombre(0.0, valeurStock(['nom' => 'Stylo', 'prix' => 1.5, 'quantite' => 0]), 'valeurStock(Stylo : quantité 0)', 'une quantité nulle donne une valeur de 0.0.');
        $this->verifierNombre(0.0, valeurStock(['nom' => 'Trousse', 'prix' => 6.0, 'quantite' => -2]), 'valeurStock(Trousse : quantité -2)', 'une quantité négative ne doit pas donner une valeur négative : testez d\'abord $produit[\'quantite\'] <= 0.');
    }

    public function test_todo2_compterRuptures_compte_les_quantites_nulles_ou_negatives(): void
    {
        $this->exigerFonction('compterRuptures', 'TODO 2');
        $observe = compterRuptures(self::LISTE);
        if ($observe === -1) {
            $this->todoNonComplete('compterRuptures(liste de 4 produits)', 'TODO 2 : compterRuptures retourne encore -1', 'créez $compteur = 0; avant le foreach et retournez-le après.');
        }
        $this->verifier(3, $observe, 'compterRuptures(Gomme 0, Règle 4, Feutre 0, Trousse -2)', 'dans le foreach, testez $produit[\'quantite\'] <= 0 et ajoutez 1 au compteur.');
    }

    public function test_todo2_compterRuptures_d_une_liste_vide_vaut_zero(): void
    {
        $this->exigerFonction('compterRuptures', 'TODO 2');
        $this->verifier(0, compterRuptures([]), 'compterRuptures([])', 'une liste vide ne contient aucune rupture : le compteur doit partir de 0.');
    }

    public function test_todo3_et_4_la_page_liste_tous_les_produits(): void
    {
        [$html, $variables] = $this->rendrePage('public/index.php');
        $produits = $variables['produits'] ?? [];
        if ($produits === []) {
            $this->todoNonComplete('la page liste tous les produits', 'TODO 3 : $produits est encore une liste vide', 'écrivez $produits = produitsDemo();');
        }
        if (str_contains($html, '<li></li>')) {
            $this->todoNonComplete('la page liste tous les produits', 'TODO 4 : les balises <li> sont encore vides', 'affichez $produit[\'nom\'] dans le <li> avec <?= ... ?>.');
        }
        foreach ($produits as $produit) {
            $prix = number_format((float) $produit['prix'], 2, ',', ' ') . ' €';
            $attendu = $produit['nom'] . ' — ' . $prix;
            $this->verifierQue(str_contains($html, $attendu), 'la page affiche « ' . $produit['nom'] . ' »', "« $attendu » dans un <li>", self::ligne($html, (string) $produit['nom']), 'dans le <li>, affichez le nom, puis « — », puis formaterPrix($produit[\'prix\']).');
        }
        $this->verifierQue(str_contains($html, 'Stylo — 1,50 € — Rupture'), 'chaque ligne affiche l\'état du stock', '« Stylo — 1,50 € — Rupture »', self::ligne($html, 'Stylo'), 'ajoutez « — » puis etatStock($produit[\'quantite\']) à la fin du <li>.');
    }

    public function test_creation_valeurTotale_additionne_les_valeurs_de_stock(): void
    {
        $this->exigerFonction('valeurTotale', 'création autonome');
        $this->verifierNombre(8.0, valeurTotale(self::LISTE), 'valeurTotale(Gomme, Règle, Feutre, Trousse)', 'additionnez valeurStock($produit) pour chaque produit : seule la Règle (2.0 × 4) compte ici.');
        $this->verifierNombre(0.0, valeurTotale([]), 'valeurTotale([])', 'pour une liste vide, le total doit partir de 0.0.');
    }

    private static function ligne(string $html, string $repere): string
    {
        $position = strpos($html, $repere);

        return $position === false ? "aucun « $repere » dans la page" : trim((string) strtok(substr($html, $position), "\n"));
    }
}
