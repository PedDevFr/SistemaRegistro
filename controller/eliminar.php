<?php
    require_once '../model/persona.php';
    $data = json_decode(file_get_contents("php://input"), true);

    $persona = new Persona();
    $respuesta = $persona->eliminar($data['id_persona']);
    
    echo json_encode($respuesta);

?>