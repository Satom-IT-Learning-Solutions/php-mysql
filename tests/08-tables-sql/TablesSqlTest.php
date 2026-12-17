<?php

final class TablesSqlTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '08-tables-sql';

    private function creerTable(): void
    {
        $this->executerFichierExercice('sql/schema.sql', 'TODO 1');
    }

    /** @return array<string, array> description des colonnes, par nom */
    private function colonnes(): array
    {
        $lignes = $this->pdo->query(
            "SELECT COLUMN_NAME AS nom, DATA_TYPE AS type, COLUMN_TYPE AS type_complet, IS_NULLABLE AS nullable, COLUMN_DEFAULT AS defaut, EXTRA AS extra
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = '" . self::BASE_TEST . "' AND TABLE_NAME = 'produits'"
        )->fetchAll();
        $colonnes = [];
        foreach ($lignes as $ligne) {
            $colonnes[strtolower($ligne['nom'])] = $ligne;
        }

        return $colonnes;
    }

    private function exigerColonne(string $nom, string $todo, string $piste): array
    {
        $colonnes = $this->colonnes();
        if ($colonnes === []) {
            $this->fail(self::message('la table produits existe', 'une table produits après schema.sql', 'aucune table produits', 'vérifiez que schema.sql contient CREATE TABLE produits.'));
        }
        if (!isset($colonnes[$nom])) {
            $this->todoNonComplete("la colonne $nom existe", "$todo : la table produits n'a pas de colonne $nom (colonnes : " . implode(', ', array_keys($colonnes)) . ')', $piste);
        }

        return $colonnes[$nom];
    }

    public function test_todo1_colonne_nom_texte_obligatoire(): void
    {
        $this->creerTable();
        $colonne = $this->exigerColonne('nom', 'TODO 1', 'ajoutez la ligne : nom VARCHAR(120) NOT NULL');
        $this->verifier('varchar(120)', strtolower($colonne['type_complet']), 'type de la colonne nom', 'un texte de 120 caractères au plus s\'écrit VARCHAR(120).');
        $this->verifier('NO', $colonne['nullable'], 'la colonne nom est obligatoire', 'ajoutez NOT NULL après le type.');
    }

    public function test_todo2_colonne_prix_decimale_obligatoire(): void
    {
        $this->creerTable();
        $colonne = $this->exigerColonne('prix', 'TODO 2', 'ajoutez la ligne : prix DECIMAL(10, 2) NOT NULL');
        $this->verifier('decimal(10,2)', strtolower($colonne['type_complet']), 'type de la colonne prix', 'utilisez DECIMAL(10, 2) : 10 chiffres au total, dont 2 après la virgule.');
        $this->verifier('NO', $colonne['nullable'], 'la colonne prix est obligatoire', 'ajoutez NOT NULL après le type.');
    }

    public function test_todo3_colonne_quantite_entiere_par_defaut_zero(): void
    {
        $this->creerTable();
        $colonne = $this->exigerColonne('quantite', 'TODO 3', 'ajoutez la ligne : quantite INT NOT NULL DEFAULT 0');
        $this->verifier('int', strtolower($colonne['type']), 'type de la colonne quantite', 'un nombre entier s\'écrit INT.');
        $this->verifier('NO', $colonne['nullable'], 'la colonne quantite est obligatoire', 'ajoutez NOT NULL.');
        $this->pdo->exec("INSERT INTO produits (nom, prix) VALUES ('Essai', 1.00)");
        $quantite = $this->pdo->query("SELECT quantite FROM produits WHERE nom = 'Essai'")->fetchColumn();
        $this->verifier('0', (string) $quantite, 'quantité d\'un produit inséré sans quantité', 'ajoutez DEFAULT 0 à la colonne quantite.');
    }

    public function test_todo1_la_cle_primaire_numerote_les_produits(): void
    {
        $this->creerTable();
        $this->exigerColonne('nom', 'TODO 1', 'ajoutez la colonne nom après la ligne id.');
        $this->exigerColonne('prix', 'TODO 2', 'ajoutez la colonne prix.');
        $this->pdo->exec("INSERT INTO produits (nom, prix) VALUES ('A', 1.00)");
        $this->pdo->exec("INSERT INTO produits (nom, prix) VALUES ('B', 2.00)");
        $ids = $this->pdo->query('SELECT id FROM produits ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
        $this->verifier(['1', '2'], array_map('strval', $ids), 'identifiants attribués automatiquement', 'gardez la ligne id INT AUTO_INCREMENT PRIMARY KEY telle quelle.');
    }

    public function test_todo4_les_cinq_produits_sont_inseres(): void
    {
        $this->creerTable();
        $this->executerFichierExercice('sql/donnees.sql', 'TODO 4');
        $lignes = $this->pdo->query('SELECT nom, prix, quantite FROM produits ORDER BY nom')->fetchAll();
        $observe = [];
        foreach ($lignes as $ligne) {
            $observe[] = $ligne['nom'] . ' | ' . $ligne['prix'] . ' | ' . $ligne['quantite'];
        }
        $attendu = ['<b>Feutre</b> fluo | 2.00 | 25', 'Agenda | 12.00 | 7', 'Cahier | 3.20 | 12', 'Classeur | 4.90 | 3', 'Stylo | 1.50 | 0'];
        sort($observe);
        sort($attendu);
        $this->verifier($attendu, $observe, 'contenu de la table après donnees.sql (nom | prix | quantite)', 'reprenez exactement les 5 produits de src/donnees.php, avec leurs noms, prix et quantités.');
    }

    public function test_creation_requete_nom_et_prix_de_tous_les_produits(): void
    {
        $this->chargerCatalogueDeReference();
        $lignes = $this->executerFichierExercice('sql/requetes/01-tous-les-produits.sql', 'création autonome') ?? [];
        $colonnes = $lignes === [] ? [] : array_keys($lignes[0]);
        $this->verifier(['nom', 'prix'], $colonnes, 'colonnes retournées par la requête', 'sélectionnez seulement nom et prix, dans cet ordre : SELECT nom, prix FROM ...');
        $this->verifier(5, count($lignes), 'nombre de lignes retournées', 'sans filtre, SELECT retourne tous les produits de la table.');
    }
}
