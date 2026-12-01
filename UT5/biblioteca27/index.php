<?php
//http://localhost/UT5/biblioteca27/index.php?controller=usuario&action=listarUsuarios


$controlador = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'mostrarHome'; // Ver usuarios
$idUser = $_GET['idUser'] ?? null;
$idLibro = $_GET['idLibro'] ?? null;

$controllerFile = 'controllers/' . ucfirst($controlador) . 'Controller.php';

if (file_exists($controllerFile)) { //se podría meter aquí también method_exists
    require_once $controllerFile;

    //$controller = new UsuarioController();
    $controllerClass = ucfirst($controlador) . 'Controller'; //UsuarioController
    $controller = new $controllerClass(); //new UsuarioController();

    // $controller->listarUsuarios();
    if(method_exists($controller, $action)){
        $controller->$action($idUser, $idLibro);
    }else{
        require('controllers/HomeController.php');
        $homeController = new HomeController();
        $homeController->mostrarHome();
    }
}else{
    require('views/HomeView.php');
}
?>