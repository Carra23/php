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
        // TODO 17: validar descripción (obligatoria y única); INSERT o UPDATE según $idUbicacion; devolver el id.
        return 0;
    }

    /** REGLA: solo se borra si no se usa en ningún elemento ni en el histórico. */
    public function borrarUbicacion(int $idUbicacion): void
    {
        // TODO 18: comprobar que no se usa en elementos ni en el histórico y, si no, DELETE.
    }
}
