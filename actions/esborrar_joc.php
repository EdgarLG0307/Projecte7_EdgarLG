<?php
require_once __DIR__ . '/../model/videojoc_db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    deleteVideojoc($pdo, (int)$id);
}
header("Location: ../views/llista.php");
exit;
