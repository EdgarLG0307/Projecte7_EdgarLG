<?php
require_once __DIR__ . '/../model/desenvolupador_db.php';
$devs = getAllDesenvolupadors($pdo);
require 'header.php';
?>
<main>
    <h1>Desenvolupadors</h1>
    <table>
        <tr><th>ID</th><th>Nom</th><th>País</th><th>Accions</th></tr>
        <?php foreach ($devs as $d): ?>
        <tr>
            <td><?= $d['id'] ?></td>
            <td><?= htmlspecialchars($d['nom']) ?></td>
            <td><?= htmlspecialchars($d['pais']) ?></td>
            <td>
                <a href="../actions/esborrar_dev.php?id=<?= $d['id'] ?>"
                   onclick="return confirm('Segur?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
<?php require 'footer.php'; ?>
