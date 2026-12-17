<?php

final class ConnexionUtilisateurTest extends BaseDeDonneesTestCase
{
    protected const EXERCICE = '15-connexion-utilisateur';

    private function chargerReference(): void
    {
        $this->chargerCatalogueDeReference();
        $this->executerFichier(dirname(__DIR__) . '/donnees/utilisateurs.sql', 'tests/donnees/utilisateurs.sql');
    }

    private function colonne(string $nom): ?array
    {
        $ligne = $this->pdo->query(
            "SELECT COLUMN_TYPE AS type, IS_NULLABLE AS nullable, COLUMN_KEY AS cle, EXTRA AS extra FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = '" . self::BASE_TEST . "' AND TABLE_NAME = 'utilisateurs' AND COLUMN_NAME = '$nom'"
        )->fetch();

        return $ligne === false ? null : $ligne;
    }

    public function test_todo1_la_table_utilisateurs_est_creee(): void
    {
        $this->executerFichierExercice('sql/schema.sql', 'TODO 1');
        $identifiant = $this->colonne('identifiant');
        if ($identifiant === null) {
            $this->todoNonComplete('la table utilisateurs existe', 'TODO 1 : schema.sql ne crée pas de table utilisateurs avec une colonne identifiant', 'ajoutez CREATE TABLE utilisateurs (...) après DROP TABLE IF EXISTS utilisateurs;');
        }
        $this->verifier('varchar(50)', strtolower($identifiant['type']), 'type de la colonne identifiant', 'utilisez VARCHAR(50).');
        $this->verifier('UNI', $identifiant['cle'], 'la colonne identifiant est unique', 'ajoutez UNIQUE après NOT NULL.');
        $this->verifier('varchar(255)', strtolower((string) ($this->colonne('mot_de_passe')['type'] ?? '(absente)')), 'type de la colonne mot_de_passe', 'un hachage fait 60 caractères aujourd\'hui, mais peut grandir : VARCHAR(255).');
        $this->verifier('auto_increment', strtolower((string) ($this->colonne('id')['extra'] ?? '(absente)')), 'la colonne id est numérotée automatiquement', 'reprenez la ligne id de la table produits.');
        $this->executerFichierExercice('sql/utilisateurs.sql', 'TODO 1');
        $this->verifier('1', (string) $this->pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn(), 'nombre de comptes après utilisateurs.sql', 'le nom des colonnes doit correspondre à celui de l\'INSERT : identifiant et mot_de_passe.');
    }

    public function test_todo2_verifierConnexion_accepte_le_bon_mot_de_passe(): void
    {
        $this->chargerReference();
        $this->exigerFonction('verifierConnexion', 'TODO 2', 'src/utilisateurs.php');
        $this->verifier(2, verifierConnexion($this->pdoExercice(), 'bob', 'secret-bob'), "verifierConnexion(\$pdo, 'bob', 'secret-bob')", 'cherchez la ligne de bob, vérifiez le mot de passe avec password_verify, puis retournez (int) $utilisateur[\'id\'].');
    }

    public function test_todo2_verifierConnexion_refuse_les_mauvais_identifiants(): void
    {
        $this->chargerReference();
        $this->exigerFonction('verifierConnexion', 'TODO 2', 'src/utilisateurs.php');
        $pdo = $this->pdoExercice();
        $this->verifier(null, verifierConnexion($pdo, 'bob', 'secret-alice'), "verifierConnexion(\$pdo, 'bob', 'secret-alice')", 'un mot de passe faux doit donner null : password_verify répond false.');
        $this->verifier(null, verifierConnexion($pdo, 'carole', 'secret-bob'), "verifierConnexion(\$pdo, 'carole', 'secret-bob')", 'un identifiant inconnu : fetch() retourne false, retournez null avant d\'appeler password_verify.');
        $this->verifier(null, verifierConnexion($pdo, "bob' OR '1'='1", 'x'), 'verifierConnexion avec une tentative d\'injection SQL', 'l\'identifiant doit passer par un marqueur :identifiant, jamais par concaténation.');
    }

