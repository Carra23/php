<?php
declare(strict_types=1);

/**
 * Dibuja el mapa en SVG a partir de las «cajas» de las regiones (rectángulos sobre una cuadrícula).
 *
 * Para que parezca un mapa y no una tabla, cada punto del contorno se desplaza con una función suave que solo
 * depende de su posición: dos regiones vecinas comparten exactamente el mismo borde ondulado y no quedan
 * huecos entre ellas. Es geometría pura (sin filtros SVG), así que se pinta y responde al instante.
 *
 * Tres tipos de línea: la costa (tierra/mar), la frontera entre zonas y el límite entre regiones de una zona.
 */
final class GeneradorMapaSvg
{
    /** Cada lado de una celda se divide en este número de tramos para que la curva salga suave. */
    private const TRAMOS_POR_LADO = 4;

    public function __construct(
        private readonly int $tamanoCelda,
        private readonly int $columnas,
        private readonly int $filas,
        private readonly int $margen = 44
    ) {
    }

    /**
     * @param list<array> $regiones regiones con 'id', 'zona', 'nombre', 'capa', 'estado', 'caja' y 'huecos'
     * @param list<array> $zonas   zonas con 'id', 'nombre' y 'caja'
     * @return array{svg: string, ancho: int, alto: int, centros: array<string, array{x: float, y: float}>}
     */
    public function generar(array $regiones, array $zonas): array
    {
        $ancho = $this->columnas * $this->tamanoCelda + 2 * $this->margen;
        $alto = $this->filas * $this->tamanoCelda + 2 * $this->margen;

        $ocupacion = [];   // "columna,fila" → región que ocupa esa celda
        foreach ($regiones as $region) {
            [$columnaInicial, $filaInicial, $columnaFinal, $filaFinal] = $region['caja'];
            for ($columna = $columnaInicial; $columna < $columnaFinal; $columna++) {
                for ($fila = $filaInicial; $fila < $filaFinal; $fila++) {
                    $ocupacion[$columna . ',' . $fila] = $region;
                }
            }
        }

        $trazosRegiones = '';
        $contornos = '';
        $centros = [];
        foreach ($regiones as $region) {
            $centros[$region['id']] = $this->centroDe($region['caja']);
            $trazosRegiones .= $this->dibujarRegion($region);
            $contornos .= '<path d="' . $this->contornoDe($region['caja']) . '"/>';
        }

        [$limitesRegiones, $limitesZonas, $costa] = $this->calcularLimites($regiones, $ocupacion);

        $etiquetasZonas = '';
        foreach ($zonas as $zona) {
            $etiquetasZonas .= $this->dibujarEtiquetaZona($zona);
        }

        $svg = '<svg class="mapa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $ancho . ' ' . $alto . '" role="group" aria-label="Mapa de la práctica">'
            . $this->definiciones()
            . '<rect class="oceano" width="' . $ancho . '" height="' . $alto . '" rx="14"/>'
            . '<rect class="olas" width="' . $ancho . '" height="' . $alto . '" rx="14"/>'
            . '<rect class="marco" x="9" y="9" width="' . ($ancho - 18) . '" height="' . ($alto - 18) . '" rx="8"/>'
            . '<g class="aguas-someras">' . $contornos . '</g>'
            . '<g class="aguas-orilla">' . $contornos . '</g>'
            . '<g class="regiones">' . $trazosRegiones . '</g>'
            . '<path class="limite-region" d="' . $limitesRegiones . '"/>'
            . '<path class="limite-zona" d="' . $limitesZonas . '"/>'
            . '<path class="costa" d="' . $costa . '"/>'
            . '<g class="etiquetas-zonas">' . $etiquetasZonas . '</g>'
            . $this->dibujarRosaDeLosVientos($ancho - 52, 52)
            . $this->dibujarCartela(30, $alto - 24)
            . '<g id="carreteras"></g>'
            . '</svg>';

        return ['svg' => $svg, 'ancho' => $ancho, 'alto' => $alto, 'centros' => $centros];
    }

