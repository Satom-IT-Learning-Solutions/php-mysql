<?php

final class EchappementTest extends ExerciceTestCase
{
    protected const EXERCICE = '05-echappement-html';

    private function echapper(string $texte): string
    {
        $this->exigerFonction('e', 'TODO 1');
        $observe = e($texte);
        if ($observe === $texte && $texte !== htmlspecialchars($texte, ENT_QUOTES, 'UTF-8')) {
            $this->todoNonComplete("e(" . var_export($texte, true) . ")", 'TODO 1 : e() retourne encore le texte sans le modifier', 'retournez htmlspecialchars($texte, ENT_QUOTES, \'UTF-8\').');
        }

        return $observe;
    }

    public function test_todo1_e_neutralise_les_balises(): void
    {
        $this->verifier('&lt;b&gt;Feutre&lt;/b&gt;', $this->echapper('<b>Feutre</b>'), "e('<b>Feutre</b>')", 'les caractères < et > doivent devenir &lt; et &gt; : c\'est le rôle de htmlspecialchars.');
    }

    public function test_todo1_e_neutralise_les_apostrophes_et_guillemets(): void
    {
        $this->verifier('L&#039;atelier &quot;Bleu&quot; &amp; Cie', $this->echapper('L\'atelier "Bleu" & Cie'), 'e(\'L\\\'atelier "Bleu" & Cie\')', 'sans l\'option ENT_QUOTES, l\'apostrophe n\'est pas échappée : vérifiez le 2e argument de htmlspecialchars.');
    }

    public function test_todo1_e_garde_les_accents(): void
    {
        $this->verifier('Règle &lt;graduée&gt;', $this->echapper('Règle <graduée>'), "e('Règle <graduée>')", 'les accents ne doivent pas être modifiés : le 3e argument de htmlspecialchars doit être \'UTF-8\'.');
    }

    public function test_todo2_la_liste_n_interprete_pas_les_balises_des_noms(): void
    {
        [$html] = $this->rendrePage('public/index.php');
        $this->verifierQue(!str_contains($html, '<b>Feutre</b>'), 'la liste échappe le nom « <b>Feutre</b> fluo »', 'le texte &lt;b&gt;Feutre&lt;/b&gt; fluo dans le HTML', self::ligne($html, 'Feutre'), 'dans le <li>, remplacez <?= $produit[\'nom\'] ?> par <?= e($produit[\'nom\']) ?>.');
        $this->verifierQue(str_contains($html, '&lt;b&gt;Feutre&lt;/b&gt; fluo'), 'la liste affiche le nom échappé', '&lt;b&gt;Feutre&lt;/b&gt; fluo dans le HTML', self::ligne($html, 'Feutre'), 'vérifiez que e() est bien complétée (TODO 1).');
    }

    public function test_todo3_le_produit_vedette_est_affiche_en_entier(): void
    {
        [$html] = $this->rendrePage('public/index.php');
        $this->verifierQue(str_contains($html, '<h2>Cahier &lt;A5&gt;</h2>'), 'le titre affiche « Cahier <A5> » en entier', '<h2>Cahier &lt;A5&gt;</h2> dans le HTML', self::ligne($html, '<h2>Cahier'), 'faites passer $nomProduit par e() dans le <h2>.');
    }

    public function test_creation_ligneProduit_construit_une_ligne_echappee(): void
    {
        $this->exigerFonction('ligneProduit', 'création autonome');
        $this->verifier('<li>Cahier — 3,20 € — En stock</li>', ligneProduit(['nom' => 'Cahier', 'prix' => 3.2, 'quantite' => 12]), 'ligneProduit(Cahier, 3.2, 12)', 'assemblez "<li>", le nom, " — ", formaterPrix, " — ", etatStock et "</li>" avec l\'opérateur . (point).');
        $this->verifier('<li>&lt;i&gt;Gomme&lt;/i&gt; — 0,80 € — Rupture</li>', ligneProduit(['nom' => '<i>Gomme</i>', 'prix' => 0.8, 'quantite' => 0]), 'ligneProduit(<i>Gomme</i>, 0.8, 0)', 'le nom doit passer par e() ; les balises <li> et </li>, elles, ne doivent pas être échappées.');
    }

    private static function ligne(string $html, string $repere): string
    {
        $position = strpos($html, $repere);

        return $position === false ? "aucun « $repere » dans la page" : trim((string) strtok(substr($html, $position), "\n"));
    }
}
