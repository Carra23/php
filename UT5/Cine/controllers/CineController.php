<?php
    require_once __DIR__ . '/../models/CineModel.php';
    class CineController{
        private CineModel $cineModel;

        public function __construct(){
            $this->cineModel = new CineModel();
        }

        public function mostrarCine(): void{   
		    require __DIR__ . "/../views/CineView.php";
	    }

    }

?>