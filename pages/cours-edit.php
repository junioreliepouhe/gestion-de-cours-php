<?php
$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php?page=cours');
    exit;
}

$pdo = getDb();
$cours = $pdo->prepare('SELECT * FROM cours WHERE id = ?');
$cours->execute([$id]);
$cours = $cours->fetch();
if (!$cours) {
    header('Location: index.php?page=cours');
    exit;
}

$pageTitle = 'Modifier le cours - ' . KEYCE_SITE_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $intitule = trim($_POST['intitule'] ?? '');
    $formateur_id = !empty($_POST['formateur_id']) ? (int) $_POST['formateur_id'] : null;
    $nombre_heures = (int) ($_POST['nombre_heures'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    if ($code && $intitule) {
        $stmt = $pdo->prepare('UPDATE cours SET code = ?, intitule = ?, formateur_id = ?, nombre_heures = ?, description = ? WHERE id = ?');
        $stmt->execute([$code, $intitule, $formateur_id, $nombre_heures, $description, $id]);
        header('Location: index.php?page=cours&updated=1');
        exit;
    }
    $error = 'Code et intitulé requis.';
}

$formateurs = $pdo->query('SELECT id, nom FROM formateurs ORDER BY nom')->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<h1>Modifier le cours</h1>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post" class="form-edit">
    <label><span>Code</span> <input type="text" name="code" required value="<?= htmlspecialchars($cours['code']) ?>"></label>
    <label><span>Intitulé</span> <input type="text" name="intitule" required value="<?= htmlspecialchars($cours['intitule']) ?>"></label>
    <label><span>Nombre d'heures</span> <input type="number" name="nombre_heures" value="<?= (int) $cours['nombre_heures'] ?>" min="0"></label>
    <label><span>Formateur</span>
        <select name="formateur_id">
            <option value="">— Aucun —</option>
            <?php foreach ($formateurs as $f): ?>
            <option value="<?= (int) $f['id'] ?>" <?= (int) $cours['formateur_id'] === (int) $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label><span>Description</span> <textarea name="description" rows="3"><?= htmlspecialchars($cours['description'] ?? '') ?></textarea></label>
    <div class="form-actions">
        <button type="submit">Enregistrer</button>
        <a href="index.php?page=cours" class="btn-cancel">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
