<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

if (isset($_GET["id_e"]) && !empty(trim($_GET["id_e"])) && isset($_GET["id_c"]) && !empty(trim($_GET["id_c"]))) {
    
    $id_entrenador = trim($_GET["id_e"]);
    $id_categoria = trim($_GET["id_c"]);
    
    $sql = "DELETE FROM asignacion_entrenador WHERE id_entrenador = ? AND id_categoria = ?";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $param_id_e, $param_id_c);
        
        $param_id_e = $id_entrenador;
        $param_id_c = $id_categoria;
        
        if (mysqli_stmt_execute($stmt)) {
            header("location: listar_asignacion.php");
            exit();
        } else {
            
            include $ruta_base . 'TEMPORALES/header.php'; 
            
            echo '<div class="content"><main class="dashboard-main">';
            echo '<h2><i class="fas fa-trash-alt"></i> Error al Eliminar</h2>';
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo eliminar la asignación. ' . mysqli_error($link) . '</div>';
            echo '<p><a href="listar_asignacion.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
            echo '</main></div>';
            
            include $ruta_base . 'TEMPORALES/footer.php';
        }
        
        mysqli_stmt_close($stmt);
        
    } else {
        include $ruta_base . 'TEMPORALES/header.php'; 
        echo '<div class="content"><main class="dashboard-main">';
        echo '<h2><i class="fas fa-exclamation-circle"></i> Error de Sistema</h2>';
        echo '<div class="alert-error">ERROR: No se pudo preparar la consulta de eliminación.</div>';
        echo '<p><a href="listar_asignacion.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
        echo '</main></div>';
        include $ruta_base . 'TEMPORALES/footer.php';
    }
    
    mysqli_close($link);
    
} else {
    header("location: listar_asignacion.php");
    exit();
}
?>