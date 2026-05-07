<?php
require_once __DIR__ . '/../model/videojoc_db.php';
$jocs = getAllVideojocs($pdo);
require 'header.php';
?>
<main>
    <h1>Catàleg complet de videojocs</h1>
    <table>
        <tr>
            <th>ID</th><th>Títol</th><th>Gènere</th>
            <th>Preu</th><th>Llançament</th><th>Desenvolupador</th><th>Accions</th>
        </tr>
        <?php foreach ($jocs as $j): ?>
        <tr>
            <td><?= $j['id'] ?></td>
            <td><?= htmlspecialchars($j['titol']) ?></td>
            <td><?= htmlspecialchars($j['genere']) ?></td>
            <td><?= number_format($j['preu'], 2) ?> €</td>
            <td><?= $j['data_llancament'] ?></td>
            <td><?= $j['nom_dev'] ?? 'No assignat' ?></td>
            <td>
                <a href="formulari_joc.php?id=<?= $j['id'] ?>">Editar</a>
                <a href="../actions/esborrar_joc.php?id=<?= $j['id'] ?>"
                   onclick="return confirm('Segur?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
<?php require 'footer.php'; ?>
