<?php
declare(strict_types=1);

/** Zona «Administración»: catálogos y usuarios (RF-04 y RF-07). Solo para el rol de administración. */
return [
    'zona' => [
        'id'          => 'administracion',
        'nombre'      => 'Administración',
        'descripcion' => 'Las categorías, las ubicaciones y los usuarios. Una sola pantalla y un solo controlador sirven a las tres secciones; cada sección tiene su modelo (el de usuarios está en la zona «Acceso y permisos»).',
    ],
    'regiones' => [
        [
            'id'      => 'admin-controller',
            'nombre'  => 'AdminController',
            'capa'    => 'controlador',
            'archivo' => 'app/controllers/AdminController.php',
            'caja'    => [16, 8, 20, 12],
            'resumen' => 'Un controlador para tres secciones (`categorias`, `ubicaciones`, `usuarios`). Todas las acciones exigen rol de administración. Tiene los tres modelos ya creados en el constructor. La lista blanca de secciones está en `self::SECCIONES`.',
            'huecos'  => [
                [
                    'numero'    => 42,
                    'titulo'    => 'Mostrar una sección',
                    'donde'     => 'AdminController::catalogo()',
                    'que_hacer' => 'Elegir la sección, cargar sus registros con el modelo que corresponda y pasarlo todo a la vista.',
                    'pistas'    => [
                        'La sección llega por GET. Solo vale si es una clave de `self::SECCIONES`; si no, `categorias`. Nunca uses el texto de la URL sin comprobarlo.',
                        'Cada sección se carga con un modelo distinto: un `if` o un `match` (PHP 8) sobre el nombre de la sección.',
                        'Variables que espera la vista: `seccion`, `secciones` (la lista de `self::SECCIONES`), `registros` y `titulo` (el nombre de la sección).',
                    ],
                    'probar'    => '`index.php?controlador=admin&accion=catalogo&seccion=usuarios` muestra los usuarios; con una sección inventada, las categorías.',
                ],
                [
                    'numero'    => 43,
                    'titulo'    => 'Crear o editar un registro',
                    'donde'     => 'AdminController::guardar()',
                    'que_hacer' => 'Comprobar la petición, elegir el modelo de la sección, guardar y volver a la lista con un aviso. Nivel 2: categorías y ubicaciones; la sección de usuarios es del nivel 3.',
                    'pistas'    => [
                        'POST + CSRF; después, la sección permitida. El campo oculto `id_registro` vacío es un alta; con valor, una edición.',
                        'Cada sección recibe campos distintos: categorías, `nombre_categoria`; ubicaciones, `descripcion_ubicacion`; usuarios, `nombre_usuario`, `email`, `password` y `rol`. Un `match` o un `if` por sección.',
                        'Los modelos lanzan `DomainException` (campo obligatorio, repetido, correo no válido…): captúrala y conviértela en un aviso `danger`. Al terminar, `redirigir()` a la misma sección.',
                    ],
                    'probar'    => 'Crea una categoría: aviso verde. Repite el nombre: aviso rojo y no se duplica.',
                ],
                [
                    'numero'    => 44,
                    'titulo'    => 'Borrar una categoría o ubicación',
                    'donde'     => 'AdminController::borrar()',
                    'que_hacer' => 'Borrar el registro si no se usa; si se usa, avisar.',
                    'pistas'    => [
                        'POST + CSRF. Solo se borran categorías y ubicaciones: **los usuarios no se borran** (RF-07).',
                        'El modelo decide si se puede borrar (huecos 15 y 18) y lanza `DomainException` si está en uso: capturarla y mostrarla es tu trabajo.',
                    ],
                    'probar'    => 'Borra una categoría sin elementos: desaparece. Borra una con elementos: aviso rojo y sigue ahí.',
                ],
                [
                    'numero'    => 45,
                    'titulo'    => 'Activar o desactivar a un usuario',
                    'donde'     => 'AdminController::activar()',
                    'que_hacer' => 'Invertir el estado de actividad del usuario; un administrador no puede desactivarse a sí mismo.',
                    'pistas'    => [
                        'POST + CSRF. Carga el usuario con `buscarUsuarioPorId()`: si no existe, `noEncontrado()`.',
                        'Compara el id recibido con el del usuario actual (`usuarioActual()`): si coinciden, aviso rojo y no se cambia nada (RF-07).',
                        'Si no, el nuevo estado es lo contrario del actual. Después, `redirigir()` a la sección de usuarios.',
                    ],
                    'probar'    => 'Intenta desactivarte a ti mismo: aviso rojo. Desactiva a otro: aviso verde y el interruptor cambia.',
                ],
            ],
        ],
        [
            'id'      => 'vista-catalogo',
            'nombre'  => 'Pantalla de administración',
            'capa'    => 'vista',
            'archivo' => 'app/views/admin/catalogoView.php',
            'caja'    => [20, 8, 24, 12],
            'imagen'  => 'administracion.png',
            'resumen' => 'Una sola vista para las tres secciones: pestañas, tabla y una ventana de añadir/editar compartida (`js/admin.js` la rellena al pulsar «Editar»). Variables: `$seccion`, `$titulo`, `$secciones`, `$registros`. Campos: categorías, `nombre_categoria`; ubicaciones, `descripcion_ubicacion`; usuarios, `nombre_usuario`, `email`, `password` y `rol`.',
            'huecos'  => [
                [
                    'numero'    => 89,
                    'titulo'    => 'Título de la sección',
                    'donde'     => 'catalogoView.php · cabecera',
                    'que_hacer' => 'Imprimir el título de la sección.',
                    'pistas'    => ['`$titulo`, escapado.'],
                    'probar'    => 'Cada sección muestra su nombre.',
                ],
                [
                    'numero'    => 90,
                    'titulo'    => 'Pestañas de las secciones',
                    'donde'     => 'catalogoView.php · pestañas',
                    'que_hacer' => 'Una pestaña por sección; la actual, activa.',
                    'pistas'    => [
                        '`foreach` sobre `$secciones` (clave → título). La clase `active` va en la pestaña cuya clave es `$seccion`.',
                        'El enlace es `url(\'admin\', \'catalogo\', [\'seccion\' => …])`.',
                    ],
                    'probar'    => 'Cambias de sección con las pestañas y la activa se resalta.',
                ],
                [
                    'numero'    => 91,
                    'titulo'    => 'Columnas de la tabla',
                    'donde'     => 'catalogoView.php · cabecera de la tabla',
                    'que_hacer' => 'Una columna por campo (sin la contraseña) y, en usuarios, una columna «Estado».',
                    'pistas'    => [
                        'Cada sección tiene sus campos: define en la vista un pequeño array `sección → campos` y úsalo aquí y en el hueco 92.',
                        'La contraseña nunca se muestra, ni siquiera cifrada.',
                    ],
                    'probar'    => 'Categorías: 1 columna; usuarios: nombre, correo, rol y estado.',
                ],
                [
                    'numero'    => 92,
                    'titulo'    => 'Filas y acciones',
                    'donde'     => 'catalogoView.php · cuerpo de la tabla',
                    'que_hacer' => 'Una fila por registro con sus datos y dos acciones: «Editar» y, según la sección, «Borrar» o «Activar».',
                    'pistas'    => [
                        'El botón «Editar» abre la ventana compartida y lleva `data-id-registro` y un `data-<campo>` por cada campo: `js/admin.js` los copia a los campos de la ventana. Sin contraseña.',
                        'La segunda acción es un **formulario POST** (no un enlace): borrar cambia datos, y los cambios nunca van por GET. Lleva `csrf_token`, la sección y el id en campos ocultos.',
                        'Categorías y ubicaciones: «Borrar» (con `data-confirmar`, que `js/comun.js` convierte en una pregunta de confirmación). Usuarios: «Activar/Desactivar», con icono `bi-toggle-on` o `bi-toggle-off` según el estado.',
                    ],
                    'probar'    => 'Pulsa «Editar»: la ventana se abre con los datos de esa fila. Pulsa «Borrar»: pide confirmación.',
                ],
                [
                    'numero'    => 93,
                    'titulo'    => 'Nombre del registro en singular',
                    'donde'     => 'catalogoView.php · ventana',
                    'que_hacer' => 'Poner en `data-nombre-registro` «categoría», «ubicación» o «usuario».',
                    'pistas'    => [
                        '`js/admin.js` lo usa para el título de la ventana: «Añadir categoría» / «Editar categoría».',
                        'Un array `sección → singular` resuelve las tres.',
                    ],
                    'probar'    => 'El título de la ventana nombra bien el registro en cada sección.',
                ],
                [
                    'numero'    => 94,
                    'titulo'    => 'Token y sección de la ventana',
                    'donde'     => 'catalogoView.php · campos ocultos de la ventana',
                    'que_hacer' => 'Rellenar la sección y el token CSRF. El token es del nivel 4; la sección es necesaria desde el nivel 2.',
                    'pistas'    => [
                        'El `id_registro` no hay que rellenarlo: lo escribe `js/admin.js`. Los nombres de campo son los que lee el controlador (hueco 43).',
                    ],
                    'probar'    => 'Guardar desde la ventana funciona (con los controladores hechos).',
                ],
                [
                    'numero'    => 95,
                    'titulo'    => 'Campos de la ventana según la sección',
                    'donde'     => 'catalogoView.php · cuerpo de la ventana',
                    'que_hacer' => 'Escribir los campos de la sección actual.',
                    'pistas'    => [
                        'Categorías: `nombre_categoria`. Ubicaciones: `descripcion_ubicacion`. Usuarios: `nombre_usuario`, `email`, `password` y `rol`.',
                        'El nombre de cada campo (`name`) debe ser el nombre de la columna: así `js/admin.js` sabe qué copiar al pulsar «Editar».',
                        'El rol es un desplegable con los tres roles de `Auth::NIVELES_ROL`. La contraseña es un campo `password`: `js/admin.js` ya la hace obligatoria en el alta y opcional al editar.',
                    ],
                    'probar'    => 'Cada sección abre la ventana con sus campos. Editar un usuario sin escribir contraseña no la cambia.',
                ],
            ],
        ],
        [
            'id'      => 'categoria',
            'nombre'  => 'CategoriaModel',
            'capa'    => 'modelo',
            'archivo' => 'app/models/CategoriaModel.php',
            'caja'    => [16, 12, 20, 16],
            'resumen' => 'Tabla `categorias` (un solo campo de texto, `nombre_categoria`, único). Los fallos de reglas se lanzan como `DomainException`.',
            'huecos'  => [
                [
                    'numero'    => 13,
                    'titulo'    => 'Listar las categorías',
                    'donde'     => 'CategoriaModel::listarCategorias()',
                    'que_hacer' => 'Devolver todas las categorías ordenadas por nombre.',
                    'pistas'    => ['Sin parámetros: `query()` y `fetchAll()`. Columnas `id_categoria` y `nombre_categoria`.'],
                    'probar'    => 'Devuelve 11 filas con los datos de prueba.',
                ],
                [
                    'numero'    => 14,
                    'titulo'    => 'Crear o editar una categoría',
                    'donde'     => 'CategoriaModel::guardarCategoria()',
                    'que_hacer' => 'Validar el nombre y hacer `INSERT` o `UPDATE`. Devolver el id.',
                    'pistas'    => [
                        'Reglas (RF-04): el nombre es obligatorio (quita espacios con `trim`) y no se repite.',
                        'Repetido: cuenta las filas con ese nombre **y distinto id** (al editar, la propia fila no cuenta). Si hay alguna, `DomainException`.',
                        'Sin id es un `INSERT` (y `lastInsertId()` es el resultado); con id, un `UPDATE`.',
                    ],
                    'probar'    => 'Crea «Nueva»: se añade. Repite «Nueva»: error. Edita una categoría sin cambiar el nombre: no da error.',
                ],
                [
                    'numero'    => 15,
                    'titulo'    => 'Borrar una categoría',
                    'donde'     => 'CategoriaModel::borrarCategoria()',
                    'que_hacer' => 'Borrar solo si ningún elemento la usa.',
                    'pistas'    => [
                        'Cuenta los elementos con esa `id_categoria`. Si hay alguno, `DomainException` con un mensaje que lo explique.',
                        'La clave foránea ya impediría el borrado con un error técnico: la regla en el modelo sirve para dar un mensaje comprensible.',
                    ],
                    'probar'    => 'Una categoría con elementos no se borra y devuelve un mensaje claro.',
                ],
            ],
        ],
        [
            'id'      => 'ubicacion',
            'nombre'  => 'UbicacionModel',
            'capa'    => 'modelo',
            'archivo' => 'app/models/UbicacionModel.php',
            'caja'    => [20, 12, 24, 15],
            'resumen' => 'Tabla `ubicaciones` (un solo campo de texto, `descripcion_ubicacion`, único). Es casi igual que `CategoriaModel`, con una regla de borrado más estricta: las ubicaciones también se guardan en el histórico.',
            'huecos'  => [
                [
                    'numero'    => 16,
                    'titulo'    => 'Listar las ubicaciones',
                    'donde'     => 'UbicacionModel::listarUbicaciones()',
                    'que_hacer' => 'Devolver todas las ubicaciones ordenadas por descripción.',
                    'pistas'    => ['Igual que el hueco 13, con `ubicaciones`.'],
                    'probar'    => 'Devuelve 8 filas con los datos de prueba.',
                ],
                [
                    'numero'    => 17,
                    'titulo'    => 'Crear o editar una ubicación',
                    'donde'     => 'UbicacionModel::guardarUbicacion()',
                    'que_hacer' => 'Validar la descripción y hacer `INSERT` o `UPDATE`.',
                    'pistas'    => ['Igual que el hueco 14: descripción obligatoria y no repetida.'],
                    'probar'    => 'Crear, repetir y editar se comportan como en las categorías.',
                ],
                [
                    'numero'    => 18,
                    'titulo'    => 'Borrar una ubicación',
                    'donde'     => 'UbicacionModel::borrarUbicacion()',
                    'que_hacer' => 'Borrar solo si no se usa en ningún elemento ni en el histórico.',
                    'pistas'    => [
                        'Hay tres sitios donde una ubicación puede estar usada: `elementos.id_ubicacion`, y el origen y el destino de `historial_ubicaciones`.',
                        'Ojo: con sentencias preparadas reales, un parámetro con nombre no se puede repetir en la misma consulta; usa un nombre distinto para cada uso.',
                    ],
                    'probar'    => 'Una ubicación con elementos no se borra. Una creada ahora y sin usar, sí.',
                ],
            ],
        ],
    ],
];
