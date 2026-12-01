<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar Prestamo</title>
</head>
<body>
    <h1>Datos</h1>
    <form action = "../index.php" method="get">
        <input type="hidden" name="controller" value="prestamo">
        <input type="hidden" name="action" value="insertarPrestamo">
        <label for="idUser">ID User</label>
        <input type="number" name="idUser" id="idUser">
        <br>
        <label for="idLibro">ID Libro</label>
        <input type="number" name="idLibro" id="idLibro">
        <br>
        <button type="submit">Enviar</button>
    </form>
    <?php if(isset($prestamo)): ?>
        <?php if($prestamo): ?>
            <h2>El prestamo se ha insertado correctamente</h2>
        <?php else: ?>
            <h2>El prestamo no se ha insertado correctamente</h2>
        <?php endif; ?>
    <?php endif; ?>
    <a href="../index.php" class="boton">Volver al menú</a>
</body>
</html>
