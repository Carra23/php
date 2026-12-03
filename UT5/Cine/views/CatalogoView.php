<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Catálogo de películas</title>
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
			<?php foreach ($peliculas as $pelicula): ?>
				<tr>
					<td><?php echo htmlspecialchars((int) $pelicula['id_pelicula']); ?></td>
					<td>
                        <!-- Ponemos el href de peliculaView directamente y volcamos el id de la pelicula en la URl -->
                        <a href="index.php?controller=pelicula&action=mostrarPelicula&id=<?php echo urlencode($pelicula['titulo']); ?>"> 
							<?php echo htmlspecialchars($pelicula['titulo']); ?></a>
                    </td>
					<td><?php echo htmlspecialchars((string) $pelicula['director']); ?></td>
					<td><?php echo htmlspecialchars((int) $pelicula['año']); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<a href="index.php" class="boton">Volver al menú</a>
</body>
</html>
