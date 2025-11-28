<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";
$titulo = "Eliminar Tipo de Pago"; 

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id_tipo_pago = trim($_GET["id"]);
    
    $sql = "DELETE FROM tipo_pago WHERE id_tipo_pago = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_tipo_pago;
        
        if(mysqli_stmt_execute($stmt)){
            header("location: listar_tipo_pago.php");
            exit();
        } else{
            include $ruta_base . 'TEMPORALES/header.php'; 
            echo '<div class="content"><main class="dashboard-main">';
            echo '<h2><i class="fas fa-trash-alt"></i> Error al Eliminar</h2>';
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se puede eliminar este tipo de pago. Existen registros de cobros vinculados a él.</div>';
            echo '<p><a href="listar_tipo_pago.php" class="btn-default"><i class="fas fa-arrow-left"></i> Volver a la lista</a></p>';
            echo '</main></div>';
            include $ruta_base . 'TEMPORALES/footer.php';
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else{
    header("location: listar_tipo_pago.php");
    exit();
}
?>