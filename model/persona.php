<?php

require_once "../database/database.php";

class Persona{
    private $pdo;
    
    public function __construct()
    {
        $db = new Database();
        $this->pdo = $db->getConection();
    }
    
    public function eliminar($id_persona){
        $query = "DELETE FROM persona WHERE id_persona = :id_persona";
        $statement = $this->pdo->prepare($query);
        $execute = $statement->execute([
            'id_persona' => $id_persona,
        ]);
        return $execute;
    }

    public function guardar($nombre, $dni, $fec_nac, $conformidad){
        $query = "INSERT INTO persona(nombre,dni,fec_nac,conformidad) VALUES (:nombre, :dni, :fec_nac, :conformidad)";

        $statement = $this->pdo->prepare($query);
        $execute = $statement->execute([
            'nombre' => $nombre,
            'dni' => $dni,
            'fec_nac' => $fec_nac,
            'conformidad' => $conformidad ? 1 : 0
        ]);

        return $execute;
    }

    public function mostrar() {
        $sql = "SELECT id_persona, nombre, dni, fec_nac, conformidad FROM persona";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    public function obtenerPorId($id_persona){
        $sql = "SELECT * FROM persona WHERE id_persona = :id_persona";
        $stmt = $this->pdo->prepare($sql);
        $execute = $stmt->execute(['id_persona' => $id_persona]);
        if ($execute) {
            return $array = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return "error";
        }
    }

    public function actualizar($nombre, $dni, $fec_nac, $id_persona){
        $sql = "UPDATE persona SET nombre = :nombre , dni = :dni, fec_nac = :fec_nac WHERE id_persona = :id_persona";
        $stmt = $this->pdo->prepare($sql);
        $execute = $stmt->execute([
            'nombre' => $nombre,
            'dni' => $dni,
            'fec_nac' => $fec_nac,
            'id_persona' => $id_persona
        ]);
        return $execute;
    }


}

?>