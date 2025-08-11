<?php
    require_once '../model/persona.php';
    $data = json_decode(file_get_contents("php://input"), true);

    $persona = new Persona();
    $registros = $persona->actualizar($data['nombre'], $data['dni'], $data['fec_nac'], $data['id_persona']);

    echo json_encode($registros);

?>