<?php
include_once '../CONEXION/conexion.php'; 
$ruta_base = '../';
include $ruta_base . 'TEMPORALES/header.php'; 

if (!isset($pdo) || $pdo === null) {
    exit("<div style='text-align: center; padding: 20px; color: white; background-color: #d9534f; font-family: sans-serif;'>Error de Conexión: La conexión PDO no fue establecida.</div>");
}

$factura = null;
$error = null;

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $id_factura = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($id_factura === false || $id_factura <= 0) {
        $error = "ID de factura inválido.";
    } else {
        $sql = "
            SELECT 
                f.*, 
                j.nombre AS nombre_jugador, j.apellido AS apellido_jugador, j.documento_identidad, 
                e.nombre AS nombre_entrenador, e.apellido AS apellido_entrenador
            FROM 
                facturas f
            JOIN 
                jugador j ON f.id_jugador = j.id_jugador
            LEFT JOIN 
                entrenador e ON f.id_entrenador = e.id_entrenador
            WHERE 
                f.id_factura = :id
        ";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id_factura, PDO::PARAM_INT);
            $stmt->execute();
            $factura = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$factura) {
                $error = "Factura no encontrada.";
            }
            
        } catch (PDOException $e) {
            $error = "Error de base de datos: " . $e->getMessage();
        }
    }
} else {
    $error = "Se requiere el ID de la factura.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Factura N° <?php echo $factura ? htmlspecialchars($factura['numero_factura']) : 'Error'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<style>
.factura-print-area {
    background-color: #FFFFFF;
    color: #000000; 
    padding: 40px;
    margin: 20px auto;
    max-width: 900px;
    border: 2px solid #000000; 
    border-radius: 0;
    box-shadow: none; 
    font-family: Arial, sans-serif;
}
.header-factura {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 3px solid #000000;
    padding-bottom: 15px;
    margin-bottom: 25px;
}
.club-info h1 {
    font-size: 1.8rem;
    font-weight: 900;
    margin: 0;
}
.club-info p {
    margin: 3px 0;
    font-size: 0.9rem;
    color: #333; 
}
.info-factura h2 {
    font-size: 1.6rem;
    font-weight: 800;
    margin: 0;
    text-align: right;
    color: #000000;
}
.info-factura p {
    margin: 3px 0;
    font-weight: bold;
    text-align: right;
    color: #000000;
}
.factura-detalle {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}
.factura-detalle fieldset {
    flex: 1;
    min-width: 45%;
    border: 1px solid #333; 
    padding: 15px;
    border-radius: 0;
    background-color: #F8F8F8; 
}
.factura-detalle legend {
    font-weight: 700;
    font-size: 1.1rem;
    color: #000;
    padding: 0 10px;
    background-color: #F8F8F8; 
}
h3 {
    margin-top: 30px;
    margin-bottom: 15px;
    font-size: 1.3rem;
    border-bottom: 1px solid #333;
    padding-bottom: 5px;
}
.factura-items {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    font-size: 1rem;
}
.factura-items thead tr {
    background-color: #E0E0E0; 
    color: #000000;
    border: 1px solid #000000;
}
.factura-items th, .factura-items td {
    border: 1px solid #000000;
    padding: 12px;
    text-align: left;
}
.factura-items th {
    font-weight: 800;
    text-transform: uppercase;
}
.factura-items td:nth-child(2), .factura-items td:nth-child(3) {
    text-align: right;
    font-weight: 600;
}
.factura-items th:nth-child(2), .factura-items th:nth-child(3) {
    text-align: right;
}
.factura-totales {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
}
.totales-box {
    width: 350px;
    border: 3px solid #000000;
    padding: 18px;
    line-height: 1.8;
}
.totales-box p {
    display: flex;
    justify-content: space-between;
    font-weight: 600;
    color: #333;
    margin: 5px 0;
}
.total-final {
    font-size: 1.7rem !important;
    font-weight: 900 !important;
    color: #000000 !important; 
    padding-top: 15px;
    border-top: 1px dashed #666 !important;
    margin-top: 10px;
}
.total-final span {
    color: #000000 !important;
}
.no-print {
    margin: 20px auto;
    max-width: 900px;
    text-align: right;
}
@media print {
    .responsive-header, .footer-admin, .no-print { 
        display: none !important; 
    }
    .factura-print-area {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important; 
        border: none !important;
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important;
        color: #000 !important;
    }
    .factura-detalle fieldset, .factura-items th, .factura-items td, .totales-box, .header-factura, .total-final {
        border-color: #000000 !important;
    }
    .factura-items th {
        background-color: #E0E0E0 !important;
        color: #000 !important;
    }
    .factura-detalle, 
    .factura-items,
    .factura-totales { 
        page-break-inside: avoid;
    }
    .factura-totales {
        margin-bottom: 50px !important; 
    }
}
</style>

</head>
<body>
    <main class="container">
        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php else: ?>
            <div class="crud-actions no-print">
                <a href="editar_factura.php?id=<?php echo $factura['id_factura']; ?>" class="btn-warning"><i class="fas fa-edit"></i> Editar</a>
                
                <button onclick="window.print()" class="btn-success"><i class="fas fa-print"></i> Imprimir Factura</button>
                
                <a href="listar_facturas.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Volver al Listado</a>
            </div>
            
            <div class="factura-print-area">
                
                <div class="header-factura">
                    <div class="club-info">
                        <h1>CLUB DEPORTIVO ALIANZA RAQUIRA</h1>
                        <p>Ráquira, Boyacá, Colombia</p>
                    </div>
                    <div class="info-factura">
                        <h2>FACTURA DE VENTA</h2>
                        <p>Nº: <span style="color:#000;"><?php echo htmlspecialchars($factura['numero_factura']); ?></span></p>
                        <p>Fecha: <?php echo htmlspecialchars($factura['fecha_emision']); ?></p>
                    </div>
                </div>

                <div class="factura-detalle">
                    <fieldset>
                        <legend>ADQUIRENTE / DESTINATARIO</legend>
                        <p><strong>Jugador/Cliente:</strong> <?php echo htmlspecialchars($factura['nombre_jugador'] . ' ' . $factura['apellido_jugador']); ?></p>
                        <p><strong>Documento ID:</strong> <?php echo htmlspecialchars($factura['documento_identidad']); ?></p>
                        <p><strong>Moneda:</strong> PESO COLOMBIANO (COP)</p>
                    </fieldset>
                    
                    <fieldset>
                        <legend>DATOS DE PAGO Y COBRO</legend>
                        <p><strong>Mes Facturado:</strong> <?php echo htmlspecialchars($factura['mes_facturado']); ?></p>
                        <p><strong>Entrenador:</strong> <?php echo $factura['nombre_entrenador'] ? htmlspecialchars($factura['nombre_entrenador'] . ' ' . $factura['apellido_entrenador']) : 'N/A'; ?></p>
                        <p><strong>Estado:</strong> <span class="estado-<?php echo strtolower($factura['estado_pago']); ?>"><?php echo htmlspecialchars($factura['estado_pago']); ?></span></p>
                    </fieldset>
                </div>
                
                <h3>Descripción de las Operaciones</h3>
                <table class="data-table factura-items">
                    <thead>
                        <tr>
                            <th style="width: 70%;">Concepto del Servicio</th>
                            <th style="width: 15%; text-align: right;">Base</th>
                            <th style="width: 15%; text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo htmlspecialchars($factura['categoria_servicio']); ?></td>
                            <td style="text-align: right;">$ <?php echo number_format($factura['base_imponible'], 2); ?></td>
                            <td style="text-align: right;">$ <?php echo number_format($factura['base_imponible'], 2); ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="factura-totales">
                    <div class="totales-box">
                        <p>Subtotal (Base): <span>$ <?php echo number_format($factura['base_imponible'], 2); ?></span></p>
                        <p>Impuesto (<?php echo htmlspecialchars($factura['porcentaje_impuesto']); ?>%): <span>$ <?php echo number_format($factura['monto_impuesto'], 2); ?></span></p>
                        <p class="total-final">TOTAL A PAGAR: <span>$ <?php echo number_format($factura['total_factura'], 2); ?></span></p>
                    </div>
                </div>

                <p style="text-align: center; margin-top: 40px; border-top: 1px solid #ccc; padding-top: 10px; font-size: 0.85rem; color: #666;">
                    * Documento equivalente generado por el CLUB DEPORTIVO ALIANZA RAQUIRA.
                </p>
            </div>
            
        <?php endif; ?>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>
    
</body>
</html>