    /**
     * Punto de la cuadrícula (en celdas, admite decimales) convertido a píxeles y desplazado.
     * El desplazamiento es una suma de ondas suaves: depende solo de la posición, así que el mismo punto
     * da siempre el mismo resultado desde cualquiera de las regiones que lo comparten.
     *
     * @return array{0: float, 1: float}
     */
    private function punto(float $columna, float $fila): array
    {
        $x = $this->margen + $columna * $this->tamanoCelda;
        $y = $this->margen + $fila * $this->tamanoCelda;
        $desplazamientoX = 7 * sin($x * 0.018 + $y * 0.011 + 1.3)
            + 3.5 * sin($x * 0.047 - $y * 0.039 + 4.1)
            + 1.5 * sin($y * 0.11 + $x * 0.07);
        $desplazamientoY = 7 * sin($y * 0.016 - $x * 0.013 + 2.2)
            + 3.5 * sin($y * 0.051 + $x * 0.037 + 0.7)
            + 1.5 * sin($x * 0.12 - $y * 0.08);
        return [round($x + $desplazamientoX, 1), round($y + $desplazamientoY, 1)];
    }

    /** @return array{x: float, y: float} */
    private function centroDe(array $caja): array
    {
        $centro = $this->punto(($caja[0] + $caja[2]) / 2, ($caja[1] + $caja[3]) / 2);
        return ['x' => $centro[0], 'y' => $centro[1]];
    }

    /** Puntos de un lado de celda, del inicio al final, ambos incluidos. */
    private function puntosDeLado(float $columnaInicial, float $filaInicial, float $columnaFinal, float $filaFinal): array
    {
        $puntos = [];
        for ($paso = 0; $paso <= self::TRAMOS_POR_LADO; $paso++) {
            $fraccion = $paso / self::TRAMOS_POR_LADO;
            $puntos[] = $this->punto(
                $columnaInicial + ($columnaFinal - $columnaInicial) * $fraccion,
                $filaInicial + ($filaFinal - $filaInicial) * $fraccion
            );
        }
        return $puntos;
    }

    private function trazo(array $puntos): string
    {
        return 'M' . implode('L', array_map(fn(array $punto): string => $punto[0] . ',' . $punto[1], $puntos));
    }

    private function contornoDe(array $caja): string
    {
        [$columnaInicial, $filaInicial, $columnaFinal, $filaFinal] = $caja;
        $puntos = [];
        $lados = [
            [$columnaInicial, $filaInicial, $columnaFinal, $filaInicial],
            [$columnaFinal, $filaInicial, $columnaFinal, $filaFinal],
            [$columnaFinal, $filaFinal, $columnaInicial, $filaFinal],
            [$columnaInicial, $filaFinal, $columnaInicial, $filaInicial],
        ];
        foreach ($lados as $lado) {
            $puntosDelLado = $this->puntosDeLado(...$lado);
            array_pop($puntosDelLado);   // el último punto es el primero del lado siguiente
            array_push($puntos, ...$puntosDelLado);
        }
        return $this->trazo($puntos) . 'Z';
    }

    /** Patrones y degradados. */
    private function definiciones(): string
    {
        return '<defs>'
            . '<pattern id="rayas" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">'
            . '<rect width="9" height="9" fill="#fff" fill-opacity=".38"/><rect width="3" height="9" fill="#fff" fill-opacity=".38"/></pattern>'
            . '<pattern id="ondas" width="46" height="20" patternUnits="userSpaceOnUse">'
            . '<path d="M0,10 Q11.5,2 23,10 T46,10" fill="none" stroke="#fff" stroke-opacity=".28" stroke-width="1.2"/></pattern>'
            . '<linearGradient id="aguas" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8fbfd6"/><stop offset="1" stop-color="#6aa5c4"/></linearGradient>'
            . '</defs>';
    }

