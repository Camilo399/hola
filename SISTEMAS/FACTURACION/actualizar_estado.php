<?php
include_once '../CONEXION/conexion.php'; 
header('Content-Type: application/json');

if (!isset($pdo) || $pdo === null) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión a la base de datos.']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
    exit;
}

$id_factura = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nuevo_estado = filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_STRING);

$estados_permitidos = ['PENDIENTE', 'PAGADO', 'ANULADO'];

if (!$id_factura || !in_array($nuevo_estado, $estados_permitidos)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Datos inválidos.']);
    exit;
}

$sql = "UPDATE facturas SET estado_pago = :estado WHERE id_factura = :id";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':estado', $nuevo_estado);
    $stmt->bindParam(':id', $id_factura, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Fallo al ejecutar la actualización.']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de BD.']);
}
?>