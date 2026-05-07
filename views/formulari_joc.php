<?php
require_once __DIR__ . '/../model/videojoc_db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

$id  = $_GET['id'] ?? null;
$joc = $id ? getVideojocById($pdo, $id) : null;
$devs = getAllDesenvolupadors($pdo);

require 'header.php';
?>
<main>
    <h1><?= $joc ? "Editar: " . htmlspecialchars($joc['titol']) : "Afegir un nou videojoc" ?></h1>
    <form method="POST" action="../actions/desar_joc.php">
        <?php if ($joc): ?>
            <input type="hidden" name="id" value="<?= $joc['id'] ?>">
        <?php endif; ?>

        <label>Títol del Videojoc:</label>
        <input type="text" name="titol" placeholder="Ex: Elden Ring"
               value="<?= htmlspecialchars($joc['titol'] ?? '') ?>" required>

        <label>Gènere:</label>
        <input type="text" name="genere" placeholder="Ex: RPG, Acció..."
               value="<?= htmlspecialchars($joc['genere'] ?? '') ?>">

        <label>Preu (€):</label>
        <input type="number" step="0.01" name="preu"
               value="<?= $joc['preu'] ?? '' ?>">

        <label>Data de Llançament:</label>
        <input type="date" name="data"
               value="<?= $joc['data_llancament'] ?? '' ?>">

        <label>Desenvolupador:</label>
        <select name="id_dev">
            <option value="">-- Selecciona un desenvolupador --</option>
            <?php foreach ($devs as $d): ?>
            <option value="<?= $d['id'] ?>"
                <?= ($joc['id_desenvolupador'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['nom']) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"><?= $joc ? "Guardar Canvis" : "Crear Videojoc" ?></button>
        <a href="llista.php">Cancel·lar</a>
    </form>
</main>
<?php require 'footer.php'; ?>
