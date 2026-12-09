<?php
declare(strict_types=1);

/**
 * Zona «Core»: la fontanería común. Casi todo viene hecho; los huecos están en el enrutador
 * (hueco 1) y en la plantilla común (huecos 46 a 49).
 */
return [
    'zona' => [
        'id'          => 'core',
        'nombre'      => 'Core',
        'descripcion' => 'Lo que usan todas las demás partes: el enrutador, la clase base de los controladores y los modelos, la conexión con la base de datos y la plantilla común de las páginas.',
    ],
    'regiones' => [
        [
            'id'       => 'router',
            'nombre'   => 'Router',
            'capa'     => 'core',
            'archivo'  => 'app/core/Router.php',
            'caja'     => [9, 0, 13, 3],
            'resumen'  => 'Es la puerta de entrada de cada petición. `public/index.php` crea el enrutador y le pasa `$_GET`; él decide qué controlador y qué método se ejecutan.',
            'huecos'   => [
                [
                    'numero'   => 1,
                    'titulo'   => 'Del texto de la URL al método del controlador',
                    'donde'    => 'Router::despachar()',
                    'que_hacer' => 'Leer `controlador` y `accion` de la URL, comprobar que existen y ejecutar la acción. Si algo no es válido, responder con la página 404.',
                    'pistas'   => [
                        'Piensa en la URL `index.php?controlador=elementos&accion=listar`. Necesitas dos valores de `$parametros`. ¿Qué valor por defecto debe tener cada uno cuando faltan? (`index.php` a secas lleva al inicio).',
                        '`self::RUTAS` es una lista blanca: comprueba con `isset()` que el nombre pedido es una de sus claves antes de usarlo. Una clase se puede crear a partir de una variable (`new $nombreClase($argumento)`) y un método se puede llamar igual (`$objeto->$nombreMetodo()`).',
                        'Para el 404 no hace falta una vista nueva: `Controller` ya tiene `noEncontrado()`. Para decidir si la acción es válida, `method_exists()` es el primer paso, pero no basta: la URL no debe poder llamar al constructor ni a métodos heredados. `ReflectionMethod` te dice si un método es público (`isPublic()`), si es el constructor (`isConstructor()`) y en qué clase está declarado (`getDeclaringClass()`).',
                    ],
                    'probar'   => 'Abre `index.php?controlador=zzz` y `index.php?controlador=elementos&accion=__construct`: las dos deben mostrar la página 404. `index.php` sin parámetros debe llevar al inicio (o al acceso si no hay sesión).',
                ],
            ],
        ],
        [
            'id'       => 'controller',
            'nombre'   => 'Controller',
            'capa'     => 'core',
            'archivo'  => 'app/core/Controller.php',
            'caja'     => [13, 0, 17, 3],
            'estado'   => 'dado',
            'resumen'  => 'Clase base de todos los controladores. Ya está hecha. Te regala: `render()` (pinta una vista dentro de la plantilla y convierte cada clave del array en una variable), `redirigir()`, `esPost()`, `avisar()` (deja un mensaje para la página siguiente), `noEncontrado()` y el objeto `$this->autenticacion`.',
            'huecos'   => [],
        ],
        [
            'id'       => 'modelo',
            'nombre'   => 'Modelo',
            'capa'     => 'core',
            'archivo'  => 'app/core/Modelo.php',
            'caja'     => [9, 3, 11, 5],
            'estado'   => 'dado',
            'resumen'  => 'Clase base de los modelos. Ya está hecha. Recibe la base de datos al crearse y te da `$this->conexion()`, que devuelve la conexión PDO lista para `prepare()`.',
            'huecos'   => [],
        ],
        [
            'id'       => 'database',
            'nombre'   => 'Database',
            'capa'     => 'core',
            'archivo'  => 'app/core/Database.php',
            'caja'     => [11, 3, 14, 5],
            'estado'   => 'dado',
            'resumen'  => 'Abre la conexión PDO la primera vez que se pide y la reutiliza. Lee los datos de `app/config/config.php` (constantes `BD_*`). Ya configurada con excepciones, `FETCH_ASSOC` y sentencias preparadas reales.',
            'huecos'   => [],
        ],
        [
            'id'       => 'ayudas',
            'nombre'   => 'helpers y autoload',
            'capa'     => 'core',
            'archivo'  => 'app/core/helpers.php · autoload.php',
            'caja'     => [14, 3, 17, 5],
            'estado'   => 'dado',
            'resumen'  => '`escapar()` imprime un texto sin riesgo de XSS; `url()` construye direcciones internas; `autoload.php` carga cada clase la primera vez que se nombra. Ya están hechos: úsalos.',
            'huecos'   => [],
        ],
        [
            'id'       => 'plantilla',
            'nombre'   => 'Plantilla común',
            'capa'     => 'vista',
            'archivo'  => 'app/views/layout/cabeceraView.php',
            'caja'     => [9, 5, 17, 8],
            'resumen'  => 'La cabecera con el menú y el pie que rodean a todas las pantallas. Sus huecos dependen de `Auth` (quién eres y qué puedes hacer) y de los avisos que dejan los controladores.',
            'huecos'   => [
                [
                    'numero'   => 46,
                    'titulo'   => 'Nombre y rol del usuario',
                    'donde'    => 'cabeceraView.php · barra superior',
                    'que_hacer' => 'Mostrar en la barra superior el nombre y el rol de la persona con sesión iniciada.',
                    'pistas'   => [
                        '`$autenticacion` está disponible en todas las vistas. `usuarioActual()` devuelve una fila de `usuarios` (con las claves `nombre_usuario`, `rol`…) o `null`.',
                        'Guarda el resultado en una variable y comprueba que no sea `null` antes de usarlo.',
                        'Todo texto que viene de la base de datos se imprime con `escapar()`.',
                    ],
                    'probar'   => 'Entra como `editor@example.com`: arriba debe verse «Editor · edicion».',
                ],
                [
                    'numero'   => 47,
                    'titulo'   => 'Menú «Administración» solo para administración',
                    'donde'    => 'cabeceraView.php · menú',
                    'que_hacer' => 'Mostrar el elemento de menú «Administración» únicamente si el usuario tiene permiso de administración.',
                    'pistas'   => [
                        '`tienePermiso()` devuelve un booleano: es lo que necesita un `if`.',
                        'Un `if` puede abrirse en un trozo de PHP y cerrarse en otro: `<?php if (...): ?> … <?php endif; ?>`. El HTML que queda en medio solo se escribe si se cumple.',
                        'Ocultar un menú no es seguridad: el control de verdad lo hace `requerirRol()` en `AdminController`. Esto solo evita enseñar enlaces que no van a funcionar.',
                    ],
                    'probar'   => 'Entra como `editor@example.com` (no debe verse «Administración») y como `admin@example.com` (sí).',
                ],
                [
                    'numero'   => 48,
                    'titulo'   => 'Botón «Nuevo elemento» solo con permiso de edición',
                    'donde'    => 'cabeceraView.php · menú',
                    'que_hacer' => 'Escribir el botón únicamente si el usuario puede editar.',
                    'pistas'   => [
                        'Es el mismo mecanismo que en el hueco anterior, con otro rol mínimo.',
                        'Los roles son acumulativos: administración también tiene permiso de edición. Esa lógica ya la resuelve `tienePermiso()`, no tienes que repetirla aquí.',
                    ],
                    'probar'   => 'Con `consulta@example.com` no aparece el botón; con `editor@example.com` y `admin@example.com` sí.',
                ],
                [
                    'numero'   => 49,
                    'titulo'   => 'Mensajes que llegan de otra página',
                    'donde'    => 'cabeceraView.php · encima del contenido',
                    'que_hacer' => 'Mostrar el aviso pendiente guardado en la sesión (si lo hay) y borrarlo para que salga una sola vez.',
                    'pistas'   => [
                        'Los controladores llaman a `$this->avisar()` antes de redirigir. Lee `Controller::avisar()` para ver dónde guarda el mensaje y con qué forma.',
                        'Si no hay mensaje no se escribe nada. Si lo hay: un `<div class="alert alert-…">` con el texto escapado, y la clase depende del tipo (`success`, `danger`…).',
                        'Después de mostrarlo, bórralo de `$_SESSION` con `unset()`; si no, saldría en todas las páginas.',
                    ],
                    'probar'   => 'Cuando los controladores estén hechos: cambia la ubicación de un elemento. Debe aparecer el aviso verde una vez y desaparecer al recargar.',
                ],
            ],
        ],
    ],
];
