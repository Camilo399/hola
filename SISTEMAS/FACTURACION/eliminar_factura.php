<?php
include_once '../CONEXION/conexion.php'; 

if (!isset($pdo) || $pdo === null) {
    die("Error de Conexión: La conexión PDO no fue establecida.");
}

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $id_factura = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($id_factura === false || $id_factura <= 0) {
        header("Location: listar_facturas.php?error=ID de factura inválido.", true, 303);
        exit();
    }
    
    $sql = "DELETE FROM facturas WHERE id_factura = :id";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id_factura, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            header("Location: listar_facturas.php?mensaje=Factura eliminada exitosamente.", true, 303);
        } else {
            header("Location: listar_facturas.php?error=No se pudo eliminar la factura.", true, 303);
        }
        
        exit();
        
    } catch (PDOException $e) {
        header("Location: listar_facturas.php?error=Error BD: " . urlencode($e->getMessage()), true, 303);
        exit();
    }
    
} else {
    header("Location: listar_facturas.php?error=Se requiere el ID de la factura.", true, 303);
    exit();
}
?>