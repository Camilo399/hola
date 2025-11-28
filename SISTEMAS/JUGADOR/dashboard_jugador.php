<?php
session_start();
$ruta_base = '../';

// Asegúrate de que el usuario esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

require_once $ruta_base . "CONEXION/conexion.php"; 

if (!$link) {
    die('<div class="alert-error">ERROR CRÍTICO: Falló la conexión a la base de datos.</div>');
}

// Asumimos que el nombre del jugador está en sesión o lo obtenemos
$nombre_jugador = isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : 'Jugador';
$titulo = "Panel de Jugador";

// --- Funciones de Formato ---
function format_date($date_time) {
    return date('d/m/Y', strtotime($date_time));
}
function format_time($date_time) {
    return date('H:i', strtotime($date_time));
}

// --- CONSULTAS ---

// 1. Obtener Entrenamientos Futuros
$entrenamientos = [];
$sql_entrenamiento = "SELECT 
    e.fecha, e.hora_inicio, e.hora_fin, e.lugar, c.nombre_categoria
FROM entrenamiento e
INNER JOIN categoria_equipo c ON e.id_categoria = c.id_categoria
WHERE CONCAT(e.fecha, ' ', e.hora_inicio) > NOW()
ORDER BY e.fecha ASC, e.hora_inicio ASC";

$result_entrenamiento = mysqli_query($link, $sql_entrenamiento);
if ($result_entrenamiento) {
    while ($row = mysqli_fetch_assoc($result_entrenamiento)) {
        $entrenamientos[] = $row;
    }
    mysqli_free_result($result_entrenamiento);
}

// 2. Obtener Eventos Futuros
$eventos = [];
$sql_eventos = "SELECT 
    v.nombre_evento, v.fecha_hora, v.lugar, c.nombre_categoria
FROM evento v
INNER JOIN categoria_equipo c ON v.id_categoria = c.id_categoria
WHERE v.fecha_hora > NOW()
ORDER BY v.fecha_hora ASC";

$result_eventos = mysqli_query($link, $sql_eventos);
if ($result_eventos) {
    while ($row = mysqli_fetch_assoc($result_eventos)) {
        $eventos[] = $row;
    }
    mysqli_free_result($result_eventos);
}

// Incluir Header
include_once $ruta_base . 'TEMPORALES/header.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/temporales.css"> 
</head>
<body>
    
    <main class="dashboard-content">
        <h2 class="dashboard-title">
            <i class="fas fa-child"></i> BIENVENIDO JUGADOR 
            <small>¡Hola, <?php echo $nombre_jugador; ?>! Estas son tus actividades.</small>
        </h2>
        
        <section class="dashboard-grid">
            
            <div class="card full-width-card">
                <h3><i class="fas fa-running"></i> Próximos Entrenamientos</h3>
                <?php if (!empty($entrenamientos)): ?>
                    <ul class="activity-list">
                        <?php foreach ($entrenamientos as $ent): ?>
                            <li>
                                <strong>Categoría:</strong> <span class="badge info"><?php echo htmlspecialchars($ent['nombre_categoria']); ?></span><br>
                                <strong>Fecha:</strong> <?php echo format_date($ent['fecha']); ?> | 
                                <strong>Hora:</strong> <?php echo format_time($ent['hora_inicio']) . (!empty($ent['hora_fin']) ? ' - ' . format_time($ent['hora_fin']) : ''); ?><br>
                                <?php if (!empty($ent['lugar'])): ?>
                                    <strong>Lugar:</strong> <?php echo htmlspecialchars($ent['lugar']); ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert-info-mini">No hay entrenamientos programados. ¡A descansar!</div>
                <?php endif; ?>
            </div>

            <div class="card full-width-card">
                <h3><i class="fas fa-calendar-alt"></i> Próximos Eventos</h3>
                <?php if (!empty($eventos)): ?>
                    <ul class="activity-list">
                        <?php foreach ($eventos as $ev): ?>
                            <li>
                                <strong>Evento:</strong> <?php echo htmlspecialchars($ev['nombre_evento']); ?><br>
                                <strong>Categoría:</strong> <span class="badge primary"><?php echo htmlspecialchars($ev['nombre_categoria']); ?></span><br>
                                <strong>Fecha:</strong> <?php echo format_date($ev['fecha_hora']); ?> | 
                                <strong>Hora:</strong> <?php echo format_time($ev['fecha_hora']); ?><br>
                                <?php if (!empty($ev['lugar'])): ?>
                                    <strong>Lugar:</strong> <?php echo htmlspecialchars($ev['lugar']); ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert-info-mini">No hay eventos próximos registrados.</div>
                <?php endif; ?>
            </div>
            
        </section>
    </main>
    
    <?php 
    mysqli_close($link);
    include $ruta_base . 'TEMPORALES/footer.php'; 
    ?>
    <script src="<?php echo $ruta_base; ?>JS/temporales.js"></script>
</body>
</html>