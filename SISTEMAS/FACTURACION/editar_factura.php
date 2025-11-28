<?php
include_once '../CONEXION/conexion.php'; 
$ruta_base = '../';

if (!isset($pdo) || $pdo === null) {
    die("<div style='text-align: center; padding: 20px; color: white; background-color: #d9534f; font-family: sans-serif;'>Error de Conexión: La conexión PDO no fue establecida.</div>");
}

$factura = null;
$error = null;
$mensaje = null;
$id_factura = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_factura) {
    die("ID de factura requerido para la edición.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_factura = filter_input(INPUT_POST, 'numero_factura', FILTER_SANITIZE_STRING);
    $fecha_emision = filter_input(INPUT_POST, 'fecha_emision', FILTER_SANITIZE_STRING);
    $mes_facturado = filter_input(INPUT_POST, 'mes_facturado', FILTER_SANITIZE_STRING);
    $id_jugador = filter_input(INPUT_POST, 'id_jugador_hidden', FILTER_VALIDATE_INT);
    $id_entrenador = filter_input(INPUT_POST, 'id_entrenador', FILTER_VALIDATE_INT);
    $categoria_servicio = filter_input(INPUT_POST, 'categoria_servicio', FILTER_SANITIZE_STRING);
    $base_imponible = filter_input(INPUT_POST, 'base_imponible', FILTER_VALIDATE_FLOAT);
    $porcentaje_impuesto = filter_input(INPUT_POST, 'porcentaje_impuesto', FILTER_VALIDATE_FLOAT);
    $estado_pago = filter_input(INPUT_POST, 'estado_pago', FILTER_SANITIZE_STRING);
    
    $monto_impuesto = ($base_imponible * $porcentaje_impuesto) / 100;
    $total_factura = $base_imponible + $monto_impuesto;
    
    $sql_update = "
        UPDATE facturas SET 
            numero_factura = :num_fac, 
            fecha_emision = :fecha_emi, 
            mes_facturado = :mes_fac, 
            id_jugador = :id_jug, 
            id_entrenador = :id_entr, 
            categoria_servicio = :cat_serv, 
            base_imponible = :base_imp, 
            porcentaje_impuesto = :por_imp, 
            monto_impuesto = :mon_imp, 
            total_factura = :total_fac,
            estado_pago = :estado_pago
        WHERE id_factura = :id_fac
    ";
    
    try {
        $stmt = $pdo->prepare($sql_update);
        
        $stmt->bindParam(':num_fac', $numero_factura);
        $stmt->bindParam(':fecha_emi', $fecha_emision);
        $stmt->bindParam(':mes_fac', $mes_facturado);
        $stmt->bindParam(':id_jug', $id_jugador, PDO::PARAM_INT);
        
        if ($id_entrenador === false || $id_entrenador == 0) {
            $stmt->bindValue(':id_entr', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(':id_entr', $id_entrenador, PDO::PARAM_INT);
        }
        
        $stmt->bindParam(':cat_serv', $categoria_servicio);
        $stmt->bindParam(':base_imp', $base_imponible);
        $stmt->bindParam(':por_imp', $porcentaje_impuesto);
        $stmt->bindParam(':mon_imp', $monto_impuesto);
        $stmt->bindParam(':total_fac', $total_factura);
        $stmt->bindParam(':estado_pago', $estado_pago);
        $stmt->bindParam(':id_fac', $id_factura, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $mensaje = "Factura N° " . htmlspecialchars($numero_factura) . " actualizada exitosamente.";
        
    } catch (PDOException $e) {
        $error = "Error al actualizar la factura: " . $e->getMessage();
    }
}

$sql_factura = "
    SELECT 
        f.*, 
        j.nombre AS nombre_jugador, j.apellido AS apellido_jugador, j.documento_identidad
    FROM 
        facturas f
    JOIN 
        jugador j ON f.id_jugador = j.id_jugador
    WHERE 
        f.id_factura = :id
";

try {
    $stmt_fac = $pdo->prepare($sql_factura);
    $stmt_fac->bindParam(':id', $id_factura, PDO::PARAM_INT);
    $stmt_fac->execute();
    $factura = $stmt_fac->fetch(PDO::FETCH_ASSOC);

    if (!$factura) {
        die("Error: Factura no encontrada.");
    }
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

$entrenadores = $pdo->query("SELECT id_entrenador, nombre, apellido FROM entrenador ORDER BY apellido")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Factura N° <?php echo htmlspecialchars($factura['numero_factura']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css">
</head>
<body>
    <?php include $ruta_base . 'TEMPORALES/header.php'; ?>

    <main class="container">
        <h2><i class="fas fa-edit"></i> Editar Factura N° <?php echo htmlspecialchars($factura['numero_factura']); ?></h2>
        
        <?php if (isset($error)): ?>
            <p class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if (isset($mensaje)): ?>
            <p class="alerta alerta-exito"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form action="editar_factura.php?id=<?php echo $id_factura; ?>" method="POST" class="formulario">
            <fieldset>
                <legend>Datos del Emisor y N° Factura</legend>
                
                <div class="form-group">
                    <label>Club Emisor:</label>
                    <input type="text" value="CLUB DEPORTIVO ALIANZA RAQUIRA" readonly class="readonly-field">
                </div>
                
                <div class="form-group">
                    <label>Adquirente / Destinatario:</label>
                    <input type="text" value="Jugador y/o Representante" readonly class="readonly-field">
                </div>
                
                <div class="form-group">
                    <label>Moneda:</label>
                    <input type="text" value="PESO COLOMBIANO (COP)" readonly class="readonly-field">
                </div>
                
                <div class="form-group">
                    <label for="numero_factura">Número de Factura:</label>
                    <input type="text" id="numero_factura" name="numero_factura" value="<?php echo htmlspecialchars($factura['numero_factura']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="fecha_emision">Fecha de Emisión:</label>
                    <input type="date" id="fecha_emision" name="fecha_emision" value="<?php echo htmlspecialchars($factura['fecha_emision']); ?>" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Datos del Jugador (Cliente)</legend>
                
                <div class="form-group">
                    <label>Jugador Actual:</label>
                    <input type="text" value="<?php echo htmlspecialchars($factura['nombre_jugador'] . ' ' . $factura['apellido_jugador']); ?>" readonly class="readonly-field">
                    <input type="hidden" id="id_jugador_hidden" name="id_jugador_hidden" value="<?php echo htmlspecialchars($factura['id_jugador']); ?>"> 
                </div>

                <div class="form-group">
                    <label>Documento ID:</label>
                    <input type="text" value="<?php echo htmlspecialchars($factura['documento_identidad']); ?>" readonly class="readonly-field">
                </div>
                
            </fieldset>
            
            <fieldset>
                <legend>Detalles del Cobro</legend>

                <div class="form-group">
                    <label for="estado_pago">Estado de Pago:</label>
                    <select id="estado_pago" name="estado_pago" required>
                        <?php 
                        $estados = ['PENDIENTE', 'PAGADO', 'ANULADO'];
                        foreach ($estados as $estado): ?>
                            <option value="<?php echo $estado; ?>" <?php echo ($factura['estado_pago'] == $estado) ? 'selected' : ''; ?>>
                                <?php echo $estado; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="mes_facturado">Mes Facturado:</label>
                    <input type="text" id="mes_facturado" name="mes_facturado" value="<?php echo htmlspecialchars($factura['mes_facturado']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="id_entrenador">Entrenador Asociado (Opcional):</label>
                    <select id="id_entrenador" name="id_entrenador">
                        <option value="">-- Seleccione un Entrenador --</option>
                        <?php foreach ($entrenadores as $entrenador): ?>
                            <option value="<?php echo $entrenador['id_entrenador']; ?>" <?php echo ($factura['id_entrenador'] == $entrenador['id_entrenador']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($entrenador['nombre'] . ' ' . $entrenador['apellido']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="categoria_servicio">Concepto del Servicio:</label>
                    <input type="text" id="categoria_servicio" name="categoria_servicio" value="<?php echo htmlspecialchars($factura['categoria_servicio']); ?>" required>
                </div>

            </fieldset>
            
            <fieldset>
                <legend>Monto a Cobrar (Cálculo Único)</legend>

                <div class="form-group">
                    <label for="base_imponible">Base Imponible (Precio Único):</label>
                    <input type="number" step="0.01" min="0" id="base_imponible" name="base_imponible" value="<?php echo htmlspecialchars($factura['base_imponible']); ?>" oninput="calcularTotales()" required>
                </div>
                
                <div class="form-group">
                    <label for="porcentaje_impuesto">Porcentaje Impuesto (%):</label>
                    <input type="number" step="0.01" min="0" max="100" id="porcentaje_impuesto" name="porcentaje_impuesto" value="<?php echo htmlspecialchars($factura['porcentaje_impuesto']); ?>" oninput="calcularTotales()" required>
                </div>

                <div class="form-group">
                    <label for="monto_impuesto">Monto Impuesto:</label>
                    <input type="number" step="0.01" id="monto_impuesto" name="monto_impuesto" readonly value="<?php echo htmlspecialchars($factura['monto_impuesto']); ?>" class="readonly-field">
                </div>

                <div class="form-group">
                    <label for="total_factura">Total a Pagar:</label>
                    <input type="number" step="0.01" id="total_factura" name="total_factura" readonly value="<?php echo htmlspecialchars($factura['total_factura']); ?>" class="readonly-field">
                </div>
                
            </fieldset>
            
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Guardar Cambios</button>
            <a href="ver_factura.php?id=<?php echo $id_factura; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancelar</a>
        </form>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>
    
    <script>
        function calcularTotales() {
            const base = parseFloat(document.getElementById('base_imponible').value) || 0;
            const porcentaje = parseFloat(document.getElementById('porcentaje_impuesto').value) || 0;
            
            const montoImpuesto = (base * porcentaje) / 100;
            const totalFactura = base + montoImpuesto;
            
            document.getElementById('monto_impuesto').value = montoImpuesto.toFixed(2);
            document.getElementById('total_factura').value = totalFactura.toFixed(2);
        }
        window.onload = calcularTotales; 
    </script>
</body>
</html>