<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$ruta_base = '../'; 

$nombre_usuario = isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Alianza Raquira</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css">
</head>
<body>
    <?php
    include_once $ruta_base . 'TEMPORALES/header.php'; 
    ?>

    <main class="dashboard-content">
        <h2 class="dashboard-title">
            <i class="fas fa-gauge-high"></i> PANEL DE CONTROL ENTRENADOR
            <small>¡Bienvenido, <?php echo $nombre_usuario; ?>!</small>
        </h2>

        <div class="dashboard-grid">
            <a href="../ASIGNACION/listar_asignacion.php" class="crud-card">
                <i class="fas fa-user-tag"></i>
                <span>ASIGNACIÓN</span>
            </a>
            
            <a href="../ASISTENCIA/listar_asistencia.php" class="crud-card">
                <i class="fas fa-clipboard-check"></i>
                <span>ASISTENCIAS</span>
            </a>
            
            <a href="../CATEGORIA_EQUIPO/listar_categoria.php" class="crud-card">
                <i class="fas fa-layer-group"></i>
                <span>CATEGORÍAS</span>
            </a>
            
            <a href="../COBRO/listar_cobro.php" class="crud-card">
                <i class="fas fa-dollar-sign"></i>
                <span>COBRO</span>
            </a>

            <a href="../ENTRENADOR/listar_entrenador.php" class="crud-card">
                <i class="fas fa-user-tie"></i>
                <span>ENTRENADOR</span>
            </a>
            
            <a href="../ENTRENAMIENTO/listar_entrenamiento.php" class="crud-card">
                <i class="fas fa-futbol"></i>
                <span>ENTRENAMIENTO</span>
            </a>

            <a href="../ESTADO_JUGADOR/listar_estado_jugador.php" class="crud-card">
                <i class="fas fa-heart-pulse"></i>
                <span>ESTADO DE JUGADOR</span>
            </a>
            
            <a href="../EVENTO/listar_eventos.php" class="crud-card">
                <i class="fas fa-calendar-alt"></i>
                <span>EVENTO</span>
            </a>

            <a href="../FACTURA/listar_facturas.php" class="crud-card">
                <i class="fas fa-receipt"></i>
                <span>FACTURAS</span>
            </a>
            
        
        
        </div>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>

    <script src="<?php echo $ruta_base; ?>JS/temporales.js"></script>
</body>
</html>