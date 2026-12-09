<?php
declare(strict_types=1);

/** Zona «Base de datos»: las seis tablas de `db/schema.sql`. Sin huecos: es la referencia para escribir el SQL. */
return [
    'zona' => [
        'id'          => 'basedatos',
        'nombre'      => 'Base de datos',
        'descripcion' => 'El mar sobre el que se apoya todo: las seis tablas de `practica_inventario`. Aquí no hay nada que programar, pero el SQL de los modelos tiene que ajustarse a esta estructura.',
    ],
    'regiones' => [
        [
            'id'      => 'tabla-usuarios',
            'nombre'  => 'usuarios',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [1, 17, 5, 19],
            'estado'  => 'dado',
            'resumen' => 'Columnas: `id_usuario`, `nombre_usuario`, `email` (único), `password`, `rol` (`administracion`, `edicion` o `consulta`), `activo` (1 o 0) y `creado_en_usuario`. La usa el modelo `UsuarioModel`.',
            'huecos'  => [],
        ],
        [
            'id'      => 'tabla-categorias',
            'nombre'  => 'categorias',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [5, 17, 9, 19],
            'estado'  => 'dado',
            'resumen' => 'Columnas: `id_categoria` y `nombre_categoria` (único). La usa el modelo `CategoriaModel`; cada elemento apunta a una por `id_categoria`.',
            'huecos'  => [],
        ],
        [
            'id'      => 'tabla-ubicaciones',
            'nombre'  => 'ubicaciones',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [9, 17, 13, 19],
            'estado'  => 'dado',
            'resumen' => 'Columnas: `id_ubicacion` y `descripcion_ubicacion` (única). La usa el modelo `UbicacionModel`; cada elemento tiene su ubicación actual en `id_ubicacion` y los históricos guardan el origen y el destino.',
            'huecos'  => [],
        ],
        [
            'id'      => 'tabla-elementos',
            'nombre'  => 'elementos',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [1, 19, 5, 21],
            'estado'  => 'dado',
            'resumen' => 'Columnas: `id_elemento`, `id_categoria`, `id_ubicacion` (la actual), `descripcion_elemento`, `marca`, `modelo`, `numero_serie`, `caracteristicas`, `notas_acceso` (sensible), `estado` (cinco valores), `fecha_alta` y `creado_en_elemento`. Los elementos no se borran: cambian de estado.',
            'huecos'  => [],
        ],
        [
            'id'      => 'tabla-historial-ubicaciones',
            'nombre'  => 'historial_ubicaciones',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [5, 19, 9, 21],
            'estado'  => 'dado',
            'resumen' => 'Una fila por cambio: `id_historial_ubicacion` (clave), `id_elemento`, `id_ubicacion_origen` (`NULL` en el alta), `id_ubicacion_destino`, `fecha_cambio_ubicacion`, `id_usuario` y `motivo_cambio_ubicacion` (opcional). Se escribe en la misma transacción que actualiza `elementos`.',
            'huecos'  => [],
        ],
        [
            'id'      => 'tabla-historial-estados',
            'nombre'  => 'historial_estados',
            'capa'    => 'bd',
            'archivo' => 'db/schema.sql',
            'caja'    => [9, 19, 13, 21],
            'estado'  => 'dado',
            'resumen' => 'Una fila por cambio: `id_historial_estado` (clave), `id_elemento`, `estado_anterior` (`NULL` en el alta), `estado_nuevo`, `fecha_cambio_estado`, `id_usuario` y `motivo_cambio_estado` (obligatorio). Se escribe en la misma transacción que actualiza `elementos`.',
            'huecos'  => [],
        ],
    ],
];
