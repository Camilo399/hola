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
    <title>Dashboard Admin | Alianza Raquira</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css">
</head>
<body>
    <?php
    include $ruta_base . 'TEMPORALES/header.php'; 
    ?>

    <main class="dashboard-content">
        <h2 class="dashboard-title">
            <i class="fas fa-gauge-high"></i> PANEL DE CONTROL
            <small>¡Bienvenido, <?php echo $nombre_usuario; ?>!</small>
        </h2>

        <div class="dashboard-grid">
            
            <a href="<?php echo $ruta_base; ?>JUGADOR/listar_jugador.php" class="crud-card">
                <i class="fas fa-user"></i>
                <span>JUGADORES</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>ENTRENADOR/listar_entrenador.php" class="crud-card">
                <i class="fas fa-user-tie"></i>
                <span>ENTRENADORES</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>USUARIO/listar_usuarios.php" class="crud-card">
                <i class="fas fa-users"></i>
                <span>USUARIOS</span>
            </a>

            <a href="<?php echo $ruta_base; ?>ROL/listar_roles.php" class="crud-card">
                <i class="fas fa-users-cog"></i>
                <span>ROLES</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>CATEGORIA_EQUIPO/listar_categoria.php" class="crud-card">
                <i class="fas fa-layer-group"></i>
                <span>CATEGORÍAS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>ASIGNACION/listar_asignacion.php" class="crud-card">
                <i class="fas fa-user-tag"></i>
                <span>ASIGNACIÓN (E/C)</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>ENTRENAMIENTO/listar_entrenamiento.php" class="crud-card">
                <i class="fas fa-futbol"></i>
                <span>ENTRENAMIENTOS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>EVENTO/listar_eventos.php" class="crud-card">
                <i class="fas fa-calendar-alt"></i>
                <span>EVENTOS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>ASISTENCIA/listar_asistencia.php" class="crud-card">
                <i class="fas fa-clipboard-check"></i>
                <span>ASISTENCIAS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>FACTURACION/listar_facturas.php" class="crud-card">
                <i class="fas fa-file-invoice"></i>
                <span>FACTURAS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>COBRO/listar_cobro.php" class="crud-card">
                <i class="fas fa-dollar-sign"></i>
                <span>COBROS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>ESTADO_JUGADOR/listar_estado_jugador.php" class="crud-card">
                <i class="fas fa-heart-pulse"></i>
                <span>ESTADO DE JUGADOR</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>TIPO_ASISTENCIA/listar_tipo_asistencia.php" class="crud-card">
                <i class="fas fa-clipboard-list"></i>
                <span>TIPOS DE ASISTENCIAS</span>
            </a>
            
            <a href="<?php echo $ruta_base; ?>TIPO_PAGO/listar_tipo_pago.php" class="crud-card">
                <i class="fas fa-credit-card"></i>
                <span>TIPOS DE PAGO</span>
            </a>
            
        </div>
    </main>

    <?php include $ruta_base . 'TEMPORALES/footer.php'; ?>

    <script src="<?php echo $ruta_base; ?>JS/temporales.js"></script>
</body>
</html>