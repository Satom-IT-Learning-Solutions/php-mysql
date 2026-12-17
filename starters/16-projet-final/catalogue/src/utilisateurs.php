<?php
// Fonctions de connexion des utilisateurs.
// L'utilisateur connecté est repéré par $_SESSION['utilisateur'], qui contient son id.

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

function verifierConnexion(PDO $pdo, string $identifiant, string $motDePasse): ?int
{
    $requete = $pdo->prepare("SELECT id, mot_de_passe FROM utilisateurs WHERE identifiant = :identifiant");
    $requete->execute(['identifiant' => $identifiant]);
    $utilisateur = $requete->fetch();
    if ($utilisateur === false) {
        return null;
    }
    if (password_verify($motDePasse, $utilisateur['mot_de_passe']) === false) {
        return null;
    }

    return (int) $utilisateur['id'];
}

function connecter(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['utilisateur'] = $id;
}

function deconnecter(): void
{
    unset($_SESSION['utilisateur']);
    session_regenerate_id(true);
}
