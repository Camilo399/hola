<?php
session_start();

$ruta_base = '../';

// NOTA: DEBES REEMPLAZAR ESTA URL CON LA REAL DE TU SITIO EN PRODUCCIÓN
$baseURL = "https://www.tusitioweb.com"; 

// Redireccionar si el usuario ya está logueado (buena práctica de seguridad)
if (isset($_SESSION['id_usuario'])) {
    if ($_SESSION['id_rol'] == 1) {
        header("Location: " . $ruta_base . "ADMINISTRADOR/dashboard_admin.php");
    } elseif ($_SESSION['id_rol'] == 2) {
        header("Location: " . $ruta_base . "ENTRENADOR/dashboard_entrenador.php");
    } elseif ($_SESSION['id_rol'] == 3) {
        header("Location: " . $ruta_base . "JUGADOR/dashboard_jugador.php");
    } else {
        header("Location: " . $ruta_base . "index.php");
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Deportivo Alianza Ráquira | Acceso</title>
    
    <meta name="description" content="Página de acceso al sistema del Club Deportivo Alianza Ráquira para administradores, entrenadores y jugadores.">
    <meta name="keywords" content="login Club AR, acceso sistema, iniciar sesión fútbol Ráquira, Camilo Pineda">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">
    
    <link rel="canonical" href="<?php echo $baseURL; ?>/LOGIN/login.php">
    
    <meta property="og:title" content="Acceso al Sistema - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Inicia sesión para acceder a tu panel.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/LOGIN/login.php">
    <meta name="twitter:card" content="summary_large_image">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/login.css"> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="icon" type="image/png" href="<?php echo $ruta_base; ?>IMG/icono.png"> 
</head>
<body class="login-body">
    <div class="login-container">
        <h1 class="login-title">Acceso al Sistema</h1>
        
        <?php
        // Mensajes de error o éxito de sesión
        if (isset($_SESSION['login_error'])) {
            echo '<div class="alert error">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
            unset($_SESSION['login_error']);
        }
        if (isset($_SESSION['register_success'])) {
            echo '<div class="alert success">' . htmlspecialchars($_SESSION['register_success']) . '</div>';
            unset($_SESSION['register_success']);
        }
        ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="login-form">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Usuario o Email:</label>
                <input type="text" id="username" name="identifier" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary login-btn">Iniciar Sesión</button>
        </form>
        
        <p class="back-link"><a href="registro_login.php">¿No tienes cuenta? Regístrate aquí</a></p>
        <p class="back-link"><a href="recuperar_contrasena.php">¿Olvidaste tu contraseña?</a></p>
        <p class="back-link"><a href="<?php echo $ruta_base; ?>index.php">Volver a la página principal</a></p>
    </div>
</body>
</html>

<?php
// --- Lógica de Manejo del Formulario (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once $ruta_base . 'CONEXION/conexion.php';

    $identifier = trim($_POST['identifier']);
    $password = trim($_POST['password']);
 
    // Consulta segura: busca por 'usuario' O 'email'
    $sql = "SELECT id_usuario, password, id_rol, activo, usuario FROM usuario WHERE usuario = ? OR email = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $param_identifier, $param_identifier);
        $param_identifier = $identifier;
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) == 1) {
                
                mysqli_stmt_bind_result($stmt, $id_usuario, $hashed_password, $id_rol, $activo, $nombre_usuario);
                
                if (mysqli_stmt_fetch($stmt)) {
                    
                    if (password_verify($password, $hashed_password)) {
                        
                        if ($activo == 1) {
                            
                            // 1. Crear sesión
                            $_SESSION['loggedin'] = true;
                            $_SESSION['id_usuario'] = $id_usuario;
                            $_SESSION['id_rol'] = $id_rol;
                            $_SESSION['nombre'] = $nombre_usuario; 
                            
                            // 2. Redirección basada en el rol
                            switch ($id_rol) {
                                case 1:
                                    header("Location: " . $ruta_base . "ADMINISTRADOR/dashboard_admin.php");
                                    break;
                                case 2:
                                    header("Location: " . $ruta_base . "ENTRENADOR/dashboard_entrenador.php");
                                    break;
                                case 3:
                                    header("Location: " . $ruta_base . "JUGADOR/dashboard_jugador.php");
                                    break;
                                default:
                                    $_SESSION['login_error'] = "Rol de usuario no reconocido.";
                                    header("Location: login.php");
                                    exit; 
                            }
                            exit;
                            
                        } else {
                            $_SESSION['login_error'] = "Tu cuenta está inactiva. Contacta al administrador.";
                        }
                        
                    } else {
                        $_SESSION['login_error'] = "Usuario, email o contraseña incorrectos.";
                    }
                }
            } else {
                $_SESSION['login_error'] = "Usuario, email o contraseña incorrectos.";
            }
        } else {
            $_SESSION['login_error'] = "Error interno del servidor. Inténtelo más tarde.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['login_error'] = "Error interno al preparar la consulta.";
    }
    
    // Redirigir al login para mostrar el error si no hay éxito
    header("Location: login.php");
    exit;
}
?>