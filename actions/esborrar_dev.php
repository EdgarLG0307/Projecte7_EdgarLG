<?php
require_once __DIR__ . '/../model/desenvolupador_db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    deleteDesenvolupador($pdo, (int)$id);
}
header("Location: ../views/llista_devs.php");
exit;
