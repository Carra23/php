<?php
declare(strict_types=1);

/**
 * Elementos del inventario (tabla `elementos` y sus dos históricos). HUECO PARA EL ALUMNADO.
 * Es el modelo más importante: aquí viven las reglas de negocio.
 */
final class ElementoModel extends Modelo
{
    /** Estados válidos. Un elemento está DISPONIBLE solo en estado 'alta'. */
    public const ESTADOS = ['alta', 'baja', 'pendiente_retirada', 'obsoleto', 'deslocalizado'];

    /** Texto legible de cada estado, para mostrarlo en las vistas: ElementoModel::NOMBRES_ESTADOS['alta'] → 'Alta'. */
    public const NOMBRES_ESTADOS = [
        'alta'               => 'Alta',
        'baja'               => 'Baja',
        'pendiente_retirada' => 'Pendiente de retirada',
        'obsoleto'           => 'Obsoleto',
        'deslocalizado'      => 'Deslocalizado',
    ];

    /**
     * Listado paginado con filtros combinables: texto, categoria, ubicacion y estado (todos opcionales).
     * TODO 19: construir el WHERE solo con los filtros presentes, con parámetros preparados;
     *           'texto' busca en descripcion_elemento, marca, modelo y numero_serie (LIKE).
     *           JOIN con categorias y ubicaciones. Paginar con LIMIT/OFFSET.
     *           Cada fila lleva: id_elemento, descripcion_elemento, marca, modelo, estado,
     *           categoria (el nombre) y ubicacion (la descripción).
     */
    public function listarElementos(array $filtros, int $paginaActual, int $elementosPorPagina): array
    {
        return [];
    }

    /** Cuántos elementos cumplen los filtros (mismos criterios que listarElementos()). */
    public function contarElementos(array $filtros): int
    {
        // TODO 20: COUNT con el mismo WHERE que listarElementos().
        return 0;
    }

    /** Un elemento (todas sus columnas) más `categoria` (nombre) y `ubicacion` (descripción), o null si no existe. */
    public function buscarElemento(int $idElemento): ?array
    {
        // TODO 21: SELECT con JOIN a categorias y ubicaciones; fetch() o null.
        return null;
    }

    /**
     * Comprueba las reglas de los datos de un elemento; lanza DomainException con un mensaje comprensible si alguna falla.
     * REGLA: descripción obligatoria, categoría existente y fecha de alta válida y no futura.
     * REGLA: en el alta ($esAlta), además, ubicación existente y estado dentro de self::ESTADOS.
     */
    private function validarDatosElemento(array $datosElemento, bool $esAlta): void
    {
        // TODO 22: comprobar cada regla y lanzar DomainException en la primera que no se cumpla.
    }

    /**
     * Da de alta un elemento.
     * REGLA: los datos tienen que ser válidos (validarDatosElemento).
     * REGLA: en UNA transacción, insertar el elemento y la primera fila de los dos históricos
     *        (ubicación de origen y estado anterior vacíos).
     *
     * @return int id del elemento creado
     */
    public function crearElemento(array $datosElemento, int $idUsuario): int
    {
        // TODO 23: validar datos, transacción: INSERT en elementos + primera fila de historial_ubicaciones y de historial_estados; devolver el id.
        return 0;
    }

    /** Modifica los datos de un elemento (NO su ubicación ni su estado: tienen sus propios métodos). */
    public function actualizarElemento(int $idElemento, array $datosElemento): void
    {
        // TODO 24: validar datos y UPDATE de los campos del elemento (sin ubicación ni estado).
    }

    /** REGLA: actualizar `elementos` e insertar en historial_ubicaciones dentro de UNA transacción. */
    public function cambiarUbicacionElemento(int $idElemento, int $idUbicacion, ?string $motivo, int $idUsuario): void
    {
        // TODO 25: transacción: UPDATE de elementos + INSERT en historial_ubicaciones.
    }

    /**
     * REGLA: actualizar `elementos` e insertar en historial_estados dentro de UNA transacción.
     * REGLA: el estado tiene que estar en self::ESTADOS y el motivo es obligatorio.
     */
    public function cambiarEstadoElemento(int $idElemento, string $estadoNuevo, string $motivo, int $idUsuario): void
    {
        // TODO 26: validar estado y motivo; transacción: UPDATE de elementos + INSERT en historial_estados.
    }

    /** Cambios de ubicación del elemento, del más reciente al más antiguo. Claves: fecha_cambio_ubicacion, origen, destino, usuario, motivo_cambio_ubicacion. */
    public function historialUbicacionesElemento(int $idElemento): array
    {
        // TODO 27: SELECT de historial_ubicaciones del elemento, más reciente primero.
        return [];
    }

    /** Cambios de estado del elemento, del más reciente al más antiguo. Claves: fecha_cambio_estado, estado_anterior, estado_nuevo, usuario, motivo_cambio_estado. */
    public function historialEstadosElemento(int $idElemento): array
    {
        // TODO 28: SELECT de historial_estados del elemento, más reciente primero.
        return [];
    }

    /** Cifras del panel de inicio (COUNT agrupando por estado). */
    public function resumenElementos(): array
    {
        // TODO 29: COUNT agrupado por estado.
        return ['total' => 0, 'disponibles' => 0, 'pendientes_retirada' => 0, 'deslocalizados' => 0];
    }

    /** Número de elementos de cada categoría. Claves de cada fila: categoria (nombre) y cantidad. */
    public function contarElementosPorCategoria(): array
    {
        // TODO 30: COUNT con GROUP BY categoría.
        return [];
    }

    /**
     * Los últimos cambios de ubicación y de estado, mezclados y ordenados por fecha.
     * Claves de cada fila: tipo ('ubicacion' o 'estado'), fecha, id_elemento, descripcion_elemento y texto
     * (p. ej. «de Almacén a Aula 1» o «de Alta a Baja»; los estados con su nombre legible).
     */
    public function ultimosMovimientosElementos(int $cantidad): array
    {
        // TODO 31: UNION de los dos históricos, ORDER BY fecha DESC y LIMIT $cantidad.
        return [];
    }
}
