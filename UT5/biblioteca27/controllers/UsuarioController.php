<?php
    require_once 'models/UsuarioModel.php';
    class UsuarioController{
        private UsuarioModel $usuarioModel;

        public function __construct(){
            $this->usuarioModel = new UsuarioModel();
        }

        public function listarUsuarios(?int $id = null){
            $usuarios = $this->usuarioModel->getUsuarios();
            require 'views/UsuarioView.php';
        }

        public function getUsuarioID($id){
            $usuario = $this->usuarioModel->getUsuarioID($id);
            require 'views/UsuarioIDView.php';
        }
    }
?>