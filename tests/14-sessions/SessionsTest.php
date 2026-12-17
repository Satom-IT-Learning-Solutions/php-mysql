<?php

final class SessionsTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '14-sessions';

    protected function setUp(): void
    {
        parent::setUp();
        $_SESSION = [];
    }

    public function test_todo1_ajouterAuPanier_compte_chaque_ajout(): void
    {
        $this->exigerFonction('ajouterAuPanier', 'TODO 1', 'src/panier.php');
        ajouterAuPanier(2);
        ajouterAuPanier(2);
        ajouterAuPanier(5);
        if (!isset($_SESSION['panier'])) {
            $this->todoNonComplete('ajouterAuPanier range le panier dans la session', 'TODO 1 : $_SESSION[\'panier\'] n\'existe toujours pas après trois ajouts', 'écrivez $_SESSION[\'panier\'][$id] = ($_SESSION[\'panier\'][$id] ?? 0) + 1; en vous inspirant de incrementerVisites.');
        }
        $this->verifier([2 => 2, 5 => 1], $_SESSION['panier'], '$_SESSION[\'panier\'] après ajouterAuPanier(2), (2), (5)', 'la clé est l\'id du produit, la valeur sa quantité : ajoutez 1 à chaque appel.');
    }

    public function test_todo2_nombreArticlesPanier_additionne_les_quantites(): void
    {
        $this->exigerFonction('nombreArticlesPanier', 'TODO 2', 'src/panier.php');
        $this->verifier(0, nombreArticlesPanier(), 'nombreArticlesPanier() sans panier', 'lisez $_SESSION[\'panier\'] ?? [] pour obtenir une liste vide quand le panier n\'existe pas.');
        $_SESSION['panier'] = [1 => 2, 3 => 4];
        $this->verifier(6, nombreArticlesPanier(), 'nombreArticlesPanier() pour le panier [1 => 2, 3 => 4]', 'additionnez les quantités (les valeurs) avec un foreach, pas le nombre de produits différents.');
    }

    public function test_todo3_l_accueil_demarre_la_session_et_affiche_le_panier(): void
    {
        $this->chargerCatalogueDeReference();
        $page = $this->executerPageIsolee('public/index.php', [], [], ['panier' => [1 => 2, 3 => 1]]);
        $this->verifier(true, $page['session_active'], 'session démarrée par index.php', 'TODO 3 : appelez session_start(); tout en haut de index.php, juste après <?php.');
        $this->verifierQue(str_contains($page['html'], 'Articles dans le panier : 3'), 'l\'accueil affiche le nombre d\'articles', '« Articles dans le panier : 3 »', $page['erreur'] ?? 'texte absent', 'TODO 3 (suite) : affichez <?= nombreArticlesPanier() ?> dans le lien vers le panier.');
    }

    public function test_todo4_le_panier_ajoute_le_produit_envoye_en_post(): void
    {
        $page = $this->executerPageIsolee('public/panier.php', [], ['id' => '4'], ['panier' => [4 => 1]], 'POST');
        $this->verifier(true, $page['session_active'], 'session démarrée par panier.php', 'TODO 4 : appelez session_start(); tout en haut de panier.php.');
        $this->verifier([4 => 2], $page['session']['panier'] ?? null, 'panier après un ajout du produit 4', 'en POST, appelez ajouterAuPanier((int) ($_POST[\'id\'] ?? 0)).');
        $this->verifierQue(str_contains($page['html'], 'Articles dans le panier : 2'), 'la page panier affiche le nouveau total', '« Articles dans le panier : 2 »', strip_tags($page['html']), 'ajoutez le produit AVANT d\'afficher le total.');
    }

    public function test_todo4_le_panier_ne_change_pas_sans_envoi(): void
    {
        $page = $this->executerPageIsolee('public/panier.php', ['id' => '4'], [], ['panier' => [4 => 1]], 'GET');
        $this->verifier(true, $page['session_active'], 'session démarrée par panier.php', 'TODO 4 : appelez session_start(); tout en haut de panier.php.');
        $this->verifier([4 => 1], $page['session']['panier'] ?? null, 'panier après une simple visite de panier.php?id=4', 'n\'ajoutez un produit qu\'en POST.');
    }

    public function test_creation_viderPanier_garde_le_reste_de_la_session(): void
    {
        $this->exigerFonction('viderPanier', 'création autonome', 'src/panier.php');
        $_SESSION = ['panier' => [1 => 3], 'visites' => 4];
        viderPanier();
        $this->verifier(0, nombreArticlesPanier(), 'nombre d\'articles après viderPanier()', 'retirez le panier de la session : unset($_SESSION[\'panier\']) ou une liste vide.');
        $this->verifier(4, $_SESSION['visites'] ?? null, 'compteur de visites après viderPanier()', 'ne videz que le panier, pas toute la session.');
    }
}
