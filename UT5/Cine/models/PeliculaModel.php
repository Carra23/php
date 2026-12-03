<?php
    require_once 'config/Conexion.php';
    class PeliculaModel{
        private PDO $conexion;

        public function __construct(){
            $conexion = new Conexion();
            $this->conexion = $conexion->getConexion();
        }

        public function listarPeliculas():array{
            $sql = 'SELECT * FROM peliculas';
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $peliculas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $peliculas;
        }

        public function getPeliculaTitulo(string $titulo):array{
            $sql = "SELECT * FROM `peliculas` WHERE `titulo` LIKE ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute(["%" . $titulo . "%"]);
            $peliculas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $peliculas;
            }
        }
?>