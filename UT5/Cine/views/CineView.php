<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Home de la web</h1>
    
    <a href="index.php?controller=pelicula&action=listarPeliculas" class="boton">Mostrar catálogo de películas</a>

    <form action="index.php" method="GET">
        <input type="hidden" name="controller" value="pelicula">
        <input type="hidden" name="action" value="mostrarPelicula">
        <input type="text" name="id" placeholder="Título de la película">
        <button type="submit">Buscar película</button>
    </form>
</body>
</html>