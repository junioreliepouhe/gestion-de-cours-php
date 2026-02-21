<?php
$pageTitle = 'Créer un compte - ' . KEYCE_SITE_NAME;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$nom || !$email || !$password) {
        $error = 'Tous les champs sont requis.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($password !== $password2) {
        $error = 'Les deux mots de passe ne correspondent pas.';
    } else {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO utilisateurs (email, mot_de_passe, nom, role) VALUES (?, ?, ?, ?)')
                ->execute([$email, $hash, $nom, 'formateur']);
            $success = 'Compte créé ! Vous pouvez maintenant vous connecter.';
        }
    }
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
        <p class="tagline">Créer un compte</p>
        <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
        <p><a href="index.php?page=login" class="btn-link">Se connecter</a></p>
        <?php else: ?>
        <form method="post" class="form-login">
            <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <label>
                <span>Nom complet</span>
                <input type="text" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </label>
            <label>
                <span>Email</span>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </label>
            <label>
                <span>Mot de passe (min. 6 caractères)</span>
                <input type="password" name="password" required minlength="6">
            </label>
            <label>
                <span>Confirmer le mot de passe</span>
                <input type="password" name="password2" required minlength="6">
            </label>
            <button type="submit">Créer mon compte</button>
        </form>
        <p class="login-hint"><a href="index.php?page=login" class="btn-link">Déjà un compte ? Se connecter</a></p>
        <?php endif; ?>
    </div>
    <footer class="site-footer">
        <p>Keyce – Informatique & Intelligence Artificielle · www.keyce-it.fr</p>
    </footer>
</body>
</html>
