<?php
    require_once 'config/Conexion.php';
    class PrestamoModel{
        private PDO $conexion;

        public function __construct(){
            $conexion = new Conexion();
            $this->conexion = $conexion->getConexion();
        }

        public function insertarPrestamo($idUser, $idlibro): bool{
            $sql = "INSERT INTO prestamos ( `id_usuario`, `id_libro`, `fecha_prestamo`) VALUES (:usuario, :libro, :fecha)";
            $sql = $this->conexion->prepare($sql);
            $result = $sql->execute([":usuario" => $idUser, ":libro" => $idlibro, ":fecha" => date('Y-m-d H:i:s')]);
            $sql->closeCursor();
            return $result;
        }
    }
?>