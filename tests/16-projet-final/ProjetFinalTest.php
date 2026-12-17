<?php

final class ProjetFinalTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '16-projet-final';

    private const FICHIER = 'bibliotheque/src/bibliotheque.php';

    private function chargerLivres(): void
    {
        $this->executerFichier(dirname(__DIR__) . '/donnees/livres.sql', 'tests/donnees/livres.sql');
    }

    private function fonction(string $nom): void
    {
        $this->exigerFonction($nom, 'contrat technique', self::FICHIER);
    }

    private static function titres(array $livres): array
    {
        $titres = [];
        foreach ($livres as $livre) {
            $titres[] = $livre['titre'] ?? '(pas de clé titre)';
        }

        return $titres;
    }

    public function test_schema_cree_la_table_livres(): void
    {
        $this->executerFichierExercice('bibliotheque/sql/schema.sql', 'contrat technique');
        $colonnes = $this->pdo->query(
            "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = '" . self::BASE_TEST . "' AND TABLE_NAME = 'livres' ORDER BY ORDINAL_POSITION"
        )->fetchAll();
        $observe = [];
        foreach ($colonnes as $colonne) {
            $observe[] = strtolower($colonne['COLUMN_NAME'] . ' ' . $colonne['COLUMN_TYPE'] . ' ' . ($colonne['IS_NULLABLE'] === 'NO' ? 'not null' : 'null'));
        }
        if ($observe === []) {
            $this->todoNonComplete('la table livres existe', 'schema.sql ne crée pas encore la table livres', 'reprenez la forme de la table produits (exercice 08).');
        }
        $this->verifier(['id int not null', 'titre varchar(150) not null', 'auteur varchar(100) not null', 'annee int not null'], $observe, 'colonnes de la table livres (nom type obligatoire)', 'respectez les noms, types et l\'ordre du contrat technique.');
    }

    public function test_validerLivre_accepte_un_livre_valide(): void
    {
        $this->fonction('validerLivre');
        $this->verifier([], validerLivre(['titre' => 'Bel-Ami', 'auteur' => 'Guy de Maupassant', 'annee' => '1885']), 'validerLivre(Bel-Ami, Maupassant, 1885)', 'un livre valide ne doit produire aucune erreur.');
    }

    public function test_validerLivre_refuse_les_champs_invalides(): void
    {
        $this->fonction('validerLivre');
        $cas = [
            'titre' => ['', str_repeat('t', 151)],
            'auteur' => ['', str_repeat('a', 101)],
            'annee' => ['', 'mil neuf cent', '1449', '1885.5', (string) ((int) date('Y') + 1)],
        ];
        foreach ($cas as $champ => $valeurs) {
            foreach ($valeurs as $valeur) {
                $donnees = ['titre' => 'Bel-Ami', 'auteur' => 'Guy de Maupassant', 'annee' => '1885'];
                $donnees[$champ] = $valeur;
                $cles = array_keys(validerLivre($donnees));
                $this->verifierQue(in_array($champ, $cles, true), "validerLivre refuse $champ = " . var_export(mb_strimwidth($valeur, 0, 20, '…'), true), "une erreur sous la clé '$champ'", $cles === [] ? 'aucune erreur' : 'erreurs pour : ' . implode(', ', $cles), 'relisez les règles de validation du contrat technique pour ce champ.');
            }
        }
    }

    public function test_listerLivres_trie_par_titre(): void
    {
        $this->chargerLivres();
        $this->fonction('listerLivres');
        $this->verifier(['L\'Étranger', 'Le Petit Prince', 'Les Misérables', 'Vingt mille lieues sous les mers'], self::titres(listerLivres($this->pdoExercice())), 'titres retournés par listerLivres, dans l\'ordre', 'triez par titre avec ORDER BY.');
    }

    public function test_rechercherLivres_par_titre_avec_requete_preparee(): void
    {
        $this->chargerLivres();
        $this->fonction('rechercherLivres');
        $pdo = $this->pdoExercice();
        $this->verifier(['Le Petit Prince', 'Les Misérables'], self::titres(rechercherLivres($pdo, 'le')), "rechercherLivres(\$pdo, 'le')", 'cherchez le mot-clé n\'importe où dans le titre, et triez par titre.');
        $this->verifier(['L\'Étranger'], self::titres(rechercherLivres($pdo, "l'é")), "rechercherLivres(\$pdo, \"l'é\")", 'une apostrophe dans le mot-clé ne doit pas casser la requête : utilisez prepare() et un marqueur.');
        $this->verifier([], self::titres(rechercherLivres($pdo, "x' OR '1'='1")), 'rechercherLivres avec une tentative d\'injection', 'le mot-clé ne doit jamais être concaténé dans le SQL.');
    }

    public function test_ajouterLivre_et_trouverLivre(): void
    {
        $this->chargerLivres();
        $this->fonction('ajouterLivre');
        $this->fonction('trouverLivre');
        $pdo = $this->pdoExercice();
        $id = ajouterLivre($pdo, ['titre' => 'Bel-Ami', 'auteur' => 'Guy de Maupassant', 'annee' => '1885']);
        $this->verifier(5, $id, 'identifiant retourné par ajouterLivre', 'retournez (int) $pdo->lastInsertId().');
        $livre = trouverLivre($pdo, 5);
        $this->verifier('Guy de Maupassant', $livre['auteur'] ?? null, 'auteur du livre 5 lu par trouverLivre', 'trouverLivre retourne la ligne complète du livre, sous forme de tableau associatif.');
        $this->verifier(null, trouverLivre($pdo, 999), 'trouverLivre($pdo, 999)', 'retournez null quand aucun livre n\'a cet identifiant.');
    }

    public function test_modifierLivre_et_supprimerLivre(): void
    {
        $this->chargerLivres();
        $this->fonction('modifierLivre');
        $this->fonction('supprimerLivre');
        $pdo = $this->pdoExercice();
        $this->verifier(true, modifierLivre($pdo, 3, ['titre' => 'Les Misérables (tome 1)', 'auteur' => 'Victor Hugo', 'annee' => '1862']), 'modifierLivre sur le livre 3', 'retournez true quand le livre existe.');
        $this->verifier('Les Misérables (tome 1)', $this->pdo->query('SELECT titre FROM livres WHERE id = 3')->fetchColumn(), 'titre du livre 3 après modification', 'UPDATE ... WHERE id = :id, avec les trois champs.');
        $this->verifier('Jules Verne', $this->pdo->query('SELECT auteur FROM livres WHERE id = 1')->fetchColumn(), 'auteur du livre 1 après la modification du livre 3', 'la modification ne doit toucher que le livre visé.');
        $this->verifier(false, modifierLivre($pdo, 999, ['titre' => 'X', 'auteur' => 'Y', 'annee' => '2000']), 'modifierLivre sur un livre absent', 'retournez false quand le livre n\'existe pas.');
        $this->verifier(true, supprimerLivre($pdo, 2), 'supprimerLivre($pdo, 2)', 'retournez true quand une ligne a été supprimée.');
        $this->verifier(false, supprimerLivre($pdo, 2), 'supprimerLivre($pdo, 2) une seconde fois', 'retournez false quand aucune ligne n\'a été supprimée.');
        $this->verifier('3', (string) $this->pdo->query('SELECT COUNT(*) FROM livres')->fetchColumn(), 'nombre de livres restants', 'une seule ligne doit disparaître.');
    }
}
