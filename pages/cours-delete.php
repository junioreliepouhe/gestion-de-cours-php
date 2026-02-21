<?php
$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    getDb()->prepare('DELETE FROM cours WHERE id = ?')->execute([$id]);
}
header('Location: index.php?page=cours');
exit;
