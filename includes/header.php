<?php
$pageTitle = $pageTitle ?? KEYCE_SITE_NAME;
$user = utilisateur();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="logo">Keyce</a>
            <span class="tagline">Gestion des cours</span>
            <?php if ($user): ?>
            <nav class="nav-main">
                <a href="index.php?page=dashboard">Tableau de bord</a>
                <a href="index.php?page=cours">Cours</a>
                <a href="index.php?page=formateurs">Formateurs</a>
                <span class="user"><?= htmlspecialchars($user['nom']) ?></span>
                <a href="index.php?page=logout" class="btn-logout">Déconnexion</a>
            </nav>
            <?php endif; ?>
        </div>
    </header>
    <main class="main-content">
