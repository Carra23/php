<?php
declare(strict_types=1);

/**
 * Autenticación y permisos (RF-08). HUECO PARA EL ALUMNADO.
 * Los controladores ya llaman a estos métodos; de momento no hacen nada para que
 * se pueda navegar por el proyecto. Hasta que los implementes, cualquiera puede entrar.
 */
final class Auth
{
    /** Orden de los roles: cada rol incluye los permisos de los anteriores. */
    public const NIVELES_ROL = ['consulta' => 1, 'edicion' => 2, 'administracion' => 3];

    public function __construct(private readonly UsuarioModel $modeloUsuario)
    {
    }

    public function usuarioActual(): ?array
    {
        if(isset($_SESSION['idusuario']) && is_int($_SESSION['idusuario'])){
            $usuario = $this->modeloUsuario->buscarUsuarioPorId($_SESSION['idusuario']);
            return $usuario;
        }
        return null;
    }

    public function requerirSesion(): void
    {
        if ($this->usuarioActual() === null) {
            $destino = $_SERVER['QUERY_STRING'];
            header("Location: index.php?controlador=elementos&accion=listar&destino=$destino");
            exit;
        }
    }

    public function requerirRol(string $rolMinimo): void
    {
        if($this->requerirSesion()){
            if(!($this->tienePermiso($rolMinimo))){
                http_response_code(403);
                exit;
            }
        }
    }

    /**
     * ¿El usuario actual tiene al menos este rol? Útil en las vistas para mostrar u ocultar botones.
     * TODO 5: comparar self::NIVELES_ROL[$usuario['rol']] con self::NIVELES_ROL[$rolMinimo].
     */
    public function tienePermiso(string $rolMinimo): bool
    {
        $rol = self::NIVELES_ROL[$rolMinimo];
        if(($this->usuarioActual() != null) && in_array($rolMinimo, self::NIVELES_ROL, true)){
            if(($this->usuarioActual()['rol'] >= $rol)){
                return true;
            }
        }
        return false;
    }

    /**
     * Token CSRF de la sesión (se crea si no existe) para los formularios POST.
     * TODO 6: generar con bin2hex(random_bytes(32)), guardarlo en $_SESSION y devolverlo.
     */
    public function tokenCsrf(): string
    {
        return '';
    }

    /**
     * Comprueba el token CSRF recibido por POST.
     * TODO 7: comparar $_POST['csrf_token'] con el de la sesión usando hash_equals().
     */
    public function csrfValido(): bool
    {
        return true;
    }
}
