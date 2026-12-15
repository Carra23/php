<?php
declare(strict_types=1);

/** Ubicaciones (tabla `ubicaciones`). HUECO PARA EL ALUMNADO. */
final class UbicacionModel extends Modelo
{
    private $conex;

    public function __construct()
    {
        $this->conex = parent::conexion();
    }
    /** Todas las ubicaciones ordenadas por descripción. */
    public function listarUbicaciones(): array
    {
        $sql = 'SELECT * FROM ubicaciones ORDER BY `descripcion_ubicacion` ';
        $stmt = $this->conex->prepare($sql);
        $stmt->execute();
        $ubicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $ubicaciones;
    }

    /**
     * Inserta (si $idUbicacion es null) o actualiza una ubicación.
     * REGLA: la descripción es obligatoria y no se repite.
     */
    public function guardarUbicacion(string $descripcion, ?int $idUbicacion = null): int
    {
        $nombre = trim($descripcion);

        if ($descripcion === '') {
            throw new DomainException('La descricion es obligatoria');
        }

        $conexion = parent::conexion();

        if ($idUbicacion !== null) {
            $sql = 'SELECT COUNT(*) FROM ubicaciones WHERE descripcion_ubicacion = :nombre AND id_ubicacion <> :id';
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nombre' => $descripcion, ':id' => $idUbicacion]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new DomainException('La ubicacion ya existe');
            }

            $sql = 'UPDATE ubicaciones SET descripcion_ubicacion = :nombre WHERE id_ubicacion = :id';
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nombre' => $descripcion, ':id' => $idUbicacion]);
            $stmt->closeCursor();

            return $idUbicacion;
        }

        $sql = 'SELECT COUNT(*) FROM ubicaciones WHERE descripcion_ubicacion = :nombre';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':nombre' => $descripcion]);

        if ((int) $stmt->fetchColumn() > 0) {
            throw new DomainException('La ubicacion ya existe');
        }

        $sql = 'INSERT INTO ubicaciones(descripcion_ubicacion) VALUES (:nombre)';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':nombre' => $descripcion]);
        $stmt->closeCursor();

        $insertId = $conexion->lastInsertId();
        if ($insertId === false) {
            throw new RuntimeException('No se pudo obtener el id de la ubicacion');
        }

        return (int) $insertId;
    }

    /** REGLA: solo se borra si no se usa en ningún elemento ni en el histórico. */
    public function borrarUbicacion(int $idUbicacion): void
    {
        $conexion = parent::conexion();
        $sql = 'SELECT COUNT(*) FROM elementos WHERE id_ubicacion = :id';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $idUbicacion]);

        if ((int) $stmt->fetchColumn() > 0) {
            throw new DomainException('La ubicacion está siendo utilizada por elementos');
        }

        $sql = 'DELETE FROM ubicaciones WHERE id_ubicacion = :id';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $idUbicacion]);
        $stmt->closeCursor();
    }
}
