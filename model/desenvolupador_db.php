<?php
require_once __DIR__ . '/../config/db.php';

function getAllDesenvolupadors($pdo) {
    $stmt = $pdo->query("SELECT * FROM desenvolupadors ORDER BY nom");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertDesenvolupador($pdo, $nom, $pais) {
    $stmt = $pdo->prepare(
        "INSERT INTO desenvolupadors (nom, pais) VALUES (:nom, :pais)"
    );
    $stmt->execute([':nom' => $nom, ':pais' => $pais]);
}

function deleteDesenvolupador($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM desenvolupadors WHERE id = :id");
    $stmt->execute([':id' => $id]);
}
