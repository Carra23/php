<?php
declare(strict_types=1);

/** Categorías (tabla `categorias`). HUECO PARA EL ALUMNADO. */
final class CategoriaModel extends Modelo
{
    /** Todas las categorías ordenadas por nombre. */
    public function listarCategorias(): array
    {
        // TODO 13: SELECT de `categorias` ordenado por nombre_categoria.
        return [];
    }

    /**
     * Inserta (si $idCategoria es null) o actualiza una categoría.
     * REGLA: el nombre es obligatorio y no se repite.
     */
    public function guardarCategoria(string $nombre, ?int $idCategoria = null): int
    {
        // TODO 14: validar nombre (obligatorio y único); INSERT o UPDATE según $idCategoria; devolver el id.
        return 0;
    }

    /** REGLA: solo se borra si ningún elemento la usa. */
    public function borrarCategoria(int $idCategoria): void
    {
        // TODO 15: comprobar que ningún elemento usa la categoría y, si no, DELETE.
    }
}
