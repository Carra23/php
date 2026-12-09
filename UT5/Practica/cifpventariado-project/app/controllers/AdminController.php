<?php
declare(strict_types=1);

/** Categorías, ubicaciones y usuarios; solo para administración (RF-04 y RF-07). HUECO PARA EL ALUMNADO. */
final class AdminController extends Controller
{
    /** Secciones permitidas: clave de la URL → título. */
    private const SECCIONES = [
        'categorias'  => 'Categorías',
        'ubicaciones' => 'Ubicaciones',
        'usuarios'    => 'Usuarios',
    ];

    private readonly CategoriaModel $modeloCategoria;
    private readonly UbicacionModel $modeloUbicacion;
    private readonly UsuarioModel $modeloUsuario;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloCategoria = new CategoriaModel($baseDatos);
        $this->modeloUbicacion = new UbicacionModel($baseDatos);
        $this->modeloUsuario = new UsuarioModel($baseDatos);
    }

    /** GET index.php?controlador=admin&accion=catalogo&seccion=categorias */
    public function catalogo(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 42:
        //   1. $seccion = $_GET['seccion'] si está en self::SECCIONES; si no, 'categorias'.
        //   2. Cargar los registros con el modelo de esa sección (listarCategorias(), listarUbicaciones() o listarUsuarios()).
        //   3. Pasar a la vista: seccion, secciones (self::SECCIONES), registros y titulo.
        $this->render('admin/catalogoView', ['titulo' => 'Administración', 'seccionActiva' => 'administracion']);
    }

    /** POST  → crea o edita un registro de la sección indicada (campo oculto `id_registro` vacío = alta). */
    public function guardar(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 43: CSRF + sección permitida + validar sus campos (obligatorios, sin repetidos, correo válido,
        //           rol permitido) → modelo correspondiente → redirigir a la sección.
        $this->redirigir('admin', 'catalogo');
    }

    /** POST  → borra una categoría o una ubicación. */
    public function borrar(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 44: CSRF + sección (categorias o ubicaciones) + id → el modelo solo borra si no está en uso.
        //           Redirigir con un mensaje ($this->avisar(...)).
        $this->redirigir('admin', 'catalogo');
    }

    /** POST  → activa o desactiva un usuario. */
    public function activar(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 45: CSRF + id → un administrador no puede desactivar su propio usuario. Redirigir con un mensaje ($this->avisar(...)).
        $this->redirigir('admin', 'catalogo', ['seccion' => 'usuarios']);
    }
}
