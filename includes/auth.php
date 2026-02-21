<?php
/**
 * Authentification - login / logout / vérification session
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';

function estConnecte(): bool
{
    return !empty($_SESSION['utilisateur_id']);
}

function requireAuth(): void
{
    if (!estConnecte()) {
        header('Location: index.php?page=login');
        exit;
    }
}

function connecter(string $email, string $motDePasse): bool
{
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, nom, role, mot_de_passe FROM utilisateurs WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($motDePasse, $user['mot_de_passe'])) {
        return false;
    }
    $_SESSION['utilisateur_id'] = $user['id'];
    $_SESSION['utilisateur_nom'] = $user['nom'];
    $_SESSION['utilisateur_role'] = $user['role'];
    return true;
}

function deconnecter(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function utilisateur(): ?array
{
    if (!estConnecte()) {
        return null;
    }
    return [
        'id' => $_SESSION['utilisateur_id'],
        'nom' => $_SESSION['utilisateur_nom'],
        'role' => $_SESSION['utilisateur_role'],
    ];
}
