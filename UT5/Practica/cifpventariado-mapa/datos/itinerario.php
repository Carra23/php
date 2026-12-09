<?php
declare(strict_types=1);

/**
 * Orden recomendado de trabajo, por niveles (ver niveles.php). Cada paso deja la aplicación en un estado
 * que se puede probar en el navegador. 'huecos' admite números sueltos y rangos [desde, hasta].
 */
return [
    [
        'nivel'   => 1,
        'titulo'  => 'Poner en marcha la aplicación',
        'motivo'  => 'Sin enrutador no se ve ninguna página. Es el hueco más corto y el primero.',
        'huecos'  => [1],
    ],
    [
        'nivel'   => 1,
        'titulo'  => 'Entrar y salir',
        'motivo'  => 'Todo lo demás exige sesión. Aquí aprendes sesiones y roles.',
        'huecos'  => [[2, 5], [8, 9], [32, 33], [46, 48], 52],
    ],
    [
        'nivel'   => 1,
        'titulo'  => 'Leer los catálogos',
        'motivo'  => 'Los desplegables de las pantallas necesitan categorías y ubicaciones.',
        'huecos'  => [13, 16],
    ],
    [
        'nivel'   => 1,
        'titulo'  => 'Ver el inventario',
        'motivo'  => 'El listado (todavía sin filtros) y la ficha con sus datos. Es la parte más rica en SQL.',
        'huecos'  => [19, 21, 35, 36, 65, [67, 71]],
    ],
    [
        'nivel'   => 1,
        'titulo'  => 'Dar de alta y editar',
        'motivo'  => 'El formulario, la validación y la primera transacción.',
        'huecos'  => [[22, 24], [37, 39], [80, 88]],
    ],
    [
        'nivel'   => 1,
        'titulo'  => 'Cambiar ubicación y estado',
        'motivo'  => 'Dos transacciones con histórico: el corazón del dominio.',
        'huecos'  => [[25, 26], [40, 41], [76, 79]],
    ],
    [
        'nivel'   => 2,
        'titulo'  => 'Administrar categorías y ubicaciones',
        'motivo'  => 'Altas, ediciones y borrados con sus reglas, y los avisos que ve la persona.',
        'huecos'  => [[14, 15], [17, 18], [42, 44], 49, [89, 95]],
    ],
    [
        'nivel'   => 3,
        'titulo'  => 'Históricos en la ficha',
        'motivo'  => 'Leer los dos históricos y mostrarlos en pestañas.',
        'huecos'  => [27, 28, [72, 75]],
    ],
    [
        'nivel'   => 3,
        'titulo'  => 'Panel de inicio',
        'motivo'  => 'Consultas de resumen: agrupar, contar y mezclar dos tablas.',
        'huecos'  => [[29, 31], 34, [54, 59]],
    ],
    [
        'nivel'   => 3,
        'titulo'  => 'Administrar usuarios',
        'motivo'  => 'Contraseñas con hash, correo único, roles, y activar o desactivar.',
        'huecos'  => [[10, 12], 45],
    ],
    [
        'nivel'   => 4,
        'titulo'  => 'Filtros y paginación',
        'motivo'  => 'Consultas con condiciones opcionales y sentencias preparadas.',
        'huecos'  => [20, [60, 64], 66],
    ],
    [
        'nivel'   => 4,
        'titulo'  => 'Protección CSRF',
        'motivo'  => 'El token de la sesión en cada formulario y su comprobación en cada POST.',
        'huecos'  => [6, 7, 51],
    ],
    [
        'nivel'   => 4,
        'titulo'  => 'Detalles del acceso',
        'motivo'  => 'Volver a donde ibas y recordar el correo escrito.',
        'huecos'  => [50, 53],
    ],
];
