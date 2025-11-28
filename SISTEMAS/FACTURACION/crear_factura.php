<?php
include_once '../CONEXION/conexion.php'; 
$ruta_base = '../';
$CLUB_NOMBRE = "CLUB DEPORTIVO ALIANZA RAQUIRA";

// --- (A) Lógica de Procesamiento (Si el formulario fue enviado) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recolección y saneamiento de datos
    $numero_factura = filter_input(INPUT_POST, 'numero_factura', FILTER_SANITIZE_STRING); // Ya viene generado
    $fecha_emision = filter_input(INPUT_POST, 'fecha_emision', FILTER_SANITIZE_STRING);
    $mes_facturado = filter_input(INPUT_POST, 'mes_facturado', FILTER_SANITIZE_STRING);
    $id_jugador = filter_input(INPUT_POST, 'id_jugador_hidden', FILTER_VALIDATE_INT); // Usamos el ID oculto
    $id_entrenador = filter_input(INPUT_POST, 'id_entrenador', FILTER_VALIDATE_INT);
    $categoria_servicio = filter_input(INPUT_POST, 'categoria_servicio', FILTER_SANITIZE_STRING);
    $base_imponible = filter_input(INPUT_POST, 'base_imponible', FILTER_VALIDATE_FLOAT);
    $porcentaje_impuesto = filter_input(INPUT_POST, 'porcentaje_impuesto', FILTER_VALIDATE_FLOAT);
    
    // 2. Cálculo de totales (para asegurar la precisión)
    $monto_impuesto = ($base_imponible * $porcentaje_impuesto) / 100;
    $total_factura = $base_imponible + $monto_impuesto;
    
    // 3. Preparación de la consulta de inserción
    $sql_insert = "
        INSERT INTO facturas (
            numero_factura, fecha_emision, mes_facturado, id_jugador, 
            id_entrenador, categoria_servicio, base_imponible, 
            porcentaje_impuesto, monto_impuesto, total_factura, estado_pago
        ) VALUES (
            :num_fac, :fecha_emi, :mes_fac, :id_jug, 
            :id_entr, :cat_serv, :base_imp, 
            :por_imp, :mon_imp, :total_fac, 'PENDIENTE'
        )
    ";
    
    try {
        $stmt = $pdo->prepare($sql_insert);
        
        $stmt->bindParam(':num_fac', $numero_factura);
        $stmt->bindParam(':fecha_emi', $fecha_emision);
        $stmt->bindParam(':mes_fac', $mes_facturado);
        $stmt->bindParam(':id_jug', $id_jugador);
        
        // Manejo de id_entrenador
        if ($id_entrenador === false || $id_entrenador == 0) {
            $stmt->bindValue(':id_entr', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(':id_entr', $id_entrenador);
        }
        
        $stmt->bindParam(':cat_serv', $categoria_servicio);
        $stmt->bindParam(':base_imp', $base_imponible);
        $stmt->bindParam(':por_imp', $porcentaje_impuesto);
        $stmt->bindParam(':mon_imp', $monto_impuesto);
        $stmt->bindParam(':total_fac', $total_factura);
        
        $stmt->execute();
        
        // Redireccionar al listado con mensaje de éxito
        header("Location: listar_facturas.php?mensaje=Factura creada exitosamente con el N° " . $numero_factura);
        exit();
        
    } catch (PDOException $e) {
        // Error 23000 es para violación de UNIQUE KEY (número de factura duplicado)
        if ($e->getCode() == '23000') {
             $error = "Error: El número de factura generado ya existe. Por favor, intente de nuevo.";
        } else {
             $error = "Error al guardar la factura: " . $e->getMessage();
        }
    }
}

// --- (B) Lógica para obtener Entrenadores y Generar N° de Factura ---

// 1. Generación de Número de Factura Aleatorio (simple)
// Puedes usar algo más sofisticado si lo necesitas (ej: fecha + contador)
$numero_factura_autogen = 'FAC-' . time() . '-' . rand(100, 999);

