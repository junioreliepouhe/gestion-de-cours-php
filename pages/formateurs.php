<?php
$pageTitle = 'Formateurs - ' . KEYCE_SITE_NAME;
require_once __DIR__ . '/../includes/header.php';

$pdo = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    if ($nom && $email) {
        $stmt = $pdo->prepare('INSERT INTO formateurs (nom, email, telephone) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $email, $telephone ?: null]);
        header('Location: index.php?page=formateurs&added=1');
        exit;
    }
}

$formateurs = $pdo->query('SELECT * FROM formateurs ORDER BY nom')->fetchAll();
?>

<h1>Formateurs</h1>

<?php if (!empty($_GET['added'])): ?>
<p class="success">Formateur ajouté.</p>
<?php endif; ?>

<section class="form-section">
    <h2>Ajouter un formateur</h2>
    <form method="post" class="form-inline">
        <input type="hidden" name="action" value="add">
        <label><span>Nom</span> <input type="text" name="nom" required placeholder="Nom complet"></label>
        <label><span>Email</span> <input type="email" name="email" required placeholder="email@keyce-it.fr"></label>
        <label><span>Téléphone</span> <input type="text" name="telephone" placeholder="Optionnel"></label>
        <button type="submit">Ajouter</button>
    </form>
</section>

<section class="table-section">
    <h2>Liste des formateurs</h2>
    <?php if (count($formateurs)): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($formateurs as $f): ?>
            <tr>
                <td><?= htmlspecialchars($f['nom']) ?></td>
                <td><?= htmlspecialchars($f['email']) ?></td>
                <td><?= htmlspecialchars($f['telephone'] ?? '—') ?></td>
                <td>
                    <a href="index.php?page=formateur-edit&id=<?= (int) $f['id'] ?>">Modifier</a>
                    <a href="index.php?page=formateur-delete&id=<?= (int) $f['id'] ?>" class="link-delete" onclick="return confirm('Supprimer ce formateur ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>Aucun formateur. Ajoutez-en un avec le formulaire ci-dessus.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
