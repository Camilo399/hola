<?php
include_once '../CONEXION/conexion.php'; 

if (!isset($pdo) || $pdo === null) {
    die("<div style='text-align: center; padding: 20px; color: white; background-color: #d9534f; font-family: sans-serif;'>ERROR FATAL: La conexión PDO no fue establecida.</div>");
}

$sql = "
    SELECT 
        f.id_factura,
        f.numero_factura,
        f.fecha_emision,
        f.total_factura,
        f.estado_pago,
        f.categoria_servicio,
        j.nombre AS nombre_jugador,
        j.apellido AS apellido_jugador,
        e.nombre AS nombre_entrenador 
    FROM 
        facturas f
    JOIN 
        jugador j ON f.id_jugador = j.id_jugador
    LEFT JOIN 
        entrenador e ON f.id_entrenador = e.id_entrenador
    ORDER BY 
        f.fecha_emision DESC, f.numero_factura DESC;
";

try {
    $resultado = $pdo->query($sql);
} catch (PDOException $e) {
    die("Error al listar facturas: " . $e->getMessage());
}

$ruta_base = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Facturas | Club</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css">
</head>
<body>
    <?php include $ruta_base . 'TEMPORALES/header.php'; ?>

    <main class="container">
        <h2><i class="fas fa-file-invoice"></i> Listado de Facturas</h2>
        
        <?php if (isset($_GET['mensaje'])): ?>
            <p class="alerta alerta-exito"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['mensaje']); ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <p class="alerta alerta-error"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <a href="crear_factura.php" class="btn btn-primary"><i class="fas fa-plus"></i> Crear Nueva Factura</a>

        <?php if ($resultado->rowCount() > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th data-label="Nº Factura">Nº Factura</th>
                        <th data-label="Fecha">Fecha</th>
                        <th data-label="Cliente">Jugador (Cliente)</th>
                        <th data-label="Concepto">Concepto</th>
                        <th data-label="Total">Total</th>
                        <th data-label="Estado">Estado</th>
                        <th data-label="Acciones">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['numero_factura']); ?></td>
                        <td><?php echo htmlspecialchars($fila['fecha_emision']); ?></td>
                        <td><?php echo htmlspecialchars($fila['nombre_jugador']) . ' ' . htmlspecialchars($fila['apellido_jugador']); ?></td>
                        <td><?php echo htmlspecialchars($fila['categoria_servicio']); ?></td>
                        <td>$ <?php echo number_format($fila['total_factura'], 2); ?></td>
                        
                        <td data-label="Estado">
                            <select 
                                class="select-estado" 
                                data-id-factura="<?php echo $fila['id_factura']; ?>"
                                id="estado-<?php echo $fila['id_factura']; ?>"
                                value="<?php echo $fila['estado_pago']; ?>"
                            >
                                <option value="PENDIENTE" <?php echo ($fila['estado_pago'] == 'PENDIENTE') ? 'selected' : ''; ?>>PENDIENTE</option>
                                <option value="PAGADO" <?php echo ($fila['estado_pago'] == 'PAGADO') ? 'selected' : ''; ?>>PAGADO</option>
                                <option value="ANULADO" <?php echo ($fila['estado_pago'] == 'ANULADO') ? 'selected' : ''; ?>>ANULADO</option>
                            </select>
                            <span id="feedback-<?php echo $fila['id_factura']; ?>" class="feedback-icon"></span>
                        </td>
                        
                        <td data-label="Acciones">
                            <a href="ver_factura.php?id=<?php echo $fila['id_factura']; ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Ver</a>
                            <a href="eliminar_factura.php?id=<?php echo $fila['id_factura']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar esta factura?');"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="alerta">No hay facturas registradas en el sistema.</p>
        <?php endif; ?>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>

<style>
    .select-estado { padding: 5px; border-radius: 4px; border: 1px solid #ccc; }
    .select-estado[value="PENDIENTE"] { background-color: #fcf8e3; color: #8a6d3b; }
    .select-estado[value="PAGADO"] { background-color: #dff0d8; color: #3c763d; }
    .select-estado[value="ANULADO"] { background-color: #f2dede; color: #a94442; }
    .feedback-icon { margin-left: 5px; font-size: 1.2em; display: inline-block; width: 15px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectoresEstado = document.querySelectorAll('.select-estado');

    selectoresEstado.forEach(select => {
        select.addEventListener('change', function() {
            const idFactura = this.getAttribute('data-id-factura');
            const nuevoEstado = this.value;
            const feedbackElement = document.getElementById(`feedback-${idFactura}`);

            feedbackElement.innerHTML = '<i class="fas fa-sync fa-spin"></i>'; 
            feedbackElement.style.color = '#007bff';

            fetch('actualizar_estado.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', },
                body: `id=${idFactura}&estado=${nuevoEstado}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    feedbackElement.innerHTML = '<i class="fas fa-check-circle"></i>';
                    feedbackElement.style.color = '#28a745';
                    this.setAttribute('value', nuevoEstado);
                } else {
                    feedbackElement.innerHTML = '<i class="fas fa-times-circle"></i>';
                    feedbackElement.style.color = '#dc3545';
                    alert('Error al actualizar: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error de red:', error);
                feedbackElement.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
                feedbackElement.style.color = '#ffc107';
                alert('Error de conexión con el servidor.');
            })
            .finally(() => {
                setTimeout(() => {
                    feedbackElement.innerHTML = '';
                }, 2000);
            });
        });
    });
});
</script>
</body>
</html>