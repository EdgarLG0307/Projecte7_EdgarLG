<?php
// Paràmetres de connexió a la base de dades
$host = 'db';          // nom del servei Docker
$dbname = 'botiga';
$user = 'usuari';
$password = 'password';

try {
    // Creem la connexió PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Fem que PDO llanci excepcions en cas d'error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}
