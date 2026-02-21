<?php
$pageTitle = 'Tableau de bord - ' . KEYCE_SITE_NAME;
require_once __DIR__ . '/../includes/header.php';

$pdo = getDb();
$nbCours = (int) $pdo->query('SELECT COUNT(*) FROM cours')->fetchColumn();
$nbFormateurs = (int) $pdo->query('SELECT COUNT(*) FROM formateurs')->fetchColumn();
$user = utilisateur();
?>

<h1>Tableau de bord</h1>
<p>Bienvenue, <strong><?= htmlspecialchars($user['nom']) ?></strong>.</p>

<div class="dashboard-cards">
    <a href="index.php?page=cours" class="card">
        <span class="card-number"><?= $nbCours ?></span>
        <span class="card-label">Cours</span>
    </a>
    <a href="index.php?page=formateurs" class="card">
        <span class="card-number"><?= $nbFormateurs ?></span>
        <span class="card-label">Formateurs</span>
    </a>
</div>

<section class="section-recent">
    <h2>Derniers cours</h2>
    <?php
    $cours = $pdo->query("
        SELECT c.id, c.code, c.intitule, c.nombre_heures, f.nom AS formateur_nom
        FROM cours c
        LEFT JOIN formateurs f ON c.formateur_id = f.id
        ORDER BY c.created_at DESC
        LIMIT 5
    ")->fetchAll();
    ?>
    <?php if (count($cours)): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Heures</th>
                <th>Formateur</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cours as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['code']) ?></td>
                <td><?= htmlspecialchars($c['intitule']) ?></td>
                <td><?= (int) $c['nombre_heures'] ?> h</td>
                <td><?= htmlspecialchars($c['formateur_nom'] ?? '—') ?></td>
                <td><a href="index.php?page=cours-edit&id=<?= (int) $c['id'] ?>">Modifier</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>Aucun cours pour le moment. <a href="index.php?page=cours">Ajouter un cours</a>.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
