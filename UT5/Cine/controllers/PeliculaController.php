<?php
    require_once __DIR__ . '/../models/PeliculaModel.php';
    class PeliculaController{
        private PeliculaModel $peliculaModel;

        public function __construct(){
            $this->peliculaModel = new PeliculaModel();
        }

        public function listarPeliculas(){
            $peliculas = $this->peliculaModel->listarPeliculas();
            require __DIR__ . '/../views/CatalogoView.php';
        }
        
        public function mostrarPelicula(string $titulo){
            $peliculas = $this->peliculaModel->getPeliculaTitulo($titulo);
            require __DIR__ . '/../views/PeliculaView.php';
        }
        
    }
?>