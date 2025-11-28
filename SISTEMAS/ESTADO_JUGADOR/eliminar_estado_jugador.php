<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";
$titulo = "Eliminar Estado de Jugador"; 

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id_estado_jugador = trim($_GET["id"]);
    
    $sql = "DELETE FROM estado_jugador WHERE id_estado_jugador = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_estado_jugador;
        
        if(mysqli_stmt_execute($stmt)){
            header("location: listar_estado_jugador.php");
            exit();
        } else{
     
            include $ruta_base . 'TEMPORALES/header_admistrador.php'; 
            
            echo '<div class="content"><main class="dashboard-main">';
            echo '<h2><i class="fas fa-trash-alt"></i> Error al Eliminar</h2>';
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se puede eliminar este estado. Existen jugadores vinculados a él.</div>';
            echo '<p><a href="listar_estado_jugador.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
            echo '</main></div>';
            
            include $ruta_base . 'TEMPORALES/footer.php';
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else{
    header("location: listar_estado_jugador.php");
    exit();
}
?>