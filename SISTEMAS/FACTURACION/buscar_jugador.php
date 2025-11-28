<?php
include_once '../CONEXION/conexion.php'; 

// Establecer cabeceras para respuesta JSON
header('Content-Type: application/json');

if (!isset($_GET['doc_id']) || empty($_GET['doc_id'])) {
    echo json_encode(['error' => 'Documento ID no proporcionado.']);
    exit;
}

$documento_id = filter_input(INPUT_GET, 'doc_id', FILTER_SANITIZE_STRING);

$sql = "
    SELECT 
        id_jugador, nombre, apellido, documento_identidad
    FROM 
        jugador
    WHERE 
        documento_identidad = :doc_id
    LIMIT 1
";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':doc_id', $documento_id);
    $stmt->execute();
    $jugador = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($jugador) {
        echo json_encode($jugador);
    } else {
        echo json_encode(['error' => 'Jugador no encontrado con ese documento.']);
    }

} catch (PDOException $e) {
    echo json_encode(['error' => 'Error de la base de datos: ' . $e->getMessage()]);
}
?>