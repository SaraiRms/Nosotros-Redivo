<?php
class ClaseConexion {
    private $conexion;

    public function EstableceConexion() {
        $this->conexion = mysqli_connect('127.0.0.1', 'root', '', 'contactos_redivo');
        
        if (!$this->conexion) {
            die("La conexion no se ha podido establecer: " . mysqli_connect_error());
        }
        
        mysqli_set_charset($this->conexion, "utf8mb4");
        
        return $this->conexion;
    }
}
?>