<?php

final class PdoConnexionTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '11-pdo-connexion';

    private function connexionEtudiant(): PDO
    {
        $this->exigerFonction('connexion', 'TODO 1', 'src/produits.php');
        try {
            return connexion();
        } catch (TypeError $erreur) {
            $this->todoNonComplete('connexion() retourne un objet PDO', 'TODO 1 : connexion() ne retourne encore rien', 'ajoutez return new PDO($dsn, $config[\'utilisateur\'], $config[\'mot_de_passe\'], $options); à la fin de la fonction.');
        } catch (PDOException $erreur) {
            $this->fail(self::message('connexion() se connecte à MySQL', 'une connexion réussie', $erreur->getMessage(), 'vérifiez l\'ordre des arguments de new PDO : $dsn, utilisateur, mot de passe, $options.'));
        }
    }

    public function test_todo1_connexion_retourne_une_connexion_a_la_bonne_base(): void
    {
        $this->chargerCatalogueDeReference();
        $pdo = $this->connexionEtudiant();
        $this->verifier(self::BASE_TEST, $pdo->query('SELECT DATABASE()')->fetchColumn(), 'base utilisée par connexion()', 'utilisez le $dsn déjà préparé : il contient le nom de la base lu dans la configuration.');
    }

    public function test_todo1_connexion_applique_les_options(): void
    {
        $pdo = $this->connexionEtudiant();
        $this->verifier(PDO::ERRMODE_EXCEPTION, $pdo->getAttribute(PDO::ATTR_ERRMODE), 'mode d\'erreur de la connexion', 'passez $options en 4e argument de new PDO.');
        $this->verifier(PDO::FETCH_ASSOC, $pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE), 'mode de lecture par défaut', 'passez $options en 4e argument de new PDO.');
    }

    public function test_todo2_listerProduits_retourne_les_produits_tries_par_nom(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('listerProduits', 'TODO 2', 'src/produits.php');
        $produits = listerProduits($this->pdoExercice());
        if ($produits === []) {
            $this->todoNonComplete('listerProduits retourne les produits', 'TODO 2 : listerProduits retourne encore []', 'envoyez la requête avec $pdo->query(...) et retournez le résultat de ->fetchAll().');
        }
        $noms = [];
        foreach ($produits as $produit) {
            $noms[] = $produit['nom'] ?? '(pas de clé nom)';
        }
        $this->verifier(['<b>Feutre</b> fluo', 'Agenda', 'Cahier', 'Classeur', 'Stylo'], $noms, 'noms retournés par listerProduits, dans l\'ordre', 'ajoutez ORDER BY nom à la fin de la requête.');
        $this->verifier(['id', 'nom', 'prix', 'quantite'], array_keys($produits[0]), 'clés de chaque produit', 'sélectionnez exactement id, nom, prix, quantite.');
    }

    public function test_todo3_la_page_affiche_les_produits_de_la_base(): void
    {
        $this->chargerCatalogueDeReference();
        $this->pdo->exec("INSERT INTO produits (nom, prix, quantite) VALUES ('Pochette à rabats', 2.40, 9)");
        [$html] = $this->rendrePage('public/index.php');
        $this->verifierQue(str_contains($html, 'Pochette à rabats — 2,40 €'), 'la page affiche un produit ajouté dans MySQL', '« Pochette à rabats — 2,40 € » dans la liste', 'produit absent : la page lit encore produitsDemo()', 'TODO 3 : $produits = rechercherProduits(listerProduits(connexion()), $motCle);');
    }

    public function test_creation_compterProduitsBd(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('compterProduitsBd', 'création autonome', 'src/produits.php');
        $this->verifier(5, compterProduitsBd($this->pdoExercice()), 'compterProduitsBd() sur le catalogue de 5 produits', 'faites compter MySQL avec SELECT COUNT(*) et lisez la seule valeur avec ->fetchColumn().');
        $this->pdo->exec('DELETE FROM produits');
        $this->verifier(0, compterProduitsBd($this->pdoExercice()), 'compterProduitsBd() sur une table vide', 'COUNT(*) vaut 0 sur une table vide : ne comptez pas les lignes en PHP.');
    }
}
