<?php

final class RequetesSqlTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '09-requetes-sql';

    /** Exécute une requête de l'exercice sur le catalogue de référence et retourne ses lignes. */
    private function resultat(string $fichier, string $todo): array
    {
        $this->chargerCatalogueDeReference();

        return $this->executerFichierExercice("sql/requetes/$fichier", $todo) ?? [];
    }

    private static function enTexte(array $lignes): array
    {
        $texte = [];
        foreach ($lignes as $ligne) {
            $texte[] = implode(' | ', array_map('strval', $ligne));
        }

        return $texte;
    }

    public function test_todo1_produits_a_moins_de_5_euros_tries_par_prix(): void
    {
        $lignes = $this->resultat('02-moins-de-5-euros.sql', 'TODO 1');
        $this->verifier(
            ['Stylo | 1.50', '<b>Feutre</b> fluo | 2.00', 'Cahier | 3.20', 'Classeur | 4.90'],
            self::enTexte($lignes),
            'résultat de 02-moins-de-5-euros.sql (nom | prix)',
            'filtrez avec WHERE prix < 5, puis triez avec ORDER BY prix ASC ; sélectionnez seulement nom et prix.'
        );
    }

    public function test_todo2_noms_contenant_er_par_ordre_alphabetique(): void
    {
        $lignes = $this->resultat('03-noms-contenant-er.sql', 'TODO 2');
        $this->verifier(
            ['Cahier', 'Classeur'],
            self::enTexte($lignes),
            'résultat de 03-noms-contenant-er.sql',
            'LIKE \'%er%\' trouve « er » n\'importe où dans le nom ; ajoutez ORDER BY nom.'
        );
    }

    public function test_todo3_nombre_de_produits(): void
    {
        $lignes = $this->resultat('04-nombre-de-produits.sql', 'TODO 3');
        $this->verifier(['nombre' => '5'], array_map('strval', $lignes[0] ?? []), 'résultat de 04-nombre-de-produits.sql', 'utilisez COUNT(*) AS nombre, sans WHERE.');
    }

    public function test_todo4_valeur_totale_du_stock(): void
    {
        $lignes = $this->resultat('05-valeur-du-stock.sql', 'TODO 4');
        $this->verifier(['valeur' => '187.1000'], array_map('strval', $lignes[0] ?? []), 'résultat de 05-valeur-du-stock.sql', 'SUM(prix * quantite) AS valeur : la multiplication se fait ligne par ligne, puis SUM additionne.');
    }

    public function test_creation_trois_produits_les_moins_chers(): void
    {
        $lignes = $this->resultat('06-trois-moins-chers.sql', 'création autonome');
        $this->verifier(
            ['Stylo | 1.50', '<b>Feutre</b> fluo | 2.00', 'Cahier | 3.20'],
            self::enTexte($lignes),
            'résultat de 06-trois-moins-chers.sql (nom | prix)',
            'triez du moins cher au plus cher, puis gardez seulement les premières lignes avec LIMIT.'
        );
    }
}