    public function test_todo3_la_connexion_range_l_utilisateur_et_change_l_identifiant_de_session(): void
    {
        $this->chargerReference();
        $page = $this->executerPageIsolee('public/connexion.php', [], ['identifiant' => 'alice', 'mot_de_passe' => 'secret-alice'], [], 'POST');
        $this->verifier(1, $page['session']['utilisateur'] ?? null, '$_SESSION[\'utilisateur\'] après la connexion d\'alice', 'TODO 3 : dans connecter(), écrivez $_SESSION[\'utilisateur\'] = $id; (et vérifiez le TODO 2).');
        $this->verifierQue($page['session_id_final'] !== $page['session_id_initial'], 'l\'identifiant de session change à la connexion', 'un identifiant de session différent après la connexion', 'identifiant inchangé', 'TODO 3 : appelez session_regenerate_id(true); dans connecter().');
    }

    public function test_todo3_un_mauvais_mot_de_passe_ne_connecte_pas(): void
    {
        $this->chargerReference();
        $page = $this->executerPageIsolee('public/connexion.php', [], ['identifiant' => 'alice', 'mot_de_passe' => 'faux'], [], 'POST');
        $this->verifier(null, $page['session']['utilisateur'] ?? null, '$_SESSION[\'utilisateur\'] après un mauvais mot de passe', 'connecter() ne doit être appelée que si verifierConnexion retourne un id.');
        $this->verifierQue(str_contains($page['html'], 'Identifiant ou mot de passe incorrect.'), 'message d\'erreur de connexion', '« Identifiant ou mot de passe incorrect. »', strip_tags((string) $page['html']), 'vérifiez que verifierConnexion retourne null dans ce cas.');
    }

    public function test_todo4_modifier_est_reserve_aux_utilisateurs_connectes(): void
    {
        $this->chargerReference();
        $anonyme = $this->executerPageIsolee('public/modifier.php', ['id' => '1']);
        $this->verifierQue(!str_contains((string) $anonyme['html'], '<form'), 'modifier.php refuse un visiteur non connecté', 'aucun formulaire affiché, redirection vers connexion.php', 'le formulaire est affiché', 'TODO 4 : en haut de modifier.php, copiez le bloc session_start / estConnecte / header / exit de ajouter.php.');
        $connecte = $this->executerPageIsolee('public/modifier.php', ['id' => '1'], [], ['utilisateur' => 1]);
        $this->verifierQue(str_contains((string) $connecte['html'], '<form'), 'modifier.php fonctionne pour un utilisateur connecté', 'le formulaire de modification', $connecte['erreur'] ?? 'pas de formulaire', 'la condition doit laisser passer un utilisateur connecté : estConnecte() === false.');
    }

    public function test_todo4_supprimer_est_reserve_aux_utilisateurs_connectes(): void
    {
        $this->chargerReference();
        $this->executerPageIsolee('public/supprimer.php', [], ['id' => '2'], [], 'POST');
        $this->verifier('1', (string) $this->pdo->query('SELECT COUNT(*) FROM produits WHERE id = 2')->fetchColumn(), 'produit 2 après une demande de suppression d\'un visiteur non connecté', 'TODO 4 : protégez aussi supprimer.php, AVANT le traitement du POST.');
        $this->executerPageIsolee('public/supprimer.php', [], ['id' => '2'], ['utilisateur' => 1], 'POST');
        $this->verifier('0', (string) $this->pdo->query('SELECT COUNT(*) FROM produits WHERE id = 2')->fetchColumn(), 'produit 2 après une suppression par un utilisateur connecté', 'un utilisateur connecté doit pouvoir supprimer.');
    }

    public function test_creation_la_deconnexion_oublie_l_utilisateur(): void
    {
        $this->exigerFonction('deconnecter', 'création autonome', 'src/utilisateurs.php');
        $page = $this->executerPageIsolee('public/deconnexion.php', [], [], ['utilisateur' => 1, 'panier' => [1 => 2]]);
        $this->verifier(null, $page['session']['utilisateur'] ?? null, '$_SESSION[\'utilisateur\'] après deconnexion.php', 'deconnexion.php doit démarrer la session, puis appeler deconnecter().');
    }
}
