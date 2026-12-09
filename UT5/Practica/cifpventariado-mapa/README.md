# Mapa de la práctica

Sitio web de ayuda para la práctica «Inventario CIFP». Dibuja la aplicación como un **mapa**:

- cada **zona** es una parte de la aplicación (Core, Acceso y permisos, Inventario, Administración, Panel de inicio) y dos islas aparte: **Base de datos** (las seis tablas) y **Apuntes** (filtros SQL, XSS, CSRF, HTTPS y sesiones, y autoload; son para leer, no tienen huecos);
- cada **región** es una clase o una pantalla, coloreada según su capa (core, modelo, controlador, vista, base de datos);
- las regiones **vecinas** trabajan juntas; las **carreteras** (se dibujan al pulsar una región) muestran qué clase usa a cuál;
- dentro de cada región están sus **huecos** (`TODO 1` … `TODO 95`): qué hay que hacer, tres pistas que se descubren de una en una y cómo probarlo en el navegador.

Las pistas orientan, pero no dan el código. La solución completa está en `../cifpventariado-solucion/`.

## Puesta en marcha (XAMPP)

1. Copia esta carpeta a `htdocs` de XAMPP (en Mac: `/Applications/XAMPP/xamppfiles/htdocs/`).
2. Arranca Apache desde el panel de XAMPP.
3. Abre <http://localhost/cifpventariado-mapa/>.

No necesita base de datos, ni Internet, ni instalar nada. Requiere PHP 8.1 o superior.

Alternativa sin XAMPP: `php -S 127.0.0.1:8080` dentro de esta carpeta y abrir <http://127.0.0.1:8080/>.

## Uso

- **Pulsa una región** para abrir su panel. Con el teclado: Tab y Enter.
- **Buscador**: escribe un número de hueco (`47`) o parte del nombre de una clase (`Auth`) y pulsa Enter.
- **Niveles**: cada hueco lleva su etiqueta (N1 a N4). N1 Imprescindible, N2 Catálogos, N3 Ampliación (históricos, panel, usuarios), N4 Extras (filtros, paginación y CSRF).
- **Itinerario**: orden recomendado de trabajo por niveles, con enlace a cada hueco.
- **Pistas**: se descubren de una en una y quedan guardadas: al volver otro día siguen a la vista.
- **Hecho**: marca cada hueco que termines. El avance se guarda en el navegador (`localStorage`) y se refleja en las barras del mapa. «Empezar de cero» (en el panel de bienvenida) borra marcas y pistas.
- **Imágenes de ejemplo**: el número rojo de cada imagen es el del hueco (`TODO N`).
- Se puede enlazar a un hueco: `#hueco-23`, o a una región: `#elemento`.

## Estructura

| Ruta | Contenido |
|---|---|
| `index.php` | Punto de entrada: carga datos, genera el mapa y muestra la página |
| `datos/*.php` | Un archivo por zona con sus regiones y huecos (`apuntes.php`: regiones con `contenido` en vez de huecos); `conexiones.php` (carreteras), `itinerario.php` y `niveles.php` (nivel de cada hueco) |
| `src/CargadorDatos.php` | Lee los datos y **comprueba su coherencia** (95 huecos, cada uno en un solo nivel, sin repetidos, sin regiones solapadas) |
| `src/GeneradorMapaSvg.php` | Dibuja el SVG a partir de las cajas de las regiones |
| `vistas/pagina.php` | Plantilla HTML |
| `assets/` | CSS, JavaScript, logo e imágenes de las pantallas |

Si editas los datos y algo no cuadra, la página muestra un aviso rojo con los errores.

## Añadir o cambiar contenido

- **Un hueco**: edita el archivo de su zona en `datos/`. Campos: `numero`, `titulo`, `donde`, `que_hacer`, `pistas` (lista), `probar` Los textos admiten `` `código` `` y `**negrita**`.
- **Una región**: `caja` es `[columna inicial, fila inicial, columna final, fila final]` sobre una cuadrícula de 28 × 21. Las cajas no pueden solaparse.
- **Una carretera**: una línea en `datos/conexiones.php`.
- Si cambia el número total de huecos, actualiza `TOTAL_HUECOS` en `index.php`.
