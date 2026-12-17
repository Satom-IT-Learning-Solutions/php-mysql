<?php

final class ModifierSqlTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '10-modifier-sql';

    private const REFERENCE = [
        '1 | Cahier | 3.20 | 12',
        '2 | Stylo | 1.50 | 0',
        '3 | Classeur | 4.90 | 3',
        '4 | Agenda | 12.00 | 7',
        '5 | <b>Feutre</b> fluo | 2.00 | 25',
    ];

    private function tableApres(string $fichier, string $todo): array
    {
        $this->chargerCatalogueDeReference();
        $this->executerFichierExercice($fichier, $todo);
        $texte = [];
        foreach ($this->produits() as $ligne) {
            $texte[] = implode(' | ', array_map('strval', $ligne));
        }

        return $texte;
    }

    private static function avec(array $remplacements): array
    {
        $attendu = self::REFERENCE;
        foreach ($remplacements as $index => $ligne) {
            if ($ligne === null) {
                unset($attendu[$index]);
            } else {
                $attendu[$index] = $ligne;
            }
        }

        return array_values($attendu);
    }

    public function test_todo1_seul_le_stylo_est_reapprovisionne(): void
    {
        $this->verifier(
            self::avec([1 => '2 | Stylo | 1.50 | 20']),
            $this->tableApres('sql/requetes/07-reapprovisionner-stylo.sql', 'TODO 1'),
            'table produits après 07-reapprovisionner-stylo.sql (id | nom | prix | quantite)',
            'UPDATE produits SET quantite = 20 WHERE id = 2 : sans WHERE, toutes les lignes changent.'
        );
    }

    public function test_todo2_seul_le_classeur_est_supprime(): void
    {
        $this->verifier(
            self::avec([2 => null]),
            $this->tableApres('sql/requetes/08-supprimer-classeur.sql', 'TODO 2'),
            'table produits après 08-supprimer-classeur.sql',
            'DELETE FROM produits WHERE id = 3 : vérifiez d\'abord la ligne visée avec un SELECT ... WHERE id = 3.'
        );
    }

    public function test_todo3_le_bug_ne_modifie_que_le_cahier(): void
    {
        $this->verifier(
            self::avec([0 => '1 | Cahier | 3.50 | 12']),
            $this->tableApres('sql/bug-a-corriger.sql', 'TODO 3'),
            'table produits après bug-a-corriger.sql',
            'la requête modifie trop de lignes : à quelle clause confie-t-on le choix des lignes à modifier ?'
        );
    }

    public function test_creation_l_agenda_est_solde_de_10_pourcent(): void
    {
        $this->verifier(
            self::avec([3 => '4 | Agenda | 10.80 | 7']),
            $this->tableApres('sql/requetes/09-solder-agenda.sql', 'création autonome'),
            'table produits après 09-solder-agenda.sql',
            'un prix baissé de 10 % vaut prix * 0.9 ; la requête doit fonctionner sans écrire 10.80 à la main.'
        );
    }
}
