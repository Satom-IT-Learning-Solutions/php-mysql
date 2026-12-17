<?php
// Fonctions de connexion des utilisateurs.
// L'utilisateur connecté est repéré par $_SESSION['utilisateur'], qui contient son id.

// EXEMPLE COMMENTÉ : isset(...) vaut true si la clé existe dans la session.
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

// TODO 2 : verifierConnexion cherche l'utilisateur $identifiant avec une requête préparée
//          (SELECT id, mot_de_passe FROM utilisateurs WHERE identifiant = :identifiant).
//          S'il existe ET que password_verify($motDePasse, son hachage) répond true,
//          retournez son id (converti en entier) ; dans tous les autres cas, retournez null.
function verifierConnexion(PDO $pdo, string $identifiant, string $motDePasse): ?int
{
    return null;
}

// TODO 3 : connecter change l'identifiant de session avec session_regenerate_id(true),
//          puis range $id dans $_SESSION['utilisateur'].
function connecter(int $id): void
{
}
