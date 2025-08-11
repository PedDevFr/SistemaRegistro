<?php
    require_once '../model/persona.php';
    

    $persona = new Persona();
    $registros = $persona->mostrar();

    echo json_encode($registros);

?>