<?php
declare(strict_types=1);

/** Zona «Panel de inicio»: las cifras y los últimos movimientos (RF-03). */
return [
    'zona' => [
        'id'          => 'panel',
        'nombre'      => 'Panel de inicio',
        'descripcion' => 'La primera pantalla tras entrar: cifras, elementos por categoría y últimos movimientos. Sus datos los calcula el modelo `ElementoModel` (huecos 29 a 31), de la zona Inventario.',
    ],
    'regiones' => [
        [
            'id'      => 'inicio-controller',
            'nombre'  => 'InicioController',
            'capa'    => 'controlador',
            'archivo' => 'app/controllers/InicioController.php',
            'caja'    => [17, 1, 21, 8],
            'resumen' => 'El controlador más pequeño. Pide tres conjuntos de datos al modelo `ElementoModel` y los entrega a la vista.',
            'huecos'  => [
                [
                    'numero'    => 34,
                    'titulo'    => 'Datos del panel',
                    'donde'     => 'InicioController::index()',
                    'que_hacer' => 'Pedir al modelo las cifras, los totales por categoría y los últimos movimientos y pasarlos a la vista.',
                    'pistas'    => [
                        'Las claves del array de `render()` se convierten en variables de la vista: `resumen`, `totalesPorCategoria` y `movimientos`.',
                        'Cada clave se rellena con una llamada al modelo (`$this->modeloElemento->…`, huecos 29, 30 y 31). Los últimos movimientos: los 8 más recientes.',
                    ],
                    'probar'    => 'Al entrar ves las cuatro cifras, las barras por categoría y la lista de movimientos.',
                ],
            ],
        ],
        [
            'id'      => 'vista-inicio',
            'nombre'  => 'Panel',
            'capa'    => 'vista',
            'archivo' => 'app/views/inicio/indexView.php',
            'caja'    => [21, 1, 25, 8],
            'imagen'  => 'inicio.png',
            'resumen' => 'Cuatro tarjetas, un gráfico de barras y una lista. Variables: `$resumen`, `$totalesPorCategoria`, `$movimientos`.',
            'huecos'  => [
                [
                    'numero'    => 54,
                    'titulo'    => 'Elementos registrados',
                    'donde'     => 'indexView.php · primera tarjeta',
                    'que_hacer' => 'Imprimir el total de elementos.',
                    'pistas'    => ['`$resumen[\'total\']`.'],
                    'probar'    => 'Con los datos de prueba, 36.',
                ],
                [
                    'numero'    => 55,
                    'titulo'    => 'Disponibles',
                    'donde'     => 'indexView.php · segunda tarjeta',
                    'que_hacer' => 'Imprimir los elementos disponibles (estado «alta»).',
                    'pistas'    => ['`$resumen[\'disponibles\']`.'],
                    'probar'    => 'El número baja si cambias un elemento a «baja».',
                ],
                [
                    'numero'    => 56,
                    'titulo'    => 'Pendientes de retirada',
                    'donde'     => 'indexView.php · tercera tarjeta',
                    'que_hacer' => 'Imprimir los pendientes de retirada.',
                    'pistas'    => ['`$resumen[\'pendientes_retirada\']`.'],
                    'probar'    => 'Cambia un elemento a «pendiente de retirada» y recarga.',
                ],
                [
                    'numero'    => 57,
                    'titulo'    => 'Deslocalizados',
                    'donde'     => 'indexView.php · cuarta tarjeta',
                    'que_hacer' => 'Imprimir los deslocalizados.',
                    'pistas'    => ['`$resumen[\'deslocalizados\']`.'],
                    'probar'    => 'Igual que el anterior con el estado «deslocalizado».',
                ],
                [
                    'numero'    => 58,
                    'titulo'    => 'Barras por categoría',
                    'donde'     => 'indexView.php · «Elementos por categoría»',
                    'que_hacer' => 'Un bloque por categoría con su nombre, su cantidad y una barra proporcional.',
                    'pistas'    => [
                        'El ancho de la barra es un porcentaje: la categoría con más elementos ocupa el 100 %. Necesitas ese máximo antes del `foreach` (`max()` sobre la columna de cantidades; `array_column()` la extrae).',
                        'Cuidado con dividir por cero si no hay elementos. Redondea el porcentaje a un entero.',
                    ],
                    'probar'    => 'La categoría con más elementos tiene la barra llena; las demás, proporcionales.',
                ],
                [
                    'numero'    => 59,
                    'titulo'    => 'Últimos movimientos',
                    'donde'     => 'indexView.php · lista de movimientos',
                    'que_hacer' => 'Un elemento de lista por movimiento con su icono, el número del elemento enlazado, la descripción, el texto y la fecha.',
                    'pistas'    => [
                        'El icono depende del tipo del movimiento: `bi-geo-alt` para los de ubicación y `bi-flag` para los de estado.',
                        'El número enlaza a la ficha: `url(\'elementos\', \'ver\', [\'id_elemento\' => …])`. El texto del movimiento ya viene compuesto por el modelo (clave `texto`).',
                        'La fecha llega como `2026-12-03 10:15:00`: `date(\'d/m/Y\', strtotime(...))`.',
                    ],
                    'probar'    => 'Cambia la ubicación de un elemento: es el primer movimiento de la lista.',
                ],
            ],
        ],
    ],
];
