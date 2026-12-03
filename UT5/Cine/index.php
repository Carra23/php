<?php

$controlador = $_GET['controller'] ?? 'cine'; // Página por defecto, ya que el index será el front controller y el home tendrá los links o la navegacion a las otras
$action = $_GET['action'] ?? 'mostrarCine'; // Ver usuarios
$id = $_GET['id'] ?? null;

$controllerFile = __DIR__ . '/controllers/' . ucfirst($controlador) . 'Controller.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $controllerClass = ucfirst($controlador) . 'Controller'; //UsuarioController
    $controller = new $controllerClass(); //new UsuarioController();

    // $controller->listarUsuarios();
    if(method_exists($controller, $action)){
        $controller->$action($id);
    }else{
        require_once __DIR__ . '/controllers/CineController.php';
        $cineController = new CineController();
        $cineController->mostrarCine();
    }
}else{
    require_once __DIR__ . '/views/CineView.php';
}
?>