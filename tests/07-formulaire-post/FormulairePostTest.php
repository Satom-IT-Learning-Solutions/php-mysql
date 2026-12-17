<?php

final class FormulairePostTest extends ExerciceTestCase
{
    protected const EXERCICE = '07-formulaire-post';

    private const VALIDE = ['nom' => 'Cahier', 'prix' => '3.20', 'quantite' => '12'];

    private function cles(array $donnees): array
    {
        $this->exigerFonction('validerProduit', 'TODO 2');

        return array_keys(validerProduit($donnees));
    }

    private function exigerErreur(string $champ, string $valeur, string $todo, string $piste): void
    {
        $donnees = self::VALIDE;
        $donnees[$champ] = $valeur;
        $cles = $this->cles($donnees);
        $this->verifierQue(in_array($champ, $cles, true), "validerProduit refuse $champ = " . var_export($valeur, true), "une erreur sous la clé '$champ'", $cles === [] ? 'aucune erreur' : "erreurs pour : " . implode(', ', $cles), "$todo : $piste");
    }

    public function test_todo2_le_prix_est_obligatoire_numerique_et_positif(): void
    {
        $this->exigerErreur('prix', '', 'TODO 2', 'un prix vide doit produire $erreurs[\'prix\'].');
        $this->exigerErreur('prix', 'abc', 'TODO 2', 'utilisez is_numeric pour refuser un texte qui n\'est pas un nombre.');
        $this->exigerErreur('prix', '12,5', 'TODO 2', 'avec une virgule, is_numeric répond false : c\'est voulu, le formulaire demande un point.');
        $this->exigerErreur('prix', '0', 'TODO 2', 'un prix nul est refusé : « strictement positif » veut dire > 0.');
        $this->exigerErreur('prix', '-3', 'TODO 2', 'un prix négatif est refusé.');
    }

    public function test_todo3_la_quantite_est_un_entier_positif_ou_nul(): void
    {
        $this->exigerErreur('quantite', '', 'TODO 3', 'une quantité vide doit produire $erreurs[\'quantite\'].');
        $this->exigerErreur('quantite', '-1', 'TODO 3', 'le signe - n\'est pas un chiffre : ctype_digit répond false.');
        $this->exigerErreur('quantite', '1.5', 'TODO 3', 'une quantité décimale est refusée : ctype_digit n\'accepte que des chiffres.');
        $this->exigerErreur('quantite', 'dix', 'TODO 3', 'un texte est refusé.');
    }

    public function test_todo2_et_3_des_donnees_valides_ne_produisent_aucune_erreur(): void
    {
        $this->verifier(['nom', 'prix', 'quantite'], $this->cles(['nom' => '', 'prix' => 'x', 'quantite' => 'y']), 'validerProduit avec trois champs invalides', 'chaque champ invalide doit avoir sa propre clé dans $erreurs : \'nom\', \'prix\', \'quantite\'.');
        $this->verifier([], $this->cles(self::VALIDE), 'validerProduit(Cahier, 3.20, 12)', 'des données valides ne doivent produire aucune erreur : vérifiez vos conditions (> 0 pour le prix).');
        $this->verifier([], $this->cles(['nom' => 'Stylo', 'prix' => '1.5', 'quantite' => '0']), 'validerProduit(Stylo, 1.5, 0)', 'une quantité de 0 est autorisée (« positif ou nul »).');
    }

    public function test_todo1_un_envoi_valide_affiche_le_message_de_succes(): void
    {
        [$html, $variables] = $this->rendrePage('public/ajouter.php', [], ['nom' => '  Gomme  ', 'prix' => '0.80', 'quantite' => '4'], 'POST');
        $this->verifierQue(($variables['succes'] ?? null) === true, 'un envoi valide met $succes à true', '$succes vaut true', '$succes vaut ' . self::decrire($variables['succes'] ?? null), 'TODO 1 : testez $_SERVER[\'REQUEST_METHOD\'] === \'POST\', remplissez $donnees, validez, puis $succes = $erreurs === [];');
        $this->verifierQue(str_contains($html, 'Produit valide : Gomme</p>'), 'le message de succès affiche le nom sans espaces', '« Produit valide : Gomme »', 'nom = ' . self::decrire($variables['donnees']['nom'] ?? null), 'appliquez trim() à chaque champ de $_POST.');
    }

    public function test_todo1_et_4_un_envoi_invalide_affiche_les_erreurs(): void
    {
        [$html, $variables] = $this->rendrePage('public/ajouter.php', [], ['nom' => 'Gomme', 'prix' => 'gratuit', 'quantite' => '-2'], 'POST');
        $erreurs = $variables['erreurs'] ?? [];
        if ($erreurs === []) {
            $this->todoNonComplete('les erreurs sont calculées après un envoi', 'TODO 1 : $erreurs reste vide après un envoi invalide', 'appelez validerProduit($donnees) quand la méthode est POST.');
        }
        foreach (['prix', 'quantite'] as $champ) {
            $message = htmlspecialchars((string) ($erreurs[$champ] ?? "(pas d'erreur $champ)"), ENT_QUOTES, 'UTF-8');
            $this->verifierQue(str_contains($html, $message), "la page affiche l'erreur du champ $champ", "« $message » près du champ", 'message absent du HTML', "TODO 4 : copiez le bloc <?php if (isset(\$erreurs['nom'])): ?> ... et adaptez-le au champ $champ.");
        }
        $this->verifierQue(($variables['succes'] ?? null) === false, 'un envoi invalide ne met pas $succes à true', '$succes vaut false', '$succes vaut ' . self::decrire($variables['succes'] ?? null), '$succes ne passe à true que si $erreurs est vide.');
    }

    public function test_creation_description_facultative_limitee_a_500_caracteres(): void
    {
        $donnees = self::VALIDE;
        $donnees['description'] = str_repeat('a', 501);
        $this->verifierQue(in_array('description', $this->cles($donnees), true), 'validerProduit refuse une description de 501 caractères', "une erreur sous la clé 'description'", implode(', ', $this->cles($donnees)) ?: 'aucune erreur', 'création autonome : utilisez mb_strlen comme pour le nom.');
        $donnees['description'] = str_repeat('é', 500);
        $this->verifier([], $this->cles($donnees), 'validerProduit avec une description de 500 caractères', '500 caractères est la limite autorisée (500 compris) ; mb_strlen compte « é » comme un seul caractère.');
        $this->verifier([], $this->cles(self::VALIDE), 'validerProduit sans description', 'la description est facultative : ?? \'\' évite un avertissement quand la clé est absente.');
    }
}
