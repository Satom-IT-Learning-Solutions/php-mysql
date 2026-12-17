<?php

$source = file_get_contents(__DIR__ . '/../starters/ex-01/index.php');
$echecs = 0;

function verifierEx01(string $nom, bool $condition, string $attendu, string $piste): void
{
    if ($condition) {
        echo "[TEST] Reussi : {$nom}\n";
        return;
    }

    echo "[TEST] Echec : {$nom}\n";
    echo "  Attendu : {$attendu}\n";
    echo "  Prochaine piste : {$piste}\n";
    global $echecs;
    $echecs++;
}

verifierEx01(
    'le nom du cours est initialise',
    str_contains($source, '$nomCours = "PHP & MySQL";'),
    'une valeur PHP "PHP & MySQL" pour $nomCours',
    'remplacez la chaine vide de $nomCours'
);

verifierEx01(
    'la date est calculee',
    str_contains($source, '$dateDuJour = date("d/m/Y");'),
    'un appel a date("d/m/Y") pour $dateDuJour',
    'recherchez la fonction PHP date et son format jour/mois/annee'
);

verifierEx01(
    'les valeurs sont affichees',
    str_contains($source, '<?= $nomCours ?>') && str_contains($source, '<?= $dateDuJour ?>'),
    'l affichage PHP de $nomCours et $dateDuJour',
    'placez les valeurs dans des zones PHP de la page HTML'
);

exit($echecs === 0 ? 0 : 1);