    private function dibujarRegion(array $region): string
    {
        [$columnaInicial, $filaInicial, $columnaFinal, $filaFinal] = $region['caja'];
        $contorno = $this->contornoDe($region['caja']);

        $centro = $this->centroDe($region['caja']);
        $anchoUtil = ($columnaFinal - $columnaInicial) * $this->tamanoCelda - 18;
        $totalHuecos = count($region['huecos']);

        $lineasNombre = $this->partirNombre($region['nombre']);
        $letraMasLarga = max(array_map('mb_strlen', $lineasNombre));
        $tamanoLetra = (int) max(10, min(17, floor($anchoUtil / ($letraMasLarga * 0.6))));

        if ($totalHuecos > 0) {
            $numeros = array_column($region['huecos'], 'numero');
            $subtitulo = $totalHuecos === 1 ? 'hueco ' . $numeros[0] : 'huecos ' . min($numeros) . '–' . max($numeros);
        } else {
            $subtitulo = match ($region['capa']) {
                'bd' => 'tabla',
                'apuntes' => 'apuntes',
                default => 'ya hecho',
            };
        }

        $alturaBloque = count($lineasNombre) * ($tamanoLetra + 2) + 16;
        $yInicial = $centro['y'] - $alturaBloque / 2 + $tamanoLetra - ($totalHuecos > 0 ? 6 : 0);
        $texto = '<text class="nombre" text-anchor="middle" font-size="' . $tamanoLetra . '">';
        foreach ($lineasNombre as $posicion => $linea) {
            $texto .= '<tspan x="' . $centro['x'] . '" y="' . round($yInicial + $posicion * ($tamanoLetra + 2), 1) . '">' . escapar($linea) . '</tspan>';
        }
        $texto .= '</text>';
        $yDetalle = $yInicial + (count($lineasNombre) - 1) * ($tamanoLetra + 2) + 15;
        $texto .= '<text class="detalle" text-anchor="middle" x="' . $centro['x'] . '" y="' . round($yDetalle, 1) . '" data-subtitulo="' . escapar($subtitulo) . '">' . escapar($subtitulo) . '</text>';

        $barra = '';
        if ($totalHuecos > 0) {
            $anchoBarra = $anchoUtil - 20;
            $xBarra = $centro['x'] - $anchoBarra / 2;
            $yBarra = $this->punto($columnaInicial, $filaFinal)[1] - 17;
            $barra = '<rect class="progreso-fondo" x="' . round($xBarra, 1) . '" y="' . $yBarra . '" width="' . $anchoBarra . '" height="5" rx="2.5"/>'
                . '<rect class="progreso" data-ancho="' . $anchoBarra . '" x="' . round($xBarra, 1) . '" y="' . $yBarra . '" width="0" height="5" rx="2.5"/>';
        }

        $clases = 'region capa-' . $region['capa'] . ($region['estado'] === 'dado' ? ' dado' : '');
        $etiquetaAccesible = $region['nombre'] . ($totalHuecos > 0 ? ': ' . $totalHuecos . ' huecos' : '');

        return '<g class="' . $clases . '" data-region="' . escapar($region['id']) . '" data-total="' . $totalHuecos . '" tabindex="0" role="button" aria-label="' . escapar($etiquetaAccesible) . '">'
            . '<path class="relleno" d="' . $contorno . '"/>'
            . ($region['estado'] === 'dado' ? '<path class="rayas" d="' . $contorno . '"/>' : '')
            . $texto . $barra . '</g>';
    }

    /** Parte un nombre largo en dos líneas por el espacio más cercano al centro. */
    private function partirNombre(string $nombre): array
    {
        if (mb_strlen($nombre) <= 13 || !str_contains($nombre, ' ')) {
            return [$nombre];
        }
        $mitad = intdiv(mb_strlen($nombre), 2);
        $mejorPosicion = null;
        $offset = 0;
        while (($posicion = mb_strpos($nombre, ' ', $offset)) !== false) {
            if ($mejorPosicion === null || abs($posicion - $mitad) < abs($mejorPosicion - $mitad)) {
                $mejorPosicion = $posicion;
            }
            $offset = $posicion + 1;
        }
        return [mb_substr($nombre, 0, $mejorPosicion), mb_substr($nombre, $mejorPosicion + 1)];
    }

