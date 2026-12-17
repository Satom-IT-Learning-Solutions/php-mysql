<?php

final class PdoModifierTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '13-pdo-modifier';

    private function ligne(int $id): ?array
    {
        $ligne = $this->pdo->query("SELECT nom, prix, quantite FROM produits WHERE id = $id")->fetch();

        return $ligne === false ? null : array_map('strval', $ligne);
    }

    public function test_todo1_modifierProduit_met_a_jour_le_produit_vise(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('modifierProduit', 'TODO 1', 'src/produits.php');
        $resultat = modifierProduit($this->pdoExercice(), 1, ['nom' => 'Cahier A4', 'prix' => '3.60', 'quantite' => '10']);
        if ($this->ligne(1)['nom'] === 'Cahier') {
            $this->todoNonComplete('modifierProduit($pdo, 1, ...)', 'TODO 1 : le produit 1 n\'a pas été modifié', 'préparez UPDATE produits SET nom = :nom, prix = :prix, quantite = :quantite WHERE id = :id, puis execute().');
        }
        $this->verifier(['nom' => 'Cahier A4', 'prix' => '3.60', 'quantite' => '10'], $this->ligne(1), 'produit 1 après modifierProduit', 'vérifiez que chaque marqueur reçoit la bonne valeur.');
        $this->verifier(['nom' => 'Stylo', 'prix' => '1.50', 'quantite' => '0'], $this->ligne(2), 'produit 2 après modifierProduit($pdo, 1, ...)', 'le WHERE id = :id doit limiter la modification au seul produit 1.');
        $this->verifier(true, $resultat, 'valeur retournée pour un produit existant', 'retournez true après la modification.');
    }

    public function test_todo1_modifierProduit_retourne_false_pour_un_produit_absent(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('modifierProduit', 'TODO 1', 'src/produits.php');
        $this->verifier(false, modifierProduit($this->pdoExercice(), 999, ['nom' => 'X', 'prix' => '1', 'quantite' => '1']), 'modifierProduit($pdo, 999, ...)', 'testez trouverProduit($pdo, $id) === null au début de la fonction.');
        $this->verifier(true, modifierProduit($this->pdoExercice(), 2, ['nom' => 'Stylo', 'prix' => '1.50', 'quantite' => '0']), 'modifierProduit avec des valeurs identiques', 'même si rien ne change, le produit existe : la fonction retourne true. Ne vous fiez pas à rowCount() ici.');
    }

    public function test_todo2_supprimerProduit_supprime_seulement_le_produit_vise(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('supprimerProduit', 'TODO 2', 'src/produits.php');
        $resultat = supprimerProduit($this->pdoExercice(), 3);
        if ($this->ligne(3) !== null) {
            $this->todoNonComplete('supprimerProduit($pdo, 3)', 'TODO 2 : le produit 3 est toujours dans la table', 'préparez DELETE FROM produits WHERE id = :id, puis execute().');
        }
        $this->verifier(4, count($this->produits()), 'nombre de produits après supprimerProduit($pdo, 3)', 'n\'oubliez pas le WHERE : une seule ligne doit disparaître.');
        $this->verifier(true, $resultat, 'valeur retournée après une suppression', 'retournez $requete->rowCount() === 1.');
        $this->verifier(false, supprimerProduit($this->pdoExercice(), 999), 'supprimerProduit($pdo, 999)', 'quand aucune ligne n\'est supprimée, rowCount() vaut 0 : retournez false.');
    }

    public function test_todo3_la_page_modifier_pre_remplit_le_formulaire(): void
    {
        $this->chargerCatalogueDeReference();
        [$html] = $this->rendrePage('public/modifier.php', ['id' => '4']);
        $this->verifierQue(str_contains($html, 'value="Agenda"') && str_contains($html, 'value="12.00"'), 'modifier.php?id=4 pré-remplit le formulaire', 'value="Agenda" et value="12.00" dans le formulaire', preg_match('/id="nom"[^>]*>/', $html, $m) ? $m[0] : 'champ nom absent', 'TODO 3 : copiez $produit[\'nom\'], $produit[\'prix\'] et $produit[\'quantite\'] dans $donnees quand $produit n\'est pas null.');
    }

    public function test_todo3_la_page_modifier_enregistre_les_changements(): void
    {
        $this->chargerCatalogueDeReference();
        [$html] = $this->rendrePage('public/modifier.php', [], ['id' => '4', 'nom' => 'Agenda 2027', 'prix' => '13.50', 'quantite' => '7'], 'POST');
        $this->verifier(['nom' => 'Agenda 2027', 'prix' => '13.50', 'quantite' => '7'], $this->ligne(4), 'produit 4 après l\'envoi du formulaire de modification', 'TODO 3 : en POST, validez $donnees et appelez modifierProduit($pdo, $id, $donnees).');
        [, $variables] = $this->rendrePage('public/modifier.php', [], ['id' => '4', 'nom' => '', 'prix' => '13.50', 'quantite' => '7'], 'POST');
        $this->verifier('Agenda 2027', $this->ligne(4)['nom'], 'nom du produit 4 après un envoi invalide (nom vide)', 'n\'appelez modifierProduit que si validerProduit ne trouve aucune erreur.');
    }

    public function test_todo4_supprimer_en_post_supprime_le_produit(): void
    {
        $this->chargerCatalogueDeReference();
        [$html] = $this->rendrePage('public/supprimer.php', [], ['id' => '2'], 'POST');
        $this->verifier(null, $this->ligne(2), 'produit 2 après POST sur supprimer.php', 'TODO 4 : en POST, appelez supprimerProduit(connexion(), (int) ($_POST[\'id\'] ?? 0)).');
        $this->verifierQue(str_contains($html, 'Produit supprimé.'), 'message après suppression', '« Produit supprimé. »', strip_tags($html), 'remplacez $message selon la valeur retournée par supprimerProduit.');
    }

    public function test_todo4_supprimer_en_get_ne_supprime_rien(): void
    {
        $this->chargerCatalogueDeReference();
        [$html] = $this->rendrePage('public/supprimer.php', ['id' => '2'], ['id' => '2'], 'GET');
        $this->verifier(5, count($this->produits()), 'nombre de produits après un simple lien vers supprimer.php?id=2', 'une suppression ne doit se faire qu\'en POST : testez $_SERVER[\'REQUEST_METHOD\'] === \'POST\'.');
        [$html] = $this->rendrePage('public/supprimer.php', [], ['id' => '999'], 'POST');
        $this->verifierQue(str_contains($html, 'Produit introuvable.'), 'message pour un identifiant inconnu', '« Produit introuvable. »', strip_tags($html), 'quand supprimerProduit retourne false, affichez « Produit introuvable. ».');
    }

    public function test_creation_ajusterStock(): void
    {
        $this->chargerCatalogueDeReference();
        $this->exigerFonction('ajusterStock', 'création autonome', 'src/produits.php');
        $pdo = $this->pdoExercice();
        $this->verifier(true, ajusterStock($pdo, 1, 3), 'ajusterStock($pdo, 1, 3)', 'ajoutez $delta à la quantité actuelle et retournez true.');
        $this->verifier('15', $this->ligne(1)['quantite'], 'quantité du Cahier après +3', 'quantite = quantite + :delta, dans la requête.');
        $this->verifier(false, ajusterStock($pdo, 2, -1), 'ajusterStock($pdo, 2, -1) sur un Stylo en rupture', 'refusez un ajustement qui rendrait la quantité négative.');
        $this->verifier('0', $this->ligne(2)['quantite'], 'quantité du Stylo après un ajustement refusé', 'quand l\'ajustement est refusé, la base ne doit pas changer.');
        $this->verifier(false, ajusterStock($pdo, 999, 1), 'ajusterStock($pdo, 999, 1)', 'un produit inexistant ne peut pas être ajusté : retournez false.');
    }
}
