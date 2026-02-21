<?php
$pageTitle = 'Cours - ' . KEYCE_SITE_NAME;
require_once __DIR__ . '/../includes/header.php';

$pdo = getDb();

// Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $code = trim($_POST['code'] ?? '');
    $intitule = trim($_POST['intitule'] ?? '');
    $formateur_id = !empty($_POST['formateur_id']) ? (int) $_POST['formateur_id'] : null;
    $nombre_heures = (int) ($_POST['nombre_heures'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    if ($code && $intitule) {
        $stmt = $pdo->prepare('INSERT INTO cours (code, intitule, formateur_id, nombre_heures, description) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$code, $intitule, $formateur_id, $nombre_heures, $description]);
        header('Location: index.php?page=cours&added=1');
        exit;
    }
}

$cours = $pdo->query("
    SELECT c.id, c.code, c.intitule, c.nombre_heures, c.description, f.nom AS formateur_nom
    FROM cours c
    LEFT JOIN formateurs f ON c.formateur_id = f.id
    ORDER BY c.code
")->fetchAll();
$formateurs = $pdo->query('SELECT id, nom, email FROM formateurs ORDER BY nom')->fetchAll();
?>

<h1>Cours</h1>

<?php if (!empty($_GET['added'])): ?>
<p class="success">Cours ajouté.</p>
<?php endif; ?>

<section class="form-section">
    <h2>Ajouter un cours</h2>
    <form method="post" class="form-inline">
        <input type="hidden" name="action" value="add">
        <label><span>Code</span> <input type="text" name="code" required placeholder="ex: DEV101"></label>
        <label><span>Intitulé</span> <input type="text" name="intitule" required placeholder="Développement Web"></label>
        <label><span>Heures</span> <input type="number" name="nombre_heures" value="0" min="0"></label>
        <label><span>Formateur</span>
            <select name="formateur_id">
                <option value="">— Aucun —</option>
                <?php foreach ($formateurs as $f): ?>
                <option value="<?= (int) $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><span>Description</span> <textarea name="description" rows="1" placeholder="Optionnel"></textarea></label>
        <button type="submit">Ajouter</button>
    </form>
</section>

<section class="table-section">
    <h2>Liste des cours</h2>
    <?php if (count($cours)): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Heures</th>
                <th>Formateur</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cours as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['code']) ?></td>
                <td><?= htmlspecialchars($c['intitule']) ?></td>
                <td><?= (int) $c['nombre_heures'] ?> h</td>
                <td><?= htmlspecialchars($c['formateur_nom'] ?? '—') ?></td>
                <td>
                    <a href="index.php?page=cours-edit&id=<?= (int) $c['id'] ?>">Modifier</a>
                    <a href="index.php?page=cours-delete&id=<?= (int) $c['id'] ?>" class="link-delete" onclick="return confirm('Supprimer ce cours ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>Aucun cours. Utilisez le formulaire ci-dessus pour en ajouter.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
