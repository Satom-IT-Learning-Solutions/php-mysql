<?php

final class RequetesPrepareesTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '12-requetes-preparees';

    private function rechercher(string $motCle): array
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('rechercherProduitsBd', 'TODO 1', 'src/produits.php');
        try {
            $produits = rechercherProduitsBd($this->pdoExercice(), $motCle);
        } catch (PDOException $erreur) {
            $this->fail(self::message("rechercherProduitsBd(\$pdo, " . var_export($motCle, true) . ')', 'une recherche qui ne plante pas', 'erreur SQL : ' . ($erreur->errorInfo[2] ?? $erreur->getMessage()), 'TODO 1 : l\'apostrophe du mot-clé casse la requête construite par concaténation ; utilisez prepare() avec un marqueur :motif.'));
        }
        $noms = [];
        foreach ($produits as $produit) {
            $noms[] = $produit['nom'];
        }

        return $noms;
    }

    public function test_todo1_la_recherche_trouve_les_noms_contenant_le_mot_cle(): void
    {
        $this->verifier(['Cahier', 'Classeur'], $this->rechercher('er'), "rechercherProduitsBd(\$pdo, 'er')", 'gardez LIKE et ORDER BY nom ; c\'est la valeur passée à execute() qui contient les % : \'%\' . $motCle . \'%\'.');
    }

    public function test_todo1_une_apostrophe_ne_casse_pas_la_requete(): void
    {
        $this->verifier([], $this->rechercher("d'été"), "rechercherProduitsBd(\$pdo, \"d'été\")", 'avec une requête préparée, l\'apostrophe est une simple lettre du mot-clé.');
    }

    public function test_todo1_une_injection_sql_ne_retourne_rien(): void
    {
        $this->verifier([], $this->rechercher("x' OR '1'='1"), "rechercherProduitsBd(\$pdo, \"x' OR '1'='1\")", 'si la recherche retourne tous les produits, le texte saisi a été lu comme du SQL : n\'utilisez plus la concaténation dans la requête.');
    }

    public function test_todo2_et_3_ajouterProduit_insere_et_retourne_l_identifiant(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('ajouterProduit', 'TODO 2', 'src/produits.php');
        $id = ajouterProduit($this->pdoExercice(), ['nom' => "Cahier d'été", 'prix' => '4.10', 'quantite' => '6']);
        $lignes = $this->pdo->query("SELECT id, nom, prix, quantite FROM produits WHERE id > 5")->fetchAll();
        if ($lignes === []) {
            $this->todoNonComplete('ajouterProduit insère une ligne', 'TODO 2 : aucune ligne n\'a été ajoutée dans la table produits', 'préparez INSERT INTO produits (nom, prix, quantite) VALUES (:nom, :prix, :quantite), puis appelez execute() avec un tableau des trois valeurs.');
        }
        $this->verifier(['id' => '6', 'nom' => "Cahier d'été", 'prix' => '4.10', 'quantite' => '6'], array_map('strval', $lignes[0]), 'ligne insérée par ajouterProduit', 'vérifiez que chaque marqueur reçoit la bonne valeur du tableau $produit.');
        $this->verifier(6, $id, 'identifiant retourné par ajouterProduit', 'TODO 3 : retournez (int) $pdo->lastInsertId() après execute().');
    }

    public function test_todo4_la_page_de_recherche_utilise_mysql(): void
    {
        $this->chargerCatalogueDeReference();
        $this->pdo->exec("UPDATE produits SET nom = 'Cahier d''été' WHERE id = 1");
        [$html] = $this->rendrePage('public/index.php', ['q' => "d'été"]);
        $this->verifierQue(str_contains($html, 'Cahier d&#039;été — 3,20 €'), 'la recherche « d\'été » trouve le produit', '« Cahier d\'été » dans la liste', self::extrait($html), 'TODO 4 : dans index.php, utilisez rechercherProduitsBd(connexion(), $motCle).');
    }

    public function test_todo4_le_formulaire_enregistre_le_produit(): void
    {
        $this->chargerCatalogueDeReference();
        [$html] = $this->rendrePage('public/ajouter.php', [], ['nom' => 'Gomme', 'prix' => '0.80', 'quantite' => '4'], 'POST');
        $nombre = (int) $this->pdo->query("SELECT COUNT(*) FROM produits WHERE nom = 'Gomme'")->fetchColumn();
        $this->verifier(1, $nombre, 'nombre de produits « Gomme » en base après l\'envoi du formulaire', 'TODO 4 (suite) : dans ajouter.php, appelez ajouterProduit(connexion(), $donnees) quand il n\'y a pas d\'erreur.');
        $this->verifierQue(str_contains($html, 'Produit ajouté : Gomme (n° 6)'), 'la page affiche le numéro du produit créé', '« Produit ajouté : Gomme (n° 6) »', preg_replace('/\s+/', ' ', strip_tags($html)), 'rangez la valeur retournée par ajouterProduit dans $idCree.');
    }

    public function test_creation_trouverProduit(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('trouverProduit', 'création autonome', 'src/produits.php');
        $produit = trouverProduit($this->pdoExercice(), 4);
        $this->verifier('Agenda', $produit['nom'] ?? null, 'trouverProduit($pdo, 4)[\'nom\']', 'préparez SELECT id, nom, prix, quantite FROM produits WHERE id = :id, puis lisez une ligne avec fetch().');
        $this->verifier(null, trouverProduit($this->pdoExercice(), 999), 'trouverProduit($pdo, 999)', 'fetch() retourne false quand aucune ligne ne correspond : retournez alors null.');
    }

    private static function extrait(string $html): string
    {
        $position = strpos($html, '<ul>');

        return $position === false ? 'pas de liste dans la page' : preg_replace('/\s+/', ' ', strip_tags(substr($html, $position, 400)));
    }
}
