<?php
    class HomeController{
        private HomeModel $homeModel;
        public function __construct(){
            //$this->homeModel = new HomeModel;
        }

        public function mostrarHome(){
            require 'views/HomeView.php';
        }
    }
?>