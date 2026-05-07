<?php require 'header.php'; ?>
<main>
    <h1>Afegir nou desenvolupador</h1>
    <form method="POST" action="../actions/desar_dev.php">
        <label>Nom:</label>
        <input type="text" name="nom" required>

        <label>País:</label>
        <input type="text" name="pais">

        <button type="submit">Crear Desenvolupador</button>
        <a href="llista_devs.php">Cancel·lar</a>
    </form>
</main>
<?php require 'footer.php'; ?>
