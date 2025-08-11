<?php
require_once '../model/persona.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['nombre']) && !empty($data['dni']) && !empty($data['fec_nac'])
) {
    $persona = new Persona();
    $resultado = $persona->guardar($data['nombre'], $data['dni'], $data['fec_nac'], $data['conformidad']);

    echo json_encode([
        'success' => $resultado,
        'message' => $resultado ? 'Registro guardado con éxito.' : 'Error al guardar.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Datos incompletos.'
    ]);
}
