<?php
declare(strict_types=1);

/**
 * Lee los archivos de datos del mapa (carpeta datos/) y comprueba que son coherentes.
 * Cada archivo de zona devuelve ['zona' => [...], 'regiones' => [...]].
 */
final class CargadorDatos
{
    /** Orden en el que se leen las zonas. */
    private const ARCHIVOS_ZONAS = ['core', 'acceso', 'inventario', 'administracion', 'panel', 'apuntes', 'basedatos'];

    /** @var list<array>|null */
    private ?array $zonasCargadas = null;

    public function __construct(private readonly string $carpetaDatos)
    {
    }

    /** @return list<array> zonas con su clave 'regiones' (cada región ya lleva el id de su zona en 'zona') */
    public function zonas(): array
    {
        if ($this->zonasCargadas === null) {
            $this->zonasCargadas = [];
            foreach (self::ARCHIVOS_ZONAS as $nombreArchivo) {
                $datosZona = require $this->carpetaDatos . '/' . $nombreArchivo . '.php';
                $zona = $datosZona['zona'];
                $zona['regiones'] = [];
                foreach ($datosZona['regiones'] as $region) {
                    $region['zona'] = $zona['id'];
                    $region['estado'] ??= count($region['huecos']) > 0 ? 'hueco' : 'dado';
                    $region['contenido'] ??= [];
                    $zona['regiones'][] = $region;
                }
                // Caja de la zona: el rectángulo más pequeño que contiene todas sus regiones.
                $zona['caja'] = [
                    min(array_column(array_column($zona['regiones'], 'caja'), 0)),
                    min(array_column(array_column($zona['regiones'], 'caja'), 1)),
                    max(array_column(array_column($zona['regiones'], 'caja'), 2)),
                    max(array_column(array_column($zona['regiones'], 'caja'), 3)),
                ];
                $this->zonasCargadas[] = $zona;
            }
        }
        return $this->zonasCargadas;
    }

    /** @return list<array> todas las regiones, de todas las zonas; cada hueco lleva su 'nivel' */
    public function regiones(): array
    {
        $nivelPorHueco = $this->nivelPorHueco();
        $regiones = [];
        foreach ($this->zonas() as $zona) {
            foreach ($zona['regiones'] as $region) {
                foreach ($region['huecos'] as $posicion => $hueco) {
                    $region['huecos'][$posicion]['nivel'] = $nivelPorHueco[$hueco['numero']] ?? 0;
                }
                $regiones[] = $region;
            }
        }
        return $regiones;
    }

    /** @return array<int, array{nombre: string, descripcion: string, huecos: array}> niveles de la práctica (datos/niveles.php) */
    public function niveles(): array
    {
        return require $this->carpetaDatos . '/niveles.php';
    }

    /** @return array<int, int> número de hueco => nivel (si un hueco sale en dos niveles, gana el último) */
    private function nivelPorHueco(): array
    {
        $nivelPorHueco = [];
        foreach ($this->niveles() as $numeroNivel => $nivel) {
            foreach ($nivel['huecos'] as $elemento) {
                [$desde, $hasta] = is_array($elemento) ? $elemento : [$elemento, $elemento];
                for ($numero = $desde; $numero <= $hasta; $numero++) {
                    $nivelPorHueco[$numero] = $numeroNivel;
                }
            }
        }
        return $nivelPorHueco;
    }

    /** @return list<array{0: string, 1: string, 2: string}> */
    public function conexiones(): array
    {
        return require $this->carpetaDatos . '/conexiones.php';
    }

    /** @return list<array> */
    public function itinerario(): array
    {
        return require $this->carpetaDatos . '/itinerario.php';
    }

