<?php
declare(strict_types=1);

/** Usuarios (tabla `usuarios`). HUECO PARA EL ALUMNADO. */
final class UsuarioModel extends Modelo
{
    /** Busca por correo, o null si no existe. La fila incluye `password`. */
    public function buscarUsuarioPorEmail(string $email): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $sql = parent::conexion()->prepare($sql);
        $sql->execute([":email" => $email]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        $sql->closeCursor();
        if($result != false){
            return $result;
        }
        return null;
    }

    public function buscarUsuarioPorId(int $idUsuario): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
        $sql = parent::conexion()->prepare($sql);
        $sql->execute([":id" => $idUsuario]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        $sql->closeCursor();
        if($result != false){
            return $result;
        }
        return null;
    }

    /** Todos los usuarios para administración (sin el campo `password`). */
    public function listarUsuarios(): array
    {
        $sql = "SELECT `id_usuario`, `nombre_usuario`, `email`, `rol`, `activo`, `creado_en_usuario` FROM usuarios";
        $sql = parent::conexion()->prepare($sql);
        $sql->execute();
        $result = $sql->fetchAll(PDO::FETCH_ASSOC);
        $sql->closeCursor();
        return $result;
    }

    /**
     * Inserta (si $idUsuario es null) o actualiza: nombre_usuario, email, rol y password.
     * REGLA: el correo no se repite y el rol es uno de los permitidos.
     * REGLA: al editar, si `password` viene vacía no se cambia.
     */
    public function guardarUsuario(array $datosUsuario, ?int $idUsuario = null): int
    {
        // TODO 11: validar correo único y rol permitido (claves de Auth::NIVELES_ROL); INSERT o UPDATE (clave vacía al editar = no cambiarla).
        //           La clave se guarda tal cual: texto plano solo de forma temporal (ver RNF-03).
        return 0;
    }

    /** Los usuarios no se borran, se desactivan. (Que nadie se desactive a sí mismo lo comprueba el controlador.) */
    public function cambiarActivoUsuario(int $idUsuario, bool $activo): void
    {
        // TODO 12: UPDATE del campo activo.
    }
}
