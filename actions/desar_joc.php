<?php
require_once __DIR__ . '/../model/videojoc_db.php';

// Recollim les dades del formulari
$titol  = $_POST['titol']  ?? '';
$genere = $_POST['genere'] ?? '';
$preu   = $_POST['preu']   ?? 0;
$data   = $_POST['data']   ?? null;
$id_dev = $_POST['id_dev'] ?? null;
$id     = $_POST['id']     ?? null;

if ($id) {
    // Si hi ha ID, actualitzem
    updateVideojoc($pdo, $id, $titol, $genere, $preu, $data, $id_dev);
} else {
    // Si no, inserim
    insertVideojoc($pdo, $titol, $genere, $preu, $data, $id_dev);
}

// Redirigim a la llista (mai mostrem res des d'un action)
header("Location: ../views/llista.php");
exit;
