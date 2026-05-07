<?php
require_once __DIR__ . '/../config/db.php';

// Retorna tots els videojocs amb el nom del seu desenvolupador
function getAllVideojocs($pdo) {
    $sql = "SELECT v.*, d.nom AS nom_dev
            FROM videojocs v
            LEFT JOIN desenvolupadors d ON v.id_desenvolupador = d.id";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

// Retorna un sol joc per ID (consulta preparada)
function getVideojocById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM videojocs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Insereix un nou joc
function insertVideojoc($pdo, $titol, $genere, $preu, $data, $id_dev) {
    $stmt = $pdo->prepare(
        "INSERT INTO videojocs (titol, genere, preu, data_llancament, id_desenvolupador)
         VALUES (:titol, :genere, :preu, :data, :id_dev)"
    );
    $stmt->execute([':titol'=>$titol, ':genere'=>$genere,
                    ':preu'=>$preu, ':data'=>$data, ':id_dev'=>$id_dev]);
}

// Actualitza un joc existent
function updateVideojoc($pdo, $id, $titol, $genere, $preu, $data, $id_dev) {
    $stmt = $pdo->prepare(
        "UPDATE videojocs SET titol=:titol, genere=:genere,
         preu=:preu, data_llancament=:data, id_desenvolupador=:id_dev
         WHERE id=:id"
    );
    $stmt->execute([':titol'=>$titol, ':genere'=>$genere, ':preu'=>$preu,
                    ':data'=>$data, ':id_dev'=>$id_dev, ':id'=>$id]);
}

// Esborra un joc
function deleteVideojoc($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM videojocs WHERE id = :id");
    $stmt->execute([':id' => $id]);
}
