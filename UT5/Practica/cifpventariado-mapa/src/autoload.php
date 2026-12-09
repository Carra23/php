<?php
declare(strict_types=1);

// Carga automática de las clases de src/: CargadorDatos → src/CargadorDatos.php
spl_autoload_register(function (string $nombreClase): void {
    $archivo = __DIR__ . '/' . $nombreClase . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

/** Escapa un texto para imprimirlo en HTML. */
function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
