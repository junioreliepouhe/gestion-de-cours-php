<?php
$pageTitle = 'Connexion - ' . KEYCE_SITE_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password && connecter($email, $password)) {
        header('Location: index.php?page=dashboard');
        exit;
    }
    $error = 'Email ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-login">
    <div class="login-box">
        <h1>Keyce</h1>
        <p class="tagline">Gestion des cours</p>
        <form method="post" class="form-login">
            <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <label>
                <span>Email</span>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </label>
            <label>
                <span>Mot de passe</span>
                <input type="password" name="password" required>
            </label>
            <button type="submit">Se connecter</button>
        </form>
        <p class="login-hint"><a href="index.php?page=register" class="btn-link">Créer un compte</a></p>
    </div>
    <footer class="site-footer">
        <p>Keyce – Informatique & Intelligence Artificielle · www.keyce-it.fr</p>
    </footer>
</body>
</html>
