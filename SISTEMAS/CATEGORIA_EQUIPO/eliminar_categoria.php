<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";
$titulo = "Eliminar Categoría"; 

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id_categoria = trim($_GET["id"]);
    
    $sql = "DELETE FROM categoria_equipo WHERE id_categoria = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_categoria;
        
        if(mysqli_stmt_execute($stmt)){
            header("location: listar_categoria.php");
            exit();
        } else{
            include $ruta_base . 'TEMPORALES/header.php'; 
            echo '<div class="content"><main class="dashboard-main">';
            echo '<h2><i class="fas fa-trash-alt"></i> Error al Eliminar</h2>';
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se puede eliminar esta categoría. Existen jugadores, entrenamientos o asignaciones de entrenador vinculados a ella.</div>';
            echo '<p><a href="listar_categoria.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
            echo '</main></div>';
            include $ruta_base . 'TEMPORALES/footer.php';
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else{
    header("location: listar_categoria.php");
    exit();
}
?>