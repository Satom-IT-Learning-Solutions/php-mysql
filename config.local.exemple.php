<?php
// Copiez ce fichier en « config.local.php » (à la racine du dépôt) seulement si
// votre MySQL n'utilise pas les réglages de XAMPP (utilisateur root sans mot de passe).
// « config.local.php » est ignoré par Git : votre mot de passe ne sera jamais publié.
// Exemple pour Linux (MariaDB installé avec apt, voir docs/00-installation.md) :
return [
    'hote' => 'localhost',
    'port' => 3306,
    'utilisateur' => 'etudiant',
    'mot_de_passe' => 'etudiant',
];
