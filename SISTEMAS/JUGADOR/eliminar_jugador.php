<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$ruta_base = '../';
$titulo = "Eliminar Jugador"; 

if (!isset($_SESSION['loggedin']) || $_SESSION['id_rol'] != 1) {
    header("Location: " . $ruta_base . "LOGIN/login.php");
    exit;
}

require_once $ruta_base . "CONEXION/conexion.php";

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id_jugador = trim($_GET["id"]);
    
    $sql = "DELETE FROM jugador WHERE id_jugador = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_jugador;
        
        if(mysqli_stmt_execute($stmt)){
            header("location: listar_jugador.php");
            exit();
        } else{
            include $ruta_base . 'TEMPORALES/header.php'; 
            echo '<div class="content"><main class="dashboard-main">';
            echo '<h2><i class="fas fa-trash-alt"></i> Error al Eliminar</h2>';
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se puede eliminar el jugador. Asegúrese de que no tenga registros de asistencia, pagos o usuarios asociados.</div>';
            echo '<p><a href="listar_jugador.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
            echo '</main></div>';
            include $ruta_base . 'TEMPORALES/footer.php';
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else{
    header("location: listar_jugador.php");
    exit();
}
?>