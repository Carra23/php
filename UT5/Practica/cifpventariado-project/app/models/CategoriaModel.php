<?php
declare(strict_types=1);

/** Categorías (tabla `categorias`). HUECO PARA EL ALUMNADO. */
final class CategoriaModel extends Modelo
{
    /** Todas las categorías ordenadas por nombre. */
    public function listarCategorias(): array
    {
        $sql = "SELECT * FROM categorias ORDER BY nombre_categoria";
        $sql = parent::conexion()->prepare($sql);
        $sql->execute();
        $result = $sql->fetchAll(PDO::FETCH_ASSOC);
        $sql->closeCursor();
        return $result;
    }

    /**
     * Inserta (si $idCategoria es null) o actualiza una categoría.
     * REGLA: el nombre es obligatorio y no se repite.
     */
    public function guardarCategoria(string $nombre, ?int $idCategoria = null): int
    {
        $nombre = trim($nombre);

        if ($nombre === '') {
            throw new DomainException('El nombre de la categoría es obligatorio');
        }

        $conexion = parent::conexion();

        if ($idCategoria !== null) {
            $sql = 'SELECT COUNT(*) FROM categorias WHERE nombre_categoria = :nombre AND id_categoria <> :id';
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nombre' => $nombre, ':id' => $idCategoria]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new DomainException('La categoría ya existe');
            }

            $sql = 'UPDATE categorias SET nombre_categoria = :nombre WHERE id_categoria = :id';
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nombre' => $nombre, ':id' => $idCategoria]);
            $stmt->closeCursor();

            return $idCategoria;
        }

        $sql = 'SELECT COUNT(*) FROM categorias WHERE nombre_categoria = :nombre';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':nombre' => $nombre]);

        if ((int) $stmt->fetchColumn() > 0) {
            throw new DomainException('La categoría ya existe');
        }

        $sql = 'INSERT INTO categorias(nombre_categoria) VALUES (:nombre)';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':nombre' => $nombre]);
        $stmt->closeCursor();

        $insertId = $conexion->lastInsertId();
        if ($insertId === false) {
            throw new RuntimeException('No se pudo obtener el id de la categoría');
        }

        return (int) $insertId;
    }

    /** REGLA: solo se borra si ningún elemento la usa. */
    public function borrarCategoria(int $idCategoria): void
    {
        $conexion = parent::conexion();
        $sql = 'SELECT COUNT(*) FROM elementos WHERE id_categoria = :id';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $idCategoria]);

        if ((int) $stmt->fetchColumn() > 0) {
            throw new DomainException('La categoría está siendo utilizada por elementos');
        }

        $sql = 'DELETE FROM categorias WHERE id_categoria = :id';
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $idCategoria]);
        $stmt->closeCursor();
    }
}
