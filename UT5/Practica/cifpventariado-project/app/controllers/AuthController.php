<?php
declare(strict_types=1);

/** Acceso y cierre de sesión (RF-08). HUECO PARA EL ALUMNADO. */
final class AuthController extends Controller
{
    private readonly UsuarioModel $modeloUsuario;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloUsuario = new UsuarioModel($baseDatos);
    }

    /**
     * GET  index.php?controlador=auth&accion=acceder  → muestra el formulario.
     * POST a la misma dirección                       → procesa las credenciales.
     */
    public function acceder(): void
    {
        // TODO 32 (si la petición es POST):
        //   1. Comprobar el token CSRF ($this->autenticacion->csrfValido()).
        //   2. Buscar al usuario con $this->modeloUsuario->buscarUsuarioPorEmail($_POST['email']).
        //   3. Comprobar la contraseña y que el usuario esté activo.
        //   4. Si es correcto: session_regenerate_id(true), guardar el id del usuario en $_SESSION
        //      y redirigir a la página pedida en ?destino= (solo si es interna) o al inicio.
        //   5. Si falla: volver a mostrar el formulario con $mensajeError,
        //      SIN revelar si fallaron el correo o la contraseña.
        $this->render('auth/loginView', ['titulo' => 'Acceso'], false);
    }

    /** Cierra la sesión y vuelve al formulario de acceso. */
    public function salir(): void
    {
        // TODO 33: vaciar $_SESSION, destruir la sesión (session_destroy) y redirigir.
        $this->redirigir('auth', 'acceder');
    }
}
