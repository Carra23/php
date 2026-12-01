<?php
    require_once 'config/Conexion.php';
    
    class HomeModel{
        private PDO $conexion;

        public function __construct(){
            $conexion = new Conexion();
            $this->conexion = $conexion->getConexion();
        }
    }
?>