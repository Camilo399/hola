<?php
session_start();

$ruta_base = '../'; 

// NOTA: DEBES REEMPLAZAR ESTA URL CON LA REAL DE TU SITIO EN PRODUCCIÓN
$baseURL = "https://www.tusitioweb.com"; 

// Códigos de Acceso (Constantes de PHP, buena práctica)
const ADMIN_ACCESS_CODE = "ADMN102030";
const COACH_ACCESS_CODE = "PROF405060";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ruta a la conexión
    require_once $ruta_base . 'CONEXION/conexion.php';

    // Obtención y sanitización de datos
    $id_rol = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);
    $documento_id = trim($_POST['documento_id']);
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $access_code = isset($_POST['access_code']) ? trim($_POST['access_code']) : '';

    // Validación de códigos de acceso (Roles 1 y 2)
    if ($id_rol == 1) {
        if (strlen($access_code) !== 10 || $access_code !== ADMIN_ACCESS_CODE) {
            $_SESSION['register_error'] = "Clave de acceso de Administrador incorrecta o longitud inválida.";
            header("Location: registro_login.php");
            exit;
        }
    } elseif ($id_rol == 2) {
        if (strlen($access_code) !== 10 || $access_code !== COACH_ACCESS_CODE) {
            $_SESSION['register_error'] = "Clave de acceso de Entrenador incorrecta o longitud inválida.";
            header("Location: registro_login.php");
            exit;
        }
    } elseif ($id_rol != 3) {
        $_SESSION['register_error'] = "Rol seleccionado no válido.";
        header("Location: registro_login.php");
        exit;
    }
    
    // Encriptación de la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 1. Inserción en la tabla principal (usuario)
    $sql = "INSERT INTO usuario (documento_id, usuario, password, email, id_rol) VALUES (?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssssi", $param_doc, $param_user, $param_pass, $param_email, $param_rol);
        
        $param_doc = $documento_id;
        $param_user = $usuario;
        $param_pass = $hashed_password;
        $param_email = $email;
        $param_rol = $id_rol;

        try {
            if (mysqli_stmt_execute($stmt)) {
                $last_user_id = mysqli_insert_id($link);

                // 2. Inserción en tablas secundarias (entrenador o jugador)
                if ($id_rol == 2) {
                    // Nota: Se asume que en el registro inicial el nombre y apellido son 'PENDIENTE'
                    $sql_coach = "INSERT INTO entrenador (nombre, apellido, id_usuario) VALUES (?, ?, ?)";
                    if ($stmt_coach = mysqli_prepare($link, $sql_coach)) {
                        $temp_name = "PENDIENTE";
                        $temp_apellido = "PENDIENTE";
                        mysqli_stmt_bind_param($stmt_coach, "ssi", $temp_name, $temp_apellido, $last_user_id);
                        mysqli_stmt_execute($stmt_coach);
                        mysqli_stmt_close($stmt_coach);
                    }
                } elseif ($id_rol == 3) {
                    $sql_player = "INSERT INTO jugador (nombre, apellido, id_usuario) VALUES (?, ?, ?)";
                    if ($stmt_player = mysqli_prepare($link, $sql_player)) {
                        $temp_name = "PENDIENTE";
                        $temp_apellido = "PENDIENTE";
                        mysqli_stmt_bind_param($stmt_player, "ssi", $temp_name, $temp_apellido, $last_user_id);
                        mysqli_stmt_execute($stmt_player);
                        mysqli_stmt_close($stmt_player);
                    }
                }

                $_SESSION['register_success'] = "¡Registro exitoso! Ya puedes iniciar sesión.";
                header("Location: login.php");
                exit;

            }
        } catch (mysqli_sql_exception $e) {
            // Manejo de errores de duplicidad (código 1062 para índices únicos)
            if ($e->getCode() == 1062) { 
                $_SESSION['register_error'] = "El Documento, Usuario o Email ya están registrados. Intente con otros datos.";
            } else {
                $_SESSION['register_error'] = "Error fatal al registrar: " . $e->getMessage();
            }
            header("Location: registro_login.php");
            exit;
        }
        
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Club Deportivo Alianza Ráquira | Registro de Cuenta</title>
    
    <meta name="description" content="Crea tu cuenta de jugador, entrenador o administrador en el sistema del Club Deportivo Alianza Ráquira.">
    <meta name="keywords" content="Registro Club Deportivo Alianza Ráquira, crear cuenta fútbol, inscripción jugadores, Camilo Pineda">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">

    <link rel="canonical" href="<?php echo $baseURL; ?>/LOGIN/registro_login.php">

    <meta property="og:title" content="Registro de Usuario - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Crea tu cuenta de jugador, entrenador o administrador.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/LOGIN/registro_login.php">
    <meta name="twitter:card" content="summary_large_image">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>CSS/login.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="icon" type="image/png" href="<?php echo $ruta_base; ?>IMG/icono.png"> 
</head>
<body class="login-body">
    <div class="registro-container">
        <h1 class="registro-title">Crear Nueva Cuenta</h1>
        
        <?php
        if (isset($_SESSION['register_error'])) {
            echo '<div class="alert error">' . htmlspecialchars($_SESSION['register_error']) . '</div>';
            unset($_SESSION['register_error']);
        }
        if (isset($_SESSION['register_success'])) {
            echo '<div class="alert success">' . htmlspecialchars($_SESSION['register_success']) . '</div>';
            unset($_SESSION['register_success']);
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="login-form">
            
            <div class="form-group">
                <label for="rol_select"><i class="fas fa-user-tag"></i> Tipo de Cuenta:</label>
                <select id="rol_select" name="id_rol" required onchange="toggleAccessCode()">
                    <option value="">Seleccione un Rol</option>
                    <option value="3">Jugador</option>
                    <option value="2">Entrenador (Profesor)</option>
                    <option value="1">Administrador</option>
                </select>
            </div>
            
            <div class="form-group" id="access_code_field" style="display:none;">
                <label for="access_code"><i class="fas fa-key"></i> Clave de Acceso (10 dígitos):</label>
                <input type="password" id="access_code" name="access_code" maxlength="10" placeholder="Código Secreto de 10 dígitos">
            </div>

            <div class="form-group">
                <label for="documento_id"><i class="fas fa-id-card"></i> Documento ID:</label>
                <input type="text" id="documento_id" name="documento_id" required>
            </div>
            
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Nombre de Usuario:</label>
                <input type="text" id="username" name="usuario" required>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary login-btn">Registrarse</button>
        </form>
        
        <p class="back-link"><a href="login.php">¿Ya tienes cuenta? Iniciar Sesión</a></p>
    </div>

    <script>
        function toggleAccessCode() {
            const role = document.getElementById('rol_select').value;
            const codeField = document.getElementById('access_code_field');
            const codeInput = document.getElementById('access_code');
            
            if (role === '1' || role === '2') {
                codeField.style.display = 'block';
                // El campo se vuelve requerido solo para Administrador y Entrenador
                codeInput.setAttribute('required', 'required');
            } else {
                codeField.style.display = 'none';
                codeInput.removeAttribute('required');
                // Limpiamos el valor para evitar que se envíe con el POST si no es necesario
                codeInput.value = ''; 
            }
        }
    </script>
</body>
</html>