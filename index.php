<?php
/**
 * Point d'entrée - Routeur simple
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page = $_GET['page'] ?? 'login';

// Déconnexion
if ($page === 'logout') {
    deconnecter();
    header('Location: index.php');
    exit;
}

// Pages publiques
if ($page === 'login') {
    if (estConnecte()) {
        header('Location: index.php?page=dashboard');
        exit;
    }
    require __DIR__ . '/pages/login.php';
    exit;
}
if ($page === 'register') {
    if (estConnecte()) {
        header('Location: index.php?page=dashboard');
        exit;
    }
    require __DIR__ . '/pages/register.php';
    exit;
}

// Pages protégées
requireAuth();

$allowed = ['dashboard', 'cours', 'cours-edit', 'cours-delete', 'formateurs', 'formateur-edit', 'formateur-delete'];
if (!in_array($page, $allowed, true)) {
    $page = 'dashboard';
}

$pageFile = __DIR__ . '/pages/' . $page . '.php';
if (file_exists($pageFile)) {
    require $pageFile;
} else {
    require __DIR__ . '/pages/dashboard.php';
}
