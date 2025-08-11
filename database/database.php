<?php

class Database{
    private $server = "localhost";
    private $bd = "bd_registro";
    private $usuario = "root";
    private $clave = "1234";
    
    private $conexion;

    public function __construct()
    {
        try {
            $this->conexion = new PDO("mysql:host=$this->server;dbname=$this->bd", $this->usuario,$this->clave);
        } catch (PDOException $e) {
            die("Error de conexión: ". $e->getMessage());
        }
    }

    public function getConection(){
        return $this->conexion;
    }
}

?>
