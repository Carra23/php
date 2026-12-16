<?php
declare(strict_types=1);

/**
 * Enrutador: traduce  ?controlador=<nombre>&accion=<método>  en una llamada a un controlador.
 * Solo se admiten los controladores de la lista blanca RUTAS (nunca se crea un objeto
 * a partir de un texto que venga directamente del usuario).
 */
final class Router
{
    /** Controladores permitidos: nombre en la URL → clase */
    private const RUTAS = [
        'inicio'    => 'InicioController',
        'auth'      => 'AuthController',
        'elementos' => 'ElementosController',
        'admin'     => 'AdminController',
    ];

    public function __construct(private readonly Database $baseDatos)
    {
    }

    /** @param array $parametros normalmente $_GET */
    public function despachar(array $parametros): void
    {
        // TODO 1: manejador de peticiones.
        //   1. Leer $parametros['controlador'] (por defecto 'inicio') y $parametros['accion'] (por defecto 'index').
        //   2. Si el controlador no está en self::RUTAS → 404 (crear un InicioController y llamar a noEncontrado()).
        //   3. Crear el controlador: $nombreClase = self::RUTAS[$nombreControlador]; $controlador = new $nombreClase($this->baseDatos);
        //   4. Si la acción no es un método público de ese controlador → 404. No llamar a métodos que
        //      no sean acciones (por ejemplo, los del constructor o los heredados).
        //   5. Ejecutar la acción: $controlador->$accion();

        $controlador = $parametros['controlador'] ?? 'inicio'; 
        $action = $parametros['accion'] ?? 'index';
        

        if(!in_array($controlador, self::RUTAS)){
            $inicontrol = new InicioController($this->baseDatos);
            $inicontrol->noEncontrado();
        }else{
            $nombreClase = self::RUTAS[$controlador];
            $controllerFile = __DIR__ . '/controllers/' . ucfirst($nombreClase) . 'Controller.php';
            require_once $controllerFile;
            $controller = new $controlador($this->baseDatos);
            if(!method_exists($controller, $action)){
                $controller->noEncontrado();
            }else{
                $controller->$action();
            }
        }
    }
}