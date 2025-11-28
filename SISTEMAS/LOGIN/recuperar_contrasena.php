<?php
session_start();

$ruta_base = '../'; 

// NOTA: DEBES REEMPLAZAR ESTA URL CON LA REAL DE TU SITIO EN PRODUCCIÓN
$baseURL = "https://www.tusitioweb.com"; 

// Si el usuario ya está logueado, lo redirigimos (buena práctica)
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

// Captura y limpia los mensajes de sesión (error/éxito)
$error_message = isset($_SESSION['recuperacion_error']) ? htmlspecialchars($_SESSION['recuperacion_error']) : '';
$success_message = isset($_SESSION['recuperacion_success']) ? htmlspecialchars($_SESSION['recuperacion_success']) : '';

unset($_SESSION['recuperacion_error']);
unset($_SESSION['recuperacion_success']);

// --- Lógica de Manejo del Formulario (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    require_once $ruta_base . 'CONEXION/conexion.php'; 

    $email = trim($_POST['email']);
    $documento_id = trim($_POST['documento_id']);
    
    // Consulta segura para verificar que el email y el documento coincidan
    $sql = "SELECT id_usuario FROM usuario WHERE email = ? AND documento_id = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $param_email, $param_documento);
        $param_email = $email;
        $param_documento = $documento_id;
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $id_usuario);
                mysqli_stmt_fetch($stmt);
                
                // Almacenamos temporalmente el ID del usuario en la sesión para el siguiente paso (restablecer_contrasena.php)
                $_SESSION['reset_user_id'] = $id_usuario;

                header("Location: restablecer_contrasena.php");
                exit;

            } else {
                $_SESSION['recuperacion_error'] = "Los datos proporcionados no coinciden con nuestros registros.";
            }
        } else {
            $_SESSION['recuperacion_error'] = "Error al intentar verificar los datos. Intente más tarde.";
        }

        mysqli_stmt_close($stmt);
    }
    
    mysqli_close($link);

    // Redirigir para mostrar el mensaje de error capturado en la sesión
    header("Location: recuperar_contrasena.php"); 
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Club Deportivo Alianza Ráquira | Recuperar Contraseña</title>
    <meta name="description" content="Verificación de cuenta para restablecer la contraseña del Club Deportivo Alianza Ráquira.">
    <meta name="keywords" content="recuperar contraseña Club AR, restablecer clave, login fútbol Ráquira, Camilo Pineda">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">
    <link rel="canonical" href="<?php echo $baseURL; ?>/LOGIN/recuperar_contrasena.php">
    <meta property="og:title" content="Recuperar Contraseña - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Verifica tu identidad para restablecer la contraseña.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/LOGIN/recuperar_contrasena.php">
    <meta name="twitter:card" content="summary_large_image">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/login.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="icon" type="image/png" href="<?php echo $ruta_base; ?>IMG/icono.png"> 
</head>
<body class="login-body">
    <div class="login-container">
        <h1 class="login-title">Verificación de Cuenta</h1>
        
        <?php if ($error_message): ?>
            <div class="alert error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="alert success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="login-form">
            <p class="help-text">Ingresa tu correo y documento de identificación para restablecer tu contraseña.</p>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="documento_id"><i class="fas fa-id-card"></i> Documento de Identificación:</label>
                <input type="text" id="documento_id" name="documento_id" required>
            </div>
            
            <button type="submit" class="btn-primary login-btn">Verificar y Continuar</button>
        </form>
        
        <p class="back-link"><a href="login.php">Volver al Inicio de Sesión</a></p>
    </div>
</body>
</html>