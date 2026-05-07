<?php
require_once __DIR__ . '/../model/desenvolupador_db.php';

$nom  = $_POST['nom']  ?? '';
$pais = $_POST['pais'] ?? '';

insertDesenvolupador($pdo, $nom, $pais);
header("Location: ../views/llista_devs.php");
exit;
