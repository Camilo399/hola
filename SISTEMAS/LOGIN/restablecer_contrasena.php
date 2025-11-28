<?php
session_start();

$ruta_base = '../'; 

// NOTA: DEBES REEMPLAZAR ESTA URL CON LA REAL DE TU SITIO EN PRODUCCIÓN
$baseURL = "https://www.tusitioweb.com"; 

// Seguridad: Redirigir si no hay un ID de usuario en sesión (proceso no iniciado/completado)
if (!isset($_SESSION['reset_user_id'])) {
    header("Location: recuperar_contrasena.php");
    exit;
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    require_once $ruta_base . 'CONEXION/conexion.php'; 

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $id_usuario = $_SESSION['reset_user_id'];
    
    // --- Validaciones del lado del servidor ---
    if (empty($new_password) || empty($confirm_password)) {
        $error_message = "Ambos campos de contraseña son obligatorios.";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "Las contraseñas no coinciden.";
    } elseif (strlen($new_password) < 6) {
        $error_message = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Encriptación de la nueva contraseña
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Consulta para actualizar la contraseña de manera segura
        $sql = "UPDATE usuario SET password = ? WHERE id_usuario = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "si", $param_password, $param_id);
            
            $param_password = $hashed_password;
            $param_id = $id_usuario;
            
            if (mysqli_stmt_execute($stmt)) {
                
                // Éxito: Eliminar la variable de sesión de reinicio para evitar reuso
                unset($_SESSION['reset_user_id']);
                // Mensaje de éxito para mostrar en login.php
                $_SESSION['register_success'] = "¡Contraseña restablecida con éxito! Ya puedes iniciar sesión.";
                
                header("Location: login.php");
                exit;

            } else {
                $error_message = "Error al actualizar la contraseña. Intente más tarde.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Error interno del sistema.";
        }
        
        mysqli_close($link);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Club Deportivo Alianza Ráquira | Restablecer Contraseña</title>
    
    <meta name="description" content="Paso final para restablecer la contraseña de tu cuenta en el Club Deportivo Alianza Ráquira.">
    <meta name="keywords" content="restablecer clave, nueva contraseña, login seguro, Club AR">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">

    <link rel="canonical" href="<?php echo $baseURL; ?>/LOGIN/restablecer_contrasena.php">

    <meta property="og:title" content="Restablecer Contraseña - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Ingresa y confirma tu nueva contraseña.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/LOGIN/restablecer_contrasena.php">
    <meta name="twitter:card" content="summary_large_image">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/login.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="icon" type="image/png" href="<?php echo $ruta_base; ?>IMG/icono.png"> 
</head>
<body class="login-body">
    <div class="login-container">
        <h1 class="login-title">Restablecer Contraseña</h1>
        
        <?php if ($error_message): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="login-form">
            <p class="help-text">Ingresa tu nueva contraseña segura y confírmala.</p>
            
            <div class="form-group">
                <label for="new_password"><i class="fas fa-lock"></i> Nueva Contraseña:</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password"><i class="fas fa-lock"></i> Confirmar Contraseña:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn-primary login-btn">Restablecer</button>
        </form>
        
        <p class="back-link"><a href="login.php">Volver al Inicio de Sesión</a></p> 
    </div>
</body>
</html>