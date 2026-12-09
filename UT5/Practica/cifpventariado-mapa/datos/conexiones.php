<?php
declare(strict_types=1);

/**
 * Las «carreteras» del mapa: qué región usa a cuál. Cada elemento es [desde, hasta, texto].
 * Se dibujan al seleccionar una región, y se listan en su panel como «Conectada con».
 */
return [
    ['router', 'auth-controller', 'crea el controlador y llama a su acción'],
    ['router', 'inicio-controller', 'crea el controlador y llama a su acción'],
    ['router', 'elementos-controller', 'crea el controlador y llama a su acción'],
    ['router', 'admin-controller', 'crea el controlador y llama a su acción'],

    ['controller', 'auth-controller', 'es su clase base'],
    ['controller', 'inicio-controller', 'es su clase base'],
    ['controller', 'elementos-controller', 'es su clase base'],
    ['controller', 'admin-controller', 'es su clase base'],

    ['database', 'modelo', 'le da la conexión'],
    ['modelo', 'usuario', 'es su clase base'],
    ['modelo', 'categoria', 'es su clase base'],
    ['modelo', 'ubicacion', 'es su clase base'],
    ['modelo', 'elemento', 'es su clase base'],

    ['auth-controller', 'auth', 'usa el token CSRF'],
    ['auth-controller', 'usuario', 'busca a la persona por su correo'],
    ['auth-controller', 'vista-acceso', 'pinta el formulario'],
    ['auth', 'usuario', 'carga al usuario de la sesión'],
    ['plantilla', 'auth', 'pregunta quién eres y qué puedes hacer'],

    ['elementos-controller', 'elemento', 'pide datos y cambios'],
    ['elementos-controller', 'categoria', 'carga los desplegables'],
    ['elementos-controller', 'ubicacion', 'carga los desplegables'],
    ['elementos-controller', 'vista-listado', 'pinta el listado'],
    ['elementos-controller', 'vista-ficha', 'pinta la ficha'],
    ['elementos-controller', 'vista-formulario', 'pinta el formulario'],

    ['admin-controller', 'categoria', 'guarda y borra categorías'],
    ['admin-controller', 'ubicacion', 'guarda y borra ubicaciones'],
    ['admin-controller', 'usuario', 'guarda usuarios y los activa'],
    ['admin-controller', 'vista-catalogo', 'pinta la pantalla'],

    ['inicio-controller', 'elemento', 'cifras y movimientos (huecos 29 a 31)'],
    ['inicio-controller', 'vista-inicio', 'pinta el panel'],

    ['ayudas', 'plantilla', 'escapar() y url()'],
    ['ayudas', 'vista-listado', 'escapar() y url()'],
    ['ayudas', 'vista-ficha', 'escapar() y url()'],
    ['ayudas', 'vista-formulario', 'escapar() y url()'],
    ['ayudas', 'vista-catalogo', 'escapar() y url()'],
    ['ayudas', 'vista-inicio', 'escapar() y url()'],

    ['usuario', 'tabla-usuarios', 'lee y escribe'],
    ['categoria', 'tabla-categorias', 'lee y escribe'],
    ['ubicacion', 'tabla-ubicaciones', 'lee y escribe'],
    ['elemento', 'tabla-elementos', 'lee y escribe'],
    ['elemento', 'tabla-historial-ubicaciones', 'lee y escribe'],
    ['elemento', 'tabla-historial-estados', 'lee y escribe'],

    ['apuntes-filtros', 'elemento', 'para los huecos 19 y 20'],
    ['apuntes-xss', 'ayudas', 'escapar() está aquí'],
    ['apuntes-xss', 'vista-formulario', 'escapar también dentro de atributos'],
    ['apuntes-csrf', 'auth', 'token CSRF (huecos 2 a 7)'],
    ['apuntes-https', 'auth', 'sesión y roles'],
    ['apuntes-autoload', 'ayudas', 'autoload.php está aquí'],
    ['apuntes-autoincrement', 'elemento', 'lastInsertId() en el alta (hueco 23)'],
    ['apuntes-readonly', 'controller', 'dependencias readonly'],
];
