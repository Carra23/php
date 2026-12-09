<?php
declare(strict_types=1);

/** Zona «Acceso y permisos»: quién eres y qué puedes hacer (RF-08). */
return [
    'zona' => [
        'id'          => 'acceso',
        'nombre'      => 'Acceso y permisos',
        'descripcion' => 'Todo lo que decide quién entra y qué puede hacer: la clase Auth (sesión, roles, CSRF), el controlador del formulario de acceso, la pantalla de acceso y el modelo de usuarios.',
    ],
    'regiones' => [
        [
            'id'      => 'auth-controller',
            'nombre'  => 'AuthController',
            'capa'    => 'controlador',
            'archivo' => 'app/controllers/AuthController.php',
            'caja'    => [1, 1, 5, 4],
            'resumen' => 'Procesa el formulario de acceso y cierra la sesión. Usa `UsuarioModel` para buscar a la persona y `Auth` para el token CSRF.',
            'huecos'  => [
                [
                    'numero'    => 32,
                    'titulo'    => 'Acceder: comprobar las credenciales',
                    'donde'     => 'AuthController::acceder()',
                    'que_hacer' => 'Con GET, mostrar el formulario. Con POST, comprobar el token CSRF y las credenciales; si son correctas, abrir la sesión y volver a la página pedida; si no, volver a mostrar el formulario con un mensaje.',
                    'pistas'    => [
                        'Un solo método sirve para GET y POST: `esPost()` te dice cuál es. En GET basta con el `render` que ya hay (pero ahora le pasarás el mensaje de error, que será `null` si no hay).',
                        'En POST, por orden: token CSRF; buscar al usuario por correo; comprobar que existe, que está activo y que la contraseña coincide. Usa **un único mensaje** para todos los fallos, para no revelar si falló el correo o la contraseña (RF-08).',
                        'Si todo es correcto: `session_regenerate_id(true)` (evita la fijación de sesión) y guarda el id del usuario en `$_SESSION` con la misma clave que lees en `Auth::usuarioActual()` (hueco 2). Para volver a la página pedida usa el parámetro `destino` de la URL, pero solo si empieza por `index.php`: compruébalo con una expresión regular (`preg_match`) para no abrir una redirección a otra web. Si no hay destino válido, redirige al inicio.',
                    ],
                    'probar'    => 'Contraseña mala: mensaje de error y el correo escrito se conserva. `baja@example.com` (desactivado): el mismo mensaje. `admin@example.com` con `admin123`: entras. Sin sesión, abre el listado: tras entrar debes volver a él.',
                ],
                [
                    'numero'    => 33,
                    'titulo'    => 'Salir: cerrar la sesión',
                    'donde'     => 'AuthController::salir()',
                    'que_hacer' => 'Vaciar la sesión, destruirla y volver al formulario de acceso.',
                    'pistas'    => [
                        'Dos pasos: dejar `$_SESSION` vacío y llamar a `session_destroy()`.',
                        'La redirección ya está escrita al final del método; tu código va antes.',
                    ],
                    'probar'    => 'Pulsa «Salir»: vuelves al acceso. Después, intenta abrir una página interna: debe pedirte acceso otra vez.',
                ],
            ],
        ],
        [
            'id'      => 'vista-acceso',
            'nombre'  => 'Pantalla de acceso',
            'capa'    => 'vista',
            'archivo' => 'app/views/auth/loginView.php',
            'caja'    => [5, 1, 9, 4],
            'imagen'  => 'acceso.png',
            'resumen' => 'El formulario de correo y contraseña. Es la única pantalla sin menú. Recibe del controlador la variable `$mensajeError`.',
            'huecos'  => [
                [
                    'numero'    => 50,
                    'titulo'    => 'Conservar el destino',
                    'donde'     => 'loginView.php · action del formulario',
                    'que_hacer' => 'Si la dirección trae un parámetro `destino`, el formulario debe enviarlo de nuevo al controlador.',
                    'pistas'    => [
                        'El formulario hace POST a una dirección que ya lleva `controlador` y `accion`. Tienes que añadirle `&destino=…` cuando exista.',
                        'El valor viaja dentro de una URL: codifícalo con `rawurlencode()` y escapa lo que imprimes en el atributo con `escapar()`.',
                        'La comprobación de que el destino es interno la hace el controlador (hueco 32); aquí solo se transmite.',
                    ],
                    'probar'    => 'Sin sesión, abre el listado: en el código fuente del acceso, el `action` debe terminar en `&amp;destino=…`.',
                ],
                [
                    'numero'    => 51,
                    'titulo'    => 'Token CSRF en el formulario',
                    'donde'     => 'loginView.php · campo oculto',
                    'que_hacer' => 'Poner el token CSRF de la sesión en el `value` del campo oculto.',
                    'pistas'    => [
                        'El token lo da `$autenticacion->tokenCsrf()` (hueco 6).',
                        'Aunque lo hayas generado tú, escápalo al imprimirlo en un atributo: es una buena costumbre.',
                    ],
                    'probar'    => 'Mira el código fuente de la página: el campo `csrf_token` debe tener un valor largo (64 caracteres). Si lo vacías con las herramientas del navegador y envías, el acceso debe rechazarse.',
                ],
                [
                    'numero'    => 52,
                    'titulo'    => 'Mensaje de error',
                    'donde'     => 'loginView.php · encima de los campos',
                    'que_hacer' => 'Si hay un mensaje de error, mostrarlo en un aviso rojo.',
                    'pistas'    => [
                        'La variable `$mensajeError` es `null` cuando no hay error.',
                        'El texto se escapa; la caja es un `<div class="alert alert-danger">`.',
                    ],
                    'probar'    => 'Escribe una contraseña incorrecta: debe aparecer el aviso rojo.',
                ],
                [
                    'numero'    => 53,
                    'titulo'    => 'Recordar el correo escrito',
                    'donde'     => 'loginView.php · campo de correo',
                    'que_hacer' => 'Tras un error, el campo de correo debe seguir mostrando lo que escribió la persona.',
                    'pistas'    => [
                        'Lo escrito llega en `$_POST[\'email\']`. En la primera visita (GET) no existe esa clave: usa el operador `??` para dar un valor vacío.',
                        'Va en el atributo `value`, y por tanto escapado.',
                    ],
                    'probar'    => 'Falla el acceso con un correo cualquiera: al volver a verse el formulario, el correo sigue escrito.',
                ],
            ],
        ],
        [
            'id'      => 'auth',
            'nombre'  => 'Auth',
            'capa'    => 'core',
            'archivo' => 'app/core/Auth.php',
            'caja'    => [1, 4, 6, 8],
            'resumen' => 'Quién eres y qué puedes hacer. Los controladores la usan para exigir sesión y rol; las vistas, para enseñar u ocultar botones; los formularios, para el token CSRF. Guarda solo el id del usuario en la sesión y carga la fila con `UsuarioModel`.',
            'huecos'  => [
                [
                    'numero'    => 2,
                    'titulo'    => 'Usuario con sesión iniciada',
                    'donde'     => 'Auth::usuarioActual()',
                    'que_hacer' => 'Devolver la fila del usuario cuya sesión está abierta, o `null` si no hay sesión o el usuario está desactivado.',
                    'pistas'    => [
                        'La sesión guarda solo el id, nunca la fila completa. Elige una clave (por ejemplo `id_usuario`) y úsala igual aquí y en `AuthController` (hueco 32).',
                        'Con ese id, `buscarUsuarioPorId()` (hueco 9) te da la fila. Si devuelve `null`, o el campo `activo` no es 1, el resultado es `null`: una persona puede ser desactivada mientras tiene la sesión abierta.',
                        'Antes de usar el valor de `$_SESSION` comprueba que existe y que es un entero.',
                    ],
                    'probar'    => 'Antes de entrar es `null`; tras entrar, es tu usuario. Desactiva a otro usuario desde administración: en su siguiente petición debe quedar sin sesión.',
                ],
                [
                    'numero'    => 3,
                    'titulo'    => 'Exigir sesión iniciada',
                    'donde'     => 'Auth::requerirSesion()',
                    'que_hacer' => 'Si no hay usuario, redirigir al acceso guardando la página pedida para volver a ella después.',
                    'pistas'    => [
                        'Si `usuarioActual()` no es `null`, no hay nada que hacer.',
                        'Si es `null`: `header(\'Location: …\')` seguido de `exit`. La página pedida está en `$_SERVER[\'QUERY_STRING\']`; guárdala en forma relativa (`index.php?…`) para que solo se pueda volver a páginas internas. `url()` (helpers.php) construye la dirección del acceso con el parámetro `destino`.',
                    ],
                    'probar'    => 'Sin sesión, abre `index.php?controlador=elementos&accion=listar`: te lleva al acceso y, tras entrar, vuelves al listado.',
                ],
                [
                    'numero'    => 4,
                    'titulo'    => 'Exigir un rol mínimo',
                    'donde'     => 'Auth::requerirRol()',
                    'que_hacer' => 'Exigir sesión y, además, que el rol alcance el mínimo; si no, responder 403 y terminar.',
                    'pistas'    => [
                        'Primero `requerirSesion()`; después, `tienePermiso()`.',
                        '403 es «prohibido»: `http_response_code(403)`, un mensaje sencillo y `exit`.',
                        'Esta comprobación es la importante: se hace siempre en el servidor, aunque la vista ya haya ocultado el botón.',
                    ],
                    'probar'    => 'Con `consulta@example.com`, abre `index.php?controlador=admin&accion=catalogo`: debe salir un 403.',
                ],
                [
                    'numero'    => 5,
                    'titulo'    => '¿Tiene el usuario este rol o uno superior?',
                    'donde'     => 'Auth::tienePermiso()',
                    'que_hacer' => 'Devolver `true` si el rol del usuario actual es igual o superior al mínimo pedido.',
                    'pistas'    => [
                        '`NIVELES_ROL` asigna un número a cada rol: comparar roles es comparar números.',
                        'Si no hay usuario, la respuesta es `false`.',
                        'Si el rol del usuario o el pedido no existen en `NIVELES_ROL`, también `false`: así un dato raro nunca concede permisos.',
                    ],
                    'probar'    => 'Con `edicion`: `tienePermiso(\'consulta\')` y `tienePermiso(\'edicion\')` dan `true`, y `tienePermiso(\'administracion\')` da `false`.',
                ],
                [
                    'numero'    => 6,
                    'titulo'    => 'Token CSRF de la sesión',
                    'donde'     => 'Auth::tokenCsrf()',
                    'que_hacer' => 'Devolver el token de la sesión; si todavía no existe, crearlo.',
                    'pistas'    => [
                        'Un token por sesión: la primera vez se crea y se guarda en `$_SESSION`; las siguientes se devuelve el mismo.',
                        '`random_bytes(32)` da bytes aleatorios seguros y `bin2hex()` los convierte en texto. No uses `rand()` ni `uniqid()`: son predecibles.',
                    ],
                    'probar'    => 'Dos llamadas seguidas devuelven el mismo valor (64 caracteres). Cierra la sesión y entra de nuevo: el valor cambia.',
                ],
                [
                    'numero'    => 7,
                    'titulo'    => '¿El formulario trae el token correcto?',
                    'donde'     => 'Auth::csrfValido()',
                    'que_hacer' => 'Comprobar que el token que llega por POST coincide con el de la sesión.',
                    'pistas'    => [
                        'El campo se llama `csrf_token`. Si no llega, el resultado es `false`.',
                        'Compara con `hash_equals()`: tarda lo mismo aunque difieran en la primera letra, y evita ataques de tiempo.',
                    ],
                    'probar'    => 'Borra el campo oculto con las herramientas del navegador y envía un formulario: la acción debe rechazarse.',
                ],
            ],
        ],
        [
            'id'      => 'usuario',
            'nombre'  => 'UsuarioModel',
            'capa'    => 'modelo',
            'archivo' => 'app/models/UsuarioModel.php',
            'caja'    => [6, 4, 9, 8],
            'resumen' => 'Tabla `usuarios`. Sirve a dos zonas: el acceso necesita buscar a una persona (huecos 8 y 9) y la administración necesita listar, crear, editar y activar (huecos 10 a 12). Los fallos de reglas de negocio se lanzan como `DomainException`.',
            'huecos'  => [
                [
                    'numero'    => 8,
                    'titulo'    => 'Buscar un usuario por correo',
                    'donde'     => 'UsuarioModel::buscarUsuarioPorEmail()',
                    'que_hacer' => 'Devolver la fila del usuario con ese correo (incluida su contraseña), o `null` si no existe.',
                    'pistas'    => [
                        'Sentencia preparada con un parámetro: `prepare()`, `execute([...])`, `fetch()`. Nunca pegues el correo dentro del SQL.',
                        '`fetch()` devuelve `false` cuando no hay fila; el método promete `null`.',
                    ],
                    'probar'    => 'Con `admin@example.com` devuelve una fila con `rol` = `administracion`; con un correo inventado, `null`.',
                ],
                [
                    'numero'    => 9,
                    'titulo'    => 'Buscar un usuario por id',
                    'donde'     => 'UsuarioModel::buscarUsuarioPorId()',
                    'que_hacer' => 'Lo mismo que el hueco anterior, pero por clave primaria.',
                    'pistas'    => [
                        'Es la misma forma que `buscarUsuarioPorEmail()` cambiando la columna del `WHERE`.',
                    ],
                    'probar'    => 'El id 1 devuelve al administrador; un id inexistente, `null`.',
                ],
                [
                    'numero'    => 10,
                    'titulo'    => 'Listar los usuarios',
                    'donde'     => 'UsuarioModel::listarUsuarios()',
                    'que_hacer' => 'Devolver todos los usuarios ordenados por nombre, sin la columna `password`.',
                    'pistas'    => [
                        'Nombra las columnas que quieres en el `SELECT`, en vez de `*`: así la contraseña nunca sale del modelo hacia la vista.',
                        'Sin parámetros no hace falta `prepare()`: `query()` y `fetchAll()` bastan.',
                    ],
                    'probar'    => 'Cuando esté la administración: la tabla de usuarios muestra cuatro filas y ninguna contraseña.',
                ],
                [
                    'numero'    => 11,
                    'titulo'    => 'Crear o editar un usuario',
                    'donde'     => 'UsuarioModel::guardarUsuario()',
                    'que_hacer' => 'Validar los datos y hacer `INSERT` (si no hay id) o `UPDATE` (si lo hay). Devolver el id.',
                    'pistas'    => [
                        'Valida antes de tocar la base de datos y lanza `DomainException` con un mensaje claro: el controlador la captura y se la enseña a la persona.',
                        'Correo válido: `filter_var($email, FILTER_VALIDATE_EMAIL)`. Rol permitido: `array_key_exists()` sobre `Auth::NIVELES_ROL`. Correo no repetido: cuenta filas con ese correo **y distinto id** (al editar, el propio usuario no cuenta como repetido).',
                        'En el alta la contraseña es obligatoria. En la edición, si llega vacía no se cambia: necesitas un `UPDATE` sin esa columna y otro con ella. La clave se guarda tal cual (texto plano solo de forma temporal, ver RNF-03). Tras un `INSERT`, `lastInsertId()` da el id nuevo.',
                    ],
                    'probar'    => 'Crea un usuario nuevo: aparece en la lista. Repite el correo: mensaje de error. Edita sin escribir contraseña: sigue pudiendo entrar con la antigua.',
                ],
                [
                    'numero'    => 12,
                    'titulo'    => 'Activar o desactivar',
                    'donde'     => 'UsuarioModel::cambiarActivoUsuario()',
                    'que_hacer' => 'Actualizar el campo `activo` del usuario.',
                    'pistas'    => [
                        'Un `UPDATE` con dos parámetros. `activo` es un `TINYINT`: pasa 1 o 0, no un booleano de PHP.',
                        'Que nadie se desactive a sí mismo no se comprueba aquí, sino en el controlador (hueco 45).',
                    ],
                    'probar'    => 'Desactiva a «Consulta»: ya no puede entrar y el mensaje de error es el genérico.',
                ],
            ],
        ],
    ],
];