// 2. Obtener Entrenadores para el SELECT
$entrenadores = $pdo->query("SELECT id_entrenador, nombre, apellido FROM entrenador ORDER BY apellido")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Factura | Alianza Raquira</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css">
</head>
<body>
    <?php include $ruta_base . 'TEMPORALES/header.php'; ?>

    <main class="container">
        <h2><i class="fas fa-plus"></i> Crear Nueva Factura</h2>
        
        <?php if (isset($error)): ?>
            <p class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="crear_factura.php" method="POST" class="formulario">
            <fieldset>
                <legend>Datos del Emisor y N° Factura</legend>
                
                <div class="form-group">
                    <label>Club Emisor:</label>
                    <input type="text" value="<?php echo htmlspecialchars($CLUB_NOMBRE); ?>" readonly class="readonly-field">
                </div>
                
                <div class="form-group">
                    <label for="numero_factura">Número de Factura (Automático):</label>
                    <input type="text" id="numero_factura" name="numero_factura" value="<?php echo htmlspecialchars($numero_factura_autogen); ?>" readonly class="readonly-field">
                </div>
                
                <div class="form-group">
                    <label for="fecha_emision">Fecha de Emisión:</label>
                    <input type="date" id="fecha_emision" name="fecha_emision" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Datos del Jugador (Cliente)</legend>
                
                <div class="form-group">
                    <label for="documento_id">Buscar Jugador por Documento ID:</label>
                    <input type="text" id="documento_id" name="documento_id" placeholder="Ingrese ID del Jugador" required>
                    <button type="button" class="btn btn-sm btn-info" id="btn-buscar-jugador">Buscar</button>
                    <input type="hidden" id="id_jugador_hidden" name="id_jugador_hidden" required> 
                </div>

                <div class="form-group">
                    <label>Jugador Seleccionado:</label>
                    <input type="text" id="nombre_jugador_display" readonly class="readonly-field" value="Pendiente de Búsqueda">
                </div>
                
            </fieldset>
            
            <fieldset>
                <legend>Detalles del Cobro</legend>

                <div class="form-group">
                    <label for="mes_facturado">Mes Facturado:</label>
                    <input type="text" id="mes_facturado" name="mes_facturado" placeholder="Ej: Septiembre 2025" required>
                </div>
                
                <div class="form-group">
                    <label for="id_entrenador">Entrenador Asociado (Opcional):</label>
                    <select id="id_entrenador" name="id_entrenador">
                        <option value="">-- Seleccione un Entrenador --</option>
                        <?php foreach ($entrenadores as $entrenador): ?>
                            <option value="<?php echo $entrenador['id_entrenador']; ?>">
                                <?php echo htmlspecialchars($entrenador['nombre'] . ' ' . $entrenador['apellido']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="categoria_servicio">Concepto del Servicio:</label>
                    <input type="text" id="categoria_servicio" name="categoria_servicio" placeholder="Ej: Mensualidad" required>
                </div>

            </fieldset>
            
            <fieldset>
                <legend>Monto a Cobrar (Cálculo Único)</legend>

                <div class="form-group">
                    <label for="base_imponible">Base Imponible (Precio Único):</label>
                    <input type="number" step="0.01" min="0" id="base_imponible" name="base_imponible" oninput="calcularTotales()" required>
                </div>
                
                <div class="form-group">
                    <label for="porcentaje_impuesto">Porcentaje Impuesto (%):</label>
                    <input type="number" step="0.01" min="0" max="100" id="porcentaje_impuesto" name="porcentaje_impuesto" value="0.00" oninput="calcularTotales()" required>
                </div>

                <div class="form-group">
                    <label for="monto_impuesto">Monto Impuesto (Se genera solo):</label>
                    <input type="number" step="0.01" id="monto_impuesto" name="monto_impuesto" readonly value="0.00" class="readonly-field">
                </div>

                <div class="form-group">
                    <label for="total_factura">Total a Pagar (Se genera solo):</label>
                    <input type="number" step="0.01" id="total_factura" name="total_factura" readonly value="0.00" class="readonly-field">
                </div>
                
            </fieldset>
            
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar Factura</button>
            <a href="listar_facturas.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
        </form>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>
    
    <script>
        // Función de cálculo de totales
        function calcularTotales() {
            const base = parseFloat(document.getElementById('base_imponible').value) || 0;
            const porcentaje = parseFloat(document.getElementById('porcentaje_impuesto').value) || 0;
            
            const montoImpuesto = (base * porcentaje) / 100;
            const totalFactura = base + montoImpuesto;
            
            document.getElementById('monto_impuesto').value = montoImpuesto.toFixed(2);
            document.getElementById('total_factura').value = totalFactura.toFixed(2);
        }

        // -----------------------------------------------------------
        // LÓGICA DE BÚSQUEDA DE JUGADOR POR ID
        // -----------------------------------------------------------

        document.getElementById('btn-buscar-jugador').addEventListener('click', async () => {
            const documentoId = document.getElementById('documento_id').value;
            const nombreDisplay = document.getElementById('nombre_jugador_display');
            const idJugadorHidden = document.getElementById('id_jugador_hidden');

            if (!documentoId) {
                alert("Por favor, ingrese el Documento ID del jugador.");
                return;
            }

            try {
                // Haremos una petición AJAX a un nuevo archivo PHP (ej: buscar_jugador.php)
                // NOTA: Debes crear el archivo 'buscar_jugador.php' en la carpeta FACTURACION
                const response = await fetch('buscar_jugador.php?doc_id=' + encodeURIComponent(documentoId));
                const data = await response.json();

                if (data.error) {
                    nombreDisplay.value = 'ERROR: ' + data.error;
                    idJugadorHidden.value = '';
                } else if (data.id_jugador) {
                    nombreDisplay.value = data.nombre + ' ' + data.apellido + ' (ID: ' + data.documento_identidad + ')';
                    idJugadorHidden.value = data.id_jugador;
                    alert("Jugador encontrado y seleccionado.");
                } else {
                    nombreDisplay.value = 'Jugador no encontrado.';
                    idJugadorHidden.value = '';
                }

            } catch (e) {
                nombreDisplay.value = 'Error de conexión o servidor.';
                idJugadorHidden.value = '';
                console.error(e);
            }
        });
    </script>
</body>
</html>