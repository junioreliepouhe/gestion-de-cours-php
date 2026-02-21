<?php
$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php?page=formateurs');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM formateurs WHERE id = ?');
$stmt->execute([$id]);
$formateur = $stmt->fetch();
if (!$formateur) {
    header('Location: index.php?page=formateurs');
    exit;
}

$pageTitle = 'Modifier le formateur - ' . KEYCE_SITE_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    if ($nom && $email) {
        $pdo->prepare('UPDATE formateurs SET nom = ?, email = ?, telephone = ? WHERE id = ?')
            ->execute([$nom, $email, $telephone ?: null, $id]);
        header('Location: index.php?page=formateurs&updated=1');
        exit;
    }
    $error = 'Nom et email requis.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Modifier le formateur</h1>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post" class="form-edit">
    <label><span>Nom</span> <input type="text" name="nom" required value="<?= htmlspecialchars($formateur['nom']) ?>"></label>
    <label><span>Email</span> <input type="email" name="email" required value="<?= htmlspecialchars($formateur['email']) ?>"></label>
    <label><span>Téléphone</span> <input type="text" name="telephone" value="<?= htmlspecialchars($formateur['telephone'] ?? '') ?>"></label>
    <div class="form-actions">
        <button type="submit">Enregistrer</button>
        <a href="index.php?page=formateurs" class="btn-cancel">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
