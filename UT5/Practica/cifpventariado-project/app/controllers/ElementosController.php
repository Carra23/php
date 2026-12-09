<?php
declare(strict_types=1);

/**
 * Inventario: listado, ficha, alta, edición y cambios de ubicación y de estado. HUECO PARA EL ALUMNADO.
 * Los modelos ya están creados como objetos en el constructor: $this->modelo…
 */
final class ElementosController extends Controller
{
    private readonly ElementoModel $modeloElemento;
    private readonly CategoriaModel $modeloCategoria;
    private readonly UbicacionModel $modeloUbicacion;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloElemento = new ElementoModel($baseDatos);
        $this->modeloCategoria = new CategoriaModel($baseDatos);
        $this->modeloUbicacion = new UbicacionModel($baseDatos);
    }

    /** GET index.php?controlador=elementos&accion=listar[&texto=..&categoria=..&ubicacion=..&estado=..&pagina=2] */
    public function listar(): void
    {
        $this->autenticacion->requerirSesion();

        // TODO 35:
        //   1. Recoger de $_GET solo los filtros permitidos (texto, categoria, ubicacion, estado) y la página (1 por defecto).
        //   2. $elementos = $this->modeloElemento->listarElementos($filtros, $paginaActual, 10);  $total = $this->modeloElemento->contarElementos($filtros);
        //   3. Cargar categorías y ubicaciones para los desplegables.
        //   4. Pasar a la vista: elementos, total, filtros, paginaActual, totalPaginas, categorias, ubicaciones.
        $this->render('elementos/listadoView', ['titulo' => 'Inventario', 'seccionActiva' => 'elementos']);
    }

    /** GET index.php?controlador=elementos&accion=ver&id_elemento=16 */
    public function ver(): void
    {
        $this->autenticacion->requerirSesion();

        // TODO 36:
        //   1. Leer el id; $elemento = $this->modeloElemento->buscarElemento($idElemento); si es null → $this->noEncontrado().
        //   2. Cargar los dos históricos y las ubicaciones (para la ventana «Cambiar ubicación»).
        //   3. Pasar a la vista: elemento, historialUbicaciones, historialEstados, ubicaciones.
        $this->render('elementos/fichaView', ['titulo' => 'Ficha de elemento', 'seccionActiva' => 'elementos']);
    }

    /** GET  → formulario de alta. */
    public function crear(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 37: cargar categorías y ubicaciones. $elemento = null.
        $this->render('elementos/formularioView', ['titulo' => 'Nuevo elemento', 'seccionActiva' => 'elementos']);
    }

    /** GET index.php?controlador=elementos&accion=editar&id_elemento=3  → el mismo formulario, con los datos del elemento. */
    public function editar(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 38: igual que crear(), pero con $elemento = $this->modeloElemento->buscarElemento($idElemento) (404 si no existe).
        $this->render('elementos/formularioView', ['titulo' => 'Editar elemento', 'seccionActiva' => 'elementos']);
    }

    /** POST  → guarda el alta o la edición (el campo oculto `id_elemento` solo llega con valor en edición). */
    public function guardar(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 39:
        //   1. Solo POST y con token CSRF válido.
        //   2. Validar: descripción obligatoria, categoría existente, fecha de alta obligatoria y no futura;
        //      en el alta, además, ubicación existente y estado dentro de ElementoModel::ESTADOS.
        //   3. Si hay errores: volver a mostrar el formulario con los errores y los valores escritos.
        //   4. Si es correcto: $this->modeloElemento->crearElemento(...) o actualizarElemento(...) y redirigir a la ficha.
        $this->redirigir('elementos', 'listar');
    }

    /** POST  → ventana «Cambiar ubicación» de la ficha. */
    public function cambiarUbicacion(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 40: CSRF + validar id_elemento y id_ubicacion (distinta de la actual)
        //           → $this->modeloElemento->cambiarUbicacionElemento(...) y redirigir a la ficha.
        $this->redirigir('elementos', 'listar');
    }

    /** POST  → ventana «Cambiar estado» de la ficha. */
    public function cambiarEstado(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 41: CSRF + validar id_elemento, estado (ElementoModel::ESTADOS) y motivo obligatorio
        //           → $this->modeloElemento->cambiarEstadoElemento(...) y redirigir a la ficha.
        $this->redirigir('elementos', 'listar');
    }
}
