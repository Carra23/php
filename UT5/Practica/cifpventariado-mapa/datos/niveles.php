<?php
declare(strict_types=1);

/**
 * Niveles de la práctica: qué es imprescindible y qué es ampliación.
 * Cada hueco está en un único nivel. 'huecos' admite números sueltos y rangos [desde, hasta].
 * `CargadorDatos::problemas()` comprueba que no falte ni sobre ninguno.
 */
return [
    1 => [
        'nombre'      => 'Imprescindible',
        'descripcion' => 'Entrar, ver el inventario, dar de alta y editar, y cambiar ubicación y estado. Con esto la aplicación funciona.',
        'huecos'      => [[1, 5], 8, 9, 13, 16, 19, [21, 26], [32, 33], [35, 41], [46, 48], 52, 65, [67, 71], [76, 82], [83, 88]],
    ],
    2 => [
        'nombre'      => 'Catálogos',
        'descripcion' => 'Administrar categorías y ubicaciones (crear, editar y borrar) y los avisos que ve la persona.',
        'huecos'      => [[14, 15], [17, 18], [42, 44], 49, [89, 95]],
    ],
    3 => [
        'nombre'      => 'Ampliación',
        'descripcion' => 'Históricos en la ficha, panel de inicio y administración de usuarios (incluido activar y desactivar).',
        'huecos'      => [[10, 12], [27, 31], 34, 45, [54, 59], [72, 75]],
    ],
    4 => [
        'nombre'      => 'Extras: filtros y CSRF',
        'descripcion' => 'Filtros combinables, paginación, protección CSRF y los detalles de uso del acceso.',
        'huecos'      => [6, 7, 20, 50, 51, 53, [60, 64], 66],
    ],
];
