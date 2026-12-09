<?php
declare(strict_types=1);

/**
 * Plantilla de la página. Variables: $mapa (svg, ancho, alto, centros), $datosJson y $problemasEnDatos.
 */
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mapa de la práctica · Inventario CIFP</title>
  <link rel="stylesheet" href="assets/css/mapa.css">
</head>
<body>
  <header class="barra">
    <a class="marca" href="./"><img src="assets/img/logo.png" alt="CIFP Nº 1 Cuenca" height="44"></a>
    <div class="titulo">
      <h1>Mapa de la práctica</h1>
      <p>Inventario CIFP · Desarrollo Web en Entorno Servidor</p>
    </div>
    <form class="buscador" role="search" onsubmit="return false">
      <label for="buscador" class="solo-lectores">Buscar un hueco por su número o una clase por su nombre</label>
      <input id="buscador" type="search" placeholder="Nº de hueco o clase (p. ej. 47, Auth)" autocomplete="off">
    </form>
    <button type="button" class="boton" id="abrir-itinerario">Itinerario</button>
    <div class="avance" aria-live="polite"><span id="avance-texto">0 / <?= (int) json_decode($datosJson, true)['totalHuecos'] ?></span> huecos hechos
      <div class="avance-barra"><div id="avance-relleno"></div></div></div>
  </header>

  <?php if ($problemasEnDatos !== []): ?>
    <div class="problemas" role="alert">
      <strong>Los datos del mapa tienen errores:</strong>
      <ul><?php foreach ($problemasEnDatos as $problema): ?><li><?= escapar($problema) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <main class="disposicion">
    <section class="zona-mapa" aria-label="Mapa">
      <?= $mapa['svg'] ?>
      <ul class="leyenda" aria-label="Leyenda">
        <li><span class="muestra capa-core"></span>Core</li>
        <li><span class="muestra capa-modelo"></span>Modelo</li>
        <li><span class="muestra capa-controlador"></span>Controlador</li>
        <li><span class="muestra capa-vista"></span>Vista</li>
        <li><span class="muestra capa-bd"></span>Base de datos</li>
        <li><span class="muestra capa-apuntes"></span>Apuntes (para leer)</li>
        <li><span class="muestra dado"></span>Ya hecho (sin huecos)</li>
        <li><span class="muestra frontera"></span>Frontera entre zonas</li>
      </ul>
    </section>

    <aside class="panel" id="panel" aria-live="polite" tabindex="-1">
      <div class="bienvenida">
        <h2>Cómo leer este mapa</h2>
        <p>Cada <strong>zona</strong> es una parte de la aplicación (acceso, inventario, administración…). Cada <strong>región</strong> es una clase o una pantalla, coloreada según su capa del patrón MVC.</p>
        <p>Las regiones <strong>vecinas</strong> trabajan juntas: si programas el modelo <code>Elemento</code>, a su lado está el controlador y las pantallas que lo usan.</p>
        <ul>
          <li><strong>Pulsa una región</strong> para ver sus huecos (los <code>TODO</code> numerados del código) y las <em>carreteras</em> que la unen con otras.</li>
          <li>Cada hueco tiene una explicación, <strong>tres pistas</strong> que se descubren de una en una y una forma de <strong>comprobarlo</strong> en el navegador.</li>
          <li>Marca los huecos que vayas terminando: el mapa guarda tu avance en este navegador.</li>
          <li>¿Sin saber por dónde empezar? Abre el <strong>Itinerario</strong>.</li>
        </ul>
        <p class="nota">Las pistas te orientan, pero no te dan el código: la práctica es tuya.</p>
        <p class="vacio">Tu avance y las pistas que has descubierto se guardan en este navegador. <button type="button" class="enlace" data-accion="reiniciar">Empezar de cero</button></p>
        <h3>Zonas</h3>
        <ul class="lista-zonas" id="lista-zonas"></ul>
      </div>
    </aside>
  </main>

  <dialog id="itinerario" aria-labelledby="itinerario-titulo">
    <form method="dialog" class="cerrar"><button aria-label="Cerrar">×</button></form>
    <h2 id="itinerario-titulo">Itinerario recomendado</h2>
    <p>Cada etapa deja la aplicación en un estado que puedes probar en el navegador. Pulsa un número para ir a su hueco.</p>
    <div id="itinerario-lista"></div>
  </dialog>

  <dialog id="imagen-ampliada" class="dialogo-imagen">
    <form method="dialog" class="cerrar"><button aria-label="Cerrar">×</button></form>
    <img alt="" id="imagen-ampliada-img">
  </dialog>

  <script type="application/json" id="datos-mapa"><?= $datosJson ?></script>
  <script src="assets/js/mapa.js"></script>
</body>
</html>
