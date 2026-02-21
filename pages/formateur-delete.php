<?php
$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    getDb()->prepare('DELETE FROM formateurs WHERE id = ?')->execute([$id]);
}
header('Location: index.php?page=formateurs');
exit;