    /**
     * Recorre los cuatro lados de cada celda y reparte los tramos en tres trazos: costa (el vecino es mar),
     * frontera entre zonas y límite entre regiones de un mismo zona. Cada tramo se guarda una sola vez.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function calcularLimites(array $regiones, array $ocupacion): array
    {
        $tramosRegiones = [];
        $tramosZonas = [];
        $tramosCosta = [];

        foreach ($regiones as $region) {
            [$columnaInicial, $filaInicial, $columnaFinal, $filaFinal] = $region['caja'];
            for ($columna = $columnaInicial; $columna < $columnaFinal; $columna++) {
                for ($fila = $filaInicial; $fila < $filaFinal; $fila++) {
                    // [celda vecina, [columna, fila] inicial del lado, [columna, fila] final del lado]
                    $lados = [
                        [[$columna, $fila - 1], [$columna, $fila], [$columna + 1, $fila]],
                        [[$columna, $fila + 1], [$columna, $fila + 1], [$columna + 1, $fila + 1]],
                        [[$columna - 1, $fila], [$columna, $fila], [$columna, $fila + 1]],
                        [[$columna + 1, $fila], [$columna + 1, $fila], [$columna + 1, $fila + 1]],
                    ];
                    foreach ($lados as [$celdaVecina, $inicio, $fin]) {
                        $vecina = $ocupacion[$celdaVecina[0] . ',' . $celdaVecina[1]] ?? null;
                        if ($vecina !== null && $vecina['id'] === $region['id']) {
                            continue;   // lado interior de la propia región
                        }
                        $extremoA = $inicio[0] . ',' . $inicio[1];
                        $extremoB = $fin[0] . ',' . $fin[1];
                        $clave = min($extremoA, $extremoB) . '|' . max($extremoA, $extremoB);
                        $tramo = $this->trazo($this->puntosDeLado($inicio[0], $inicio[1], $fin[0], $fin[1]));
                        if ($vecina === null) {
                            $tramosCosta[$clave] = $tramo;
                        } elseif ($vecina['zona'] !== $region['zona']) {
                            $tramosZonas[$clave] = $tramo;
                        } else {
                            $tramosRegiones[$clave] = $tramo;
                        }
                    }
                }
            }
        }
        return [implode('', $tramosRegiones), implode('', $tramosZonas), implode('', $tramosCosta)];
    }

    private function dibujarEtiquetaZona(array $zona): string
    {
        $caja = $zona['caja'];
        $esquina = $this->punto($caja[0], $caja[1]);
        $x = $esquina[0] + 10;
        $y = $esquina[1] + 6;
        $anchoTexto = mb_strlen($zona['nombre']) * 7.6 + 18;
        return '<g class="zona" data-zona="' . escapar($zona['id']) . '">'
            . '<rect x="' . $x . '" y="' . $y . '" width="' . round($anchoTexto, 1) . '" height="20" rx="10"/>'
            . '<text x="' . round($x + $anchoTexto / 2, 1) . '" y="' . ($y + 14) . '" text-anchor="middle">' . escapar(mb_strtoupper($zona['nombre'])) . '</text></g>';
    }

    private function dibujarRosaDeLosVientos(float $centroX, float $centroY): string
    {
        $puntas = '';
        foreach ([0, 90, 180, 270] as $grados) {
            $puntas .= '<path d="M0,-27 L5,-5 L0,0 L-5,-5Z" transform="rotate(' . $grados . ')"/>';
        }
        $diagonales = '';
        foreach ([45, 135, 225, 315] as $grados) {
            $diagonales .= '<path d="M0,-16 L3,-4 L0,0 L-3,-4Z" transform="rotate(' . $grados . ')"/>';
        }
        return '<g class="rosa" transform="translate(' . $centroX . ',' . $centroY . ')" aria-hidden="true">'
            . '<circle r="31" class="rosa-aro"/>' . $diagonales . $puntas . '<text y="-34" text-anchor="middle">N</text></g>';
    }

    private function dibujarCartela(float $x, float $y): string
    {
        return '<g class="cartela" aria-hidden="true"><text x="' . $x . '" y="' . $y . '">Archipiélago CIFP · cada región es una clase o una pantalla</text></g>';
    }
}
