<?php
    require_once 'models/PrestamoModel.php';
    class PrestamoController{
        private PrestamoModel $prestamoModel;

        public function __construct(){
            $this->prestamoModel = new PrestamoModel();
        }

        public function insertarPrestamo($idUser, $idLibro){
            $prestamo = $this->prestamoModel->insertarPrestamo($idUser, $idLibro);
            require 'views/PrestamoView.php';
        }
    }
?>