    /**
     * Comprueba que los datos no tienen errores de edición: huecos repetidos o ausentes, conexiones a regiones
     * que no existen, regiones solapadas en el mapa. Devuelve la lista de problemas (vacía si todo está bien).
     *
     * @return list<string>
     */
    public function problemas(int $totalHuecosEsperado): array
    {
        $problemas = [];
        $identificadores = [];
        $celdasOcupadas = [];
        $numerosVistos = [];

        foreach ($this->regiones() as $region) {
            if (isset($identificadores[$region['id']])) {
                $problemas[] = 'Región repetida: ' . $region['id'];
            }
            $identificadores[$region['id']] = true;

            [$columnaInicial, $filaInicial, $columnaFinal, $filaFinal] = $region['caja'];
            for ($columna = $columnaInicial; $columna < $columnaFinal; $columna++) {
                for ($fila = $filaInicial; $fila < $filaFinal; $fila++) {
                    $clave = $columna . ',' . $fila;
                    if (isset($celdasOcupadas[$clave])) {
                        $problemas[] = 'Solape en la celda ' . $clave . ' entre ' . $celdasOcupadas[$clave] . ' y ' . $region['id'];
                    }
                    $celdasOcupadas[$clave] = $region['id'];
                }
            }

            foreach ($region['huecos'] as $hueco) {
                if (isset($numerosVistos[$hueco['numero']])) {
                    $problemas[] = 'Hueco repetido: ' . $hueco['numero'];
                }
                $numerosVistos[$hueco['numero']] = true;
                foreach (['titulo', 'donde', 'que_hacer', 'pistas', 'probar'] as $campo) {
                    if (empty($hueco[$campo])) {
                        $problemas[] = 'Al hueco ' . $hueco['numero'] . ' le falta «' . $campo . '»';
                    }
                }
            }
        }

        for ($numero = 1; $numero <= $totalHuecosEsperado; $numero++) {
            if (!isset($numerosVistos[$numero])) {
                $problemas[] = 'Falta el hueco ' . $numero;
            }
        }
        if (count($numerosVistos) !== $totalHuecosEsperado) {
            $problemas[] = 'Hay ' . count($numerosVistos) . ' huecos y se esperaban ' . $totalHuecosEsperado;
        }

        $contadorPorHueco = [];
        foreach ($this->niveles() as $numeroNivel => $nivel) {
            foreach ($nivel['huecos'] as $elemento) {
                [$desde, $hasta] = is_array($elemento) ? $elemento : [$elemento, $elemento];
                for ($numero = $desde; $numero <= $hasta; $numero++) {
                    $contadorPorHueco[$numero] = ($contadorPorHueco[$numero] ?? 0) + 1;
                }
            }
        }
        for ($numero = 1; $numero <= $totalHuecosEsperado; $numero++) {
            if (($contadorPorHueco[$numero] ?? 0) === 0) {
                $problemas[] = 'El hueco ' . $numero . ' no está en ningún nivel';
            } elseif ($contadorPorHueco[$numero] > 1) {
                $problemas[] = 'El hueco ' . $numero . ' está en más de un nivel';
            }
        }
        foreach (array_keys($contadorPorHueco) as $numero) {
            if ($numero < 1 || $numero > $totalHuecosEsperado) {
                $problemas[] = 'Los niveles nombran el hueco ' . $numero . ', que no existe';
            }
        }

        foreach ($this->conexiones() as [$desde, $hasta]) {
            foreach ([$desde, $hasta] as $extremo) {
                if (!isset($identificadores[$extremo])) {
                    $problemas[] = 'Conexión a una región que no existe: ' . $extremo;
                }
            }
        }

        $numerosEnItinerario = [];
        foreach ($this->itinerario() as $paso) {
            foreach ($paso['huecos'] as $elemento) {
                $desde = is_array($elemento) ? $elemento[0] : $elemento;
                $hasta = is_array($elemento) ? $elemento[1] : $elemento;
                for ($numero = $desde; $numero <= $hasta; $numero++) {
                    if (isset($numerosEnItinerario[$numero])) {
                        $problemas[] = 'Hueco repetido en el itinerario: ' . $numero;
                    }
                    $numerosEnItinerario[$numero] = true;
                }
            }
        }
        if (count($numerosEnItinerario) !== $totalHuecosEsperado) {
            $problemas[] = 'El itinerario cubre ' . count($numerosEnItinerario) . ' huecos y se esperaban ' . $totalHuecosEsperado;
        }

        return $problemas;
    }
}
