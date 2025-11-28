<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ruta_base = isset($ruta_base) ? $ruta_base : '../'; 

$id_rol = isset($_SESSION['id_rol']) ? (int)$_SESSION['id_rol'] : 0;
$loggedin = isset($_SESSION['id_usuario']);

$dashboard_link = $ruta_base . 'LOGIN/login.php';
if ($id_rol == 1) { 
    $dashboard_link = $ruta_base . 'ADMINISTRADOR/dashboard_admin.php';
} elseif ($id_rol == 2) { 
    $dashboard_link = $ruta_base . 'ENTRENADOR/dashboard_entrenador.php';
} elseif ($id_rol == 3) { 
    $dashboard_link = $ruta_base . 'JUGADOR/dashboard_jugador.php';
}

$logout_link = $ruta_base . 'LOGIN/logout.php'; 
$css_link = $ruta_base . 'CSS/temporales.css'; 

$titulo = isset($titulo) ? $titulo : "Inicio";
$baseURL = isset($baseURL) ? $baseURL : 'http://localhost/'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($titulo); ?> | Club Deportivo Alianza Ráquira</title> 
    
    <meta name="description" content="Sitio oficial del Club Deportivo Alianza Ráquira. Gestión deportiva de categorías Femenina, Baby, Infantil, Juvenil y Mayores.">
    <meta name="keywords" content="Club Deportivo Alianza Ráquira, Fútbol Ráquira, Club AR, Categoría Femenina, Juvenil, Inscripciones Fútbol">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">
    
    <meta property="og:title" content="<?php echo htmlspecialchars($titulo); ?> - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Gestión deportiva del Club Deportivo Alianza Ráquira.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/<?php echo basename($_SERVER['PHP_SELF']); ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/png" href="<?php echo $ruta_base; ?>IMG/icono.png"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $css_link; ?>"> 
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <header class="responsive-header">
        <div class="logo">
            <a href="<?php echo $dashboard_link; ?>">
                <img src="<?php echo $ruta_base; ?>IMG/logo.png" alt="Logo Alianza Raquira"> 
            </a>
        </div>
        
        <button class="menu-toggle" aria-label="Abrir menú de navegación" id="menu-toggle-btn">
            <i class="fas fa-bars"></i>
        </button>

        <nav class="main-nav" id="main-nav-menu">
            <ul>
                <li><a href="<?php echo $dashboard_link; ?>">Inicio</a></li>
                
                <?php if ($loggedin): ?>
                    <li><a href="<?php echo $logout_link; ?>" class="logout-link">Cerrar sesión</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $ruta_base; ?>LOGIN/login.php" class="login-link">Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>