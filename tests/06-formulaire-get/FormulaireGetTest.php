<?php

final class FormulaireGetTest extends ExerciceTestCase
{
    protected const EXERCICE = '06-formulaire-get';

    private const LISTE = [
        ['nom' => 'Cahier', 'prix' => 3.2, 'quantite' => 12],
        ['nom' => 'Stylo', 'prix' => 1.5, 'quantite' => 0],
        ['nom' => 'Classeur', 'prix' => 4.9, 'quantite' => 3],
        ['nom' => 'Agenda', 'prix' => 12.0, 'quantite' => 7],
    ];

    private function noms(array $produits): array
    {
        $noms = [];
        foreach ($produits as $produit) {
            $noms[] = $produit['nom'];
        }

        return $noms;
    }

    private function rechercher(string $motCle): array
    {
        $this->exigerFonction('rechercherProduits', 'TODO 2');

        return $this->noms(rechercherProduits(self::LISTE, $motCle));
    }

    public function test_todo2_rechercherProduits_filtre_par_nom(): void
    {
        $observe = $this->rechercher('ca');
        if ($observe === $this->noms(self::LISTE)) {
            $this->todoNonComplete("rechercherProduits(liste, 'ca')", 'TODO 2 : rechercherProduits retourne encore toute la liste', 'parcourez $produits avec foreach et ajoutez au résultat seulement les noms qui contiennent $motCle.');
        }
        $this->verifier(['Cahier'], $observe, "rechercherProduits(liste, 'ca')", 'comparez les noms en minuscules : mb_strtolower sur le nom ET sur le mot-clé, puis str_contains.');
    }

    public function test_todo2_rechercherProduits_ignore_les_majuscules(): void
    {
        $this->verifier(['Classeur'], $this->rechercher('SEUR'), "rechercherProduits(liste, 'SEUR')", 'mettez aussi le mot-clé en minuscules avant de comparer.');
    }

    public function test_todo2_mot_cle_vide_et_aucun_resultat(): void
    {
        $this->verifier([], $this->rechercher('zzz'), "rechercherProduits(liste, 'zzz')", 'si aucun nom ne contient le mot-clé, la fonction retourne une liste vide [].');
        $this->verifier(['Cahier', 'Stylo', 'Classeur', 'Agenda'], $this->rechercher(''), "rechercherProduits(liste, '')", 'un mot-clé vide doit retourner tous les produits : testez ce cas en premier avec if.');
    }

    public function test_todo1_et_3_la_page_filtre_avec_le_parametre_q(): void
    {
        [$html, $variables] = $this->rendrePage('public/index.php', ['q' => '  stylo ']);
        $motCle = $variables['motCle'] ?? null;
        if ($motCle === '') {
            $this->todoNonComplete('la page lit le paramètre q', 'TODO 1 : $motCle reste vide alors que l\'adresse contient ?q=stylo', 'lisez $_GET[\'q\'] avec ?? \'\' et passez le résultat à trim().');
        }
        $this->verifier('stylo', $motCle, '$motCle pour l\'adresse index.php?q=++stylo+', 'utilisez trim() pour retirer les espaces autour du mot-clé.');
        $this->verifierQue(str_contains($html, 'Stylo — 1,50 €') && !str_contains($html, 'Cahier — 3,20 €'), 'la page n\'affiche que les produits trouvés', 'Stylo affiché, Cahier absent de la liste', str_contains($html, 'Cahier — 3,20 €') ? 'Cahier est encore affiché' : 'Stylo est absent', 'TODO 3 : $produits = rechercherProduits(produitsDemo(), $motCle);');
    }

    public function test_todo1_la_page_fonctionne_sans_parametre(): void
    {
        [$html, $variables] = $this->rendrePage('public/index.php');
        $this->verifierQue(array_key_exists('motCle', $variables) && $variables['motCle'] === '' && str_contains($html, 'Agenda — 12,00 €'), 'sans recherche, la page affiche tout', '$motCle vide et la liste complète', 'motCle = ' . self::decrire($variables['motCle'] ?? null), 'sans paramètre q, $_GET[\'q\'] ?? \'\' donne \'\'.');
        [, $variables] = $this->rendrePage('public/index.php', ['q' => 'cahier']);
        $this->verifier('cahier', $variables['motCle'] ?? null, '$motCle pour l\'adresse index.php?q=cahier', 'TODO 1 : lisez la valeur de $_GET[\'q\'].');
    }

    public function test_todo4_message_quand_aucun_produit_ne_correspond(): void
    {
        [$html] = $this->rendrePage('public/index.php', ['q' => '<i>zzz']);
        $attendu = 'Aucun produit ne correspond à « &lt;i&gt;zzz ».';
        $this->verifierQue(str_contains($html, $attendu), 'message quand rien ne correspond', $attendu, self::ligne($html, 'Aucun'), 'utilisez <?php if ($produits === []): ?> ... <?php endif; ?> et affichez le mot-clé avec e().');
    }

    public function test_creation_filtrerParPrixMax(): void
    {
        $this->exigerFonction('filtrerParPrixMax', 'création autonome');
        $this->verifier(['Cahier', 'Stylo'], $this->noms(filtrerParPrixMax(self::LISTE, 3.2)), 'filtrerParPrixMax(liste, 3.2)', 'gardez les produits dont le prix est inférieur ou égal au maximum (3.2 compris).');
        $this->verifier([], $this->noms(filtrerParPrixMax(self::LISTE, 1.0)), 'filtrerParPrixMax(liste, 1.0)', 'si aucun prix ne convient, retournez une liste vide.');
    }

    private static function ligne(string $html, string $repere): string
    {
        $position = strpos($html, $repere);

        return $position === false ? "aucun « $repere » dans la page" : trim((string) strtok(substr($html, $position), "\n"));
    }
}
