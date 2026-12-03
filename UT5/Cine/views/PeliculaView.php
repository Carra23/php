<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Película</title>
</head>
<body>
    <h1>Películas</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID Película</th>
                <th>Título</th>
                <th>Director</th>
                <th>Año</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($peliculas)): ?>
                <?php foreach ($peliculas as $pelicula): ?>
                    <tr>
                        <td><?php echo (int)$pelicula['id_pelicula']; ?></td>
                        <td><?php echo htmlspecialchars((string)$pelicula['titulo']); ?></td>
                        <td><?php echo htmlspecialchars((string)$pelicula['director']); ?></td>
                        <td><?php echo (int)$pelicula['año']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">Película no encontrada</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="index.php" class="boton">Volver al menú</a>
</body>
</html>