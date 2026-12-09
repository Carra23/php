<?php
declare(strict_types=1);

/**
 * Mapa de ayuda de la práctica «Inventario CIFP».
 * Se copia a la carpeta htdocs de XAMPP y se abre en http://localhost/cifpventariado-mapa/
 */

require __DIR__ . '/src/autoload.php';

const TOTAL_HUECOS = 95;

$cargadorDatos = new CargadorDatos(__DIR__ . '/datos');

// Si alguien edita los datos y se equivoca, se avisa en la propia página en vez de dibujar un mapa roto.
$problemasEnDatos = $cargadorDatos->problemas(TOTAL_HUECOS);

$zonas = $cargadorDatos->zonas();
$regiones = $cargadorDatos->regiones();
$generadorMapa = new GeneradorMapaSvg(46, 28, 23, 44);
$mapa = $generadorMapa->generar($regiones, $zonas);

// Todo lo que necesita el navegador para mostrar los paneles, en un único bloque de datos.
$datosParaNavegador = [
    'regiones'    => $regiones,
    'zonas'      => array_map(
        fn(array $zona): array => ['id' => $zona['id'], 'nombre' => $zona['nombre'], 'descripcion' => $zona['descripcion']],
        $zonas
    ),
    'conexiones'  => $cargadorDatos->conexiones(),
    'itinerario'  => $cargadorDatos->itinerario(),
    'niveles'     => $cargadorDatos->niveles(),
    'centros'     => $mapa['centros'],
    'totalHuecos' => TOTAL_HUECOS,
];
$datosJson = json_encode($datosParaNavegador, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);

require __DIR__ . '/vistas/pagina.php';
